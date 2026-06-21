<?php

namespace App\Http\Controllers;

use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RestaurantBookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:restaurant_menus,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,transfer,credit_card,e_wallet',
        ]);

        $menu = RestaurantMenu::findOrFail($request->menu_id);
        $totalPrice = $menu->price * $request->quantity;
        $orderCode = 'DINE-' . strtoupper(Str::random(6));

        $order = RestaurantOrder::create([
            'user_id' => auth()->id(),
            'order_code' => $orderCode,
            'delivery_type' => 'dine_in',
            'total_price' => $totalPrice,
            'status' => 'ordered',
        ]);

        RestaurantOrderDetail::create([
            'restaurant_order_id' => $order->id,
            'restaurant_menu_id' => $menu->id,
            'quantity' => $request->quantity,
            'price' => $menu->price,
        ]);

        Payment::create([
            'restaurant_order_id' => $order->id,
            'amount' => $totalPrice,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
        ]);

        if ($request->payment_method === 'cash') {
            return back()->with('success_order', 'Pesanan berhasil dibuat! Kode Pesanan Anda: ' . $orderCode . '. Silakan bayar di kasir.');
        }

        return redirect()->route('restaurant.payment', $orderCode);
    }

    public function showPayment($orderCode)
    {
        $orderQuery = RestaurantOrder::query();
        if (auth()->check()) {
            $orderQuery->where('user_id', auth()->id());
        } else {
            $orderQuery->whereNull('user_id');
        }

        $order = $orderQuery->with(['orderDetails.menu', 'user', 'payments'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        // Konfigurasi Midtrans
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->user ? $order->user->name : 'Tamu Restoran',
                'email' => $order->user ? $order->user->email : 'tamu@cendanaresort.com',
                'phone' => ($order->user && $order->user->phone) ? $order->user->phone : '08123456789',
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            return view('client.restaurant_payment', compact('order', 'snapToken'));
        } catch (\Exception $e) {
            return redirect()->route('landing')->with('error', 'Gagal memproses pembayaran pesanan: ' . $e->getMessage());
        }
    }

    public function showReceipt($orderCode)
    {
        $orderQuery = RestaurantOrder::query();
        if (auth()->check()) {
            $orderQuery->where('user_id', auth()->id());
        } else {
            $orderQuery->whereNull('user_id');
        }

        $order = $orderQuery->with(['orderDetails.menu', 'user'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        return view('client.restaurant_receipt', compact('order'));
    }

    public function downloadReceiptPdf($orderCode)
    {
        $orderQuery = RestaurantOrder::query();
        if (auth()->check()) {
            $orderQuery->where('user_id', auth()->id());
        } else {
            $orderQuery->whereNull('user_id');
        }

        $order = $orderQuery->with(['orderDetails.menu', 'user'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('client.pdf.restaurant_receipt', compact('order'));
        return $pdf->download('Struk_Pesanan_'.$orderCode.'.pdf');
    }
}
