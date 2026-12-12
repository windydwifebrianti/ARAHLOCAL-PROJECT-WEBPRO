<?php

namespace App\Services\Payment;

use App\Exceptions\BookingException;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Booking\BookingNotifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Alur pembayaran:
 *
 *   initiate()            -> buat Payment(pending) + instruksi bayar dari gateway
 *   handleNotification()  -> SATU-SATUNYA tempat status pembayaran berubah
 *                            (dipanggil webhook gateway / tombol simulasi)
 *
 * Tombol "Bayar" di halaman checkout TIDAK pernah menandai lunas. Booking baru
 * berstatus confirmed setelah notifikasi gateway yang valid dan nominalnya cocok.
 */
class PaymentService
{
    public function __construct(
        private BookingNotifier $notifier,
        private RefundService $refunds,
    ) {
    }

    /* ----------------------------- Inisiasi ----------------------------- */

    public function initiate(Booking $booking, string $method): Payment
    {
        if (! array_key_exists($method, (array) config('payment.methods'))) {
            throw new BookingException('Metode pembayaran tidak tersedia.');
        }

        return DB::transaction(function () use ($booking, $method) {
            /** @var Booking $locked */
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isPayable()) {
                throw new BookingException('Waktu pembayaran booking ini sudah habis atau booking tidak dapat dibayar.', 409);
            }

            // Hanya satu tagihan aktif: tagihan lama diganti metode baru.
            $locked->payments()
                ->where('status', Payment::STATUS_PENDING)
                ->update([
                    'status'         => Payment::STATUS_FAILED,
                    'failure_reason' => 'Diganti dengan metode pembayaran lain',
                ]);

            $payment = Payment::create([
                'payment_code' => 'PAY-' . now()->format('ymd') . '-' . strtoupper(Str::random(8)),
                'booking_id'   => $locked->id,
                'method'       => $method,
                'provider'     => config('payment.driver', 'simulator'),
                'amount'       => (int) $locked->total_amount, // nominal dari DB, bukan dari browser
                'currency'     => $locked->currency,
                'status'       => Payment::STATUS_PENDING,
                'expires_at'   => $locked->expires_at,
            ]);

            $charge = GatewayFactory::make()->charge($payment, $locked);

            $payment->update([
                'provider_reference'  => $charge['provider_reference'],
                'payment_instruction' => $charge['instruction'],
            ]);

            $locked->update(['payment_status' => Booking::PAYMENT_PENDING]);

            return $payment->refresh();
        });
    }

    /* ----------------------- Notifikasi gateway ----------------------- */

    /**
     * Memproses notifikasi pembayaran. Idempoten: notifikasi yang sama boleh
     * dikirim berulang kali tanpa efek ganda.
     *
     * @return array{result: string, payment: Payment}
     * @throws BookingException
     */
    public function handleNotification(array $payload): array
    {
        $gateway = GatewayFactory::make();

        if (! $gateway->verifySignature($payload)) {
            throw new BookingException('Tanda tangan notifikasi tidak valid.', 403);
        }

        $notify = DB::transaction(function () use ($payload) {
            /** @var Payment|null $payment */
            $payment = Payment::query()
                ->where('payment_code', (string) ($payload['payment_code'] ?? ''))
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                throw new BookingException('Pembayaran tidak ditemukan.', 404);
            }

            // Nominal dari gateway wajib sama dengan nominal tagihan.
            if ((int) ($payload['gross_amount'] ?? -1) !== (int) $payment->amount) {
                throw new BookingException('Nominal pembayaran tidak sesuai tagihan.', 422);
            }

            $incoming = $this->mapStatus((string) ($payload['transaction_status'] ?? ''));

            if ($incoming === null) {
                return ['result' => 'ignored', 'payment' => $payment, 'event' => null];
            }

            // Idempoten: status akhir tidak boleh diubah oleh notifikasi lain.
            if ($payment->isFinal()) {
                return ['result' => 'duplicate', 'payment' => $payment, 'event' => null];
            }

            /** @var Booking $booking */
            $booking = Booking::query()->whereKey($payment->booking_id)->lockForUpdate()->firstOrFail();

            $payment->gateway_payload = $payload;

            if ($incoming === Payment::STATUS_PAID) {
                $payment->status  = Payment::STATUS_PAID;
                $payment->paid_at = now();
                $payment->save();

                $booking->payment_status = Booking::PAYMENT_PAID;

                if ($booking->isPending() && ($booking->expires_at === null || $booking->expires_at->isFuture())) {
                    $booking->status       = Booking::STATUS_CONFIRMED;
                    $booking->confirmed_at = now();
                    $booking->save();

                    return ['result' => 'paid', 'payment' => $payment, 'event' => 'paid', 'booking' => $booking];
                }

                // Dana masuk setelah booking kedaluwarsa/dibatalkan -> kembalikan 100%.
                $booking->save();

                $this->refunds->refund($booking, $payment, 100, 'Pembayaran diterima setelah booking tidak aktif');

                return ['result' => 'late_refunded', 'payment' => $payment, 'event' => null];
            }

            $payment->status         = $incoming; // failed | expired
            $payment->failure_reason = $incoming === Payment::STATUS_EXPIRED
                ? 'Waktu pembayaran habis'
                : 'Pembayaran ditolak/dibatalkan gateway';
            $payment->save();

            if ($booking->isPending()) {
                $booking->update(['payment_status' => Booking::PAYMENT_UNPAID]);
            }

            return ['result' => $incoming, 'payment' => $payment, 'event' => 'failed', 'booking' => $booking];
        });

        if (($notify['event'] ?? null) === 'paid') {
            $this->notifier->paid($notify['booking']);
        } elseif (($notify['event'] ?? null) === 'failed') {
            $this->notifier->paymentFailed($notify['booking']);
        }

        return ['result' => $notify['result'], 'payment' => $notify['payment']];
    }

    /* ----------------------- Simulasi (non-production) ----------------------- */

    /**
     * Meniru gateway yang mengirim webhook. Payload ditandatangani lalu diproses
     * oleh handleNotification() — jalur yang sama dengan webhook asli.
     */
    public function simulate(Payment $payment, string $outcome): array
    {
        if (! config('payment.simulator_enabled') || config('payment.driver') !== 'simulator') {
            throw new BookingException('Simulasi pembayaran dinonaktifkan.', 403);
        }

        if ($payment->isFinal()) {
            throw new BookingException('Pembayaran ini sudah diproses.', 409);
        }

        if ($payment->expires_at && $payment->expires_at->isPast()) {
            throw new BookingException('Waktu pembayaran sudah habis.', 409);
        }

        $status = $outcome === 'success' ? 'settlement' : 'deny';

        $payload = (new SimulatorGateway())->buildNotification($payment, $status);

        return $this->handleNotification($payload);
    }

    private function mapStatus(string $gatewayStatus): ?string
    {
        return match (strtolower($gatewayStatus)) {
            'settlement', 'capture', 'paid', 'success' => Payment::STATUS_PAID,
            'deny', 'cancel', 'failure', 'failed'      => Payment::STATUS_FAILED,
            'expire', 'expired'                        => Payment::STATUS_EXPIRED,
            default                                    => null,
        };
    }
}
