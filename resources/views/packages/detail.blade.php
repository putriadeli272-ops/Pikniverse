@extends('layouts.app')

@section('title', $package->name . ' - Paket Pikniverse')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-medium text-stone-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-stone-800">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('packages.index') }}" class="hover:text-stone-800">Paket Bundling</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-stone-900 font-bold truncate max-w-xs">{{ $package->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Left: Image & Included Items List -->
        <div class="lg:col-span-7 space-y-6">
            <div class="aspect-[16/10] rounded-3xl overflow-hidden bg-stone-100 border border-stone-200 shadow-md">
                <img src="{{ asset($package->image_url) }}" alt="{{ $package->name }}" class="w-full h-full object-cover">
            </div>

            <!-- Included Items Cards -->
            <div class="bg-white p-6 rounded-3xl border border-stone-200 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-serif text-lg font-bold text-stone-900">Rincian Barang Dalam Paket Ini</h3>
                    <span class="text-xs font-bold text-sage-600 bg-sage-50 px-3 py-1 rounded-full border border-sage-200">
                        {{ $package->items->count() }} Macam Alat
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    @foreach($package->items as $it)
                        <div class="flex items-center gap-3 p-3 rounded-2xl bg-stone-50 border border-stone-200/80">
                            <img src="{{ asset($it->image_url) }}" alt="{{ $it->name }}" class="w-14 h-14 rounded-full border border-stone-200 object-cover shrink-0 bg-white shadow-sm">
                            <div class="overflow-hidden">
                                <h4 class="font-bold text-xs text-stone-900 truncate">{{ $it->name }}</h4>
                                <p class="text-[11px] text-stone-500">{{ $it->category->name }}</p>
                                <span class="inline-block mt-0.5 text-[10px] font-bold text-brand-600 bg-brand-50 px-2 py-0.5 rounded-md">
                                    Jumlah: {{ $it->pivot->quantity }} Unit
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-stone-100">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-stone-400 mb-2">Deskripsi Paket</h4>
                    <p class="text-sm text-stone-600 leading-relaxed">{{ $package->description }}</p>
                </div>
            </div>
        </div>

        <!-- Right: Booking Widget -->
        <div class="lg:col-span-5">
            <div class="sticky top-28 bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xl shadow-stone-200/40 space-y-6">
                
                <div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        <i class="fa-solid fa-users text-amber-600 mr-1"></i> Kapasitas {{ $package->capacity }}
                    </span>
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mt-2">{{ $package->name }}</h1>
                    <p class="text-xs text-stone-500 mt-1">{{ $package->tagline }}</p>
                </div>

                <!-- Price and Deposit Info -->
                <div class="p-4 rounded-2xl bg-brand-50/70 border border-brand-200 space-y-2">
                    <div class="flex items-baseline justify-between">
                        <span class="text-xs text-stone-500 font-medium">Tarif Paket Hemat:</span>
                        <span class="text-2xl font-black text-brand-600">
                            Rp {{ number_format($package->price_per_day, 0, ',', '.') }}
                            <span class="text-xs font-normal text-stone-500">/ hari</span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs pt-2 border-t border-brand-200/60 text-stone-600">
                        <span class="flex items-center gap-1">
                            <i class="fa-solid fa-receipt text-amber-600"></i> Deposit (DP 50% Booking):
                        </span>
                        <span class="font-bold text-amber-800">Rp {{ number_format($package->price_per_day * 0.5, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-[10px] text-stone-500 italic">*Deposit adalah pembayaran uang muka 50% untuk booking jadwal (bukan biaya tambahan). Sisa 50% dilunasi saat serah terima alat. Jaminan identitas KTP/KTM asli.</p>
                </div>

                <!-- Booking Form -->
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="type" value="package">
                    <input type="hidden" name="id" value="{{ $package->id }}">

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
                        <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1">Jumlah Paket</label>
                        <input type="number" name="quantity" value="1" min="1" max="5" required
                               class="w-24 px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm font-bold text-center">
                    </div>

                    <button type="submit" 
                            class="w-full py-3.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm shadow-lg shadow-brand-500/25 transition-all hover:shadow-xl hover:-translate-y-0.5 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-basket-shopping"></i> Sewa Paket Ini Sekarang
                    </button>
                </form>

            </div>
        </div>

    </div>

</div>
@endsection

