<?php

namespace App\Http\Controllers;

use App\Models\RestaurantMenu;
use App\Models\RestaurantReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RestaurantController extends Controller
{
    public function index()
    {
        $menus = RestaurantMenu::all();
        return view('restaurant.index', compact('menus'));
    }

    public function check(Request $request)
    {
        $request->validate([
            'reservation_code' => 'required|string',
        ]);

        $reservation = RestaurantReservation::where('reservation_code', trim($request->reservation_code))->first();

        if (!$reservation) {
            return redirect()->route('restaurant.index')->with('error', 'Kode reservasi tidak ditemukan. Silakan periksa kembali.');
        }

        return redirect()->route('restaurant.reservation.receipt', $reservation->reservation_code);
    }

    public function showReserveForm()
    {
        return redirect()->route('book', ['tab' => 'restaurant']);
    }

    public function storeReservation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'phone' => 'required|string|max:15',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'guests_count' => 'required|integer|min:1|max:30',
            'note' => 'nullable|string|max:500',
        ]);

        $reservation = RestaurantReservation::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'reservation_date' => $request->reservation_date,
            'reservation_time' => $request->reservation_time,
            'guests_count' => $request->guests_count,
            'note' => $request->note,
            'status' => 'pending',
            'reservation_code' => 'RSV-' . strtoupper(Str::random(6)),
        ]);

        return redirect()->route('restaurant.reservation.receipt', $reservation->reservation_code)
            ->with('success', 'Reservasi meja Anda berhasil diajukan! Harap catat kode reservasi Anda.');
    }

    public function showReceipt($reservationCode)
    {
        $reservation = RestaurantReservation::where('reservation_code', $reservationCode)->firstOrFail();

        // If it belongs to a user and user is logged in, ensure they own it (optional safety, let's keep it accessible if they have the direct link/code)
        return view('restaurant.receipt', compact('reservation'));
    }

    public function history()
    {
        $reservations = RestaurantReservation::where('user_id', auth()->id())
            ->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'desc')
            ->get();

        return view('restaurant.history', compact('reservations'));
    }

    public function cancelReservation($reservationCode)
    {
        $reservation = RestaurantReservation::where('reservation_code', $reservationCode)->firstOrFail();
        
        if (in_array($reservation->status, ['cancelled', 'completed'])) {
            return redirect()->back()->with('error', 'Reservasi ini tidak dapat dibatalkan.');
        }

        $reservation->status = 'cancelled';
        $reservation->save();

        return redirect()->back()->with('success', 'Reservasi berhasil dibatalkan.');
    }

    public function rescheduleReservation(Request $request, $reservationCode)
    {
        $request->validate([
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
        ]);

        $reservation = RestaurantReservation::where('reservation_code', $reservationCode)->firstOrFail();
        
        if (in_array($reservation->status, ['cancelled', 'completed'])) {
            return redirect()->back()->with('error', 'Reservasi ini tidak dapat diubah jadwalnya.');
        }

        $reservation->reservation_date = $request->reservation_date;
        $reservation->reservation_time = $request->reservation_time;
        $reservation->status = 'pending';
        $reservation->save();

        return redirect()->back()->with('success', 'Jadwal reservasi berhasil diubah. Harap tunggu konfirmasi staf kami kembali.');
    }
}
