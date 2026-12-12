@extends('layout.app')

@section('title', 'Data Peminjaman')
@section('subtitle', 'Pantau peminjaman alat olahraga mahasiswa dan proses pengembalian')

@section('content')

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th width="55">No</th>
          <th>Kode Pinjam</th>
          <th>Nama Peminjam</th>
          <th>Alat yang Dipinjam</th>
          <th>Tanggal Pinjam</th>
          <th>Status</th>
          <th width="180">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($peminjaman as $item)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td class="fw-semibold">{{ $item->kode_pinjam }}</td>
            <td>{{ $item->user->name }}</td>                        {{-- Nama mahasiswa dari relasi user() --}}
            <td>
              <ul class="mb-0 ps-3">
                @foreach ($item->detail as $d)                      {{-- Daftar alat dari relasi detail() --}}
                  <li>{{ $d->alat->nama_alat }} ({{ $d->jumlah }} unit)</li>
                @endforeach
              </ul>
            </td>
            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>   {{-- Otomatis ambil waktu dari timestamps() --}}
            <td>
              @if ($item->status === 'dipinjam')
                <span class="badge bg-warning text-dark">Dipinjam</span>
              @else
                <span class="badge bg-success">Dikembalikan</span>
              @endif
            </td>
            <td>
              @if ($item->status === 'dipinjam')
                <form action="{{ route('admin.peminjaman.kembalikan', $item->id) }}" method="POST"
                      onsubmit="return confirm('Tandai alat sudah dikembalikan? Stok akan bertambah otomatis.')">
                  @csrf
                  @method('PATCH')                                  {{-- Cocok dengan Route::patch di web.php --}}
                  <button type="submit" class="btn btn-success btn-sm">Tandai Dikembalikan</button>
                </form>
              @else
                <span class="text-muted small">Selesai</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center text-muted">Belum ada data peminjaman.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

@endsection