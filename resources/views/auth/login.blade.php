@extends('layouts.app')

@section('title', 'Masuk Akun Pelanggan - Pikniverse')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-white p-8 sm:p-10 rounded-3xl shadow-xl shadow-stone-200/50 border border-stone-200">
        
        <div class="text-center">
            <img src="{{ asset('images/logo-pikniverse.jpg') }}" alt="Logo Pikniverse" class="w-16 h-16 rounded-2xl mx-auto object-cover shadow-lg border border-pink-200 mb-3">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold uppercase tracking-wider mb-2">
                👤 Portal Pelanggan / Penyewa
            </span>
            <h2 class="font-serif text-3xl font-bold text-stone-900">Masuk Akun Pelanggan</h2>
            <p class="mt-1.5 text-sm text-stone-500">Masuk untuk menyewa alat piknik, memilih paket bundling, dan melacak pesanan Anda</p>
        </div>

        <form class="space-y-4" action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="space-y-3.5">
                <div>
                    <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Alamat Email Pelanggan</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="w-full pl-10 pr-4 py-3 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm transition-all"
                               placeholder="nama@email.com" value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input id="password" name="password" type="password" required
                               class="w-full pl-10 pr-4 py-3 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm transition-all"
                               placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-between text-sm pt-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500 border-stone-300">
                    <span class="text-xs text-stone-600">Ingat Saya</span>
                </label>
                <a href="#" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Lupa kata sandi?</a>
            </div>

            <button type="submit"
                    class="w-full py-3.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm shadow-lg shadow-brand-500/25 transition-all hover:shadow-xl hover:-translate-y-0.5">
                <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Masuk Akun Pelanggan
            </button>

            <div class="text-center pt-2">
                <p class="text-xs text-stone-500">
                    Belum memiliki akun pelanggan?
                    <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:text-brand-700 ml-1">Daftar sekarang</a>
                </p>
            </div>
        </form>

        <!-- Dedicated Section for Admin/Owner -->
        <div class="pt-5 border-t border-stone-200 text-center space-y-2">
            <p class="text-xs text-stone-500">
                Pengelola atau Pemilik Toko Pikniverse?
            </p>
            <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-stone-200 hover:text-white text-xs font-bold transition-all shadow-xs">
                <i class="fa-solid fa-shield-halved text-amber-400"></i>
                <span>Masuk ke Portal Khusus Admin & Owner &rarr;</span>
            </a>
        </div>

    </div>
</div>
@endsection
