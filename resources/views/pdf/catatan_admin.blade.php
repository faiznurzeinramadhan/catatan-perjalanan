<!DOCTYPE html>
<html>
<head>
    <title>Semua Catatan Perjalanan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; text-align: left; }
    </style>
</head>
<body>
    <h1>Semua Catatan Perjalanan</h1>
    <p>Diunduh oleh Admin pada: {{ now()->format('d M Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama User</th>
                <th>Nama Catatan</th>
                <th>Asal</th>
                <th>Tanggal</th>
                <th>Tujuan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($catatan as $item)
            <tr>
                <td>{{ $item->user->name }}</td>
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