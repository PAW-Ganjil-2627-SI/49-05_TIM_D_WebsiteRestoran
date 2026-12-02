<h1>Prakiraan Cuaca Area Meja Restoran</h1>

<p>Lokasi: {{ $lokasi }}</p>

@foreach ($daftarCuaca as $item)
    <p>
        Waktu: {{ $item['local_datetime'] }} | 
        Cuaca: {{ $item['weather_desc'] }} | 
        Suhu: {{ $item['t'] }} °C
    </p>
@endforeach