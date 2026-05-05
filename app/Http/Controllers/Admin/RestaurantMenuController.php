<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantMenu;
use Illuminate\Http\Request;

class RestaurantMenuController extends Controller
{
    public function index()
    {
        $menus = RestaurantMenu::all();
        return view('admin.restaurant_menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.restaurant_menus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'meal_time' => 'required|string|max:50',
            'item_type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'foto_url' => 'nullable|string|max:255',
        ]);

        RestaurantMenu::create($request->all());
        return redirect()->route('admin.restaurant-menus.index')->with('success', 'Menu restoran berhasil ditambahkan.');
    }

    public function edit(RestaurantMenu $restaurantMenu)
    {
        return view('admin.restaurant_menus.edit', compact('restaurantMenu'));
    }

    public function update(Request $request, RestaurantMenu $restaurantMenu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'meal_time' => 'required|string|max:50',
            'item_type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'foto_url' => 'nullable|string|max:255',
        ]);

        $restaurantMenu->update($request->all());
        return redirect()->route('admin.restaurant-menus.index')->with('success', 'Menu restoran berhasil diperbarui.');
    }

    public function destroy(RestaurantMenu $restaurantMenu)
    {
        $restaurantMenu->delete();
        return redirect()->route('admin.restaurant-menus.index')->with('success', 'Menu restoran berhasil dihapus.');
    }
}
