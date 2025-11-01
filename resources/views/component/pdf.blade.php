<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Component PDF</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        .qr {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <h2>Component Details (Ctrl + P to Ekspor PDF)</h2>


    <p>Component QR Code</p>
    @php
        $ipLocal = '192.168.1.27';
        $detailUrl = 'http://' . $ipLocal . ':8080' . route('detail-component', ['id' => $component->id], false);
    @endphp
    <a href="{{ $detailUrl }}" target="_blank">
        {!! QrCode::size(100)->generate($detailUrl) !!}
    </a>

    <table>
        <tr>
            <th>Image</th>
            <td>
                @php
                    $path = public_path($component->image_path ?? 'images/default.png');
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_exists($path) ? file_get_contents($path) : file_get_contents(public_path('images/default.png'));
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                @endphp

                <img src="{{ $base64 }}" style="max-width: 150px; max-height: 150px;" alt="Component Image">
            </td>
        </tr>
        <tr><th>Component</th><td>{{ $component->component }}</td></tr>
        <tr><th>Manufacturer</th><td>{{ $component->manufacturer }}</td></tr>
        <tr><th>Aircraft Type</th><td>{{ $component->ac_type }}</td></tr>
        <tr><th>Part Number</th><td>{{ $component->part_number }}</td></tr>
        <tr><th>Serial Number</th><td>{{ $component->serial_number }}</td></tr>
        <tr><th>Category</th><td>{{ $component->category }}</td></tr>
        <tr><th>Status</th><td>{{ $component->status }}</td></tr>
        <tr><th>Date Added</th><td>{{ $component->created_at->format('Y-m-d H:i') }}</td></tr>
    </table>
</body>
</html>
