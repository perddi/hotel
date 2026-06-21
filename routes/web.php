<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('client.only')->group(function () {
    Route::get('/', function () {
        $roomTypes = \App\Models\RoomType::all();
        $restaurantMenus = \App\Models\RestaurantMenu::all();
        
        $allNotifications = collect();
        if (auth()->check()) {
            $bookings = \App\Models\Booking::with(['room.roomType'])
                ->where('user_id', auth()->id())
                ->get();
            $restaurantOrders = \App\Models\RestaurantOrder::with(['orderDetails.menu'])
                ->where('user_id', auth()->id())
                ->get();
            $restaurantReservations = \App\Models\RestaurantReservation::where('user_id', auth()->id())->get();
            
            $allNotifications = $bookings->concat($restaurantOrders)->concat($restaurantReservations)->sortByDesc('created_at')->values();
        }

        return view('landing', compact('roomTypes', 'restaurantMenus', 'allNotifications'));
    })->name('landing');

    // Public/Guest Booking, Ordering, Payment, Receipt and Cart Routes (no login required)
    Route::get('/booking', [App\Http\Controllers\PublicBookingController::class, 'create'])->name('book');
    Route::post('/booking', [App\Http\Controllers\PublicBookingController::class, 'store'])->name('book.store');
    Route::post('/booking/restaurant', [App\Http\Controllers\PublicBookingController::class, 'storeRestaurantReservation'])->name('book.restaurant.store');
    Route::get('/booking/payment/{bookingCode}', [App\Http\Controllers\PublicBookingController::class, 'showPayment'])->name('booking.payment');
    Route::get('/booking/receipt/{bookingCode}', [App\Http\Controllers\PublicBookingController::class, 'showReceipt'])->name('booking.receipt');
    Route::get('/booking/receipt/{bookingCode}/pdf', [App\Http\Controllers\PublicBookingController::class, 'downloadReceiptPdf'])->name('booking.receipt.pdf');
    Route::get('/booking/restaurant/receipt/{reservationCode}', [App\Http\Controllers\PublicBookingController::class, 'showRestaurantReservationReceipt'])->name('booking.restaurant.receipt');
    Route::get('/booking/restaurant/receipt/{reservationCode}/pdf', [App\Http\Controllers\PublicBookingController::class, 'downloadRestaurantReservationReceiptPdf'])->name('booking.restaurant.receipt.pdf');

    // API Available Rooms
    Route::get('/api/available-rooms', [App\Http\Controllers\PublicBookingController::class, 'getAvailableRooms'])->name('api.available-rooms');

    // Dedicated Restaurant Page and Table Reservation Routes
    Route::get('/restaurant', [App\Http\Controllers\RestaurantController::class, 'index'])->name('restaurant.index');
    Route::post('/restaurant/check', [App\Http\Controllers\RestaurantController::class, 'check'])->name('restaurant.check');
    Route::get('/restaurant/reserve', [App\Http\Controllers\RestaurantController::class, 'showReserveForm'])->name('restaurant.reserve');
    Route::post('/restaurant/reserve', [App\Http\Controllers\RestaurantController::class, 'storeReservation'])->name('restaurant.reserve.store');
    Route::get('/restaurant/reservation/receipt/{reservationCode}', [App\Http\Controllers\RestaurantController::class, 'showReceipt'])->name('restaurant.reservation.receipt');
    Route::get('/restaurant/history', [App\Http\Controllers\RestaurantController::class, 'history'])->name('restaurant.history')->middleware('auth');
    Route::post('/restaurant/reservation/cancel/{reservationCode}', [App\Http\Controllers\RestaurantController::class, 'cancelReservation'])->name('restaurant.reservation.cancel');
    Route::post('/restaurant/reservation/reschedule/{reservationCode}', [App\Http\Controllers\RestaurantController::class, 'rescheduleReservation'])->name('restaurant.reservation.reschedule');

    Route::post('/restaurant/order', [\App\Http\Controllers\RestaurantBookingController::class, 'store'])->name('restaurant.order');
    Route::get('/restaurant/receipt/{orderCode}', [\App\Http\Controllers\RestaurantBookingController::class, 'showReceipt'])->name('restaurant.receipt');
    Route::get('/restaurant/receipt/{orderCode}/pdf', [\App\Http\Controllers\RestaurantBookingController::class, 'downloadReceiptPdf'])->name('restaurant.receipt.pdf');
    Route::get('/restaurant/payment/{orderCode}', [\App\Http\Controllers\RestaurantBookingController::class, 'showPayment'])->name('restaurant.payment');

    // Cart Routes
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add-room', [App\Http\Controllers\CartController::class, 'addRoom'])->name('cart.addRoom');
    Route::post('/cart/add-food', [App\Http\Controllers\CartController::class, 'addFood'])->name('cart.addFood');
    Route::post('/cart/remove/{type}/{key}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/checkout', [App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');

    Route::middleware('auth')->group(function () {
        Route::get('/notifications', [\App\Http\Controllers\ClientNotificationController::class, 'index'])->name('client.notifications');

        Route::get('/dashboard', function () {
            // Karena admin sudah dicegah masuk ke rute ini via client.only, jika sampai sini berarti user biasa
            return redirect()->route('landing');
        })->name('dashboard');
        
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

Route::middleware(['auth', 'role:admin,staff,kasir'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('bookings', BookingController::class);
    Route::resource('payments', App\Http\Controllers\Admin\PaymentController::class)->only(['index', 'update']);
    Route::resource('restaurant-orders', App\Http\Controllers\Admin\RestaurantOrderController::class)->only(['index', 'update']);
    Route::resource('restaurant-reservations', App\Http\Controllers\Admin\RestaurantReservationController::class)->only(['index', 'update']);
});

Route::middleware(['auth', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('rooms', RoomController::class);
    Route::resource('room-types', App\Http\Controllers\Admin\RoomTypeController::class);
    Route::resource('guests', App\Http\Controllers\Admin\GuestController::class);
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::resource('restaurant-menus', App\Http\Controllers\Admin\RestaurantMenuController::class);
});

Route::post('/midtrans/webhook', [App\Http\Controllers\MidtransWebhookController::class, 'handle'])->name('midtrans.webhook');

require __DIR__.'/auth.php';

Route::get('/test-midtrans-env', function() {
    return 'Server Key in config: ' . config('midtrans.server_key') . '<br>' .
           'Is Production: ' . (config('midtrans.is_production') ? 'true' : 'false') . '<br>' .
           'Env var: ' . env('MIDTRANS_SERVER_KEY');
});
