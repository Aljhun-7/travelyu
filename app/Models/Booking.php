<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Package;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'email',
        'num_people',
        'start_date',
        'num_nights',
        'booking_type',
        'room_type',
        'package_id',
        'payment_method',
        'payment_status',
        'total_price',
        'room_price',
        'package_price',
        'check_in',
        'user_id',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }
        public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
