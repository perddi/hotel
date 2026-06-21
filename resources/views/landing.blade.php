<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cendana Resort & Spa</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600|playfair-display:400,500,600,700,800&display=swap" rel="stylesheet" />
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine JS for Dropdown -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        'brand-dark': '#1e3d34',
                        'brand-light': '#458c7a',
                        'brand-accent': '#eef6f4',
                        'brand-gold': '#d4af37',
                    },
                    boxShadow: {
                        'soft': '0 20px 40px -15px rgba(0,0,0,0.05)',
                        'elegant': '0 25px 50px -12px rgba(69, 140, 122, 0.15)',
                    }
                }
            }
        }
    </script>
</head>
@php
    $cartCount = 0;
    if (session()->has('cart.room')) {
        $cartCount += 1;
    }
    if (session()->has('cart.foods')) {
        foreach (session('cart.foods') as $item) {
            $cartCount += $item['quantity'];
        }
    }
@endphp

<body class="bg-[#fafafa] text-slate-700 antialiased overflow-x-hidden font-sans selection:bg-brand-light selection:text-white" x-data="{ showReceiptModal: false, receiptUrl: '' }" @keydown.escape.window="showReceiptModal = false">
    
    <!-- Receipt Modal -->
    <div x-show="showReceiptModal" x-transition.opacity class="fixed inset-0 z-[150] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" style="display: none;">
        <div @click.away="showReceiptModal = false" class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden h-[85vh] flex flex-col relative transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
            <div class="bg-brand-dark px-4 py-3 flex justify-between items-center text-white shrink-0">
                <span class="font-serif font-medium tracking-wide">Pratinjau Struk</span>
                <button @click="showReceiptModal = false" class="text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-full p-1.5 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="flex-1 overflow-hidden relative bg-slate-100">
                <div class="absolute inset-0 flex items-center justify-center text-slate-400" x-show="!receiptUrl">
                    <svg class="w-8 h-8 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </div>
                <iframe :src="receiptUrl" class="w-full h-full border-0 relative z-10 bg-white"></iframe>
            </div>
        </div>
    </div>
    
    @if(session('success'))
        <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-brand-light text-white px-6 py-3 rounded-lg shadow-elegant font-medium tracking-wide border border-brand-light animate-bounce text-sm text-center">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-elegant font-medium tracking-wide border border-red-600 animate-bounce text-sm text-center">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success_order'))
        <div x-data="{ open: true }" x-show="open" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
            <div @click.away="open = false" class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all">
                <div class="bg-brand-light p-6 text-center text-white relative">
                    <button @click="open = false" class="absolute top-4 right-4 text-white/80 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-md">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-serif font-semibold">Pesanan Berhasil!</h3>
                    <p class="text-white/80 text-sm mt-2">Tunjukkan kode di bawah ini kepada staf restoran kami.</p>
                </div>
                <div class="p-8 text-center bg-slate-50">
                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-widest mb-2">Kode Pesanan Dine-in</p>
                    <div class="bg-white border-2 border-dashed border-brand-gold py-4 px-6 rounded-lg inline-block text-3xl font-mono font-bold text-brand-dark tracking-wider shadow-sm">
                        {{ session('success_order') }}
                    </div>
                    <button @click="open = false" class="mt-8 w-full bg-slate-800 text-white py-3 rounded-lg font-medium hover:bg-slate-700 transition">Tutup</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Navbar -->
    <nav class="flex items-center justify-between px-6 lg:px-12 py-5 bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-sm transition-all duration-300">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 text-brand-light font-bold text-xl leading-tight group cursor-pointer">
            <svg class="w-8 h-8 transform group-hover:rotate-12 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4 10h3v7H4zM10 10h3v7h-3zM2 19h20v3H2zM14 10h3v7h-3zM12 2L2 7l1 2 9-5 9 5 1-2z"/>
            </svg>
            <span class="tracking-wider uppercase text-sm">Cendana<br><span class="text-xs font-medium text-gray-500">Resort & Spa</span></span>
        </a>
        
        <div class="hidden md:flex items-center gap-10 text-xs font-semibold text-gray-600 uppercase tracking-widest">
            <a href="#beranda" class="hover:text-brand-light transition duration-300 relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-light after:transition-all hover:after:w-full">Beranda</a>
            <a href="#kamar" class="hover:text-brand-light transition duration-300 relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-light after:transition-all hover:after:w-full">Kamar</a>
            <a href="{{ route('restaurant.index') }}" class="hover:text-brand-light transition duration-300 relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-light after:transition-all hover:after:w-full">Restoran</a>
            <a href="#fasilitas" class="hover:text-brand-light transition duration-300 flex items-center gap-1 group">
                Fasilitas
                <svg class="w-4 h-4 text-gray-400 group-hover:text-brand-light transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
        </div>
        
        <div class="flex items-center gap-4">
            <!-- Cart Icon with Badge -->
            <a href="{{ route('cart.index') }}" class="text-brand-dark hover:text-brand-light transition duration-300 relative p-2 mr-2" title="Keranjang Belanja">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-amber-500 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center border border-white">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            @auth
                <div class="hidden sm:flex flex-col items-end mr-2">
                    <span class="text-xs text-gray-400">Selamat datang,</span>
                    <span class="text-sm font-semibold text-brand-dark truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                </div>

                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
                    <a href="{{ route('admin.dashboard') }}" class="bg-brand-dark text-white px-4 py-2 rounded-sm shadow-md hover:bg-brand-light hover:shadow-lg transition-all duration-300 flex items-center gap-2 group">
                        <svg class="w-4 h-4 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="text-sm font-medium hidden lg:block">Admin</span>
                    </a>
                @endif
                
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.away="open = false" class="bg-brand-light text-white px-4 py-2 rounded-sm shadow-md hover:bg-brand-dark hover:shadow-lg transition-all duration-300 flex items-center gap-2 group relative">
                        <svg class="w-4 h-4 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @if(isset($allNotifications) && $allNotifications->where('status', 'confirmed')->count() > 0)
                            <span class="absolute top-1 right-2 w-2 h-2 bg-amber-400 rounded-full border border-brand-light animate-pulse"></span>
                        @endif
                        <span class="text-sm font-medium hidden sm:block">Notifikasi</span>
                    </button>
                    
                    <div x-show="open" x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-elegant border border-slate-100 z-50 overflow-hidden" style="display: none;">
                        <div class="px-4 py-3 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                            <span class="text-sm font-semibold text-brand-dark">Notifikasi Pesanan</span>
                            <a href="{{ route('client.notifications') }}" class="text-xs text-brand-light hover:underline font-medium">Lihat Semua</a>
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            @forelse($allNotifications ?? [] as $notification)
                                @if($notification instanceof \App\Models\Booking)
                                    @if(($notification->status === 'confirmed' || $notification->status === 'checked_in' || $notification->status === 'checked_out') && $notification->booking_code)
                                        <a href="{{ route('booking.receipt', $notification->booking_code) }}" @click.prevent="receiptUrl = '{{ route('booking.receipt', $notification->booking_code) }}'; showReceiptModal = true" class="px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition flex flex-col gap-1 block">
                                    @else
                                        <div class="px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition flex flex-col gap-1">
                                    @endif
                                        <div class="flex justify-between items-start">
                                            <span class="text-sm font-semibold text-slate-800">{{ $notification->room->roomType->name ?? 'Kamar' }}</span>
                                            @if($notification->status === 'pending')
                                                <span class="text-[10px] px-2 py-0.5 bg-amber-50 text-amber-600 rounded border border-amber-100">Pending</span>
                                            @elseif($notification->status === 'confirmed' || $notification->status === 'checked_in')
                                                <span class="text-[10px] px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded border border-emerald-100">Sukses</span>
                                            @else
                                                <span class="text-[10px] px-2 py-0.5 bg-slate-100 text-slate-600 rounded border border-slate-200">{{ ucfirst($notification->status) }}</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-600">Lantai {{ $notification->room->floor ?? '-' }}, Nomor {{ $notification->room->room_number ?? '-' }}</p>
                                        @if(($notification->status === 'confirmed' || $notification->status === 'checked_in' || $notification->status === 'checked_out') && $notification->booking_code)
                                            <p class="text-[10px] text-emerald-600 font-medium mt-1">Pesanan kamar Anda telah dikonfirmasi oleh admin.</p>
                                            <div class="mt-1 bg-brand-accent px-2 py-1 rounded text-xs font-mono font-bold text-brand-dark text-center tracking-widest border border-brand-light/20 cursor-pointer hover:bg-brand-light/10 transition">
                                                {{ $notification->booking_code }}
                                            </div>
                                            <p class="text-[10px] text-brand-light text-center font-medium mt-1 hover:underline">Lihat Struk &rarr;</p>
                                        @elseif($notification->status === 'pending')
                                            <p class="text-[10px] text-amber-600 font-medium mt-1">Menunggu konfirmasi admin.</p>
                                        @endif
                                    @if(($notification->status === 'confirmed' || $notification->status === 'checked_in' || $notification->status === 'checked_out') && $notification->booking_code)
                                        </a>
                                    @else
                                        </div>
                                    @endif
                                @elseif($notification instanceof \App\Models\RestaurantOrder)
                                    @if($notification->order_code)
                                        <a href="{{ route('restaurant.receipt', $notification->order_code) }}" @click.prevent="receiptUrl = '{{ route('restaurant.receipt', $notification->order_code) }}'; showReceiptModal = true" class="px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition flex flex-col gap-1 block">
                                    @else
                                        <div class="px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition flex flex-col gap-1 block">
                                    @endif
                                        <div class="flex justify-between items-start">
                                            <span class="text-sm font-semibold text-slate-800">Pesanan Restoran</span>
                                            <span class="text-[10px] px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded border border-emerald-100">Sukses</span>
                                        </div>
                                        <p class="text-xs text-slate-600">
                                            {{ $notification->orderDetails->first()->menu->name ?? 'Menu' }}
                                            @if($notification->orderDetails->count() > 1)
                                                <span class="text-[10px] italic text-slate-400"> +{{ $notification->orderDetails->count() - 1 }} item lain</span>
                                            @endif
                                        </p>
                                        @if($notification->order_code)
                                            <div class="mt-1 bg-orange-50 px-2 py-1 rounded text-xs font-mono font-bold text-orange-700 text-center tracking-widest border border-orange-200 cursor-pointer hover:bg-orange-100 transition">
                                                {{ $notification->order_code }}
                                            </div>
                                            <p class="text-[10px] text-orange-600 text-center font-medium mt-1 hover:underline">Lihat Struk &rarr;</p>
                                        @endif
                                    @if($notification->order_code)
                                        </a>
                                    @else
                                        </div>
                                    @endif
                                @elseif($notification instanceof \App\Models\RestaurantReservation)
                                    @if($notification->reservation_code)
                                        <a href="{{ route('booking.restaurant.receipt', $notification->reservation_code) }}" @click.prevent="receiptUrl = '{{ route('booking.restaurant.receipt', $notification->reservation_code) }}'; showReceiptModal = true" class="px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition flex flex-col gap-1 block">
                                    @else
                                        <div class="px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition flex flex-col gap-1 block">
                                    @endif
                                        <div class="flex justify-between items-start">
                                            <span class="text-sm font-semibold text-slate-800">Reservasi Meja</span>
                                            @if($notification->status === 'pending')
                                                <span class="text-[10px] px-2 py-0.5 bg-amber-50 text-amber-600 rounded border border-amber-100">Pending</span>
                                            @elseif($notification->status === 'confirmed')
                                                <span class="text-[10px] px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded border border-emerald-100">Confirmed</span>
                                            @else
                                                <span class="text-[10px] px-2 py-0.5 bg-slate-100 text-slate-600 rounded border border-slate-200">{{ ucfirst($notification->status) }}</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-600">
                                            {{ \Carbon\Carbon::parse($notification->reservation_date)->format('d M') }}, {{ \Carbon\Carbon::parse($notification->reservation_time)->format('H:i') }} &bull; {{ $notification->guests_count }} Orang
                                        </p>
                                        @if($notification->reservation_code)
                                            <div class="mt-1 bg-brand-accent px-2 py-1 rounded text-xs font-mono font-bold text-brand-dark text-center tracking-widest border border-brand-light/20 cursor-pointer hover:bg-brand-light/10 transition">
                                                {{ $notification->reservation_code }}
                                            </div>
                                            <p class="text-[10px] text-brand-light text-center font-medium mt-1 hover:underline">Lihat Struk &rarr;</p>
                                        @endif
                                    @if($notification->reservation_code)
                                        </a>
                                    @else
                                        </div>
                                    @endif
                                @endif
                            @empty
                                <div class="px-4 py-6 text-center text-slate-500 text-sm">
                                    Belum ada notifikasi pesanan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-50 hover:bg-red-500 text-red-600 hover:text-white px-4 py-2 rounded-sm shadow-sm transition-all duration-300 flex items-center gap-2 font-medium group">
                        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="text-sm hidden sm:block">Logout</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-brand-light text-white px-5 py-2.5 rounded-sm shadow-md hover:bg-brand-dark hover:shadow-lg transition-all duration-300 flex items-center gap-2 group">
                    <svg class="w-5 h-5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="text-sm font-medium hidden sm:block">Login / Daftar</span>
                </a>
            @endauth
            <div class="flex gap-4 text-brand-dark">
                <button class="hover:text-brand-light hover:rotate-12 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative" id="beranda">
        <div class="w-full h-[80vh] min-h-[600px] bg-slate-900 overflow-hidden relative">
            <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=2000&q=80" alt="Resort Pool" class="w-full h-full object-cover opacity-80 mix-blend-overlay transform hover:scale-105 transition-transform duration-[20s] ease-out">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        </div>
        
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center text-white px-4">
            <p class="text-sm md:text-md mb-4 font-serif italic text-brand-gold tracking-[0.2em] uppercase">Momen Tak Terlupakan Menanti</p>
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-serif font-bold tracking-wide max-w-5xl leading-tight drop-shadow-2xl">
                TEMUKAN KETENANGAN<br>DI SINI
            </h1>
        </div>

        <!-- Overlapping Search Widget -->
        <div class="relative z-40 max-w-5xl mx-auto px-4 -mt-16 sm:-mt-20 md:-mt-24">
            <form action="{{ route('book') }}" method="GET" class="bg-white rounded-xl shadow-elegant p-6 border border-slate-100 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="search_check_in" class="block text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-1.5">Tanggal Check-in</label>
                    <input type="date" name="check_in" id="search_check_in" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-3 py-2.5 text-sm focus:ring-brand-light focus:border-brand-light">
                </div>
                <div>
                    <label for="search_check_out" class="block text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-1.5">Tanggal Check-out</label>
                    <input type="date" name="check_out" id="search_check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-3 py-2.5 text-sm focus:ring-brand-light focus:border-brand-light">
                </div>
                <div>
                    <label for="search_type" class="block text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-1.5">Tipe Kamar</label>
                    <select name="type" id="search_type" class="w-full rounded-md border-slate-300 shadow-sm border px-3 py-2.5 text-sm focus:ring-brand-light focus:border-brand-light">
                        <option value="">Semua Tipe Kamar</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full bg-brand-light hover:bg-brand-dark text-white font-semibold py-3 rounded-md transition-colors text-sm uppercase tracking-wider shadow">
                        Cari Kamar
                    </button>
                </div>
            </form>
        </div>

        <script>
            document.getElementById('search_check_in').addEventListener('change', function() {
                if (this.value) {
                    const date = new Date(this.value);
                    date.setDate(date.getDate() + 1);
                    const yyyy = date.getFullYear();
                    let mm = date.getMonth() + 1;
                    let dd = date.getDate();
                    if (mm < 10) mm = '0' + mm;
                    if (dd < 10) dd = '0' + dd;
                    const minCheckOut = `${yyyy}-${mm}-${dd}`;
                    const checkOut = document.getElementById('search_check_out');
                    checkOut.min = minCheckOut;
                    if (checkOut.value <= this.value) {
                        checkOut.value = minCheckOut;
                    }
                }
            });
        </script>

        <!-- Overlapping Images -->
        <div class="relative -mt-32 max-w-5xl mx-auto px-4 z-10 hidden md:block">
            <div class="grid grid-cols-3 gap-6 items-end">
                <div class="bg-white p-2.5 shadow-elegant relative z-20 transform translate-x-8 hover:-translate-y-2 transition-transform duration-500 rounded-sm">
                    <div class="overflow-hidden rounded-sm">
                        <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80" alt="Deluxe Room" class="w-full h-56 object-cover hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="text-center mt-6 pb-4">
                        <p class="font-serif italic text-brand-dark text-lg">Deluxe Suite</p>
                        <p class="text-[10px] text-gray-400 mt-2 uppercase tracking-widest font-semibold">Kenyamanan Maksimal</p>
                    </div>
                </div>
                <div class="bg-white p-2.5 shadow-elegant relative z-30 hover:-translate-y-2 transition-transform duration-500 rounded-sm">
                    <div class="overflow-hidden rounded-sm">
                        <img src="https://images.unsplash.com/photo-1590490359683-658d3d23f972?auto=format&fit=crop&w=600&q=80" alt="Master Bedroom" class="w-full h-72 object-cover hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="text-center mt-6 pb-4">
                        <p class="font-serif italic text-brand-dark text-lg">Presidential Villa</p>
                        <p class="text-[10px] text-gray-400 mt-2 uppercase tracking-widest font-semibold">Kemewahan Tiada Tara</p>
                    </div>
                </div>
                <div class="bg-white p-2.5 shadow-elegant relative z-10 transform -translate-x-8 mb-8 hover:-translate-y-2 transition-transform duration-500 rounded-sm">
                    <div class="overflow-hidden rounded-sm">
                        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80" alt="Ocean View Room" class="w-full h-48 object-cover hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="text-center mt-6 pb-4">
                        <p class="font-serif italic text-brand-dark text-lg">Ocean View</p>
                        <p class="text-[10px] text-gray-400 mt-2 uppercase tracking-widest font-semibold">Pemandangan Alam</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Text Intro Section -->
    <section class="py-32 max-w-4xl mx-auto px-6 text-center relative" id="fasilitas">
        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-64 h-64 opacity-30 bg-[radial-gradient(#51a491_2px,transparent_2px)] [background-size:24px_24px] -z-10"></div>
        <div class="absolute right-0 top-0 w-32 h-32 opacity-10 bg-brand-light rounded-full blur-3xl -z-10"></div>
        
        <p class="text-xs text-brand-light font-semibold uppercase tracking-[0.3em] mb-4 flex items-center justify-center gap-4">
            <span class="w-8 h-px bg-brand-light"></span> Fasilitas Eksklusif <span class="w-8 h-px bg-brand-light"></span>
        </p>
        <h2 class="text-4xl md:text-5xl font-serif font-semibold text-brand-dark mb-8 tracking-wide">LAYANAN KELAS DUNIA</h2>
        <p class="text-gray-500 max-w-2xl mx-auto leading-loose text-sm md:text-base">
            Nikmati berbagai fasilitas premium yang dirancang khusus untuk memenuhi segala kebutuhan Anda. Mulai dari kolam renang infinity dengan pemandangan langsung ke lautan, spa relaksasi yang menenangkan jiwa, hingga restoran bintang lima dengan hidangan khas yang menggugah selera. Pengalaman sempurna menanti Anda di setiap sudut Cendana Resort.
        </p>
    </section>

    <!-- Room Types Grid Section -->
    <section class="max-w-7xl mx-auto px-6 pb-32" id="kamar">
        <div class="text-center mb-16">
            <p class="text-xs text-brand-light font-semibold uppercase tracking-[0.2em] mb-4">Pilihan Akomodasi</p>
            <h2 class="text-4xl md:text-5xl font-serif text-brand-dark font-semibold tracking-wide">Tipe Kamar Kami</h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            @php
                $roomImages = [
                    'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1590490359683-658d3d23f972?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80'
                ];
            @endphp
            @forelse($roomTypes as $index => $room)
            <div class="bg-white rounded-sm shadow-soft hover:shadow-elegant border border-slate-100 overflow-hidden group transition-all duration-300 transform hover:-translate-y-2 flex flex-col">
                <div class="h-64 overflow-hidden relative">
                    <img src="{{ $roomImages[$index % count($roomImages)] }}" alt="{{ $room->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-4 py-1.5 rounded-full text-xs font-semibold text-brand-dark shadow-sm">
                        Rp {{ number_format($room->price, 0, ',', '.') }} <span class="text-gray-400 font-normal">/ malam</span>
                    </div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <h3 class="text-2xl font-serif text-brand-dark font-medium mb-4">{{ $room->name }}</h3>
                    <p class="text-gray-500 text-sm mb-8 line-clamp-3 flex-grow">{{ $room->description ?: 'Kamar eksklusif dengan fasilitas premium yang dirancang khusus untuk memenuhi segala kebutuhan Anda.' }}</p>
                    <a href="{{ route('book', ['type' => $room->id]) }}" class="block w-full text-center border-2 border-brand-light text-brand-light hover:bg-brand-light hover:text-white px-6 py-3 text-sm font-semibold tracking-wider uppercase transition-colors duration-300">
                        Pesan Kamar Ini
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 bg-white rounded-lg border border-slate-100 border-dashed">
                <p class="text-gray-500">Belum ada data tipe kamar. Silakan tambahkan dari Dashboard Admin.</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Green Background Section -->
    <section class="bg-brand-dark text-white py-28 relative overflow-hidden" id="restoran">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-0 h-0 border-l-[30px] border-l-transparent border-r-[30px] border-r-transparent border-t-[30px] border-t-[#fafafa]"></div>
        
        <div class="absolute inset-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1920&q=80')] bg-cover bg-fixed bg-center mix-blend-overlay"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-brand-dark to-transparent opacity-80"></div>
        
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <!-- Header Text -->
            <div class="text-center mb-16">
                <p class="text-sm text-brand-gold font-serif italic mb-3 tracking-wider">Sajian Kuliner</p>
                <h3 class="text-3xl md:text-5xl font-serif font-semibold mb-6 tracking-wide">Menu Restoran Pilihan</h3>
                <p class="text-slate-300 leading-relaxed text-lg max-w-2xl mx-auto font-light">
                    Nikmati perpaduan sempurna antara hidangan lokal dan internasional yang diracik oleh koki berbintang kami.
                </p>
            </div>
            
            <!-- Dynamic Menu Grid -->
            <div x-data="{ activeMealTime: 'makan_pagi', activeItemType: 'all' }" class="mb-12">
                
                <!-- Meal Time Tabs -->
                <div class="flex flex-wrap justify-center gap-2 mb-8 border-b border-white/20 pb-4">
                    <button @click="activeMealTime = 'makan_pagi'; activeItemType = 'all'" :class="{'text-brand-gold border-b-2 border-brand-gold': activeMealTime === 'makan_pagi', 'text-white/60 hover:text-white': activeMealTime !== 'makan_pagi'}" class="px-6 py-3 font-serif text-xl transition-all duration-300">Makan Pagi</button>
                    <button @click="activeMealTime = 'makan_siang'; activeItemType = 'all'" :class="{'text-brand-gold border-b-2 border-brand-gold': activeMealTime === 'makan_siang', 'text-white/60 hover:text-white': activeMealTime !== 'makan_siang'}" class="px-6 py-3 font-serif text-xl transition-all duration-300">Makan Siang</button>
                    <button @click="activeMealTime = 'makan_malam'; activeItemType = 'all'" :class="{'text-brand-gold border-b-2 border-brand-gold': activeMealTime === 'makan_malam', 'text-white/60 hover:text-white': activeMealTime !== 'makan_malam'}" class="px-6 py-3 font-serif text-xl transition-all duration-300">Makan Malam</button>
                </div>

                <!-- Category Filters (Item Type) -->
                <div class="flex flex-wrap justify-center gap-4 mb-10">
                    <button @click="activeItemType = 'all'" :class="{'bg-brand-gold text-brand-dark': activeItemType === 'all', 'bg-white/10 text-white hover:bg-white/20': activeItemType !== 'all'}" class="px-5 py-1.5 rounded-full font-medium text-xs transition-all duration-300 border border-brand-gold/30">Semua</button>
                    <button @click="activeItemType = 'makanan_berat'" :class="{'bg-brand-gold text-brand-dark': activeItemType === 'makanan_berat', 'bg-white/10 text-white hover:bg-white/20': activeItemType !== 'makanan_berat'}" class="px-5 py-1.5 rounded-full font-medium text-xs transition-all duration-300 border border-brand-gold/30">Makanan Berat</button>
                    <button @click="activeItemType = 'minuman'" :class="{'bg-brand-gold text-brand-dark': activeItemType === 'minuman', 'bg-white/10 text-white hover:bg-white/20': activeItemType !== 'minuman'}" class="px-5 py-1.5 rounded-full font-medium text-xs transition-all duration-300 border border-brand-gold/30">Minuman</button>
                    <button @click="activeItemType = 'dessert'" :class="{'bg-brand-gold text-brand-dark': activeItemType === 'dessert', 'bg-white/10 text-white hover:bg-white/20': activeItemType !== 'dessert'}" class="px-5 py-1.5 rounded-full font-medium text-xs transition-all duration-300 border border-brand-gold/30">Dessert</button>
                    <button @click="activeItemType = 'buah_buahan'" :class="{'bg-brand-gold text-brand-dark': activeItemType === 'buah_buahan', 'bg-white/10 text-white hover:bg-white/20': activeItemType !== 'buah_buahan'}" class="px-5 py-1.5 rounded-full font-medium text-xs transition-all duration-300 border border-brand-gold/30">Buah-buahan</button>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($restaurantMenus as $menu)
                        <div x-show="(activeMealTime === '{{ $menu->meal_time }}') && (activeItemType === 'all' || activeItemType === '{{ $menu->item_type }}')" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-sm overflow-hidden hover:-translate-y-2 transition-transform duration-300 group flex flex-col" style="display: none;">
                            <div class="h-48 overflow-hidden relative">
                                @if($menu->foto_url)
                                    @if(Str::startsWith($menu->foto_url, 'http'))
                                        <img src="{{ $menu->foto_url }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <img src="{{ asset('storage/' . $menu->foto_url) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    @endif
                                @else
                                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=80" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-80">
                                @endif
                                <div class="absolute top-3 right-3 bg-brand-gold text-brand-dark font-bold text-xs px-3 py-1 rounded-sm shadow-lg">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </div>
                                <div class="absolute top-3 left-3 bg-brand-light text-white font-semibold text-[10px] px-2 py-0.5 rounded shadow capitalize">
                                    {{ str_replace('_', ' ', $menu->item_type) }}
                                </div>
                            </div>
                            <div class="p-6 flex flex-col flex-grow">
                                <h4 class="text-xl font-serif font-semibold text-white mb-2">{{ $menu->name }}</h4>
                                <p class="text-sm text-slate-300 line-clamp-3 mb-4 flex-grow">{{ $menu->description ?: 'Hidangan istimewa racikan chef terbaik kami.' }}</p>
                                
                                    <form action="{{ route('cart.addFood') }}" method="POST" class="mt-auto flex flex-col gap-2">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                        <div class="flex items-center gap-3 bg-white/5 border border-white/10 rounded px-3 py-1.5 justify-between">
                                            <span class="text-xs text-slate-300">Jumlah:</span>
                                            <div class="flex items-center gap-2" x-data="{ qty: 1 }">
                                                <button type="button" @click="if (qty > 1) qty--" class="text-slate-400 hover:text-white font-bold text-sm px-1.5">-</button>
                                                <input type="number" name="quantity" x-model="qty" readonly class="w-8 bg-transparent text-center text-sm font-semibold text-white focus:outline-none">
                                                <button type="button" @click="qty++" class="text-slate-400 hover:text-white font-bold text-sm px-1.5">+</button>
                                            </div>
                                        </div>
                                        <button type="submit" class="w-full py-2 bg-brand-gold hover:bg-white text-brand-dark hover:text-brand-dark transition-colors font-semibold text-xs rounded-sm uppercase tracking-wider flex justify-center items-center gap-2 shadow-md">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            Tambah ke Keranjang
                                        </button>
                                    </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 bg-white/5 backdrop-blur-sm rounded-sm border border-white/10">
                            <p class="text-slate-300">Belum ada daftar menu restoran. Silakan tambahkan dari Dashboard Admin.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-white pt-20 pb-12 text-center relative">
        <!-- Floating Icons -->
        <div class="flex justify-center gap-8 mb-16 -mt-32 relative z-20">
            <a href="#" class="w-20 h-20 bg-white rounded-xl flex items-center justify-center shadow-elegant text-brand-light hover:bg-brand-light hover:text-white hover:-translate-y-2 transition-all duration-300 group">
                <svg class="w-8 h-8 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </a>
            <a href="#" class="w-20 h-20 bg-white rounded-xl flex items-center justify-center shadow-elegant text-brand-light hover:bg-brand-light hover:text-white hover:-translate-y-2 transition-all duration-300 group">
                <svg class="w-8 h-8 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
            <a href="#" class="w-20 h-20 bg-white rounded-xl flex items-center justify-center shadow-elegant text-brand-light hover:bg-brand-light hover:text-white hover:-translate-y-2 transition-all duration-300 group">
                <svg class="w-8 h-8 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            </a>
        </div>
        
        <p class="text-xs text-gray-400 mb-3 tracking-[0.2em] uppercase font-semibold">
            Bergabunglah dengan buletin kami
        </p>
        <h3 class="text-2xl font-serif text-brand-dark mt-2 mb-12 tracking-wide font-semibold">Temukan Penawaran Eksklusif</h3>
        
        <!-- Instagram/Gallery Snippet -->
        <div class="max-w-4xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-4 px-6 mb-16">
            <a href="#" class="block h-48 bg-gray-100 overflow-hidden relative group rounded-sm shadow-sm">
                <img src="https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=400&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-brand-dark/0 group-hover:bg-brand-dark/40 transition-colors duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </div>
            </a>
            <a href="#" class="block h-48 bg-gray-100 overflow-hidden relative group rounded-sm shadow-sm hidden md:block">
                <img src="https://images.unsplash.com/photo-1502672260266-1c1f0d3b6f09?auto=format&fit=crop&w=400&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-brand-dark/0 group-hover:bg-brand-dark/40 transition-colors duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163... (same instagram icon)"/></svg>
                </div>
            </a>
            <a href="#" class="block h-48 bg-gray-100 overflow-hidden relative group rounded-sm shadow-sm">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=400&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-brand-dark/0 group-hover:bg-brand-dark/40 transition-colors duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163... (same instagram icon)"/></svg>
                </div>
            </a>
            <a href="#" class="block h-48 bg-gray-100 overflow-hidden relative group rounded-sm shadow-sm hidden md:block">
                <img src="https://images.unsplash.com/photo-1561501900-3701fa6a0864?auto=format&fit=crop&w=400&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-brand-dark/0 group-hover:bg-brand-dark/40 transition-colors duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163... (same instagram icon)"/></svg>
                </div>
            </a>
        </div>
        
        <p class="text-sm text-gray-500 border-t border-gray-100 pt-8 max-w-4xl mx-auto">&copy; {{ date('Y') }} Cendana Resort & Spa. Seluruh hak cipta dilindungi.</p>
    </footer>

</body>
</html>