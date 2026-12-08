@extends('layouts.app')

@section('title', 'Data Wilayah Indonesia')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-2">Data Wilayah Indonesia</h4>
        <p class="text-muted">Jumlah provinsi: {{ is_array($provinces) ? count($provinces) : 0 }}</p>
        <ul class="list-group">
            @forelse ($provinces ?? [] as $item)
                <li class="list-group-item">{{ $item['name'] ?? '-' }}</li>
            @empty
                <li class="list-group-item text-muted">Data wilayah tidak tersedia.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection