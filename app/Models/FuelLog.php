<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelLog extends Model
{
    //
    protected static function booted()
{
    static::saving(function ($fuel) {
        $fuel->total_cost = $fuel->liters * $fuel->price_per_liter;
    });
}
public function fuelLogs()
{
    return $this->hasMany(FuelLog::class);
}
public function vehicle()
{
    return $this->belongsTo(Vehicle::class);
}

}

