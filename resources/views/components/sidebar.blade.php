{{-- resources/views/components/sidebar.blade.php --}}
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<div class="sidebar" id="sidebar">
    <button class="sb-close" onclick="closeSidebar()"><i class="bi bi-x-lg"></i></button>

    {{-- Header --}}
    <div class="sb-head">
        <div class="sb-brand">
            <div class="lb"><i class="bi bi-hospital"></i></div>
            <span>Remind Kas</span>
        </div>
        <div class="sb-user">
            <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->nama_lengkap ?? 'U', 0, 2)) }}</div>
            <div class="sb-user-info">
                <h6>{{ auth()->user()->nama_lengkap ?? 'Guest' }}</h6>
                <small>{{ auth()->user()->role == 1 ? 'Bendahara' : (auth()->user()->role == 0 ? 'Admin' : 'Siswa') }}</small>
            </div>
            <div class="sb-role">{{ auth()->user()->role == 1 ? 'Bendahara' : (auth()->user()->role == 0 ? 'Admin' : 'Siswa') }}</div>
        </div>
    </div>

    @if(auth()->user()->role == 0)
        {{-- Navigation Admin --}}
        <nav class="sb-nav">
            <div class="sb-section">Utama</div>

            <a class="sb-link {{ request()->routeIs('admin.dashboard.page') ? 'active' : '' }}" href="{{ route('admin.dashboard.page') }}">
                <div class="si"><i class="bi bi-grid-1x2-fill"></i></div>
                <span class="sl">Dashboard</span>
            </a>

            <div class="sb-section">Kelola Data</div>

            <a class="sb-link {{ request()->routeIs('admin.kelas.page') ? 'active' : '' }}" href="{{ route('admin.kelas.page') }}">
                <div class="si"><i class="bi bi-diagram-3"></i></div>
                <span class="sl">Manajemen Kelas</span>
            </a>

            <a class="sb-link {{ request()->routeIs('admin.bendahara.page') ? 'active' : '' }}" href="{{ route('admin.bendahara.page') }}">
                <div class="si"><i class="bi bi-person-badge"></i></div>
                <span class="sl">Manajemen Bendahara</span>
            </a>

            <a class="sb-link {{ request()->routeIs('admin.siswa.page') ? 'active' : '' }}" href="{{ route('admin.siswa.page') }}">
                <div class="si"><i class="bi bi-people"></i></div>
                <span class="sl">Manajemen Siswa</span>
            </a>

            <div class="sb-section">Pengaturan</div>

            <a class="sb-link {{ request()->routeIs('admin.profile.page') ? 'active' : '' }}" href="{{ route('admin.profile.page') }}">
                <div class="si"><i class="bi bi-person"></i></div>
                <span class="sl">Profile</span>
            </a>
        </nav>
    @elseif(auth()->user()->role == 1)
        {{-- Navigation Bendahara --}}
        <nav class="sb-nav">
            <div class="sb-section">Utama</div>

            <a class="sb-link {{ request()->routeIs('bendahara.dashboard.page') ? 'active' : '' }}" href="{{ route('bendahara.dashboard.page') }}">
                <div class="si"><i class="bi bi-grid-1x2-fill"></i></div>
                <span class="sl">Dashboard</span>
            </a>

            <a class="sb-link {{ request()->routeIs('bendahara.daftar-anggota.page') ? 'active' : '' }}" href="{{ route('bendahara.daftar-anggota.page') }}">
                <div class="si"><i class="bi bi-people"></i></div>
                <span class="sl">Daftar Anggota Kelas</span>
            </a>

            <a class="sb-link {{ request()->routeIs('bendahara.daftar-pembayaran.page') ? 'active' : '' }}" href="{{ route('bendahara.daftar-pembayaran.page') }}">
                <div class="si"><i class="bi bi-file-earmark-medical"></i></div>
                <span class="sl">Daftar Pembayaran Kas</span>
            </a>

            <a class="sb-link {{ request()->routeIs('bendahara.buku-kas.page') ? 'active' : '' }}" href="{{ route('bendahara.buku-kas.page') }}">
                <div class="si"><i class="bi bi-calendar2-week"></i></div>
                <span class="sl">Buku Kas Kelas</span>
            </a>

            <div class="sb-section">Laporan</div>

            <a class="sb-link {{ request()->routeIs('bendahara.laporan-pemasukan.page') ? 'active' : '' }}" href="{{ route('bendahara.laporan-pemasukan.page') }}">
                <div class="si"><i class="bi bi-file-earmark-arrow-down"></i></div>
                <span class="sl">Laporan Pemasukan Kas</span>
            </a>

            <a class="sb-link {{ request()->routeIs('bendahara.laporan-pengeluaran.page') ? 'active' : '' }}" href="{{ route('bendahara.laporan-pengeluaran.page') }}">
                <div class="si"><i class="bi bi-file-earmark-arrow-up"></i></div>
                <span class="sl">Laporan Pengeluaran Kas</span>
            </a>

            <div class="sb-section">Pengaturan</div>

            <a class="sb-link {{ request()->routeIs('bendahara.profile.page') ? 'active' : '' }}" href="{{ route('bendahara.profile.page') }}">
                <div class="si"><i class="bi bi-heart-pulse"></i></div>
                <span class="sl">Profile</span>
            </a>

            <a class="sb-link {{ request()->routeIs('bendahara.notifikasi.page') ? 'active' : '' }}" href="{{ route('bendahara.notifikasi.page') }}">
                <div class="si"><i class="bi bi-bell"></i></div>
                <span class="sl">Kirim Notifikasi</span>
            </a>
        </nav>
    @else
        {{-- Navigation Siswa --}}
        <nav class="sb-nav">
            <div class="sb-section">Utama</div>

            <a class="sb-link {{ request()->routeIs('siswa.dashboard.page') ? 'active' : '' }}" href="{{ route('siswa.dashboard.page') }}">
                <div class="si"><i class="bi bi-grid-1x2-fill"></i></div>
                <span class="sl">Dashboard</span>
            </a>

            <a class="sb-link {{ request()->routeIs('siswa.bayar-kas.page') ? 'active' : '' }}" href="{{ route('siswa.bayar-kas.page') }}">
                <div class="si"><i class="bi bi-people"></i></div>
                <span class="sl">Bayar Kas</span>
            </a>

            <a class="sb-link {{ request()->routeIs('siswa.laporan-pembayaran-kas.page') ? 'active' : '' }}" href="{{ route('siswa.laporan-pembayaran-kas.page') }}">
                <div class="si"><i class="bi bi-file-earmark-medical"></i></div>
                <span class="sl">Laporan Pembayaran Kas</span>
            </a>

            <a class="sb-link {{ request()->routeIs('siswa.profile.page') ? 'active' : '' }}" href="{{ route('siswa.profile.page') }}">
                <div class="si"><i class="bi bi-calendar2-week"></i></div>
                <span class="sl">Profile</span>
            </a>
        </nav>
    @endif
    
    {{-- Footer --}}
    <div class="sb-foot">
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button type="submit" class="sb-logout">
                <i class="bi bi-box-arrow-left"></i>
                Keluar dari Sistem
            </button>
        </form>
    </div>
</div>
