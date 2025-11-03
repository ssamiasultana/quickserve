<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'worker_id',
        'service_id',
        'booking_date',
        'status',
        'customer_notes',
        'total_price',
        'payment_method',
        'is_paid',
        'rating',
        'feedback',
    ];

    // A booking belongs to one customer
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // A booking belongs to one worker
    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    // A booking belongs to one service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
