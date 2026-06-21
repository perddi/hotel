<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantReservation extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'reservation_date',
        'reservation_time',
        'guests_count',
        'note',
        'status',
        'reservation_code',
        'table_number',
        'email',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
