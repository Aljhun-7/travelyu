<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // MAIN DASHBOARD
    public function dashboard()
    {
        // Summary counts
        $totalBookings    = Booking::count();
        $hotelOnly        = Booking::where('booking_type', 'hotel')->count();
        $touristBookings  = Booking::where('booking_type', 'tourist')->count();

        // Revenue per month
        $monthlyLabels  = [];
        $monthlyRevenue = [];

        for ($m = 1; $m <= 12; $m++) {
            $monthlyLabels[] = date("M", mktime(0, 0, 0, $m, 1));
            $monthlyRevenue[] = Booking::whereMonth('created_at', $m)->sum('total_price');
        }

        // Recent 10 bookings
        $recentBookings = Booking::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalBookings',
            'hotelOnly',
            'touristBookings',
            'monthlyLabels',
            'monthlyRevenue',
            'recentBookings'
        ));
    }

    // BOOKING HISTORY PAGE
    public function history(Request $request)
    {
        $bookings = Booking::with('user')
            ->latest()
            ->paginate(15);

    $query = Booking::query()->with('user');

    // Filter by date range
    if ($request->start_date) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }

    if ($request->end_date) {
        $query->whereDate('created_at', '<=', $request->end_date);
    }

    $bookings = $query->orderBy('created_at', 'desc')->paginate(10);




        return view('admin.history', compact('bookings'));
    }
}
