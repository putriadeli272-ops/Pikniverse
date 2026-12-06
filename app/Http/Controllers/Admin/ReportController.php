<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\ReturnInspection;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());

        $bookings = Booking::whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->whereIn('status', ['paid', 'active', 'returned', 'completed'])
            ->with(['items', 'payment', 'inspection'])
            ->latest()
            ->get();

        $totalRentRevenue = $bookings->sum('subtotal_rent');
        $totalDepositCollected = $bookings->sum('total_deposit');
        $totalPenalties = ReturnInspection::whereHas('booking', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        })->sum('total_penalty');

        $totalRefunded = ReturnInspection::whereHas('booking', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        })->where('refund_status', 'transferred')->sum('refund_amount');

        return view('admin.reports.index', compact(
            'bookings',
            'startDate',
            'endDate',
            'totalRentRevenue',
            'totalDepositCollected',
            'totalPenalties',
            'totalRefunded'
        ));
    }
}

