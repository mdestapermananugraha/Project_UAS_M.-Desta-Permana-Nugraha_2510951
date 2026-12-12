@extends('layout.app')

@section('title', 'Data Alat Olahraga')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Data Alat Olahraga</h1>
    <p class="text-muted mb-0">Kelola stok, foto, dan kategori alat olahraga</p>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        {{-- Baris Search & Tombol Tambah --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <form action="{{ route('admin.alat.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm"
                    placeholder="Cari nama alat..." style="width: 220px;">
                <button type="submit" class="btn btn-outline-success btn-sm">Cari</button>
                @if (!empty($q))
                    <a href="{{ route('admin.alat.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.alat.create') }}" class="btn btn-success btn-sm fw-semibold">
                + Tambah Alat
            </a>
        </div>

        {{-- Tabel Data Alat --}}
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Foto</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alat as $item)
                        <tr>
                            <td>{{ $alat->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_alat }}"
                                        width="55" height="55" class="rounded object-fit-cover">
                                @else
                                    <span class="text-muted small">No Foto</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->nama_alat }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>
                                @if ($item->stok > 0)
                                    <span class="badge bg-success">{{ $item->stok }} Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.alat.show', $item->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                <a href="{{ route('admin.alat.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.alat.destroy', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data alat olahraga.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Bootstrap 5 --}}
        <div class="mt-3">
            {{ $alat->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection