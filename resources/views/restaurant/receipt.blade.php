<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Reservasi Restoran #{{ $reservation->reservation_code }}</title>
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
    <nav class="flex items-center justify-between px-6 lg:px-12 py-5 bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-sm print:hidden">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 text-brand-light font-bold text-xl group cursor-pointer">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4 10h3v7H4zM10 10h3v7h-3zM2 19h20v3H2zM14 10h3v7h-3zM12 2L2 7l1 2 9-5 9 5 1-2z"/>
            </svg>
            <span class="tracking-wider uppercase text-sm">Cendana<br><span class="text-xs font-medium text-gray-500">Resort & Spa</span></span>
        </a>
        
        <a href="{{ route('restaurant.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-brand-light uppercase tracking-widest transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Restoran
        </a>
    </nav>

    <!-- Receipt Card -->
    <main class="flex-1 max-w-xl w-full mx-auto px-6 py-12">
        @if(session('success'))
            <div class="bg-emerald-500 text-white rounded-lg p-4 text-center text-sm font-semibold mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-elegant border border-slate-200 overflow-hidden relative">
            <!-- Cut border decoration -->
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-brand-light"></div>
            
            <div class="p-8 text-center border-b border-slate-100">
                <div class="w-12 h-12 bg-brand-accent rounded-full flex items-center justify-center mx-auto mb-3 text-brand-light">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h2 class="text-xs text-slate-400 font-semibold uppercase tracking-widest mb-1">Kode Reservasi Anda</h2>
                <div class="bg-brand-accent border-2 border-dashed border-brand-light/30 rounded-lg py-3 px-6 inline-block font-mono text-2xl font-bold text-brand-dark tracking-widest mb-4">
                    {{ $reservation->reservation_code }}
                </div>
                
                <div class="mb-4">
                    @if($reservation->status === 'pending')
                        <span class="bg-amber-100 text-amber-800 border border-amber-200 text-xs px-3 py-1 rounded-full font-semibold uppercase tracking-wider">Menunggu Konfirmasi</span>
                    @elseif($reservation->status === 'confirmed')
                        <span class="bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs px-3 py-1 rounded-full font-semibold uppercase tracking-wider">Dikonfirmasi</span>
                    @elseif($reservation->status === 'completed')
                        <span class="bg-blue-100 text-blue-800 border border-blue-200 text-xs px-3 py-1 rounded-full font-semibold uppercase tracking-wider">Selesai</span>
                    @else
                        <span class="bg-red-100 text-red-800 border border-red-200 text-xs px-3 py-1 rounded-full font-semibold uppercase tracking-wider">Dibatalkan</span>
                    @endif
                </div>

                <!-- QR Code (Bukti Reservasi) -->
                <div class="text-center my-4">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $reservation->reservation_code }}" alt="QR Code" class="mx-auto w-32 h-32 border p-2 bg-white rounded shadow-sm">
                    <p class="text-[10px] text-slate-400 mt-2">Scan QR Code sebagai bukti reservasi</p>
                </div>
            </div>

            <!-- Table Assignment Box -->
            <div class="bg-slate-50 px-8 py-5 border-b border-slate-100 text-center">
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block mb-1">Informasi Meja</span>
                @if($reservation->table_number)
                    <span class="text-xl font-bold text-brand-dark font-mono block">MEJA NOMOR: {{ $reservation->table_number }}</span>
                    <span class="text-[10px] text-emerald-600 block mt-1">Meja telah berhasil dialokasikan untuk kedatangan Anda.</span>
                @else
                    <span class="text-sm font-semibold text-amber-600 block">Menunggu Alokasi Meja</span>
                    <span class="text-[10px] text-slate-400 block mt-1">Nomor meja akan diberikan oleh admin saat konfirmasi.</span>
                @endif
            </div>

            <!-- Detail List -->
            <div class="p-8 space-y-4 text-sm">
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Nama Pelanggan</span>
                    <span class="font-semibold text-slate-800">{{ $reservation->name }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Nomor Telepon</span>
                    <span class="font-semibold text-slate-800">{{ $reservation->phone }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Email</span>
                    <span class="font-semibold text-slate-800">{{ $reservation->email ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Tanggal Reservasi</span>
                    <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Jam Reservasi</span>
                    <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->reservation_time)->addHours(3)->format('H:i') }} WIB</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Durasi Reservasi</span>
                    <span class="font-semibold text-brand-light">3 Jam (Hingga {{ \Carbon\Carbon::parse($reservation->reservation_time)->addHours(3)->format('H:i') }} WIB)</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Jumlah Tamu</span>
                    <span class="font-semibold text-slate-800">{{ $reservation->guests_count }} Orang</span>
                </div>
                <div class="py-2">
                    <span class="text-slate-400 block mb-1">Permintaan Khusus</span>
                    <div class="bg-slate-50 border border-slate-100 rounded-md p-3 text-xs text-slate-600 italic">
                        {{ $reservation->note ?? 'Tidak ada permintaan khusus.' }}
                    </div>
                </div>

                <!-- Reschedule & Cancel buttons (no-print) -->
                @if(in_array($reservation->status, ['pending', 'confirmed']))
                <div class="no-print mt-6 pt-6 border-t border-slate-200 space-y-4">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider text-left">Kelola Reservasi</p>
                    
                    <div class="flex gap-2">
                        <button type="button" onclick="document.getElementById('reschedule-box').classList.toggle('hidden')" class="flex-1 px-4 py-2.5 border border-brand-light text-brand-light hover:bg-brand-accent rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors">
                            Ubah Jadwal
                        </button>
                        
                        <form action="{{ route('restaurant.reservation.cancel', $reservation->reservation_code) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors">
                                Batalkan Reservasi
                            </button>
                        </form>
                    </div>

                    <div id="reschedule-box" class="hidden bg-slate-50 p-4 rounded-lg border border-slate-100 space-y-3 text-left">
                        <form action="{{ route('restaurant.reservation.reschedule', $reservation->reservation_code) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label for="new_date" class="block text-[10px] font-semibold text-slate-500 uppercase">Tanggal Reservasi Baru</label>
                                <input type="date" name="reservation_date" id="new_date" value="{{ $reservation->reservation_date }}" required min="{{ date('Y-m-d') }}" class="w-full rounded border-slate-300 px-3 py-1.5 text-xs focus:ring-brand-light focus:border-brand-light mt-1">
                            </div>
                            <div>
                                <label for="new_time" class="block text-[10px] font-semibold text-slate-500 uppercase">Jam Reservasi Baru</label>
                                <input type="time" name="reservation_time" id="new_time" value="{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}" required class="w-full rounded border-slate-300 px-3 py-1.5 text-xs focus:ring-brand-light focus:border-brand-light mt-1">
                            </div>
                            <button type="submit" class="w-full py-2 bg-brand-light hover:bg-brand-dark text-white rounded text-xs font-semibold uppercase tracking-wider transition-colors shadow">
                                Simpan Perubahan Jadwal
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>

            <!-- Print Actions -->
            <div class="bg-slate-50 p-6 border-t border-slate-100 flex gap-3 print:hidden">
                <button onclick="window.print()" class="flex-1 border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold py-2.5 rounded text-xs uppercase tracking-wider transition">
                    Cetak Struk
                </button>
                <a href="{{ route('restaurant.index') }}" class="flex-1 bg-brand-light hover:bg-brand-dark text-white text-center font-semibold py-2.5 rounded text-xs uppercase tracking-wider transition">
                    Kembali
                </a>
            </div>
        </div>
        
        <p class="text-center text-[10px] text-slate-400 mt-6 leading-relaxed">
            * Harap tunjukkan atau simpan kode reservasi ini untuk ditunjukkan kepada penerima tamu kami saat kedatangan di Cendana Bistro & Lounge.
        </p>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6 text-center print:hidden">
        <p class="text-xs text-slate-400">&copy; {{ date('Y') }} Cendana Resort & Spa. Seluruh hak cipta dilindungi.</p>
    </footer>

</body>
</html>
