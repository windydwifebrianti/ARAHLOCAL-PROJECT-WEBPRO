<?php

namespace App\Http\Controllers;

use App\Http\Requests\Booking\CancelBookingRequest;
use App\Http\Requests\Booking\QuoteBookingRequest;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Models\Booking;
use App\Models\GuideProfile;
use App\Models\Review;
use App\Services\Booking\AvailabilityService;
use App\Services\Booking\BookingService;
use App\Services\Booking\TimezoneResolver;
use App\Support\BookingPresenter;
use App\Support\GuidePhoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;

/**
 * Booking Traveler: checkout, kalender/slot, kuotasi harga, riwayat,
 * detail, dan pembatalan. Semua query dibatasi pada traveler yang login.
 */
class BookingController extends Controller
{
    public function __construct(
        private BookingService $bookings,
        private AvailabilityService $availability,
    ) {
    }

    /* ------------------------------ Halaman ------------------------------ */

    /** GET /booking/{guide?} — halaman checkout 3 langkah. */
    public function checkout(Request $request, ?string $guide = null): View|RedirectResponse
    {
        if ($guide === null || $guide === '') {
            return redirect()->route('guides.index')
                ->with('status', 'Pilih pemandu terlebih dahulu untuk membuat pemesanan.');
        }

        $guideModel = $this->findGuide($guide);
        $user       = $request->user();

        $this->bookings->syncStatuses($user->id);

        $tz = TimezoneResolver::forGuide($guideModel);

        // Lanjutkan booking yang belum dibayar (?resume=KODE).
        $resume = null;

        if ($code = $request->query('resume')) {
            $pending = $user->bookings()
                ->where('booking_code', $code)
                ->where('guide_id', $guideModel->id)
                ->with('guide')
                ->first();

            if ($pending && $pending->isPayable()) {
                $resume = BookingPresenter::summary($pending);
            }
        }

        $ratingAverage = Review::query()
            ->where('guide_id', $guideModel->id)
            ->where('moderation_status', 'published')
            ->avg('rating');

        $bootstrap = [
            'guideId'   => $guideModel->id,
            'hourlyRate' => (int) round((float) $guideModel->hourly_rate),
            'timezone'  => TimezoneResolver::label($tz),
            'durations' => array_values((array) config('booking.duration_options')),
            'maxGuests' => (int) config('booking.max_guests', 6),
            'transportFee' => (int) config('booking.transport_fee'),
            'simulator' => (bool) config('payment.simulator_enabled'),
            'prefill'   => [
                'date'   => $request->query('date'),
                'hours'  => $request->query('hours'),
                'guests' => $request->query('guests'),
                'addon'  => $request->query('addon') === '1',
            ],
            'resume'    => $resume,
            'routes'    => [
                'calendar'      => route('booking-api.calendar', $guideModel->id),
                'slots'         => route('booking-api.slots', $guideModel->id),
                'quote'         => route('booking-api.quote'),
                'store'         => route('booking-api.bookings.store'),
                'cancelBase'    => url('/booking-api/bookings'),
                'paymentsBase'  => url('/booking-api/payments'),
                'bookingsIndex' => route('bookings.index'),
                'login'         => route('login'),
            ],
        ];

        return view('booking.checkout', [
            'guide'         => $guideModel,
            'photo'         => GuidePhoto::url($guideModel),
            'timezoneLabel' => TimezoneResolver::label($tz),
            'ratingAverage' => $ratingAverage ? round((float) $ratingAverage, 2) : null,
            'methods'       => config('payment.methods'),
            'durations'     => config('booking.duration_options'),
            'maxGuests'     => (int) config('booking.max_guests', 6),
            'transportFee'  => (int) config('booking.transport_fee'),
            'bootstrap'     => $bootstrap,
        ]);
    }

    /** GET /bookings — riwayat booking (filter status + pagination). */
    public function index(Request $request): View
    {
        $user = $request->user();

        $this->bookings->syncStatuses($user->id);

        $filter = (string) $request->query('status', 'all');

        $query = $user->bookings()->with('guide')->latest('starts_at');

        $groups = [
            'pending'   => [Booking::STATUS_PENDING],
            'confirmed' => [Booking::STATUS_CONFIRMED],
            'completed' => [Booking::STATUS_COMPLETED],
            'cancelled' => [Booking::STATUS_CANCELLED, Booking::STATUS_EXPIRED],
        ];

        if (isset($groups[$filter])) {
            $query->whereIn('status', $groups[$filter]);
        } else {
            $filter = 'all';
        }

        $paginator = $query->paginate(8)->withQueryString();

        $paginator->getCollection()->transform(function (Booking $booking) {
            $data = BookingPresenter::summary($booking);
            $data['can_review'] = $booking->isReviewable();
            $data['review_url'] = url('/guides/' . $booking->guide_id . '?review_booking=' . $booking->booking_code . '#reviews');

            return $data;
        });

        return view('bookings.index', [
            'bookings' => $paginator,
            'filter'   => $filter,
            'tabs'     => [
                'all'       => 'Semua',
                'pending'   => 'Menunggu',
                'confirmed' => 'Dikonfirmasi',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ],
        ]);
    }

