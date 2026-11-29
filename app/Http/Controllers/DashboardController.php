<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms'       => Room::count(),
            'available_rooms'   => Room::where('status', 'available')->count(),
            'occupied_rooms'    => Room::where('status', 'occupied')->count(),
            'today_checkins'    => Booking::whereDate('check_in', today())
                                    ->where('status', 'pending')->count(),
            'today_checkouts'   => Booking::whereDate('check_out', today())
                                    ->where('status', 'checked_in')->count(),
            'active_bookings'   => Booking::where('status', 'checked_in')->count(),
            'revenue_today'     => Payment::whereDate('payment_date', today())
                                    ->where('status', 'paid')->sum('amount'),
            'revenue_month'     => Payment::whereMonth('payment_date', now()->month)
                                    ->whereYear('payment_date', now()->year)
                                    ->where('status', 'paid')->sum('amount'),
        ];

        $recent_bookings = Booking::with(['guest', 'room.roomType'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recent_bookings'));
    }
}
