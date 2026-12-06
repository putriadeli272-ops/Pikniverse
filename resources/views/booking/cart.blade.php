@extends('layouts.app')

@section('title', 'Keranjang Sewa - Pikniverse')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="font-serif text-3xl font-bold text-stone-900">Keranjang Sewa</h1>
        <p class="text-sm text-stone-500 mt-1">Periksa kembali perlengkapan dan periode tanggal piknik Anda</p>
    </div>

    @if(count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left: Cart Items & Date Picker -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- Loyalty Reward Member & Guest Notice -->
                @auth
                    @php $userPts = auth()->user()->points; @endphp
                    <div class="p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-pink-50 via-rose-50 to-pink-100/60 border border-pink-200/90 shadow-2xs space-y-3">
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-pink-500 to-rose-600 text-white flex items-center justify-center text-lg shadow-xs">
                                    <i class="fa-solid fa-gem"></i>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-pink-700 bg-pink-200/70 px-2 py-0.5 rounded-full">Member Pikniverse</span>
                                    <h4 class="font-bold text-sm text-stone-900 mt-0.5">{{ auth()->user()->name }}</h4>
                                </div>
                            </div>
                            <div class="bg-white/90 px-3.5 py-1.5 rounded-2xl border border-pink-200 shadow-2xs text-right">
                                <span class="text-[9px] font-bold uppercase tracking-wider text-pink-600 block">Saldo Poin</span>
                                <span class="text-lg font-black text-pink-600">{{ $userPts }} <span class="text-xs font-semibold">Poin</span></span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2 border-t border-pink-200/70 text-xs">
                            <span class="text-stone-600">
                                <i class="fa-solid fa-gift text-pink-500 mr-1"></i> Bonus: <strong>+2 Poin</strong> didapat saat menyelesaikan pesanan ini.
                            </span>
                            <div class="flex items-center gap-2">
                                @if($userPts >= 20)
                                    <form action="{{ route('cart.claim_reward') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="target" value="paket-a">
                                        <button type="submit" class="px-3 py-1 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs shadow-2xs transition-all">
                                            Tukar 20 Pts (Paket A)
                                        </button>
                                    </form>
                                @endif
                                @if($userPts >= 60)
                                    <form action="{{ route('cart.claim_reward') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="target" value="paket-b">
                                        <button type="submit" class="px-3 py-1 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-2xs transition-all">
                                            Tukar 60 Pts (Paket B)
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-amber-50 via-pink-50 to-rose-50 border border-pink-200 text-stone-800 shadow-2xs">
                        <div class="flex items-start justify-between flex-wrap gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-2xl bg-pink-500 text-white flex items-center justify-center text-sm shrink-0 mt-0.5 shadow-2xs">
                                    <i class="fa-solid fa-gift"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-xs sm:text-sm text-stone-900">Bisa Pesan Tanpa Akun atau Buat Akun untuk Hadiah Poin</p>
                                    <p class="text-[11px] text-stone-600 mt-0.5 leading-relaxed">
                                        Pesan sewa santai tanpa wajib mendaftar. Jika mendaftar/login, setiap 1x pesan akan memberikan <strong>+2 Poin</strong> (20 Pts = Gratis Paket A, 60 Pts = Gratis Paket B).
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 pt-1 sm:pt-0 shrink-0 ml-auto sm:ml-0">
                                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-white border border-pink-300 text-pink-700 hover:bg-pink-100 font-bold text-xs shadow-2xs transition-all">
                                    Masuk
                                </a>
                                <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs shadow-2xs transition-all">
                                    Daftar Akun
                                </a>
                            </div>
                        </div>
                    </div>
                @endauth

                <!-- Rental Dates Selector Card -->
                <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm">
                    <form action="{{ route('cart.update') }}" method="POST" id="dateForm">
                        @csrf
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pb-4 border-b border-stone-100 mb-4">
                            <div>
                                <h3 class="font-bold text-sm text-stone-900">Periode Tanggal Sewa</h3>
                                <p class="text-xs text-stone-500">Durasi sewa saat ini: <strong class="text-brand-600 text-sm">{{ $durationDays }} Hari</strong> (24 jam/hari)</p>
                            </div>
                            <button type="submit" class="text-xs font-bold text-brand-600 hover:text-brand-700 bg-brand-50 px-3 py-1.5 rounded-xl border border-brand-200">
                                <i class="fa-solid fa-arrows-rotate mr-1"></i> Terapkan Tanggal
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Mulai Sewa (Ambil)</label>
                                <input type="date" name="start_date" min="{{ date('Y-m-d') }}" value="{{ $rentalDates['start_date'] }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm font-medium">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Selesai Sewa (Kembali)</label>
                                <input type="date" name="end_date" min="{{ date('Y-m-d') }}" value="{{ $rentalDates['end_date'] }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm font-medium">
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Items Table Card -->
                <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
                    <form action="{{ route('cart.update') }}" method="POST">
                        @csrf
                        <div class="p-6 pb-3 flex items-center justify-between border-b border-stone-100">
                            <h3 class="font-bold text-sm text-stone-900">Daftar Barang ({{ count($cart) }} Item)</h3>
                            <button type="submit" class="text-xs font-bold text-sage-600 hover:text-sage-700 bg-sage-50 px-3 py-1.5 rounded-xl border border-sage-200">
                                <i class="fa-solid fa-sync mr-1"></i> Perbarui Kuantitas
                            </button>
                        </div>

                        <div class="divide-y divide-stone-100">
                            @foreach($cart as $key => $item)
                                <div class="p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                                    <div class="flex items-center gap-4 w-full sm:w-auto">
                                        <img src="{{ asset($item['image_url']) }}" alt="{{ $item['name'] }}" class="w-16 h-16 rounded-2xl object-cover bg-stone-100 border border-stone-200 shrink-0">
                                        <div>
                                            <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $item['type'] === 'package' ? 'bg-amber-100 text-amber-800' : 'bg-stone-100 text-stone-600' }}">
                                                {{ $item['type'] === 'package' ? 'Paket Bundling' : 'Perlengkapan Satuan' }}
                                            </span>
                                            <h4 class="font-bold text-sm text-stone-900 mt-1">{{ $item['name'] }}</h4>
                                            <p class="text-xs text-brand-600 font-semibold mt-0.5">
                                                Rp {{ number_format($item['price_per_day'], 0, ',', '.') }} / hari
                                                <span class="text-stone-400 font-normal text-[11px]">(Deposit 50%: Rp {{ number_format($item['deposit_price'], 0, ',', '.') }})</span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto pt-3 sm:pt-0 border-t sm:border-0 border-stone-100">
                                        <!-- Quantity -->
                                        <div class="flex items-center gap-2">
                                            <label class="text-xs text-stone-400 font-medium">Qty:</label>
                                            <input type="number" name="quantities[{{ $key }}]" value="{{ $item['quantity'] }}" min="1" max="10"
                                                   class="w-16 px-2 py-1.5 rounded-xl border border-stone-300 text-center text-sm font-bold">
                                        </div>

                                        <!-- Subtotal Item -->
                                        <div class="text-right min-w-[100px]">
                                            <p class="text-xs text-stone-400 font-medium">Subtotal Sewa</p>
                                            <p class="text-sm font-bold text-stone-900">
                                                Rp {{ number_format($item['price_per_day'] * $item['quantity'] * $durationDays, 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <!-- Remove Button -->
                                        <a href="{{ route('cart.remove', $key) }}" class="text-stone-400 hover:text-rose-500 p-2 transition-colors" title="Hapus Item">
                                            <i class="fa-regular fa-trash-can text-base"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </form>
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('catalog') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i> Tambah Perlengkapan Lainnya
                    </a>
                </div>

            </div>

            <!-- Right: Cost Breakdown & Checkout -->
            <div class="lg:col-span-4">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xl shadow-stone-200/40 space-y-6 sticky top-28">
                    <h3 class="font-serif text-xl font-bold text-stone-900">Ringkasan Biaya</h3>

                    <div class="space-y-3 text-xs text-stone-600">
                        <div class="flex justify-between items-center">
                            <span>Durasi Sewa:</span>
                            <span class="font-bold text-stone-800">{{ $durationDays }} Hari</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Subtotal Biaya Sewa:</span>
                            <span class="font-bold text-stone-900 text-sm">Rp {{ number_format($subtotalRent, 0, ',', '.') }}</span>
                        </div>
                        
                        <!-- Box Rincian Deposit 50% -->
                        <div class="p-3.5 rounded-2xl bg-amber-50/80 border border-amber-200/90 space-y-2">
                            <div class="flex justify-between items-center text-amber-900">
                                <span class="font-bold flex items-center gap-1.5">
                                    <i class="fa-solid fa-receipt text-amber-600"></i> Deposit (DP 50% Booking):
                                </span>
                                <span class="font-black text-sm text-amber-700">Rp {{ number_format($totalDeposit, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[11px] text-stone-600 pt-1 border-t border-amber-200/60">
                                <span>Sisa Pelunasan (50%):</span>
                                <span class="font-bold text-stone-800">Rp {{ number_format($remainingBalance, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-[10px] text-amber-800 leading-tight">
                                *Deposit adalah pembayaran uang muka 50% dari harga sewa untuk mengunci jadwal pemesanan. Sisa 50% dilunasi saat serah terima alat.
                            </p>
                        </div>

                        <!-- Jaminan Identitas Info -->
                        <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-900 leading-relaxed flex items-start gap-2">
                            <i class="fa-solid fa-id-card text-emerald-600 mt-0.5"></i>
                            <div>
                                <strong>Jaminan Sewa:</strong> Menggunakan identitas fisik asli (KTP / KTM / SIM) saat serah terima barang tanpa biaya deposit jaminan uang tambahan.
                            </div>
                        </div>
                    </div>

                    <!-- Total Nilai Sewa -->
                    <div class="pt-4 border-t border-stone-200 flex justify-between items-baseline">
                        <div>
                            <span class="text-xs text-stone-500 font-semibold block uppercase">Total Biaya Sewa</span>
                            <span class="text-[10px] text-stone-400 font-medium">(Bukan biaya tambahan)</span>
                        </div>
                        <span class="text-2xl font-black text-stone-900">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Highlight Tagihan Sekarang -->
                    <div class="p-3.5 rounded-2xl bg-brand-50 border border-brand-200 flex justify-between items-center text-xs">
                        <div>
                            <span class="font-bold text-brand-900 block">Bayar Sekarang (Deposit 50%):</span>
                            <span class="text-[10px] text-brand-600">Untuk konfirmasi booking</span>
                        </div>
                        <span class="text-xl font-bold text-brand-600">Rp {{ number_format($totalDeposit, 0, ',', '.') }}</span>
                    </div>

                    <!-- Reward Points Badge -->
                    <div class="p-2.5 rounded-2xl bg-gradient-to-r from-pink-50 to-rose-50 border border-pink-200 text-pink-900 text-xs flex items-center justify-between">
                        <span class="font-bold flex items-center gap-1.5">
                            <i class="fa-solid fa-gem text-pink-500"></i> Poin Reward Pesanan:
                        </span>
                        @auth
                            <span class="font-black text-pink-700 bg-white px-2.5 py-0.5 rounded-lg border border-pink-200 shadow-2xs">
                                +2 Poin Member
                            </span>
                        @else
                            <a href="{{ route('register') }}" class="text-[10px] font-bold text-pink-600 hover:underline">
                                Daftar untuk +2 Pts &rarr;
                            </a>
                        @endauth
                    </div>

                    <a href="{{ route('checkout') }}" 
                       class="w-full py-3.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm shadow-xs hover:shadow transition-all text-center flex items-center justify-center gap-2">
                        <span>Lanjut ke Formulir Checkout</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <div class="flex items-center justify-center gap-4 text-stone-400 text-xs pt-2">
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-lock text-stone-500"></i> Pembayaran Aman</span>
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-qrcode text-brand-500"></i> QRIS & VA Bank</span>
                    </div>
                </div>
            </div>

        </div>
    @else
        <div class="text-center py-20 bg-white rounded-3xl border border-stone-200 p-8 space-y-4 max-w-lg mx-auto">
            <div class="w-20 h-20 rounded-full bg-brand-50 text-brand-500 mx-auto flex items-center justify-center text-3xl">
                <i class="fa-solid fa-basket-shopping"></i>
            </div>
            <h2 class="font-serif text-2xl font-bold text-stone-900">Keranjang Sewa Masih Kosong</h2>
            <p class="text-sm text-stone-500">Anda belum memilih barang atau paket perlengkapan piknik.</p>
            <div class="pt-2 flex justify-center gap-3">
                <a href="{{ route('packages.index') }}" class="py-2.5 px-5 rounded-xl bg-brand-500 text-white font-bold text-xs shadow-md">
                    Lihat Paket Hemat
                </a>
                <a href="{{ route('catalog') }}" class="py-2.5 px-5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold text-xs">
                    Katalog Satuan
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

