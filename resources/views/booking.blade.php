<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemesanan Kamar - Cendana Resort</title>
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

<body class="bg-[#fafafa] text-slate-700 antialiased min-h-screen flex flex-col font-sans">
    
    <!-- Navbar -->
    <nav class="flex items-center justify-between px-6 lg:px-12 py-5 bg-white shadow-sm border-b border-gray-100">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 text-brand-light font-bold text-xl leading-tight group cursor-pointer">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4 10h3v7H4zM10 10h3v7h-3zM2 19h20v3H2zM14 10h3v7h-3zM12 2L2 7l1 2 9-5 9 5 1-2z"/>
            </svg>
            <span class="tracking-wider uppercase text-sm">Cendana<br><span class="text-xs font-medium text-gray-500">Resort & Spa</span></span>
        </a>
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
            <a href="{{ route('landing') }}" class="text-sm font-semibold text-gray-500 hover:text-brand-light uppercase tracking-widest transition-colors">
                &larr; Kembali
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl md:text-4xl font-serif font-semibold text-brand-dark mb-3">Reservasi Kamar</h1>
                <p class="text-gray-500">Silakan lengkapi formulir di bawah ini untuk menambahkan kamar ke keranjang belanja Anda.</p>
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

            <div class="flex justify-center mb-8">
                <div class="bg-white rounded-lg p-1 shadow-sm inline-flex border border-slate-100">
                    <button type="button" id="btn-tab-room" class="px-6 py-2.5 rounded-md text-sm font-semibold transition-all bg-brand-light text-white shadow-md">Reservasi Kamar</button>
                    <button type="button" id="btn-tab-restaurant" class="px-6 py-2.5 rounded-md text-sm font-semibold transition-all text-gray-500 hover:text-brand-dark">Hanya Reservasi Restoran</button>
                </div>
            </div>

            <div id="tab-room">
                <form action="{{ route('cart.addRoom') }}" method="POST" class="bg-white p-8 rounded-xl shadow-sm border border-slate-100 max-w-xl mx-auto">
                    @csrf

                    <h2 class="text-lg font-serif font-semibold text-brand-dark border-b border-gray-100 pb-2 mb-6">Detail Pemesanan Kamar</h2>
                    
                    <div class="space-y-5">
                        <div>
                            <label for="room_type_id" class="block text-sm font-medium text-slate-700 mb-1">Tipe Kamar</label>
                            <select name="room_type_id" id="room_type_id" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                <option value="" disabled selected>Pilih Tipe Kamar...</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}" {{ (old('room_type_id') ?? request('type')) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }} - Rp {{ number_format($type->price, 0, ',', '.') }} / malam
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="room_id" class="block text-sm font-medium text-slate-700 mb-1">Lantai & Nomor Kamar</label>
                            <select name="room_id" id="room_id" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                <option value="" disabled selected>Pilih Tipe Kamar Terlebih Dahulu...</option>
                            </select>
                        </div>

                        <div>
                            <label for="package_type" class="block text-sm font-medium text-slate-700 mb-1">Paket Layanan</label>
                            <select name="package_type" id="package_type" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                <option value="room_only" {{ old('package_type') == 'room_only' ? 'selected' : '' }}>Room Only (Hanya Kamar)</option>
                                <option value="include_breakfast" {{ old('package_type') == 'include_breakfast' ? 'selected' : '' }}>Include Breakfast (+ Rp 50.000 / orang / malam)</option>
                                <option value="full_board" {{ old('package_type') == 'full_board' ? 'selected' : '' }}>Full Board (Kamar + Restoran) (+ Rp 150.000 / orang / malam)</option>
                            </select>
                        </div>

                        <div>
                            <label for="guests_count" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Tamu</label>
                            <input type="number" name="guests_count" id="guests_count" value="{{ old('guests_count', 1) }}" min="1" max="5" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            <p class="text-xs text-gray-400 mt-1">Maksimal 5 orang per kamar.</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="check_in" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Check-in</label>
                                <input type="date" name="check_in" id="check_in" value="{{ old('check_in', request('check_in', date('Y-m-d'))) }}" required min="{{ date('Y-m-d') }}" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>
                            <div>
                                <label for="check_out" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Check-out</label>
                                <input type="date" name="check_out" id="check_out" value="{{ old('check_out', request('check_out', date('Y-m-d', strtotime('+1 day')))) }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="check_in_time" class="block text-sm font-medium text-slate-700 mb-1">Jam Check-in (Estimasi)</label>
                                <input type="time" name="check_in_time" id="check_in_time" value="{{ old('check_in_time', '14:00') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                <p class="text-xs text-gray-400 mt-1">Standard check-in dimulai dari jam 14:00.</p>
                            </div>
                            <div>
                                <label for="check_out_time" class="block text-sm font-medium text-slate-700 mb-1">Jam Check-out (Otomatis)</label>
                                <input type="time" name="check_out_time" id="check_out_time" value="{{ old('check_out_time', '12:00') }}" readonly class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 bg-slate-50 focus:ring-brand-light focus:border-brand-light">
                                <p class="text-xs text-gray-400 mt-1">Standard check-out maksimal jam 12:00.</p>
                            </div>
                        </div>

                        <!-- Extra Amenities Section -->
                        <div class="pt-4 border-t border-gray-100 mt-4">
                            <h3 class="text-sm font-semibold text-slate-800 mb-3">Layanan Tambahan (Opsional)</h3>
                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <label for="extra_beds" class="block text-xs font-medium text-slate-500 mb-1">Extra Bed (Maks 1 - Rp 100k/mlm)</label>
                                    <select name="extra_beds" id="extra_beds" class="w-full rounded-md border-slate-300 shadow-sm border px-3 py-2 text-sm focus:ring-brand-light focus:border-brand-light">
                                        <option value="0" {{ old('extra_beds') == 0 ? 'selected' : '' }}>0</option>
                                        <option value="1" {{ old('extra_beds') == 1 ? 'selected' : '' }}>1</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="extra_pillows" class="block text-xs font-medium text-slate-500 mb-1">Bantal (Maks 2 - Rp 25k/mlm)</label>
                                    <select name="extra_pillows" id="extra_pillows" class="w-full rounded-md border-slate-300 shadow-sm border px-3 py-2 text-sm focus:ring-brand-light focus:border-brand-light">
                                        <option value="0" {{ old('extra_pillows') == 0 ? 'selected' : '' }}>0</option>
                                        <option value="1" {{ old('extra_pillows') == 1 ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ old('extra_pillows') == 2 ? 'selected' : '' }}>2</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="extra_bolsters" class="block text-xs font-medium text-slate-500 mb-1">Guling (Maks 2 - Rp 25k/mlm)</label>
                                    <select name="extra_bolsters" id="extra_bolsters" class="w-full rounded-md border-slate-300 shadow-sm border px-3 py-2 text-sm focus:ring-brand-light focus:border-brand-light">
                                        <option value="0" {{ old('extra_bolsters') == 0 ? 'selected' : '' }}>0</option>
                                        <option value="1" {{ old('extra_bolsters') == 1 ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ old('extra_bolsters') == 2 ? 'selected' : '' }}>2</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <button type="submit" class="w-full bg-brand-dark hover:bg-brand-light text-white font-semibold tracking-wider uppercase text-sm py-4 rounded-md transition-colors shadow-lg">
                            Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            </div>

            <div id="tab-restaurant" class="hidden">
                <form action="{{ route('book.restaurant.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow-sm border border-slate-100 max-w-2xl mx-auto">
                    @csrf
                    <h2 class="text-lg font-serif font-semibold text-brand-dark border-b border-gray-100 pb-2 mb-6">Detail Reservasi Restoran</h2>
                    
                    <div class="space-y-5">
                        <!-- Pilihan tanggal & jam reservasi -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="reservation_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Reservasi</label>
                                <input type="date" name="reservation_date" id="reservation_date" value="{{ old('reservation_date') }}" required min="{{ date('Y-m-d') }}" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>
                            <div>
                                <label for="reservation_time" class="block text-sm font-medium text-slate-700 mb-1">Jam Reservasi</label>
                                <input type="time" name="reservation_time" id="reservation_time" value="{{ old('reservation_time') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>
                        </div>

                        <!-- Jumlah tamu & Pilihan meja (opsional) -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="rest_guests_count" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Tamu</label>
                                <input type="number" name="guests_count" id="rest_guests_count" value="{{ old('guests_count', 1) }}" min="1" max="10" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                <p id="guest-limit-hint" class="text-[10px] text-slate-400 mt-1">Batas kapasitas tamu menyesuaikan tipe meja.</p>
                            </div>
                            <div>
                                <label for="table_number" class="block text-sm font-medium text-slate-700 mb-1">Pilihan Tipe Meja (Opsional)</label>
                                <select name="table_number" id="table_number" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                    <option value="">Pilih Otomatis (Rekomendasi Staf)</option>
                                    <option value="Fine Dining (Maks. 4 Orang)" {{ old('table_number') == 'Fine Dining (Maks. 4 Orang)' ? 'selected' : '' }}>Fine Dining (Maks. 4 Orang)</option>
                                    <option value="Family (Maks. 6 Orang)" {{ old('table_number') == 'Family (Maks. 6 Orang)' ? 'selected' : '' }}>Family (Maks. 6 Orang)</option>
                                    <option value="VIP (Maks. 10 Orang)" {{ old('table_number') == 'VIP (Maks. 10 Orang)' ? 'selected' : '' }}>VIP (Maks. 10 Orang)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Permintaan khusus -->
                        <div>
                            <label for="note" class="block text-sm font-medium text-slate-700 mb-1">Permintaan Khusus</label>
                            <textarea name="note" id="note" rows="2" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light" placeholder="Misalnya dekorasi ulang tahun, kursi bayi, atau alergi makanan">{{ old('note') }}</textarea>
                        </div>

                        <!-- Data pemesan -->
                        <div class="border-t border-gray-100 pt-4">
                            <h3 class="text-sm font-semibold text-brand-dark mb-3 uppercase tracking-wider">Data Pemesan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="rest_name" class="block text-xs font-semibold text-slate-500 mb-1 uppercase">Nama Pelanggan</label>
                                    <input type="text" name="name" id="rest_name" value="{{ old('name', auth()->user()->name ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2 focus:ring-brand-light focus:border-brand-light text-sm">
                                </div>
                                <div>
                                    <label for="rest_phone" class="block text-xs font-semibold text-slate-500 mb-1 uppercase">Nomor Telepon</label>
                                    <input type="text" name="phone" id="rest_phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2 focus:ring-brand-light focus:border-brand-light text-sm">
                                </div>
                                <div>
                                    <label for="rest_email" class="block text-xs font-semibold text-slate-500 mb-1 uppercase">Email</label>
                                    <input type="email" name="email" id="rest_email" value="{{ old('email', auth()->user()->email ?? '') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2 focus:ring-brand-light focus:border-brand-light text-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <button type="submit" class="w-full bg-brand-dark hover:bg-brand-light text-white font-semibold tracking-wider uppercase text-sm py-4 rounded-md transition-colors shadow-lg">
                            Konfirmasi Reservasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-6 text-center">
        <p class="text-sm text-gray-500">&copy; {{ date('Y') }} Cendana Resort & Spa. Seluruh hak cipta dilindungi.</p>
    </footer>

    <script>
        const btnTabRoom = document.getElementById('btn-tab-room');
        const btnTabRestaurant = document.getElementById('btn-tab-restaurant');
        const tabRoom = document.getElementById('tab-room');
        const tabRestaurant = document.getElementById('tab-restaurant');

        btnTabRoom.addEventListener('click', () => {
            tabRoom.classList.remove('hidden');
            tabRestaurant.classList.add('hidden');
            btnTabRoom.classList.add('bg-brand-light', 'text-white', 'shadow-md');
            btnTabRoom.classList.remove('text-gray-500', 'hover:text-brand-dark');
            btnTabRestaurant.classList.remove('bg-brand-light', 'text-white', 'shadow-md');
            btnTabRestaurant.classList.add('text-gray-500', 'hover:text-brand-dark');
        });

        btnTabRestaurant.addEventListener('click', () => {
            tabRestaurant.classList.remove('hidden');
            tabRoom.classList.add('hidden');
            btnTabRestaurant.classList.add('bg-brand-light', 'text-white', 'shadow-md');
            btnTabRestaurant.classList.remove('text-gray-500', 'hover:text-brand-dark');
            btnTabRoom.classList.remove('bg-brand-light', 'text-white', 'shadow-md');
            btnTabRoom.classList.add('text-gray-500', 'hover:text-brand-dark');
        });

        // Auto select tab from URL query parameter
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'restaurant') {
            btnTabRestaurant.click();
        }

        const roomTypeSelect = document.getElementById('room_type_id');
        const roomSelect = document.getElementById('room_id');
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');
        const oldRoomId = "{{ old('room_id') }}";

        function fetchAvailableRooms() {
            const typeId = roomTypeSelect.value;
            const checkIn = checkInInput.value;
            const checkOut = checkOutInput.value;

            if (!typeId || !checkIn || !checkOut) {
                roomSelect.innerHTML = '<option value="" disabled selected>Pilih Tipe Kamar & Tanggal Terlebih Dahulu...</option>';
                return;
            }

            roomSelect.innerHTML = '<option value="" disabled selected>Memeriksa ketersediaan...</option>';

            fetch(`/api/available-rooms?room_type_id=${typeId}&check_in=${checkIn}&check_out=${checkOut}`)
                .then(res => res.json())
                .then(rooms => {
                    roomSelect.innerHTML = '<option value="" disabled selected>Pilih Lantai & Nomor Kamar...</option>';
                    if (rooms.length > 0) {
                        rooms.forEach(room => {
                            const floor = room.room_number.toString().substring(0, 1);
                            const option = document.createElement('option');
                            option.value = room.id;
                            option.textContent = `Lantai ${floor} - Kamar ${room.room_number}`;
                            if (room.id == oldRoomId) {
                                option.selected = true;
                            }
                            roomSelect.appendChild(option);
                        });
                    } else {
                        roomSelect.innerHTML = '<option value="" disabled selected>Tidak ada kamar kosong untuk tanggal tersebut...</option>';
                    }
                })
                .catch(err => {
                    console.error(err);
                    roomSelect.innerHTML = '<option value="" disabled selected>Gagal memuat kamar...</option>';
                });
        }

        roomTypeSelect.addEventListener('change', fetchAvailableRooms);
        checkInInput.addEventListener('change', fetchAvailableRooms);
        checkOutInput.addEventListener('change', fetchAvailableRooms);

        // Trigger loading if room type is pre-selected
        if (roomTypeSelect.value) {
            fetchAvailableRooms();
        }

        // Auto Checkout Date based on Checkin Date
        checkInInput.addEventListener('change', function() {
            if (this.value) {
                const checkInDate = new Date(this.value);
                // Add 1 day
                checkInDate.setDate(checkInDate.getDate() + 1);
                
                // Format to YYYY-MM-DD
                const yyyy = checkInDate.getFullYear();
                let mm = checkInDate.getMonth() + 1;
                let dd = checkInDate.getDate();
                if (mm < 10) mm = '0' + mm;
                if (dd < 10) dd = '0' + dd;
                
                const minCheckOutStr = `${yyyy}-${mm}-${dd}`;
                checkOutInput.min = minCheckOutStr;
                
                // Set value if empty or older than check-in
                if (!checkOutInput.value || checkOutInput.value <= this.value) {
                    checkOutInput.value = minCheckOutStr;
                }
            }
        });

        // Dynamic capacity limit based on table choice
        const tableSelect = document.getElementById('table_number');
        const restGuestsInput = document.getElementById('rest_guests_count');
        const guestLimitHint = document.getElementById('guest-limit-hint');

        function updateGuestLimit() {
            const tableVal = tableSelect.value;
            let maxGuests = 10; // Default max is 10 for VIP or automatic
            let tableTypeName = "Pilih Otomatis";

            if (tableVal.includes("Fine Dining")) {
                maxGuests = 4;
                tableTypeName = "Fine Dining";
            } else if (tableVal.includes("Family")) {
                maxGuests = 6;
                tableTypeName = "Family";
            } else if (tableVal.includes("VIP")) {
                maxGuests = 10;
                tableTypeName = "VIP";
            }

            restGuestsInput.max = maxGuests;
            guestLimitHint.innerHTML = `Batas kapasitas tipe meja <strong>${tableTypeName}</strong> adalah <strong>${maxGuests} orang</strong>.`;
            
            // Adjust value if it exceeds max
            if (parseInt(restGuestsInput.value) > maxGuests) {
                restGuestsInput.value = maxGuests;
            }
        }

        tableSelect.addEventListener('change', updateGuestLimit);
        // Run once on load
        updateGuestLimit();
    </script>
</body>
</html>
