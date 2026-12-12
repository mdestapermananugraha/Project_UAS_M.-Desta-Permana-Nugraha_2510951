@extends('layout.app')

@section('title', 'Keranjang Pinjam')
@section('subtitle', 'Periksa daftar alat sebelum mengajukan peminjaman')

@section('content')

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @if (empty($keranjang))
    <div class="text-center py-4 text-muted">
      <p class="mb-2">Keranjang pinjam kamu masih kosong.</p>
      <a href="{{ route('katalog') }}" class="btn btn-primary btn-sm">Pilih Alat di Katalog</a>
    </div>
  @else
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Nama Alat</th>
            <th width="120">Jumlah</th>
            <th width="100">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($keranjang as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="fw-semibold">{{ $item['nama_alat'] }}</td>
              <td>{{ $item['jumlah'] }} unit</td>
              <td>
                <form action="{{ route('user.keranjang.hapus', $item['id']) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
      <form action="{{ route('user.ajukan') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">Ajukan Peminjaman</button>
      </form>
    </div>
  @endif

@endsection