<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['guest', 'room.roomType'])->orderBy('check_in', 'desc')->paginate(12);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = Guest::orderBy('full_name')->get();
        $rooms = Room::with('roomType')->where('status', 'available')->orderBy('room_number')->get();
        return view('admin.bookings.create', compact('guests', 'rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        Booking::create($data);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking created successfully.');
    }

    public function show(Booking $booking)
    {
        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $guests = Guest::orderBy('full_name')->get();
        $rooms = Room::with('roomType')->orderBy('room_number')->get();
        return view('admin.bookings.edit', compact('booking', 'guests', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $booking->update($data);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
