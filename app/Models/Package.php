<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = ['name','description','price','is_main','image'];

    // Many-to-Many relation with TouristSpot
    public function spots()
    {
        return $this->belongsToMany(TouristSpot::class, 'package_spot', 'package_id', 'spot_id');
    }

}
