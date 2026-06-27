<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #3A6EA5;
            --primary-dark: #2d5580;
            --primary-light: #BFD7ED;
            --soft-bg: #f0f6fc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--soft-bg);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: stretch;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            background: linear-gradient(160deg, #3A6EA5 0%, #2d5580 60%, #1e3d5f 100%);
            width: 42%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 56px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: rgba(191, 215, 237, 0.12);
            top: -100px;
            right: -120px;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(191, 215, 237, 0.08);
            bottom: -60px;
            left: -70px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 56px;
            position: relative;
            z-index: 1;
        }

        .brand-logo .icon-wrap {
            width: 48px;
            height: 48px;
            background: var(--primary-light);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo .icon-wrap i {
            font-size: 22px;
            color: var(--primary);
        }

        .brand-logo span {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
        }

        .left-panel h1 {
            font-size: 38px;
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .left-panel h1 span {
            color: var(--primary-light);
        }

        .left-panel p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 15px;
            line-height: 1.7;
            max-width: 320px;
            position: relative;
            z-index: 1;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 32px 0 0;
            position: relative;
            z-index: 1;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 14px;
        }

        .feature-list li .dot {
            width: 28px;
            height: 28px;
            background: rgba(191, 215, 237, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-list li .dot i {
            font-size: 13px;
            color: var(--primary-light);
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 32px;
        }

        .card-login {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 48px rgba(58, 110, 165, 0.10);
            padding: 48px 44px;
            width: 100%;
            max-width: 420px;
            animation: fadeUp 0.5s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-login h2 {
            font-size: 26px;
            font-weight: 800;
            color: #18283c;
            margin-bottom: 4px;
        }

        .card-login .subtitle {
            color: #7a92aa;
            font-size: 14px;
            margin-bottom: 36px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #3d5266;
            margin-bottom: 6px;
        }

        .form-control {
            border: 1.5px solid #d9e8f5;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #18283c;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(58, 110, 165, 0.12);
            outline: none;
        }

        .input-group .form-control {
            border-right: none;
            border-radius: 12px 0 0 12px;
        }

        .input-group .btn-toggle-pass {
            border: 1.5px solid #d9e8f5;
            border-left: none;
            border-radius: 0 12px 12px 0;
            background: #fff;
            color: #7a92aa;
            padding: 0 16px;
            transition: color 0.2s;
        }

        .input-group .btn-toggle-pass:hover {
            color: var(--primary);
        }

        .btn-login {
            background: linear-gradient(135deg, #3A6EA5, #2d5580);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            padding: 13px;
            width: 100%;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 18px rgba(58, 110, 165, 0.30);
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(58, 110, 165, 0.40);
            color: #fff;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #b0c4d8;
            font-size: 12px;
            margin: 24px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e8f0f8;
        }

        .forgot-link {
            color: var(--primary);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .register-link {
            text-align: center;
            font-size: 14px;
            color: #7a92aa;
            margin-top: 24px;
        }

        .register-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .alert-custom {
            background: #fef0f0;
            border: 1.5px solid #f5c2c2;
            border-radius: 12px;
            color: #c0392b;
            font-size: 13px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .left-panel {
                display: none;
            }

            .right-panel {
                background: linear-gradient(160deg, #3A6EA5 0%, var(--soft-bg) 40%);
            }
        }
    </style>
</head>

<body>

    <!-- LEFT -->
    <div class="left-panel d-none d-lg-flex">
        <div class="brand-logo">
            <div class="icon-wrap"><i class="bi bi-hospital"></i></div>
            <span>RemindKas</span>
        </div>
        <h1>Selamat<br />Datang<br /><span>Kembali 👋</span></h1>
        <p>Sistem Informasi Manajemen Kas terpadu untuk sistem yang lebih efisien dan terdigitalisasi.</p>
        <ul class="feature-list">
            <li>
                <div class="dot"><i class="bi bi-shield-check"></i></div>
                Keamanan data terjamin & terenkripsi
            </li>
            <li>
                <div class="dot"><i class="bi bi-speedometer2"></i></div>
                Akses cepat ke semua modul RemindKas
            </li>
            <li>
                <div class="dot"><i class="bi bi-file-earmark-medical"></i></div>
                Laporan keuangan yang akurat dan terpercaya
            </li>
        </ul>
    </div>

    <!-- RIGHT -->
    <div class="right-panel">
        <div class="card-login">
            <h2>Masuk ke Akun</h2>
            <p class="subtitle">Masukkan kredensial Anda untuk melanjutkan</p>
            <form action="{{ route('auth.login.proses') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <div class="input-group">
                        <span class="input-group-text"
                            style="border:1.5px solid #d9e8f5; border-right:none; border-radius:12px 0 0 12px; background:#f8fbfe; color:#7a92aa;">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" class="form-control" style="border-left:none; border-radius:0 12px 12px 0;"
                            placeholder="Masukkan NIS..." name="username" />
                    </div>
                </div>

                <div class="mb-1">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"
                            style="border:1.5px solid #d9e8f5; border-right:none; border-radius:12px 0 0 12px; background:#f8fbfe; color:#7a92aa;">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" class="form-control" id="passwordInput" style="border-left:none;"
                            placeholder="Masukkan password..." name="password" />
                        <button class="btn-toggle-pass" onclick="togglePass()" type="button">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button class="btn btn-login mt-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>

                <div class="divider">atau</div>

                <div class="register-link">
                    Belum punya akun? <a href="{{ route('auth.register.page') }}">Daftar Sekarang</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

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
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>

</html>
