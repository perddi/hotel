<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\RestaurantOrder;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['booking', 'restaurantOrder'])->orderBy('payment_date', 'desc')->paginate(12);
        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        $bookings = Booking::orderBy('check_in')->get();
        $orders = RestaurantOrder::orderBy('order_date')->get();
        return view('admin.payments.create', compact('bookings', 'orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_id' => 'nullable|exists:bookings,id',
            'restaurant_order_id' => 'nullable|exists:restaurant_orders,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer,credit_card,ewallet',
            'payment_date' => 'required|date',
        ]);

        Payment::create($data);
        return redirect()->route('admin.payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $bookings = Booking::orderBy('check_in')->get();
        $orders = RestaurantOrder::orderBy('order_date')->get();
        return view('admin.payments.edit', compact('payment', 'bookings', 'orders'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'booking_id' => 'nullable|exists:bookings,id',
            'restaurant_order_id' => 'nullable|exists:restaurant_orders,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer,credit_card,ewallet',
            'payment_date' => 'required|date',
        ]);

        $payment->update($data);
        return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted successfully.');
    }
}
