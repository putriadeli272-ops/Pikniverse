<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $code = trim($request->query('code', ''));
        $booking = null;
        $userBookings = collect();

        if ($code) {
            $booking = Booking::where('booking_code', $code)->with(['items', 'payment', 'inspection'])->first();
        }

        if (Auth::check()) {
            $userBookings = Booking::where('user_id', Auth::id())->latest()->get();
        }

        return view('booking.track', compact('booking', 'code', 'userBookings'));
    }
}

