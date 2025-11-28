<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
public function show()
{
    $user = Auth::user();
    $booking = Booking::where('email', $user->email)->get();

    return view('profile', compact('user', 'booking'));
}


}
