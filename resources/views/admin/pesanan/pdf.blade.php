<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan Kamar Hotel</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h2 { text-align: center; margin-bottom: 4px; }
        p { text-align: center; margin-top: 0; margin-bottom: 12px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 5px 6px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>LAPORAN PESANAN KAMAR HOTEL</h2>
    <p>Grand Nusa Hotel - UAS Rekayasa Web (NIM Akhir 9)</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Kamar</th>
                <th>Nama Tamu</th>
                <th>No. HP</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th>Tamu</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanans as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->kode_booking }}</td>
                    <td>{{ $p->kamar?->id_kamar }} ({{ $p->kamar?->tipe_kamar }})</td>
                    <td>{{ $p->nama_tamu }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->tanggal_checkin->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_checkout->format('d/m/Y') }}</td>
                    <td>{{ $p->jumlah_tamu }}</td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $p->status_pesanan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>