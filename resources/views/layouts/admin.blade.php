<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Pikniverse')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-pikniverse.jpg') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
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
                            500: '#C24141',
                            600: '#A83232',
                            700: '#8D2626',
                        },
                        sage: {
                            50: '#F4F8F5',
                            100: '#E5EDE6',
                            200: '#CBDBCB',
                            500: '#5F8569',
                            600: '#4B6C54',
                            700: '#3B5441',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Maros Sans"', 'sans-serif'],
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
    </style>
    @stack('styles')
</head>
<body class="bg-stone-100 text-stone-800 font-sans min-h-screen flex" x-data="{ sidebarOpen: false }">

    <!-- Sidebar Overlay for Mobile -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak
         class="fixed inset-0 z-40 bg-stone-900/50 backdrop-blur-sm lg:hidden"></div>

    <!-- Sidebar Navigation -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-stone-900 text-stone-300 flex flex-col transition-transform duration-300 ease-in-out">
        
        <!-- Brand Header -->
        <div class="h-20 px-6 flex items-center justify-between border-b border-stone-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-pikniverse.jpg') }}" alt="Logo Pikniverse" class="w-10 h-10 rounded-xl object-cover shadow-md border border-white/20">
                <div>
                    <h1 class="font-serif text-lg font-bold text-white tracking-tight">Pikniverse</h1>
                    <p class="text-[10px] uppercase tracking-wider text-brand-400 font-semibold">Admin Panel</p>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-stone-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <p class="px-3 pb-2 text-[11px] font-bold text-stone-500 uppercase tracking-wider">Navigasi Utama</p>

            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-brand-500 text-white font-semibold shadow-md' : 'text-stone-400 hover:text-white hover:bg-stone-800' }}">
                <i class="fa-solid fa-gauge-high w-5 text-center"></i>
                <span>Dashboard Analitik</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('admin.bookings.*') ? 'bg-brand-500 text-white font-semibold shadow-md' : 'text-stone-400 hover:text-white hover:bg-stone-800' }}">
                <i class="fa-solid fa-calendar-check w-5 text-center"></i>
                <span>Data Reservasi Sewa</span>
            </a>

            <a href="{{ route('admin.returns.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('admin.returns.*') ? 'bg-brand-500 text-white font-semibold shadow-md' : 'text-stone-400 hover:text-white hover:bg-stone-800' }}">
                <i class="fa-solid fa-clipboard-check w-5 text-center"></i>
                <span>Inspeksi & Pengembalian</span>
            </a>

            <p class="px-3 pt-5 pb-2 text-[11px] font-bold text-stone-500 uppercase tracking-wider">Inventaris & Produk</p>

            <a href="{{ route('admin.items.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('admin.items.*') ? 'bg-brand-500 text-white font-semibold shadow-md' : 'text-stone-400 hover:text-white hover:bg-stone-800' }}">
                <i class="fa-solid fa-boxes-stacked w-5 text-center"></i>
                <span>Kelola Perlengkapan</span>
            </a>

            <a href="{{ route('admin.packages.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('admin.packages.*') ? 'bg-brand-500 text-white font-semibold shadow-md' : 'text-stone-400 hover:text-white hover:bg-stone-800' }}">
                <i class="fa-solid fa-cubes w-5 text-center"></i>
                <span>Paket Bundling Hemat</span>
            </a>

            <p class="px-3 pt-5 pb-2 text-[11px] font-bold text-stone-500 uppercase tracking-wider">Laporan & Evaluasi</p>

            <a href="{{ route('admin.reports.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-brand-500 text-white font-semibold shadow-md' : 'text-stone-400 hover:text-white hover:bg-stone-800' }}">
                <i class="fa-solid fa-chart-line w-5 text-center"></i>
                <span>Laporan Keuangan</span>
            </a>
        </nav>

        <!-- User Profile & Sign Out Footer -->
        <div class="p-4 border-t border-stone-800">
            <div class="flex items-center gap-3 px-3 py-2 mb-2">
                <div class="w-9 h-9 rounded-full bg-sage-500 text-white flex items-center justify-center font-bold text-xs">
                    {{ substr(Auth::user()->name ?? 'A', 0, 2) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'Admin Pikniverse' }}</p>
                    <p class="text-[10px] text-stone-400 capitalize">{{ Auth::user()->role ?? 'Admin' }}</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('home') }}" target="_blank" class="text-center py-2 px-3 rounded-lg bg-stone-800 hover:bg-stone-700 text-stone-300 text-xs font-semibold">
                    <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Web
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-center py-2 px-3 rounded-lg bg-rose-900/50 hover:bg-rose-800 text-rose-200 text-xs font-semibold">
                        <i class="fa-solid fa-power-off mr-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
        
        <!-- Top Navigation Bar -->
        <header class="h-20 bg-white border-b border-stone-200 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden text-stone-600 hover:text-stone-900 p-2 rounded-lg">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div>
                    <h2 class="text-lg font-bold text-stone-900">@yield('page_title', 'Dashboard')</h2>
                    <p class="text-xs text-stone-500">Pikniverse Management System</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-stone-200 text-xs font-bold text-stone-700 hover:bg-stone-50 transition-colors">
                    <i class="fa-solid fa-eye text-brand-500"></i> Lihat Web Publik
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-6 sm:px-8 pt-6">
            @if(session('success'))
                <div class="p-4 mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
                    <div class="flex-1 font-medium text-sm">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 mb-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg mt-0.5"></i>
                    <div class="flex-1 font-medium text-sm">{{ session('error') }}</div>
                </div>
            @endif
        </div>

        <!-- Dynamic Body Content -->
        <main class="flex-1 p-6 sm:p-8">
            @yield('content')
        </main>

        <!-- Admin Footer -->
        <footer class="p-6 bg-white border-t border-stone-200 text-center text-xs text-stone-400">
            &copy; {{ date('Y') }} Pikniverse - Sistem Informasi Penyewaan Perlengkapan Piknik
        </footer>
    </div>

    @stack('scripts')
</body>
</html>

