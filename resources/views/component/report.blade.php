<!DOCTYPE html>
<html>
<head>
    <title>Laporan Komponen Keluar - {{ $month }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Komponen Keluar - Bulan {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Component</th>
                <th>Part Number</th>
                <th>Serial Number</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Update Terakhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($components as $i => $c)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $c->component }}</td>
                    <td>{{ $c->part_number }}</td>
                    <td>{{ $c->serial_number }}</td>
                    <td>{{ $c->category }}</td>
                    <td>{{ $c->status }}</td>
                    <td>{{ $c->updated_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
