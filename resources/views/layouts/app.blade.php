<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pikniverse - Sewa Perlengkapan Piknik Estetis & Praktis')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-pikniverse.jpg') }}">
    
    <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#FDF5F5',
                            100: '#FCEBEB',
                            200: '#F8D5D5',
                            300: '#F1B2B2',
                            400: '#E48585',
                            500: '#C24141', // Soft Gingham Picnic Red (Warna Karpet Piknik Merah Soft)
                            600: '#A83232',
                            700: '#8D2626',
                            800: '#742020',
                            900: '#5D1B1B',
                        },
                        sage: {
                            50: '#F4F8F5',
                            100: '#E5EDE6',
                            200: '#CBDBCB',
                            300: '#ADC2AF',
                            400: '#8FA792',
                            500: '#5F8569', // Soft Botanical Nature Grass
                            600: '#4B6C54',
                            700: '#3B5441',
                            800: '#2C3F31',
                            900: '#1E2B21',
                        },
                        earth: {
                            cream: '#FFFDFB',
                            sand: '#F7F2EB',
                            wood: '#C99E7A',
                            butter: '#FEF7DA',
                            gingham: '#C24141',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Mencegah overflow horizontal agar background announcement bar tidak terpotong */
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
            width: 100%;
        }

        /* Clean Aesthetic Picnic Background (Warna Linen, Merah Gingham Soft & Rumput Segar) */
        .pattern-bg {
            background-color: #FAF7F2;
            background-image: 
                radial-gradient(circle at 85% 15%, rgba(254, 247, 218, 0.6) 0%, transparent 40%),
                radial-gradient(circle at 15% 85%, rgba(95, 133, 105, 0.06) 0%, transparent 45%),
                radial-gradient(circle at 90% 85%, rgba(194, 65, 65, 0.05) 0%, transparent 40%),
                linear-gradient(90deg, rgba(194, 65, 65, 0.035) 1px, transparent 1px),
                linear-gradient(rgba(194, 65, 65, 0.035) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 28px 28px, 28px 28px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FFFDFB] text-stone-800 font-sans flex flex-col min-h-screen selection:bg-brand-500 selection:text-white w-full max-w-full overflow-x-hidden">

    <!-- Top Announcement Bar (Full-Width Soft Pink Pastel - Tidak Terpotong) -->
    <div class="w-full bg-gradient-to-r from-pink-200 via-pink-100 to-rose-200 text-pink-950 border-b border-pink-300/70 text-xs sm:text-sm py-2.5 px-4 text-center font-semibold tracking-wide shadow-xs relative">
        <div class="max-w-7xl mx-auto flex items-center justify-center gap-2 flex-wrap">
            <span>✨ Nikmati liburan santai tanpa repot bawa alat! Sewa paket piknik lengkap & siap pakai di <strong class="underline decoration-pink-500 underline-offset-2 text-pink-950 font-extrabold">Pikniverse</strong>.</span>
        </div>
    </div>

    <!-- Main Navigation Header (Full Width & Anti-Overflow) -->
    <header class="w-full bg-[#FFFDFB]/95 backdrop-blur-md sticky top-0 z-40 border-b border-stone-200/60 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6 xl:px-8">
            <div class="flex items-center justify-between h-20 gap-3">
                
                <!-- 1. Left: Logo Brand Pikniverse (Shrink-0, Pasti Utuh & Tidak Geser) -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <img src="{{ asset('images/logo-pikniverse.jpg') }}" alt="Logo Pikniverse" class="w-10 h-10 lg:w-11 lg:h-11 rounded-2xl object-cover shadow-xs border border-pink-200 group-hover:scale-105 transition-all duration-300">
                    <div class="leading-tight">
                        <span class="font-serif text-lg lg:text-xl xl:text-2xl font-bold tracking-tight text-stone-900 group-hover:text-pink-600 transition-colors block">Pikniverse</span>
                        <p class="text-[8px] lg:text-[9px] font-bold tracking-wider text-pink-600 uppercase">
                            YOUR PICNIC, YOUR UNIVERSE
                        </p>
                    </div>
                </a>

                <!-- 2. Center: Desktop Navigation Links (Direct Sibling, Single Line, Bebas Tumpukan) -->
                <nav class="hidden lg:flex items-center gap-2.5 xl:gap-5 text-xs lg:text-[13px] xl:text-sm font-semibold shrink-0 text-stone-700">
                    <a href="{{ route('home') }}" class="whitespace-nowrap {{ request()->routeIs('home') ? 'text-brand-600 font-bold' : 'hover:text-brand-600' }} transition-colors">
                        Beranda
                    </a>

                    <!-- Paket Hemat -->
                    <a href="{{ route('packages.index') }}" class="whitespace-nowrap inline-flex items-center gap-1 {{ request()->routeIs('packages.*') ? 'text-brand-600 font-bold' : 'hover:text-brand-600' }} transition-colors">
                        Paket Hemat
                    </a>

                    <!-- Katalog Satuan -->
                    <a href="{{ route('catalog') }}" class="whitespace-nowrap {{ request()->routeIs('catalog*') ? 'text-brand-600 font-bold' : 'hover:text-brand-600' }} transition-colors">
                        Katalog Satuan
                    </a>
                    
                    <!-- AR Spot Finder (Pill dengan Badge BARU) -->
                    <a href="{{ route('ar.scanner') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-2.5 xl:px-3 py-1 rounded-full bg-[#FFF8F3] border border-brand-200/90 hover:bg-brand-50 text-brand-700 transition-all shadow-2xs group {{ request()->routeIs('ar.*') ? 'ring-2 ring-brand-400' : '' }}">
                        <i class="fa-solid fa-camera-retro text-xs text-brand-500 group-hover:rotate-12 transition-transform"></i>
                        <span class="font-bold text-xs text-brand-800">AR Spot<span class="hidden xl:inline"> Finder</span></span>
                        <span class="bg-brand-500 text-white text-[9px] font-bold px-1.5 py-0.2 rounded-full uppercase tracking-wider">BARU</span>
                    </a>

                    <!-- Brosur Price List -->
                    <a href="{{ route('home') }}#pricelists" class="whitespace-nowrap inline-flex items-center gap-1.5 hover:text-brand-600 transition-colors">
                        <i class="fa-regular fa-file-lines text-xs text-brand-500"></i>
                        <span><span class="hidden xl:inline">Brosur </span>Price List</span>
                    </a>

                    <!-- Lacak Booking -->
                    <a href="{{ route('tracking') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 {{ request()->routeIs('tracking') ? 'text-brand-600 font-bold' : 'hover:text-brand-600' }} transition-colors">
                        <i class="fa-solid fa-magnifying-glass text-xs text-stone-400"></i>
                        <span>Lacak<span class="hidden xl:inline"> Booking</span></span>
                    </a>
                </nav>

                <!-- 3. Right: Actions (Cart & Auth) (Direct Sibling, Shrink-0, Bebas Tumpukan) -->
                <div class="flex items-center gap-2 xl:gap-3 shrink-0">
                    <!-- Cart Button -->
                    @php
                        $cart = session()->get('pikniverse_cart', []);
                        $cartCount = array_sum(array_column($cart, 'quantity'));
                    @endphp
                    <a href="{{ route('cart') }}" class="relative p-2 rounded-xl bg-stone-100/80 hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition-all border border-stone-200/70 shadow-2xs">
                        <i class="fa-solid fa-basket-shopping text-base"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 bg-brand-500 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center shadow-xs ring-2 ring-white">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Auth Dropdown / Buttons -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 p-1.5 pr-3 rounded-full bg-white border border-stone-200/70 hover:bg-stone-50 transition-colors text-sm font-medium">
                                <div class="w-8 h-8 rounded-full bg-brand-500 text-white flex items-center justify-center font-bold text-xs uppercase shadow-xs">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </div>
                                <span class="hidden sm:inline max-w-[120px] truncate text-stone-800 font-semibold">{{ Auth::user()->name }}</span>
                                @if(!Auth::user()->isAdmin())
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-pink-100 text-pink-700 text-[10px] font-extrabold border border-pink-200 shadow-2xs">
                                        <i class="fa-solid fa-gem text-[9px] text-pink-500"></i>
                                        <span>{{ Auth::user()->points ?? 0 }} Pts</span>
                                    </span>
                                @endif
                                <i class="fa-solid fa-chevron-down text-xs text-stone-400"></i>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" x-cloak
                                 class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-stone-100 py-2 z-50">
                                <div class="px-4 py-2 border-b border-stone-100">
                                    <p class="text-xs text-stone-400">Masuk sebagai</p>
                                    <p class="text-sm font-bold text-stone-800 truncate">{{ Auth::user()->email }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold rounded-full {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ strtoupper(Auth::user()->role) }}
                                    </span>
                                </div>

                                @if(!Auth::user()->isAdmin())
                                    <div class="mx-3 my-2 p-2.5 rounded-xl bg-gradient-to-r from-pink-50 via-rose-50 to-pink-100/60 border border-pink-200/80 text-left">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-bold text-pink-900 flex items-center gap-1.5">
                                                <i class="fa-solid fa-gem text-pink-500"></i> Saldo Reward:
                                            </span>
                                            <span class="font-black text-pink-700 text-sm">{{ Auth::user()->points ?? 0 }} Poin</span>
                                        </div>
                                        <div class="w-full bg-pink-200/60 h-1.5 rounded-full mt-2 overflow-hidden">
                                            <div class="bg-pink-500 h-full rounded-full transition-all duration-500" 
                                                 style="width: {{ min(100, ((Auth::user()->points ?? 0) / 60) * 100) }}%"></div>
                                        </div>
                                        <div class="flex justify-between items-center text-[9px] text-pink-800 font-semibold mt-1">
                                            <span>20 Pts = Paket A Gratis</span>
                                            <span>60 Pts = Paket B Gratis</span>
                                        </div>
                                        <p class="text-[9px] text-stone-500 mt-1.5 leading-tight">
                                            Tiap 1x pemesanan = +2 poin reward!
                                        </p>
                                    </div>
                                @endif
                                
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-stone-700 hover:bg-brand-50 hover:text-brand-600">
                                        <i class="fa-solid fa-gauge-high w-4 text-brand-500"></i> Panel Admin Pikniverse
                                    </a>
                                @endif
                                
                                <a href="{{ route('tracking') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-stone-700 hover:bg-brand-50 hover:text-brand-600">
                                    <i class="fa-solid fa-receipt w-4 text-sage-600"></i> Riwayat Sewa Saya
                                </a>

                                <form action="{{ route('logout') }}" method="POST" class="pt-1 border-t border-stone-100">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 text-left">
                                        <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> Keluar (Logout)
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center gap-1.5">
                            <a href="{{ route('login') }}" class="whitespace-nowrap px-2.5 lg:px-3 py-2 text-xs xl:text-sm font-bold text-stone-600 hover:text-brand-600 transition-colors">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="whitespace-nowrap px-3.5 lg:px-4 py-2 lg:py-2.5 rounded-2xl bg-brand-500 hover:bg-brand-600 text-white text-xs xl:text-sm font-bold shadow-xs hover:shadow transition-all">
                                Daftar Akun
                            </a>
                        </div>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button class="lg:hidden p-2.5 rounded-2xl text-stone-600 hover:bg-white" 
                            onclick="document.getElementById('mobileNav').classList.toggle('hidden')">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobileNav" class="hidden lg:hidden border-t border-stone-200 bg-[#FAF8F5] px-4 pt-3 pb-5 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-stone-700 hover:bg-white">Beranda</a>
            <a href="{{ route('packages.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-base font-semibold text-stone-700 hover:bg-white">
                <span>Paket Hemat</span>
                <span class="bg-[#FEF7DA] text-[#8A6A1E] border border-[#F3E5A8] text-[10px] font-bold px-2 py-0.5 rounded-full">Favorit</span>
            </a>
            <a href="{{ route('catalog') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-stone-700 hover:bg-white">Katalog Satuan</a>
            <a href="{{ route('ar.scanner') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-base font-bold text-brand-700 bg-brand-50/60 border border-brand-200">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-camera-retro text-brand-500"></i>
                    <span>AR Spot Finder (Kamera Pintar)</span>
                </span>
                <span class="bg-brand-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">BARU</span>
            </a>
            <a href="{{ route('home') }}#pricelists" class="block px-3 py-2 rounded-xl text-base font-semibold text-stone-700 hover:bg-white">Brosur Price List</a>
            <a href="{{ route('tracking') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-stone-700 hover:bg-white">Lacak Booking</a>
            @guest
                <div class="pt-3 border-t border-stone-200 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-2xl border border-stone-300 font-bold text-sm bg-white">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-2xl bg-brand-500 text-white font-bold text-sm shadow-xs">Daftar Akun</a>
                </div>
            @endguest
        </div>
    </header>

    <!-- Flash Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="p-4 mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-sm animate-fade-in" role="alert">
                <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
                <div class="flex-1 font-medium text-sm">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 mb-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg mt-0.5"></i>
                <div class="flex-1 font-medium text-sm">{{ session('error') }}</div>
            </div>
        @endif

        @if(session('info'))
            <div class="p-4 mb-4 rounded-2xl bg-sky-50 border border-sky-200 text-sky-800 flex items-start gap-3 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-info text-sky-600 text-lg mt-0.5"></i>
                <div class="flex-1 font-medium text-sm">{{ session('info') }}</div>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-stone-900 text-stone-300 pt-16 pb-8 mt-20 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-stone-800">
                <!-- Brand Info -->
                <div class="space-y-4 md:col-span-1">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-pikniverse.jpg') }}" alt="Logo Pikniverse" class="w-12 h-12 rounded-2xl object-cover shadow-md border border-white/20">
                        <div>
                            <span class="font-serif text-2xl font-bold text-white tracking-tight block">Pikniverse</span>
                            <span class="text-[10px] text-pink-300 font-bold uppercase tracking-wider">Your Picnic, Your Universe</span>
                        </div>
                    </div>
                    <p class="text-sm text-stone-400 leading-relaxed">
                        Penyedia jasa sewa perlengkapan piknik estetis, tenda vintage, kursi camping santai, dan set piknik lengkap untuk momen santai terbaik Anda.
                    </p>
                    <div class="flex items-center gap-3 text-stone-400">
                        <a href="https://instagram.com/pikniverse" target="_blank" class="w-9 h-9 rounded-xl bg-stone-800 hover:bg-brand-500 hover:text-white flex items-center justify-center transition-all hover:scale-105" title="Instagram @pikniverse"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://tiktok.com/@pikniverse" target="_blank" class="w-9 h-9 rounded-xl bg-stone-800 hover:bg-brand-500 hover:text-white flex items-center justify-center transition-all hover:scale-105" title="TikTok @pikniverse"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="https://wa.me/6282196759292" target="_blank" class="w-9 h-9 rounded-xl bg-stone-800 hover:bg-sage-600 hover:text-white flex items-center justify-center transition-all hover:scale-105" title="WhatsApp 082196759292"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Navigasi -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Navigasi Layanan</h4>
                    <ul class="space-y-2.5 text-sm text-stone-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('ar.scanner') }}" class="hover:text-white text-stone-300 font-semibold transition-colors flex items-center gap-1.5"><i class="fa-solid fa-camera-retro text-sage-400 text-xs"></i> <span>AR Spot Finder AI</span> <span class="bg-sage-600 text-white text-[9px] font-bold px-1.5 py-0.2 rounded-full">AI SPOT</span></a></li>
                        <li><a href="{{ route('packages.index') }}" class="hover:text-white transition-colors">Paket Bundling Hemat</a></li>
                        <li><a href="{{ route('catalog') }}" class="hover:text-white transition-colors">Katalog Semua Alat</a></li>
                        <li><a href="{{ route('home') }}#pricelists" class="hover:text-white transition-colors">Brosur & Price List</a></li>
                        <li><a href="{{ route('cart') }}" class="hover:text-white transition-colors">Keranjang Sewa</a></li>
                        <li><a href="{{ route('tracking') }}" class="hover:text-white transition-colors">Lacak Status Pesanan</a></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-amber-300 transition-colors flex items-center gap-1.5 text-stone-400"><i class="fa-solid fa-lock text-amber-400 text-xs"></i> <span>Portal Admin & Owner</span></a></li>
                    </ul>
                </div>

                <!-- Informasi Ketentuan -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Ketentuan Sewa</h4>
                    <ul class="space-y-2.5 text-sm text-stone-400">
                        <li><i class="fa-solid fa-circle-check text-sage-400 mr-1.5"></i> Durasi sewa dihitung 24 jam</li>
                        <li><i class="fa-solid fa-circle-check text-sage-400 mr-1.5"></i> Jaminan fisik KTP/KTM/SIM</li>
                        <li><i class="fa-solid fa-circle-check text-sage-400 mr-1.5"></i> Booking mudah via DP 50% (Deposit)</li>
                        <li><i class="fa-solid fa-circle-check text-sage-400 mr-1.5"></i> Bersih, higienis & siap pakai</li>
                    </ul>
                </div>

                <!-- Workshop & Kontak -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Workshop & Kontak</h4>
                    <ul class="space-y-3 text-sm text-stone-400">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-brand-500 mt-1"></i>
                            <span>Workshop Pikniverse, Jl. Makmur DG Sitakka, Maros Sulawesi Selatan</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                            <span>082196759292 (Admin Chat)</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-clock text-amber-500"></i>
                            <span>Buka Setiap Hari: 08.00 - 22.00 WITA</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-stone-500 gap-4">
                <p>&copy; {{ date('Y') }} Pikniverse. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <span>Sistem Informasi Penyewaan Perlengkapan Piknik</span>
                    <span>&bull;</span>
                    <a href="{{ route('admin.login') }}" class="hover:text-amber-300 text-stone-400 transition-colors flex items-center gap-1 font-medium"><i class="fa-solid fa-user-shield text-amber-400 text-[11px]"></i> Masuk Admin & Pemilik Toko</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

