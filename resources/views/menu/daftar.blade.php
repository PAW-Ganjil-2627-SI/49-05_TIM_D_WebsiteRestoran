@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Menu</h4>
    @auth
        <a href="{{ route('menu.tambah') }}" class="btn btn-warning btn-sm fw-bold">+ Tambah Menu</a>
    @endauth
</div>

<div class="table-responsive bg-white p-3 border rounded shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>No.</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status Halal</th>
                    <th>Harga</th>

                    @can('manage-menu')
                        <th>Aksi</th>
                    @endcan
                </tr>
            </thead>

            <tbody>
                @forelse ($menu as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_menu }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->deskripsi }}</td>

                        <td>
                            @if ($item->status_halal == 'Halal')
                                <span class="badge bg-success">
                                    Halal
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    {{ $item->status_halal }}
                                </span>
                            @endif
                        </td>

                        <td>
                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        @can('manage-menu')
                            <td class="text-nowrap">
                                @can('update', $item)
                                    <a href="{{ route('menu.edit', $item->id) }}"
                                       class="btn btn-gold btn-sm">
                                        Edit
                                    </a>
                                @endcan

                                @can('delete', $item)
                                    <form action="{{ route('menu.hapus', $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-gold btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::check() && Auth::user()->can('manage-menu') ? 7 : 6 }}"
                            class="text-center">
                            Belum ada data menu.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection