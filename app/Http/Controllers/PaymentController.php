<?php

namespace App\Http\Controllers;

use App\Http\Requests\Booking\SimulatePaymentRequest;
use App\Http\Requests\Booking\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Booking\BookingService;
use App\Services\Payment\PaymentService;
use App\Support\BookingLabels;
use App\Support\BookingPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Pembayaran booking. Status pembayaran hanya berubah lewat webhook
 * (atau simulasinya) — bukan karena tombol checkout ditekan.
 */
class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $payments,
        private BookingService $bookings,
    ) {
    }

    /** POST /booking-api/bookings/{code}/payments — buat tagihan. */
    public function store(StorePaymentRequest $request, string $code): JsonResponse
    {
        $booking = $request->user()->bookings()->where('booking_code', $code)->firstOrFail();

        $payment = $this->payments->initiate($booking, $request->validated('method'));

        return response()->json([
            'message' => 'Tagihan pembayaran dibuat.',
            'payment' => $this->present($payment),
        ], 201);
    }

    /** GET /booking-api/payments/{paymentCode}/status — dipolling halaman checkout. */
    public function status(Request $request, string $paymentCode): JsonResponse
    {
        $this->bookings->syncStatuses($request->user()->id);

        $payment = $this->ownedPayment($request, $paymentCode);

        return response()->json([
            'payment' => $this->present($payment),
            'booking' => BookingPresenter::summary($payment->booking->load('guide')),
        ]);
    }

    /** POST /booking-api/payments/{paymentCode}/simulate — hanya non-production. */
    public function simulate(SimulatePaymentRequest $request, string $paymentCode): JsonResponse
    {
        $payment = $this->ownedPayment($request, $paymentCode);

        $outcome = $this->payments->simulate($payment, $request->validated('outcome'));

        $payment = $outcome['payment']->refresh();

        return response()->json([
            'result'  => $outcome['result'],
            'payment' => $this->present($payment),
            'booking' => BookingPresenter::summary($payment->booking->load('guide')),
        ]);
    }

    /**
     * POST /webhooks/payment — dipanggil server gateway (tanpa login & tanpa CSRF).
     * Keamanan: tanda tangan HMAC + pencocokan nominal di PaymentService.
     */
    public function webhook(Request $request): JsonResponse
    {
        $outcome = $this->payments->handleNotification($request->all());

        return response()->json(['status' => 'ok', 'result' => $outcome['result']]);
    }

    /* ------------------------------ Util ------------------------------ */

    private function ownedPayment(Request $request, string $paymentCode): Payment
    {
        return Payment::query()
            ->where('payment_code', $paymentCode)
            ->whereHas('booking', fn ($q) => $q->where('traveler_id', $request->user()->id))
            ->with('booking')
            ->firstOrFail();
    }

    private function present(Payment $payment): array
    {
        return [
            'code'         => $payment->payment_code,
            'method'       => $payment->method,
            'method_label' => BookingLabels::method($payment->method),
            'status'       => $payment->status,
            'status_label' => BookingLabels::payment($payment->status),
            'amount'       => (int) $payment->amount,
            'amount_formatted' => BookingLabels::money($payment->amount),
            'instruction'  => $payment->payment_instruction,
            'expires_at'   => $payment->expires_at?->toIso8601String(),
            'seconds_left' => $payment->expires_at ? max(0, $payment->expires_at->getTimestamp() - time()) : null,
            'simulator'    => (bool) config('payment.simulator_enabled'),
        ];
    }
}
