@extends('layouts.app')

@section('title', 'Pikniverse - Sewa Perlengkapan Piknik Murah & Estetis di Maros')

@section('content')
<!-- Hero Section: Framed Aesthetic Card Showcase (Soft Pink Edition) -->
<section class="relative overflow-hidden py-8 sm:py-12 lg:py-16 bg-[#FFF5F7]">
    
    <!-- Ambient Background Light Mesh (Nuansa Pink Soft & Hangat) -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-1/4 right-1/4 w-[500px] h-[500px] rounded-full blur-[120px] bg-pink-300/40"></div>
        <div class="absolute bottom-10 left-10 w-[450px] h-[450px] rounded-full blur-[100px] bg-rose-200/50"></div>
        <div class="absolute top-10 left-1/3 w-[300px] h-[300px] rounded-full blur-[90px] bg-pink-200/30"></div>
    </div>

    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 relative z-10">
        
        <!-- The Floating Showcase Card Frame (Warna Pink Soft Estetik dengan Glowing Border) -->
        <div class="relative rounded-[2.5rem] lg:rounded-[3rem] p-6 sm:p-8 lg:p-12 overflow-hidden bg-white/95 border-2 border-pink-300/80 shadow-[0_20px_50px_rgba(244,114,182,0.22),inset_0_1px_3px_rgba(255,255,255,0.9)] ring-4 ring-pink-100/70 text-stone-900 transition-all duration-300">
            
            <!-- Interior Ambient Glow Inside Card -->
            <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full blur-3xl bg-pink-200/60 pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full blur-3xl bg-rose-100/70 pointer-events-none"></div>

            <!-- 1. Top Mini Nav Bar (Inside Frame - Persis Referensi Desain) -->
            <div class="relative z-20 flex items-center justify-between pb-6 sm:pb-8 border-b border-pink-200/80">
                
                <!-- Nav Links: BERANDA, PAKET, KATALOG, AR SPOT -->
                <div class="flex items-center gap-4 sm:gap-7 text-xs font-bold tracking-widest uppercase text-stone-600">
                    <a href="{{ route('home') }}" class="text-pink-600 hover:text-pink-700 transition-colors">
                        BERANDA
                    </a>
                    <a href="{{ route('packages.index') }}" class="hover:text-pink-600 transition-colors">
                        PAKET
                    </a>
                    <a href="{{ route('catalog') }}" class="hover:text-pink-600 transition-colors hidden sm:inline-block">
                        KATALOG
                    </a>
                    <a href="{{ route('ar.scanner') }}" class="hover:text-pink-600 transition-colors hidden md:inline-block">
                        AR SPOT
                    </a>
                </div>

                <!-- Right Action: Pill Button (KONTAK KAMI) -->
                <div class="flex items-center gap-3">
                    <a href="https://wa.me/6282196759292?text=Halo%20Admin%20Pikniverse,%20saya%20mau%20tanya%20sewa%20paket%20piknik" 
                       target="_blank"
                       class="px-5 sm:px-6 py-2 rounded-full bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs tracking-wider uppercase transition-all duration-300 shadow-[0_0_20px_rgba(236,72,153,0.35)] hover:scale-105">
                        KONTAK
                    </a>
                </div>
            </div>

            <!-- 2. Main Content Grid (Left Copywriting + Right Real Picnic Setup Photo) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center pt-8 sm:pt-10 relative z-10">
                
                <!-- Left Column: Typography & Action Buttons (Persis "Design with purpose.") -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    
                    <!-- Eyebrow Subtitle (AESTHETIC PICNIC STUDIO) -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-700 text-xs font-bold shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-pink-500 animate-pulse"></span>
                        <span class="tracking-[0.2em] uppercase text-[11px] sm:text-xs">Aesthetic Piknik • @pikniverse</span>
                    </div>

                    <!-- Huge Serif Headline: "Piknik dengan cerita indah." -->
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-normal text-stone-900 tracking-tight leading-[1.12]">
                        Piknik dengan <br>
                        <span class="italic font-serif text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-rose-500 to-pink-600">
                            Little Moments, Beautiful Memories.
                        </span>
                    </h1>

                    <!-- Description Text (Nuansa Pink Soft) -->
                    <p class="text-sm sm:text-base text-stone-600 max-w-xl leading-relaxed font-normal">
                        Hadirkan momen indah bersama orang tersayang dengan perlengkapan piknik estetik. Setiap detail ditata dengan cantik, bersih, dan nyaman, siap menemani waktu berkualitas menjadi kenangan yang tak terlupakan. Karena setiap momen sederhana pantas terasa istimewa. ♡
                    </p>

                    <!-- CTA Pill Buttons: "SEWA SEKARANG ->" -->
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('packages.index') }}" 
                           class="inline-flex items-center gap-3 px-7 py-3.5 rounded-full bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs sm:text-sm tracking-wider uppercase transition-all duration-300 shadow-[0_0_25px_rgba(236,72,153,0.35)] hover:scale-105 group">
                            <span>SEWA SEKARANG</span>
                            <span class="group-hover:translate-x-1.5 transition-transform text-base">&rarr;</span>
                        </a>

                        <a href="{{ route('ar.scanner') }}" 
                           class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full text-xs sm:text-sm font-bold bg-pink-50 hover:bg-pink-100 text-pink-700 border border-pink-200 shadow-xs transition-all">
                            <i class="fa-solid fa-camera-retro text-pink-500"></i>
                            <span>AR Spot Finder AI</span>
                        </a>
                    </div>

                    <!-- Compact Booking Date Checker (Glassmorphic Pink Soft) -->
                    <div class="p-4 sm:p-5 rounded-3xl bg-pink-50/70 border border-pink-200/90 shadow-xs mt-4">
                        <form action="{{ route('catalog') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                            <div>
                                <label class="block text-[10px] font-bold text-stone-600 uppercase tracking-wider mb-1">
                                    <i class="fa-regular fa-calendar-check text-pink-500 mr-1"></i> Mulai Sewa
                                </label>
                                <input type="date" name="start_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       class="w-full px-3 py-2.5 rounded-xl text-xs font-semibold bg-white border border-pink-200 text-stone-800 focus:ring-2 focus:ring-pink-400 focus:outline-none transition-colors shadow-xs">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-stone-600 uppercase tracking-wider mb-1">
                                    <i class="fa-solid fa-calendar-xmark text-pink-500 mr-1"></i> Selesai Sewa
                                </label>
                                <input type="date" name="end_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+2 days')) }}"
                                       class="w-full px-3 py-2.5 rounded-xl text-xs font-semibold bg-white border border-pink-200 text-stone-800 focus:ring-2 focus:ring-pink-400 focus:outline-none transition-colors shadow-xs">
                            </div>

                            <div>
                                <button type="submit" 
                                        class="w-full py-2.5 px-4 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs shadow-md shadow-pink-200 transition-all flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-magnifying-glass"></i> Cek Ketersediaan
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Trust Stats -->
                    <div class="flex flex-wrap items-center gap-6 pt-1 text-xs font-semibold text-stone-500">
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-sparkles text-pink-500"></i> Paket Mulai 20 Ribuan</span>
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-heart text-pink-500"></i> 100% Bersih & Higienis</span>
                        <span class="flex items-center gap-1.5"><i class="fa-brands fa-whatsapp text-pink-500"></i> Fast Response WA</span>
                    </div>

                </div>

                <!-- Right Column: Real Aesthetic Picnic Setup Photo (Menggantikan Gambar Kupu-Kupu) -->
                <div class="lg:col-span-5 relative flex items-center justify-center">
                    
                    <!-- Ambient Radial Glow behind Photo -->
                    <div class="absolute -inset-4 bg-gradient-to-tr from-pink-400/30 via-rose-300/20 to-pink-200/40 rounded-[3rem] blur-2xl pointer-events-none"></div>

                    <!-- Main Photo Frame (Real Picnic Setup - Foto Pilihan Pengguna) -->
                    <div class="relative w-full max-w-md lg:max-w-none">
                        <div class="aspect-[4/5] rounded-[2.5rem] overflow-hidden border-4 border-white shadow-2xl shadow-pink-200/70 bg-pink-50 relative group">
                            <img src="{{ asset('images/hero-picnic-setup-red-gingham.jpg') }}" 
                                 alt="Pikniverse Aesthetic Setup" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            
                            <!-- Subtle Soft Pink Gradient Overlay on Photo Bottom -->
                            <div class="absolute inset-0 bg-gradient-to-t from-pink-950/40 via-transparent to-transparent pointer-events-none"></div>

                            <!-- Top-Right Floating Pill: 🌸 Real Setup Pikniverse -->
                            <div class="absolute top-4 right-4 bg-white/95 backdrop-blur-md px-3.5 py-1.5 rounded-full shadow-lg border border-pink-200 text-xs font-bold text-stone-800 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-pink-500 animate-pulse"></span>
                                <span>Real Setup Pikniverse</span>
                            </div>

                            <!-- Bottom-Right Rating Pill -->
                            <div class="absolute bottom-4 right-4 bg-stone-900/80 backdrop-blur-md text-white text-[11px] font-bold px-3 py-1.5 rounded-full shadow-md flex items-center gap-1">
                                <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                                <span>4.9 (500+ Piknik)</span>
                            </div>
                        </div>

                        <!-- Floating Card Badge: Paket Piknik Lengkap -->
                        <div class="absolute -bottom-5 -left-4 sm:bottom-6 sm:-left-6 bg-white/95 backdrop-blur-md p-3.5 sm:p-4 rounded-3xl shadow-xl border border-pink-200 flex items-center gap-3 transition-transform hover:scale-105 duration-300">
                            <div class="w-12 h-12 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center text-xl font-bold shadow-xs">
                                🧺
                            </div>
                            <div>
                                <div class="flex items-center gap-1.5 text-[10px] font-extrabold text-pink-600 uppercase tracking-wider">
                                    <span>★ Best Seller</span>
                                </div>
                                <p class="text-xs sm:text-sm font-bold text-stone-900 leading-tight">Setup Piknik Estetik</p>
                                <p class="text-[11px] font-semibold text-stone-500 mt-0.5">
                                    Mulai <strong class="text-pink-600 font-bold">Rp 20.000</strong> / set
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- SECTION: LOOKBOOK & INSPIRASI PIKNIK (Aesthetic Style Showcase - Keren & Interaktif) -->
<section id="lookbook" class="py-16 lg:py-20 bg-stone-50/60 border-b border-stone-200/80 relative overflow-hidden" 
         x-data="{ 
            activeTab: 'all', 
            modalOpen: false, 
            activeImg: '', 
            activeTitle: '', 
            activeDesc: '', 
            activeBadge: '', 
            activeLink: '',
            filterItem(type) {
                if (this.activeTab === 'all') return true;
                return this.activeTab === type;
            }
         }">
    
    <!-- Ambient Floral / Glow Background Accent -->
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-brand-100/40 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-10 w-80 h-80 bg-sage-100/40 rounded-full blur-3xl pointer-events-none"></div>

    <a id="pricelists"></a>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header (Aesthetic, Keren & Modern) -->
        <div class="text-center max-w-3xl mx-auto mb-10 space-y-3">
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 border border-brand-200/90 px-4 py-1.5 rounded-full shadow-xs">
                <i class="fa-solid fa-sparkles text-brand-500"></i>
                <span>Brosur & Price List Resmi Pikniverse</span>
            </span>
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 tracking-tight">
                Pilihan Paket & Brosur Lengkap <br class="hidden sm:inline">
                <span class="italic text-brand-600 font-serif">Mulai 2 Ribuan Saja</span>
            </h2>
            <p class="text-sm sm:text-base text-stone-600 leading-relaxed font-normal">
                Pilih paket piknik impianmu: dari paket komplit, dekorasi birthday aesthetic, set kursi santai, hingga sewa alat satuan. Klik brosur untuk perbesar tampilan HD atau langsung booking via WhatsApp.
            </p>

            <!-- Quick Filter Pill Tabs (Interaktif & Keren) -->
            <div class="flex flex-wrap items-center justify-center gap-2 pt-3">
                <button @click="activeTab = 'all'" 
                        :class="activeTab === 'all' 
                            ? 'bg-brand-500 text-white shadow-xs font-bold' 
                            : 'bg-white hover:bg-brand-50 text-stone-600 border border-stone-200/90 font-medium'" 
                        class="px-4 py-2 rounded-full text-xs transition-all duration-200">
                    ✨ Semua Brosur (5)
                </button>
                <button @click="activeTab = 'bundling'" 
                        :class="activeTab === 'bundling' 
                            ? 'bg-brand-500 text-white shadow-xs font-bold' 
                            : 'bg-white hover:bg-brand-50 text-stone-600 border border-stone-200/90 font-medium'" 
                        class="px-4 py-2 rounded-full text-xs transition-all duration-200">
                    🏆 Paket Bundling (A-D)
                </button>
                <button @click="activeTab = 'birthday'" 
                        :class="activeTab === 'birthday' 
                            ? 'bg-brand-500 text-white shadow-xs font-bold' 
                            : 'bg-white hover:bg-brand-50 text-stone-600 border border-stone-200/90 font-medium'" 
                        class="px-4 py-2 rounded-full text-xs transition-all duration-200">
                    🎂 Birthday Party
                </button>
                <button @click="activeTab = 'kursi'" 
                        :class="activeTab === 'kursi' 
                            ? 'bg-brand-500 text-white shadow-xs font-bold' 
                            : 'bg-white hover:bg-brand-50 text-stone-600 border border-stone-200/90 font-medium'" 
                        class="px-4 py-2 rounded-full text-xs transition-all duration-200">
                    ⛺ Kursi & Meja
                </button>
                <button @click="activeTab = 'satuan'" 
                        :class="activeTab === 'satuan' 
                            ? 'bg-brand-500 text-white shadow-xs font-bold' 
                            : 'bg-white hover:bg-brand-50 text-stone-600 border border-stone-200/90 font-medium'" 
                        class="px-4 py-2 rounded-full text-xs transition-all duration-200">
                    🧺 Alat Satuan
                </button>
            </div>
        </div>

        <!-- 5 Showcase Cards Grid (Desain Premium, Modern & Keren) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
            @php
                $meta = [
                    0 => ['type' => 'bundling', 'tag' => '🏆 Terlaris', 'tagBg' => 'bg-amber-100 text-amber-800 border-amber-300', 'link' => route('packages.index'), 'linkText' => 'Lihat Paket A-D'],
                    1 => ['type' => 'birthday', 'tag' => '🎂 Birthday', 'tagBg' => 'bg-pink-100 text-pink-700 border-pink-300', 'link' => route('packages.show', 'birthday-a'), 'linkText' => 'Lihat Birthday Set'],
                    2 => ['type' => 'kursi',    'tag' => '⛺ Camping', 'tagBg' => 'bg-emerald-100 text-emerald-800 border-emerald-300', 'link' => route('packages.index'), 'linkText' => 'Lihat Set Kursi'],
                    3 => ['type' => 'satuan',   'tag' => '✨ Satuan 1', 'tagBg' => 'bg-stone-100 text-stone-800 border-stone-300', 'link' => route('catalog'), 'linkText' => 'Katalog Satuan'],
                    4 => ['type' => 'satuan',   'tag' => '🎈 Satuan 2', 'tagBg' => 'bg-purple-100 text-purple-800 border-purple-300', 'link' => route('catalog'), 'linkText' => 'Katalog Properti'],
                ];
            @endphp

            @foreach($pricelists as $index => $pl)
                @php
                    $itemMeta = $meta[$index] ?? ['type' => 'all', 'tag' => 'Piknik', 'tagBg' => 'bg-stone-100 text-stone-800 border-stone-200', 'link' => route('packages.index'), 'linkText' => 'Lihat'];
                @endphp
                <div x-show="filterItem('{{ $itemMeta['type'] }}')"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     @click="modalOpen = true; activeImg = '{{ asset($pl['image']) }}'; activeTitle = '{{ $pl['title'] }}'; activeDesc = '{{ $pl['desc'] }}'; activeBadge = '{{ $pl['badge'] }}'; activeLink = '{{ $itemMeta['link'] }}'" 
                     class="bg-white rounded-[2rem] p-4 border border-stone-200/90 hover:border-brand-300 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer group flex flex-col justify-between relative overflow-hidden">
                    
                    <!-- Top Image Area with Badges & Hover Lightbox Trigger -->
                    <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-stone-100 border border-stone-200/60 relative mb-3.5 group-hover:shadow-md transition-shadow">
                        <img src="{{ asset($pl['image']) }}" 
                             alt="{{ $pl['title'] }}" 
                             class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500 ease-out">
                        
                        <!-- Floating Category Tag (Top-Left) -->
                        <span class="absolute top-2.5 left-2.5 {{ $itemMeta['tagBg'] }} border text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs backdrop-blur-sm">
                            {{ $itemMeta['tag'] }}
                        </span>

                        <!-- Floating Price Tag Badge (Top-Right) -->
                        <div class="absolute top-2.5 right-2.5 bg-stone-900/85 backdrop-blur-md text-white border border-white/20 text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-400 animate-ping"></span>
                            <span>{{ $pl['badge'] }}</span>
                        </div>

                        <!-- Hover Overlay (Keren & Interaktif) -->
                        <div class="absolute inset-0 bg-stone-950/40 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-center justify-center p-3 text-center">
                            <div class="w-11 h-11 rounded-2xl bg-white text-brand-600 flex items-center justify-center text-sm font-bold shadow-xl transform translate-y-3 group-hover:translate-y-0 transition-transform duration-300">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                            </div>
                            <span class="text-white text-xs font-bold tracking-wider mt-2.5 drop-shadow-md">Perbesar HD</span>
                        </div>
                    </div>

                    <!-- Bottom Content Card -->
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-sm text-stone-900 group-hover:text-brand-600 transition-colors line-clamp-1">
                                {{ $pl['title'] }}
                            </h4>
                            <p class="text-xs text-stone-500 line-clamp-2 mt-1 leading-relaxed">
                                {{ $pl['desc'] }}
                            </p>
                        </div>

                        <!-- Card Action Footer -->
                        <div class="pt-3 mt-3 border-t border-stone-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-brand-600 group-hover:translate-x-1 transition-transform flex items-center gap-1.5">
                                <span>Buka Brosur</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </span>
                            <span class="text-[10px] font-semibold text-stone-400 bg-stone-50 border border-stone-100 px-2 py-0.5 rounded-md">
                                <i class="fa-regular fa-file-image mr-0.5 text-stone-400"></i> HD
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Lightbox Modal (Ultra-Keren & Responsive) -->
        <div x-show="modalOpen" 
             x-cloak 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-stone-950/80 backdrop-blur-md flex items-center justify-center p-3 sm:p-5">
            
            <div @click.away="modalOpen = false" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 -translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 class="bg-white rounded-[2rem] max-w-3xl w-full p-4 sm:p-6 max-h-[92vh] flex flex-col overflow-hidden shadow-2xl border border-stone-200/80">
                
                <!-- Modal Top Bar -->
                <div class="flex items-center justify-between pb-3.5 border-b border-stone-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-regular fa-file-lines"></i>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-bold text-brand-600 block">Brosur Resmi Pikniverse</span>
                            <h3 class="font-bold text-base sm:text-lg text-stone-900 leading-tight" x-text="activeTitle"></h3>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-brand-500 text-white font-bold text-xs shadow-xs" x-text="activeBadge"></span>
                        <button @click="modalOpen = false" 
                                class="text-stone-400 hover:text-stone-700 w-8 h-8 rounded-full hover:bg-stone-100 flex items-center justify-center transition-colors">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Modal Image Container -->
                <div class="overflow-y-auto p-2 sm:p-3 flex-1 flex items-center justify-center bg-stone-900/5 rounded-2xl my-3 border border-stone-200/60">
                    <img :src="activeImg" 
                         :alt="activeTitle" 
                         class="max-h-[65vh] w-auto rounded-xl shadow-md object-contain">
                </div>

                <!-- Modal Bottom Action Bar -->
                <div class="pt-3 border-t border-stone-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-stone-500 text-center sm:text-left line-clamp-2" x-text="activeDesc"></p>
                    
                    <div class="flex items-center gap-2 w-full sm:w-auto shrink-0">
                        <!-- Direct WhatsApp Booking Button -->
                        <a :href="'https://wa.me/6282196759292?text=Halo%20Admin%20Pikniverse,%20saya%20mau%20sewa%20paket%20sesuai%20brosur:%20' + encodeURIComponent(activeTitle)"
                           target="_blank"
                           class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs hover:shadow transition-all flex items-center justify-center gap-1.5">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>Pesan via WA</span>
                        </a>

                        <!-- Direct Page Link Button -->
                        <a :href="activeLink" 
                           class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-xs hover:shadow transition-all flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-basket-shopping text-xs"></i>
                            <span>Buka di Web</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Categories Bar -->
