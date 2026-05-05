<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBookings = Booking::count();
        $totalRevenue = Payment::sum('amount');
        $totalGuests = Guest::count();
        $roomOccupancy = Room::where('status', 'occupied')->count();
        $recentTransactions = Payment::latest()->take(5)->get();

        $guests = Guest::count();
        $rooms = Room::count();
        $bookings = Booking::count();
        $orders = RestaurantOrder::count();
        $payments = Payment::count();
        $menus = RestaurantMenu::count();
        $roomTypes = RoomType::count();

        return view('admin.dashboard', compact(
            'totalBookings', 'totalRevenue', 'totalGuests', 'roomOccupancy', 'recentTransactions',
            'guests', 'rooms', 'bookings', 'orders', 'payments', 'menus', 'roomTypes'
        ));
    }
}
