@extends('layouts.admin')

@section('title', 'Laporan Keuangan & Sewa - Admin')
@section('page_title', 'Laporan Keuangan & Rekap Sewa')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 print:hidden">
        <div>
            <h1 class="font-serif text-2xl font-bold text-stone-900">Laporan Transaksi & Pendapatan</h1>
            <p class="text-xs text-stone-500">Rekapitulasi omzet sewa, arus kas deposit jaminan, dan penerimaan denda</p>
        </div>
        <button onclick="window.print()" class="py-2.5 px-4 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-xs shadow-md flex items-center gap-2">
            <i class="fa-solid fa-print"></i> Cetak Laporan Keuangan
        </button>
    </div>

    <!-- Date Filter Bar (Hidden in Print) -->
    <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-sm print:hidden">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="px-3.5 py-2 rounded-xl border border-stone-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="px-3.5 py-2 rounded-xl border border-stone-300 text-xs">
            </div>

            <button type="submit" class="py-2.5 px-5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md">
                Tampilkan Laporan
            </button>
        </form>
    </div>

    <!-- Financial KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-1">
            <span class="text-xs text-stone-400 font-bold uppercase tracking-wider">Total Omzet Sewa</span>
            <p class="text-2xl font-black text-brand-600">Rp {{ number_format($totalRentRevenue, 0, ',', '.') }}</p>
            <p class="text-[11px] text-stone-500">Pendapatan murni jasa sewa</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-1">
            <span class="text-xs text-stone-400 font-bold uppercase tracking-wider">Total Deposit (DP 50%)</span>
            <p class="text-2xl font-black text-amber-700">Rp {{ number_format($totalDepositCollected, 0, ',', '.') }}</p>
            <p class="text-[11px] text-stone-500">Uang muka booking yang masuk</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-1">
            <span class="text-xs text-stone-400 font-bold uppercase tracking-wider">Penerimaan Denda</span>
            <p class="text-2xl font-black text-rose-600">Rp {{ number_format($totalPenalties, 0, ',', '.') }}</p>
            <p class="text-[11px] text-stone-500">Potongan telat & kerusakan</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-1">
            <span class="text-xs text-stone-400 font-bold uppercase tracking-wider">Deposit Dikembalikan</span>
            <p class="text-2xl font-black text-teal-600">Rp {{ number_format($totalRefunded, 0, ',', '.') }}</p>
            <p class="text-[11px] text-teal-700 font-semibold">Telah ditransfer ke penyewa</p>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-stone-200 flex items-center justify-between">
            <div>
                <h3 class="font-serif text-lg font-bold text-stone-900">Rincian Transaksi Periode {{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMM Y') }} - {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMM Y') }}</h3>
                <p class="text-xs text-stone-500">{{ $bookings->count() }} transaksi penyewaan tercatat</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase font-semibold border-b border-stone-200">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Kode Booking</th>
                        <th class="p-4">Penyewa</th>
                        <th class="p-4">Pendapatan Sewa</th>
                        <th class="p-4">Deposit (50%)</th>
                        <th class="p-4">Denda</th>
                        <th class="p-4">Sisa Refund</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($bookings as $bk)
                        <tr>
                            <td class="p-4">{{ $bk->created_at->isoFormat('D MMM Y') }}</td>
                            <td class="p-4 font-mono font-bold text-stone-900">{{ $bk->booking_code }}</td>
                            <td class="p-4 font-bold text-stone-800">{{ $bk->customer_name }}</td>
                            <td class="p-4 font-bold text-brand-600">Rp {{ number_format($bk->subtotal_rent, 0, ',', '.') }}</td>
                            <td class="p-4 text-stone-700">Rp {{ number_format($bk->total_deposit, 0, ',', '.') }}</td>
                            <td class="p-4 text-rose-600 font-semibold">
                                Rp {{ number_format($bk->inspection->total_penalty ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-teal-600 font-bold">
                                Rp {{ number_format($bk->inspection->refund_amount ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $bk->status_badge_class }}">
                                    {{ $bk->status_label }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-stone-400">Tidak ada transaksi pada periode tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

