<?php

namespace App\Services\Payment;

use App\Exceptions\BookingException;

final class GatewayFactory
{
    public static function make(): PaymentGateway
    {
        return match (config('payment.driver', 'simulator')) {
            'simulator' => new SimulatorGateway(),
            default     => throw new BookingException('Driver pembayaran belum dikonfigurasi.', 500),
        };
    }
}
