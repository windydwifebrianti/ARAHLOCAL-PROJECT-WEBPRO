<?php

namespace App\Services\Booking;

/**
 * Perhitungan harga SELALU di backend. Angka dari JavaScript tidak dipercaya.
 * Seluruh nilai dalam rupiah bulat.
 */
final class PriceCalculator
{
    public static function calculate(
        int $hourlyRate,
        int $hours,
        bool $includeTransport,
        float $serviceFeePercent,
        int $transportFee
    ): array {
        $guideFee     = $hourlyRate * $hours;
        $serviceFee   = (int) round($guideFee * $serviceFeePercent / 100);
        $transportAmt = $includeTransport ? $transportFee : 0;

        return [
            'hourly_rate'  => $hourlyRate,
            'hours'        => $hours,
            'guide_fee'    => $guideFee,
            'service_fee'  => $serviceFee,
            'transport_fee' => $transportAmt,
            'total'        => $guideFee + $serviceFee + $transportAmt,
        ];
    }

    public static function fromConfig(int $hourlyRate, int $hours, bool $includeTransport): array
    {
        return self::calculate(
            $hourlyRate,
            $hours,
            $includeTransport,
            (float) config('booking.service_fee_percent', 5),
            (int) config('booking.transport_fee', 400000)
        );
    }
}
