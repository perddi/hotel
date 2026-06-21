<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Struk Reservasi Restoran - {{ $reservation->reservation_code }}</title>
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
        .footer { text-align: center; background-color: #f8f9fa; padding: 20px; font-size: 12px; color: #888; font-style: italic; border-top: 1px solid #eee; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <h1>Cendana</h1>
            <p>Resort & Spa &bull; Restoran</p>
        </div>
        
        <div class="content">
            <div class="code-box">
                <p>Kode Reservasi</p>
                <div>{{ $reservation->reservation_code }}</div>
            </div>

            <table class="details-table">
                <tr>
                    <td><strong>Tanggal Dibuat:</strong> {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y H:i') }}</td>
                    <td style="text-align: right;"><strong>Status:</strong> <span style="color: #059669; font-weight: bold; text-transform: capitalize;">{{ str_replace('_', ' ', $reservation->status) }}</span></td>
                </tr>
                <tr>
                    <td colspan="2"><strong>Nama Tamu:</strong> {{ $reservation->name }}</td>
                </tr>
                <tr>
                    <td colspan="2"><strong>No. Telepon:</strong> {{ $reservation->phone }}</td>
                </tr>
                <tr>
                    <td colspan="2"><strong>Email:</strong> {{ $reservation->email ?? '-' }}</td>
                </tr>
            </table>

            <div class="section-title">Rincian Reservasi Meja</div>
            
            <div class="info-box">
                <table class="info-table">
                    <tr>
                        <td class="label">Tanggal Kedatangan</td>
                        <td>{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}</td>
                        <td class="label">Jam Kedatangan</td>
                        <td>{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->reservation_time)->addHours(3)->format('H:i') }}</td>
                    </tr>
                </table>
            </div>

            <table class="details-table" style="margin-top: 10px;">
                <tr>
                    <td style="color: #888;">Durasi Reservasi:</td>
                    <td style="text-align: right;"><strong>3 Jam (Hingga {{ \Carbon\Carbon::parse($reservation->reservation_time)->addHours(3)->format('H:i') }} WIB)</strong></td>
                </tr>
                <tr>
                    <td style="color: #888;">Jumlah Tamu:</td>
                    <td style="text-align: right;"><strong>{{ $reservation->guests_count }} Orang</strong></td>
                </tr>
                <tr>
                    <td style="color: #888;">Pilihan Meja:</td>
                    <td style="text-align: right;"><strong>{{ $reservation->table_number ?? 'Pilih Otomatis (Rekomendasi Staf)' }}</strong></td>
                </tr>
                @if($reservation->note)
                <tr>
                    <td style="color: #888; border-top: 1px solid #eee; padding-top: 10px;">Catatan:</td>
                    <td style="text-align: right; border-top: 1px solid #eee; padding-top: 10px; font-style: italic;">
                        "{{ $reservation->note }}"
                    </td>
                </tr>
                @endif
            </table>
        </div>

        <div class="footer">
            Tunjukkan struk ini kepada staf restoran kami saat Anda tiba. Terima kasih!
        </div>
    </div>
</body>
</html>
