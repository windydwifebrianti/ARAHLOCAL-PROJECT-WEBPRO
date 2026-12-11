<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Menampilkan profil Traveler.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Nilai awal statistik booking.
        $bookingStats = [
            'total' => 0,
            'upcoming' => 0,
            'completed' => 0,
        ];

        // Mengambil statistik jika tabel bookings sudah tersedia.
        if (Schema::hasTable('bookings')) {
            $bookingQuery = DB::table('bookings')
                ->where('traveler_id', $user->id);

            $bookingStats['total'] = (clone $bookingQuery)
                ->count();

            $bookingStats['upcoming'] = (clone $bookingQuery)
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();

            $bookingStats['completed'] = (clone $bookingQuery)
                ->where('status', 'completed')
                ->count();
        }

        // Mengambil jumlah favorit Traveler.
        $favoriteCount = 0;

        if (Schema::hasTable('favorites')) {
            $favoriteCount = DB::table('favorites')
                ->where('user_id', $user->id)
                ->count();
        }

        return view('profile.index', compact(
            'user',
            'bookingStats',
            'favoriteCount'
        ));
    }

    /**
     * Memperbarui informasi profil Traveler.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
            ],

            'email' => [
                'required',
                'email',
                'max:190',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'birth_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'origin_city' => [
                'nullable',
                'string',
                'max:120',
            ],

            'bio' => [
                'nullable',
                'string',
                'max:200',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
        ]);

        // Memeriksa apakah email berubah.
        $emailChanged = $validated['email'] !== $user->email;

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->birth_date = $validated['birth_date'] ?? null;
        $user->origin_city = $validated['origin_city'] ?? null;
        $user->bio = $validated['bio'] ?? null;

        // Email lama tidak dianggap terverifikasi jika email berubah.
        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Memperbarui password Traveler.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers(),
            ],
        ], [
            'current_password.current_password' => 'Password saat ini salah.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = $request->user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Password berhasil diperbarui.');
    }

    /**
     * Menutup dan menganonimkan akun Traveler.
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
        ], [
            'current_password.current_password' => 'Password yang dimasukkan salah.',
        ]);

        $user = $request->user();

        /*
         * Akun dianonimkan, bukan langsung dihapus.
         * Hal ini menjaga hubungan foreign key dengan booking,
         * review, dan data transaksi yang sudah ada.
         */

        DB::transaction(function () use ($user) {

            $user->forceFill([
                'name' => 'Pengguna ARAHLOCAL',
                'email' => 'deleted-' . $user->id . '@arahlocal.invalid',
                'email_verified_at' => null,
                'password' => Hash::make(Str::random(64)),
                'account_status' => 'deleted',
                'phone' => null,
                'birth_date' => null,
                'origin_city' => null,
                'bio' => null,
            ])->save();

        });

        // Mengakhiri session setelah akun ditutup.
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Akun berhasil ditutup.');
    }
}
