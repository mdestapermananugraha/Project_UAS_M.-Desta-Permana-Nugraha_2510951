@extends('layout.app')

@section('title', 'Edit Alat Olahraga')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Edit Alat Olahraga</h1>
    <p class="text-muted mb-0">Perbarui data, stok, kategori, atau foto alat</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_alat" class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}"
                    class="form-control @error('nama_alat') is-invalid @enderror" required>
                @error('nama_alat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Bola" {{ old('kategori', $alat->kategori) == 'Bola' ? 'selected' : '' }}>Bola</option>
                    <option value="Raket" {{ old('kategori', $alat->kategori) == 'Raket' ? 'selected' : '' }}>Raket</option>
                    <option value="Perlengkapan" {{ old('kategori', $alat->kategori) == 'Perlengkapan' ? 'selected' : '' }}>Perlengkapan</option>
                </select>
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" id="stok" value="{{ old('stok', $alat->stok) }}" min="0"
                    class="form-control @error('stok') is-invalid @enderror" required>
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                    class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="foto" class="form-label">Ganti Foto (Opsional)</label>
                @if ($alat->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}"
                            width="100" class="rounded border">
                    </div>
                @endif
                <input type="file" name="foto" id="foto" accept="image/*"
                    class="form-control @error('foto') is-invalid @enderror">
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.alat.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Update Alat</button>
            </div>
        </form>
    </div>
</div>
@endsection