<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Sistem Peminjaman Alat Olahraga Kampus</title>

    {{-- Memanggil Bootstrap 5 & Icons lokal dari folder public/assetsAdmin (tetap jalan walau offline di ruangan) --}}
    <link href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary-green: #16794c;
            --primary-dark: #0a2519;
            --soft-green-bg: #eef7f2;
            --border-soft: #e2e8f0;
        }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-soft);
            padding: 0.9rem 0;
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            background-color: var(--primary-dark);
            color: #a3e635;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .btn-green {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
            color: #ffffff;
            font-weight: 600;
        }
        .btn-green:hover {
            background-color: #12613d;
            border-color: #12613d;
            color: #ffffff;
        }
        .btn-outline-green {
            border-color: var(--primary-green);
            color: var(--primary-green);
            font-weight: 600;
        }
        .btn-outline-green:hover {
            background-color: var(--soft-green-bg);
            color: var(--primary-green);
        }
        .hero-section {
            background: linear-gradient(135deg, #ffffff 0%, #f1f8f4 100%);
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        }
        .badge-campus {
            background-color: var(--soft-green-bg);
            color: var(--primary-green);
            font-weight: 600;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .info-card {
            background-color: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            padding: 1.5rem;
            height: 100%;
        }
        .step-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background-color: var(--soft-green-bg);
            color: var(--primary-green);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 1rem;
        }
        .note-box {
            background-color: #ffffff;
            border: 1px solid var(--border-soft);
            border-left: 4px solid var(--primary-green);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
        }
        footer {
            margin-top: auto;
            border-top: 1px solid var(--border-soft);
            background-color: #ffffff;
            padding: 1.25rem 0;
            font-size: 0.9rem;
            color: #64748b;
        }
    </style>
</head>
<body>

    {{-- Navbar Atas Sederhana (Tanpa Sidebar) --}}
    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('beranda') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <span class="brand-icon">
                    <i class="bi bi-trophy-fill"></i>
                </span>
                <div>
                    <div class="fw-bold text-dark lh-sm">Alat Olahraga Kampus</div>
                    <small class="text-muted" style="font-size: 0.78rem;">Ruang Layanan Olahraga</small>
                </div>
            </a>

            {{-- Cek status login: jika sudah login arahkan ke dashboard, jika belum tampilkan Login & Register --}}
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-green px-3">
                        <i class="bi bi-speedometer2 me-1"></i> Masuk ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-green px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-green px-3">
                        <i class="bi bi-person-plus me-1"></i> Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="container my-5">

        {{-- Hero Box: Judul & Keterangan Sistem --}}
        <section class="hero-section text-center mb-5">
            <span class="badge-campus mb-3">
                <i class="bi bi-building-check"></i> Ruang Peminjaman Alat Olahraga Kampus
            </span>
            <h1 class="fw-bold display-6 text-dark mb-3">
                Sistem Peminjaman Alat Olahraga Kampus
            </h1>
            <p class="text-muted mx-auto mb-0" style="max-width: 650px; font-size: 1.05rem;">
                Selamat datang! Sistem ini digunakan untuk mencatat ketersediaan perlengkapan di ruang olahraga kampus, memproses peminjaman mahasiswa secara tertib, dan memantau status pengembalian alat.
            </p>
        </section>

        {{-- Keterangan Alur 3 Langkah --}}
        <section class="mb-4">
            <div class="text-center mb-4">
                <h2 class="h4 fw-bold text-dark mb-1">Alur Peminjaman di Ruangan</h2>
                <p class="text-muted mb-0">Tiga langkah mudah saat meminjam alat olahraga kampus</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="info-card">
                        <div class="step-icon">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <h3 class="h6 fw-bold text-dark">1. Register &amp; Login</h3>
                        <p class="text-muted small mb-0">
                            Mahasiswa mendaftar akun terlebih dahulu lalu login di sistem ruangan sebelum meminjam alat.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="step-icon">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <h3 class="h6 fw-bold text-dark">2. Pilih &amp; Ajukan Pinjaman</h3>
                        <p class="text-muted small mb-0">
                            Setelah login, pilih alat olahraga yang tersedia di ruangan, masukkan ke daftar pinjam, lalu konfirmasi peminjaman.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="step-icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <h3 class="h6 fw-bold text-dark">3. Kembalikan ke Petugas</h3>
                        <p class="text-muted small mb-0">
                            Setelah selesai digunakan, serahkan alat ke petugas ruangan. Petugas menandai selesai dan stok otomatis kembali.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Kotak Informasi Layanan --}}
        <section class="note-box mt-4">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-info-circle-fill text-success fs-4"></i>
                <div>
                    <h4 class="h6 fw-bold text-dark mb-1">Informasi Layanan Ruangan</h4>
                    <p class="text-muted small mb-0">
                       Katalog alat dan pengajuan peminjaman hanya dapat diakses setelah pengguna melakukan <strong>Login</strong>. Belum punya akun? Silakan klik tombol <strong>Register</strong> di bagian atas halaman.
                    </p>
                </div>
            </div>
        </section>

    </main>

    {{-- Footer --}}
    <footer>
        <div class="container text-center">
            &copy; {{ date('Y') }} Sistem Peminjaman Alat Olahraga Kampus.
        </div>
    </footer>

</body>
</html>