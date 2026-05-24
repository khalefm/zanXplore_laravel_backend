<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'trip_id',
        'booking_code',
        'booking_date',
        'adults',
        'children',
        'customer_name',
        'phone',
        'email',
        'location',
        'requests',
        'total_price',
        'status',
        'invoice_path'
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
