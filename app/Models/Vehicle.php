<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    //
    protected $fillable = [
    'name',
    'registration_number',
    'type',
];

 public function fuelLogs()
    {
        return $this->hasMany(FuelLog::class);
    }
     public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function documents()
{
    return $this->hasMany(VehicleDocument::class);
}
public function driver()
{
    return $this->belongsTo(Driver::class);
}
public function maintenanceRecords()
{
    return $this->hasMany(MaintenanceRecord::class);
}

}
