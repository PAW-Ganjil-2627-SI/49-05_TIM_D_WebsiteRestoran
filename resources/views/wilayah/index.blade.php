<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wilayah Indonesia</title>
</head>
<body>

    <h1>Data Wilayah Indonesia</h1>

    <p>Jumlah provinsi: {{ count($provinces) }}</p>

    @foreach ($provinces as $item)
        <p>{{ $item['name'] }}</p>
    @endforeach

</body>
</html>
