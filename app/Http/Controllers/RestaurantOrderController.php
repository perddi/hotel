<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\RestaurantOrder;
use Illuminate\Http\Request;

class RestaurantOrderController extends Controller
{
    public function index()
    {
        $orders = RestaurantOrder::with('guest')->orderBy('order_date', 'desc')->paginate(12);
        return view('admin.restaurant-orders.index', compact('orders'));
    }

    public function create()
    {
        $guests = Guest::orderBy('full_name')->get();
        return view('admin.restaurant-orders.create', compact('guests'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'order_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        RestaurantOrder::create($data);
        return redirect()->route('admin.restaurant-orders.index')->with('success', 'Restaurant order created successfully.');
    }

    public function show(RestaurantOrder $restaurantOrder)
    {
        return view('admin.restaurant-orders.show', compact('restaurantOrder'));
    }

    public function edit(RestaurantOrder $restaurantOrder)
    {
        $guests = Guest::orderBy('full_name')->get();
        return view('admin.restaurant-orders.edit', compact('restaurantOrder', 'guests'));
    }

    public function update(Request $request, RestaurantOrder $restaurantOrder)
    {
        $data = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'order_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        $restaurantOrder->update($data);
        return redirect()->route('admin.restaurant-orders.index')->with('success', 'Restaurant order updated successfully.');
    }

    public function destroy(RestaurantOrder $restaurantOrder)
    {
        $restaurantOrder->delete();
        return redirect()->route('admin.restaurant-orders.index')->with('success', 'Restaurant order deleted successfully.');estaurantOrder->delete();
        return redirect()->route('admin.restaurant-orders.index')->with('success', 'Restaurant order deleted successfully.');
    }
}
