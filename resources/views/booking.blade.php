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
            &larr; Kembali
        </a>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl md:text-4xl font-serif font-semibold text-brand-dark mb-3">Reservasi Kamar</h1>
                <p class="text-gray-500">Silakan lengkapi formulir di bawah ini untuk memesan penginapan Anda.</p>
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
                <form action="{{ route('book.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow-sm border border-slate-100">
                    @csrf

                <div class="grid md:grid-cols-2 gap-10">
                    <!-- Left: Guest Info -->
                    <div>
                        <h2 class="text-lg font-serif font-semibold text-brand-dark border-b border-gray-100 pb-2 mb-6">Informasi Tamu</h2>
                        
                        <div class="space-y-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
                                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                </div>
                            </div>

                            <div>
                                <label for="identity_number" class="block text-sm font-medium text-slate-700 mb-1">No. Identitas (KTP/Paspor)</label>
                                <input type="text" name="identity_number" id="identity_number" value="{{ old('identity_number') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>

                            <div>
                                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                                <textarea name="address" id="address" rows="3" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Booking Details -->
                    <div>
                        <h2 class="text-lg font-serif font-semibold text-brand-dark border-b border-gray-100 pb-2 mb-6">Detail Pemesanan</h2>
                        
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
                                <input type="number" name="guests_count" id="guests_count" value="{{ old('guests_count', 1) }}" min="1" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="check_in" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Check-in</label>
                                    <input type="date" name="check_in" id="check_in" value="{{ old('check_in') }}" required min="{{ date('Y-m-d') }}" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                </div>
                                <div>
                                    <label for="check_out" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Check-out</label>
                                    <input type="date" name="check_out" id="check_out" value="{{ old('check_out') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                </div>
                            </div>

                            <div>
                                <label for="payment_method" class="block text-sm font-medium text-slate-700 mb-1">Metode Pembayaran</label>
                                <select name="payment_method" id="payment_method" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                                    <option value="" disabled selected>Pilih Metode...</option>
                                    <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Kartu Kredit</option>
                                    <option value="e_wallet" {{ old('payment_method') == 'e_wallet' ? 'selected' : '' }}>QRIS & E-Wallet (OVO, GoPay, dll)</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Bayar di Tempat (Cash)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-10 pt-6 border-t border-gray-100">
                            <button type="submit" class="w-full bg-brand-dark hover:bg-brand-light text-white font-semibold tracking-wider uppercase text-sm py-4 rounded-md transition-colors shadow-lg">
                                Konfirmasi & Pesan Sekarang
                            </button>
                            <p class="text-xs text-center text-gray-400 mt-3">Pembayaran akan diverifikasi oleh sistem. Anda akan menerima panduan pembayaran setelah pesanan dibuat.</p>
                        </div>
                    </div>
                </div>
                </form>
            </div>

            <div id="tab-restaurant" class="hidden">
                <form action="{{ route('book.restaurant.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow-sm border border-slate-100 max-w-2xl mx-auto">
                    @csrf
                    <h2 class="text-lg font-serif font-semibold text-brand-dark border-b border-gray-100 pb-2 mb-6">Detail Reservasi Restoran</h2>
                    
                    <div class="space-y-5">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="rest_name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" id="rest_name" value="{{ old('name') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>
                            <div>
                                <label for="rest_phone" class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
                                <input type="text" name="phone" id="rest_phone" value="{{ old('phone') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="reservation_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Kedatangan</label>
                                <input type="date" name="reservation_date" id="reservation_date" value="{{ old('reservation_date') }}" required min="{{ date('Y-m-d') }}" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>
                            <div>
                                <label for="reservation_time" class="block text-sm font-medium text-slate-700 mb-1">Jam Kedatangan</label>
                                <input type="time" name="reservation_time" id="reservation_time" value="{{ old('reservation_time') }}" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                            </div>
                        </div>

                        <div>
                            <label for="rest_guests_count" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Orang</label>
                            <input type="number" name="guests_count" id="rest_guests_count" value="{{ old('guests_count', 1) }}" min="1" required class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">
                        </div>

                        <div>
                            <label for="note" class="block text-sm font-medium text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                            <textarea name="note" id="note" rows="3" class="w-full rounded-md border-slate-300 shadow-sm border px-4 py-2.5 focus:ring-brand-light focus:border-brand-light">{{ old('note') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <button type="submit" class="w-full bg-brand-dark hover:bg-brand-light text-white font-semibold tracking-wider uppercase text-sm py-4 rounded-md transition-colors shadow-lg">
                            Pesan Meja Restoran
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

        const roomTypesData = @json($roomTypes);
        const roomTypeSelect = document.getElementById('room_type_id');
        const roomSelect = document.getElementById('room_id');
        const oldRoomId = "{{ old('room_id') }}";

        roomTypeSelect.addEventListener('change', function() {
            const typeId = this.value;
            roomSelect.innerHTML = '<option value="" disabled selected>Pilih Lantai & Nomor Kamar...</option>';
            
            const selectedType = roomTypesData.find(t => t.id == typeId);
            if (selectedType && selectedType.rooms && selectedType.rooms.length > 0) {
                selectedType.rooms.forEach(room => {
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
                roomSelect.innerHTML = '<option value="" disabled selected>Tidak ada kamar kosong...</option>';
            }
        });

        // Trigger change if already selected
        if (roomTypeSelect.value) {
            roomTypeSelect.dispatchEvent(new Event('change'));
        }
    </script>
</body>
</html>
