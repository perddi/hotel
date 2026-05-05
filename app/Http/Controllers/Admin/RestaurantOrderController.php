<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantOrder;
use Illuminate\Http\Request;

class RestaurantOrderController extends Controller
{
    public function index()
    {
        $orders = RestaurantOrder::with(['guest', 'orderDetails.menu'])->orderBy('created_at', 'desc')->get();
        return view('admin.restaurant_orders.index', compact('orders'));
    }

    public function update(Request $request, RestaurantOrder $restaurantOrder)
    {
        $request->validate([
            'status' => 'required|in:ordered,paid',
        ]);

        $restaurantOrder->update(['status' => $request->status]);

        return redirect()->route('admin.restaurant-orders.index')->with('success', 'Status pesanan restoran berhasil diperbarui.');
    }
}
