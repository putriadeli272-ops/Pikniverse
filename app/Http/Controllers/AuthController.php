<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * ==========================================
     * 1. PORTAL LOGIN KHUSUS PELANGGAN (CUSTOMER)
     * ==========================================
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('home');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            // Bersihkan sisa intended admin url agar customer tidak terlempar ke halaman admin
            $request->session()->forget('url.intended');

            if (Auth::user()->is_blacklisted) {
                Auth::logout();
                return back()->with('error', 'Akun Anda ditangguhkan karena riwayat penyewaan bermasalah. Hubungi admin.');
            }

            // Jika yang login ternyata admin/owner, arahkan ke admin dashboard dengan notifikasi
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('info', 'Anda masuk sebagai pengelola (' . strtoupper(Auth::user()->role) . '). Dialihkan ke Dashboard Admin.');
            }

            // Pelanggan diarahkan langsung ke halaman beranda/belanja
            return redirect()->route('home')->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '! Selamat menikmati layanan Pikniverse.');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'address' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'address' => $validated['address'] ?? null,
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()->route('home')->with('success', 'Pendaftaran akun berhasil! Selamat berbelanja perlengkapan piknik.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Anda telah berhasil keluar dari akun.');
    }

    /**
     * ==========================================
     * 2. PORTAL LOGIN KHUSUS ADMIN & OWNER (BACKOFFICE)
     * ==========================================
     */
    public function showAdminLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home')->with('info', 'Anda sedang login sebagai Pelanggan. Silakan logout terlebih dahulu jika ingin masuk sebagai Admin/Owner.');
        }
        return view('admin.auth.login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->has('remember');

        // Validasi awal peran akun sebelum login
        $targetUser = User::where('email', $credentials['email'])->first();
        if ($targetUser && !$targetUser->isAdmin()) {
            return back()->withErrors([
                'email' => 'Akses ditolak: Akun ini terdaftar sebagai Pelanggan (Customer). Silakan masuk melalui halaman login pelanggan.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            if (!Auth::user()->isAdmin()) {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Akses ditolak: Anda tidak memiliki izin Admin atau Owner.');
            }

            return redirect()->route('admin.dashboard')->with('success', 'Selamat bertugas di Backoffice Pikniverse, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi pengelola salah.',
        ])->onlyInput('email');
    }

    public function adminLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('info', 'Sesi admin Anda telah berakhir. Berhasil keluar.');
    }
}
