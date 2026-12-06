@extends('layouts.app')

@section('title', 'Katalog Perlengkapan Piknik - Pikniverse')

@section('content')
<div class="bg-gradient-to-b from-[#FAF8F5] via-brand-50/20 to-white py-8 border-b border-stone-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">Katalog Perlengkapan Piknik</h1>
        <p class="text-sm text-stone-600 mt-1">Pilih perlengkapan satuan sesuai tema rekreasi impian Anda</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- AR Spot Scanner Invitation Banner -->
    <div class="mb-8 p-4 sm:p-5 rounded-3xl bg-stone-900 border border-stone-800 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-4 text-center sm:text-left">
            <div class="w-12 h-12 rounded-2xl bg-sage-500/20 text-sage-400 border border-sage-500/30 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-camera-retro"></i>
            </div>
            <div>
                <div class="flex items-center justify-center sm:justify-start gap-2">
                    <h3 class="font-bold text-sm sm:text-base text-white">Bingung Cari Spot Piknik & Pencahayaan yang Pas?</h3>
                    <span class="bg-sage-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase">Kamera AR</span>
                </div>
                <p class="text-xs text-stone-300 mt-0.5">Gunakan kamera HP untuk cek lux pencahayaan, kontur tanah, dan coba pasang virtual alat piknik ini di spot asli!</p>
            </div>
        </div>
        <a href="{{ route('ar.scanner') }}" 
           class="px-5 py-2.5 rounded-xl bg-sage-600 hover:bg-sage-700 text-white font-bold text-xs shrink-0 shadow-xs flex items-center gap-2 transition-all hover:scale-105">
            <i class="fa-solid fa-camera"></i> Buka AR Spot Finder
        </a>
    </div>

    <!-- Filter & Search Controls -->
    <div class="bg-white p-5 rounded-3xl border border-stone-200/80 shadow-xs mb-8">
        <form action="{{ route('catalog') }}" method="GET" class="space-y-4">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search Input -->
                <div>
                    <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Cari Nama Barang</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-stone-400">
                            <i class="fa-solid fa-search text-xs"></i>
                        </span>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Misal: Tenda, Tikar, Rotan..."
                               class="w-full pl-9 pr-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm">
                    </div>
                </div>

                <!-- Date Range Filter -->
                <div>
                    <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" min="{{ date('Y-m-d') }}" value="{{ $startDate }}"
                           class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Tanggal Selesai</label>
                    <input type="date" name="end_date" min="{{ date('Y-m-d') }}" value="{{ $endDate }}"
                           class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm">
                </div>

                <!-- Sort & Submit -->
                <div>
                    <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Urutkan</label>
                    <div class="flex gap-2">
                        <select name="sort" class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm">
                            <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-sm font-bold shadow-xs">
                            <i class="fa-solid fa-filter"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pt-3 border-t border-stone-100 pb-1 text-xs">
                <span class="font-bold text-stone-400 uppercase tracking-wider shrink-0 mr-1">Kategori:</span>
                <a href="{{ route('catalog', array_merge(request()->except('category'), ['page' => 1])) }}"
                   class="px-3.5 py-1.5 rounded-full shrink-0 font-bold transition-all {{ empty($selectedCategory) ? 'bg-brand-500 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('catalog', array_merge(request()->except('category'), ['category' => $cat->slug, 'page' => 1])) }}"
                       class="px-3.5 py-1.5 rounded-full shrink-0 font-bold transition-all {{ $selectedCategory == $cat->slug ? 'bg-brand-500 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

        </form>
    </div>

    <!-- Active Filter Notice -->
    @if($startDate && $endDate)
        <div class="mb-6 p-3.5 rounded-2xl bg-sage-50 border border-sage-200 text-sage-800 text-xs flex items-center justify-between">
            <span class="flex items-center gap-2">
                <i class="fa-solid fa-calendar-check text-sage-600"></i>
                <span>Menampilkan sisa stok tersedia untuk periode sewa: <strong>{{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMM Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMM Y') }}</strong></span>
            </span>
            <a href="{{ route('catalog', request()->except(['start_date', 'end_date'])) }}" class="text-sage-700 underline font-bold hover:text-sage-900">Reset Tanggal</a>
        </div>
    @endif

    <!-- Items Grid -->
    @if($items->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($items as $item)
                <div class="bg-white rounded-3xl overflow-hidden border border-stone-200 shadow-sm hover:shadow-xl transition-all flex flex-col group">
                    
                    <!-- Thumbnail with aesthetic circular display matching the pricelist -->
                    <div class="aspect-square bg-stone-50 relative overflow-hidden flex items-center justify-center p-4">
                        <div class="w-full h-full rounded-full overflow-hidden border-2 border-stone-200 group-hover:border-brand-400 transition-all bg-white shadow-inner flex items-center justify-center">
                            <img src="{{ asset($item->image_url) }}" alt="{{ $item->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-[10px] font-bold text-stone-700 px-2.5 py-1 rounded-full shadow-sm border border-stone-100">
                            {{ $item->category->name }}
                        </span>
                        
                        @if(isset($item->computed_available_stock))
                            <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $item->computed_available_stock > 0 ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                                {{ $item->computed_available_stock > 0 ? 'Sisa ' . $item->computed_available_stock . ' Unit' : 'Penuh di Tanggal Ini' }}
                            </span>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="font-bold text-sm text-stone-900 group-hover:text-brand-600 transition-colors line-clamp-1">
                                {{ $item->name }}
                            </h3>
                            <p class="text-xs text-stone-500 line-clamp-2 mt-1">{{ $item->description }}</p>
                            @if($item->dimension)
                                <p class="text-[11px] text-stone-400 mt-1.5"><i class="fa-solid fa-ruler-combined mr-1"></i> {{ $item->dimension }}</p>
                            @endif
                        </div>

                        <!-- Price & Action -->
                        <div class="pt-3 border-t border-stone-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-stone-400 font-semibold uppercase">Tarif Sewa</span>
                                <p class="text-sm font-bold text-brand-600">
                                    Rp {{ number_format($item->rent_price_per_day, 0, ',', '.') }}
                                    <span class="text-[10px] font-normal text-stone-400">/ hari</span>
                                </p>
                            </div>

                            <a href="{{ route('catalog.show', $item->slug) }}" 
                               class="py-2 px-3.5 rounded-xl bg-stone-100 group-hover:bg-brand-500 group-hover:text-white font-bold text-xs text-stone-700 transition-all shadow-xs">
                                Detail Sewa
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $items->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-3xl border border-stone-200 p-8 space-y-4">
            <div class="w-16 h-16 rounded-full bg-stone-100 text-stone-400 mx-auto flex items-center justify-center text-2xl">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h3 class="font-serif text-xl font-bold text-stone-800">Tidak ada barang yang cocok</h3>
            <p class="text-sm text-stone-500 max-w-md mx-auto">Coba gunakan kata kunci lain atau hapus filter kategori untuk melihat koleksi lainnya.</p>
            <a href="{{ route('catalog') }}" class="inline-block py-2.5 px-5 rounded-xl bg-brand-500 text-white font-bold text-xs">
                Reset Semua Filter
            </a>
        </div>
    @endif
</div>
@endsection

