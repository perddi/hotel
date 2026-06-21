<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Belanja - Cendana Resort</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600|playfair-display:400,500,600,700,800&display=swap" rel="stylesheet" />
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
<body class="bg-[#fafafa] text-slate-700 antialiased min-h-screen flex flex-col font-sans">
    
    <!-- Navbar -->
    <nav class="flex items-center justify-between px-6 lg:px-12 py-5 bg-white shadow-sm border-b border-gray-100">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 text-brand-light font-bold text-xl leading-tight group cursor-pointer">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4 10h3v7H4zM10 10h3v7h-3zM2 19h20v3H2zM14 10h3v7h-3zM12 2L2 7l1 2 9-5 9 5 1-2z"/>
            </svg>
            <span class="tracking-wider uppercase text-sm">Cendana<br><span class="text-xs font-medium text-gray-500">Resort & Spa</span></span>
        </a>
        <a href="{{ route('landing') }}" class="text-sm font-semibold text-gray-500 hover:text-brand-light uppercase tracking-widest transition-colors">
            &larr; Kembali ke Beranda
        </a>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl md:text-4xl font-serif font-semibold text-brand-dark mb-3">Keranjang Belanja Anda</h1>
                <p class="text-gray-500">Tinjau pesanan kamar hotel dan menu restoran Anda sebelum checkout.</p>
            </div>

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-8 rounded-r-md">
                    <p class="text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-8 rounded-r-md">
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(!$cartRoom && empty($cartFoods))
                <div class="bg-white p-12 rounded-xl shadow-sm border border-slate-100 text-center max-w-lg mx-auto">
                    <div class="w-20 h-20 bg-brand-accent text-brand-light rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-800 mb-2">Keranjang Anda Kosong</h3>
                    <p class="text-gray-500 mb-8">Anda belum menambahkan reservasi kamar atau menu restoran ke dalam keranjang belanja.</p>
                    <a href="{{ route('landing') }}" class="inline-block bg-brand-dark hover:bg-brand-light text-white font-semibold px-8 py-3 rounded-lg shadow transition-colors">
                        Mulai Jelajah
                    </a>
                </div>
            @else
                <div class="grid lg:grid-cols-12 gap-8 items-start">
                    
                    <!-- Left: Cart Items -->
                    <div class="lg:col-span-7 space-y-6">
                        
                        <!-- Room Booking Card -->
                        @if($cartRoom)
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 relative">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <span class="bg-brand-accent text-brand-light text-xs font-semibold px-2.5 py-1 rounded">Hotel Booking</span>
                                        <h2 class="text-xl font-serif font-semibold text-brand-dark mt-2">{{ $cartRoom['room_type_name'] }}</h2>
                                        <p class="text-sm text-gray-500">Kamar {{ $cartRoom['room_number'] }}</p>
                                    </div>
                                    <form action="{{ route('cart.remove', ['type' => 'room', 'key' => 'room']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:text-red-700 p-2 rounded-full hover:bg-red-50 transition" title="Hapus Kamar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                                
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-4 border-y border-gray-100 text-sm">
                                    <div>
                                        <span class="text-xs text-gray-400 block uppercase">Check-in</span>
                                        <span class="font-medium text-slate-800">
                                            {{ \Carbon\Carbon::parse($cartRoom['check_in'])->translatedFormat('d M Y') }}
                                            @if(!empty($cartRoom['check_in_time']))
                                                ({{ \Carbon\Carbon::parse($cartRoom['check_in_time'])->format('H:i') }})
                                            @endif
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-400 block uppercase">Check-out</span>
                                        <span class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($cartRoom['check_out'])->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-400 block uppercase">Durasi</span>
                                        <span class="font-medium text-slate-800">{{ $cartRoom['days'] }} Malam</span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-400 block uppercase">Tamu</span>
                                        <span class="font-medium text-slate-800">{{ $cartRoom['guests_count'] }} Orang</span>
                                    </div>
                                </div>

                                @if(!empty($cartRoom['extra_beds']) || !empty($cartRoom['extra_pillows']) || !empty($cartRoom['extra_bolsters']))
                                    <div class="mt-3 pt-3 border-t border-dashed border-gray-100 text-xs text-slate-600">
                                        <span class="font-semibold text-brand-dark">Tambahan Layanan:</span>
                                        <ul class="list-disc pl-4 mt-1 space-y-0.5">
                                            @if(!empty($cartRoom['extra_beds']))
                                                <li>Extra Bed: {{ $cartRoom['extra_beds'] }}</li>
                                            @endif
                                            @if(!empty($cartRoom['extra_pillows']))
                                                <li>Bantal: {{ $cartRoom['extra_pillows'] }} pcs</li>
                                            @endif
                                            @if(!empty($cartRoom['extra_bolsters']))
                                                <li>Guling: {{ $cartRoom['extra_bolsters'] }} pcs</li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif

                                <div class="mt-4 flex justify-between items-center">
                                    <div>
                                        <span class="text-xs text-gray-400 block uppercase">Paket Layanan</span>
                                        <span class="font-semibold text-slate-700">
                                            @if($cartRoom['package_type'] == 'room_only')
                                                Room Only (Hanya Kamar)
                                            @elseif($cartRoom['package_type'] == 'include_breakfast')
                                                Include Breakfast
                                            @elseif($cartRoom['package_type'] == 'full_board')
                                                Full Board (Kamar + Restoran)
                                            @endif
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs text-gray-400 block uppercase">Harga Kamar</span>
                                        <span class="text-lg font-bold text-brand-dark">Rp {{ number_format($cartRoom['total_price'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Food Items Card -->
                        @if(!empty($cartFoods))
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                                <div class="border-b border-gray-100 pb-3 mb-4">
                                    <span class="bg-amber-50 text-amber-600 text-xs font-semibold px-2.5 py-1 rounded">Restaurant Order</span>
                                    <h3 class="text-lg font-serif font-semibold text-brand-dark mt-2">Daftar Menu Restoran</h3>
                                </div>

                                <div class="divide-y divide-gray-100">
                                    @foreach($cartFoods as $key => $item)
                                        <div class="py-4 flex items-center justify-between gap-4">
                                            <div class="flex items-center gap-4">
                                                @if($item['foto_url'])
                                                    <img src="{{ $item['foto_url'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded-lg border border-gray-200">
                                                @else
                                                    <div class="w-16 h-16 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400">
                                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h4 class="font-semibold text-slate-800">{{ $item['name'] }}</h4>
                                                    <p class="text-sm text-gray-500">Rp {{ number_format($item['price'], 0, ',', '.') }} x {{ $item['quantity'] }}</p>
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-center gap-4">
                                                <span class="font-bold text-slate-800 text-right">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                                                <form action="{{ route('cart.remove', ['type' => 'food', 'key' => $key]) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-red-400 hover:text-red-600 p-1.5 rounded-full hover:bg-red-50 transition" title="Hapus Item">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>

                    <!-- Right: Checkout Form & Total -->
                    <div class="lg:col-span-5">
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                            <h3 class="text-lg font-serif font-semibold text-brand-dark border-b border-gray-100 pb-3 mb-6">Ringkasan & Checkout</h3>

                            <form action="{{ route('cart.checkout') }}" method="POST" class="space-y-6">
                                @csrf

                                <!-- Guest Info Section -->
                                <div class="space-y-4">
                                    <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-400">Informasi Pelanggan</h4>
                                    
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                                        <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light text-sm">
                                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-500 text-xs" />
                                    </div>

                                    @if($cartRoom)
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
                                                <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light text-sm">
                                                <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-xs" />
                                            </div>
                                            <div>
                                                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
                                                <input type="text" name="phone" id="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light text-sm">
                                                <x-input-error :messages="$errors->get('phone')" class="mt-1 text-red-500 text-xs" />
                                            </div>
                                        </div>

                                        <div>
                                            <label for="identity_number" class="block text-sm font-medium text-slate-700 mb-1">No. Identitas (KTP/Paspor)</label>
                                            <input type="text" name="identity_number" id="identity_number" value="{{ old('identity_number') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light text-sm">
                                            <x-input-error :messages="$errors->get('identity_number')" class="mt-1 text-red-500 text-xs" />
                                        </div>

                                        <div>
                                            <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                                            <textarea name="address" id="address" rows="3" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light text-sm">{{ old('address') }}</textarea>
                                            <x-input-error :messages="$errors->get('address')" class="mt-1 text-red-500 text-xs" />
                                        </div>
                                    @else
                                        <div>
                                            <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
                                            <input type="text" name="phone" id="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light text-sm">
                                            <x-input-error :messages="$errors->get('phone')" class="mt-1 text-red-500 text-xs" />
                                        </div>
                                    @endif
                                </div>

                                <!-- Payment Method Section -->
                                <div class="space-y-4 pt-4 border-t border-gray-100">
                                    <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-400">Metode Pembayaran</h4>
                                    
                                    <div>
                                        <select name="payment_method" id="payment_method" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light text-sm bg-white">
                                            <option value="" disabled selected>Pilih Metode...</option>
                                            <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Bank Transfer (Otomatis)</option>
                                            <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Kartu Kredit</option>
                                            <option value="e_wallet" {{ old('payment_method') == 'e_wallet' ? 'selected' : '' }}>QRIS & E-Wallet (GoPay, OVO, dll)</option>
                                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Bayar di Tempat (Cash)</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('payment_method')" class="mt-1 text-red-500 text-xs" />
                                    </div>
                                </div>

                                <!-- Totals Display -->
                                <div class="pt-6 border-t border-gray-100 space-y-3">
                                    @if($cartRoom)
                                        <div class="flex justify-between text-sm text-gray-500">
                                            <span>Subtotal Kamar</span>
                                            <span>Rp {{ number_format($cartRoom['total_price'], 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    @if(!empty($cartFoods))
                                        @php
                                            $foodSubtotal = 0;
                                            foreach($cartFoods as $item) {
                                                $foodSubtotal += $item['price'] * $item['quantity'];
                                            }
                                        @endphp
                                        <div class="flex justify-between text-sm text-gray-500">
                                            <span>Subtotal Restoran</span>
                                            <span>Rp {{ number_format($foodSubtotal, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="flex justify-between items-center pt-3 border-t border-dashed border-gray-200">
                                        <span class="text-base font-bold text-slate-800">Total Pembayaran</span>
                                        <span id="automatic-total-price" class="text-2xl font-bold text-brand-dark">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <div class="pt-4">
                                    <button type="submit" class="w-full bg-brand-dark hover:bg-brand-light text-white font-semibold py-4 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 text-center text-sm uppercase tracking-wider">
                                        Konfirmasi & Checkout
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            @endif

        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-6 text-center">
        <p class="text-sm text-gray-500">&copy; {{ date('Y') }} Cendana Resort & Spa. Seluruh hak cipta dilindungi.</p>
    </footer>
</body>
</html>
