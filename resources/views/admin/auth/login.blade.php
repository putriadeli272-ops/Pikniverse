<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Backoffice - Admin & Pemilik Toko | Pikniverse</title>
    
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
                            500: '#5F8569',
                            600: '#4B6C54',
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
</head>
<body class="bg-stone-950 text-stone-100 font-sans min-h-screen flex items-center justify-center p-4 selection:bg-brand-500 selection:text-white relative overflow-x-hidden">

    <!-- Subtle Background Glow -->
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-brand-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-md w-full relative z-10 space-y-6">
        
        <!-- Header Brand -->
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-500 to-stone-900 border border-brand-400/30 text-white shadow-xl shadow-brand-500/20 mb-1">
                <i class="fa-solid fa-shield-halved text-2xl text-white"></i>
            </div>
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-[11px] font-bold uppercase tracking-wider mb-2">
                    🔒 Portal Khusus Admin & Pemilik Toko
                </span>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white tracking-tight">Pikniverse Backoffice</h1>
                <p class="text-xs text-stone-400 mt-1">Sistem Manajemen Inventaris, Reservasi Sewa & Laporan Keuangan</p>
            </div>
        </div>

        <!-- Flash Message -->
        @if(session('info'))
            <div class="p-3.5 rounded-2xl bg-sky-950/60 border border-sky-800 text-sky-300 text-xs flex items-center gap-2.5">
                <i class="fa-solid fa-circle-info text-sky-400 text-sm"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="p-3.5 rounded-2xl bg-rose-950/60 border border-rose-800 text-rose-300 text-xs flex items-center gap-2.5">
                <i class="fa-solid fa-circle-exclamation text-rose-400 text-sm"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Card Box -->
        <div class="bg-stone-900/90 backdrop-blur-md p-6 sm:p-8 rounded-3xl border border-stone-800 shadow-2xl space-y-6">
            
            <!-- Quick Demo Credentials Box -->
            <div class="bg-stone-800/80 border border-stone-700/80 rounded-2xl p-3.5 text-xs text-stone-300 space-y-2">
                <div class="flex items-center gap-2 text-stone-400 font-semibold text-[11px]">
                    <i class="fa-solid fa-key text-amber-400"></i>
                    <span>Pilihan Akun Resmi Pikniverse (Klik untuk Isi):</span>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="fillAdmin('admin@pikniverse.com', 'admin123')"
                            class="p-2.5 bg-stone-900/90 rounded-xl border border-stone-700 hover:border-brand-500 text-left transition-all group">
                        <p class="font-bold text-white text-xs group-hover:text-brand-400 transition-colors">⚙️ Admin Staf</p>
                        <p class="text-[10px] text-stone-400 truncate">admin@pikniverse.com</p>
                    </button>
                    <button type="button" onclick="fillAdmin('owner@pikniverse.com', 'owner123')"
                            class="p-2.5 bg-stone-900/90 rounded-xl border border-stone-700 hover:border-brand-500 text-left transition-all group">
                        <p class="font-bold text-white text-xs group-hover:text-brand-400 transition-colors">👑 Owner Toko</p>
                        <p class="text-[10px] text-stone-400 truncate">owner@pikniverse.com</p>
                    </button>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="admin_email" class="block text-xs font-semibold text-stone-300 uppercase tracking-wider mb-1.5">Email Pengelola</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-500">
                            <i class="fa-regular fa-envelope text-sm"></i>
                        </span>
                        <input id="admin_email" name="email" type="email" autocomplete="email" required
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-stone-950 border border-stone-700 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 text-white placeholder-stone-600 text-sm transition-all"
                               placeholder="admin@pikniverse.com" value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admin_password" class="block text-xs font-semibold text-stone-300 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-500">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </span>
                        <input id="admin_password" name="password" type="password" required
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-stone-950 border border-stone-700 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 text-white placeholder-stone-600 text-sm transition-all"
                               placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-stone-400 hover:text-stone-300">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-stone-950 border-stone-700 text-brand-600 focus:ring-brand-500">
                        <span>Ingat sesi saya</span>
                    </label>
                    <span class="text-stone-500 text-[11px]">Akses Resmi Terenkripsi</span>
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-brand-600 to-brand-500 hover:from-brand-500 hover:to-brand-400 text-white font-bold text-sm shadow-lg shadow-brand-500/20 transition-all hover:shadow-brand-500/30 hover:-translate-y-0.5">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk ke Dashboard Admin
                </button>
            </form>

            <div class="pt-3 border-t border-stone-800 text-center space-y-2 text-xs">
                <p class="text-stone-400">
                    Bukan Admin atau Pemilik Toko?
                    <a href="{{ route('login') }}" class="font-bold text-brand-400 hover:text-brand-300 underline underline-offset-2 ml-1">
                        Masuk sebagai Pelanggan
                    </a>
                </p>
            </div>
        </div>

        <!-- Back to Website -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-medium text-stone-500 hover:text-stone-300 transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Beranda Website Pikniverse</span>
            </a>
        </div>

    </div>

    <script>
        function fillAdmin(email, password) {
            document.getElementById('admin_email').value = email;
            document.getElementById('admin_password').value = password;
        }
    </script>
</body>
</html>

