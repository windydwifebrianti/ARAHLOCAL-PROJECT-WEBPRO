<?php

namespace App\Services\Booking;

use App\Exceptions\BookingException;
use App\Models\Booking;
use App\Models\GuideAvailability;
use App\Models\GuideProfile;
use App\Models\GuideScheduleException;
use App\Support\Intervals;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Menghitung ketersediaan guide.
 *
 * Rumus jadwal pada satu tanggal lokal guide:
 *   jam kerja  = jam mingguan (guide_availabilities) + jam tambahan (exception tersedia)
 *   jam kerja  = jam kerja - blokir (exception tidak tersedia)
 *   jam kosong = jam kerja - booking yang memblokir (confirmed/completed/pending-masih-ditahan)
 *
 * Jika guide belum punya satu pun baris di guide_availabilities, dipakai jam
 * bawaan config('booking.default_hours') agar sistem tetap bisa didemokan.
 */
class AvailabilityService
{
    private const DAY_NAMES = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    private const MONTH_NAMES = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    /**
     * Muat semua data yang dibutuhkan untuk rentang waktu tertentu (sekali query).
     */
    public function context(
        GuideProfile $guide,
        CarbonInterface $fromUtc,
        CarbonInterface $toUtc,
        ?int $excludeBookingId = null
    ): array {
        $tz = TimezoneResolver::forGuide($guide);

        $weeklyAll = GuideAvailability::query()
            ->where('guide_id', $guide->id)
            ->get();

        $activeWeekly = $weeklyAll->where('is_active', true);

        $fromLocal = Carbon::instance($fromUtc)->setTimezone($tz)->toDateString();
        $toLocal   = Carbon::instance($toUtc)->setTimezone($tz)->toDateString();

        $exceptions = GuideScheduleException::query()
            ->where('guide_id', $guide->id)
            ->whereBetween('exception_date', [$fromLocal, $toLocal])
            ->get()
            ->groupBy(fn (GuideScheduleException $e) => $e->exception_date->format('Y-m-d'));

        $buffer = (int) config('booking.buffer_minutes', 0) * 60;

        $busy = Booking::query()
            ->blocking()
            ->where('guide_id', $guide->id)
            ->where('starts_at', '<', TimezoneResolver::toApp($toUtc))
            ->where('ends_at', '>', TimezoneResolver::toApp($fromUtc))
            ->when($excludeBookingId, fn ($q) => $q->where('id', '!=', $excludeBookingId))
            ->get(['starts_at', 'ends_at'])
            ->map(fn (Booking $b) => [
                $b->starts_at->getTimestamp() - $buffer,
                $b->ends_at->getTimestamp() + $buffer,
            ])
            ->all();

        return [
            'tz'         => $tz,
            // Jadwal mingguan dipakai hanya jika ada baris yang aktif;
            // jika tidak ada sama sekali, dipakai jam bawaan (default_hours).
            'hasWeekly'  => $activeWeekly->isNotEmpty(),
            'weekly'     => $activeWeekly->groupBy('day_of_week'),
            'exceptions' => $exceptions,
            'busy'       => $busy,
        ];
    }

