@extends('layout.app') {{-- Pakai bingkai Spark Admin --}}

@section('title', 'Edit Kategori Alat')
@section('subtitle', 'Ubah nama kategori alat olahraga')

@section('content')
<form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST"> {{-- Kirim ke update() --}}
    @csrf {{-- Token keamanan wajib --}}
    @method('PUT') {{-- Ubah POST menjadi PUT untuk update data --}}

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Kategori</label>
        <input type="text"
            name="nama_kategori"
            value="{{ old('nama_kategori', $kategori->nama_kategori) }}" {{-- Isi awal pakai data lama dari DB --}}
            class="form-control @error('nama_kategori') is-invalid @enderror">
        @error('nama_kategori')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
@endsection