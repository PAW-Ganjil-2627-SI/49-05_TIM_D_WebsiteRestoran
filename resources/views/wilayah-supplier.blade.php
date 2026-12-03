<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Wilayah Supplier</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>

<h1>Wilayah Alamat Supplier Bahan Baku</h1>

<p>Jumlah provinsi: {{ $total }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Provinsi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($daftarProvinsi as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item['id'] }}</td>
                <td>{{ $item['name'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
