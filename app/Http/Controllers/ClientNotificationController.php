<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class ClientNotificationController extends Controller
{
    public function index()
    {
        // Mengambil semua pesanan milik user yang sedang login
        $bookings = Booking::with(['room.roomType'])
            ->where('user_id', auth()->id())
            ->get();
            
        $restaurantOrders = \App\Models\RestaurantOrder::with(['orderDetails.menu'])
            ->where('user_id', auth()->id())
            ->get();
            
        $restaurantReservations = \App\Models\RestaurantReservation::where('user_id', auth()->id())->get();
            
        $allNotifications = $bookings->concat($restaurantOrders)->concat($restaurantReservations)->sortByDesc('created_at')->values();

        return view('client.notifications', compact('allNotifications'));
    }
}
