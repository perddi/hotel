<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$booking = \App\Models\Booking::latest()->first();
if ($booking) {
    echo "Booking Code: " . $booking->booking_code . "\n";
    echo "Total Price: " . $booking->total_price . "\n";
} else {
    echo "No bookings found.\n";
}
