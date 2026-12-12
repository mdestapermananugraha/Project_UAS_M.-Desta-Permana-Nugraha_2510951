@extends('layout.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Dashboard Admin</h1>
    <p class="text-muted mb-0">Ringkasan data alat olahraga &amp; peminjaman</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        {{-- 3 Kartu Statistik Sejajar (col-md-4) --}}
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card border rounded-4 shadow-sm h-100">
                    <div class="card-body text-center py-4">
                        <div class="text-muted small mb-2">Total Alat</div>
                        <div class="h2 fw-bold text-dark mb-0">{{ $totalAlat }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border rounded-4 shadow-sm h-100">
                    <div class="card-body text-center py-4">
                        <div class="text-muted small mb-2">Alat Tersedia</div>
                        <div class="h2 fw-bold text-success mb-0">{{ $alatTersedia }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border rounded-4 shadow-sm h-100">
                    <div class="card-body text-center py-4">
                        <div class="text-muted small mb-2">Sedang Dipinjam</div>
                        <div class="h2 fw-bold text-warning mb-0">{{ $sedangDipinjam }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection