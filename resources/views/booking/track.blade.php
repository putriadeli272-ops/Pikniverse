@extends('layouts.app')

@section('title', 'Lacak Status Reservasi Sewa - Pikniverse')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="text-center max-w-xl mx-auto space-y-2 mb-8">
        <div class="w-12 h-12 rounded-2xl bg-brand-100 text-brand-600 mx-auto flex items-center justify-center text-xl">
            <i class="fa-solid fa-magnifying-glass-location"></i>
        </div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">Lacak Status Pesanan</h1>
        <p class="text-xs sm:text-sm text-stone-500">
            Masukkan kode booking reservasi Anda untuk memeriksa status serah terima barang dan pencairan deposit.
        </p>
    </div>

    <!-- Search Form -->
    <div class="bg-white p-4 sm:p-6 rounded-3xl border border-stone-200 shadow-sm mb-8">
        <form action="{{ route('tracking') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                    <i class="fa-solid fa-barcode"></i>
                </span>
                <input type="text" name="code" value="{{ $code }}" required placeholder="Contoh: PKN-20260901-001"
                       class="w-full pl-10 pr-4 py-3 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 font-mono text-sm uppercase">
            </div>
            <button type="submit" 
                    class="py-3 px-6 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm shadow-md shadow-brand-500/20 transition-all shrink-0">
                Lacak Sekarang
            </button>
        </form>
    </div>

    @if($booking)
        <!-- Result Found Card -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-md space-y-6">
            
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-stone-100">
                <div>
                    <span class="text-xs text-stone-400 font-semibold uppercase">Kode Booking:</span>
                    <h3 class="font-mono text-2xl font-black text-stone-900">{{ $booking->booking_code }}</h3>
                    <div class="flex items-center gap-2 mt-1">
                        <p class="text-xs text-stone-500">Penyewa: <strong>{{ $booking->customer_name }}</strong> ({{ $booking->customer_phone }})</p>
                        @if($booking->user_id)
                            <span class="text-[10px] font-bold text-pink-700 bg-pink-50 border border-pink-200 px-2 py-0.5 rounded-full">
                                <i class="fa-solid fa-gem text-pink-500 mr-0.5"></i> Member
                            </span>
                        @else
                            <span class="text-[10px] font-semibold text-stone-500 bg-stone-100 border border-stone-200 px-2 py-0.5 rounded-full">
                                Tamu
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $booking->status_badge_class }}">
                        {{ $booking->status_label }}
                    </span>
                    <a href="{{ route('invoice', $booking->booking_code) }}" class="p-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold" title="Lihat Invoice">
                        <i class="fa-solid fa-file-invoice mr-1"></i> Invoice
                    </a>
                </div>
            </div>

            <!-- Visual Progress Stepper -->
            <div class="py-4">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-6">Status Perjalanan Sewa</p>
                
                @php
                    $stages = [
                        'pending_payment' => ['label' => 'Menunggu Pembayaran', 'icon' => 'fa-clock'],
                        'paid' => ['label' => 'Dibayar / Siap Diambil', 'icon' => 'fa-box-open'],
                        'active' => ['label' => 'Sedang Digunakan', 'icon' => 'fa-campground'],
                        'returned' => ['label' => 'Diperiksa Admin', 'icon' => 'fa-clipboard-check'],
                        'completed' => ['label' => 'Selesai & Lengkap', 'icon' => 'fa-circle-check'],
                    ];
                    $statusWeights = [
                        'pending_payment' => 1,
                        'paid' => 2,
                        'ready_for_pickup' => 2,
                        'active' => 3,
                        'returned' => 4,
                        'completed' => 5,
                        'cancelled' => 0,
                    ];
                    $currentWeight = $statusWeights[$booking->status] ?? 1;
                @endphp

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    @foreach($stages as $key => $st)
                        @php $stageWeight = $statusWeights[$key]; @endphp
                        <div class="p-3 rounded-2xl border text-center space-y-1.5 {{ $currentWeight >= $stageWeight ? 'bg-brand-50 border-brand-300 text-brand-700' : 'bg-stone-50 border-stone-200 text-stone-400' }}">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center text-xs {{ $currentWeight >= $stageWeight ? 'bg-brand-500 text-white' : 'bg-stone-200 text-stone-500' }}">
                                <i class="fa-solid {{ $st['icon'] }}"></i>
                            </div>
                            <p class="font-bold text-[11px] leading-tight">{{ $st['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Booking Info Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-stone-100 text-xs">
                <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100">
                    <span class="text-stone-400 block uppercase tracking-wider text-[10px] font-bold">Periode Sewa</span>
                    <strong class="text-stone-800 text-sm mt-0.5 block">
                        {{ $booking->start_date->isoFormat('D MMM') }} - {{ $booking->end_date->isoFormat('D MMM Y') }}
                    </strong>
                    <span class="text-stone-500 text-[11px]">Durasi: {{ $booking->duration_days }} Hari</span>
                </div>

                <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100">
                    <span class="text-stone-400 block uppercase tracking-wider text-[10px] font-bold">Metode Serah Terima</span>
                    <strong class="text-stone-800 text-sm mt-0.5 block">
                        {{ $booking->pickup_method === 'delivery' ? 'Diantar Kurir' : 'Ambil di Pikniverse' }}
                    </strong>
                    <span class="text-stone-500 text-[11px]">Pikniverse Maros, Sulsel</span>
                </div>

                <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100">
                    <span class="text-stone-400 block uppercase tracking-wider text-[10px] font-bold">Total Biaya Sewa</span>
                    <strong class="text-brand-600 text-sm mt-0.5 block">
                        Rp {{ number_format($booking->grand_total, 0, ',', '.') }}
                    </strong>
                    <span class="text-amber-700 font-semibold text-[11px]">Deposit (DP 50%): Rp {{ number_format($booking->total_deposit, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Reward Redemption & Earned Info -->
            @if($booking->points_discount > 0 || $booking->reward_points_earned > 0)
                <div class="p-3.5 rounded-2xl bg-gradient-to-r from-pink-50 to-rose-50 border border-pink-200 text-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-pink-500 text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-gift"></i>
                        </div>
                        <div>
                            @if($booking->points_discount > 0)
                                <span class="font-bold text-pink-900 block">{{ $booking->redeemed_reward_name }} (Hemat Rp {{ number_format($booking->points_discount, 0, ',', '.') }})</span>
                            @endif
                            @if($booking->reward_points_earned > 0)
                                <span class="text-pink-700 text-[11px]">Pesanan ini mendapatkan <strong>+{{ $booking->reward_points_earned }} Poin Reward Pikniverse Member</strong>.</span>
                            @endif
                        </div>
                    </div>
                    @if($booking->points_redeemed > 0)
                        <span class="px-2.5 py-1 rounded-xl bg-pink-500 text-white font-bold text-[11px] shadow-2xs shrink-0">
                            -{{ $booking->points_redeemed }} Poin Ditukar
                        </span>
                    @endif
                </div>
            @endif

            <!-- Items summary -->
            <div>
                <h4 class="font-bold text-xs uppercase tracking-wider text-stone-400 mb-2">Item Rented:</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($booking->items as $bi)
                        <span class="px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold">
                            {{ $bi->name }} (x{{ $bi->quantity }})
                        </span>
                    @endforeach
                </div>
            </div>

            @if($booking->status === 'pending_payment')
                <div class="pt-4 border-t border-stone-100 flex items-center justify-between">
                    <span class="text-xs text-amber-800 font-semibold">Menunggu pembayaran untuk verifikasi jadwal sewa.</span>
                    <a href="{{ route('payment.show', $booking->booking_code) }}" class="py-2.5 px-4 rounded-xl bg-brand-500 text-white font-bold text-xs shadow-md">
                        Selesaikan Pembayaran Sekarang
                    </a>
                </div>
            @endif

        </div>
    @elseif($code)
        <div class="text-center py-12 bg-white rounded-3xl border border-stone-200 p-8 space-y-3">
            <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-500 mx-auto flex items-center justify-center text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="font-serif text-lg font-bold text-stone-800">Kode Booking Tidak Ditemukan</h3>
            <p class="text-xs text-stone-500">Pastikan Anda memasukkan kode booking yang sesuai dengan invoice.</p>
        </div>
    @endif

    <!-- User Past Bookings (If logged in) -->
    @auth
        @if($userBookings->count() > 0)
            <div class="mt-12">
                <h3 class="font-serif text-xl font-bold text-stone-900 mb-4">Riwayat Reservasi Akun Anda</h3>
                
                <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-sm">
                    <div class="divide-y divide-stone-100">
                        @foreach($userBookings as $ub)
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:bg-stone-50 transition-colors">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-sm font-bold text-stone-900">{{ $ub->booking_code }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ub->status_badge_class }}">
                                            {{ $ub->status_label }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-stone-500 mt-1">
                                        Periode: {{ $ub->start_date->isoFormat('D MMM Y') }} s/d {{ $ub->end_date->isoFormat('D MMM Y') }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-xs text-stone-900">Rp {{ number_format($ub->grand_total, 0, ',', '.') }}</span>
                                    <a href="{{ route('tracking', ['code' => $ub->booking_code]) }}" class="py-1.5 px-3 rounded-lg bg-stone-100 hover:bg-brand-500 hover:text-white text-xs font-bold text-stone-700 transition-colors">
                                        Lihat Status
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    @endauth

</div>
@endsection

