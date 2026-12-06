@extends('layouts.app')

@section('title', 'Paket Hemat Bundling Piknik - Pikniverse')

@section('content')
<div class="bg-gradient-to-b from-[#FAF8F5] via-brand-50/20 to-white py-10 border-b border-stone-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="text-xs font-bold uppercase tracking-wider text-sage-700 bg-sage-50 border border-sage-200/80 px-3.5 py-1 rounded-full shadow-xs">✨ Paling Praktis & Hemat</span>
        <h1 class="font-serif text-3xl sm:text-5xl font-bold text-stone-900 mt-3">Paket Bundling Piknik</h1>
        <p class="text-sm sm:text-base text-stone-600 mt-2">
            Solusi piknik siap pakai tanpa pusing mencocokkan barang satu per satu. Semua set dirancang serasi dan estetis untuk momen rekreasi sempurna.
        </p>
    </div>
</div>

<div x-data="{ activeTab: 'all' }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- AR Spot Scanner Banner -->
    <div class="mb-6 p-5 rounded-3xl bg-stone-900 border border-stone-800 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-4 text-center sm:text-left">
            <div class="w-12 h-12 rounded-2xl bg-sage-500/20 text-sage-400 border border-sage-500/30 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-camera-retro"></i>
            </div>
            <div>
                <div class="flex items-center justify-center sm:justify-start gap-2">
                    <h3 class="font-bold text-sm sm:text-base text-white">Lihat Simulasi Paket di Lokasi Piknik Anda!</h3>
                    <span class="bg-sage-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase">Kamera AR AI</span>
                </div>
                <p class="text-xs text-stone-300 mt-0.5">Arahkan kamera ke area santai, sistem menganalisis arah cahaya dan merekomendasikan paket yang paling pas.</p>
            </div>
        </div>
        <a href="{{ route('ar.scanner') }}" 
           class="px-5 py-2.5 rounded-xl bg-sage-600 hover:bg-sage-700 text-white font-bold text-xs shrink-0 shadow-xs flex items-center gap-2 transition-all hover:scale-105">
            <i class="fa-solid fa-camera"></i> Scan Lokasi via AR
        </a>
    </div>

    <!-- Loyalty Rewards Points Banner (Guest & Member) -->
    <div class="mb-10 p-6 rounded-3xl bg-gradient-to-r from-pink-50 via-rose-50 to-pink-100/60 border border-pink-200/90 shadow-sm">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-pink-500 to-rose-600 text-white flex items-center justify-center text-xl shrink-0 shadow-sm mt-0.5">
                    <i class="fa-solid fa-gem"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-bold text-base text-stone-900">Program Hadiah Poin Reward Pikniverse</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-pink-500 text-white text-[10px] font-extrabold uppercase tracking-wider shadow-2xs">1 Order = +2 Poin</span>
                    </div>
                    <p class="text-xs text-stone-600 mt-1 max-w-2xl leading-relaxed">
                        Pelanggan bebas memesan tanpa akun (Guest Checkout), atau buat akun untuk kumpulkan poin: 
                        <strong>Tukar 20 Poin = Gratis Paket A</strong> dan <strong>Tukar 60 Poin = Gratis Paket B</strong> secara cuma-cuma!
                    </p>
                </div>
            </div>

            @auth
                @php $userPts = auth()->user()->points; @endphp
                <div class="flex items-center gap-4 bg-white/90 backdrop-blur-sm p-4 rounded-2xl border border-pink-200 shadow-2xs shrink-0 w-full lg:w-auto justify-between lg:justify-start">
                    <div>
                        <span class="text-[10px] font-bold text-pink-600 uppercase tracking-wider block">Saldo Poin Anda:</span>
                        <span class="text-2xl font-black text-pink-600">{{ $userPts }} <span class="text-xs font-semibold text-stone-500">Poin</span></span>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($userPts >= 20)
                            <form action="{{ route('cart.claim_reward') }}" method="POST">
                                @csrf
                                <input type="hidden" name="target" value="paket-a">
                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs shadow-xs transition-all flex items-center gap-1.5">
                                    <i class="fa-solid fa-gift"></i> Klaim Paket A
                                </button>
                            </form>
                        @endif
                        @if($userPts >= 60)
                            <form action="{{ route('cart.claim_reward') }}" method="POST">
                                @csrf
                                <input type="hidden" name="target" value="paket-b">
                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-xs transition-all flex items-center gap-1.5">
                                    <i class="fa-solid fa-gift"></i> Klaim Paket B
                                </button>
                            </form>
                        @endif
                        @if($userPts < 20)
                            <span class="text-[11px] font-semibold text-stone-500 bg-stone-100 px-3 py-1.5 rounded-xl border border-stone-200">
                                Butuh {{ 20 - $userPts }} poin lagi untuk Paket A gratis
                            </span>
                        @endif
                    </div>
                </div>
            @else
                <div class="flex items-center gap-2.5 shrink-0 w-full lg:w-auto justify-end">
                    <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-xl bg-white border border-pink-300 text-pink-700 hover:bg-pink-50 font-bold text-xs shadow-2xs transition-all">
                        Masuk Akun
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2.5 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs shadow-xs transition-all">
                        Daftar Akun Member
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Category Filter Tabs -->
    <div class="flex flex-wrap items-center justify-center gap-2 mb-10">
        <button @click="activeTab = 'all'" 
                :class="activeTab === 'all' ? 'bg-brand-500 text-white shadow-xs' : 'bg-white text-stone-600 hover:bg-stone-50 border border-stone-200/80'"
                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all">
            Semua Paket ({{ $packages->count() }})
        </button>
        <button @click="activeTab = 'piknik'" 
                :class="activeTab === 'piknik' ? 'bg-brand-500 text-white shadow-xs' : 'bg-white text-stone-600 hover:bg-stone-50 border border-stone-200/80'"
                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all">
            🧺 Paket Piknik (A - D)
        </button>
        <button @click="activeTab = 'birthday'" 
                :class="activeTab === 'birthday' ? 'bg-brand-500 text-white shadow-xs' : 'bg-white text-stone-600 hover:bg-stone-50 border border-stone-200/80'"
                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all">
            🎂 Paket Birthday (A - C)
        </button>
        <button @click="activeTab = 'kursi'" 
                :class="activeTab === 'kursi' ? 'bg-brand-500 text-white shadow-xs' : 'bg-white text-stone-600 hover:bg-stone-50 border border-stone-200/80'"
                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all">
            🪑 Paket Kursi & Meja
        </button>
    </div>

    <!-- Package Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($packages as $package)
            @php
                $catType = 'piknik';
                if(str_contains($package->slug, 'birthday')) {
                    $catType = 'birthday';
                } elseif(str_contains($package->slug, 'kursi') || str_contains($package->slug, 'sendiri') || str_contains($package->slug, 'berdua') || str_contains($package->slug, 'bertiga') || str_contains($package->slug, 'berempat')) {
                    $catType = 'kursi';
                }
            @endphp
            <div x-show="activeTab === 'all' || activeTab === '{{ $catType }}'" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="bg-white rounded-3xl overflow-hidden border border-stone-200 shadow-sm hover:shadow-xl transition-all flex flex-col group">
                
                <!-- Package Image -->
                <div class="relative aspect-[16/10] bg-stone-100 overflow-hidden">
                    <img src="{{ asset($package->image_url) }}" alt="{{ $package->name }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-stone-800 shadow-sm">
                        <i class="fa-solid fa-users text-sage-600 mr-1"></i> {{ $package->capacity }}
                    </span>
                    @if($package->slug === 'paket-a')
                        <span class="absolute top-3 right-3 bg-pink-500 text-white px-2.5 py-1 rounded-full text-[10px] font-bold shadow-sm flex items-center gap-1">
                            <i class="fa-solid fa-gift"></i> Tukar 20 Poin (Gratis)
                        </span>
                    @elseif($package->slug === 'paket-b')
                        <span class="absolute top-3 right-3 bg-purple-600 text-white px-2.5 py-1 rounded-full text-[10px] font-bold shadow-sm flex items-center gap-1">
                            <i class="fa-solid fa-gift"></i> Tukar 60 Poin (Gratis)
                        </span>
                    @elseif($catType === 'birthday')
                        <span class="absolute top-3 right-3 bg-pink-500 text-white px-2.5 py-0.5 rounded-full text-[10px] font-bold shadow-sm">
                            Tema Ulang Tahun
                        </span>
                    @elseif($catType === 'kursi')
                        <span class="absolute top-3 right-3 bg-amber-600 text-white px-2.5 py-0.5 rounded-full text-[10px] font-bold shadow-sm">
                            Camping Set
                        </span>
                    @endif
                </div>

                <!-- Package Details -->
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-stone-900 group-hover:text-brand-600 transition-colors">
                            {{ $package->name }}
                        </h2>
                        <p class="text-xs text-stone-500 mt-1 leading-relaxed">{{ $package->tagline ?? $package->description }}</p>

                        <!-- Items Breakdown -->
                        <div class="mt-4 pt-3 border-t border-stone-100">
                            <p class="text-[11px] font-bold text-stone-400 uppercase tracking-wider mb-2">Item dalam paket:</p>
                            <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                                @foreach($package->items as $it)
                                    <div class="flex items-center justify-between text-xs text-stone-700 bg-stone-50 px-2.5 py-1.5 rounded-lg border border-stone-100">
                                        <span class="flex items-center gap-1.5 truncate">
                                            <i class="fa-solid fa-check text-emerald-500 text-[10px]"></i>
                                            <span class="truncate">{{ $it->name }}</span>
                                        </span>
                                        <span class="font-bold text-stone-500 text-[11px] shrink-0 ml-2">x{{ $it->pivot->quantity }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Action -->
                    <div class="pt-4 border-t border-stone-100 flex items-center justify-between gap-2">
                        <div>
                            <span class="text-[10px] text-stone-400 uppercase font-semibold">Harga Paket</span>
                            <p class="text-xl font-black text-brand-600">
                                Rp {{ number_format($package->price_per_day, 0, ',', '.') }}
                                <span class="text-xs font-normal text-stone-400">/ hari</span>
                            </p>
                            <p class="text-[10px] text-brand-700 font-medium">Deposit (DP 50%): Rp {{ number_format($package->price_per_day * 0.5, 0, ',', '.') }}</p>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            @auth
                                @php $userPoints = auth()->user()->points; @endphp
                                @if($package->slug === 'paket-a' && $userPoints >= 20)
                                    <form action="{{ route('cart.claim_reward') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="target" value="paket-a">
                                        <button type="submit" class="py-2.5 px-3 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs shadow-xs transition-all flex items-center gap-1" title="Tukar 20 Poin Anda dengan Paket A Gratis">
                                            <i class="fa-solid fa-gift"></i> Klaim
                                        </button>
                                    </form>
                                @elseif($package->slug === 'paket-b' && $userPoints >= 60)
                                    <form action="{{ route('cart.claim_reward') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="target" value="paket-b">
                                        <button type="submit" class="py-2.5 px-3 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-xs transition-all flex items-center gap-1" title="Tukar 60 Poin Anda dengan Paket B Gratis">
                                            <i class="fa-solid fa-gift"></i> Klaim
                                        </button>
                                    </form>
                                @endif
                            @endauth

                            <a href="{{ route('packages.show', $package->slug) }}" 
                               class="py-2.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-xs hover:shadow transition-all">
                                Pilih Paket
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @endforeach
    </div>
</div>
@endsection

