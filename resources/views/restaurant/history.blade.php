<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Reservasi Restoran Anda - Cendana Bistro & Lounge</title>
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

    <!-- History Container -->
    <main class="flex-1 max-w-5xl w-full mx-auto px-6 py-12">
        <div class="mb-8">
            <span class="text-brand-light uppercase tracking-widest text-xs font-bold block mb-1">Your Reservation History</span>
            <h1 class="text-3xl font-serif font-bold text-brand-dark">Riwayat Reservasi Meja</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar semua reservasi meja restoran Anda di Cendana Bistro & Lounge.</p>
        </div>

        <div class="bg-white rounded-xl shadow-elegant border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs font-semibold uppercase tracking-wider whitespace-nowrap">
                            <th class="px-6 py-4">Kode Reservasi</th>
                            <th class="px-6 py-4">Nama Pelanggan</th>
                            <th class="px-6 py-4">Tanggal & Waktu</th>
                            <th class="px-6 py-4">Jumlah Tamu</th>
                            <th class="px-6 py-4">Nomor Meja</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($reservations as $reservation)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 font-mono font-bold text-brand-dark whitespace-nowrap">
                                    {{ $reservation->reservation_code }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-800">
                                    {{ $reservation->name }}<br>
                                    <span class="text-xs text-slate-400 font-normal">{{ $reservation->phone }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                                    {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}<br>
                                    <span class="text-xs">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->reservation_time)->addHours(3)->format('H:i') }} WIB</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-700">
                                    {{ $reservation->guests_count }} Orang
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($reservation->table_number)
                                        <span class="font-mono bg-slate-100 text-slate-700 px-2.5 py-1 rounded text-xs font-semibold">Meja {{ $reservation->table_number }}</span>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum ditentukan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($reservation->status === 'pending')
                                        <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-0.5 rounded-full text-xs font-medium">Pending</span>
                                    @elseif($reservation->status === 'confirmed')
                                        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 rounded-full text-xs font-medium">Confirmed</span>
                                    @elseif($reservation->status === 'completed')
                                        <span class="bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-0.5 rounded-full text-xs font-medium">Completed</span>
                                    @else
                                        <span class="bg-red-50 text-red-700 border border-red-200 px-2.5 py-0.5 rounded-full text-xs font-medium">Cancelled</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('restaurant.reservation.receipt', $reservation->reservation_code) }}" class="text-brand-light hover:text-brand-dark font-semibold text-xs uppercase tracking-wider">
                                        Lihat Struk &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400 italic">
                                    Anda belum memiliki riwayat reservasi meja.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6 text-center">
        <p class="text-xs text-slate-400">&copy; {{ date('Y') }} Cendana Resort & Spa. Seluruh hak cipta dilindungi.</p>
    </footer>

</body>
</html>
