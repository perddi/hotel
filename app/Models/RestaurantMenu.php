<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantMenu extends Model
{
    protected $fillable = [
        'name',
        'meal_time',
        'item_type',
        'description',
        'price',
        'foto_url',
    ];

    public function orderDetails()
    {
        return $this->hasMany(RestaurantOrderDetail::class);
    }
}
