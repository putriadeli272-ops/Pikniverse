@extends('layouts.admin')

@section('title', 'Edit Paket Bundling - Admin')
@section('page_title', 'Perbarui Paket Bundling')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-3xl border border-stone-200 shadow-sm space-y-6">
    <div>
        <h2 class="font-serif text-xl font-bold text-stone-900">Edit Paket: {{ $package->name }}</h2>
        <p class="text-xs text-stone-500">Perbarui item isi paket atau tarif harga sewa.</p>
    </div>

    <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Nama Paket *</label>
                <input type="text" name="name" required value="{{ old('name', $package->name) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Kapasitas Orang</label>
                <input type="text" name="capacity" value="{{ old('capacity', $package->capacity) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Tarif Sewa Paket / Hari (Rp) *</label>
                <input type="number" name="price_per_day" required min="0" value="{{ old('price_per_day', $package->price_per_day) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Deposit Jaminan Paket (Rp) *</label>
                <input type="number" name="deposit_price" required min="0" value="{{ old('deposit_price', $package->deposit_price) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Tagline Singkat</label>
                <input type="text" name="tagline" value="{{ old('tagline', $package->tagline) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">URL Foto Paket</label>
                <input type="url" name="image_url_text" value="{{ old('image_url_text', $package->image_url) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Deskripsi Paket *</label>
                <textarea name="description" rows="2" required
                          class="w-full px-4 py-2 rounded-xl border border-stone-300 text-sm">{{ old('description', $package->description) }}</textarea>
            </div>
        </div>

        <!-- Multi-item selection -->
        <div class="pt-4 border-t border-stone-200">
            <h3 class="font-bold text-sm text-stone-900 mb-1">Item Perlengkapan dalam Paket:</h3>
            <p class="text-xs text-stone-500 mb-4">Centang barang yang termasuk dan atur kuantitasnya.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-72 overflow-y-auto p-2 bg-stone-50 rounded-2xl border border-stone-200">
                @foreach($items as $it)
                    @php 
                        $isChecked = array_key_exists($it->id, $selectedItems);
                        $qty = $isChecked ? $selectedItems[$it->id] : 1;
                    @endphp
                    <div class="p-3 bg-white rounded-xl border border-stone-200 flex items-center justify-between gap-3">
                        <label class="flex items-center gap-2.5 cursor-pointer overflow-hidden flex-1">
                            <input type="checkbox" name="items[]" value="{{ $it->id }}" {{ $isChecked ? 'checked' : '' }} class="rounded text-brand-500 focus:ring-brand-400">
                            <span class="text-xs font-bold text-stone-800 truncate">{{ $it->name }}</span>
                        </label>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span class="text-[10px] text-stone-400">Qty:</span>
                            <input type="number" name="quantities[{{ $it->id }}]" value="{{ $qty }}" min="1" max="10"
                                   class="w-14 px-2 py-1 rounded-lg border border-stone-300 text-xs font-bold text-center">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pt-4 border-t border-stone-200 flex justify-end gap-3">
            <a href="{{ route('admin.packages.index') }}" class="py-2.5 px-4 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">
                Batal
            </a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md shadow-brand-500/20">
                Perbarui Paket
            </button>
        </div>
    </form>
</div>
@endsection

