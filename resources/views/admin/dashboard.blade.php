@extends('layouts.admin')

@section('header', 'Dashboard Overview')

@section('content')
    <div class="mb-8">
        <h2 class="text-3xl font-serif font-bold text-slate-800 mb-2">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}!</h2>
        <p class="text-slate-500">Berikut adalah ringkasan performa hotel Anda hari ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Stat Card 1 -->
        <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Kamar</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $totalRooms }}</p>
                </div>
            </div>
        </div>
        
        <!-- Stat Card 2 -->
        <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-emerald-400 to-brand-light flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Kamar Tersedia</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $availableRooms }}</p>
                </div>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white shadow-lg shadow-amber-500/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Pemesanan Pending</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $pendingBookings }}</p>
                </div>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-brand-gold/10 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-brand-gold to-yellow-600 flex items-center justify-center text-white shadow-lg shadow-brand-gold/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden relative">
        <div class="absolute right-0 top-0 w-1/3 h-full bg-gradient-to-l from-brand-accent/50 to-transparent pointer-events-none"></div>
        <div class="p-10 relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 bg-brand-light rounded-2xl flex items-center justify-center text-white shadow-lg shadow-brand-light/40 transform -rotate-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-serif font-bold text-slate-800 mb-2">Kelola Pemesanan Offline</h3>
                    <p class="text-slate-500 max-w-md">Input pesanan baru untuk tamu yang datang langsung ke hotel (walk-in) tanpa melalui website.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('admin.bookings.create') }}" class="px-8 py-3.5 bg-brand-dark hover:bg-brand-light text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Buat Pesanan Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Tinjauan Menu Restoran -->
    <div class="mt-10">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-serif font-bold text-slate-800">Katalog Menu Restoran</h3>
            @if(Auth::user()->role !== 'kasir')
            <a href="{{ route('admin.restaurant-menus.index') }}" class="text-sm font-semibold text-brand-light hover:text-brand-dark transition-colors flex items-center gap-1">
                Kelola Menu
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            @endif
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($restaurantMenus as $menu)
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden flex flex-col group hover:shadow-md transition-shadow">
                    <div class="h-32 bg-slate-100 relative overflow-hidden">
                        @if($menu->foto_url)
                            <img src="{{ asset('storage/' . $menu->foto_url) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm px-2.5 py-1 rounded-md text-xs font-bold text-brand-dark shadow-sm">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h4 class="font-bold text-slate-800 mb-1 truncate">{{ $menu->name }}</h4>
                        <p class="text-xs text-slate-500 line-clamp-2">{{ $menu->description ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-10 bg-white border border-slate-100 border-dashed rounded-xl text-center">
                    <p class="text-slate-500 text-sm">Belum ada menu restoran yang ditambahkan.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