<section class="py-12 bg-stone-50 border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="font-serif text-2xl font-bold text-stone-900">Kategori Perlengkapan</h3>
                <p class="text-sm text-stone-500">Pilih alat piknik satuan sesuai tema dan kebutuhanmu</p>
            </div>
            <a href="{{ route('catalog') }}" class="text-sm font-bold text-brand-600 hover:text-brand-700 flex items-center gap-1">
                Semua Koleksi (30 Item) <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3">
            @foreach($categories as $category)
                <a href="{{ route('catalog', ['category' => $category->slug]) }}" 
                   class="p-4 rounded-2xl bg-white hover:bg-brand-50 border border-stone-200 hover:border-brand-300 transition-all text-center group shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-stone-100 text-stone-700 group-hover:bg-brand-500 group-hover:text-white mx-auto flex items-center justify-center text-xl shadow-sm transition-colors mb-2">
                        <i class="fa-solid {{ $category->icon ?? 'fa-campground' }}"></i>
                    </div>
                    <h4 class="font-bold text-xs text-stone-800 group-hover:text-brand-600 transition-colors line-clamp-1">{{ $category->name }}</h4>
                    <p class="text-[10px] text-stone-400 mt-0.5">{{ $category->items_count }} Alat</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- SECTION: AR SPOT FINDER SHOWCASE (Inovasi AR Kamera Pintar) -->
