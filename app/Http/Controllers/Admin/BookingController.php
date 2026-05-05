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

        $booking = Booking::create([
            'guest_id' => $request->guest_id,
            'room_id' => $request->room_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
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
        $rooms = Room::all();
        return view('admin.bookings.edit', compact('booking', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
        ]);

        // If checking in, make sure room is occupied
        if ($request->status === 'checked_in') {
            $booking->room->update(['status' => 'occupied']);
        } elseif ($request->status === 'checked_out') {
            $booking->room->update(['status' => 'available']);
        }

        // Jika admin mengkonfirmasi pesanan dan belum ada kode booking
        if ($request->status === 'confirmed' && empty($booking->booking_code)) {
            $booking->booking_code = 'BKG-' . strtoupper(\Illuminate\Support\Str::random(6));
        }

        $booking->update(['status' => $request->status]);

        return redirect()->route('admin.bookings.index')->with('success', 'Status pemesanan berhasil diperbarui.');
    }
}
