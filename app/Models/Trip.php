<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    
     protected $fillable = [
        'vehicle_id',
        'start_odometer',
        'end_odometer',
        'distance',
        'date',
        
    ];

    // ✅ THIS IS THE MISSING PART
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
    
    //
    protected static function booted()
{
    static::saving(function ($trip) {
        $trip->distance = $trip->end_odometer - $trip->start_odometer;
    });
}
}
