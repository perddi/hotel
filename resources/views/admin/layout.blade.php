<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen flex">
        <aside class="w-72 bg-slate-950 text-slate-100 shadow-xl">
            <div class="p-6 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-3xl bg-gradient-to-br from-cyan-500 to-sky-500 flex items-center justify-center text-2xl font-bold">A</div>
                    <div>
                        <h1 class="text-2xl font-semibold">Ayo Admin</h1>
                        <p class="text-sm text-slate-400">Kelola semua operasi Ayo Hotel</p>
                    </div>
                </div>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Dashboard</a>
                <a href="{{ route('admin.guests.index') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Guests</a>
                <a href="{{ route('admin.room-types.index') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Room Types</a>
                <a href="{{ route('admin.rooms.index') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Rooms</a>
                <a href="{{ route('admin.bookings.index') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Bookings</a>
                <a href="{{ route('admin.payments.index') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Payments</a>
                <a href="{{ route('admin.restaurant-menus.index') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Restaurant Menus</a>
                <a href="{{ route('admin.restaurant-orders.index') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Restaurant Orders</a>
                <a href="{{ route('admin.restaurant-order-details.index') }}" class="block rounded-2xl px-4 py-3 text-slate-100 hover:bg-slate-800 transition">Order Details</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>