<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['booking', 'restaurantOrder'])->orderBy('created_at', 'desc')->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed',
            'note' => 'nullable|string'
        ]);

        $payment->update([
            'payment_status' => $request->payment_status,
            'note' => $request->has('note') ? $request->note : $payment->note
        ]);

        return redirect()->route('admin.payments.index')->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
