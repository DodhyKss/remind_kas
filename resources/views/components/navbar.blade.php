{{-- resources/views/components/navbar.blade.php --}}

{{-- Notification Dropdown --}}
<div class="notif-panel" id="notifPanel">
    <div class="np-head">
        <h6>Notifikasi</h6>
    </div>

    @php
        $latestNotifs = \App\Models\Notifikasi::latest('tanggal_notif')->take(2)->get();
    @endphp

    @forelse($latestNotifs as $notif)
        <div class="nitem unread">
            <div class="ndot"></div>
            <div class="ntext">
                <p style="margin: 0; font-size: 13px; font-weight: 600; color: #18283c;">{{ $notif->isi_notif }}</p>
                <small style="font-size: 10px; color: #aabfd4;">{{ \Carbon\Carbon::parse($notif->tanggal_notif)->diffForHumans() }}</small>
            </div>
        </div>
    @empty
        <div class="nitem text-center" style="padding: 20px;">
            <div class="ntext mx-auto" style="color: #aabfd4; font-size: 12px; font-weight: 600;">Belum ada notifikasi terbaru</div>
        </div>
    @endforelse
</div>

{{-- Top Navbar --}}
<div class="top-nav">
    <div class="top-nav-inner">
        <button class="btn-burger" onclick="openSidebar()">
            <i class="bi bi-list"></i>
        </button>

        <span class="tn-title">{{ $pageTitle ?? 'Dashboard' }}</span>

        <div class="tn-actions">

            <button class="tn-btn" onclick="toggleNotif()" title="Notifikasi">
                <i class="bi bi-bell"></i>
                @if(($notifCount ?? 0) > 0)
                    <div class="badge-dot"></div>
                @endif
            </button>

            {{-- User Dropdown --}}
            <div class="dropdown">
                <button class="tn-btn" style="background:var(--primary-light);"
                        data-bs-toggle="dropdown" aria-expanded="false" title="Profil">
                    <span style="font-size:12px;font-weight:800;color:var(--primary);">
                        {{ strtoupper(substr(auth()->user()->nama_lengkap ?? 'U', 0, 2)) }}
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="border-radius:14px; border:none; box-shadow:0 8px 32px rgba(58,110,165,0.15); font-family:'Plus Jakarta Sans',sans-serif; min-width:200px; padding:8px;">
                    <li>
                        <div style="padding:10px 14px; border-bottom:1px solid #f0f6fc; margin-bottom:6px;">
                            <div style="font-size:13px;font-weight:700;color:#18283c;">{{ auth()->user()->nama_lengkap ?? 'Guest' }}</div>
                            <div style="font-size:11px;color:#8aa8c4;">{{ auth()->user()->email ?? '' }}</div>
                        </div>
                    </li>
                    <li><a class="dropdown-item" href="{{ auth()->user()->role == 1 ? route('bendahara.profile.page') : (auth()->user()->role == 0 ? route('admin.profile.page') : route('siswa.profile.page')) }}" style="border-radius:10px;font-size:13px;font-weight:600;color:#3d5a76;padding:9px 14px;">
                        <i class="bi bi-person me-2" style="color:var(--primary);"></i>Profil Saya
                    </a></li>
                    <li><hr class="dropdown-divider" style="border-color:#f0f6fc;margin:6px 0;"></li>
                    <li>
                        <form method="POST" action="{{ route('auth.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item" style="border-radius:10px;font-size:13px;font-weight:600;color:#e74c3c;padding:9px 14px;">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
