@extends('layout.app')                                              {{-- Pakai bingkai Spark Admin --}}

@section('title', 'Tambah Kategori Alat')
@section('subtitle', 'Tambahkan kategori baru untuk alat olahraga')

@section('content')
  <form action="{{ route('admin.kategori.store') }}" method="POST"> {{-- Kirim POST ke KategoriController@store --}}
    @csrf                                                           {{-- Token keamanan wajib pada form POST --}}

    <div class="mb-3">
      <label class="form-label fw-semibold">Nama Kategori</label>
      <input type="text"
             name="nama_kategori"                                   {{-- Harus sama persis dengan nama kolom & validasi --}}
             value="{{ old('nama_kategori') }}"                     {{-- Simpan ketikan lama jika validasi gagal --}}
             class="form-control @error('nama_kategori') is-invalid @enderror"
             placeholder="Contoh: Atletik">
      @error('nama_kategori')                                       {{-- Tampilkan pesan error validasi di bawah input --}}
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
@endsection