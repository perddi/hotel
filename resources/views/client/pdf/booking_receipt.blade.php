<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Struk Booking Kamar - {{ $booking->booking_code }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; font-size: 14px; margin: 0; padding: 0; }
        .receipt-container { width: 100%; max-width: 600px; margin: 0 auto; }
        .header { text-align: center; background-color: #1e3d34; color: #fff; padding: 30px; }
        .header h1 { margin: 0; font-size: 28px; text-transform: uppercase; letter-spacing: 2px; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #8ec3b0; text-transform: uppercase; letter-spacing: 1px; }
        .content { padding: 30px; }
        .code-box { text-align: center; margin-bottom: 30px; }
        .code-box p { font-size: 12px; color: #888; text-transform: uppercase; margin: 0 0 5px; font-weight: bold; }
        .code-box div { font-size: 24px; font-weight: bold; font-family: monospace; background: #f8f9fa; padding: 10px; border: 1px solid #eee; display: inline-block; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; }
        .details-table td { padding: 5px 0; }
        .section-title { font-size: 12px; font-weight: bold; text-transform: uppercase; color: #888; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 15px; margin-top: 20px;}
        .info-box { background-color: #f8f9fa; border: 1px solid #eee; padding: 15px; margin-bottom: 15px; }
        .info-table { width: 100%; font-size: 12px; }
        .info-table td { padding: 5px; }
        .info-table .label { color: #888; font-weight: bold; }
        .total-box { border-top: 2px dashed #ddd; padding-top: 15px; margin-top: 20px; text-align: right; }
        .total-box span { font-size: 16px; font-weight: bold; text-transform: uppercase; margin-right: 20px; color: #555;}
        .total-box strong { font-size: 20px; color: #1e3d34; }
        .footer { text-align: center; background-color: #f8f9fa; padding: 20px; font-size: 12px; color: #888; font-style: italic; border-top: 1px solid #eee; }
    </style>
</head>
@php
    $payment = $booking->payments->first();
    $restaurantOrder = $payment ? $payment->restaurantOrder : null;
@endphp
<body>
    <div class="receipt-container">
        <div class="header">
            <h1>Cendana</h1>
            <p>Resort & Spa &bull; Booking</p>
        </div>
        
        <div class="content">
            <div class="code-box">
                <p>Kode Booking</p>
                <div>{{ $booking->booking_code }}</div>
            </div>

            <table class="details-table">
                <tr>
                    <td><strong>Tanggal Pesan:</strong> {{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y') }}</td>
                    <td style="text-align: right;"><strong>Status:</strong> <span style="color: #059669; font-weight: bold; text-transform: capitalize;">{{ str_replace('_', ' ', $booking->status) }}</span></td>
                </tr>
                <tr>
                    <td colspan="2"><strong>Pelanggan:</strong> {{ $booking->guest->name ?? ($booking->user->name ?? 'Tamu') }}</td>
                </tr>
            </table>

            <div class="section-title">Rincian Kamar</div>
            
            <div style="margin-bottom: 10px;">
                <strong>{{ $booking->room->roomType->name ?? 'Kamar Hotel' }}</strong><br>
                <span style="font-size: 12px; color: #888;">Lantai {{ $booking->room->floor ?? '-' }} &bull; Kamar {{ $booking->room->number ?? $booking->room->room_number ?? '-' }}</span>
            </div>

            <div class="info-box">
                <table class="info-table">
                    <tr>
                        <td class="label">Check-in</td>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}
                            @if($booking->check_in_time)
                                ({{ \Carbon\Carbon::parse($booking->check_in_time)->format('H:i') }})
                            @endif
                        </td>
                        <td class="label">Check-out</td>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                            @if($booking->check_out_time)
                                ({{ \Carbon\Carbon::parse($booking->check_out_time)->format('H:i') }})
                            @else
                                (12:00)
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            <table class="details-table" style="margin-top: 10px;">
                <tr>
                    <td style="color: #888;">Durasi Menginap:</td>
                    <td style="text-align: right;"><strong>{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) }} Malam</strong></td>
                </tr>
                <tr>
                    <td style="color: #888; border-top: 1px solid #eee; padding-top: 10px;">Paket Layanan:</td>
                    <td style="text-align: right; border-top: 1px solid #eee; padding-top: 10px;">
                        <strong>
                            @if($booking->package_type === 'include_breakfast')
                                Include Breakfast
                            @elseif($booking->package_type === 'full_board')
                                Full Board
                            @else
                                Room Only
                            @endif
                        </strong>
                        <span style="color: #888;">({{ $booking->guests_count }} Orang)</span>
                </tr>
                @if($booking->extra_beds > 0 || $booking->extra_pillows > 0 || $booking->extra_bolsters > 0)
                <tr>
                    <td style="color: #888; border-top: 1px solid #eee; padding-top: 10px;">Tambahan Layanan:</td>
                    <td style="text-align: right; border-top: 1px solid #eee; padding-top: 10px;">
                        <strong>
                            @if($booking->extra_beds > 0)
                                Extra Bed ({{ $booking->extra_beds }})<br>
                            @endif
                            @if($booking->extra_pillows > 0)
                                Bantal ({{ $booking->extra_pillows }} pcs)<br>
                            @endif
                            @if($booking->extra_bolsters > 0)
                                Guling ({{ $booking->extra_bolsters }} pcs)<br>
                            @endif
                        </strong>
                    </td>
                </tr>
                @endif
            </table>

            @if($restaurantOrder && $restaurantOrder->orderDetails && $restaurantOrder->orderDetails->isNotEmpty())
            <div class="section-title">Rincian Makanan Restoran</div>
            <table class="details-table">
                @foreach($restaurantOrder->orderDetails as $detail)
                    <tr>
                        <td>
                            <strong>{{ $detail->menu->name }}</strong><br>
                            <span style="font-size: 11px; color: #888;">Rp {{ number_format($detail->price, 0, ',', '.') }} x {{ $detail->quantity }}</span>
                        </td>
                        <td style="text-align: right; font-weight: bold; vertical-align: middle;">
                            Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </table>
            @endif

            <div class="total-box">
                <span>Total Pembayaran</span>
                <strong>Rp {{ number_format($payment ? $payment->amount : $booking->total_price, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="footer">
            Tunjukkan struk ini kepada resepsionis saat check-in. Terima kasih!
        </div>
    </div>
</body>
</html>
