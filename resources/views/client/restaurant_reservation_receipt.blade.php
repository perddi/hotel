<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Reservasi Restoran - {{ $reservation->reservation_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600|playfair-display:400,500,600,700&display=swap" rel="stylesheet" />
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
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background-color: white !important; }
        }
    </style>
</head>
<body class="bg-slate-100 font-sans text-slate-800 flex items-center justify-center min-h-screen p-4">

    <div class="max-w-md w-full">
        <!-- Back Button -->
        <a href="{{ route('client.notifications') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-brand-dark mb-4 transition-colors no-print">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Notifikasi
        </a>

        <!-- Receipt Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden relative border border-slate-200">
            <!-- Header -->
            <div class="bg-brand-dark text-white p-6 text-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>
                <h1 class="text-2xl font-serif font-bold tracking-widest uppercase mb-1 relative z-10">Cendana</h1>
                <p class="text-xs text-brand-light/80 font-medium tracking-widest uppercase relative z-10">Resort & Spa &bull; Restoran</p>
            </div>

            <!-- Content -->
            <div class="p-6 md:p-8">
                <div class="text-center mb-8">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Kode Reservasi</p>
                    <div class="text-3xl font-mono font-bold text-slate-800 tracking-widest bg-slate-50 py-3 rounded-lg border border-slate-100">
                        {{ $reservation->reservation_code }}
                    </div>
                </div>

                <div class="flex justify-between items-center text-xs text-slate-500 mb-6 border-b border-slate-100 pb-4">
                    <div>
                        <p class="mb-1"><span class="font-semibold text-slate-700">Tanggal Dibuat:</span> {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y H:i') }}</p>
                        <p><span class="font-semibold text-slate-700">Nama Tamu:</span> {{ $reservation->name }}</p>
                        <p><span class="font-semibold text-slate-700">No. Telepon:</span> {{ $reservation->phone }}</p>
                    </div>
                    <div class="text-right">
                        <p class="mb-1"><span class="font-semibold text-slate-700">Status:</span> <span class="capitalize text-emerald-600 font-bold">{{ str_replace('_', ' ', $reservation->status) }}</span></p>
                    </div>
                </div>

                <div class="mb-6">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Rincian Reservasi Meja</p>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3 rounded text-xs border border-slate-100">
                            <div>
                                <p class="text-slate-400 font-semibold mb-1">Tanggal Kedatangan</p>
                                <p class="text-slate-800 font-medium">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400 font-semibold mb-1">Jam Kedatangan</p>
                                <p class="text-slate-800 font-medium">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}</p>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-start text-xs">
                            <p class="text-slate-500">Jumlah Tamu:</p>
                            <p class="font-medium text-slate-800">{{ $reservation->guests_count }} Orang</p>
                        </div>

                        @if($reservation->note)
                        <div class="flex justify-between items-start text-xs mt-2 pt-2 border-t border-slate-100">
                            <p class="text-slate-500 w-1/3">Catatan:</p>
                            <p class="font-medium text-slate-800 text-right w-2/3 italic">"{{ $reservation->note }}"</p>
                        </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="bg-slate-50 p-6 text-center border-t border-slate-100">
                <svg class="w-8 h-8 mx-auto text-brand-light/50 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-xs text-slate-500 italic">Tunjukkan struk ini kepada staf restoran kami saat Anda tiba. Terima kasih!</p>
            </div>
        </div>

        <!-- Print & Download Buttons -->
        <div class="mt-6 flex gap-4 justify-center no-print">
            <button onclick="window.print()" class="px-6 py-2.5 bg-brand-dark hover:bg-brand-light text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak
            </button>
            <a href="{{ route('booking.restaurant.receipt.pdf', $reservation->reservation_code) }}" class="px-6 py-2.5 bg-brand-gold hover:bg-yellow-600 text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Unduh PDF
            </a>
        </div>
    </div>

</body>
</html>
