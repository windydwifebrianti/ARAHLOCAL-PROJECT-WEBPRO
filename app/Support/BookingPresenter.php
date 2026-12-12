<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Refund;
use App\Services\Booking\TimezoneResolver;
use Carbon\Carbon;

/**
 * Mengubah model Booking menjadi array siap pakai untuk JSON maupun Blade,
 * sehingga format tanggal/uang/label hanya ditulis di satu tempat.
 */
final class BookingPresenter
{
    private const DAYS = [
        0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
        4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu',
    ];

    private const MONTHS = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    public static function summary(Booking $booking, bool $withDetails = false): array
    {
        $guide = $booking->guide;
        $tz    = TimezoneResolver::forGuide($guide);

        $start = Carbon::instance($booking->starts_at)->setTimezone($tz);
        $end   = Carbon::instance($booking->ends_at)->setTimezone($tz);

        $secondsLeft = null;

        if ($booking->isPending() && $booking->expires_at) {
            $secondsLeft = max(0, $booking->expires_at->getTimestamp() - time());
        }

        $data = [
            'id'             => $booking->id,
            'code'           => $booking->booking_code,
            'status'         => $booking->status,
            'status_label'   => BookingLabels::status($booking->status),
            'status_class'   => BookingLabels::statusClass($booking->status),
            'status_icon'    => BookingLabels::statusIcon($booking->status),
            'payment_status' => $booking->payment_status,
            'payment_label'  => BookingLabels::payment($booking->payment_status),

            'guide' => [
                'id'     => $guide->id,
                'name'   => $guide->display_name,
                'region' => $guide->region_label,
                'photo'  => GuidePhoto::url($guide),
                'url'    => url('/guides/' . $guide->id),
            ],

            'date'        => $start->toDateString(),
            'date_label'  => self::DAYS[$start->dayOfWeek] . ', ' . $start->day . ' '
                . self::MONTHS[$start->month] . ' ' . $start->year,
            'start_time'  => $start->format('H:i'),
            'end_time'    => $end->format('H:i'),
            'timezone'    => TimezoneResolver::label($tz),
            'timezone_short' => TimezoneResolver::shortLabel($tz),

            'duration_hours'     => (int) $booking->duration_hours,
            'guests'             => (int) $booking->guests,
            'meeting_point'      => $booking->meeting_point,
            'notes'              => $booking->notes,
            'include_transport'  => (bool) $booking->includes_transport,

            'pricing' => [
                'hourly_rate'   => (int) $booking->hourly_rate_snapshot,
                'hours'         => (int) $booking->duration_hours,
                'guide_fee'     => (int) $booking->subtotal_amount,
                'service_fee'   => (int) $booking->service_fee_amount,
                'transport_fee' => (int) $booking->transport_fee_amount,
                'total'         => (int) $booking->total_amount,
            ],
            'total_formatted' => BookingLabels::money($booking->total_amount),

            'expires_at'    => $booking->expires_at?->toIso8601String(),
            'seconds_left'  => $secondsLeft,

            'can_pay'    => $booking->isPayable(),
            'can_cancel' => $booking->isCancellable(),

            'cancel_reason' => $booking->cancellation_reason,
            'cancelled_at'  => $booking->cancelled_at?->copy()->setTimezone($tz)->format('d M Y H:i'),

            'urls' => [
                'show' => url('/bookings/' . $booking->booking_code),
                'pay'  => url('/booking/' . $guide->id . '?resume=' . $booking->booking_code),
                'rebook' => url('/booking/' . $guide->id),
            ],
        ];

        if ($withDetails) {
            $data['can_review'] = $booking->isReviewable();
            $data['review_url'] = url('/guides/' . $guide->id . '?review_booking=' . $booking->booking_code . '#reviews');

            $data['payments'] = $booking->payments
                ->sortByDesc('id')
                ->map(fn (Payment $p) => [
                    'code'         => $p->payment_code,
                    'method'       => BookingLabels::method($p->method),
                    'status'       => $p->status,
                    'status_label' => BookingLabels::payment($p->status),
                    'amount'       => BookingLabels::money($p->amount),
                    'created'      => $p->created_at?->copy()->setTimezone($tz)->format('d M Y H:i'),
                    'paid'         => $p->paid_at?->copy()->setTimezone($tz)->format('d M Y H:i'),
                ])
                ->values()
                ->all();

            $data['refunds'] = $booking->refunds
                ->sortByDesc('id')
                ->map(fn (Refund $r) => [
                    'code'         => $r->refund_code,
                    'status'       => $r->status,
                    'status_label' => BookingLabels::refund($r->status),
                    'percentage'   => (int) $r->percentage,
                    'amount'       => BookingLabels::money($r->amount),
                    'processed'    => $r->processed_at?->copy()->setTimezone($tz)->format('d M Y H:i'),
                ])
                ->values()
                ->all();
        }

        return $data;
    }
}
