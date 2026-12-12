<?php

namespace App\Services\Booking;

/**
 * Kebijakan pembatalan & refund (tanpa ketergantungan framework).
 *
 * Default (config/booking.php):
 *   >= 48 jam sebelum tur  -> refund 100%
 *   24 - 48 jam            -> refund 50%
 *   < 24 jam               -> refund 0%
 */
final class CancellationPolicy
{
    /** @var array<int, array{min_hours:int, percent:int}> */
    private array $rules;

    public function __construct(array $rules)
    {
        usort($rules, static fn (array $a, array $b): int => $b['min_hours'] <=> $a['min_hours']);

        $this->rules = $rules;
    }

    public static function fromConfig(): self
    {
        return new self((array) config('booking.refund_rules', []));
    }

    public function hoursBefore(int $startsAt, int $now): float
    {
        return ($startsAt - $now) / 3600;
    }

    public function percentFor(int $startsAt, int $now): int
    {
        $hours = $this->hoursBefore($startsAt, $now);

        foreach ($this->rules as $rule) {
            if ($hours >= $rule['min_hours']) {
                return (int) $rule['percent'];
            }
        }

        return 0;
    }

    /**
     * @return array{percent:int, amount:int, hours_before:float, label:string}
     */
    public function evaluate(int $paidAmount, int $startsAt, int $now): array
    {
        $percent = $this->percentFor($startsAt, $now);

        return [
            'percent'      => $percent,
            'amount'       => (int) round($paidAmount * $percent / 100),
            'hours_before' => $this->hoursBefore($startsAt, $now),
            'label'        => match (true) {
                $percent >= 100 => 'Pembatalan gratis — refund 100%',
                $percent > 0    => "Pembatalan mendekati jadwal — refund {$percent}%",
                default         => 'Pembatalan kurang dari batas waktu — tidak ada refund',
            },
        ];
    }
}
