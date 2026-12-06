@extends('layouts.admin')

@section('title', 'Dashboard Analitik - Pikniverse')
@section('page_title', 'Dashboard Analitik Bisnis')

@section('content')
<div class="space-y-8">
    
    <!-- Top Welcome Banner -->
    <div class="bg-gradient-to-r from-stone-900 to-stone-800 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-xl">
        <div class="relative z-10 space-y-2">
            <span class="text-xs font-bold text-brand-400 uppercase tracking-wider">Sistem Informasi Pikniverse</span>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold">Ringkasan Operasional & Reservasi</h1>
            <p class="text-xs sm:text-sm text-stone-300 max-w-xl">
                Pantau pesanan yang aktif, jadwal serah terima barang hari ini, dan status penyewaan pelanggan secara real-time.
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 text-stone-800/40 text-9xl pointer-events-none">
            <i class="fa-solid fa-umbrella-beach"></i>
        </div>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Pendapatan Sewa -->
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">Omzet Sewa Terbayar</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-stone-900">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-emerald-600 font-semibold flex items-center gap-1">
                <i class="fa-solid fa-circle-check"></i> Dari transaksi aktif & selesai
            </p>
        </div>

        <!-- Sedang Disewa (Aktif) -->
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">Sedang Digunakan</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-campground"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-stone-900">{{ $activeRentals }} <span class="text-sm font-normal text-stone-400">Order</span></p>
            <p class="text-[11px] text-blue-600 font-semibold">Barang berada di pelanggan</p>
        </div>

        <!-- Kembali Hari Ini -->
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">Kembali Hari Ini</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-amber-600">{{ $returnsToday }} <span class="text-sm font-normal text-stone-400">Penyewa</span></p>
            <p class="text-[11px] text-stone-500">Perlu diinspeksi saat kembali</p>
        </div>

        <!-- Total Perlengkapan -->
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">Total Item Inventaris</span>
                <div class="w-10 h-10 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-stone-900">{{ $totalItems }} <span class="text-sm font-normal text-stone-400">Alat</span></p>
            <p class="text-[11px] text-stone-500">{{ $itemsInMaintenance }} alat perlu cuci/perawatan</p>
        </div>

    </div>

    <!-- Recent Bookings Table -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-stone-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-serif text-lg font-bold text-stone-900">Reservasi Sewa Terbaru</h3>
                <p class="text-xs text-stone-500">Daftar transaksi pemesanan yang baru masuk</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="py-2 px-4 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700 transition-colors">
                Lihat Semua Reservasi <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase font-semibold border-b border-stone-200">
                    <tr>
                        <th class="p-4">Kode Booking</th>
                        <th class="p-4">Penyewa</th>
                        <th class="p-4">Periode Sewa</th>
                        <th class="p-4">Metode</th>
                        <th class="p-4">Total Biaya</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($recentBookings as $bk)
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <td class="p-4 font-mono font-bold text-stone-900">{{ $bk->booking_code }}</td>
                            <td class="p-4">
                                <span class="font-bold text-stone-800 block">{{ $bk->customer_name }}</span>
                                <span class="text-[11px] text-stone-400">{{ $bk->customer_phone }}</span>
                            </td>
                            <td class="p-4">
                                <span>{{ $bk->start_date->isoFormat('D MMM') }} - {{ $bk->end_date->isoFormat('D MMM Y') }}</span>
                                <span class="text-stone-400 block text-[10px]">{{ $bk->duration_days }} Hari</span>
                            </td>
                            <td class="p-4">
                                <span class="font-semibold text-stone-700">{{ $bk->pickup_method === 'delivery' ? 'Delivery' : 'Self-Pickup' }}</span>
                            </td>
                            <td class="p-4 font-bold text-stone-900">Rp {{ number_format($bk->grand_total, 0, ',', '.') }}</td>
                            <td class="p-4">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $bk->status_badge_class }}">
                                    {{ $bk->status_label }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <a href="{{ route('admin.bookings.show', $bk->id) }}" class="p-2 rounded-lg bg-stone-100 hover:bg-brand-500 hover:text-white text-stone-700 transition-colors font-bold inline-block" title="Detail Booking">
                                    <i class="fa-regular fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-stone-400">Belum ada reservasi sewa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

