<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'license_number',
        'license_expiry_date',
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}