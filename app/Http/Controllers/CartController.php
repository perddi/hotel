<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CartController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::all();
        $cartRoom = session('cart.room');
        $cartFoods = session('cart.foods', []);

        $roomPrice = $cartRoom ? $cartRoom['total_price'] : 0;
        $foodsPrice = 0;
        foreach ($cartFoods as $item) {
            $foodsPrice += $item['price'] * $item['quantity'];
        }

        $totalPrice = $roomPrice + $foodsPrice;

        return view('cart', compact('cartRoom', 'cartFoods', 'totalPrice', 'roomTypes'));
    }

    public function addRoom(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'check_in_time' => 'required',
            'check_out_time' => 'required',
            'package_type' => 'required|in:room_only,include_breakfast,full_board',
            'guests_count' => 'required|integer|min:1|max:5',
            'extra_beds' => 'nullable|integer|min:0|max:1',
            'extra_pillows' => 'nullable|integer|min:0|max:2',
            'extra_bolsters' => 'nullable|integer|min:0|max:2',
        ]);

        // Check room availability dynamically for the selected dates
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);

        $isBooked = \App\Models\Booking::where('room_id', $request->room_id)
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut)
                      ->where('check_out', '>', $checkIn);
            })
            ->exists();

        $room = Room::where('id', $request->room_id)
            ->where('status', '!=', 'maintenance')
            ->first();

        if (!$room || $isBooked) {
            return back()->with('error', 'Kamar yang Anda pilih sudah tidak tersedia untuk tanggal tersebut.')->withInput();
        }

        // Calculate price
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $days = $checkIn->diffInDays($checkOut);
        
        $roomType = RoomType::find($request->room_type_id);
        $totalPrice = $days * $roomType->price;

        if ($request->package_type === 'include_breakfast') {
            $totalPrice += (50000 * $days * $request->guests_count);
        } elseif ($request->package_type === 'full_board') {
            $totalPrice += (150000 * $days * $request->guests_count);
        }

        // Tambahan kasur (100k/malam), bantal (25k/malam), guling (25k/malam)
        $totalPrice += (100000 * $days * ($request->extra_beds ?? 0));
        $totalPrice += (25000 * $days * ($request->extra_pillows ?? 0));
        $totalPrice += (25000 * $days * ($request->extra_bolsters ?? 0));

        session()->put('cart.room', [
            'room_type_id' => $request->room_type_id,
            'room_type_name' => $roomType->name,
            'room_id' => $request->room_id,
            'room_number' => $room->room_number,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'check_in_time' => $request->check_in_time,
            'check_out_time' => $request->check_out_time,
            'package_type' => $request->package_type,
            'guests_count' => $request->guests_count,
            'extra_beds' => $request->extra_beds ?? 0,
            'extra_pillows' => $request->extra_pillows ?? 0,
            'extra_bolsters' => $request->extra_bolsters ?? 0,
            'days' => $days,
            'total_price' => $totalPrice,
        ]);

        return redirect()->route('cart.index')->with('success', 'Kamar berhasil ditambahkan ke keranjang.');
    }

    public function addFood(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:restaurant_menus,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $menu = RestaurantMenu::findOrFail($request->menu_id);

        $foods = session('cart.foods', []);

        if (isset($foods[$menu->id])) {
            $foods[$menu->id]['quantity'] += $request->quantity;
        } else {
            $foods[$menu->id] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $request->quantity,
                'foto_url' => $menu->foto_url,
            ];
        }

        session()->put('cart.foods', $foods);

        return redirect()->route('cart.index')->with('success', 'Makanan berhasil ditambahkan ke keranjang.');
    }

    public function remove($type, $key)
    {
        if ($type === 'room') {
            session()->forget('cart.room');
        } elseif ($type === 'food') {
            $foods = session('cart.foods', []);
            if (isset($foods[$key])) {
                unset($foods[$key]);
                session()->put('cart.foods', $foods);
            }
        }

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $cartRoom = session('cart.room');
        $cartFoods = session('cart.foods', []);

        if (!$cartRoom && empty($cartFoods)) {
            return back()->with('error', 'Keranjang Anda kosong.');
        }

        // Validation rules
        $rules = [
            'payment_method' => 'required|in:cash,transfer,credit_card,e_wallet',
        ];

        // Guest info is required if booking a room, or if they fill it
        if ($cartRoom) {
            $rules['name'] = 'required|string|max:50';
            $rules['email'] = 'required|email|max:255';
            $rules['phone'] = 'required|string|max:15';
            $rules['identity_number'] = 'required|string|max:20';
            $rules['address'] = 'required|string';
        } else {
            $rules['name'] = 'required|string|max:50';
            $rules['phone'] = 'required|string|max:15';
        }

        $request->validate($rules);

        DB::beginTransaction();

        try {
            // 1. Create or Find Guest
            $guest = null;
            if ($request->filled('email')) {
                $guest = Guest::where('email', $request->email)->first();
            }

            if (!$guest) {
                $guest = Guest::create([
                    'name' => $request->name,
                    'email' => $request->email ?? (Str::random(10) . '@guest.com'),
                    'phone' => $request->phone,
                    'identity_number' => $request->identity_number ?? '-',
                    'address' => $request->address ?? '-',
                    'password' => Hash::make(Str::random(12)),
                ]);
            } else {
                $guest->update([
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'identity_number' => $request->identity_number ?? $guest->identity_number,
                    'address' => $request->address ?? $guest->address,
                ]);
            }

            $booking = null;
            $restaurantOrder = null;
            $roomPrice = $cartRoom ? $cartRoom['total_price'] : 0;
            $foodsPrice = 0;
            foreach ($cartFoods as $item) {
                $foodsPrice += $item['price'] * $item['quantity'];
            }
            $totalPrice = $roomPrice + $foodsPrice;

            // 2. Process Room Booking if exists
            if ($cartRoom) {
                $checkIn = Carbon::parse($cartRoom['check_in']);
                $checkOut = Carbon::parse($cartRoom['check_out']);

                $isBooked = \App\Models\Booking::where('room_id', $cartRoom['room_id'])
                    ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                    ->where(function ($query) use ($checkIn, $checkOut) {
                        $query->where('check_in', '<', $checkOut)
                              ->where('check_out', '>', $checkIn);
                    })
                    ->exists();

                $room = Room::where('id', $cartRoom['room_id'])
                    ->where('status', '!=', 'maintenance')
                    ->first();

                if (!$room || $isBooked) {
                    DB::rollBack();
                    return back()->with('error', 'Kamar yang dipesan sudah tidak tersedia untuk tanggal tersebut. Silakan pilih kamar lain.');
                }

                $bookingCode = 'BKG-' . strtoupper(Str::random(6));

                $booking = Booking::create([
                    'guest_id' => $guest->id,
                    'user_id' => auth()->id(), // Null if guest
                    'room_id' => $room->id,
                    'check_in' => $cartRoom['check_in'],
                    'check_out' => $cartRoom['check_out'],
                    'check_in_time' => $cartRoom['check_in_time'] ?? null,
                    'check_out_time' => $cartRoom['check_out_time'] ?? null,
                    'total_price' => $roomPrice,
                    'package_type' => $cartRoom['package_type'],
                    'guests_count' => $cartRoom['guests_count'],
                    'extra_beds' => $cartRoom['extra_beds'] ?? 0,
                    'extra_pillows' => $cartRoom['extra_pillows'] ?? 0,
                    'extra_bolsters' => $cartRoom['extra_bolsters'] ?? 0,
                    'status' => 'pending',
                    'booking_code' => $bookingCode,
                ]);

                // Update room status
                $room->update(['status' => 'occupied']);
            }

            // 3. Process Food Items if exist
            if (!empty($cartFoods)) {
                $orderCode = 'DINE-' . strtoupper(Str::random(6));

                $restaurantOrder = RestaurantOrder::create([
                    'order_code' => $orderCode,
                    'user_id' => auth()->id(), // Null if guest
                    'guest_id' => $guest->id,
                    'delivery_type' => 'dine_in',
                    'total_price' => $foodsPrice,
                    'status' => 'ordered',
                ]);

                foreach ($cartFoods as $item) {
                    RestaurantOrderDetail::create([
                        'restaurant_order_id' => $restaurantOrder->id,
                        'restaurant_menu_id' => $item['menu_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);
                }
            }

            // 4. Create Payment Record(s)
            $payment = Payment::create([
                'booking_id' => $booking ? $booking->id : null,
                'restaurant_order_id' => $restaurantOrder ? $restaurantOrder->id : null,
                'amount' => $totalPrice,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
            ]);

            DB::commit();

            // Clear Cart
            session()->forget('cart');

            // Redirect based on payment method and contents
            if ($request->payment_method === 'cash') {
                $successMessage = 'Pemesanan berhasil dibuat! Silakan bayar tunai di resepsionis/kasir.';
                if ($booking) {
                    return redirect()->route('booking.receipt', $booking->booking_code)->with('success', $successMessage);
                } else {
                    return redirect()->route('restaurant.receipt', $restaurantOrder->order_code)->with('success', $successMessage);
                }
            }

            // Redirect to payment portal
            if ($booking) {
                return redirect()->route('booking.payment', $booking->booking_code);
            } else {
                return redirect()->route('restaurant.payment', $restaurantOrder->order_code);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses checkout: ' . $e->getMessage())->withInput();
        }
    }
}
