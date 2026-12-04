<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Rekapitulasi Suara - SuaraKita</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 24px;
        }
        h1 {
            font-size: 18px;
            margin-bottom: 4px;
            color: #8F0B13;
        }
        .subtitle {
            color: #4b5563;
            margin-bottom: 18px;
        }
        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .summary td {
            padding: 6px 10px;
            border: 1px solid #d1d5db;
        }
        table.results {
            width: 100%;
            border-collapse: collapse;
        }
        table.results th, table.results td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            text-align: left;
        }
        table.results th {
            background-color: #f3f4f6;
        }
    </style>
</head>
<body>
    <h1>BERITA ACARA REKAPITULASI SUARA</h1>
    <div class="subtitle">
        SuaraKita &mdash; {{ $periode?->nama_periode ?? 'Pemilihan' }}
        ({{ $periode?->tanggal_mulai?->format('d M Y') }} s/d {{ $periode?->tanggal_selesai?->format('d M Y') }})
    </div>

    <table class="summary">
        <tr>
            <td><strong>Total DPT</strong></td>
            <td>{{ $totalDpt }} Pemilih</td>
            <td><strong>Suara Masuk</strong></td>
            <td>{{ $suaraMasuk }} Suara</td>
            <td><strong>Belum Memilih</strong></td>
            <td>{{ $belumMemilih }} Pemilih</td>
        </tr>
    </table>

    <table class="results">
        <thead>
            <tr>
                <th>No. Urut</th>
                <th>Nama Kandidat</th>
                <th>Perolehan Suara</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @php
                $pembagi = max($suaraMasuk, 1);
            @endphp
            @foreach ($hasilKandidat as $kandidat)
                @php
                    $persen = round(($kandidat->pencatatan_suara_count / $pembagi) * 100, 2);
                @endphp
                <tr>
                    <td>{{ $kandidat->no_urut }}</td>
                    <td>{{ $kandidat->nama_kandidat }}</td>
                    <td>{{ $kandidat->pencatatan_suara_count }}</td>
                    <td>{{ $persen }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
