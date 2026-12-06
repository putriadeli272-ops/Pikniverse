@extends('layouts.app')

@section('title', 'Invoice Reservasi - ' . $booking->booking_code)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Action Bar (Hidden when printing) -->
    <div class="flex items-center justify-between mb-6 print:hidden">
        <a href="{{ route('tracking', ['code' => $booking->booking_code]) }}" class="text-xs font-bold text-stone-600 hover:text-stone-900 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Lacak Status Pesanan Ini
        </a>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="py-2 px-4 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-xs shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-print"></i> Cetak Nota / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Official Printable Invoice Card -->
    <div class="bg-white p-8 sm:p-12 rounded-3xl border border-stone-200 shadow-xl shadow-stone-200/40 print:border-none print:shadow-none print:p-0">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 pb-8 border-b-2 border-stone-100">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-brand-500 text-white flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-umbrella-beach"></i>
                </div>
                <div>
                    <h2 class="font-serif text-2xl font-bold text-stone-900 tracking-tight">Pikniverse</h2>
                    <p class="text-xs text-stone-400 font-medium">Jasa Penyewaan Perlengkapan Piknik & Rekreasi</p>
                    <p class="text-[11px] text-stone-400">Jl. Makmur DG Sitakka, Maros • WA: 0821-9675-9292</p>
                </div>
            </div>

            <div class="text-left sm:text-right">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border {{ $booking->status_badge_class }}">
                    {{ $booking->status_label }}
                </span>
                <p class="font-mono text-xl font-black text-stone-900 mt-2">{{ $booking->booking_code }}</p>
                <p class="text-xs text-stone-400">Tanggal Transaksi: {{ $booking->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</p>
            </div>
        </div>

        <!-- Meta Data Columns -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 py-8 border-b border-stone-100 text-xs">
            <div>
                <h4 class="font-bold uppercase tracking-wider text-stone-400 mb-2">Informasi Penyewa</h4>
                <div class="flex items-center gap-2">
                    <p class="font-bold text-sm text-stone-800">{{ $booking->customer_name }}</p>
                    @if($booking->user_id)
                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-pink-100 text-pink-800 border border-pink-200">
                            <i class="fa-solid fa-gem text-pink-500 mr-0.5"></i> Member
                        </span>
                    @else
                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold bg-stone-100 text-stone-600 border border-stone-200">
                            Tamu (Guest)
                        </span>
                    @endif
                </div>
                <p class="text-stone-500 mt-1"><i class="fa-solid fa-phone text-[10px] mr-1"></i> {{ $booking->customer_phone }}</p>
                <p class="text-stone-500"><i class="fa-regular fa-envelope text-[10px] mr-1"></i> {{ $booking->customer_email }}</p>
                @if($booking->customer_id_card)
                    <p class="text-emerald-600 font-bold mt-1"><i class="fa-solid fa-id-card mr-1"></i> Identitas KTP/KTM Terverifikasi</p>
                @endif
            </div>

            <div>
                <h4 class="font-bold uppercase tracking-wider text-stone-400 mb-2">Jadwal & Pengambilan</h4>
                <p class="text-stone-700">Mulai Sewa: <strong class="text-stone-900">{{ $booking->start_date->isoFormat('dddd, D MMMM Y') }}</strong></p>
                <p class="text-stone-700 mt-0.5">Selesai Sewa: <strong class="text-stone-900">{{ $booking->end_date->isoFormat('dddd, D MMMM Y') }}</strong></p>
                <p class="text-stone-700 mt-0.5">Durasi Sewa: <strong>{{ $booking->duration_days }} Hari</strong></p>
                <p class="text-stone-700 mt-0.5">Metode: <strong class="text-brand-600">{{ $booking->pickup_method === 'delivery' ? 'Pengantaran (Delivery)' : 'Ambil Mandiri di Pikniverse' }}</strong></p>
                @if($booking->delivery_address)
                    <p class="text-stone-500 mt-1 italic">Alamat: {{ $booking->delivery_address }}</p>
                    @if($booking->delivery_distance)
                        <p class="text-stone-500 text-xs">Jarak Antar: <strong>{{ number_format($booking->delivery_distance, 1) }} km</strong></p>
                    @endif
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <div class="py-8 border-b border-stone-100">
            <h4 class="font-bold uppercase tracking-wider text-stone-400 text-xs mb-4">Rincian Barang yang Disewa</h4>
            
            <table class="w-full text-xs text-left">
                <thead class="text-stone-400 uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="pb-3 font-semibold">Nama Perlengkapan / Paket</th>
                        <th class="pb-3 font-semibold text-center">Durasi</th>
                        <th class="pb-3 font-semibold text-center">Kuantitas</th>
                        <th class="pb-3 font-semibold text-right">Tarif / Hari</th>
                        <th class="pb-3 font-semibold text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @foreach($booking->items as $item)
                        <tr>
                            <td class="py-3.5 pr-2">
                                <span class="font-bold text-stone-900 text-sm block">{{ $item->name }}</span>
                                <span class="text-[10px] text-stone-400">Deposit (DP 50%): Rp {{ number_format($item->deposit_price * $item->quantity, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-3.5 text-center">{{ $booking->duration_days }} Hari</td>
                            <td class="py-3.5 text-center font-bold">{{ $item->quantity }}x</td>
                            <td class="py-3.5 text-right">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                            <td class="py-3.5 text-right font-bold text-stone-900">
                                Rp {{ number_format($item->subtotal_rent, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Financial Summary -->
        <div class="py-6 flex flex-col sm:flex-row justify-between gap-6 border-b border-stone-100">
            <div class="text-xs text-stone-500 max-w-sm space-y-1">
                <p class="font-bold text-stone-700">Ketentuan Pembayaran & Jaminan:</p>
                <p>Deposit adalah uang muka 50% dari harga sewa untuk reservasi jadwal (bukan biaya tambahan). Jaminan penyewaan berupa kartu identitas asli (KTP / KTM / SIM) yang akan diserahkan kembali setelah seluruh perlengkapan kembali lengkap & utuh.</p>
            </div>

            <div class="w-full sm:w-72 space-y-2 text-xs">
                <div class="flex justify-between text-stone-600">
                    <span>Subtotal Biaya Sewa:</span>
                    <span class="font-bold text-stone-900">Rp {{ number_format($booking->subtotal_rent, 0, ',', '.') }}</span>
                </div>

                @if($booking->points_discount > 0)
                    <div class="flex justify-between text-pink-600 font-bold bg-pink-50 p-2 rounded-xl border border-pink-200">
                        <span class="flex items-center gap-1">
                            <i class="fa-solid fa-gift"></i> {{ $booking->redeemed_reward_name ?? 'Diskon Hadiah Poin' }}:
                        </span>
                        <span>- Rp {{ number_format($booking->points_discount, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if($booking->delivery_fee > 0)
                    <div class="flex justify-between text-stone-600">
                        <span>Ongkos Pengantaran {{ $booking->delivery_distance ? '('.number_format($booking->delivery_distance, 1).' km)' : '' }}:</span>
                        <span class="font-bold text-stone-900">Rp {{ number_format($booking->delivery_fee, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-stone-900 font-bold border-t border-stone-100 pt-1">
                    <span>Total Nilai Pemesanan:</span>
                    <span>Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                </div>

                @if($booking->reward_points_earned > 0)
                    <div class="p-2 rounded-xl bg-gradient-to-r from-pink-50 to-rose-50 border border-pink-200 text-pink-900 flex justify-between items-center text-xs">
                        <span class="font-bold flex items-center gap-1.5">
                            <i class="fa-solid fa-gem text-pink-500"></i> Poin Reward Pesanan:
                        </span>
                        <span class="font-black text-pink-700 bg-white px-2 py-0.5 rounded-md border border-pink-200 shadow-2xs">
                            +{{ $booking->reward_points_earned }} Poin Member
                        </span>
                    </div>
                @endif
                
                <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200/80 space-y-1 text-stone-700">
                    <div class="flex justify-between font-bold text-amber-900">
                        <span>Deposit (DP 50% Booking):</span>
                        <span>Rp {{ number_format($booking->total_deposit, 0, ',', '.') }}</span>
                    </div>
                    @php
                        $paid = ($booking->payment && $booking->payment->status === 'success') ? $booking->payment->amount : 0;
                        $remaining = max(0, $booking->grand_total - $paid);
                    @endphp
                    <div class="flex justify-between text-[11px]">
                        <span>Telah Dibayar (Online):</span>
                        <span class="font-bold text-emerald-700">Rp {{ number_format($paid, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[11px] font-semibold text-stone-600 pt-1 border-t border-amber-200/60">
                        <span>Sisa Pelunasan di Lokasi:</span>
                        <span class="font-bold text-stone-900">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Return Inspection Result (If completed/inspected) -->
        @if($booking->inspection)
            <div class="mt-6 p-5 rounded-2xl bg-stone-50 border border-stone-200 text-xs space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="font-bold text-stone-800 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-clipboard-check text-sage-600"></i>
                        <span>Hasil Inspeksi Pengembalian Barang</span>
                    </h4>
                    <span class="px-2.5 py-0.5 rounded-full font-bold uppercase text-[10px] {{ $booking->inspection->refund_status === 'transferred' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        Status Refund: {{ $booking->inspection->refund_status }}
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-stone-600">
                    <div>
                        <span class="text-stone-400 block">Keterlambatan</span>
                        <strong>{{ $booking->inspection->late_hours }} Jam (Denda: Rp {{ number_format($booking->inspection->late_penalty, 0, ',', '.') }})</strong>
                    </div>
                    <div>
                        <span class="text-stone-400 block">Biaya Kerusakan/Noda</span>
                        <strong>Rp {{ number_format($booking->inspection->damage_penalty, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span class="text-stone-400 block">Total Sisa Deposit</span>
                        <strong class="text-brand-600 text-sm">Rp {{ number_format($booking->inspection->refund_amount, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span class="text-stone-400 block">Tujuan Transfer</span>
                        <strong>{{ $booking->inspection->refund_destination ?? 'Rekening Penyewa' }}</strong>
                    </div>
                </div>
                @if($booking->inspection->condition_notes)
                    <p class="text-stone-500 italic pt-1 border-t border-stone-200/60">Catatan Petugas: "{{ $booking->inspection->condition_notes }}"</p>
                @endif
            </div>
        @endif

        <!-- Footer / Signature -->
        <div class="pt-8 text-center text-stone-400 text-xs space-y-1">
            <p>Terima kasih telah mempercayakan liburan santai Anda bersama <strong>Pikniverse</strong>.</p>
            <p class="text-[10px]">Simpan atau tunjukkan invoice digital ini saat serah terima barang di Pikniverse.</p>
        </div>

    </div>
</div>
@endsection

