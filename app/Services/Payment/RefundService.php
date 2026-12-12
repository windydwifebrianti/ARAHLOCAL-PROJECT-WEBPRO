<?php

namespace App\Services\Payment;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Refund;
use App\Services\Booking\BookingNotifier;
use Illuminate\Support\Str;
use Throwable;

/**
 * Mengelola pengembalian dana. Dipanggil saat booking berbayar dibatalkan
 * (BookingService::cancel) atau saat pembayaran diterima terlambat.
 */
class RefundService
{
    public function __construct(private BookingNotifier $notifier)
    {
    }

    /**
     * @param int $percent persentase refund hasil CancellationPolicy (0-100)
     * @return Refund|null null bila nominal refund 0 (tidak ada dana kembali)
     */
    public function refund(Booking $booking, Payment $payment, int $percent, string $reason): ?Refund
    {
        $percent = max(0, min(100, $percent));
        $amount  = (int) round(((float) $payment->amount) * $percent / 100);

        // Tidak melebihi sisa dana yang belum direfund.
        $amount = min($amount, (int) ((float) $payment->amount - (float) $payment->refunded_amount));

        if ($amount <= 0) {
            return null;
        }

        $refund = Refund::create([
            'refund_code' => 'RFD-' . now()->format('ymd') . '-' . strtoupper(Str::random(6)),
            'booking_id'  => $booking->id,
            'payment_id'  => $payment->id,
            'amount'      => $amount,
            'percentage'  => $percent,
            'currency'    => $payment->currency,
            'status'      => Refund::STATUS_PENDING,
            'reason'      => $reason,
        ]);

        try {
            $result = GatewayFactory::make()->refund($payment, $amount, $reason);
        } catch (Throwable $e) {
            report($e);
            $result = ['success' => false, 'reference' => null, 'message' => $e->getMessage()];
        }

        if (! $result['success']) {
            $refund->update(['status' => Refund::STATUS_FAILED]);
            $booking->update(['payment_status' => Booking::PAYMENT_REFUND_PENDING]);

            return $refund;
        }

        $refund->update([
            'status'             => Refund::STATUS_PROCESSED,
            'provider_reference' => $result['reference'],
            'processed_at'       => now(),
        ]);

        $totalRefunded = (float) $payment->refunded_amount + $amount;
        $fullyRefunded = $totalRefunded >= (float) $payment->amount;

        $payment->update([
            'refunded_amount' => $totalRefunded,
            'status'          => $fullyRefunded ? Payment::STATUS_REFUNDED : Payment::STATUS_PARTIALLY_REFUNDED,
        ]);

        $booking->update([
            'payment_status' => $fullyRefunded
                ? Booking::PAYMENT_REFUNDED
                : Booking::PAYMENT_PARTIALLY_REFUNDED,
        ]);

        $this->notifier->refunded($booking, $amount, $percent);

        return $refund;
    }
}
