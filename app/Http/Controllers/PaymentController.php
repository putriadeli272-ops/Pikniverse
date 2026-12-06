<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Payment;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman instruksi pembayaran & QRIS
     */
    public function show($booking_code)
    {
        $booking = Booking::where('booking_code', $booking_code)->with(['items', 'payment'])->firstOrFail();

        // Buat dummy nomor VA berdasarkan kode booking
        $vaNumberBca = '88019' . substr(preg_replace('/[^0-9]/', '', $booking->booking_code) . '987654321', 0, 10);
        $vaNumberMandiri = '89512' . substr(preg_replace('/[^0-9]/', '', $booking->booking_code) . '123456789', 0, 10);
        $vaNumberBri = '10293' . substr(preg_replace('/[^0-9]/', '', $booking->booking_code) . '555555555', 0, 10);

        return view('booking.payment', compact('booking', 'vaNumberBca', 'vaNumberMandiri', 'vaNumberBri'));
    }

    /**
     * Tombol Simulasi Pembayaran Instan (Sangat berguna untuk Demo Tugas RPLO / Sidang / Pengujian)
     */
    public function simulatePayment(Request $request, $booking_code)
    {
        $booking = Booking::where('booking_code', $booking_code)->with('payment')->firstOrFail();
        $method = $request->input('method', 'qris');

        $payment = $booking->payment;
        if (!$payment) {
            $payment = new Payment();
            $payment->booking_id = $booking->id;
        }

        $payment->payment_method = $method;
        $payment->payment_reference = strtoupper($method) . '-' . time();
        if (!$payment->amount || $payment->amount == 0) {
            $payment->amount = $booking->grand_total;
        }
        $payment->status = 'success';
        $payment->paid_at = Carbon::now();
        $payment->save();

        $booking->status = 'paid';
        $booking->save();

        return redirect()->route('invoice', $booking->booking_code)
            ->with('success', 'Pembayaran sebesar Rp ' . number_format($payment->amount, 0, ',', '.') . ' berhasil dikonfirmasi secara instan!');
    }

    /**
     * Upload bukti transfer pembayaran manual
     */
    public function uploadProof(Request $request, $booking_code)
    {
        $booking = Booking::where('booking_code', $booking_code)->with('payment')->firstOrFail();

        $request->validate([
            'proof_image' => 'required|image|max:3072',
            'payment_method' => 'required|string',
        ]);

        $file = $request->file('proof_image');
        $filename = 'pay_' . time() . '_' . $file->getClientOriginalName();
        $destination = public_path('uploads/payments');
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }
        $file->move($destination, $filename);

        $payment = $booking->payment ?? new Payment(['booking_id' => $booking->id]);
        $payment->payment_method = $request->payment_method;
        $payment->payment_reference = 'TRF-' . time();
        if (!$payment->amount || $payment->amount == 0) {
            $payment->amount = $booking->grand_total;
        }
        $payment->proof_image = 'uploads/payments/' . $filename;
        $payment->status = 'pending'; // Menunggu verifikasi dan konfirmasi admin
        $payment->save();

        $booking->status = 'pending_payment'; // Tetap pending_payment sampai admin konfirmasi
        $booking->save();

        return redirect()->route('payment.show', $booking->booking_code)
            ->with('success', 'Bukti transfer berhasil diunggah! Pembayaran akan diverifikasi dan diselesaikan oleh admin toko.');
    }

    /**
     * Tampilan invoice digital siap cetak
     */
    public function invoice($booking_code)
    {
        $booking = Booking::where('booking_code', $booking_code)->with(['items', 'payment', 'inspection'])->firstOrFail();
        return view('booking.invoice', compact('booking'));
    }
}

