@extends('layouts.app')

@section('title', 'Daftar Pegawai')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Daftar Pegawai Kelompok 4</h4>
        <p class="text-muted small mb-0">Rekapitulasi data pegawai yang terdaftar di dalam sistem.</p>
    </div>
    @can('kelola-pegawai')
        <a href="{{ route('tambah.daftar') }}" class="btn btn-success btn-sm">+ Tambah Pegawai</a>
    @endcan
</div>

<div class="table-responsive bg-white p-3 border rounded shadow-sm">
            <table class="table table-bordered table-striped align-middle m-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="text-center" style="width: 5%;">No</th>
                        <th scope="col" style="width: 25%;">Nama</th>
                        <th scope="col" style="width: 25%;">Jabatan Kerja</th>
                        <th scope="col" style="width: 25%;">No. Telpon</th>

                        <!-- Admin only -->
                        @can('kelola-pegawai')
                            <th scope="col" class="text-center" style="width: 20%;">Aksi</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse($tambah as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->Nama }}</td>
                            <td>{{ $item->Jabatan }}</td>
                            <td>{{ $item->Nomor }}</td>

                            <!-- Edit & Hapus Admin -->
                            @can('kelola-pegawai')
                                <td class="text-center">
                                    <a href="{{ route('tambah.edit', $item->No) }}" class="btn btn-warning btn-sm me-1">Edit</a>

                                    <form action="{{ route('tambah.destroy', $item->No) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()?->can('kelola-pegawai') ? 5 : 4 }}" class="text-center text-muted py-4">
                                Belum ada data pegawai yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection