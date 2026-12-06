@extends('layouts.admin')

@section('title', 'Inspeksi & Pengembalian Barang - Admin')
@section('page_title', 'Inspeksi Pengembalian & Denda Deposit')

@section('content')
<div class="space-y-6">
    
    <div>
        <h1 class="font-serif text-2xl font-bold text-stone-900">Riwayat Inspeksi Pengembalian & Refund</h1>
        <p class="text-xs text-stone-500">Pencatatan kondisi fisik perlengkapan kembali, perhitungan denda keterlambatan/kerusakan, dan transfer refund deposit.</p>
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-400 uppercase font-semibold border-b border-stone-200">
                    <tr>
                        <th class="p-4">Kode Booking</th>
                        <th class="p-4">Penyewa</th>
                        <th class="p-4">Waktu Kembali</th>
                        <th class="p-4">Denda Telat</th>
                        <th class="p-4">Denda Kerusakan</th>
                        <th class="p-4">Deposit Awal</th>
                        <th class="p-4">Sisa Refund</th>
                        <th class="p-4">Status Refund</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($inspections as $ins)
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <td class="p-4 font-mono font-bold text-stone-900">{{ $ins->booking->booking_code }}</td>
                            <td class="p-4">
                                <span class="font-bold text-stone-800 block">{{ $ins->booking->customer_name }}</span>
                                <span class="text-[11px] text-stone-400">{{ $ins->refund_destination ?? '-' }}</span>
                            </td>
                            <td class="p-4">
                                <span>{{ $ins->returned_at ? $ins->returned_at->isoFormat('D MMM Y, HH:mm') : '-' }}</span>
                                @if($ins->late_hours > 0)
                                    <span class="text-rose-500 font-bold block text-[10px]">Telat {{ $ins->late_hours }} Jam</span>
                                @endif
                            </td>
                            <td class="p-4 font-semibold {{ $ins->late_penalty > 0 ? 'text-rose-600' : 'text-stone-400' }}">
                                Rp {{ number_format($ins->late_penalty, 0, ',', '.') }}
                            </td>
                            <td class="p-4 font-semibold {{ $ins->damage_penalty > 0 ? 'text-rose-600' : 'text-stone-400' }}">
                                Rp {{ number_format($ins->damage_penalty, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-stone-700 font-medium">Rp {{ number_format($ins->deposit_initial, 0, ',', '.') }}</td>
                            <td class="p-4 font-black text-brand-600">Rp {{ number_format($ins->refund_amount, 0, ',', '.') }}</td>
                            <td class="p-4">
                                @if($ins->refund_status === 'transferred')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Ditransfer</span>
                                @elseif($ins->refund_status === 'pending')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Menunggu Transfer</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Deposit Hangus</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($ins->refund_status === 'pending' && $ins->refund_amount > 0)
                                    <form action="{{ route('admin.returns.process_refund', $ins->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="py-1 px-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-bold text-[11px] shadow-sm">
                                            Transfer Refund
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.bookings.show', $ins->booking_id) }}" class="text-stone-400 hover:text-stone-700 font-bold text-xs">
                                        Lihat
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-stone-400">Belum ada data inspeksi pengembalian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-stone-200">
            {{ $inspections->links() }}
        </div>
    </div>

</div>
@endsection

