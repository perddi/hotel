<?php

namespace App\Http\Controllers;

use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderDetail;
use Illuminate\Http\Request;

class RestaurantOrderDetailController extends Controller
{
    public function index()
    {
        $details = RestaurantOrderDetail::with(['restaurantOrder', 'restaurantMenu'])->orderBy('created_at', 'desc')->paginate(12);
        return view('admin.restaurant-order-details.index', compact('details'));
    }

    public function create()
    {
        $orders = RestaurantOrder::orderBy('order_date')->get();
        $menus = RestaurantMenu::orderBy('menu_name')->get();
        return view('admin.restaurant-order-details.create', compact('orders', 'menus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'restaurant_order_id' => 'required|exists:restaurant_orders,id',
            'restaurant_menu_id' => 'required|exists:restaurant_menus,id',
            'quantity' => 'required|integer|min:1',
            'subtotal' => 'required|numeric|min:0',
        ]);

        RestaurantOrderDetail::create($data);
        return redirect()->route('admin.restaurant-order-details.index')->with('success', 'Order detail created successfully.');
    }

    public function show(RestaurantOrderDetail $restaurantOrderDetail)
    {
        return view('admin.restaurant-order-details.show', compact('restaurantOrderDetail'));
    }

    public function edit(RestaurantOrderDetail $restaurantOrderDetail)
    {
        $orders = RestaurantOrder::orderBy('order_date')->get();
        $menus = RestaurantMenu::orderBy('menu_name')->get();
        return view('admin.restaurant-order-details.edit', compact('restaurantOrderDetail', 'orders', 'menus'));
    }

    public function update(Request $request, RestaurantOrderDetail $restaurantOrderDetail)
    {
        $data = $request->validate([
            'restaurant_order_id' => 'required|exists:restaurant_orders,id',
            'restaurant_menu_id' => 'required|exists:restaurant_menus,id',
            'quantity' => 'required|integer|min:1',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $restaurantOrderDetail->update($data);
        return redirect()->route('admin.restaurant-order-details.index')->with('success', 'Order detail updated successfully.');
    }

    public function destroy(RestaurantOrderDetail $restaurantOrderDetail)
    {
        $restaurantOrderDetail->delete();
        return redirect()->route('admin.restaurant-order-details.index')->with('success', 'Order detail deleted successfully.');
    }
}
