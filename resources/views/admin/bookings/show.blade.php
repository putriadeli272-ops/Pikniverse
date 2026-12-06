@extends('layouts.admin')

@section('title', 'Detail Reservasi ' . $booking->booking_code . ' - Admin')
@section('page_title', 'Detail Reservasi Sewa: ' . $booking->booking_code)

@section('content')
<div class="space-y-6">
    
    <!-- Top Action & Status Bar -->
    <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <span class="font-mono text-2xl font-black text-stone-900">{{ $booking->booking_code }}</span>
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $booking->status_badge_class }}">
                    {{ $booking->status_label }}
                </span>
            </div>
            <p class="text-xs text-stone-400 mt-1">Dibuat pada: {{ $booking->created_at->isoFormat('dddd, D MMMM Y, HH:mm') }} WIB</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Action 1: Confirm Payment (if pending) -->
            @if($booking->status === 'pending_payment')
                <form action="{{ route('admin.bookings.confirm_payment', $booking->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/20 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check"></i> Konfirmasi Pembayaran Lunas
                    </button>
                </form>
            @endif

            <!-- Action 2: Handover / Serah Terima (if paid) -->
            @if(in_array($booking->status, ['paid', 'ready_for_pickup']))
                <form action="{{ route('admin.bookings.handover', $booking->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 flex items-center gap-1.5" onclick="return confirm('Konfirmasi serah terima barang ke penyewa?');">
                        <i class="fa-solid fa-hand-holding-hand"></i> Serah Terima Barang (Handover)
                    </button>
                </form>
            @endif

            <!-- Action 3: Inspect return (if active) -->
            @if(in_array($booking->status, ['active', 'paid']))
                <a href="{{ route('admin.returns.create', $booking->id) }}" class="py-2.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md shadow-brand-500/20 flex items-center gap-1.5">
                    <i class="fa-solid fa-clipboard-check"></i> Form Inspeksi Barang Kembali
                </a>
            @endif

            <!-- Action 4: Invoice -->
            <a href="{{ route('invoice', $booking->booking_code) }}" target="_blank" class="py-2.5 px-4 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold text-xs flex items-center gap-1.5">
                <i class="fa-solid fa-print"></i> Cetak Invoice
            </a>

            <!-- Action 5: Cancel -->
            @if(!in_array($booking->status, ['completed', 'cancelled']))
                <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                    @csrf
                    <button type="submit" class="py-2.5 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs">
                        Batalkan
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left 8 Cols: Customer info & Items -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Customer Information Card -->
            <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-4">
                <h3 class="font-serif text-lg font-bold text-stone-900">Informasi Penyewa & Jaminan</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                    <div class="p-3.5 bg-stone-50 rounded-2xl border border-stone-100">
                        <span class="text-stone-400 block uppercase font-bold text-[10px]">Nama Penyewa</span>
                        <strong class="text-stone-900 text-sm mt-0.5 block">{{ $booking->customer_name }}</strong>
                    </div>

                    <div class="p-3.5 bg-stone-50 rounded-2xl border border-stone-100">
                        <span class="text-stone-400 block uppercase font-bold text-[10px]">Status Akun</span>
                        @if($booking->user_id)
                            <span class="text-pink-700 font-bold text-xs mt-1 block">
                                <i class="fa-solid fa-gem text-pink-500 mr-1"></i> Member (Saldo: {{ $booking->user->points ?? 0 }} Pts)
                            </span>
                        @else
                            <span class="text-stone-600 font-bold text-xs mt-1 block">
                                <i class="fa-solid fa-user-tag text-stone-400 mr-1"></i> Tamu (Tanpa Akun)
                            </span>
                        @endif
                    </div>

                    <div class="p-3.5 bg-stone-50 rounded-2xl border border-stone-100">
                        <span class="text-stone-400 block uppercase font-bold text-[10px]">Kontak WhatsApp</span>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->customer_phone) }}" target="_blank" class="text-emerald-600 hover:underline font-bold text-sm mt-0.5 block">
                            <i class="fa-brands fa-whatsapp"></i> {{ $booking->customer_phone }}
                        </a>
                    </div>

                    <div class="p-3.5 bg-stone-50 rounded-2xl border border-stone-100">
                        <span class="text-stone-400 block uppercase font-bold text-[10px]">Alamat Email</span>
                        <span class="text-stone-800 text-xs mt-0.5 block truncate">{{ $booking->customer_email }}</span>
                    </div>
                </div>

                <!-- Pickup / Delivery Details -->
                <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/80 text-xs space-y-1">
                    <p class="font-bold text-amber-900">Metode Serah Terima: {{ $booking->pickup_method === 'delivery' ? 'Pengantaran (Delivery)' : 'Ambil Mandiri di Pikniverse (Self-Pickup)' }}</p>
                    @if($booking->delivery_address)
                        <p class="text-amber-800">Alamat Tujuan: {{ $booking->delivery_address }}</p>
                        @if($booking->delivery_distance)
                            <p class="text-amber-800 font-semibold"><i class="fa-solid fa-route text-brand-500 mr-1"></i> Jarak Pengantaran: {{ number_format($booking->delivery_distance, 1) }} km</p>
                        @endif
                    @endif
                    @if($booking->notes)
                        <p class="text-stone-600 italic mt-1">Catatan Tambahan: "{{ $booking->notes }}"</p>
                    @endif
                </div>

                <!-- KTP / Identitas Attachment -->
                <div class="pt-2">
                    <span class="text-xs font-bold text-stone-500 uppercase tracking-wider block mb-2">Foto KTP / KTM Jaminan:</span>
                    @if($booking->customer_id_card)
                        <div class="inline-block relative group">
                            <img src="{{ asset($booking->customer_id_card) }}" alt="KTP Penyewa" class="max-h-44 rounded-2xl border border-stone-200 shadow-sm object-cover">
                            <a href="{{ asset($booking->customer_id_card) }}" target="_blank" class="absolute inset-0 bg-stone-900/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                                <i class="fa-solid fa-expand mr-1"></i> Buka Gambar Asli
                            </a>
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-stone-100 text-stone-500 text-xs">
                            <i class="fa-solid fa-id-card-clip mr-1"></i> Belum ada foto identitas diunggah (wajib diverifikasi fisik saat serah terima).
                        </div>
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-stone-100">
                    <h3 class="font-serif text-lg font-bold text-stone-900">Perlengkapan yang Disewa ({{ $booking->items->count() }} Macam)</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-stone-600">
                        <thead class="bg-stone-50 text-stone-400 uppercase font-semibold border-b border-stone-200">
                            <tr>
                                <th class="p-4">Barang / Paket</th>
                                <th class="p-4 text-center">Durasi</th>
                                <th class="p-4 text-center">Qty</th>
                                <th class="p-4 text-right">Tarif / Hari</th>
                                <th class="p-4 text-right">Subtotal Sewa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach($booking->items as $it)
                                <tr>
                                    <td class="p-4">
                                        <span class="font-bold text-stone-900 block text-sm">{{ $it->name }}</span>
                                        <span class="text-[10px] text-stone-400 capitalize">Tipe: {{ $it->item_type }} • Deposit (DP 50%): Rp {{ number_format($it->deposit_price * $it->quantity, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="p-4 text-center">{{ $booking->duration_days }} Hari</td>
                                    <td class="p-4 text-center font-bold">{{ $it->quantity }}x</td>
                                    <td class="p-4 text-right">Rp {{ number_format($it->price_per_day, 0, ',', '.') }}</td>
                                    <td class="p-4 text-right font-bold text-stone-900">
                                        Rp {{ number_format($it->subtotal_rent, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Right 4 Cols: Financial summary & Inspection -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Financial Card -->
            <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-4">
                <h3 class="font-serif text-base font-bold text-stone-900">Rincian Finansial</h3>

                <div class="space-y-2 text-xs text-stone-600">
                    <div class="flex justify-between">
                        <span>Subtotal Sewa:</span>
                        <strong class="text-stone-900">Rp {{ number_format($booking->subtotal_rent, 0, ',', '.') }}</strong>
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
                        <div class="flex justify-between">
                            <span>Biaya Pengantaran:</span>
                            <strong class="text-stone-900">Rp {{ number_format($booking->delivery_fee, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                    <div class="flex justify-between pt-1 border-t border-stone-100 font-bold text-stone-900">
                        <span>Total Nilai Pesanan:</span>
                        <span>Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                    </div>

                    @if($booking->reward_points_earned > 0)
                        <div class="p-2 rounded-xl bg-pink-50 border border-pink-200 text-pink-900 flex justify-between items-center text-xs">
                            <span class="font-bold flex items-center gap-1">
                                <i class="fa-solid fa-gem text-pink-500"></i> Poin Didapat Pesanan:
                            </span>
                            <span class="font-black text-pink-700 bg-white px-2 py-0.5 rounded-md border border-pink-200">
                                +{{ $booking->reward_points_earned }} Pts Member
                            </span>
                        </div>
                    @endif

                    <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200/80 space-y-1 mt-2">
                        <div class="flex justify-between text-amber-900 font-bold">
                            <span>Deposit (DP 50%):</span>
                            <strong>Rp {{ number_format($booking->total_deposit, 0, ',', '.') }}</strong>
                        </div>
                        @php
                            $paid = ($booking->payment && $booking->payment->status === 'success') ? $booking->payment->amount : 0;
                            $remaining = max(0, $booking->grand_total - $paid);
                        @endphp
                        <div class="flex justify-between text-[11px] text-emerald-700">
                            <span>Telah Dibayar (Online):</span>
                            <strong>Rp {{ number_format($paid, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between text-[11px] text-stone-700 pt-1 border-t border-amber-200/60 font-semibold">
                            <span>Sisa Pelunasan di Lokasi:</span>
                            <strong>Rp {{ number_format($remaining, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Payment Status & Proof Verification -->
                <div class="pt-4 border-t border-stone-100 text-xs space-y-3">
                    <span class="text-stone-400 block uppercase font-bold text-[10px]">Status Pembayaran & Verifikasi:</span>
                    @if($booking->payment)
                        <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100 space-y-2">
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-stone-800 uppercase">{{ $booking->payment->method_name }}</p>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $booking->payment->status === 'success' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $booking->payment->status === 'success' ? 'LUNAS (TERVERIFIKASI)' : 'MENUNGGU VERIFIKASI' }}
                                </span>
                            </div>
                            
                            @if($booking->payment->paid_at)
                                <p class="text-[10px] text-stone-400">Dikonfirmasi: {{ $booking->payment->paid_at->isoFormat('D MMM Y, HH:mm') }}</p>
                            @endif

                            <!-- Preview Bukti Pembayaran -->
                            @if($booking->payment->proof_image)
                                <div class="pt-2 border-t border-stone-200/60 space-y-1.5">
                                    <span class="font-bold text-stone-700 text-[11px] block flex items-center gap-1">
                                        <i class="fa-solid fa-receipt text-brand-500"></i> Struk / Bukti Transfer Pelanggan:
                                    </span>
                                    <div class="relative group">
                                        <img src="{{ asset($booking->payment->proof_image) }}" alt="Bukti Transfer" class="w-full max-h-48 object-cover rounded-xl border border-stone-200 shadow-2xs">
                                        <a href="{{ asset($booking->payment->proof_image) }}" target="_blank" 
                                           class="absolute inset-0 bg-stone-900/60 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1.5">
                                            <i class="fa-solid fa-expand"></i> Buka Ukuran Penuh
                                        </a>
                                    </div>
                                </div>
                            @else
                                <p class="text-[11px] text-stone-500 italic pt-1 border-t border-stone-200/60">
                                    <i class="fa-solid fa-clock mr-1"></i> Pelanggan belum mengunggah foto bukti transfer.
                                </p>
                            @endif

                            <!-- Tombol Selesaikan Pembayaran (Khusus Admin) -->
                            @if($booking->status === 'pending_payment')
                                <div class="pt-2 border-t border-stone-200">
                                    <form action="{{ route('admin.bookings.confirm_payment', $booking->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-all flex items-center justify-center gap-1.5"
                                                onclick="return confirm('Konfirmasi bahwa uang telah masuk dan selesaikan pembayaran pesanan ini?');">
                                            <i class="fa-solid fa-check-double"></i> Verifikasi & Selesaikan Pembayaran
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Return & Refund Inspection Summary (If already done) -->
            @if($booking->inspection)
                <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-serif text-base font-bold text-stone-900">Hasil Inspeksi Barang</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $booking->inspection->refund_status === 'transferred' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $booking->inspection->refund_status }}
                        </span>
                    </div>

                    <div class="space-y-2 text-xs text-stone-600">
                        <div class="flex justify-between">
                            <span>Jam Keterlambatan:</span>
                            <strong>{{ $booking->inspection->late_hours }} Jam (Denda: Rp {{ number_format($booking->inspection->late_penalty, 0, ',', '.') }})</strong>
                        </div>
                        <div class="flex justify-between">
                            <span>Denda Kerusakan / Noda:</span>
                            <strong>Rp {{ number_format($booking->inspection->damage_penalty, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between text-brand-600 font-bold pt-1 border-t border-stone-100">
                            <span>Sisa Refund Deposit:</span>
                            <span class="text-sm">Rp {{ number_format($booking->inspection->refund_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-1">
                            <span class="text-stone-400 block text-[10px]">Tujuan Refund:</span>
                            <span class="font-medium text-stone-800">{{ $booking->inspection->refund_destination ?? 'Belum ada data' }}</span>
                        </div>
                    </div>

                    @if($booking->inspection->refund_status === 'pending' && $booking->inspection->refund_amount > 0)
                        <form action="{{ route('admin.returns.process_refund', $booking->inspection->id) }}" method="POST" class="pt-2">
                            @csrf
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs shadow-md">
                                <i class="fa-solid fa-money-bill-transfer mr-1"></i> Konfirmasi Deposit Ditransfer
                            </button>
                        </form>
                    @endif
                </div>
            @endif

        </div>

    </div>

</div>
@endsection

