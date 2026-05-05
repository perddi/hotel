<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan - {{ $order->order_code }}</title>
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
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; }
        .item-table th, .item-table td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; }
        .item-table th { text-transform: uppercase; color: #888; }
        .total-box { border-top: 2px dashed #ddd; padding-top: 15px; margin-top: 20px; text-align: right; }
        .total-box span { font-size: 16px; font-weight: bold; text-transform: uppercase; margin-right: 20px; color: #555;}
        .total-box strong { font-size: 20px; color: #1e3d34; }
        .footer { text-align: center; background-color: #f8f9fa; padding: 20px; font-size: 12px; color: #888; font-style: italic; border-top: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <h1>Cendana</h1>
            <p>Resort & Spa &bull; Restaurant</p>
        </div>
        
        <div class="content">
            <div class="code-box">
                <p>Kode Pesanan</p>
                <div>{{ $order->order_code }}</div>
            </div>

            <table class="details-table">
                <tr>
                    <td><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</td>
                    <td style="text-align: right;"><strong>Pelanggan:</strong> {{ $order->user->name ?? 'Tamu' }}</td>
                </tr>
                <tr>
                    <td><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('H:i') }}</td>
                    <td style="text-align: right;"><strong>Tipe:</strong> Dine-in</td>
                </tr>
            </table>

            <div class="section-title">Rincian Item</div>
            
            <table class="item-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderDetails as $detail)
                    <tr>
                        <td>
                            <strong>{{ $detail->menu->name ?? 'Item Menu' }}</strong><br>
                            <span style="color: #888;">{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</span>
                        </td>
                        <td style="text-align: right; font-weight: bold;">
                            Rp {{ number_format($detail->quantity * $detail->price, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-box">
                <span>Total</span>
                <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="footer">
            Terima kasih atas pesanan Anda. Selamat menikmati hidangan kami!
        </div>
    </div>
</body>
</html>
