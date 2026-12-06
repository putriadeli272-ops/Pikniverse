@extends('layouts.admin')

@section('title', 'Data Reservasi Sewa - Admin')
@section('page_title', 'Kelola Reservasi & Jadwal Sewa')

@section('content')
<div class="space-y-6">
    
    <div>
        <h1 class="font-serif text-2xl font-bold text-stone-900">Semua Data Reservasi</h1>
        <p class="text-xs text-stone-500">Kelola konfirmasi pembayaran, serah terima barang, dan status sewa pelanggan</p>
    </div>

    <!-- Filter & Search Card -->
    <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-sm space-y-4">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking, nama penyewa, atau nomor WA..."
                       class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-stone-300 text-xs focus:ring-2 focus:ring-brand-500">
            </div>
            
            <button type="submit" class="py-2.5 px-5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md">
                Cari
            </button>
        </form>

        <!-- Status Pills -->
        <div class="flex items-center gap-1.5 overflow-x-auto pt-2 border-t border-stone-100 text-xs">
            <span class="text-stone-400 font-bold uppercase tracking-wider mr-1 text-[10px]">Status:</span>
            
            <a href="{{ route('admin.bookings.index') }}" 
               class="px-3 py-1.5 rounded-full font-semibold shrink-0 {{ empty($selectedStatus) ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                Semua
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending_payment']) }}" 
               class="px-3 py-1.5 rounded-full font-semibold shrink-0 {{ $selectedStatus === 'pending_payment' ? 'bg-amber-500 text-white' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                Menunggu Bayar
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'paid']) }}" 
               class="px-3 py-1.5 rounded-full font-semibold shrink-0 {{ $selectedStatus === 'paid' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }}">
                Lunas / Siap Diambil
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'active']) }}" 
               class="px-3 py-1.5 rounded-full font-semibold shrink-0 {{ $selectedStatus === 'active' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                Sedang Digunakan
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'returned']) }}" 
               class="px-3 py-1.5 rounded-full font-semibold shrink-0 {{ $selectedStatus === 'returned' ? 'bg-purple-600 text-white' : 'bg-purple-50 text-purple-800 hover:bg-purple-100' }}">
                Telah Dikembalikan
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'completed']) }}" 
               class="px-3 py-1.5 rounded-full font-semibold shrink-0 {{ $selectedStatus === 'completed' ? 'bg-teal-600 text-white' : 'bg-teal-50 text-teal-800 hover:bg-teal-100' }}">
                Selesai (Deposit Refunded)
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'cancelled']) }}" 
               class="px-3 py-1.5 rounded-full font-semibold shrink-0 {{ $selectedStatus === 'cancelled' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-800 hover:bg-rose-100' }}">
                Dibatalkan
            </a>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase font-semibold border-b border-stone-200">
                    <tr>
                        <th class="p-4">Kode Booking</th>
                        <th class="p-4">Penyewa</th>
                        <th class="p-4">Periode Tanggal Sewa</th>
                        <th class="p-4">Metode</th>
                        <th class="p-4">Total Bayar</th>
                        <th class="p-4">Deposit</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($bookings as $bk)
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <td class="p-4">
                                <span class="font-mono font-bold text-stone-900 block text-sm">{{ $bk->booking_code }}</span>
                                <span class="text-[10px] text-stone-400">{{ $bk->created_at->isoFormat('D MMM Y, HH:mm') }}</span>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-stone-800 block">{{ $bk->customer_name }}</span>
                                <span class="text-[11px] text-stone-400">{{ $bk->customer_phone }}</span>
                            </td>
                            <td class="p-4">
                                <span>{{ $bk->start_date->isoFormat('D MMM') }} - {{ $bk->end_date->isoFormat('D MMM Y') }}</span>
                                <span class="text-stone-400 block text-[10px]">{{ $bk->duration_days }} Hari</span>
                            </td>
                            <td class="p-4">
                                <span class="font-medium text-stone-700">{{ $bk->pickup_method === 'delivery' ? 'Delivery' : 'Self-Pickup' }}</span>
                            </td>
                            <td class="p-4 font-bold text-stone-900">Rp {{ number_format($bk->grand_total, 0, ',', '.') }}</td>
                            <td class="p-4 text-sage-700 font-semibold">Rp {{ number_format($bk->total_deposit, 0, ',', '.') }}</td>
                            <td class="p-4">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $bk->status_badge_class }}">
                                    {{ $bk->status_label }}
                                </span>
                                @if($bk->payment && $bk->payment->proof_image && $bk->status === 'pending_payment')
                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold text-amber-800 bg-amber-100 border border-amber-300 px-2 py-0.5 rounded-md mt-1">
                                        <i class="fa-solid fa-receipt text-amber-600"></i> Bukti Masuk
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <a href="{{ route('admin.bookings.show', $bk->id) }}" class="py-1.5 px-3 rounded-lg bg-stone-100 hover:bg-brand-500 hover:text-white text-stone-700 font-bold text-xs transition-colors inline-flex items-center gap-1">
                                    <i class="fa-regular fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-stone-400">Tidak ada data reservasi yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-stone-200">
            {{ $bookings->links() }}
        </div>
    </div>

</div>
@endsection

