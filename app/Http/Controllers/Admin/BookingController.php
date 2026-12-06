<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['items', 'payment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $bookings = $query->latest()->paginate(12)->withQueryString();
        $selectedStatus = $request->status;

        return view('admin.bookings.index', compact('bookings', 'selectedStatus'));
    }

    public function show($id)
    {
        $booking = Booking::with(['items.item', 'items.package', 'payment', 'inspection.inspector'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    public function confirmPayment($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'paid';
        $booking->save();

        if ($booking->payment) {
            $booking->payment->status = 'success';
            $booking->payment->paid_at = Carbon::now();
            $booking->payment->save();
        }

        return back()->with('success', 'Pembayaran pesanan ' . $booking->booking_code . ' berhasil dikonfirmasi.');
    }

    public function handover($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'active'; // Barang diserahkan ke penyewa
        $booking->save();

        return back()->with('success', 'Serah terima barang berhasil dicatat! Status pesanan kini aktif.');
    }

    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'cancelled';
        $booking->save();

        return back()->with('success', 'Pesanan ' . $booking->booking_code . ' telah dibatalkan.');
    }
}