    /**
     * Jam kerja & jam kosong pada tanggal lokal guide (Y-m-d).
     *
     * @return array{working: array, free: array}
     */
    public function intervalsFor(array $ctx, string $localDate): array
    {
        $tz       = $ctx['tz'];
        $dayStart = CarbonImmutable::createFromFormat('Y-m-d H:i:s', $localDate . ' 00:00:00', $tz);
        $dayStartTs = $dayStart->getTimestamp();
        $dayEndTs   = $dayStart->addDay()->getTimestamp();
        $dayOfWeek  = $dayStart->dayOfWeek;

        $defaults = (array) config('booking.default_hours');
        $windows  = [];
        $blocks   = [];

        if ($ctx['hasWeekly']) {
            /** @var Collection $rows */
            $rows = $ctx['weekly']->get($dayOfWeek, collect());

            foreach ($rows as $row) {
                $windows[] = $this->range($localDate, $row->start_time, $row->end_time, $tz, $dayEndTs);
            }
        } else {
            $windows[] = $this->range($localDate, $defaults['start'], $defaults['end'], $tz, $dayEndTs);
        }

        /** @var Collection $exceptions */
        $exceptions = $ctx['exceptions']->get($localDate, collect());

        foreach ($exceptions as $exception) {
            $hasHours = $exception->start_time && $exception->end_time;

            if ($exception->is_available) {
                $windows[] = $hasHours
                    ? $this->range($localDate, $exception->start_time, $exception->end_time, $tz, $dayEndTs)
                    : $this->range($localDate, $defaults['start'], $defaults['end'], $tz, $dayEndTs);
            } else {
                $blocks[] = $hasHours
                    ? $this->range($localDate, $exception->start_time, $exception->end_time, $tz, $dayEndTs)
                    : [$dayStartTs, $dayEndTs];
            }
        }

        $working = Intervals::subtract($windows, $blocks);
        $free    = Intervals::subtract($working, $ctx['busy']);

        return ['working' => $working, 'free' => $free];
    }

    /**
     * Daftar jam mulai yang valid pada tanggal lokal guide untuk durasi tertentu.
     *
     * @return array<int, array{time:string, end:string}>
     */
    public function availableStartTimes(array $ctx, string $localDate, int $hours, ?int $nowTs = null): array
    {
        $tz         = $ctx['tz'];
        $nowTs    ??= time();
        $minStartTs = $nowTs + ((int) config('booking.min_lead_hours', 6)) * 3600;
        $maxStartTs = $nowTs + ((int) config('booking.max_advance_days', 180)) * 86400;
        $stepSec    = max(1, (int) config('booking.slot_step_minutes', 60)) * 60;
        $durationSec = $hours * 3600;

        $dayStart   = CarbonImmutable::createFromFormat('Y-m-d H:i:s', $localDate . ' 00:00:00', $tz);
        $dayStartTs = $dayStart->getTimestamp();
        $dayEndTs   = $dayStart->addDay()->getTimestamp();

        $slots = [];

        foreach ($this->intervalsFor($ctx, $localDate)['free'] as [$freeStart, $freeEnd]) {
            $offset    = $freeStart - $dayStartTs;
            $candidate = $dayStartTs + ((int) ceil($offset / $stepSec)) * $stepSec;

            while ($candidate + $durationSec <= $freeEnd) {
                if (
                    $candidate >= $minStartTs
                    && $candidate <= $maxStartTs
                    && $candidate + $durationSec <= $dayEndTs
                ) {
                    $slots[] = [
                        'time' => Carbon::createFromTimestamp($candidate, $tz)->format('H:i'),
                        'end'  => Carbon::createFromTimestamp($candidate + $durationSec, $tz)->format('H:i'),
                    ];
                }

                $candidate += $stepSec;
            }
        }

        return $slots;
    }

    /** Jam mulai untuk satu tanggal (dipakai endpoint /slots). */
    public function slotsForDate(GuideProfile $guide, string $localDate, int $hours): array
    {
        $tz     = TimezoneResolver::forGuide($guide);
        $dayUtc = CarbonImmutable::createFromFormat('Y-m-d H:i:s', $localDate . ' 00:00:00', $tz)->utc();

        $ctx = $this->context($guide, $dayUtc, $dayUtc->addDay());

        return $this->availableStartTimes($ctx, $localDate, $hours);
    }

