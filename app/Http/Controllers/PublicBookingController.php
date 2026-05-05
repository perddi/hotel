<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\RestaurantReservation;

class PublicBookingController extends Controller
{
    public function create()
    {
        // Get all room types and their available rooms
        $roomTypes = RoomType::with(['rooms' => function($query) {
            $query->where('status', 'available');
        }])->get();
        
        return view('booking', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            // Guest data
            'name' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'identity_number' => 'required|string|max:20',
            'address' => 'required|string',
            // Booking data
            'room_type_id' => 'required|exists:room_types,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            // Payment
            'payment_method' => 'required|in:cash,transfer,credit_card,e_wallet',
            // Package Type
            'package_type' => 'required|in:room_only,include_breakfast,full_board',
            'guests_count' => 'required|integer|min:1',
        ]);

        // 1. Check if selected room is still available
        $availableRoom = Room::where('id', $request->room_id)
            ->where('status', 'available')
            ->first();

        if (!$availableRoom) {
            return back()->with('error', 'Mohon maaf, kamar yang Anda pilih sudah tidak tersedia.')->withInput();
        }

        // 2. Find or create guest
        $guest = Guest::where('email', $request->email)->first();
        if (!$guest) {
            $guest = Guest::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'identity_number' => $request->identity_number,
                'address' => $request->address,
                'password' => Hash::make(Str::random(12)), // Random pass since it's a public form
            ]);
        } else {
            // Update guest info if they exist but data might be different
            $guest->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'identity_number' => $request->identity_number,
                'address' => $request->address,
            ]);
        }

        // 3. Calculate price
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $days = $checkIn->diffInDays($checkOut);
        
        $roomType = RoomType::find($request->room_type_id);
        $totalPrice = $days * $roomType->price;

        // Calculate package additions per person per night
        if ($request->package_type === 'include_breakfast') {
            $totalPrice += (50000 * $days * $request->guests_count); // 50k per pax per night
        } elseif ($request->package_type === 'full_board') {
            $totalPrice += (150000 * $days * $request->guests_count); // 150k per pax per night
        }

        // 4. Create booking
        $booking = Booking::create([
            'guest_id' => $guest->id,
            'user_id' => auth()->id(), // Simpan ID user yang sedang login
            'room_id' => $availableRoom->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_price' => $totalPrice,
            'package_type' => $request->package_type,
            'guests_count' => $request->guests_count,
            'status' => 'pending',
            'booking_code' => 'BKG-' . strtoupper(Str::random(6)),
        ]);

        // 5. Create payment record
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $totalPrice,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
        ]);

        // 6. Update room status to occupied
        $availableRoom->update(['status' => 'occupied']);

        if ($request->payment_method === 'cash') {
            return redirect()->route('landing')->with('success', 'Pemesanan Anda berhasil dibuat! Menunggu konfirmasi admin.');
        }

        return redirect()->route('booking.payment', $booking->booking_code);
    }

    public function showPayment($bookingCode)
    {
        $booking = Booking::with(['room.roomType', 'guest', 'user', 'payments'])
            ->where('booking_code', $bookingCode)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $payment = $booking->payments->first();

        if ($payment && $payment->payment_status === 'paid') {
            return redirect()->route('booking.receipt', $bookingCode)->with('success', 'Pembayaran sudah lunas.');
        }

        // Jika metode pembayaran adalah cash, tidak perlu midtrans
        if ($payment && $payment->payment_method === 'cash') {
            return redirect()->route('booking.receipt', $bookingCode)->with('success', 'Silakan lakukan pembayaran tunai di resepsionis.');
        }

        // Konfigurasi Midtrans
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

        $params = [
            'transaction_details' => [
                'order_id' => $booking->booking_code,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => $booking->guest->name,
                'email' => $booking->guest->email,
                'phone' => $booking->guest->phone,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            return view('client.payment', compact('booking', 'snapToken'));
        } catch (\Exception $e) {
            return redirect()->route('landing')->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function showReceipt($bookingCode)
    {
        $booking = Booking::with(['room.roomType', 'guest', 'user', 'payments'])
            ->where('booking_code', $bookingCode)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('client.booking_receipt', compact('booking'));
    }

    public function downloadReceiptPdf($bookingCode)
    {
        $booking = Booking::with(['room.roomType', 'guest', 'user', 'payments'])
            ->where('booking_code', $bookingCode)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('client.pdf.booking_receipt', compact('booking'));
        return $pdf->download('Struk_Booking_'.$bookingCode.'.pdf');
    }

    public function storeRestaurantReservation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'phone' => 'required|string|max:15',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|date_format:H:i',
            'guests_count' => 'required|integer|min:1',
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

        return redirect()->route('landing')->with('success', 'Reservasi restoran berhasil dibuat! Kode Reservasi Anda: ' . $reservation->reservation_code);
    }

    public function showRestaurantReservationReceipt($reservationCode)
    {
        $reservation = RestaurantReservation::with(['user'])
            ->where('reservation_code', $reservationCode)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('client.restaurant_reservation_receipt', compact('reservation'));
    }

    public function downloadRestaurantReservationReceiptPdf($reservationCode)
    {
        $reservation = RestaurantReservation::with(['user'])
            ->where('reservation_code', $reservationCode)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('client.pdf.restaurant_reservation_receipt', compact('reservation'));
        return $pdf->download('Struk_Reservasi_'.$reservationCode.'.pdf');
    }
}
