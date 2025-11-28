<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('booking', compact('packages'));
    }

    public function store(Request $request)
{
    // PRICE LIST
    $roomList = [
        'common_room' => 800,
        'standard_room' => 1200,
        'premium_room' => 1800,
    ];

    $data = $request->all();
    $data['email'] = Auth::user()->email;
    $data['booking_code'] = strtoupper(Str::random(8));

    // Determine total price based on selected hotel_type
    $selectedRoom = $request->input('room_type');

    $data['total_price'] = $roomList[$selectedRoom] ?? 0;

    // Payment status logic
    $data['payment_status'] = $data['payment_method'] == 'pay_at_hotel'
                                ? 'pending'
                                : 'unpaid';

    // Create booking
    $booking = Booking::create($data);

    // Redirect based on payment method
    if (in_array($data['payment_method'], ['gcash', 'maya'])) {
        return redirect()->route('booking.payment', $booking->booking_code);
    }

    return redirect()->route('profile.show', $booking->booking_code)
                     ->with('success', 'Booking created successfully! Pay at hotel.');
}


    public function payment($code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();
        return view('booking_payment', compact('booking'));
    }

    public function confirmPayment(Request $request, $code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();
        $booking->payment_status = 'paid';
        $booking->save();

        return redirect()->route('profile.show', $booking->booking_code)
                         ->with('success','Payment successful!');
    }
}
