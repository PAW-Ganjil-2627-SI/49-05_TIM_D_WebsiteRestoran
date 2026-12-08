@extends('layouts.app')

@section('title', 'Daftar Supplier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Supplier Bahan Baku</h4>
    @auth
        @if (auth()->user()->hasRole('admin', 'staff'))
            <a href="{{ route('supplier.create') }}" class="btn btn-warning btn-sm fw-bold">+ Tambah Supplier</a>
        @endif
    @endauth
</div>

<div class="table-responsive bg-white p-3 border rounded shadow-sm">
    <table class="table table-bordered table-striped align-middle m-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                @auth <th>Aksi</th> @endauth
            </tr>
        </thead>
        <tbody>
            @forelse ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->ID_Perusahaan }}</td>
                    <td>{{ $supplier->Nama_Supplier }}</td>
                    <td>{{ $supplier->Alamat }}</td>
                    <td>{{ $supplier->No_Telepon }}</td>
                    @auth
                        <td>
                            @can('update', $supplier)
                                <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-warning btn-sm">Edit</a>
                            @endcan
                            @can('delete', $supplier)
                                <form action="{{ route('supplier.destroy', $supplier) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    @endauth
                </tr>
            @empty
                <tr>
                    <td colspan="{{ Auth::check() ? 5 : 4 }}" class="text-center text-muted">Belum ada data supplier.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection