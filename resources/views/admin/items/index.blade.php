@extends('layouts.admin')

@section('title', 'Kelola Perlengkapan - Admin Pikniverse')
@section('page_title', 'Kelola Inventaris Perlengkapan')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-2xl font-bold text-stone-900">Daftar Perlengkapan Piknik</h1>
            <p class="text-xs text-stone-500">Kelola stok fisik, tarif sewa harian, deposit jaminan, dan kondisi barang</p>
        </div>
        <a href="{{ route('admin.items.create') }}" class="py-2.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md shadow-brand-500/20 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Perlengkapan Baru
        </a>
    </div>

    <!-- Filters & Table -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        
        <!-- Filter Bar -->
        <div class="p-4 border-b border-stone-200 bg-stone-50">
            <form action="{{ route('admin.items.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <select name="category" class="px-3 py-1.5 rounded-xl border border-stone-300 text-xs">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>

                <select name="condition" class="px-3 py-1.5 rounded-xl border border-stone-300 text-xs">
                    <option value="">Semua Kondisi</option>
                    <option value="good" {{ request('condition') == 'good' ? 'selected' : '' }}>Kondisi Baik</option>
                    <option value="maintenance" {{ request('condition') == 'maintenance' ? 'selected' : '' }}>Sedang Dicuci / Perawatan</option>
                    <option value="damaged" {{ request('condition') == 'damaged' ? 'selected' : '' }}>Rusak</option>
                </select>

                <button type="submit" class="py-1.5 px-3 rounded-xl bg-stone-200 hover:bg-stone-300 text-stone-700 font-bold text-xs">
                    Filter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase font-semibold border-b border-stone-200">
                    <tr>
                        <th class="p-4">Foto</th>
                        <th class="p-4">Nama Barang</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Tarif Sewa</th>
                        <th class="p-4">Deposit (DP 50%)</th>
                        <th class="p-4">Total Stok</th>
                        <th class="p-4">Kondisi</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <td class="p-4">
                                <img src="{{ asset($item->image_url) }}" alt="{{ $item->name }}" class="w-12 h-12 rounded-full object-cover bg-stone-100 border border-stone-200">
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-stone-900 block text-sm">{{ $item->name }}</span>
                                <span class="text-[11px] text-stone-400">{{ $item->dimension ?? '-' }}</span>
                            </td>
                            <td class="p-4 font-semibold text-stone-700">{{ $item->category->name }}</td>
                            <td class="p-4 font-bold text-brand-600">Rp {{ number_format($item->rent_price_per_day, 0, ',', '.') }} / hari</td>
                            <td class="p-4 text-stone-700">Rp {{ number_format($item->deposit_price, 0, ',', '.') }}</td>
                            <td class="p-4 font-bold text-stone-900">{{ $item->total_stock }} Unit</td>
                            <td class="p-4">
                                @if($item->condition === 'good')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Baik / Siap</span>
                                @elseif($item->condition === 'maintenance')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Cuci / Perawatan</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Rusak</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.items.edit', $item->id) }}" class="p-2 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold" title="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus perlengkapan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold" title="Hapus">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-stone-400">Belum ada barang di inventaris.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-stone-200">
            {{ $items->links() }}
        </div>
    </div>

</div>
@endsection

