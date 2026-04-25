<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleDocument extends Model
{
    protected $fillable = [
        'vehicle_id',
        'type',
        'document_number',
        'issue_date',
        'expiry_date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}