    /** GET /bookings/{code} — detail booking. */
    public function show(Request $request, string $code): View
    {
        $this->bookings->syncStatuses($request->user()->id);

        $booking = $this->ownedBooking($request, $code, ['guide', 'payments', 'refunds']);

        return view('bookings.show', [
            'booking' => BookingPresenter::summary($booking, true),
        ]);
    }

    /* ------------------------------ JSON API ------------------------------ */

    /** GET /booking-api/guides/{guide}/calendar?duration=4 */
    public function calendar(Request $request, string $guide): JsonResponse
    {
        $guideModel = $this->findGuide($guide);
        $hours      = $this->durationFrom($request);

        return response()->json([
            'timezone' => TimezoneResolver::label(TimezoneResolver::forGuide($guideModel)),
            'days'     => $this->availability->calendar($guideModel, $hours),
        ]);
    }

    /** GET /booking-api/guides/{guide}/slots?date=2026-12-20&duration=4 */
    public function slots(Request $request, string $guide): JsonResponse
    {
        $request->validate(['date' => ['required', 'date_format:Y-m-d']]);

        $guideModel = $this->findGuide($guide);

        return response()->json([
            'date'  => $request->query('date'),
            'slots' => $this->availability->slotsForDate($guideModel, (string) $request->query('date'), $this->durationFrom($request)),
        ]);
    }

    /** POST /booking-api/quote — harga resmi dari backend. */
    public function quote(QuoteBookingRequest $request): JsonResponse
    {
        $guide = $this->findGuide((string) $request->validated('guide_id'));

        return response()->json($this->bookings->quote($guide, $request->validated()));
    }

    /** POST /booking-api/bookings — buat booking & tahan slot. */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $guide   = $this->findGuide((string) $request->validated('guide_id'));
        $booking = $this->bookings->create($request->user(), $guide, $request->validated());

        return response()->json([
            'message' => 'Booking dibuat. Selesaikan pembayaran sebelum waktu habis.',
            'booking' => BookingPresenter::summary($booking),
        ], 201);
    }

    /** GET /booking-api/bookings/{code}/cancel-preview */
    public function cancelPreview(Request $request, string $code): JsonResponse
    {
        $booking = $this->ownedBooking($request, $code);

        return response()->json($this->bookings->cancellationPreview($booking));
    }

    /** POST /booking-api/bookings/{code}/cancel */
    public function cancel(CancelBookingRequest $request, string $code): JsonResponse
    {
        $booking = $this->ownedBooking($request, $code);
        $booking = $this->bookings->cancel($booking, 'traveler', $request->validated('reason'));

        $booking->load(['guide', 'payments', 'refunds']);

        return response()->json([
            'message' => 'Booking berhasil dibatalkan.',
            'booking' => BookingPresenter::summary($booking, true),
        ]);
    }

    /* ------------------------------ Util ------------------------------ */

    /** Booking milik traveler yang login; booking orang lain = 404. */
    private function ownedBooking(Request $request, string $code, array $with = ['guide']): Booking
    {
        return $request->user()
            ->bookings()
            ->where('booking_code', $code)
            ->with($with)
            ->firstOrFail();
    }

    /** Cari guide aktif berdasarkan id numerik atau slug. */
    private function findGuide(string $idOrSlug): GuideProfile
    {
        $query = GuideProfile::query()->where('is_active', true);

        return ctype_digit($idOrSlug)
            ? $query->whereKey((int) $idOrSlug)->firstOrFail()
            : $query->where('slug', $idOrSlug)->firstOrFail();
    }

    private function durationFrom(Request $request): int
    {
        $hours = (int) $request->query('duration', 4);

        return max(
            (int) config('booking.min_duration_hours', 1),
            min($hours, (int) config('booking.max_duration_hours', 12))
        );
    }
}
