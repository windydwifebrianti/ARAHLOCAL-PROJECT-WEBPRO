<?php

namespace App\Services\Booking;

use App\Exceptions\BookingException;
use App\Models\Booking;
use App\Models\GuideProfile;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payment\RefundService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Inti proses booking: kuotasi harga, membuat booking tanpa double booking,
 * pembatalan + refund, kedaluwarsa slot, dan penandaan booking selesai.
 */
class BookingService
{
    public function __construct(
        private AvailabilityService $availability,
        private BookingNotifier $notifier,
        private RefundService $refunds,
    ) {
    }

    /* ----------------------------- Kuotasi ----------------------------- */

    /**
     * Validasi jadwal + hitung harga TANPA menyimpan apa pun.
     */
    public function quote(GuideProfile $guide, array $data): array
    {
        $this->assertGuideBookable($guide);

        [$startLocal, $endLocal] = $this->parseSchedule(
            $guide,
            $data['date'],
            $data['start_time'],
            (int) $data['duration_hours']
        );

        $this->availability->assertBookable(
            $guide,
            TimezoneResolver::toApp($startLocal),
            TimezoneResolver::toApp($endLocal)
        );

        $pricing = $this->pricing($guide, (int) $data['duration_hours'], (bool) ($data['include_transport'] ?? false));

        $tz = TimezoneResolver::forGuide($guide);

        return [
            'pricing'    => $pricing,
            'schedule'   => [
                'date'           => $startLocal->toDateString(),
                'start_time'     => $startLocal->format('H:i'),
                'end_time'       => $endLocal->format('H:i'),
                'timezone'       => TimezoneResolver::label($tz),
                'timezone_short' => TimezoneResolver::shortLabel($tz),
                'duration_hours' => (int) $data['duration_hours'],
                'guests'         => (int) $data['guests'],
            ],
            'usd_estimate' => (int) round($pricing['total'] / max(1, (int) config('booking.usd_rate', 16000))),
        ];
    }

    /* ---------------------------- Buat booking ---------------------------- */

    /**
     * Membuat booking berstatus pending dan menahan slot selama hold_minutes.
     *
     * Anti double booking: baris guide dikunci (SELECT ... FOR UPDATE) sehingga
     * dua permintaan untuk guide yang sama dieksekusi bergantian; yang kedua
     * akan melihat booking pertama saat pemeriksaan bentrok.
     */
    public function create(User $traveler, GuideProfile $guide, array $data): Booking
    {
        $hours = (int) $data['duration_hours'];

        $booking = DB::transaction(function () use ($traveler, $guide, $data, $hours) {
            $lockedGuide = GuideProfile::query()
                ->whereKey($guide->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->assertGuideBookable($lockedGuide);

            $pendingCount = Booking::query()
                ->where('traveler_id', $traveler->id)
                ->where('status', Booking::STATUS_PENDING)
                ->where('expires_at', '>', now())
                ->count();

            if ($pendingCount >= (int) config('booking.max_pending_per_traveler', 3)) {
                throw new BookingException(
                    'Anda memiliki terlalu banyak booking yang belum dibayar. Selesaikan atau batalkan salah satunya terlebih dahulu.',
                    429
                );
            }

            [$startLocal, $endLocal] = $this->parseSchedule($lockedGuide, $data['date'], $data['start_time'], $hours);

            $startApp = TimezoneResolver::toApp($startLocal);
            $endApp   = TimezoneResolver::toApp($endLocal);

            $this->availability->assertBookable($lockedGuide, $startApp, $endApp);

            $pricing = $this->pricing($lockedGuide, $hours, (bool) ($data['include_transport'] ?? false));

            return Booking::create([
                'booking_code'         => $this->generateCode(),
                'traveler_id'          => $traveler->id,
                'guide_id'             => $lockedGuide->id,
                'starts_at'            => $startApp,
                'ends_at'              => $endApp,
                'duration_hours'       => $hours,
                'guests'               => (int) $data['guests'],
                'hourly_rate_snapshot' => $pricing['hourly_rate'],
                'subtotal_amount'      => $pricing['guide_fee'],
                'service_fee_amount'   => $pricing['service_fee'],
                'transport_fee_amount' => $pricing['transport_fee'],
                'includes_transport'   => $pricing['transport_fee'] > 0,
                'total_amount'         => $pricing['total'],
                'currency'             => $lockedGuide->currency ?: 'IDR',
                'status'               => Booking::STATUS_PENDING,
                'payment_status'       => Booking::PAYMENT_UNPAID,
                'expires_at'           => now()->addMinutes((int) config('booking.hold_minutes', 30)),
                'meeting_point'        => $data['meeting_point'],
                'notes'                => $data['notes'] ?? null,
            ]);
        });

        $booking->load('guide');
        $this->notifier->created($booking);

        return $booking;
    }

    /* ---------------------------- Pembatalan ---------------------------- */

    /**
     * Pratinjau kebijakan refund (tidak mengubah data).
     */
    public function cancellationPreview(Booking $booking): array
    {
        if (! $booking->isCancellable()) {
            throw new BookingException('Booking ini tidak dapat dibatalkan.', 409);
        }

        if ($booking->isPending()) {
            return [
                'paid'    => false,
                'percent' => 0,
                'amount'  => 0,
                'label'   => 'Booking belum dibayar — dapat dibatalkan tanpa biaya.',
            ];
        }

        $evaluation = CancellationPolicy::fromConfig()->evaluate(
            (int) $booking->total_amount,
            $booking->starts_at->getTimestamp(),
            time()
        );

        return ['paid' => true] + $evaluation;
    }

    /**
     * Membatalkan booking. Booking yang sudah dibayar otomatis diproses refund
     * sesuai kebijakan pembatalan.
     */
    public function cancel(Booking $booking, string $by = 'traveler', ?string $reason = null): Booking
    {
        $result = DB::transaction(function () use ($booking, $by, $reason) {
            /** @var Booking $locked */
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isCancellable()) {
                throw new BookingException('Booking ini tidak dapat dibatalkan.', 409);
            }

            $wasPaid = $locked->isConfirmed();
            $percent = 0;

            if ($wasPaid) {
                $percent = CancellationPolicy::fromConfig()->percentFor(
                    $locked->starts_at->getTimestamp(),
                    time()
                );
            }

            // Pembayaran yang masih menunggu otomatis dianggap gagal/batal.
            $locked->payments()
                ->where('status', Payment::STATUS_PENDING)
                ->update([
                    'status'         => Payment::STATUS_FAILED,
                    'failure_reason' => 'Booking dibatalkan',
                ]);

            $locked->update([
                'status'              => Booking::STATUS_CANCELLED,
                'payment_status'      => $wasPaid ? $locked->payment_status : Booking::PAYMENT_UNPAID,
                'cancelled_at'        => now(),
                'cancelled_by'        => $by,
                'cancellation_reason' => $reason ?: ($by === 'system' ? 'Dibatalkan sistem' : 'Dibatalkan oleh traveler'),
            ]);

            $refund = null;

            if ($wasPaid) {
                $payment = $locked->paidPayment();

                if ($payment) {
                    $refund = $this->refunds->refund(
                        $locked,
                        $payment,
                        $percent,
                        'Pembatalan booking ' . $locked->booking_code
                    );
                }
            }

            return ['wasPaid' => $wasPaid, 'refund' => $refund];
        });

        $booking->refresh();

        $note = '';

        if ($result['wasPaid']) {
            $note = $result['refund']
                ? 'Refund sedang diproses sesuai kebijakan pembatalan.'
                : 'Tidak ada dana yang dikembalikan sesuai kebijakan pembatalan.';
        }

        $this->notifier->cancelled($booking, $note);

        return $booking;
    }

