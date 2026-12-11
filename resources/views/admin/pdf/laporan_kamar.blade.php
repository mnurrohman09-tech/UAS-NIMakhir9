<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kamar Hotel</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { text-align: center; margin-bottom: 4px; }
        p { text-align: center; margin-top: 0; margin-bottom: 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; vertical-align: middle; }
        th { background-color: #f0f0f0; }
        .text-center { text-align: center; }
        .room-img { width: 70px; height: 50px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA KAMAR HOTEL</h2>
    <p>UAS Rekayasa Web - Prodi Sistem Informasi (NIM Akhir 9)</p>
    <table>
        <thead>
            <tr>
                <th class="text-center" width="30">No</th>
                <th width="80">ID Kamar</th>
                <th class="text-center" width="85">Gambar</th>
                <th width="130">Tipe Kamar</th>
                <th width="105">Harga / Malam</th>
                <th width="75">Kapasitas</th>
                <th width="75">Status</th>
                <th>Fasilitas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kamars as $i => $kamar)
                @php
                    $rawGambar = trim((string) ($kamar->gambar ?? ''));
                    $imageData = null;

                    if ($rawGambar !== '') {
                        if (\Illuminate\Support\Str::startsWith($rawGambar, ['http://', 'https://'])) {
                            try {
                                $res = \Illuminate\Support\Facades\Http::timeout(5)->get($rawGambar);
                                if ($res->successful() && $res->body() !== '') {
                                    $ext = strtolower(pathinfo(parse_url($rawGambar, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) ?: 'jpg';
                                    $mimeExt = $ext === 'jpg' ? 'jpeg' : $ext;
                                    $imageData = 'data:image/' . $mimeExt . ';base64,' . base64_encode($res->body());
                                }
                            } catch (\Throwable $e) {
                                $imageData = null;
                            }
                        } else {
                            $cleanPath = ltrim($rawGambar, '/');
                            $candidates = [
                                public_path($cleanPath),
                                public_path('storage/' . $cleanPath),
                                storage_path('app/public/' . $cleanPath),
                            ];

                            foreach ($candidates as $candidate) {
                                if (is_file($candidate)) {
                                    $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION)) ?: 'jpg';
                                    $mimeExt = $ext === 'jpg' ? 'jpeg' : $ext;
                                    $imageData = 'data:image/' . $mimeExt . ';base64,' . base64_encode(file_get_contents($candidate));
                                    break;
                                }
                            }
                        }
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $kamar->id_kamar }}</td>
                    <td class="text-center">
                        @if($imageData)
                            <img src="{{ $imageData }}" alt="{{ $kamar->tipe_kamar }}" class="room-img">
                        @else
                            <span style="color: #777; font-size: 10px;">Tidak ada</span>
                        @endif
                    </td>
                    <td>{{ $kamar->tipe_kamar }}</td>
                    <td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                    <td>{{ $kamar->kapasitas_orang }} Orang</td>
                    <td>{{ $kamar->status }}</td>
                    <td>{{ $kamar->fasilitas }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>