<section class="py-16 bg-gradient-to-b from-stone-900 to-stone-950 text-white relative overflow-hidden border-b border-stone-800">
    <!-- Ambient Glow Effects -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-brand-500/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left: Feature Description & Capabilities -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-amber-300 text-xs font-bold backdrop-blur-md">
                    <i class="fa-solid fa-sparkles text-amber-400"></i>
                    <span>Fitur Pintar WebAR Terbaru</span>
                </div>

                <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    Cari Spot Piknik Terbaik dengan <span class="text-sage-400">Kamera AR Pintar</span>
                </h2>

                <p class="text-sm sm:text-base text-stone-300 max-w-2xl leading-relaxed">
                    Cukup buka kamera smartphone Anda di lokasi taman atau alam terbuka! Sistem Augmented Reality (AR) Pikniverse otomatis menganalisis pencahayaan matahari, kontur kerataan tanah, serta memandu titik paling strategis untuk menggelar tikar.
                </p>

                <!-- Grid of 3 Highlights -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm text-left">
                        <div class="w-10 h-10 rounded-xl bg-earth-butter/20 text-earth-butter flex items-center justify-center text-lg mb-3">
                            <i class="fa-solid fa-sun"></i>
                        </div>
                        <h4 class="font-bold text-sm text-white">Sensor Pencahayaan</h4>
                        <p class="text-xs text-stone-400 mt-1">Ukur lux cahaya alami, tentukan arah foto 45° bebas silau dan tanpa backlight.</p>
                    </div>

                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm text-left">
                        <div class="w-10 h-10 rounded-xl bg-sage-500/20 text-sage-400 flex items-center justify-center text-lg mb-3">
                            <i class="fa-solid fa-compass-drafting"></i>
                        </div>
                        <h4 class="font-bold text-sm text-white">Pin Strategis AR</h4>
                        <p class="text-xs text-stone-400 mt-1">Panduan visual: Spot Gelar Tikar, Area Teduh Makanan, dan Best Angle Foto.</p>
                    </div>

                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm text-left">
                        <div class="w-10 h-10 rounded-xl bg-brand-500/20 text-brand-300 flex items-center justify-center text-lg mb-3">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>
                        <h4 class="font-bold text-sm text-white">Simulasi Alat Pikniverse</h4>
                        <p class="text-xs text-stone-400 mt-1">Coba pasang virtual tikar, tenda teepee & meja kursi langsung di atas layar kamera.</p>
                    </div>
                </div>

                <!-- CTA Button -->
                <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('ar.scanner') }}" 
                       class="px-6 py-3.5 rounded-2xl bg-sage-600 hover:bg-sage-700 text-white font-bold text-sm shadow-sm transition-all hover:scale-105 flex items-center gap-2.5">
                        <i class="fa-solid fa-camera-retro text-base"></i>
                        <span>Buka AR Spot Finder Sekarang</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <span class="text-xs text-stone-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-sage-400"></i>
                        <span>Bisa dicoba di semua HP & Laptop</span>
                    </span>
                </div>
            </div>

            <!-- Right: Interactive Smartphone AR Mockup -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-sm rounded-[2.5rem] p-3.5 bg-gradient-to-b from-stone-700 via-stone-800 to-stone-900 shadow-2xl border-4 border-stone-600/60 rotate-1 hover:rotate-0 transition-transform duration-500">
                    
                    <!-- Phone Notch & Speaker -->
                    <div class="absolute top-6 left-1/2 -translate-x-1/2 w-28 h-4 bg-stone-900 rounded-full z-30 flex items-center justify-center">
                        <div class="w-3 h-3 rounded-full bg-stone-800 mr-2"></div>
                        <div class="w-8 h-1 bg-stone-700 rounded-full"></div>
                    </div>

                    <!-- Screen Viewport -->
                    <div class="relative aspect-[9/16] rounded-[2rem] overflow-hidden bg-stone-950 border border-stone-700/80 flex flex-col justify-between p-4">
                        <!-- Simulated Camera Background (Nuansa Padang Rumput Alami) -->
                        <img src="https://images.unsplash.com/photo-1473448912268-2022ce9509d8?auto=format&fit=crop&w=800&q=80" 
                             alt="Simulasi AR Spot Padang Rumput" class="absolute inset-0 w-full h-full object-cover opacity-85">
                        
                        <!-- Overlay Scanning HUD -->
                        <div class="absolute inset-4 border border-emerald-400/40 rounded-2xl pointer-events-none">
                            <div class="absolute top-2 left-2 w-4 h-4 border-t-2 border-l-2 border-emerald-400"></div>
                            <div class="absolute top-2 right-2 w-4 h-4 border-t-2 border-r-2 border-emerald-400"></div>
                            <div class="absolute bottom-2 left-2 w-4 h-4 border-b-2 border-l-2 border-emerald-400"></div>
                            <div class="absolute bottom-2 right-2 w-4 h-4 border-b-2 border-r-2 border-emerald-400"></div>
                        </div>

                        <!-- Top Live AR Badges -->
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-xl bg-stone-900/80 backdrop-blur-md text-[10px] font-bold text-emerald-400 border border-emerald-500/30 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                Skor Spot: 96/100
                            </span>
                            <span class="px-2 py-1 rounded-xl bg-stone-900/80 backdrop-blur-md text-[10px] font-bold text-amber-300 border border-white/10">
                                ☀️ Golden Light
                            </span>
                        </div>

                        <!-- AR Hotspots Simulation (Hanya Pin AR, Tanpa Gambar Tikar di Tengah) -->
                        <div class="relative z-10 flex flex-col items-center justify-center my-auto">
                            <!-- Center Pin -->
                            <div class="flex flex-col items-center animate-bounce-slow">
                                <div class="w-10 h-10 rounded-full bg-brand-500 text-white flex items-center justify-center text-sm shadow-xl border-2 border-white backdrop-blur-sm">
                                    <i class="fa-solid fa-rug"></i>
                                </div>
                                <span class="mt-1.5 px-3 py-1 rounded-full bg-stone-900/90 text-[10px] font-bold text-white border border-brand-400 shadow-lg whitespace-nowrap">
                                    📍 Spot Gelar Tikar
                                </span>
                            </div>
                        </div>

                        <!-- Bottom AR Action Overlay -->
                        <div class="relative z-10 p-2.5 rounded-2xl bg-stone-900/90 backdrop-blur-md border border-white/15 text-center space-y-1">
                            <p class="text-[11px] font-bold text-white">Rekomendasi: Paket C Pikniverse</p>
                            <p class="text-[9px] text-stone-400">Permukaan datar terdeteksi, ideal untuk Meja Kayu</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Featured Bundling Packages Section -->
