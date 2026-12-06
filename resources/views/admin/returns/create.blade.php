@extends('layouts.admin')

@section('title', 'Form Inspeksi Pengembalian - ' . $booking->booking_code)
@section('page_title', 'Inspeksi Barang Kembali & Perhitungan Denda')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" 
     x-data="{
         depositInitial: {{ (float)$booking->total_deposit }},
         lateHours: {{ (int)$lateHours }},
         latePenalty: {{ (float)$suggestedLatePenalty }},
         damagePenalty: 0,
         get totalPenalty() {
             return parseFloat(this.latePenalty || 0) + parseFloat(this.damagePenalty || 0);
         },
         get refundAmount() {
             return Math.max(0, this.depositInitial - this.totalPenalty);
         },
         formatRupiah(num) {
             return new Intl.NumberFormat('id-ID').format(num);
         }
     }">

    <!-- Booking Context Header -->
    <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs text-stone-400 font-semibold uppercase">Pemeriksaan Barang Kembali:</span>
            <div class="flex items-center gap-2 mt-1">
                <h2 class="font-mono text-xl font-black text-stone-900">{{ $booking->booking_code }}</h2>
                <span class="text-xs text-stone-600 font-bold">• {{ $booking->customer_name }}</span>
            </div>
            <p class="text-xs text-stone-500 mt-0.5">Jadwal Selesai Sewa: <strong>{{ $booking->end_date->isoFormat('dddd, D MMMM Y') }} (Pukul 09.00 WIB)</strong></p>
        </div>

        <div class="text-right">
            <span class="text-xs text-stone-400 font-bold uppercase block">Deposit Awal Tersimpan</span>
            <span class="text-xl font-black text-sage-600">Rp {{ number_format($booking->total_deposit, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Items Being Inspected -->
    <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm space-y-3">
        <h3 class="font-serif text-sm font-bold text-stone-900">Perlengkapan yang Harus Dikembalikan:</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
            @foreach($booking->items as $it)
                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-100 flex items-center justify-between">
                    <span class="font-bold text-stone-800">{{ $it->name }}</span>
                    <span class="font-semibold text-stone-500">x{{ $it->quantity }} Unit</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Inspection & Penalty Form -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm">
        <form action="{{ route('admin.returns.store', $booking->id) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <h3 class="font-serif text-lg font-bold text-stone-900 mb-1">Formulir Inspeksi & Kalkulasi Denda</h3>
                <p class="text-xs text-stone-500">Sistem otomatis menghitung sisa refund deposit berdasarkan keterlambatan dan kerusakan fisik.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                
                <!-- Waktu Kembali -->
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Waktu Barang Dikembalikan *</label>
                    <input type="datetime-local" name="returned_at" required value="{{ date('Y-m-d\TH:i') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                </div>

                <!-- Jam Telat -->
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Keterlambatan (Jam)</label>
                    <input type="number" name="late_hours" min="0" x-model.number="lateHours"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-bold">
                    <p class="text-[10px] text-stone-400 mt-1">Toleransi keterlambatan adalah 1 jam.</p>
                </div>

                <!-- Denda Telat -->
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Nominal Denda Keterlambatan (Rp) *</label>
                    <input type="number" name="late_penalty" min="0" step="1000" x-model.number="latePenalty"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-bold text-rose-600">
                    <p class="text-[10px] text-stone-400 mt-1">Standar: 10% tarif sewa per jam telat.</p>
                </div>

                <!-- Denda Kerusakan / Noda -->
                <div>
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Denda Kerusakan / Biaya Cuci / Hilang (Rp) *</label>
                    <input type="number" name="damage_penalty" min="0" step="1000" x-model.number="damagePenalty"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-bold text-rose-600">
                    <p class="text-[10px] text-stone-400 mt-1">Isi 0 jika barang kembali dalam kondisi bersih dan utuh.</p>
                </div>

                <!-- Catatan Kondisi -->
                <div class="sm:col-span-2">
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Catatan Hasil Pemeriksaan Fisik</label>
                    <textarea name="condition_notes" rows="2"
                              class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm"
                              placeholder="Misal: Tenda bersih, matras ada noda tanah sedikit, kompor komplit..."></textarea>
                </div>

                <!-- Rekening Refund -->
                <div class="sm:col-span-2">
                    <label class="block font-bold text-stone-700 uppercase tracking-wider mb-1">Nomor Rekening / E-Wallet Tujuan Refund</label>
                    <input type="text" name="refund_destination" placeholder="Misal: BCA 123456789 a/n Dian Saraswati"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                </div>
            </div>

            <!-- Live Calculation Preview Card -->
            <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 space-y-2 text-xs">
                <h4 class="font-bold text-stone-800 text-sm">Kalkulasi Pemotongan Deposit Real-Time:</h4>
                <div class="flex justify-between text-stone-600">
                    <span>Deposit Jaminan Awal:</span>
                    <strong class="text-stone-900">Rp {{ number_format($booking->total_deposit, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between text-rose-600">
                    <span>Total Denda (Telat + Kerusakan):</span>
                    <strong>- Rp <span x-text="formatRupiah(totalPenalty)"></span></strong>
                </div>
                <div class="pt-2 border-t border-stone-200 flex justify-between text-base font-black text-brand-600">
                    <span>Sisa Deposit yang Dikembalikan ke Pelanggan:</span>
                    <span>Rp <span x-text="formatRupiah(refundAmount)"></span></span>
                </div>
            </div>

            <!-- Checkbox: Instant Transfer -->
            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-xs text-stone-700">
                    <input type="checkbox" name="is_refund_transferred" value="1" class="rounded text-brand-500 focus:ring-brand-400">
                    <span class="font-semibold">Tandai sisa deposit sudah ditransfer kembali ke rekening penyewa sekarang.</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-200 flex justify-end gap-3">
                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="py-2.5 px-4 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">
                    Batal
                </a>
                <button type="submit" class="py-2.5 px-6 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-md shadow-brand-500/20">
                    Simpan Hasil Inspeksi & Proses Refund
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

