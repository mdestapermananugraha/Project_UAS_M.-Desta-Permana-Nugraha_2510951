<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', config('app.name'))</title>                 {{-- Otomatis baca APP_NAME dari .env --}}

  {{-- Panggil CSS Spark Admin dari folder public/assetsAdmin --}}
  <link rel="icon" type="image/png" href="{{ asset('assetsAdmin/images/favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">
</head>

<body>

  @include('layout.sidebar')                                          {{-- Sisipkan file resources/views/layout/sidebar.blade.php --}}

  <div class="main-wrapper">

    {{-- ===== NAVBAR ATAS ===== --}}
    <header class="navbar-custom">
      <div class="navbar-left">
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
          id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
          <i class="bi bi-chevron-bar-left"></i>
        </button>
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
          <i class="bi bi-list"></i>
        </button>
      </div>

      <div class="navbar-actions">
        @auth                                                         {{-- JIKA SUDAH LOGIN: tampilkan nama & menu Logout --}}
          <div class="dropdown ms-2">
            <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Profil" class="navbar-profile-img">
              <span class="navbar-profile-name d-none d-md-inline">{{ Auth::user()->name }}</span>
              <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
              <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li>
              <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profil Saya</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST">   {{-- Logout wajib pakai form POST + @csrf --}}
                  @csrf
                  <button type="submit" class="dropdown-item text-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                  </button>
                </form>
              </li>
            </ul>
          </div>
        @else                                                         {{-- JIKA BELUM LOGIN (TAMU): tampilkan tombol Login & Register --}}
          <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm me-2">Login</a>
          <a href="{{ route('register') }}" class="btn btn-success btn-sm">Register</a>
        @endauth
      </div>
    </header>

    {{-- ===== JUDUL HALAMAN ===== --}}
    <div class="page-header">
      <div>
        <h1 class="page-title">@yield('title')</h1>                   {{-- Slot kosong untuk judul halaman anak --}}
        <p class="page-subtitle">@yield('subtitle')</p>               {{-- Slot kosong untuk subjudul halaman anak --}}
      </div>
    </div>

    {{-- ===== ISI KONTEN UTAMA ===== --}}
    <div class="card p-4 border-light shadow-sm">
      @yield('content')                                               {{-- Slot kosong utama tempat isi halaman masuk --}}
    </div>

  </div>

  {{-- Panggil JS Spark Admin dari folder public/assetsAdmin --}}
  <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>
</body>

</html>