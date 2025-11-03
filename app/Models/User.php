<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'skills',
        'nid_number',
        'is_verified',
        'work_shift',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // A worker can have many bookings
    public function workerBookings()
    {
        return $this->hasMany(Booking::class, 'worker_id');
    }

    // A customer can have many bookings
    public function customerBookings()
    {
        return $this->hasMany(Booking::class, 'customer_id');
    }
}
