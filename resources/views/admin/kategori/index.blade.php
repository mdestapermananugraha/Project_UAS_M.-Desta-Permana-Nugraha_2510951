@extends('layout.app')                                              {{-- Pakai bingkai Spark Admin --}}

@section('title', 'Kategori Alat')
@section('subtitle', 'Kelola daftar kategori alat olahraga')

@section('content')

  {{-- Pesan notifikasi hijau jika berhasil tambah/edit/hapus --}}
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- Tombol menuju form tambah kategori --}}
  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-success btn-sm">
      + Tambah Kategori
    </a>
  </div>

  {{-- Tabel Daftar Kategori --}}
  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th width="60">No</th>
          <th>Nama Kategori</th>
          <th width="140">Jumlah Alat</th>
          <th width="160">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($kategori as $item)                               {{-- Ulangi semua kategori --}}
          <tr>
            <td>{{ $loop->iteration }}</td>                         {{-- Nomor urut otomatis 1, 2, 3... --}}
            <td class="fw-semibold">{{ $item->nama_kategori }}</td>
            <td>{{ $item->alat_olahraga_count }} Alat</td>          {{-- Hasil dari withCount('alatOlahraga') --}}
            <td>
              {{-- Tombol Edit --}}
              <a href="{{ route('admin.kategori.edit', $item->id) }}" class="btn btn-warning btn-sm">
                Edit
              </a>

              {{-- Tombol Hapus wajib pakai form POST + @csrf + @method('DELETE') --}}
              <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin hapus kategori ini? Semua alat di dalamnya ikut terhapus!')">
                @csrf                                               {{-- Token keamanan anti-CSRF --}}
                @method('DELETE')                                   {{-- Ubah metode POST menjadi DELETE --}}
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty                                                      {{-- Jika tabel masih kosong --}}
          <tr>
            <td colspan="4" class="text-center text-muted">Belum ada data kategori.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

@endsection