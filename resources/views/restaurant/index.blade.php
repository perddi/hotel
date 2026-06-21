<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cendana Bistro & Lounge - Cendana Resort & Spa</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600|playfair-display:400,500,600,700,800&display=swap" rel="stylesheet" />
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine JS -->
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
<body class="bg-[#fafafa] text-slate-700 antialiased font-sans">

    <!-- Header / Navbar -->
    <nav class="flex items-center justify-between px-6 lg:px-12 py-5 bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 text-brand-light font-bold text-xl leading-tight group cursor-pointer">
            <svg class="w-8 h-8 transform group-hover:rotate-12 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4 10h3v7H4zM10 10h3v7h-3zM2 19h20v3H2zM14 10h3v7h-3zM12 2L2 7l1 2 9-5 9 5 1-2z"/>
            </svg>
            <span class="tracking-wider uppercase text-sm">Cendana<br><span class="text-xs font-medium text-gray-500">Resort & Spa</span></span>
        </a>
        
        <div class="hidden md:flex items-center gap-10 text-xs font-semibold text-gray-600 uppercase tracking-widest">
            <a href="{{ route('landing') }}" class="hover:text-brand-light transition duration-300">Beranda</a>
            <a href="{{ route('landing') }}#kamar" class="hover:text-brand-light transition duration-300">Kamar</a>
            <a href="{{ route('restaurant.index') }}" class="text-brand-light transition duration-300">Restoran & Menu</a>
            @auth
                <a href="{{ route('restaurant.history') }}" class="hover:text-brand-light transition duration-300">Riwayat Reservasi</a>
            @endauth
        </div>
        
        <div class="flex items-center gap-4">
            @auth
                <div class="hidden sm:flex flex-col items-end mr-2">
                    <span class="text-xs text-gray-400">Selamat datang,</span>
                    <span class="text-sm font-semibold text-brand-dark truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                </div>
                <a href="{{ route('restaurant.history') }}" class="bg-brand-light text-white px-4 py-2 rounded-sm shadow-md hover:bg-brand-dark transition-all duration-300 text-xs font-semibold tracking-wider uppercase">
                    Riwayat
                </a>
            @else
                <a href="{{ route('login') }}" class="border border-brand-light text-brand-light hover:bg-brand-light hover:text-white px-4 py-2 rounded-sm transition-all duration-300 text-xs font-semibold tracking-wider uppercase">
                    Masuk
                </a>
            @endauth
        </div>
    </nav>

    <!-- Session Alerts -->
    @if(session('success'))
        <div class="bg-emerald-500 text-white text-center py-3 px-4 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500 text-white text-center py-3 px-4 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <!-- Hero Section -->
    <header class="relative bg-brand-dark h-[50vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80" alt="Cendana Bistro & Lounge" class="w-full h-full object-cover opacity-40">
        </div>
        <div class="relative z-10 text-center px-4 max-w-3xl">
            <span class="text-brand-gold uppercase tracking-widest text-xs font-semibold block mb-2">Luxury Dining Experience</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white font-bold leading-tight mb-4">Cendana Bistro & Lounge</h1>
            <p class="text-white/80 text-sm md:text-base leading-relaxed mb-6 font-light">
                Nikmati perpaduan cita rasa Nusantara otentik dan kuliner internasional premium di tepi kolam tropis Cendana Resort.
            </p>
            <div class="flex flex-wrap justify-center gap-4 text-xs text-white">
                <span class="bg-white/10 px-4 py-2 rounded-full backdrop-blur-md">🕒 06:00 - 23:00 WIB</span>
                <span class="bg-white/10 px-4 py-2 rounded-full backdrop-blur-md">🪑 Kapasitas: 120 Kursi</span>
                <span class="bg-white/10 px-4 py-2 rounded-full backdrop-blur-md">📍 Samping Kolam Utama</span>
            </div>
        </div>
    </header>

    <!-- Reservation and Status Checking Widgets -->
    <section class="max-w-7xl mx-auto px-6 lg:px-12 -mt-10 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Reservation Form Card -->
            <div class="bg-white rounded-xl shadow-elegant p-8 border border-slate-100 flex flex-col justify-between">
                <div>
                    <h2 class="text-2xl font-serif font-bold text-brand-dark mb-3">Reservasi Meja Restoran</h2>
                    <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                        Rencanakan bersantap Anda dengan nyaman. Lakukan reservasi meja secara online secara instan tanpa biaya tambahan.
                    </p>
                </div>
                <a href="{{ route('book') }}?tab=restaurant" class="w-full bg-brand-light hover:bg-brand-dark text-white text-center font-semibold tracking-wider uppercase text-sm py-4 rounded-md transition-colors shadow-lg block">
                    Buat Reservasi Meja Sekarang
                </a>
            </div>

            <!-- Check Code Card -->
            <div class="bg-white rounded-xl shadow-elegant p-8 border border-slate-100">
                <h2 class="text-2xl font-serif font-bold text-brand-dark mb-3">Cek Status Reservasi Anda</h2>
                <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                    Masukkan kode reservasi otomatis Anda (contoh: RSV-XXXXXX) untuk memeriksa status persetujuan meja.
                </p>
                <form action="{{ route('restaurant.check') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="reservation_code" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-1.5">Kode Reservasi</label>
                        <div class="flex gap-2">
                            <input type="text" name="reservation_code" id="reservation_code" placeholder="RSV-XXXXXX" required class="flex-1 rounded-md border-slate-300 shadow-sm border px-4 py-3 focus:ring-brand-light focus:border-brand-light uppercase font-mono">
                            <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white font-semibold px-6 rounded-md transition-colors text-sm uppercase">
                                Cek
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Menu Display Section -->
    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-16" x-data="{ activeTab: 'all' }">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-brand-light uppercase tracking-widest text-xs font-bold block mb-2">Our Culinary Art</span>
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-brand-dark">Daftar Menu Pilihan</h2>
            <div class="w-12 h-0.5 bg-brand-gold mx-auto mt-4"></div>
        </div>

        <!-- Filter Buttons -->
        <div class="flex justify-center mb-10 border-b border-gray-200">
            <div class="flex space-x-6 md:space-x-8">
                <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'border-brand-light text-brand-light font-semibold' : 'border-transparent text-slate-400 hover:text-slate-600'" class="pb-4 border-b-2 text-sm uppercase tracking-wider font-medium transition-all">Semua</button>
                <button @click="activeTab = 'makanan'" :class="activeTab === 'makanan' ? 'border-brand-light text-brand-light font-semibold' : 'border-transparent text-slate-400 hover:text-slate-600'" class="pb-4 border-b-2 text-sm uppercase tracking-wider font-medium transition-all">Makanan</button>
                <button @click="activeTab = 'minuman'" :class="activeTab === 'minuman' ? 'border-brand-light text-brand-light font-semibold' : 'border-transparent text-slate-400 hover:text-slate-600'" class="pb-4 border-b-2 text-sm uppercase tracking-wider font-medium transition-all">Minuman</button>
                <button @click="activeTab = 'dessert'" :class="activeTab === 'dessert' ? 'border-brand-light text-brand-light font-semibold' : 'border-transparent text-slate-400 hover:text-slate-600'" class="pb-4 border-b-2 text-sm uppercase tracking-wider font-medium transition-all">Dessert</button>
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($menus as $menu)
                @php
                    $isMakanan = Str::contains(strtolower($menu->item_type), 'makanan');
                    $isMinuman = Str::contains(strtolower($menu->item_type), 'minuman');
                    $isDessert = Str::contains(strtolower($menu->item_type), 'dessert');
                    
                    $categoryGroup = 'other';
                    if ($isMakanan) {
                        $categoryGroup = 'makanan';
                    } elseif ($isMinuman) {
                        $categoryGroup = 'minuman';
                    } elseif ($isDessert) {
                        $categoryGroup = 'dessert';
                    }
                @endphp
                <div x-show="activeTab === 'all' || activeTab === '{{ $categoryGroup }}'" class="bg-white rounded-xl overflow-hidden border border-slate-100 shadow-soft hover:shadow-elegant transition-all duration-300 flex flex-col justify-between" x-transition>
                    <div>
                        <!-- Photo -->
                        <div class="h-56 bg-slate-100 relative overflow-hidden">
                            @if($menu->foto_url)
                                <img src="{{ $menu->foto_url }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-brand-accent/30 text-brand-light">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    <span class="text-xs font-semibold uppercase tracking-widest">Cendana Dining</span>
                                </div>
                            @endif
                            <span class="absolute top-4 right-4 bg-brand-dark/80 text-white text-[10px] uppercase font-bold tracking-widest px-3 py-1 rounded-full backdrop-blur-sm">
                                {{ str_replace('_', ' ', $menu->item_type) }}
                            </span>
                        </div>

                        <!-- Card Content -->
                        <div class="p-6">
                            <h3 class="text-lg font-serif font-semibold text-brand-dark mb-2">{{ $menu->name }}</h3>
                            <p class="text-xs text-slate-500 leading-relaxed font-light mb-4 line-clamp-3">
                                {{ $menu->description ?? 'Nikmati kelezatan hidangan eksklusif Cendana yang disiapkan langsung oleh tim chef profesional kami.' }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="px-6 pb-6 pt-2 flex justify-between items-center border-t border-slate-50">
                        <span class="text-xs text-slate-400 font-medium">Harga</span>
                        <span class="text-base font-bold text-brand-light">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-slate-500">
                    Belum ada menu restoran yang terdaftar.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-8 text-center mt-12">
        <p class="text-xs text-slate-400">&copy; {{ date('Y') }} Cendana Resort & Spa. Seluruh hak cipta dilindungi.</p>
    </footer>

</body>
</html>
