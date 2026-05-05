<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $totalRevenue = Booking::where('status', 'checked_out')->sum('total_price');
        $restaurantMenus = \App\Models\RestaurantMenu::all();

        return view('admin.dashboard', compact('totalRooms', 'availableRooms', 'pendingBookings', 'totalRevenue', 'restaurantMenus'));
    }
}
