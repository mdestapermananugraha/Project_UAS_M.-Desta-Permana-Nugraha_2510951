@extends('layout.app')

@section('title', 'Tambah Alat Olahraga')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Tambah Alat Olahraga</h1>
    <p class="text-muted mb-0">Tambahkan perlengkapan olahraga baru ke inventaris ruangan</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="nama_alat" class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat') }}"
                    class="form-control @error('nama_alat') is-invalid @enderror" required>
                @error('nama_alat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Bola" {{ old('kategori') == 'Bola' ? 'selected' : '' }}>Bola</option>
                    <option value="Raket" {{ old('kategori') == 'Raket' ? 'selected' : '' }}>Raket</option>
                    <option value="Perlengkapan" {{ old('kategori') == 'Perlengkapan' ? 'selected' : '' }}>Perlengkapan</option>
                </select>
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" id="stok" value="{{ old('stok', 0) }}" min="0"
                    class="form-control @error('stok') is-invalid @enderror" required>
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                    class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="foto" class="form-label">Foto Alat (Opsional)</label>
                <input type="file" name="foto" id="foto" accept="image/*"
                    class="form-control @error('foto') is-invalid @enderror">
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.alat.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Simpan Alat</button>
            </div>
        </form>
    </div>
</div>
@endsection