
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Menampilkan halaman registrasi Traveler.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi Traveler.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120'
            ],

            'email' => [
                'required',
                'email',
                'max:190',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
            ],

            'terms' => [
                'accepted'
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'terms.accepted' => 'Kamu harus menyetujui syarat dan ketentuan.',
        ]);

        // Membuat akun Traveler.
        // Role tidak diambil dari input browser.
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'traveler',
            'account_status' => 'active',
        ]);

        // Login otomatis setelah registrasi.
        Auth::login($user);

        // Regenerasi session untuk keamanan.
        $request->session()->regenerate();

        return redirect()
            ->route('profile')
            ->with('success', 'Registrasi berhasil. Selamat datang di ARAHLOCAL!');
    }

    /**
     * Proses login Traveler.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email'
            ],

            'password' => [
                'required',
                'string'
            ],
        ]);

        // Memeriksa email dan password.
        if (
            !Auth::attempt(
                $credentials,
                $request->boolean('remember')
            )
        ) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.'
                ])
                ->onlyInput('email');
        }

        $user = Auth::user();

        // Hanya akun Traveler yang boleh login.
        if (
            $user->role !== 'traveler' ||
            $user->account_status !== 'active'
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun tidak dapat digunakan untuk login.'
                ])
                ->onlyInput('email');
        }

        // Regenerasi session setelah login berhasil.
        $request->session()->regenerate();

        return redirect()
            ->intended(route('profile'));
    }

    /**
     * Proses logout Traveler.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Kamu berhasil logout.');
    }
}
