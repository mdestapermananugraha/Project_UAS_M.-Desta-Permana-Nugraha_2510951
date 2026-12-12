@extends('layout.app')

@section('title', 'Detail Alat Olahraga')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Detail Alat Olahraga</h1>
    <p class="text-muted mb-0">Informasi lengkap perlengkapan olahraga</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-4 text-center">
                @if ($alat->foto)
                    <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}"
                        class="img-fluid rounded-3 border" style="max-height: 240px;">
                @else
                    <div class="border rounded-3 py-5 text-muted bg-light">Tidak ada foto</div>
                @endif
            </div>

            <div class="col-md-8">
                <h2 class="h4 fw-bold text-dark mb-2">{{ $alat->nama_alat }}</h2>
                <p class="mb-2"><strong>Kategori:</strong> {{ $alat->kategori }}</p>
                <p class="mb-2">
                    <strong>Stok:</strong>
                    @if ($alat->stok > 0)
                        <span class="badge bg-success">{{ $alat->stok }} Tersedia</span>
                    @else
                        <span class="badge bg-danger">Habis</span>
                    @endif
                </p>
                <p class="mb-4"><strong>Deskripsi:</strong> {{ $alat->deskripsi ?? '-' }}</p>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.alat.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('admin.alat.edit', $alat->id) }}" class="btn btn-warning">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection