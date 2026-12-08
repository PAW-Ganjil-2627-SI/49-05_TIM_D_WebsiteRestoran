@extends('layouts.app')

@section('title', 'Prakiraan Cuaca Area Meja')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-2">Prakiraan Cuaca Area Meja Restoran</h4>
        <p class="text-muted"><strong>Lokasi:</strong> {{ $lokasi }}</p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle m-0">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Cuaca</th>
                        <th>Suhu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarCuaca as $item)
                        <tr>
                            <td>{{ $item['local_datetime'] ?? '-' }}</td>
                            <td>{{ $item['weather_desc'] ?? '-' }}</td>
                            <td>{{ $item['t'] ?? '-' }} °C</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Data cuaca tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection