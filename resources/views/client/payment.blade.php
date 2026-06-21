<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Cendana Resort</title>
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
    <!-- Midtrans Snap.js -->
    <script type="text/javascript"
            src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
@php
    $payment = $booking->payments->first();
    $totalAmount = $payment ? $payment->amount : $booking->total_price;
    $paymentMethod = $payment ? $payment->payment_method : null;
@endphp
<body class="bg-slate-50 font-sans text-slate-800 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full">
        <!-- Back Button -->
        <a href="{{ route('landing') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-brand-dark mb-4 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda
        </a>

        <!-- Payment Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100 relative">
            <div class="bg-brand-dark text-white p-6 text-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>
                <h1 class="text-2xl font-serif font-bold tracking-widest uppercase mb-1 relative z-10">Cendana</h1>
                <p class="text-xs text-brand-light/80 font-medium tracking-widest uppercase relative z-10">Penyelesaian Pembayaran</p>
            </div>

            <div class="p-8">
                <div class="text-center mb-8">
                    <p class="text-sm text-slate-500 mb-1">Total Tagihan</p>
                    <div class="text-4xl font-bold text-slate-800">
                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                    </div>
                    <p class="text-xs text-slate-400 mt-2 font-mono">Order ID: {{ $booking->booking_code }}</p>
                </div>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between items-center text-sm border-b border-slate-100 pb-3">
                        <span class="text-slate-500">Tamu</span>
                        <span class="font-medium text-slate-800">{{ $booking->guest->name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-slate-100 pb-3">
                        <span class="text-slate-500">Kamar</span>
                        <span class="font-medium text-slate-800">{{ $booking->room->roomType->name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-slate-100 pb-3">
                        <span class="text-slate-500">Durasi</span>
                        <span class="font-medium text-slate-800">
                            {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) }} Malam
                        </span>
                    </div>
                    @if($payment && $payment->restaurantOrder)
                        <div class="flex justify-between items-center text-sm border-b border-slate-100 pb-3">
                            <span class="text-slate-500">Pesanan Makanan</span>
                            <span class="font-medium text-slate-800">{{ $payment->restaurantOrder->order_code }}</span>
                        </div>
                    @endif
                </div>

                <div class="mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100 text-center">
                    <p class="text-xs text-slate-500 mb-3 font-medium uppercase tracking-wider">Metode Pembayaran Pilihan</p>
                    <div class="flex justify-center items-center gap-4 flex-col">
                        
                        @if($paymentMethod === 'e_wallet')
                            <!-- QRIS -->
                            <div class="flex flex-col items-center w-full">
                                <div class="flex items-center gap-1 text-slate-700 font-semibold text-sm mb-3">
                                    <svg class="w-5 h-5 text-brand-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 00-1 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    QRIS & E-Wallet (Simulasi)
                                </div>
                                <div class="p-4 bg-white border border-slate-200 rounded-xl w-full text-center flex flex-col items-center">
                                    <div class="mb-3 bg-red-600 text-white font-extrabold text-[10px] px-2.5 py-1 rounded uppercase tracking-widest">
                                        QRIS GPN
                                    </div>
                                    <div class="p-3 bg-white border-2 border-slate-100 rounded-lg shadow-sm">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=https://midtrans.com" alt="QRIS QR Code" class="w-40 h-40">
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-2 max-w-[220px] leading-relaxed">
                                        Scan QR Code simulasi di atas menggunakan kamera ponsel Anda untuk menyelesaikan pembayaran.
                                    </p>
                                </div>
                            </div>
                        @elseif($paymentMethod === 'transfer')
                            <!-- Bank Transfer -->
                            <div class="flex items-center gap-1 text-slate-700 font-semibold text-sm">
                                <svg class="w-5 h-5 text-brand-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                Bank Transfer Manual
                            </div>
                            
                            <!-- Static Bank Account Info -->
                            <div class="mt-4 p-4 bg-white border border-slate-200 rounded-lg w-full text-left">
                                <p class="text-xs text-slate-500 mb-3">Silakan transfer ke salah satu rekening berikut:</p>
                                <div class="mb-3 p-3 bg-slate-50 rounded border border-slate-100 flex items-center justify-between">
                                    <div>
                                        <p class="font-bold text-slate-800 text-lg">BCA - 1234567890</p>
                                        <p class="text-sm text-slate-600">a.n. Cendana Resort & Spa</p>
                                    </div>
                                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-xs">BCA</div>
                                </div>
                                <div class="mb-3 p-3 bg-slate-50 rounded border border-slate-100 flex items-center justify-between">
                                    <div>
                                        <p class="font-bold text-slate-800 text-lg">Mandiri - 0987654321</p>
                                        <p class="text-sm text-slate-600">a.n. Cendana Resort & Spa</p>
                                    </div>
                                    <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center font-bold text-xs">MND</div>
                                </div>
                                <p class="text-[11px] text-amber-600 mt-2 bg-amber-50 p-2 rounded leading-relaxed border border-amber-100">* Mohon transfer tepat sesuai nominal tagihan: <strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong>. Pesanan Anda akan dikonfirmasi oleh Admin setelah pembayaran diterima.</p>
                            </div>
                        @elseif($paymentMethod === 'credit_card')
                            <!-- Credit Card -->
                            <div class="flex items-center gap-1 text-slate-700 font-semibold text-sm">
                                <svg class="w-5 h-5 text-brand-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                Kartu Kredit
                            </div>
                        @else
                            <div class="flex items-center gap-1 text-slate-700 font-semibold text-sm">
                                Midtrans Payment Gateway
                            </div>
                        @endif
                    </div>
                </div>

                @if($paymentMethod === 'transfer')
                    <a href="{{ route('booking.receipt', $booking->booking_code) }}" class="w-full py-4 bg-brand-light hover:bg-brand-dark text-white rounded-xl font-medium tracking-wide transition-colors shadow-lg hover:shadow-xl flex justify-center items-center gap-2 text-center block">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Saya Sudah Transfer
                    </a>
                @elseif($paymentMethod === 'e_wallet')
                    <a href="{{ route('booking.receipt', $booking->booking_code) }}" class="w-full py-4 bg-brand-light hover:bg-brand-dark text-white rounded-xl font-medium tracking-wide transition-colors shadow-lg hover:shadow-xl flex justify-center items-center gap-2 text-center block">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Saya Sudah Bayar via QRIS
                    </a>
                @else
                    <button id="pay-button" class="w-full py-4 bg-brand-light hover:bg-brand-dark text-white rounded-xl font-medium tracking-wide transition-colors shadow-lg hover:shadow-xl flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        Selesaikan Pembayaran Sekarang
                    </button>
                    
                    <p class="text-center text-xs text-slate-400 mt-4 flex items-center justify-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Pembayaran aman didukung oleh Midtrans
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Script to trigger Midtrans Snap -->
    <script type="text/javascript">
      @if($paymentMethod !== 'transfer' && $paymentMethod !== 'e_wallet')
      document.getElementById('pay-button').onclick = function () {
        // SnapToken acquired from previous step
        snap.pay('{{ $snapToken }}', {
          // Optional
          onSuccess: function(result){
            // Redirect ke halaman receipt
            window.location.href = "{{ route('booking.receipt', $booking->booking_code) }}";
          },
          // Optional
          onPending: function(result){
            // Redirect ke halaman receipt juga (pembayaran masih pending tapi booking sudah tercatat)
            window.location.href = "{{ route('booking.receipt', $booking->booking_code) }}";
          },
          // Optional
          onError: function(result){
            window.location.href = "{{ route('landing') }}?payment=error";
          },
          onClose: function(){
            console.log('customer closed the popup without finishing the payment');
          }
        });
      };

      // Tampilkan popup Midtrans secara otomatis saat halaman dimuat
      window.addEventListener('load', function() {
        if(document.getElementById('pay-button')) {
            document.getElementById('pay-button').click();
        }
      });
      @endif
    </script>
</body>
</html>
