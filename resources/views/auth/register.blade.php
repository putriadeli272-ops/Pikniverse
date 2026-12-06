@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Pikniverse')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-white p-8 sm:p-10 rounded-3xl shadow-xl shadow-stone-200/50 border border-stone-200">
        
        <div class="text-center">
            <img src="{{ asset('images/logo-pikniverse.jpg') }}" alt="Logo Pikniverse" class="w-16 h-16 rounded-2xl mx-auto object-cover shadow-lg border border-pink-200 mb-4">
            <h2 class="font-serif text-3xl font-bold text-stone-900">Buat Akun Penyewa</h2>
            <p class="mt-2 text-sm text-stone-500">Daftar akun untuk kemudahan booking & riwayat sewa</p>
        </div>

        <!-- Reward Benefit Callout -->
        <div class="bg-gradient-to-r from-pink-50 to-rose-50 border border-pink-200/90 rounded-2xl p-3.5 text-xs text-pink-900 flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-pink-500 text-white flex items-center justify-center shrink-0 text-sm mt-0.5">
                <i class="fa-solid fa-gem"></i>
            </div>
            <div>
                <strong class="text-pink-950 block">Keuntungan Akun Member:</strong>
                <p class="text-[11px] text-pink-800 leading-relaxed mt-0.5">
                    Dapatkan <strong>+2 Poin</strong> setiap kali memesan sewa. Kumpulkan 20 Poin untuk Gratis Paket A & 60 Poin untuk Gratis Paket B!
                </p>
            </div>
        </div>

        <form class="space-y-4" action="{{ route('register.post') }}" method="POST">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm"
                       placeholder="Contoh: Dian Saraswati">
                @error('name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Alamat Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm"
                       placeholder="nama@email.com">
                @error('email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Nomor WhatsApp Aktif</label>
                <input id="phone" name="phone" type="text" required value="{{ old('phone') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm"
                       placeholder="Contoh: 081234567890">
                @error('phone') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="address" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Alamat Tempat Tinggal (Opsional)</label>
                <textarea id="address" name="address" rows="2"
                          class="w-full px-4 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm"
                          placeholder="Alamat domisili saat ini">{{ old('address') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="password" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Kata Sandi</label>
                    <input id="password" name="password" type="password" required
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm"
                           placeholder="Minimal 6 karakter">
                    @error('password') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Ulangi Sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm"
                           placeholder="Konfirmasi sandi">
                </div>
            </div>

            <button type="submit"
                    class="w-full mt-4 py-3.5 px-4 rounded-xl bg-sage-500 hover:bg-sage-600 text-white font-bold text-sm shadow-lg shadow-sage-500/25 transition-all hover:shadow-xl hover:-translate-y-0.5">
                Daftar Sekarang
            </button>

            <div class="text-center pt-2">
                <p class="text-xs text-stone-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700 ml-1">Masuk di sini</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection

