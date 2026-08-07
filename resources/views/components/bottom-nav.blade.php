{{-- resources/views/components/bottom-nav.blade.php --}}

<div class="bottom-nav">
    @if(Auth::user()->role == 0)
        <a href="{{ route('admin.dashboard.page') }}"
        class="bn-item {{ request()->routeIs('admin.dashboard.page') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill bn-icon"></i>
            <span class="bn-label">Beranda</span>
        </a>

        <a href="{{ route('admin.kelas.page') }}"
        class="bn-item {{ request()->routeIs('admin.kelas.page') ? 'active' : '' }}">
            <i class="bi bi-diagram-3 bn-icon"></i>
            <span class="bn-label">Kelas</span>
        </a>

        <div class="bn-fab">
            <a href="{{ route('admin.kelas.page') }}" class="fab-btn" title="Tambah Kelas">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>

        <a href="{{ route('admin.siswa.page') }}"
        class="bn-item {{ request()->routeIs('admin.siswa.page') ? 'active' : '' }}">
            <i class="bi bi-people bn-icon"></i>
            <span class="bn-label">Siswa</span>
        </a>

        <a href="{{ route('admin.profile.page') }}"
        class="bn-item {{ request()->routeIs('admin.profile.page') ? 'active' : '' }}">
            <i class="bi bi-person bn-icon"></i>
            <span class="bn-label">Profil</span>
        </a>
    @elseif(Auth::user()->role == 1)
        <a href="{{ route('bendahara.dashboard.page') }}"
        class="bn-item {{ request()->routeIs('bendahara.dashboard.page') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill bn-icon"></i>
            <span class="bn-label">Beranda</span>
        </a>

        <a href="{{ route('bendahara.bayar-kas.page') }}"
        class="bn-item {{ request()->routeIs('bendahara.bayar-kas.page') ? 'active' : '' }}">
            <i class="bi bi-cash-coin bn-icon"></i>
            <span class="bn-label">Bayar Kas</span>
        </a>

        {{-- FAB Center --}}
        <div class="bn-fab">
            <button class="fab-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambah"
                    title="Tambah Data">
                <i class="bi bi-credit-card-2-back-fill"></i>
            </button>
        </div>

        <a href="{{ route('bendahara.laporan-pembayaran-kas.page') }}"
        class="bn-item {{ request()->routeIs('bendahara.laporan-pembayaran-kas.page') ? 'active' : '' }}">
            <i class="bi bi-receipt bn-icon"></i>
            <span class="bn-label">Laporan</span>
        </a>

        <a href="{{ route('bendahara.profile.page') }}"
        class="bn-item {{ request()->routeIs('profil.*') ? 'active' : '' }}">
            <i class="bi bi-person bn-icon"></i>
            <span class="bn-label">Profil</span>
        </a>
    @else 
        <a href="{{ route('siswa.dashboard.page') }}"
        class="bn-item {{ request()->routeIs('siswa.dashboard.page') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill bn-icon"></i>
            <span class="bn-label">Beranda</span>
        </a>

        <a href="{{ route('siswa.bayar-kas.page') }}"
        class="bn-item {{ request()->routeIs('siswa.bayar-kas.page') ? 'active' : '' }}">
            <i class="bi bi-cash-coin bn-icon"></i>
            <span class="bn-label">Bayar Kas</span>
        </a>

        {{-- FAB Center --}}
        <div class="bn-fab">
            <button class="fab-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambah"
                    title="Tambah Data">
                <i class="bi bi-credit-card-2-back-fill"></i>
            </button>
        </div>

        <a href="{{ route('siswa.laporan-pembayaran-kas.page') }}"
        class="bn-item {{ request()->routeIs('siswa.laporan-pembayaran-kas.page') ? 'active' : '' }}">
            <i class="bi bi-receipt bn-icon"></i>
            <span class="bn-label">Laporan</span>
        </a>

        <a href="{{ route('siswa.profile.page') }}"
        class="bn-item {{ request()->routeIs('siswa.profile.page') ? 'active' : '' }}">
            <i class="bi bi-person bn-icon"></i>
            <span class="bn-label">Profil</span>
        </a>
    @endif
</div>


