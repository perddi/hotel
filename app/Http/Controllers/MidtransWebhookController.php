<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use Midtrans\Notification;
use Midtrans\Config;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Konfigurasi midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');

        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $paymentType = $notification->payment_type;
            $orderId = $notification->order_id;
            $fraudStatus = $notification->fraud_status;

            // Log untuk keperluan debug
            Log::info("Midtrans Webhook: Order ID $orderId, Status $transactionStatus");

            // Cari payment terkait berdasarkan prefix orderId
            $payment = null;
            if (str_starts_with($orderId, 'BKG-')) {
                $booking = Booking::where('booking_code', $orderId)->first();
                if ($booking) {
                    $payment = Payment::where('booking_id', $booking->id)->first();
                }
            } elseif (str_starts_with($orderId, 'DINE-')) {
                $restaurantOrder = \App\Models\RestaurantOrder::where('order_code', $orderId)->first();
                if ($restaurantOrder) {
                    $payment = Payment::where('restaurant_order_id', $restaurantOrder->id)->first();
                }
            }

            if (!$payment) {
                return response()->json(['message' => 'Payment not found for order: ' . $orderId], 404);
            }

            if ($transactionStatus == 'capture') {
                if ($paymentType == 'credit_card') {
                    if ($fraudStatus == 'challenge') {
                        // TODO set payment status in merchant's database to 'Challenge by FDS'
                        $payment->update(['payment_status' => 'pending']);
                    } else {
                        // TODO set payment status in merchant's database to 'Success'
                        $payment->update(['payment_status' => 'paid']);
                    }
                }
            } else if ($transactionStatus == 'settlement') {
                // TODO set payment status in merchant's database to 'Settlement'
                $payment->update(['payment_status' => 'paid']);
            } else if ($transactionStatus == 'pending') {
                // TODO set payment status in merchant's database to 'Pending'
                $payment->update(['payment_status' => 'pending']);
            } else if ($transactionStatus == 'deny') {
                // TODO set payment status in merchant's database to 'Denied'
                $payment->update(['payment_status' => 'failed']);
            } else if ($transactionStatus == 'expire') {
                // TODO set payment status in merchant's database to 'expire'
                $payment->update(['payment_status' => 'failed']);
            } else if ($transactionStatus == 'cancel') {
                // TODO set payment status in merchant's database to 'Denied'
                $payment->update(['payment_status' => 'failed']);
            }

            // Update status pesanan dan booking jika sudah dibayar
            if ($payment->payment_status === 'paid') {
                if ($payment->booking_id) {
                    $booking = Booking::find($payment->booking_id);
                    if ($booking && $booking->status === 'pending') {
                        $booking->update(['status' => 'confirmed']);
                    }
                }

                if ($payment->restaurant_order_id) {
                    $restaurantOrder = \App\Models\RestaurantOrder::find($payment->restaurant_order_id);
                    if ($restaurantOrder) {
                        $restaurantOrder->update(['status' => 'paid']);
                    }
                }
            }

            return response()->json(['message' => 'Webhook Handled']);
        } catch (\Exception $e) {
            Log::error("Midtrans Webhook Error: " . $e->getMessage());
            return response()->json(['message' => 'Error handling webhook', 'error' => $e->getMessage()], 500);
        }
    }
}
