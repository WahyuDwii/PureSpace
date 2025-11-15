<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Menampilkan formulir login.
     *
     * @return \Illuminate\View\View
     */
    public function loginForm()
    {
        return view('auth.login');
    }

    /**
     * Menangani proses login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validasi input dari formulir login
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba untuk mengotentikasi pengguna
        if (Auth::attempt($credentials)) {
            // Regenerasi ID sesi untuk mencegah fiksasi sesi
            $request->session()->regenerate();

            // Redirect pengguna ke halaman yang dituju setelah login berhasil
            // Jika pengguna adalah 'pengelola', arahkan ke admin.bookings
            // Jika 'pribadi', arahkan ke home (landing page)
            if (Auth::user()->role === 'pengelola') {
                return redirect()->intended(route('admin.bookings'))->with('success', 'Login berhasil sebagai Pengelola!');
            }
            return redirect()->intended(route('home'))->with('success', 'Login berhasil!');
        }

        // Jika otentikasi gagal, kembalikan pengguna ke formulir login
        // dengan pesan error
        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('email');
    }

    /**
     * Menampilkan formulir registrasi.
     *
     * @return \Illuminate\View\View
     */
    public function registerForm()
    {
        return view('auth.register');
    }

    /**
     * Menangani proses registrasi pengguna baru.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // Validasi input dari formulir registrasi
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // Peran tidak lagi diminta dari pengguna, akan ditetapkan secara default
        ]);

        // Buat pengguna baru dengan peran default 'pribadi'
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pribadi', // Otomatis ditetapkan sebagai 'pribadi'
        ]);

        // Setelah registrasi, coba login pengguna secara otomatis
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', 'Registrasi berhasil dan Anda telah login!');
        }

        // Jika ada masalah setelah registrasi (jarang terjadi), redirect ke login
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
     * Menangani proses logout.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Logout pengguna
        Auth::logout();

        // Invalidasi sesi pengguna
        $request->session()->invalidate();

        // Regenerasi token CSRF untuk sesi baru
        $request->session()->regenerateToken();

        // Redirect pengguna ke halaman login setelah logout
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}

