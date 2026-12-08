@extends('layouts.app')

@section('title', 'Master Meja & Area')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Meja</h4>
    @can('tambah-meja')
        <a href="{{ route('meja.create') }}" class="btn btn-warning btn-sm fw-bold">+ Tambah Meja</a>
    @endcan
</div>

<div class="table-responsive bg-white p-3 border rounded shadow-sm">
    <!-- DAFTAR MEJA -->
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr class="text-center align-middle">
                        <th>No</th>
                        <th>Nomor Meja</th>
                        <th>Kapasitas</th>
                        <th>Area</th>
                        <th>Status</th>
                        @auth
                            <th>Aksi</th>
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_meja as $meja)
                    <tr class="text-center align-middle">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $meja->Nomor_Meja }}</td>
                        <td>{{ $meja->Kapasitas }} orang</td>
                        <td>{{ $meja->Area }}</td>
                        <td>
                            <span class="badge {{ $meja->Status == 'Tersedia' ? 'bg-success' : ($meja->Status == 'Penuh' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ $meja->Status }}
                            </span>
                        </td>
                        @auth
                        <td class="text-center">
                            @can('update', $meja)
                                <a href="{{ route('meja.edit', $meja) }}" class="btn btn-gold btn-sm">Edit</a>
                            @endcan

                            @can('delete', $meja)
                                <form action="{{ route('meja.destroy', $meja) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endcan

                            @cannot('update', $meja)
                                @cannot('delete', $meja)
                                    <span class="badge bg-secondary">Terkunci (Meja Penuh)</span>
                                @endcannot
                            @endcannot
                            </td>
                        @endauth
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::check() ? 6 : 5 }}" class="text-center">Belum ada data meja.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection