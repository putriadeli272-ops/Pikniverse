@extends('layouts.admin')

@section('title', 'Edit Perlengkapan - Admin')
@section('page_title', 'Perbarui Perlengkapan')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl border border-stone-200 shadow-sm space-y-6">
    <div>
        <h2 class="font-serif text-xl font-bold text-stone-900">Edit Perlengkapan: {{ $item->name }}</h2>
        <p class="text-xs text-stone-500">Perbarui spesifikasi, stok, atau kondisi fisik barang</p>
    </div>

    <form action="{{ route('admin.items.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Nama Perlengkapan *</label>
                <input type="text" name="name" required value="{{ old('name', $item->name) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Kategori *</label>
                <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id', $item->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Kondisi Barang *</label>
                <select name="condition" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
                    <option value="good" {{ old('condition', $item->condition) == 'good' ? 'selected' : '' }}>Baik & Siap Pakai</option>
                    <option value="maintenance" {{ old('condition', $item->condition) == 'maintenance' ? 'selected' : '' }}>Sedang Dicuci / Perawatan</option>
                    <option value="damaged" {{ old('condition', $item->condition) == 'damaged' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Tarif Sewa / Hari (Rp) *</label>
                <input type="number" name="rent_price_per_day" required min="0" value="{{ old('rent_price_per_day', $item->rent_price_per_day) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Deposit Jaminan (Rp) *</label>
                <input type="number" name="deposit_price" required min="0" value="{{ old('deposit_price', $item->deposit_price) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Total Unit Fisik *</label>
                <input type="number" name="total_stock" required min="0" value="{{ old('total_stock', $item->total_stock) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Dimensi / Ukuran</label>
                <input type="text" name="dimension" value="{{ old('dimension', $item->dimension) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Material / Bahan</label>
                <input type="text" name="material" value="{{ old('material', $item->material) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">URL Foto</label>
                <input type="url" name="image_url_text" value="{{ old('image_url_text', $item->image_url) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Deskripsi Perlengkapan *</label>
                <textarea name="description" rows="3" required
                          class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('description', $item->description) }}</textarea>
            </div>
        </div>

        <div class="pt-4 border-t border-stone-200 flex justify-end gap-3">
            <a href="{{ route('admin.items.index') }}" class="py-2.5 px-4 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">
                Batal
            </a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md shadow-brand-500/20">
                Perbarui Perlengkapan
            </button>
        </div>
    </form>
</div>
@endsection

