<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'common_rooms',
        'standard_rooms',
        'premium_rooms',
        'shuttles',
    ];
}
