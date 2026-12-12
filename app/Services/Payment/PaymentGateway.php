<?php

namespace App\Services\Payment;

use App\Models\Booking;
use App\Models\Payment;

/**
 * Kontrak gateway pembayaran. Implementasi saat ini: SimulatorGateway.
 * Untuk gateway sungguhan (Midtrans/Xendit/dll.) cukup buat class baru yang
 * mengimplementasikan interface ini lalu daftarkan di GatewayFactory.
 */
interface PaymentGateway
{
    public function name(): string;

    /**
     * Membuat tagihan di gateway.
     *
     * @return array{provider_reference: string, instruction: array}
     */
    public function charge(Payment $payment, Booking $booking): array;

    /** Verifikasi tanda tangan notifikasi (webhook) dari gateway. */
    public function verifySignature(array $payload): bool;

    /**
     * Meminta pengembalian dana.
     *
     * @return array{success: bool, reference: ?string, message: ?string}
     */
    public function refund(Payment $payment, int $amount, string $reason): array;
}
