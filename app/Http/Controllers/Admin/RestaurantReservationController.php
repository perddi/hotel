<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantReservation;
use Illuminate\Http\Request;

class RestaurantReservationController extends Controller
{
    public function index()
    {
        $reservations = RestaurantReservation::with(['user'])->orderBy('created_at', 'desc')->get();
        return view('admin.restaurant_reservations.index', compact('reservations'));
    }

    public function update(Request $request, RestaurantReservation $restaurantReservation)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $dataToUpdate = ['status' => $request->status];

        if (in_array($request->status, ['confirmed', 'completed']) && is_null($restaurantReservation->reservation_code)) {
            $dataToUpdate['reservation_code'] = 'RSV-' . strtoupper(\Illuminate\Support\Str::random(6));
        }

        $restaurantReservation->update($dataToUpdate);

        return redirect()->route('admin.restaurant-reservations.index')->with('success', 'Status reservasi restoran berhasil diperbarui.');
    }
}
