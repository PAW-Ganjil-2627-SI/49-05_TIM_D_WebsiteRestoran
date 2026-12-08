@extends('layouts.app')

@section('title', 'Wilayah Supplier')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-2">Wilayah Alamat Supplier Bahan Baku</h4>
        <p class="text-muted">Jumlah provinsi: {{ $total }}</p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle m-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Provinsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarProvinsi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['id'] ?? '-' }}</td>
                            <td>{{ $item['name'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Data wilayah supplier tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection