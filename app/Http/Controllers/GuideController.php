<?php

namespace App\Http\Controllers;

use App\Models\GuideProfile;

class GuideController extends Controller
{
    public function index()
    {
        $guides = GuideProfile::withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('is_active', true)
            ->orderByDesc('reviews_avg_rating')
            ->get();

        return view('guides.index', compact('guides'));
    }

    public function show(string $id)
    {
        $guide = GuideProfile::with([
            'reviews' => function ($query) {
                $query->latest();
            }
        ])->findOrFail($id);

        return view('guides.show', [
            'guideId' => $guide->id,
            'guide' => $guide
        ]);
    }
}
