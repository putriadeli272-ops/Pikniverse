@extends('layouts.app')

@section('title', 'Pembayaran Sewa - ' . $booking->booking_code)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Header -->
    <div class="text-center max-w-xl mx-auto space-y-2 mb-8">
        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 mx-auto flex items-center justify-center text-xl">
            <i class="fa-solid fa-clock"></i>
        </div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">Menunggu Pembayaran</h1>
        <p class="text-xs sm:text-sm text-stone-500">
            Selesaikan pembayaran dalam waktu <strong class="text-brand-600">24 Jam</strong> untuk mengunci kuota stok dan mengonfirmasi reservasi Anda.
        </p>
    </div>

    <!-- Booking Summary Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-md mb-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-stone-100">
            <div>
                <span class="text-xs text-stone-400 font-semibold uppercase tracking-wider">Kode Reservasi Sewa:</span>
                <div class="flex items-center gap-2 mt-1">
                    <span class="font-mono text-xl sm:text-2xl font-black text-stone-900">{{ $booking->booking_code }}</span>
                    <button onclick="navigator.clipboard.writeText('{{ $booking->booking_code }}'); alert('Kode booking disalin!');" 
                            class="p-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs" title="Salin Kode">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>
            </div>

            <div class="text-left sm:text-right">
                @php
                    $payAmount = $booking->payment ? $booking->payment->amount : $booking->total_deposit;
                    $isDepositOnly = ($payAmount < $booking->grand_total);
                @endphp
                <span class="text-xs text-stone-400 font-semibold uppercase tracking-wider">
                    {{ $isDepositOnly ? 'Tagihan Pembayaran Deposit (DP 50%):' : 'Total Tagihan Pembayaran:' }}
                </span>
                <p class="text-2xl sm:text-3xl font-black text-brand-600 mt-1">
                    Rp {{ number_format($payAmount, 0, ',', '.') }}
                </p>
                @if($isDepositOnly)
                    <p class="text-[11px] text-amber-700 font-semibold">
                        Sisa Pelunasan Rp {{ number_format($booking->grand_total - $payAmount, 0, ',', '.') }} dibayarkan saat serah terima alat
                    </p>
                @else
                    <p class="text-[11px] text-emerald-600 font-semibold">
                        Pembayaran Lunas Penuh (Total Sewa Rp {{ number_format($booking->grand_total, 0, ',', '.') }})
                    </p>
                @endif
            </div>
        </div>

        <!-- Rental Meta -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-xs">
            <div>
                <span class="text-stone-400 block">Penyewa</span>
                <strong class="text-stone-800">{{ $booking->customer_name }}</strong>
            </div>
            <div>
                <span class="text-stone-400 block">Metode Serah Terima</span>
                <strong class="text-stone-800">{{ $booking->pickup_method === 'delivery' ? 'Pengantaran (Delivery)' : 'Ambil di Pikniverse' }}</strong>
            </div>
            <div>
                <span class="text-stone-400 block">Mulai Sewa</span>
                <strong class="text-stone-800">{{ $booking->start_date->isoFormat('D MMM Y') }}</strong>
            </div>
            <div>
                <span class="text-stone-400 block">Selesai Sewa</span>
                <strong class="text-stone-800">{{ $booking->end_date->isoFormat('D MMM Y') }} ({{ $booking->duration_days }} Hari)</strong>
            </div>
        </div>
    </div>

    <!-- Status Banner Jika Sudah Mengunggah Bukti Pembayaran -->
    @if($booking->payment && $booking->payment->proof_image)
        <div class="p-6 rounded-3xl bg-amber-50/90 border-2 border-amber-300 text-stone-800 shadow-sm mb-8 space-y-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl shadow-xs shrink-0">
                        <i class="fa-solid fa-hourglass-half animate-pulse"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-bold text-base text-stone-900">Bukti Pembayaran Sedang Diverifikasi Admin</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-amber-200 text-amber-900 border border-amber-300">
                                Menunggu Verifikasi
                            </span>
                        </div>
                        <p class="text-xs text-stone-600 mt-0.5 leading-relaxed">
                            Terima kasih! Bukti transfer Anda telah diterima oleh sistem. Admin Pikniverse akan segera memeriksa dan menyelesaikan konfirmasi pembayaran Anda.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ asset($booking->payment->proof_image) }}" target="_blank" 
                       class="px-3.5 py-2 rounded-xl bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 font-bold text-xs shadow-2xs flex items-center gap-1.5 transition-all">
                        <i class="fa-solid fa-image"></i> Lihat Bukti
                    </a>
                    <a href="{{ route('tracking', ['code' => $booking->booking_code]) }}" 
                       class="px-4 py-2 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-xs flex items-center gap-1.5 transition-all">
                        <i class="fa-solid fa-magnifying-glass-location"></i> Lacak Status
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Interactive Payment Channels Tabs -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden" x-data="{ tab: 'qris' }">
        <!-- Tab Navigation -->
        <div class="flex border-b border-stone-200 bg-stone-50 overflow-x-auto">
            <button @click="tab = 'qris'" 
                    :class="tab === 'qris' ? 'border-brand-500 text-brand-600 bg-white font-bold border-b-2' : 'text-stone-500 hover:text-stone-700 font-medium'"
                    class="py-4 px-6 text-sm shrink-0 flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-qrcode"></i> QRIS (Gopay/OVO/Shopee/BCA)
            </button>
            <button @click="tab = 'va'" 
                    :class="tab === 'va' ? 'border-brand-500 text-brand-600 bg-white font-bold border-b-2' : 'text-stone-500 hover:text-stone-700 font-medium'"
                    class="py-4 px-6 text-sm shrink-0 flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-building-columns"></i> Virtual Account
            </button>
            <button @click="tab = 'manual'" 
                    :class="tab === 'manual' ? 'border-brand-500 text-brand-600 bg-white font-bold border-b-2' : 'text-stone-500 hover:text-stone-700 font-medium'"
                    class="py-4 px-6 text-sm shrink-0 flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-receipt"></i> Upload Bukti Transfer Manual
            </button>
        </div>

        <div class="p-6 sm:p-8">
            
            <!-- Tab 1: QRIS -->
            <div x-show="tab === 'qris'" class="space-y-6 text-center max-w-md mx-auto">
                <p class="text-xs text-stone-500">Scan QRIS menggunakan aplikasi e-Wallet apa saja atau mobile banking:</p>
                
                <!-- Dynamic QR Mockup -->
                <div class="p-6 bg-stone-50 rounded-3xl border border-stone-200 inline-block shadow-inner">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=PIKNIVERSE-PAY-{{ $booking->booking_code }}-{{ $booking->grand_total }}" 
                         alt="QRIS Pikniverse" 
                         class="w-48 h-48 mx-auto rounded-xl border border-stone-300">
                    <p class="font-mono text-xs font-bold text-stone-700 mt-3 uppercase tracking-wider">PIKNIVERSE INDONESIA</p>
                    <p class="text-[10px] text-stone-400">NMID: ID10293847561</p>
                </div>

                <div class="flex items-center justify-center gap-4 text-xs font-semibold text-stone-400">
                    <span>Gopay</span> • <span>OVO</span> • <span>ShopeePay</span> • <span>Dana</span> • <span>BCA Mobile</span>
                </div>

                <div class="pt-4 border-t border-stone-100">
                    <button type="button" @click="tab = 'manual'" class="px-4 py-2 rounded-xl bg-brand-50 hover:bg-brand-100 border border-brand-200 text-brand-700 font-bold text-xs transition-colors inline-flex items-center gap-1.5 shadow-2xs">
                        <i class="fa-solid fa-cloud-arrow-up text-brand-500"></i>
                        <span>Sudah scan & bayar? Unggah Bukti Transfer di Sini &rarr;</span>
                    </button>
                </div>
            </div>

            <!-- Tab 2: Virtual Account -->
            <div x-show="tab === 'va'" x-cloak class="space-y-4 max-w-lg mx-auto">
                <p class="text-xs text-stone-500 mb-4">Pilih bank yang Anda gunakan dan salin nomor Virtual Account:</p>

                <!-- BCA -->
                <div class="p-4 rounded-2xl border border-stone-200 bg-stone-50 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-blue-700 block">Bank Central Asia (BCA)</span>
                        <span class="font-mono text-lg font-bold text-stone-900">{{ $vaNumberBca }}</span>
                    </div>
                    <button onclick="navigator.clipboard.writeText('{{ $vaNumberBca }}'); alert('Nomor VA BCA disalin!');" 
                            class="px-3 py-1.5 rounded-lg bg-white border border-stone-300 text-xs font-bold hover:bg-stone-100">
                        Salin No. VA
                    </button>
                </div>

                <!-- Mandiri -->
                <div class="p-4 rounded-2xl border border-stone-200 bg-stone-50 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-amber-700 block">Bank Mandiri</span>
                        <span class="font-mono text-lg font-bold text-stone-900">{{ $vaNumberMandiri }}</span>
                    </div>
                    <button onclick="navigator.clipboard.writeText('{{ $vaNumberMandiri }}'); alert('Nomor VA Mandiri disalin!');" 
                            class="px-3 py-1.5 rounded-lg bg-white border border-stone-300 text-xs font-bold hover:bg-stone-100">
                        Salin No. VA
                    </button>
                </div>

                <!-- BRI -->
                <div class="p-4 rounded-2xl border border-stone-200 bg-stone-50 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-blue-900 block">Bank BRI (BRIVA)</span>
                        <span class="font-mono text-lg font-bold text-stone-900">{{ $vaNumberBri }}</span>
                    </div>
                    <button onclick="navigator.clipboard.writeText('{{ $vaNumberBri }}'); alert('Nomor BRIVA disalin!');" 
                            class="px-3 py-1.5 rounded-lg bg-white border border-stone-300 text-xs font-bold hover:bg-stone-100">
                        Salin No. VA
                    </button>
                </div>

                <div class="pt-4 border-t border-stone-100 text-center">
                    <button type="button" @click="tab = 'manual'" class="px-4 py-2 rounded-xl bg-brand-50 hover:bg-brand-100 border border-brand-200 text-brand-700 font-bold text-xs transition-colors inline-flex items-center gap-1.5 shadow-2xs">
                        <i class="fa-solid fa-cloud-arrow-up text-brand-500"></i>
                        <span>Sudah transfer ke Virtual Account? Unggah Bukti &rarr;</span>
                    </button>
                </div>
            </div>

            <!-- Tab 3: Upload Proof -->
            <div x-show="tab === 'manual'" x-cloak class="max-w-md mx-auto space-y-4">
                <div class="p-3.5 bg-stone-50 rounded-2xl border border-stone-200 text-xs text-stone-600 space-y-1">
                    <p class="font-bold text-stone-800 flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-halved text-brand-500"></i> Verifikasi Pembayaran oleh Admin
                    </p>
                    <p class="text-[11px] leading-relaxed">
                        Silakan unggah foto bukti transfer atau struk pembayaran Anda. Admin Pikniverse akan memverifikasi mutasi dan menyelesaikan konfirmasi pesanan Anda.
                    </p>
                </div>

                <form action="{{ route('payment.upload_proof', $booking->booking_code) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Metode Pembayaran yang Digunakan</label>
                        <select name="payment_method" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                            <option value="qris">Scan QRIS Pikniverse</option>
                            <option value="bca">Transfer Virtual Account / Bank BCA</option>
                            <option value="bank_transfer">Transfer Bank Mandiri</option>
                            <option value="bri">Transfer BRIVA</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Unggah Foto Struk / Bukti Transfer *</label>
                        <input type="file" name="proof_image" required accept="image/*"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 text-xs">
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Kirim Bukti Pembayaran ke Admin</span>
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>
@endsection