    /* ---------------------- Sinkronisasi status otomatis ---------------------- */

    /** Jalankan semua pembaruan status (aman dipanggil berulang). */
    public function syncStatuses(?int $travelerId = null): void
    {
        $this->expireStale($travelerId);
        $this->completeFinished($travelerId);
    }

    /** Lepaskan slot milik booking yang batas waktu bayarnya habis. */
    public function expireStale(?int $travelerId = null): int
    {
        $ids = Booking::query()
            ->where('status', Booking::STATUS_PENDING)
            ->where('expires_at', '<=', now())
            ->when($travelerId, fn ($q) => $q->where('traveler_id', $travelerId))
            ->pluck('id');

        $count = 0;

        foreach ($ids as $id) {
            $expired = null;

            DB::transaction(function () use ($id, &$expired) {
                $booking = Booking::query()->whereKey($id)->lockForUpdate()->first();

                if (! $booking || ! $booking->isPending() || $booking->expires_at->isFuture()) {
                    return;
                }

                $booking->payments()
                    ->where('status', Payment::STATUS_PENDING)
                    ->update(['status' => Payment::STATUS_EXPIRED, 'updated_at' => now()]);

                $booking->update([
                    'status'              => Booking::STATUS_EXPIRED,
                    'payment_status'      => Booking::PAYMENT_UNPAID,
                    'cancelled_at'        => now(),
                    'cancelled_by'        => 'system',
                    'cancellation_reason' => 'Batas waktu pembayaran habis',
                ]);

                $expired = $booking;
            });

            if ($expired) {
                $this->notifier->expired($expired);
                $count++;
            }
        }

        return $count;
    }

    /** Tandai booking confirmed yang jam selesainya sudah lewat sebagai completed. */
    public function completeFinished(?int $travelerId = null): int
    {
        $bookings = Booking::query()
            ->where('status', Booking::STATUS_CONFIRMED)
            ->where('ends_at', '<=', now())
            ->when($travelerId, fn ($q) => $q->where('traveler_id', $travelerId))
            ->get();

        foreach ($bookings as $booking) {
            $booking->update([
                'status'       => Booking::STATUS_COMPLETED,
                'completed_at' => now(),
            ]);

            $this->notifier->completed($booking);
        }

        return $bookings->count();
    }

    /* ------------------------------ Util ------------------------------ */

    public function pricing(GuideProfile $guide, int $hours, bool $includeTransport): array
    {
        return PriceCalculator::fromConfig((int) round((float) $guide->hourly_rate), $hours, $includeTransport);
    }

    /** @return array{0: Carbon, 1: Carbon} waktu mulai & selesai dalam zona waktu guide */
    private function parseSchedule(GuideProfile $guide, string $date, string $time, int $hours): array
    {
        $tz    = TimezoneResolver::forGuide($guide);
        $start = Carbon::createFromFormat('Y-m-d H:i', "{$date} {$time}", $tz);

        if ($start === false) {
            throw new BookingException('Format tanggal atau jam tidak valid.');
        }

        return [$start, $start->copy()->addHours($hours)];
    }

    private function assertGuideBookable(GuideProfile $guide): void
    {
        if (! $guide->is_active) {
            throw new BookingException('Pemandu ini sedang tidak menerima pemesanan.', 409);
        }

        if ((float) $guide->hourly_rate <= 0) {
            throw new BookingException('Tarif pemandu belum diatur, pemesanan belum dapat dilakukan.', 409);
        }
    }

    private function generateCode(): string
    {
        do {
            $code = 'ARH-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }
}
