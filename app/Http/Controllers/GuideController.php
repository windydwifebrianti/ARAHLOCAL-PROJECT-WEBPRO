<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GuideProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuideController extends Controller
{
    private const PER_PAGE = 6;

    /**
     * Katalog guide: pencarian (nama/lokasi), filter, pengurutan, pagination.
     * Filter bahasa & minat belum ada karena tabel relasinya belum punya migration.
     */
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'dest' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'array'],
            'location.*' => ['string', 'max:60'],
            'gender' => ['nullable', Rule::in(['all', 'male', 'female'])],
            'min_rating' => ['nullable', 'numeric', 'between:0,5'],
            'max_rate' => ['nullable', 'integer', 'min:0'],
            'verified' => ['nullable', 'boolean'],
            'sort' => ['nullable', Rule::in(['rating_desc', 'price_asc', 'price_desc'])],
        ]);

        $query = GuideProfile::query()
            ->where('is_active', true)
            ->withReviewStats();

        // Pencarian berdasarkan nama atau lokasi
        $keyword = trim((string) ($request->input('q') ?? $request->input('dest', '')));
        if ($keyword !== '') {
            $like = $this->like($keyword);

            $query->where(function ($w) use ($like) {
                $w->where('display_name', 'like', $like)
                    ->orWhere('main_city', 'like', $like)
                    ->orWhere('main_province', 'like', $like)
                    ->orWhere('region_label', 'like', $like);
            });
        }

        // Filter lokasi (boleh lebih dari satu, dianggap OR)
        $locations = array_filter((array) $request->input('location', []));
        if ($locations) {
            $query->where(function ($w) use ($locations) {
                foreach ($locations as $location) {
                    $like = $this->like($location);

                    $w->orWhere('region_label', 'like', $like)
                        ->orWhere('main_province', 'like', $like)
                        ->orWhere('main_city', 'like', $like);
                }
            });
        }

        // Filter gender
        $gender = $request->input('gender');
        if (in_array($gender, ['male', 'female'], true)) {
            $query->where('gender', $gender);
        }

        // Filter rating minimal (rata-rata ulasan yang published)
        $minRating = (float) $request->input('min_rating', 0);
        if ($minRating > 0) {
            $query->whereRaw(
                '(select avg(r.rating) from reviews r
                  where r.guide_id = guide_profiles.id
                  and r.moderation_status = ?) >= ?',
                ['published', $minRating]
            );
        }

        // Filter tarif maksimal per jam
        if ($request->filled('max_rate')) {
            $query->where('hourly_rate', '<=', (int) $request->input('max_rate'));
        }

        // Hanya guide terverifikasi
        if ($request->boolean('verified')) {
            $query->where('verification_status', 'verified');
        }

        // Pengurutan
        switch ($request->input('sort', 'rating_desc')) {
            case 'price_asc':
                $query->orderBy('hourly_rate');
                break;
            case 'price_desc':
                $query->orderByDesc('hourly_rate');
                break;
            default:
                $query->orderByDesc('reviews_avg_rating')
                    ->orderByDesc('reviews_count');
        }
        $query->orderBy('id');

        $guides = $query->paginate(self::PER_PAGE)->withQueryString();

        return view('guides.index', compact('guides'));
    }

    public function show(string $id)
    {
        $guide = GuideProfile::query()
            ->where('is_active', true)
            ->withReviewStats()
            ->with([
                'reviews' => function ($query) {
                    $query->where('moderation_status', 'published')->latest();
                },
            ])
            ->findOrFail($id);

        // Guide lain, diutamakan yang satu provinsi
        $similarGuides = GuideProfile::query()
            ->where('is_active', true)
            ->where('id', '!=', $guide->id)
            ->withReviewStats()
            ->orderByRaw('main_province = ? desc', [$guide->main_province])
            ->orderByDesc('reviews_avg_rating')
            ->limit(3)
            ->get();

        // Booking selesai yang mau diulas (tautan "Beri Ulasan" dari detail booking)
        $reviewBooking = null;
        $code = request()->query('review_booking');
        if (is_string($code) && auth()->check()) {
            $candidate = Booking::where('booking_code', $code)
                ->where('traveler_id', auth()->id())
                ->where('guide_id', $guide->id)
                ->first();
            $reviewBooking = $candidate?->isReviewable() ? $candidate : null;
        }

        return view('guides.show', [
            'reviewBooking' => $reviewBooking,
            'guideId' => $guide->id,
            'guide' => $guide,
            'similarGuides' => $similarGuides,
        ]);
    }

    /** Membuat pola LIKE yang aman dari karakter wildcard milik user. */
    private function like(string $value): string
    {
        return '%' . addcslashes($value, '%_\\') . '%';
    }
}