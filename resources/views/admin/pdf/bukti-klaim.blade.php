<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Klaim #{{ $claim->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        .header { border-bottom: 2px solid #990000; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; color: #990000; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        td, th { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .qr-box { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">CampusFind — Bukti Klaim Barang</div>
        <div>ID Klaim: #{{ $claim->id }}</div>
    </div>

    <table>
        <tr>
            <th width="30%">Status</th>
            <td>{{ $claim->status ?? '-' }}</td>
        </tr>
        <tr>
            <th>ID Barang</th>
            <td>{{ $claim->item_id ?? '-' }}</td>
        </tr>
        <tr>
            <th>ID Pengaju</th>
            <td>{{ $claim->user_id ?? '-' }}</td>
        </tr>
    </table>

    <div class="qr-box">
        <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR Code">
        <div><small>Scan kode untuk verifikasi klaim</small></div>
    </div>
</body>
</html>
