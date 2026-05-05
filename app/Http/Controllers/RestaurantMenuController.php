<?php

namespace App\Http\Controllers;

use App\Models\RestaurantMenu;
use Illuminate\Http\Request;

class RestaurantMenuController extends Controller
{
    public function index()
    {
        $menus = RestaurantMenu::orderBy('menu_name')->paginate(12);
        return view('admin.restaurant-menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.restaurant-menus.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|url|max:255',
        ]);

        RestaurantMenu::create($data);
        return redirect()->route('admin.restaurant-menus.index')->with('success', 'Menu created successfully.');
    }

    public function show(RestaurantMenu $restaurantMenu)
    {
        return view('admin.restaurant-menus.show', compact('restaurantMenu'));
    }

    public function edit(RestaurantMenu $restaurantMenu)
    {
        return view('admin.restaurant-menus.edit', compact('restaurantMenu'));
    }

    public function update(Request $request, RestaurantMenu $restaurantMenu)
    {
        $data = $request->validate([
            'menu_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|url|max:255',
        ]);

        $restaurantMenu->update($data);
        return redirect()->route('admin.restaurant-menus.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy(RestaurantMenu $restaurantMenu)
    {
        $restaurantMenu->delete();
        return redirect()->route('admin.restaurant-menus.index')->with('success', 'Menu deleted successfully.');
    }
}

