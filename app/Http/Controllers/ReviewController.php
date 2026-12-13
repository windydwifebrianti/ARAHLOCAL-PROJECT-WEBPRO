<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Menambahkan ulasan setelah booking selesai.
     */
    public function store(Request $request, string $bookingId): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review_text' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        // Memastikan booking milik Traveler yang sedang login.
        $booking = Booking::where('id', $bookingId)
            ->where('traveler_id', auth()->id())
            ->where('status', 'completed')
            ->firstOrFail();

        // Memastikan satu booking hanya memiliki satu review.
        if (Review::where('booking_id', $booking->id)->exists()) {
            return back()->with(
                'error',
                'Booking ini sudah memiliki ulasan.'
            );
        }

        Review::create([
            'guide_id' => $booking->guide_id,
            'user_id' => auth()->id(),
            'booking_id' => $booking->id,
            'reviewer_name' => auth()->user()->name,
            'reviewer_location' => auth()->user()->origin_city,
            'tour_title' => null,
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'traveled_at' => $booking->starts_at,
            'is_seeded_sample' => false,
            'moderation_status' => 'published',
        ]);

        return back()->with(
            'success',
            'Terima kasih! Ulasan berhasil dikirim.'
        );
    }

    /**
     * Menghapus ulasan milik Traveler sendiri.
     */
    public function destroy(string $id): RedirectResponse
    {
        $review = Review::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $review->delete();

        return back()->with(
            'success',
            'Ulasan berhasil dihapus.'
        );
    }
}
