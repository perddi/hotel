<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'guest_id',
        'user_id',
        'room_id',
        'check_in',
        'check_out',
        'check_in_time',
        'check_out_time',
        'total_price',
        'package_type',
        'guests_count',
        'extra_beds',
        'extra_pillows',
        'extra_bolsters',
        'status',
        'booking_code',
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
