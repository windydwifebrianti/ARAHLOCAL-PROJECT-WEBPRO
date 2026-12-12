<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GuideProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'role' => ['required', Rule::in(['traveler', 'guide'])],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()
            ],
            'guide_city' => ['nullable', 'string', 'max:120'],
            'terms' => ['accepted'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'account_status' => 'active',
                'origin_city' => $data['guide_city'] ?? null,
            ]);

            if ($data['role'] === 'guide') {
                $city = $data['guide_city'] ?? 'Belum diisi';

                GuideProfile::create([
                    'user_id' => $user->id,
                    'display_name' => $user->name,
                    'slug' => Str::slug($user->name) . '-' . $user->id,
                    'headline' => 'Pengajuan Pemandu Lokal',
                    'main_province' => 'Belum diisi',
                    'main_city' => $city,
                    'region_label' => $city,
                    'hourly_rate' => 0,
                    'verification_status' => 'pending',
                    'is_active' => false,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return $user->role === 'guide'
            ? redirect()->route('guide.dashboard')
            : redirect()->route('profile');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (
            !Auth::attempt(
                $credentials,
                $request->boolean('remember')
            )
        ) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Akun nonaktif: batalkan login SEBELUM sesi dipakai lebih lanjut.
        if (Auth::user()->account_status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun tidak aktif. Hubungi administrator.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $default = match (Auth::user()->role) {
            'admin' => route('admin.dashboard'),
            'guide' => route('guide.dashboard'),
            default => route('profile'),
        };

        // Kembali ke halaman yang tadi dituju (mis. /booking/3) bila ada.
        return redirect()->intended($default);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}