<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrder extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'guest_id',
        'delivery_type',
        'room_number',
        'total_price',
        'status',
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(RestaurantOrderDetail::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
