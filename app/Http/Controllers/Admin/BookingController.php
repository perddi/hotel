<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['guest', 'room'])->orderBy('created_at', 'desc')->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = \App\Models\Guest::all();
        $rooms = Room::with('roomType')->where('status', 'available')->get();
        return view('admin.bookings.create', compact('guests', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'check_in_time' => 'required',
            'check_out_time' => 'required',
            'extra_beds' => 'nullable|integer|min:0|max:1',
            'extra_pillows' => 'nullable|integer|min:0|max:2',
            'extra_bolsters' => 'nullable|integer|min:0|max:2',
        ]);

        $room = Room::find($request->room_id);
        
        // Cek lagi apakah kamar masih tersedia
        if ($room->status !== 'available') {
            return back()->withErrors(['room_id' => 'Kamar ini sudah tidak tersedia.'])->withInput();
        }

        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);
        $days = $checkIn->diffInDays($checkOut);
        
        $totalPrice = $days * $room->roomType->price;

        // Tambahan kasur (100k/malam), bantal (25k/malam), guling (25k/malam)
        $totalPrice += (100000 * $days * ($request->extra_beds ?? 0));
        $totalPrice += (25000 * $days * ($request->extra_pillows ?? 0));
        $totalPrice += (25000 * $days * ($request->extra_bolsters ?? 0));

        $booking = Booking::create([
            'guest_id' => $request->guest_id,
            'room_id' => $request->room_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'check_in_time' => $request->check_in_time,
            'check_out_time' => $request->check_out_time,
            'extra_beds' => $request->extra_beds ?? 0,
            'extra_pillows' => $request->extra_pillows ?? 0,
            'extra_bolsters' => $request->extra_bolsters ?? 0,
            'total_price' => $totalPrice,
            'status' => 'confirmed', // Booking offline otomatis dikonfirmasi
        ]);

        // Ubah status kamar menjadi occupied
        $room->update(['status' => 'occupied']);

        // Buat record pembayaran (asumsi bayar cash di tempat)
        \App\Models\Payment::create([
            'booking_id' => $booking->id,
            'amount' => $totalPrice,
            'payment_method' => 'cash',
            'payment_status' => 'paid', // Asumsi sudah bayar langsung
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Pemesanan offline berhasil dibuat dan kamar telah Terisi.');
    }

    public function edit(Booking $booking)
    {
        $guests = \App\Models\Guest::all();
        $rooms = Room::all();
        return view('admin.bookings.edit', compact('booking', 'guests', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        // Support quick status update from index select list
        if ($request->has('status') && count($request->all()) <= 3) {
            $request->validate([
                'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            ]);

            $newStatus = $request->status;
            $booking->update(['status' => $newStatus]);

            if ($newStatus === 'checked_in') {
                $booking->room->update(['status' => 'occupied']);
            } elseif (in_array($newStatus, ['checked_out', 'cancelled'])) {
                $booking->room->update(['status' => 'available']);
            }

            if ($newStatus === 'confirmed' && empty($booking->booking_code)) {
                $booking->update([
                    'booking_code' => 'BKG-' . strtoupper(\Illuminate\Support\Str::random(6))
                ]);
            }

            return redirect()->route('admin.bookings.index')->with('success', 'Status pemesanan berhasil diperbarui.');
        }

        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
        ]);

        $oldRoomId = $booking->room_id;
        $newRoomId = $request->room_id;
        $newStatus = $request->status;

        // update booking
        $booking->update([
            'guest_id' => $request->guest_id,
            'room_id' => $newRoomId,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_price' => $request->total_price,
            'status' => $newStatus,
        ]);

        // Handle room status sync
        if ($oldRoomId != $newRoomId) {
            $oldRoom = Room::find($oldRoomId);
            if ($oldRoom) {
                $oldRoom->update(['status' => 'available']);
            }
        }

        $currentRoom = Room::find($newRoomId);
        if ($currentRoom) {
            if ($newStatus === 'checked_in') {
                $currentRoom->update(['status' => 'occupied']);
            } elseif (in_array($newStatus, ['checked_out', 'cancelled'])) {
                $currentRoom->update(['status' => 'available']);
            }
        }

        if ($newStatus === 'confirmed' && empty($booking->booking_code)) {
            $booking->update([
                'booking_code' => 'BKG-' . strtoupper(\Illuminate\Support\Str::random(6))
            ]);
        }

        return redirect()->route('admin.bookings.index')->with('success', 'Pemesanan berhasil diperbarui.');
    }
}
