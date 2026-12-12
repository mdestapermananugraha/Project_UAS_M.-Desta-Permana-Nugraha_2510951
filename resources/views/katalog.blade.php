@extends('layout.app')

@section('title', 'Katalog Alat Olahraga')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Katalog Alat Olahraga</h1>
    <p class="text-muted mb-0">Pilih alat olahraga yang tersedia di ruangan untuk dipinjam</p>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    @forelse ($alat as $item)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                @if ($item->foto)
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_alat }}"
                        class="card-img-top rounded-top-4 object-fit-cover" style="height: 180px;">
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-light text-dark border align-self-start mb-2">{{ $item->kategori }}</span>
                    <h5 class="fw-bold text-dark mb-1">{{ $item->nama_alat }}</h5>
                    <p class="text-muted small mb-3">{{ $item->deskripsi ?? '-' }}</p>

                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        @if ($item->stok > 0)
                            <span class="badge bg-success">Stok: {{ $item->stok }}</span>
                            @if (!Auth::user()->isAdmin())
                                <form action="{{ route('user.keranjang.tambah', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-cart-plus me-1"></i> Pinjam
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="badge bg-danger">Habis</span>
                            <button class="btn btn-secondary btn-sm" disabled>Habis</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light text-center border">Belum ada data alat olahraga.</div>
        </div>
    @endforelse
</div>
@endsection