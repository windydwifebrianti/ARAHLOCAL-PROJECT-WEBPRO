<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\GuideProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /**
     * Menampilkan daftar guide favorit milik Traveler.
     */
    public function index(): View
    {
        $favorites = Favorite::with('guide')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    /**
     * Menambahkan guide ke daftar favorit.
     */
    public function store(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $guide = GuideProfile::where('is_active', true)
            ->findOrFail($id);

        Favorite::firstOrCreate([
            'user_id' => auth()->id(),
            'guide_id' => $guide->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['favorited' => true]);
        }

        return back()->with(
            'success',
            'Tour Guide berhasil ditambahkan ke favorit.'
        );
    }

    /**
     * Menghapus guide dari daftar favorit.
     */
    public function destroy(Request $request, string $id): RedirectResponse|JsonResponse
    {
        Favorite::where('user_id', auth()->id())
            ->where('guide_id', $id)
            ->delete();

        if ($request->expectsJson()) {
            return response()->json(['favorited' => false]);
        }

        return back()->with(
            'success',
            'Tour Guide berhasil dihapus dari favorit.'
        );
    }
}