    /**
     * Kalender beberapa hari ke depan untuk halaman checkout.
     *
     * @return array<int, array<string, mixed>>
     */
    public function calendar(GuideProfile $guide, int $hours): array
    {
        $tz    = TimezoneResolver::forGuide($guide);
        $days  = (int) config('booking.calendar_days', 14);
        $today = CarbonImmutable::now($tz)->startOfDay();

        $ctx = $this->context($guide, $today->utc(), $today->addDays($days + 1)->utc());

        $result = [];

        for ($i = 0; $i < $days; $i++) {
            $day  = $today->addDays($i);
            $date = $day->format('Y-m-d');

            $starts    = $this->availableStartTimes($ctx, $date, $hours);
            $intervals = $this->intervalsFor($ctx, $date);

            $status = match (true) {
                count($starts) > 0              => 'available',
                count($intervals['working']) === 0 => 'off',
                default                         => 'full',
            };

            $result[] = [
                'date'        => $date,
                'day_label'   => self::DAY_NAMES[$day->dayOfWeek],
                'day_number'  => $day->day,
                'month_label' => self::MONTH_NAMES[$day->month],
                'status'      => $status,
                'status_label' => match ($status) {
                    'available' => 'Tersedia',
                    'off'       => 'Libur',
                    default     => 'Penuh',
                },
            ];
        }

        return $result;
    }

    /**
     * Pemeriksaan FINAL sebelum menyimpan booking. Panggil di dalam transaksi
     * setelah baris guide dikunci (lockForUpdate) agar tidak ada double booking.
     *
     * @throws BookingException
     */
    public function assertBookable(
        GuideProfile $guide,
        CarbonInterface $startUtc,
        CarbonInterface $endUtc,
        ?int $excludeBookingId = null
    ): void {
        $tz         = TimezoneResolver::forGuide($guide);
        $startLocal = Carbon::instance($startUtc)->setTimezone($tz);
        $endLocal   = Carbon::instance($endUtc)->setTimezone($tz);

        $nowTs   = time();
        $startTs = $startUtc->getTimestamp();
        $endTs   = $endUtc->getTimestamp();

        $leadHours = (int) config('booking.min_lead_hours', 6);

        if ($startTs < $nowTs + $leadHours * 3600) {
            throw new BookingException("Pemesanan minimal {$leadHours} jam sebelum tur dimulai.");
        }

        if ($startTs > $nowTs + ((int) config('booking.max_advance_days', 180)) * 86400) {
            throw new BookingException('Tanggal terlalu jauh ke depan untuk dipesan.');
        }

        $step = max(1, (int) config('booking.slot_step_minutes', 60));

        if (((int) $startLocal->format('i') + (int) $startLocal->format('G') * 60) % $step !== 0) {
            throw new BookingException('Jam mulai tidak valid. Pilih jam dari daftar yang tersedia.');
        }

        $nextMidnightTs = $startLocal->copy()->startOfDay()->addDay()->getTimestamp();

        if ($endTs > $nextMidnightTs) {
            throw new BookingException('Tur harus selesai pada hari yang sama.');
        }

        $ctx = $this->context(
            $guide,
            $startUtc->copy()->subDay(),
            $endUtc->copy()->addDay(),
            $excludeBookingId
        );

        $intervals = $this->intervalsFor($ctx, $startLocal->toDateString());

        if (! Intervals::contains($intervals['free'], $startTs, $endTs)) {
            throw new BookingException(
                Intervals::contains($intervals['working'], $startTs, $endTs)
                    ? 'Jadwal tersebut sudah dipesan traveler lain. Silakan pilih jam atau tanggal lain.'
                    : 'Jadwal berada di luar jam layanan pemandu atau pemandu sedang libur.',
                409
            );
        }
    }

    /** Ubah "HH:MM[:SS]" pada tanggal lokal menjadi pasangan timestamp. */
    private function range(string $localDate, string $startTime, string $endTime, string $tz, int $dayEndTs): array
    {
        $start = CarbonImmutable::createFromFormat('Y-m-d H:i', $localDate . ' ' . substr($startTime, 0, 5), $tz)
            ->getTimestamp();
        $end = CarbonImmutable::createFromFormat('Y-m-d H:i', $localDate . ' ' . substr($endTime, 0, 5), $tz)
            ->getTimestamp();

        // "00:00" sebagai jam selesai berarti tengah malam (akhir hari).
        if ($end <= $start) {
            $end = $dayEndTs;
        }

        return [$start, $end];
    }
}
