<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi & Riwayat Pesanan - Cendana Resort</title>
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600|playfair-display:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    },
                    colors: {
                        'brand-dark': '#1e3d34',
                        'brand-light': '#458c7a',
                        'brand-gold': '#d4af37',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
    
    <!-- Navbar -->
    <nav class="bg-brand-dark px-8 py-4 flex items-center justify-between sticky top-0 z-50 shadow-md">
        <a href="{{ route('landing') }}" class="flex items-center gap-2">
            <h1 class="text-white font-serif font-bold text-2xl tracking-widest uppercase">Cendana</h1>
        </a>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('landing') }}" class="text-slate-300 hover:text-white transition-colors">Beranda</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="px-5 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors font-medium">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-6 py-12 min-h-screen">
        @if(session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mb-8 rounded-r-md shadow-sm">
                <p class="text-emerald-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-8 rounded-r-md shadow-sm">
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <div class="mb-10">
            <h2 class="text-3xl font-serif font-bold text-brand-dark mb-2">Notifikasi Pesanan Anda</h2>
            <p class="text-slate-500">Pantau status kamar yang telah Anda pesan di sini.</p>
        </div>

        <div class="space-y-6">
            @forelse($allNotifications as $notification)
                @if($notification instanceof \App\Models\Booking)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col md:flex-row items-center gap-6 hover:shadow-md transition-shadow">
                    
                    <!-- Icon/Status Indicator -->
                    <div class="flex-shrink-0">
                        @if($notification->status === 'pending')
                            <div class="w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center text-amber-500 shadow-inner">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        @elseif($notification->status === 'confirmed' || $notification->status === 'checked_in' || $notification->status === 'checked_out')
                            <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500 shadow-inner">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        @else
                            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center text-red-500 shadow-inner">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="flex-1 text-center md:text-left">
                        <h3 class="text-xl font-bold text-slate-800 mb-1">{{ $notification->room->roomType->name ?? 'Kamar Hotel' }}</h3>
                        <p class="text-sm text-slate-600 mb-3">
                            <span class="font-medium text-brand-dark">Lantai {{ $notification->room->floor ?? '-' }}, Nomor {{ $notification->room->number ?? $notification->room->room_number ?? '-' }}</span> 
                            &bull; {{ \Carbon\Carbon::parse($notification->check_in)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($notification->check_out)->format('d M Y') }}
                        </p>
                        
                        <!-- Status Badge -->
                        <div>
                            @if($notification->status === 'pending')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2 animate-pulse"></span>
                                    Menunggu Konfirmasi Admin
                                </span>
                            @elseif($notification->status === 'confirmed' || $notification->status === 'checked_in' || $notification->status === 'checked_out')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200 mb-1">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Sukses Booking
                                </span>
                                <p class="text-xs text-emerald-600 font-medium mt-1">Pesanan kamar hotel Anda sudah berhasil dikonfirmasi oleh admin.</p>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-200">
                                    Dibatalkan
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Booking Code Section (Only if Confirmed) -->
                    @if(($notification->status === 'confirmed' || $notification->status === 'checked_in' || $notification->status === 'checked_out') && $notification->booking_code)
                        <div class="bg-brand-accent/50 border border-brand-light/20 p-4 rounded-xl text-center min-w-[200px]">
                            <p class="text-xs font-bold text-brand-dark uppercase tracking-wider mb-1">Kode Booking</p>
                            <div class="text-2xl font-mono font-bold text-brand-light tracking-widest bg-white py-2 rounded shadow-inner mb-2 select-all">
                                {{ $notification->booking_code }}
                            </div>
                            <a href="{{ route('booking.receipt', $notification->booking_code) }}" class="inline-block mt-1 text-xs font-semibold text-brand-light hover:text-brand-dark transition-colors">
                                Lihat Struk &rarr;
                            </a>
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl text-center min-w-[200px] flex items-center justify-center opacity-70">
                            <p class="text-xs text-slate-400 italic">Kode Booking akan muncul setelah dikonfirmasi.</p>
                        </div>
                    @endif

                </div>
                @elseif($notification instanceof \App\Models\RestaurantOrder)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col md:flex-row items-center gap-6 hover:shadow-md transition-shadow">
                        <!-- Icon -->
                        <div class="flex-shrink-0">
                            <div class="w-16 h-16 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 shadow-inner">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                        </div>

                        <!-- Details -->
                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-xl font-bold text-slate-800 mb-1">Pesanan Restoran</h3>
                            <p class="text-sm text-slate-600 mb-3">
                                <span class="font-medium text-brand-dark">
                                    {{ $notification->orderDetails->first()->menu->name ?? 'Item' }}
                                    @if($notification->orderDetails->count() > 1)
                                        (+{{ $notification->orderDetails->count() - 1 }} item lainnya)
                                    @endif
                                </span> 
                                &bull; {{ \Carbon\Carbon::parse($notification->created_at)->format('d M Y, H:i') }}
                            </p>
                            
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Berhasil Dipesan
                                </span>
                            </div>
                        </div>

                        <!-- Code Section -->
                        <div class="bg-orange-50 border border-orange-200/50 p-4 rounded-xl text-center min-w-[200px]">
                            <p class="text-xs font-bold text-orange-800 uppercase tracking-wider mb-1">Kode Pesanan</p>
                            <div class="text-2xl font-mono font-bold text-orange-600 tracking-widest bg-white py-2 rounded shadow-inner mb-2 select-all">
                                {{ $notification->order_code }}
                            </div>
                            <a href="{{ route('restaurant.receipt', $notification->order_code) }}" class="inline-block mt-2 text-xs font-semibold text-brand-light hover:text-brand-dark transition-colors">
                                Lihat Struk &rarr;
                            </a>
                        </div>
                    </div>
                @elseif($notification instanceof \App\Models\RestaurantReservation)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col md:flex-row items-center gap-6 hover:shadow-md transition-shadow">
                        <!-- Icon -->
                        <div class="flex-shrink-0">
                            @if($notification->status === 'pending')
                                <div class="w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center text-amber-500 shadow-inner">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            @elseif($notification->status === 'confirmed')
                                <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500 shadow-inner">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            @else
                                <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center text-red-500 shadow-inner">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-xl font-bold text-slate-800 mb-1">Reservasi Restoran</h3>
                            <p class="text-sm text-slate-600 mb-3">
                                <span class="font-medium text-brand-dark">
                                    {{ \Carbon\Carbon::parse($notification->reservation_date)->format('d M Y') }} - Jam {{ \Carbon\Carbon::parse($notification->reservation_time)->format('H:i') }}
                                </span> 
                                &bull; {{ $notification->guests_count }} Orang
                            </p>
                            
                            <div>
                                @if($notification->status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2 animate-pulse"></span>
                                        Menunggu Konfirmasi Admin
                                    </span>
                                @elseif($notification->status === 'confirmed')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Sukses Reservasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-200">
                                        Dibatalkan
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Code Section -->
                        @if($notification->status === 'confirmed' && $notification->reservation_code)
                            <div class="bg-brand-accent border border-brand-light/30 p-4 rounded-xl text-center min-w-[200px]">
                                <p class="text-xs font-bold text-brand-dark uppercase tracking-wider mb-1">Kode Reservasi</p>
                                <div class="text-2xl font-mono font-bold text-brand-light tracking-widest bg-white py-2 rounded shadow-inner mb-2 select-all">
                                    {{ $notification->reservation_code }}
                                </div>
                                <a href="{{ route('booking.restaurant.receipt', $notification->reservation_code) }}" class="inline-block mt-2 text-xs font-semibold text-brand-light hover:text-brand-dark transition-colors">
                                    Lihat Struk &rarr;
                                </a>
                            </div>
                        @else
                            <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl text-center min-w-[200px] flex items-center justify-center opacity-70">
                                <p class="text-xs text-slate-400 italic">Kode Reservasi akan muncul setelah dikonfirmasi.</p>
                            </div>
                        @endif
                    </div>
                @endif
            @empty
                <div class="text-center py-20 bg-white rounded-2xl shadow-sm border border-slate-100">
                    <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <h3 class="text-lg font-medium text-slate-800 mb-2">Belum Ada Pesanan</h3>
                    <p class="text-slate-500 mb-6">Anda belum pernah melakukan pemesanan kamar.</p>
                    <a href="{{ route('book') }}" class="px-6 py-2.5 bg-brand-dark hover:bg-brand-light text-white font-medium rounded-lg transition-colors">Pesan Kamar Sekarang</a>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>
