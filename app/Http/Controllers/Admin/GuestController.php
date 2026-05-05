<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::all();
        return view('admin.guests.index', compact('guests'));
    }

    public function create()
    {
        return view('admin.guests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:guests',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:15',
            'identity_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'photo_url' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        
        Guest::create($data);
        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function edit(Guest $guest)
    {
        return view('admin.guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:guests,email,' . $guest->id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:15',
            'identity_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'photo_url' => 'nullable|string|max:255',
        ]);

        $data = $request->except('password');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $guest->update($data);
        return redirect()->route('admin.guests.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();
        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil dihapus.');
    }
}
