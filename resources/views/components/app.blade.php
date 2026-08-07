{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Remind Kas</title>

    {{-- Bootstrap & Icons --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* ══════════════════════════════════════
           DESIGN TOKENS
        ══════════════════════════════════════ */
        :root {
            --primary: #3A6EA5;
            --primary-dark: #2d5580;
            --primary-light: #BFD7ED;
            --soft-bg: #edf3fa;
            --sidebar-w: 282px;
            --topnav-h: 58px;
            --bottomnav-h: 66px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
            height: 100dvh;
            overflow: hidden;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--soft-bg);
            display: flex;
            flex-direction: column;
        }

        /* ══════════════════════════════════════
           OVERLAY
        ══════════════════════════════════════ */
        .overlay {
            position: fixed;
            inset: 0;
            z-index: 998;
            background: rgba(10, 26, 46, 0.55);
            backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        /* ══════════════════════════════════════
           SIDEBAR
        ══════════════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: var(--sidebar-w);
            background: #fff;
            z-index: 999;
            display: flex;
            flex-direction: column;
            transform: translateX(-100%);
            transition: transform 0.34s cubic-bezier(.4, 0, .2, 1);
            box-shadow: 6px 0 40px rgba(58, 110, 165, 0.14);
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .sb-head {
            background: linear-gradient(145deg, var(--primary-dark), var(--primary) 70%);
            padding: 22px 18px 18px;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }

        .sb-head::after {
            content: '';
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(191, 215, 237, 0.10);
            top: -60px;
            right: -50px;
        }

        .sb-close {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 2;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .sb-close:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .sb-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            position: relative;
            z-index: 1;
        }

        .sb-brand .lb {
            width: 38px;
            height: 38px;
            background: var(--primary-light);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sb-brand .lb i {
            font-size: 17px;
            color: var(--primary);
        }

        .sb-brand span {
            font-size: 17px;
            font-weight: 800;
            color: #fff;
        }

        .sb-user {
            display: flex;
            align-items: center;
            gap: 11px;
            background: rgba(255, 255, 255, 0.11);
            border-radius: 13px;
            padding: 10px 13px;
            position: relative;
            z-index: 1;
        }

        .sb-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            color: var(--primary);
            flex-shrink: 0;
        }

        .sb-user-info h6 {
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            margin: 0;
        }

        .sb-user-info small {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.6);
        }

        .sb-role {
            margin-left: auto;
            background: rgba(191, 215, 237, 0.22);
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 10px;
            font-weight: 700;
            color: var(--primary-light);
        }

        .sb-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 10px;
        }

        .sb-nav::-webkit-scrollbar {
            width: 0;
        }

        .sb-section {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            color: #aabfd4;
            padding: 10px 10px 5px;
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 12px;
            text-decoration: none;
            margin-bottom: 2px;
            position: relative;
            cursor: pointer;
            transition: background 0.18s;
        }

        .sb-link .si {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #f0f6fc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #6a8fac;
            flex-shrink: 0;
            transition: background 0.18s, color 0.18s;
        }

        .sb-link .sl {
            font-size: 13px;
            font-weight: 600;
            color: #3d5a76;
            flex: 1;
        }

        .sb-link .sc {
            font-size: 10px;
            font-weight: 700;
            background: #fee5e5;
            color: #e74c3c;
            border-radius: 5px;
            padding: 2px 6px;
        }

        .sb-link .sc.info {
            background: #e0f0fb;
            color: var(--primary);
        }

        .sb-link:hover {
            background: #f2f7fc;
        }

        .sb-link:hover .si {
            background: var(--primary-light);
            color: var(--primary);
        }

        .sb-link.active {
            background: linear-gradient(135deg, rgba(58, 110, 165, 0.11), rgba(58, 110, 165, 0.06));
        }

        .sb-link.active .si {
            background: var(--primary);
            color: #fff;
        }

        .sb-link.active .sl {
            color: var(--primary);
            font-weight: 700;
        }

        .sb-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 55%;
            background: var(--primary);
            border-radius: 0 3px 3px 0;
        }

        .sb-foot {
            padding: 10px;
            border-top: 1px solid #ecf3fa;
            flex-shrink: 0;
        }

        .sb-logout {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 14px;
            border-radius: 12px;
            border: none;
            background: #fff5f5;
            color: #e74c3c;
            font-size: 13px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background 0.2s;
        }

        .sb-logout i {
            font-size: 17px;
        }

        .sb-logout:hover {
            background: #fdecea;
        }

        /* ══════════════════════════════════════
           TOP NAVBAR
        ══════════════════════════════════════ */
        .top-nav {
            background: #fff;
            box-shadow: 0 2px 14px rgba(58, 110, 165, 0.08);
            padding: 0 16px;
            flex-shrink: 0;
            z-index: 90;
        }

        .top-nav-inner {
            display: flex;
            align-items: center;
            gap: 10px;
            height: var(--topnav-h);
        }

        .btn-burger {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #f0f6fc;
            border: none;
            color: var(--primary);
            font-size: 19px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background 0.2s;
        }

        .btn-burger:hover {
            background: var(--primary-light);
        }

        .tn-title {
            font-size: 16px;
            font-weight: 800;
            color: #18283c;
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .tn-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tn-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            background: #f0f6fc;
            color: #5a82a0;
            font-size: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: background 0.18s;
        }

        .tn-btn:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .badge-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            background: #e74c3c;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .search-collapse {
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.3s ease, padding 0.3s;
        }

        .search-collapse.open {
            max-height: 54px;
            padding: 6px 0 8px;
        }

        .s-wrap {
            position: relative;
        }

        .s-wrap i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #aabfd4;
            font-size: 14px;
            pointer-events: none;
        }

        .s-wrap input {
            width: 100%;
            border: 1.5px solid #d9e8f5;
            border-radius: 12px;
            padding: 10px 14px 10px 38px;
            font-size: 13px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fbfe;
            color: #18283c;
            outline: none;
        }

        .s-wrap input:focus {
            border-color: var(--primary);
            background: #fff;
        }

        /* ══════════════════════════════════════
           NOTIFICATION PANEL
        ══════════════════════════════════════ */
        .notif-panel {
            position: fixed;
            top: 64px;
            right: 12px;
            width: calc(100% - 24px);
            max-width: 340px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(58, 110, 165, 0.16);
            z-index: 300;
            overflow: hidden;
            transform: translateY(-10px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.25s ease;
        }

        .notif-panel.open {
            transform: translateY(0);
            opacity: 1;
            pointer-events: all;
        }

        .np-head {
            padding: 13px 16px;
            border-bottom: 1px solid #f0f6fc;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .np-head h6 {
            font-size: 14px;
            font-weight: 700;
            color: #18283c;
            margin: 0;
        }

        .np-head a {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
        }

        .nitem {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 11px 16px;
            border-bottom: 1px solid #f7f9fc;
            cursor: pointer;
        }

        .nitem:last-child {
            border-bottom: none;
        }

        .nitem.unread {
            background: #f6fafe;
        }

        .ndot {
            width: 8px;
            height: 8px;
            background: var(--primary);
            border-radius: 50%;
            margin-top: 5px;
            flex-shrink: 0;
        }

        .ndot.read {
            background: transparent;
        }

        .ntext p {
            font-size: 12px;
            color: #3d5a76;
            font-weight: 500;
            margin: 0 0 2px;
            line-height: 1.4;
        }

        .ntext small {
            font-size: 10px;
            color: #aabfd4;
        }

        /* ══════════════════════════════════════
           MAIN SCROLL AREA
        ══════════════════════════════════════ */
        .main-area {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: var(--bottomnav-h);
        }

        .main-area::-webkit-scrollbar {
            width: 0;
        }

        /* ══════════════════════════════════════
           BOTTOM NAVIGATION
        ══════════════════════════════════════ */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            box-shadow: 0 -4px 24px rgba(58, 110, 165, 0.10);
            display: flex;
            align-items: center;
            padding: 8px 8px calc(8px + env(safe-area-inset-bottom));
            z-index: 90;
            border-top: 1px solid #eaf2fb;
        }

        .bn-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            padding: 6px 4px;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.18s;
        }

        .bn-item .bn-icon {
            font-size: 22px;
            color: #a8c4db;
            transition: color 0.18s;
        }

        .bn-item .bn-label {
            font-size: 10px;
            font-weight: 600;
            color: #a8c4db;
            transition: color 0.18s;
        }

        .bn-item.active .bn-icon {
            color: var(--primary);
        }

        .bn-item.active .bn-label {
            color: var(--primary);
        }

        .bn-item:hover {
            background: #f0f6fc;
        }

        .bn-fab {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .fab-btn {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            border: none;
            color: #fff;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 18px rgba(58, 110, 165, 0.40);
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: -20px;
        }

        .fab-btn:hover {
            transform: scale(1.07);
            box-shadow: 0 6px 24px rgba(58, 110, 165, 0.50);
        }

        /* ══════════════════════════════════════
           PAGE-SPECIFIC UTILS
        ══════════════════════════════════════ */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up {
            animation: fadeUp 0.4s ease both;
        }

        .fade-up-1 {
            animation-delay: .07s;
        }

        .fade-up-2 {
            animation-delay: .14s;
        }

        .fade-up-3 {
            animation-delay: .21s;
        }

        .fade-up-4 {
            animation-delay: .28s;
        }
    </style>

    {{-- Extra styles per-halaman --}}
    @stack('styles')
</head>

<body>

    {{-- ① SIDEBAR --}}
    @include('components.sidebar')

    {{-- ② NAVBAR --}}
    @include('components.navbar', [
        'pageTitle' => $pageTitle ?? 'Dashboard',
        'notifikasi' => $notifikasi ?? [],
        'notifCount' => $notifCount ?? 0,
    ])

    {{-- Modal Bayar --}}
    @if(Auth::check() && Auth::user()->role != 0)
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bayar Kas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-grid gap-2">
                       <form action="{{ Auth::user()->role == 1 ? route('bendahara.bayar-kas.proses') : route('siswa.bayar-kas.proses') }}" method="POST">
                        @csrf
                        @php
                            // Menghitung minggu ke berapa hari ini (maksimal minggu ke-4)
                            $mingguIni = min(ceil(date('j') / 7), 4);
                        @endphp
                        <div class="mb-3">
                            <label for="tanggalBayar" class="form-label">Tanggal Bayar</label>
                            <input type="date" class="form-control" id="tanggalBayar" name="tanggalBayar" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <select name="minggu" class="form-select" style="border: 1.5px solid #d9e8f5; background: #f8fbfe; color: #18283c; font-weight: 600; outline: none; box-shadow: none; border-radius: 12px; padding: 10px 14px;">
                                <option value="" disabled>Pilih Minggu</option>
                                <option value="1" {{ $mingguIni == 1 ? 'selected' : '' }}>Minggu Ke-1</option>
                                <option value="2" {{ $mingguIni == 2 ? 'selected' : '' }}>Minggu Ke-2</option>
                                <option value="3" {{ $mingguIni == 3 ? 'selected' : '' }}>Minggu Ke-3</option>
                                <option value="4" {{ $mingguIni == 4 ? 'selected' : '' }}>Minggu Ke-4</option>
                            </select>
                        </div>
                        <input type="hidden" name="nominal" value="10000">
                        <div class="input-group mb-3">
                            <span class="input-group-text" style="background: #f0f6fc; border: 1.5px solid #d9e8f5; border-right: none; color: #5a82a0; font-weight: 600;">Rp</span>
                            <input type="text" class="form-control" value="10.000" readonly style="border: 1.5px solid #d9e8f5; border-left: none; background: #f8fbfe; color: #18283c; font-weight: 700; outline: none; box-shadow: none;">
                        </div>
                        <button type="submit" class="btn btn-primary w-100" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; padding: 10px 14px; border-radius: 12px; font-weight: 600;">Bayar Kas</button>
                       </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Cek Pembayaran Kas --}}
    @if(Auth::check() && Auth::user()->role != 0 && $status_bayar_minggu_ini == "Belum Bayar")
    <div class="modal fade" id="modalCek" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bayar Kas, Tanggal {{ date('Y-m-d') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="d-grid gap-2">
                       <form action="{{ Auth::user()->role == 1 ? route('bendahara.bayar-kas.proses') : route('siswa.bayar-kas.proses') }}" method="POST">
                        @csrf
                        @php
                            // Menghitung minggu ke berapa hari ini (maksimal minggu ke-4)
                            $mingguIni = min(ceil(date('j') / 7), 4);
                        @endphp
                        <input type="hidden" name="tanggalBayar" value="{{ date('Y-m-d') }}">
                        <div class="mb-3">
                            <select name="minggu" class="form-select" style="border: 1.5px solid #d9e8f5; background: #f8fbfe; color: #18283c; font-weight: 600; outline: none; box-shadow: none; border-radius: 12px; padding: 10px 14px;">
                                <option value="" disabled>Pilih Minggu</option>
                                <option value="1" {{ $mingguIni == 1 ? 'selected' : '' }}>Minggu Ke-1</option>
                                <option value="2" {{ $mingguIni == 2 ? 'selected' : '' }}>Minggu Ke-2</option>
                                <option value="3" {{ $mingguIni == 3 ? 'selected' : '' }}>Minggu Ke-3</option>
                                <option value="4" {{ $mingguIni == 4 ? 'selected' : '' }}>Minggu Ke-4</option>
                            </select>
                        </div>
                        <input type="hidden" name="nominal" value="10000">
                        <div class="input-group mb-3">
                            <span class="input-group-text" style="background: #f0f6fc; border: 1.5px solid #d9e8f5; border-right: none; color: #5a82a0; font-weight: 600;">Rp</span>
                            <input type="text" class="form-control" value="10.000" readonly style="border: 1.5px solid #d9e8f5; border-left: none; background: #f8fbfe; color: #18283c; font-weight: 700; outline: none; box-shadow: none;">
                        </div>
                        <button type="submit" class="btn btn-primary w-100" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; padding: 10px 14px; border-radius: 12px; font-weight: 600;">Bayar Kas</button>
                       </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ③ MAIN CONTENT --}}
    <div class="main-area" id="mainArea">
        @yield('content')
    </div>

    {{-- ④ BOTTOM NAV --}}
    @include('components.bottom-nav')

    {{-- Bootstrap JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    {{-- Core App JS --}}
    <script>
        /* ─── Sidebar ─── */
        function openSidebar() {
            document.getElementById('sidebar').classList.add('open');
            document.getElementById('overlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('overlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        /* ─── Search ─── */
        let searchOpen = false;

        function toggleSearch() {
            searchOpen = !searchOpen;
            document.getElementById('searchBar').classList.toggle('open', searchOpen);
            if (searchOpen) {
                setTimeout(() => document.querySelector('#searchBar input')?.focus(), 100);
            }
            closeNotif();
        }

        /* ─── Notifikasi ─── */
        let notifOpen = false;

        function toggleNotif() {
            notifOpen = !notifOpen;
            document.getElementById('notifPanel').classList.toggle('open', notifOpen);
            if (notifOpen && searchOpen) {
                searchOpen = false;
                document.getElementById('searchBar').classList.remove('open');
            }
        }

        function closeNotif() {
            notifOpen = false;
            document.getElementById('notifPanel').classList.remove('open');
        }

        /* ─── Close panels on outside click ─── */
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.top-nav') && !e.target.closest('.notif-panel')) {
                closeNotif();
            }
        });

        // Success/Error Messages
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        /* ─── CSRF untuk fetch/axios ─── */
        window.csrfToken = '{{ csrf_token() }}';
    </script>

    {{-- Extra scripts per-halaman --}}
    @stack('scripts')

    @if(Auth::check() && Auth::user()->role != 0 && $status_bayar_minggu_ini == "Belum Bayar")
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modalEl = document.getElementById('modalCek');
            if (modalEl) {
                var myModal = new bootstrap.Modal(modalEl);
                myModal.show();
            }
        });
    </script>
    @endif
</body>

</html>
