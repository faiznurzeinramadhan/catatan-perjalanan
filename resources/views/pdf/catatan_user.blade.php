<!DOCTYPE html>
<html>
<head>
    <title>Catatan Perjalanan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; text-align: left; }
    </style>
</head>
<body>
    <h1>Catatan Perjalanan Anda</h1>
    <p>Diunduh pada: {{ now()->format('d M Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Asal</th>
                <th>Tanggal</th>
                <th>Tujuan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($catatan as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->asal }}</td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->tujuan }}</td>
                <td>{{ $item->catatan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>