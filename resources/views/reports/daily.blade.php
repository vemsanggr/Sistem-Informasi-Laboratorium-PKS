<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Harian Laboratorium {{ $date }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #17251f; margin: 28px; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        p { color: #64746a; font-size: 12px; margin-top: 0; }
        table { border-collapse: collapse; width: 100%; font-size: 11px; margin-top: 20px; }
        th, td { border: 1px solid #d9e1dc; padding: 8px; text-align: left; }
        th { background: #f0f5f1; }
        .actions { margin-bottom: 18px; }
        button { padding: 8px 12px; }
        @media print { .actions { display: none; } body { margin: 10mm; } }
    </style>
</head>
<body>
    <div class="actions"><button type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>
    <h1>Laporan Harian Laboratorium PKS</h1>
    <p>Tanggal: {{ \Illuminate\Support\Carbon::parse($date)->format('d-m-Y') }}</p>
    <table>
        <thead><tr><th>Jenis Analisis</th><th>Tanggal/Jam</th><th>Lokasi / Titik</th><th>Parameter</th><th>Hasil</th><th>Status</th><th>Dibuat Oleh</th><th>Disetujui Oleh</th></tr></thead>
        <tbody>
            @forelse ($analyses as $analysis)
                <tr>
                    <td>{{ $analysis['type'] }}</td>
                    <td>{{ $analysis['date'] }} {{ $analysis['time'] }}</td>
                    <td>{{ $analysis['location'] }}</td>
                    <td>{{ $analysis['parameter'] }}</td>
                    <td>{{ $analysis['value'] }}</td>
                    <td>{{ $analysis['status'] }}</td>
                    <td>{{ $analysis['creator'] }}</td>
                    <td>{{ $analysis['approver'] }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data untuk tanggal ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
