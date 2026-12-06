@extends('layouts.admin')

@section('title', 'Tambah Perlengkapan - Admin')
@section('page_title', 'Tambah Perlengkapan Baru')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl border border-stone-200 shadow-sm space-y-6">
    <div>
        <h2 class="font-serif text-xl font-bold text-stone-900">Form Tambah Alat Piknik</h2>
        <p class="text-xs text-stone-500">Masukkan detail spesifikasi, harga sewa, deposit jaminan, dan kuantitas unit.</p>
    </div>

    <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Nama Perlengkapan *</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Contoh: Tikar Bohemian Tenun Etnik"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm">
                @error('name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Kategori *</label>
                <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Kondisi Barang *</label>
                <select name="condition" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
                    <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>Baik & Siap Pakai</option>
                    <option value="maintenance" {{ old('condition') == 'maintenance' ? 'selected' : '' }}>Sedang Dicuci / Perawatan</option>
                    <option value="damaged" {{ old('condition') == 'damaged' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Tarif Sewa / Hari (Rp) *</label>
                <input type="number" name="rent_price_per_day" required min="0" value="{{ old('rent_price_per_day', 25000) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Deposit Jaminan Wajib (Rp) *</label>
                <input type="number" name="deposit_price" required min="0" value="{{ old('deposit_price', 20000) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Total Unit Fisik di Workshop *</label>
                <input type="number" name="total_stock" required min="1" value="{{ old('total_stock', 5) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Dimensi / Ukuran</label>
                <input type="text" name="dimension" value="{{ old('dimension') }}" placeholder="Contoh: 150 x 200 cm"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Material / Bahan</label>
                <input type="text" name="material" value="{{ old('material') }}" placeholder="Contoh: Kayu Jati Belanda & Rotan Alami"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">URL Foto (Unsplash / Online)</label>
                <input type="url" name="image_url_text" value="{{ old('image_url_text') }}" placeholder="https://images.unsplash.com/..."
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Deskripsi Perlengkapan *</label>
                <textarea name="description" rows="3" required
                          class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="pt-4 border-t border-stone-200 flex justify-end gap-3">
            <a href="{{ route('admin.items.index') }}" class="py-2.5 px-4 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">
                Batal
            </a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md shadow-brand-500/20">
                Simpan Perlengkapan
            </button>
        </div>
    </form>
</div>
@endsection

