<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservasi Meja Restoran - Cendana Bistro & Lounge</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600|playfair-display:400,500,600,700,800&display=swap" rel="stylesheet" />
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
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
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#fafafa] text-slate-700 antialiased font-sans min-h-screen flex flex-col justify-between">

    <!-- Header / Navbar -->
    <nav class="flex items-center justify-between px-6 lg:px-12 py-5 bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 text-brand-light font-bold text-xl leading-tight group cursor-pointer">
            <svg class="w-8 h-8 transform group-hover:rotate-12 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4 10h3v7H4zM10 10h3v7h-3zM2 19h20v3H2zM14 10h3v7h-3zM12 2L2 7l1 2 9-5 9 5 1-2z"/>
            </svg>
            <span class="tracking-wider uppercase text-sm">Cendana<br><span class="text-xs font-medium text-gray-500">Resort & Spa</span></span>
        </a>
        
        <a href="{{ route('restaurant.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-brand-light uppercase tracking-widest transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Menu
        </a>
    </nav>

    <!-- Form Section -->
    <main class="flex-1 max-w-2xl w-full mx-auto px-6 py-12">
        <div class="bg-white rounded-xl shadow-elegant border border-slate-100 overflow-hidden">
            <div class="bg-brand-dark p-6 text-white text-center">
                <h1 class="text-2xl font-serif font-bold">Formulir Reservasi Meja</h1>
                <p class="text-xs text-white/70 mt-1">Cendana Bistro & Lounge &bull; Kapasitas Maksimal 30 Orang per Reservasi</p>
            </div>
            
            <form action="{{ route('restaurant.reserve.store') }}" method="POST" class="p-8 space-y-6">
                @csrf

                <!-- Name & Phone -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Date & Time -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="reservation_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Reservasi</label>
                        <input type="date" name="reservation_date" id="reservation_date" value="{{ old('reservation_date', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                        @error('reservation_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="reservation_time" class="block text-sm font-medium text-slate-700 mb-1">Jam Kedatangan</label>
                        <select name="reservation_time" id="reservation_time" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            @php
                                $times = ['07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00', '22:00'];
                            @endphp
                            <option value="" disabled selected>Pilih Jam...</option>
                            @foreach($times as $time)
                                <option value="{{ $time }}" {{ old('reservation_time') == $time ? 'selected' : '' }}>{{ $time }} WIB</option>
                            @endforeach
                        </select>
                        @error('reservation_time')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Guests Count -->
                <div>
                    <label for="guests_count" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Orang</label>
                    <input type="number" name="guests_count" id="guests_count" value="{{ old('guests_count', 2) }}" min="1" max="30" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                    <p class="text-xs text-gray-400 mt-1">Harap hubungi kami secara langsung untuk reservasi rombongan di atas 30 orang.</p>
                    @error('guests_count')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Special Notes -->
                <div>
                    <label for="note" class="block text-sm font-medium text-slate-700 mb-1">Permintaan Khusus (Opsional)</label>
                    <textarea name="note" id="note" rows="4" placeholder="Contoh: Meja bebas asap rokok, Kursi bayi, Dekorasi ulang tahun, dll." class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">{{ old('note') }}</textarea>
                    @error('note')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="pt-4 border-t border-slate-100 flex gap-4">
                    <button type="submit" class="flex-1 bg-brand-light hover:bg-brand-dark text-white font-semibold tracking-wider uppercase text-sm py-4 rounded-md transition-colors shadow-lg">
                        Ajukan Reservasi Meja
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6 text-center">
        <p class="text-xs text-slate-400">&copy; {{ date('Y') }} Cendana Resort & Spa. Seluruh hak cipta dilindungi.</p>
    </footer>

</body>
</html>
