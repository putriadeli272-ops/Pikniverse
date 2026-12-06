@extends('layouts.app')

@section('title', $item->name . ' - Sewa di Pikniverse')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-medium text-stone-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-stone-800">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('catalog') }}" class="hover:text-stone-800">Katalog</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('catalog', ['category' => $item->category->slug]) }}" class="hover:text-stone-800">{{ $item->category->name }}</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-stone-900 font-bold truncate max-w-xs">{{ $item->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Left: Image Gallery & Specs -->
        <div class="lg:col-span-7 space-y-6">
            <div class="aspect-square max-w-md mx-auto rounded-3xl overflow-hidden bg-stone-50 border border-stone-200 shadow-md p-6 flex items-center justify-center">
                <div class="w-full h-full rounded-full overflow-hidden border-4 border-stone-200 shadow-inner bg-white flex items-center justify-center">
                    <img src="{{ asset($item->image_url) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Detailed Specifications Card -->
            <div class="bg-white p-6 rounded-3xl border border-stone-200 space-y-4">
                <h3 class="font-serif text-lg font-bold text-stone-900">Spesifikasi Perlengkapan</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100">
                        <span class="text-stone-400 font-semibold block uppercase tracking-wider text-[10px]">Dimensi / Ukuran</span>
                        <span class="font-bold text-stone-800 text-sm mt-0.5 block">{{ $item->dimension ?? 'Standar Alat Piknik' }}</span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100">
                        <span class="text-stone-400 font-semibold block uppercase tracking-wider text-[10px]">Material / Bahan</span>
                        <span class="font-bold text-stone-800 text-sm mt-0.5 block">{{ $item->material ?? 'Material Alami & Tahan Air' }}</span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100">
                        <span class="text-stone-400 font-semibold block uppercase tracking-wider text-[10px]">Kondisi Fisik</span>
                        <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700 text-sm mt-0.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Siap Pakai & Bersih
                        </span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100">
                        <span class="text-stone-400 font-semibold block uppercase tracking-wider text-[10px]">Total Unit Fisik</span>
                        <span class="font-bold text-stone-800 text-sm mt-0.5 block">{{ $item->total_stock }} Unit di Workshop</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-stone-100">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-stone-400 mb-2">Deskripsi Produk</h4>
                    <p class="text-sm text-stone-600 leading-relaxed">{{ $item->description }}</p>
                </div>
            </div>
        </div>

        <!-- Right: Booking & Add to Cart Card -->
        <div class="lg:col-span-5">
            <div class="sticky top-28 bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xl shadow-stone-200/40 space-y-6">
                
                <div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-sage-100 text-sage-700">
                        {{ $item->category->name }}
                    </span>
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mt-2">{{ $item->name }}</h1>
                </div>

                <!-- Price and Deposit Info -->
                <div class="p-4 rounded-2xl bg-brand-50/70 border border-brand-200 space-y-2">
                    <div class="flex items-baseline justify-between">
                        <span class="text-xs text-stone-500 font-medium">Harga Sewa:</span>
                        <span class="text-2xl font-black text-brand-600">
                            Rp {{ number_format($item->rent_price_per_day, 0, ',', '.') }}
                            <span class="text-xs font-normal text-stone-500">/ hari</span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs pt-2 border-t border-brand-200/60 text-stone-600">
                        <span class="flex items-center gap-1">
                            <i class="fa-solid fa-receipt text-amber-600"></i> Deposit (DP 50% Booking):
                        </span>
                        <span class="font-bold text-amber-800">Rp {{ number_format($item->rent_price_per_day * 0.5, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-[10px] text-stone-500 italic">*Deposit adalah pembayaran uang muka 50% untuk booking jadwal. Jaminan menggunakan KTP/KTM asli tanpa uang jaminan tambahan.</p>
                </div>

                <!-- Booking Form -->
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="type" value="item">
                    <input type="hidden" name="id" value="{{ $item->id }}">

                    <!-- Rental Dates -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1">Mulai Sewa</label>
                            <input type="date" name="start_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-xs font-medium">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1">Selesai Sewa</label>
                            <input type="date" name="end_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+2 days')) }}"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-xs font-medium">
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div>
                        <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1">Jumlah Unit</label>
                        <div class="flex items-center gap-3">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $item->total_stock }}" required
                                   class="w-24 px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm font-bold text-center">
                            <span class="text-xs text-stone-500">Tersedia {{ $item->total_stock }} unit fisik</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-2 space-y-2">
                        <button type="submit" 
                                class="w-full py-3.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm shadow-lg shadow-brand-500/25 transition-all hover:shadow-xl hover:-translate-y-0.5 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-basket-shopping"></i> Masukkan ke Keranjang Sewa
                        </button>
                    </div>
                </form>

                <!-- Guarantee Points -->
                <div class="border-t border-stone-200 pt-4 space-y-2 text-xs text-stone-500">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        <span>Pemeriksaan kondisi fisik bersama saat serah terima</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        <span>Bisa diambil sendiri di workshop tanpa biaya ongkir</span>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Related Items -->
    @if($relatedItems->count() > 0)
        <div class="mt-16 pt-10 border-t border-stone-200">
            <h3 class="font-serif text-2xl font-bold text-stone-900 mb-6">Perlengkapan Terkait Lainnya</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedItems as $rel)
                    <div class="bg-white rounded-2xl overflow-hidden border border-stone-200 hover:shadow-lg transition-all flex flex-col group">
                        <div class="aspect-square bg-gradient-to-b from-stone-50 to-stone-100 p-4 flex items-center justify-center overflow-hidden">
                            <img src="{{ asset($rel->image_url) }}" alt="{{ $rel->name }}" class="w-28 h-28 rounded-full border-2 border-white shadow-md object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="font-bold text-sm text-stone-900 truncate">{{ $rel->name }}</h4>
                                <p class="text-xs text-brand-600 font-bold mt-1">Rp {{ number_format($rel->rent_price_per_day, 0, ',', '.') }} / hari</p>
                            </div>
                            <a href="{{ route('catalog.show', $rel->slug) }}" class="mt-3 block text-center py-1.5 px-3 rounded-lg bg-stone-100 hover:bg-brand-500 hover:text-white text-xs font-bold text-stone-700 transition-colors">
                                Lihat Alat
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

