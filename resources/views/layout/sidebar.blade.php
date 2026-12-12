<div class="sidebar-wrapper" id="sidebar">
    {{-- Brand Logo / Nama Aplikasi --}}
    <a href="{{ route('beranda') }}" class="sidebar-brand">
        <i class="bi bi-trophy-fill"></i>
        <span>Alat Olahraga</span>
    </a>

    {{-- Navigasi Menu --}}
    <div class="flex-grow-1 overflow-y-auto">
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu Utama</div>

            <ul class="sidebar-menu-list">
                @auth
                @if (Auth::user()->isAdmin())
                {{-- ===== MENU POV ADMIN (3 Menu) ===== --}}
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.alat.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.alat.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Data Alat</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.peminjaman.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>
                @else
                {{-- ===== MENU POV MAHASISWA (2 Menu) ===== --}}
                <li class="sidebar-menu-item">
                    <a href="{{ route('katalog') }}"
                        class="sidebar-menu-link {{ request()->routeIs('katalog') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i>
                        <span>Katalog Alat</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('user.keranjang') }}"
                        class="sidebar-menu-link {{ request()->routeIs('user.keranjang') ? 'active' : '' }}">
                        <i class="bi bi-cart"></i>
                        <span>Keranjang Pinjam</span>
                    </a>
                </li>
                @endif
                @else
                {{-- ===== MENU TAMU ===== --}}
                <li class="sidebar-menu-item">
                    <a href="{{ route('beranda') }}"
                        class="sidebar-menu-link {{ request()->routeIs('beranda') ? 'active' : '' }}">
                        <i class="bi bi-house"></i>
                        <span>Beranda</span>
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>

    {{-- Kartu Profil User di Bawah Sidebar --}}
    @auth
    <div class="sidebar-profile">
        <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="User" class="sidebar-profile-img"
            onerror="this.style.display='none'">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
            <div class="sidebar-profile-email">{{ strtoupper(Auth::user()->role) }}</div>
        </div>
    </div>
    @endauth
</div>