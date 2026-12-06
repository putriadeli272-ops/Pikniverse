<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Item;
use App\Models\Payment;
use App\Models\ReturnInspection;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $totalRevenue = Booking::whereIn('status', ['paid', 'ready_for_pickup', 'active', 'returned', 'completed'])
            ->sum('subtotal_rent');

        $activeRentals = Booking::where('status', 'active')->count();
        $pendingPayments = Booking::where('status', 'pending_payment')->count();
        $returnsToday = Booking::where('status', 'active')->whereDate('end_date', '<=', $today)->count();
        $totalItems = Item::count();
        $itemsInMaintenance = Item::where('condition', '!=', 'good')->count();

        $recentBookings = Booking::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'activeRentals',
            'pendingPayments',
            'returnsToday',
            'totalItems',
            'itemsInMaintenance',
            'recentBookings'
        ));
    }
}