<section class="py-16 bg-white border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-sage-700 bg-sage-50 border border-sage-200/80 px-3 py-1 rounded-full shadow-xs">✨ Pilihan Favorit</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">Pilihan Paket Bundling Piknik</h2>
            <p class="text-sm text-stone-600">Satu paket sudah dapat set perlengkapan komplit, rapi, dan serasi!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($packages->take(6) as $pkg)
                <div class="bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-xs hover:shadow-lg transition-all flex flex-col group">
                    <!-- Image -->
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img src="{{ asset($pkg->image_url) }}" alt="{{ $pkg->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-stone-800 shadow-xs">
                            <i class="fa-solid fa-users text-sage-600 mr-1"></i> {{ $pkg->capacity }}
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-baseline justify-between gap-2">
                                <h3 class="font-serif text-xl font-bold text-stone-900 group-hover:text-brand-600 transition-colors">{{ $pkg->name }}</h3>
                                <span class="font-bold text-xs text-brand-600 shrink-0">
                                    {{ round($pkg->price_per_day / 1000) }}K
                                </span>
                            </div>
                            <p class="text-xs text-stone-500 mt-1 line-clamp-2">{{ $pkg->tagline ?? $pkg->description }}</p>
                            
                            <!-- Included Items Preview -->
                            <div class="mt-4 pt-3 border-t border-stone-100">
                                <p class="text-[11px] font-bold text-stone-400 uppercase tracking-wider mb-2">Termasuk dalam paket:</p>
                                <ul class="space-y-1 text-xs text-stone-600">
                                    @foreach($pkg->items->take(4) as $item)
                                        <li class="flex items-center gap-2">
                                            <i class="fa-solid fa-circle-check text-sage-500 text-[10px]"></i>
                                            <span class="truncate">{{ $item->name }} (x{{ $item->pivot->quantity }})</span>
                                        </li>
                                    @endforeach
                                    @if($pkg->items->count() > 4)
                                        <li class="text-[11px] text-stone-400 pl-4">+ {{ $pkg->items->count() - 4 }} barang lainnya</li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        <!-- Price & CTA -->
                        <div class="pt-4 border-t border-stone-100 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] text-stone-400 font-semibold uppercase">Tarif Sewa</p>
                                <p class="text-lg font-bold text-brand-600">
                                    Rp {{ number_format($pkg->price_per_day, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-stone-400">/ hari</span>
                                </p>
                                <p class="text-[10px] text-brand-700 font-medium">Deposit (DP 50%): Rp {{ number_format($pkg->price_per_day * 0.5, 0, ',', '.') }}</p>
                            </div>

                            <a href="{{ route('packages.show', $pkg->slug) }}" 
                               class="py-2.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-xs hover:shadow transition-all">
                                Pilih Paket
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-2 py-3 px-6 rounded-2xl bg-stone-800 hover:bg-brand-500 text-white font-bold text-sm shadow-xs transition-all">
                <span>Lihat Seluruh 11 Paket Bundling</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Featured Single Items (Real Photos from Flyer) -->
<section class="py-16 bg-stone-50 border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Sewa Satuan</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-2">Daftar Alat Satuan Pilihan</h2>
                <p class="text-sm text-stone-500">Mulai dari Rp 2.000 / hari, pilih bebas sesuai selera</p>
            </div>
            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 hover:text-brand-700">
                Buka Katalog Lengkap (30 Alat) <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
            @foreach($featuredItems as $item)
                <div class="bg-white rounded-2xl p-4 border border-stone-200 hover:border-brand-400 hover:shadow-md transition-all flex flex-col justify-between group text-center">
                    <div>
                        <!-- Circular Real Product Photo -->
                        <div class="w-28 h-28 mx-auto rounded-full overflow-hidden bg-stone-100 border-2 border-stone-200 group-hover:border-brand-400 transition-colors p-1 mb-3">
                            <img src="{{ asset($item->image_url) }}" alt="{{ $item->name }}" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">{{ $item->category->name }}</span>
                        <h4 class="font-bold text-xs text-stone-900 mt-1 line-clamp-1 group-hover:text-brand-600 transition-colors">{{ $item->name }}</h4>
                    </div>

                    <div class="mt-3 pt-2 border-t border-stone-100">
                        <p class="text-sm font-black text-brand-600">
                            Rp {{ number_format($item->rent_price_per_day, 0, ',', '.') }}
                            <span class="text-[10px] font-normal text-stone-400">/ hari</span>
                        </p>
                        <a href="{{ route('catalog.show', $item->slug) }}" 
                           class="mt-2 block w-full py-1.5 rounded-lg bg-stone-100 hover:bg-brand-500 hover:text-white font-bold text-[11px] text-stone-700 transition-colors">
                            Sewa Alat
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How It Works Section (4 Steps) -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14 space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-sage-700 bg-sage-50 border border-sage-200/80 px-3 py-1 rounded-full shadow-xs">🧺 Alur Sewa Praktis</span>
            <h2 class="font-serif text-3xl font-bold text-stone-900">Cara Mudah Sewa di Pikniverse</h2>
            <p class="text-sm text-stone-600">Hanya 4 langkah cepat dari pemesanan hingga serah terima barang</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-6 rounded-3xl border border-stone-200/80 text-center space-y-3 hover:shadow-sm hover:border-brand-200 transition-all shadow-xs">
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-700 border border-brand-200 font-bold text-xl mx-auto flex items-center justify-center">1</div>
                <h4 class="font-bold text-base text-stone-900">Pilih Alat / Paket</h4>
                <p class="text-xs text-stone-500 leading-relaxed">Tentukan tanggal piknik Anda, sistem otomatis mengecek ketersediaan stok barang secara real-time.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-stone-200/80 text-center space-y-3 hover:shadow-sm hover:border-sage-200 transition-all shadow-xs">
                <div class="w-12 h-12 rounded-2xl bg-sage-50 text-sage-700 border border-sage-200 font-bold text-xl mx-auto flex items-center justify-center">2</div>
                <h4 class="font-bold text-base text-stone-900">Checkout & Bayar</h4>
                <p class="text-xs text-stone-500 leading-relaxed">Unggah KTP jaminan, pilih ambil sendiri/diantar, lalu bayar deposit (DP 50%) via QRIS / VA Bank.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-stone-200/80 text-center space-y-3 hover:shadow-sm hover:border-amber-200 transition-all shadow-xs">
                <div class="w-12 h-12 rounded-2xl bg-earth-butter text-[#8A6A1E] border border-[#F3E5A8] font-bold text-xl mx-auto flex items-center justify-center">3</div>
                <h4 class="font-bold text-base text-stone-900">Ambil & Pelunasan</h4>
                <p class="text-xs text-stone-500 leading-relaxed">Ambil perlengkapan di tempat, lakukan pelunasan sisa 50%, dan nikmati momen piknik indah bersama orang terkasih.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-stone-200/80 text-center space-y-3 hover:shadow-sm hover:border-stone-300 transition-all shadow-xs">
                <div class="w-12 h-12 rounded-2xl bg-stone-100 text-stone-700 border border-stone-200 font-bold text-xl mx-auto flex items-center justify-center">4</div>
                <h4 class="font-bold text-base text-stone-900">Kembalikan & Selesai</h4>
                <p class="text-xs text-stone-500 leading-relaxed">Setelah selesai digunakan, kembalikan barang ke tokoh. Admin menginspeksi kelengkapan dan kartu identitas jaminan diserahkan kembali utuh.</p>
            </div>
        </div>
    </div>
</section>
@endsection
