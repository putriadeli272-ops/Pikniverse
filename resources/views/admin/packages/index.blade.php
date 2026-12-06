@extends('layouts.admin')

@section('title', 'Kelola Paket Bundling - Admin')
@section('page_title', 'Kelola Paket Bundling Hemat')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-2xl font-bold text-stone-900">Daftar Paket Bundling</h1>
            <p class="text-xs text-stone-500">Kelola paket sewa hemat gabungan beberapa perlengkapan</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="py-2.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md shadow-brand-500/20 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Buat Paket Bundling Baru
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($packages as $pkg)
            <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-sm flex flex-col justify-between">
                <div>
                    <div class="aspect-[16/10] bg-stone-100 overflow-hidden relative">
                        <img src="{{ asset($pkg->image_url) }}" alt="{{ $pkg->name }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 bg-white/95 px-2.5 py-1 rounded-full text-[10px] font-bold text-stone-800 shadow-sm">
                            <i class="fa-solid fa-users text-sage-600 mr-1"></i> {{ $pkg->capacity }}
                        </span>
                    </div>

                    <div class="p-5 space-y-3">
                        <h3 class="font-bold text-base text-stone-900">{{ $pkg->name }}</h3>
                        <p class="text-xs text-stone-500 line-clamp-2">{{ $pkg->tagline ?? $pkg->description }}</p>

                        <div class="pt-2 border-t border-stone-100">
                            <p class="text-[10px] uppercase font-bold text-stone-400 mb-1.5">Isi Item ({{ $pkg->items->count() }} Macam):</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($pkg->items as $it)
                                    <span class="px-2 py-0.5 rounded-md bg-stone-100 text-stone-700 text-[10px] font-medium">
                                        {{ $it->name }} (x{{ $it->pivot->quantity }})
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-3 border-t border-stone-100 flex items-center justify-between bg-stone-50">
                    <div>
                        <span class="text-[10px] text-stone-400 uppercase font-bold">Tarif Sewa</span>
                        <p class="text-sm font-bold text-brand-600">Rp {{ number_format($pkg->price_per_day, 0, ',', '.') }} / hari</p>
                        <p class="text-[10px] text-amber-700 font-semibold">Deposit (50%): Rp {{ number_format($pkg->price_per_day * 0.5, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('admin.packages.edit', $pkg->id) }}" class="p-2 rounded-lg bg-white border border-stone-200 hover:bg-stone-100 text-stone-700 text-xs font-bold" title="Edit">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('admin.packages.destroy', $pkg->id) }}" method="POST" onsubmit="return confirm('Hapus paket ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-stone-200 p-8">
                <p class="text-stone-400 text-sm">Belum ada paket bundling yang dibuat.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection

