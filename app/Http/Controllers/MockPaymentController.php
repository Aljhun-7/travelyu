<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class MockPaymentController extends Controller
{
    public function redirect($reference, Request $r){
        // In real flow, user would be sent to PSP. Here we simulate immediate payment success page with button to 'simulate webhook'
        $method = $r->query('method');
        $booking = Booking::where('reference',$reference)->first();
        return view('mock.payment', compact('booking','method'));
    }

    public function webhookSimulate(Request $r){
        $ref = $r->input('reference');
        $booking = Booking::where('reference',$ref)->first();
        if($booking){
            $booking->payment_status = 'paid';
            $booking->save();
            return redirect('/profile')->with('status','Payment simulated and booking marked paid.');
        }
        return redirect('/')->with('error','Booking not found');
    }
}
