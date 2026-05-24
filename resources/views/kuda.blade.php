<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kuda</title>
</head>
<body>

    <h2>Daftar Kuda yang Tersedia & Terjual</h2>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kuda</th>
                <th>Jenis Ras</th>
                <th>Kelamin</th>
                <th>Umur (Tahun)</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_kuda as $index => $kuda)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $kuda->nama_kuda }}</td>
                <td>{{ $kuda->jenis_ras }}</td>
                <td>{{ $kuda->jenis_kelamin }}</td>
                <td>{{ $kuda->umur_tahun }}</td>
                <td>Rp {{ number_format($kuda->harga, 0, ',', '.') }}</td>
                <td>{{ $kuda->status_kuda }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>