<?php

namespace App\Services\Payment;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Str;

/**
 * Gateway tiruan untuk demo. Tidak ada uang sungguhan yang bergerak.
 *
 * Meniru perilaku gateway nyata:
 *  - charge()  menghasilkan instruksi bayar (QR / nomor VA)
 *  - status pembayaran hanya berubah lewat NOTIFIKASI bertanda tangan,
 *    yaitu payload yang sama persis dengan format webhook gateway.
 */
class SimulatorGateway implements PaymentGateway
{
    public function name(): string
    {
        return 'simulator';
    }

    public function charge(Payment $payment, Booking $booking): array
    {
        $type = config("payment.methods.{$payment->method}.type", 'card');

        $instruction = match ($type) {
            'qr' => [
                'type'      => 'qr',
                'qr_string' => 'ARAHLOCAL-SIM-QRIS|' . $payment->payment_code . '|' . (int) $payment->amount,
                'note'      => 'Ini kode QR simulasi. Gunakan tombol simulasi di bawah untuk melanjutkan.',
            ],
            'va' => [
                'type'      => 'va',
                'bank'      => 'BCA (Simulasi)',
                'va_number' => '8801' . str_pad((string) (crc32($payment->payment_code) % 10000000000), 10, '0', STR_PAD_LEFT),
                'note'      => 'Ini nomor virtual account simulasi. Tidak dapat dibayar melalui bank sungguhan.',
            ],
            default => [
                'type' => 'card',
                'note' => 'Pembayaran kartu disimulasikan. Tidak ada data kartu yang diminta atau disimpan.',
            ],
        };

        return [
            'provider_reference' => 'SIM-' . strtoupper(Str::random(10)),
            'instruction'        => $instruction,
        ];
    }

    public function verifySignature(array $payload): bool
    {
        $expected = $this->signature(
            (string) ($payload['payment_code'] ?? ''),
            (string) ($payload['transaction_status'] ?? ''),
            (string) ($payload['gross_amount'] ?? '')
        );

        return hash_equals($expected, (string) ($payload['signature'] ?? ''));
    }

    public function refund(Payment $payment, int $amount, string $reason): array
    {
        return [
            'success'   => true,
            'reference' => 'SIM-RFD-' . strtoupper(Str::random(8)),
            'message'   => null,
        ];
    }

    /**
     * Membuat payload notifikasi lengkap dengan tanda tangan, seolah-olah
     * dikirim oleh gateway. Hanya dipakai tombol simulasi di non-production.
     */
    public function buildNotification(Payment $payment, string $transactionStatus): array
    {
        $amount = (string) (int) $payment->amount;

        return [
            'payment_code'       => $payment->payment_code,
            'transaction_status' => $transactionStatus,
            'gross_amount'       => $amount,
            'provider_reference' => $payment->provider_reference,
            'transaction_time'   => now()->toIso8601String(),
            'signature'          => $this->signature($payment->payment_code, $transactionStatus, $amount),
        ];
    }

    /** sha512(payment_code + status + gross_amount + server_key), gaya Midtrans. */
    private function signature(string $paymentCode, string $status, string $grossAmount): string
    {
        return hash('sha512', $paymentCode . $status . $grossAmount . config('payment.server_key'));
    }
}
