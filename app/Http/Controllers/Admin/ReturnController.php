<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\ReturnInspection;

class ReturnController extends Controller
{
    public function index()
    {
        $inspections = ReturnInspection::with(['booking', 'inspector'])->latest()->paginate(10);
        return view('admin.returns.index', compact('inspections'));
    }

    public function create($booking_id)
    {
        $booking = Booking::with(['items.item', 'items.package'])->findOrFail($booking_id);

        if ($booking->inspection) {
            return redirect()->route('admin.bookings.show', $booking->id)
                ->with('info', 'Inspeksi untuk pesanan ini sudah pernah dilakukan.');
        }

        // Estimasi jam keterlambatan berdasarkan jam pengembalian standar (09:00 WIB hari selesai)
        $expectedReturnTime = Carbon::parse($booking->end_date)->setHour(9)->setMinute(0);
        $currentTime = Carbon::now();
        $lateHours = 0;

        if ($currentTime->greaterThan($expectedReturnTime)) {
            $lateHours = (int)ceil($expectedReturnTime->diffInMinutes($currentTime) / 60);
            // Toleransi (grace period 1 jam)
            if ($lateHours <= 1) {
                $lateHours = 0;
            }
        }

        // Estimasi denda: 10% subtotal sewa per jam telat (maksimal 1 hari sewa penuh)
        $hourlyRate = round($booking->subtotal_rent * 0.10);
        $suggestedLatePenalty = min($booking->subtotal_rent, $lateHours * $hourlyRate);

        return view('admin.returns.create', compact('booking', 'lateHours', 'suggestedLatePenalty'));
    }

    public function store(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        $validated = $request->validate([
            'returned_at' => 'required|date',
            'late_hours' => 'required|integer|min:0',
            'late_penalty' => 'required|numeric|min:0',
            'damage_penalty' => 'required|numeric|min:0',
            'condition_notes' => 'nullable|string|max:1000',
            'refund_destination' => 'nullable|string|max:255',
            'is_refund_transferred' => 'nullable|boolean',
        ]);

        $depositInitial = (float)$booking->total_deposit;
        $totalPenalty = (float)$validated['late_penalty'] + (float)$validated['damage_penalty'];
        $refundAmount = max(0, $depositInitial - $totalPenalty);

        $refundStatus = 'pending';
        $refundedAt = null;

        if ($refundAmount == 0) {
            $refundStatus = 'forfeited';
        } elseif ($request->boolean('is_refund_transferred')) {
            $refundStatus = 'transferred';
            $refundedAt = Carbon::now();
        }

        $inspection = ReturnInspection::create([
            'booking_id' => $booking->id,
            'inspector_id' => Auth::id(),
            'returned_at' => $validated['returned_at'],
            'late_hours' => $validated['late_hours'],
            'late_penalty' => $validated['late_penalty'],
            'damage_penalty' => $validated['damage_penalty'],
            'condition_notes' => $validated['condition_notes'],
            'deposit_initial' => $depositInitial,
            'total_penalty' => $totalPenalty,
            'refund_amount' => $refundAmount,
            'refund_status' => $refundStatus,
            'refund_destination' => $validated['refund_destination'],
            'refunded_at' => $refundedAt,
        ]);

        if ($refundStatus === 'transferred' || $refundStatus === 'forfeited') {
            $booking->status = 'completed';
        } else {
            $booking->status = 'returned';
        }
        $booking->save();

        return redirect()->route('admin.bookings.show', $booking->id)
            ->with('success', 'Inspeksi barang berhasil disimpan! Sisa deposit pelanggan: Rp ' . number_format($refundAmount, 0, ',', '.'));
    }

    public function processRefund(Request $request, $id)
    {
        $inspection = ReturnInspection::with('booking')->findOrFail($id);
        $inspection->refund_status = 'transferred';
        $inspection->refunded_at = Carbon::now();
        $inspection->save();

        $inspection->booking->status = 'completed';
        $inspection->booking->save();

        return back()->with('success', 'Pengembalian deposit ke pelanggan sebesar Rp ' . number_format($inspection->refund_amount, 0, ',', '.') . ' telah berhasil dikonfirmasi.');
    }
}

