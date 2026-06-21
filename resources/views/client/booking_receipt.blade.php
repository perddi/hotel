<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Booking Kamar - {{ $booking->booking_code }}</title>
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
        <a href="{{ route('landing') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-brand-dark mb-4 transition-colors no-print">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda
        </a>

        <!-- Receipt Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden relative border border-slate-200">
            <!-- Header -->
            <div class="bg-brand-dark text-white p-6 text-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>
                <h1 class="text-2xl font-serif font-bold tracking-widest uppercase mb-1 relative z-10">Cendana</h1>
                <p class="text-xs text-brand-light/80 font-medium tracking-widest uppercase relative z-10">Resort & Spa &bull; Booking</p>
            </div>

@php
    $payment = $booking->payments->first();
    $restaurantOrder = $payment ? $payment->restaurantOrder : null;
@endphp

            <!-- Content -->
            <div class="p-6 md:p-8">
                <div class="text-center mb-8">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Kode Booking</p>
                    <div class="text-3xl font-mono font-bold text-slate-800 tracking-widest bg-slate-50 py-3 rounded-lg border border-slate-100">
                        {{ $booking->booking_code }}
                    </div>
                </div>

                <div class="flex justify-between items-center text-xs text-slate-500 mb-6 border-b border-slate-100 pb-4">
                    <div>
                        <p class="mb-1"><span class="font-semibold text-slate-700">Tanggal Pesan:</span> {{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y') }}</p>
                        <p><span class="font-semibold text-slate-700">Pelanggan:</span> {{ $booking->guest->name ?? ($booking->user->name ?? 'Tamu') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="mb-1"><span class="font-semibold text-slate-700">Status:</span> <span class="capitalize text-emerald-600 font-bold">{{ str_replace('_', ' ', $booking->status) }}</span></p>
                    </div>
                </div>

                <div class="mb-6">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Rincian Kamar</p>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $booking->room->roomType->name ?? 'Kamar Hotel' }}</p>
                                <p class="text-xs text-slate-500">Lantai {{ $booking->room->floor ?? '-' }} &bull; Kamar {{ $booking->room->number ?? $booking->room->room_number ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3 rounded text-xs border border-slate-100">
                            <div>
                                <p class="text-slate-400 font-semibold mb-1">Check-in</p>
                                <p class="text-slate-800 font-medium">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}
                                    @if($booking->check_in_time)
                                        ({{ \Carbon\Carbon::parse($booking->check_in_time)->format('H:i') }})
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-slate-400 font-semibold mb-1">Check-out</p>
                                <p class="text-slate-800 font-medium">
                                    {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                                    @if($booking->check_out_time)
                                        ({{ \Carbon\Carbon::parse($booking->check_out_time)->format('H:i') }})
                                    @else
                                        (12:00)
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-start text-xs">
                            <p class="text-slate-500">Durasi Menginap:</p>
                            <p class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) }} Malam</p>
                        </div>

                        <div class="flex justify-between items-start text-xs mt-2 border-t border-slate-100 pt-2">
                            <p class="text-slate-500">Paket Layanan:</p>
                            <p class="font-medium text-slate-800">
                                @if($booking->package_type === 'include_breakfast')
                                    Include Breakfast
                                @elseif($booking->package_type === 'full_board')
                                    Full Board (Kamar + Restoran)
                                @else
                                    Room Only
                                @endif
                                <span class="text-slate-400">({{ $booking->guests_count }} Orang)</span>
                        </div>

                        @if($booking->extra_beds > 0 || $booking->extra_pillows > 0 || $booking->extra_bolsters > 0)
                        <div class="flex justify-between items-start text-xs mt-2 border-t border-slate-100 pt-2">
                            <p class="text-slate-500">Tambahan Layanan:</p>
                            <p class="font-medium text-slate-800 text-right">
                                @if($booking->extra_beds > 0)
                                    Extra Bed ({{ $booking->extra_beds }})<br>
                                @endif
                                @if($booking->extra_pillows > 0)
                                    Bantal ({{ $booking->extra_pillows }} pcs)<br>
                                @endif
                                @if($booking->extra_bolsters > 0)
                                    Guling ({{ $booking->extra_bolsters }} pcs)<br>
                                @endif
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                @if($restaurantOrder && $restaurantOrder->orderDetails && $restaurantOrder->orderDetails->isNotEmpty())
                <div class="mb-6 border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Rincian Makanan Restoran</p>
                    
                    <div class="space-y-3">
                        @foreach($restaurantOrder->orderDetails as $detail)
                            <div class="flex justify-between items-start text-sm">
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $detail->menu->name }}</p>
                                    <p class="text-xs text-slate-500">Rp {{ number_format($detail->price, 0, ',', '.') }} x {{ $detail->quantity }}</p>
                                </div>
                                <p class="font-semibold text-slate-800">Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="border-t-2 border-dashed border-slate-200 pt-4 mb-2">
                    <div class="flex justify-between items-center">
                        <p class="text-sm font-bold text-slate-800 uppercase">Total Pembayaran</p>
                        <p class="text-xl font-bold text-brand-dark">Rp {{ number_format($payment ? $payment->amount : $booking->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-slate-50 p-6 text-center border-t border-slate-100">
                <svg class="w-8 h-8 mx-auto text-brand-light/50 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-xs text-slate-500 italic">Tunjukkan struk ini kepada resepsionis saat check-in. Terima kasih!</p>
            </div>
        </div>

        <!-- Print & Download Buttons -->
        <div class="mt-6 flex gap-4 justify-center no-print">
            <button onclick="window.print()" class="px-6 py-2.5 bg-brand-dark hover:bg-brand-light text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak
            </button>
            <a href="{{ route('booking.receipt.pdf', $booking->booking_code) }}" class="px-6 py-2.5 bg-brand-gold hover:bg-yellow-600 text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Unduh PDF
            </a>
        </div>
    </div>

</body>
</html>
