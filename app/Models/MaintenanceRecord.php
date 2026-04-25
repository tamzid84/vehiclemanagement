<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    protected $fillable = [
        'vehicle_id',
        'maintenance_type',
        'service_date',
        'next_service_date',
        'description',
        'cost',
        'odometer',
        'vendor_name',
        'workshop_name',
        'status',
        'invoice_no',
        'attachments',
    ];

    protected $casts = [
        'attachments' => 'array',
        'service_date' => 'date',
        'next_service_date' => 'date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
