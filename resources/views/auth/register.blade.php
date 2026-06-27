<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register</title>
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
            background: linear-gradient(160deg, #2d5580 0%, #3A6EA5 50%, #5589ba 100%);
            width: 38%;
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
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: rgba(191, 215, 237, 0.10);
            bottom: -80px;
            right: -80px;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(191, 215, 237, 0.07);
            top: 60px;
            right: 40px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 48px;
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
        }

        .steps-container {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .steps-container h2 {
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            line-height: 1.25;
            margin-bottom: 8px;
        }

        .steps-container h2 span {
            color: var(--primary-light);
        }

        .steps-container .desc {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 36px;
            max-width: 280px;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 20px;
        }

        .step-num {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 10px;
            background: rgba(191, 215, 237, 0.18);
            border: 1.5px solid rgba(191, 215, 237, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: var(--primary-light);
        }

        .step-text h6 {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            margin: 0 0 2px;
        }

        .step-text p {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
            margin: 0;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 32px;
            overflow-y: auto;
        }

        .card-register {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 48px rgba(58, 110, 165, 0.10);
            padding: 44px 44px;
            width: 100%;
            max-width: 520px;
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

        .card-register h2 {
            font-size: 24px;
            font-weight: 800;
            color: #18283c;
            margin-bottom: 4px;
        }

        .card-register .subtitle {
            color: #7a92aa;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .section-divider {
            font-size: 11px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0 16px;
        }

        .section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e8f0f8;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #3d5266;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .form-control,
        .form-select {
            border: 1.5px solid #d9e8f5;
            border-radius: 11px;
            padding: 11px 14px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #18283c;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(58, 110, 165, 0.10);
            outline: none;
        }

        .form-control.input-with-icon {
            padding-left: 42px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a8c4db;
            font-size: 15px;
            pointer-events: none;
        }

        .input-group .form-control {
            border-right: none;
            border-radius: 11px 0 0 11px;
        }

        .input-group .btn-toggle-pass {
            border: 1.5px solid #d9e8f5;
            border-left: none;
            border-radius: 0 11px 11px 0;
            background: #fff;
            color: #7a92aa;
            padding: 0 14px;
            transition: color 0.2s;
        }

        .input-group .btn-toggle-pass:hover {
            color: var(--primary);
        }

        .password-strength {
            height: 4px;
            border-radius: 4px;
            background: #e8f0f8;
            margin-top: 8px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            border-radius: 4px;
            width: 0%;
            transition: width 0.3s, background 0.3s;
        }

        .btn-register {
            background: linear-gradient(135deg, #3A6EA5, #2d5580);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            padding: 13px;
            width: 100%;
            margin-top: 8px;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 18px rgba(58, 110, 165, 0.30);
        }

        .btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(58, 110, 165, 0.40);
            color: #fff;
        }

        .terms-text {
            font-size: 12px;
            color: #a0b5c8;
            text-align: center;
            margin-top: 14px;
        }

        .terms-text a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .terms-text a:hover {
            text-decoration: underline;
        }

        .login-link {
            text-align: center;
            font-size: 14px;
            color: #7a92aa;
            margin-top: 20px;
        }

        .login-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        @media (max-width: 768px) {
            .left-panel {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- LEFT -->
    <div class="left-panel d-none d-lg-flex">
        <div class="brand-logo">
            <div class="icon-wrap"><i class="bi bi-hospital"></i></div>
            <span>Remind Kas</span>
        </div>

        <div class="steps-container">
            <h2>Buat Akun<br /><span>Baru ✨</span></h2>
            <p class="desc">Daftarkan diri Anda untuk mengakses seluruh fitur Remind Kas</p>

            <div class="step-item">
                <div class="step-num">1</div>
                <div class="step-text">
                    <h6>Data Pribadi</h6>
                    <p>Isi nama lengkap dan NIS Anda</p>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                <div class="step-text">
                    <h6>Informasi Akun</h6>
                    <p>Buat user dan password yang kuat</p>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="right-panel">
        <div class="card-register">
            <h2>Pendaftaran Akun</h2>
            <p class="subtitle">Lengkapi formulir berikut untuk membuat akun baru</p>

            <!-- DATA PRIBADI -->
            <div class="section-divider">Data Pribadi</div>

            <form action="{{ route('auth.register.proses') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text" class="form-control input-with-icon" name="nama_lengkap"
                                placeholder="Contoh: Fauzan" />
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">NIS</label>
                        <div class="input-wrapper">
                            <i class="bi bi-card-text input-icon"></i>
                            <input type="text" class="form-control input-with-icon" placeholder="NIS" name="nis" />
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Kelas</label>
                        <select class="form-select" name="kelas">
                            <option value="" disabled selected>Pilih Kelas...</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->kelas_id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <div class="input-wrapper">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" class="form-control input-with-icon" placeholder="fauzan@gmail.com" name="email" />
                        </div>
                    </div>
                </div>

                <!-- INFORMASI AKUN -->
                <div class="section-divider">Informasi Akun</div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="pass1" placeholder="Min. 8 karakter..." name="password"
                                oninput="checkStrength(this.value)" />
                            <button class="btn-toggle-pass" onclick="togglePass('pass1','eye1')" type="button">
                                <i class="bi bi-eye" id="eye1"></i>
                            </button>
                        </div>
                        <div class="password-strength mt-1">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                        <small class="text-muted" id="strengthLabel" style="font-size:11px;"></small>
                    </div>
                </div>

                <button type="submit" class="btn btn-register mt-3">
                    <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                </button>
            </form>

            <div class="login-link">
                Sudah punya akun? <a href="/">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        function checkStrength(val) {
            const bar = document.getElementById('strengthBar');
            const label = document.getElementById('strengthLabel');
            if (!val) {
                bar.style.width = '0%';
                label.textContent = '';
                return;
            }
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            const levels = [{
                    w: '25%',
                    c: '#e74c3c',
                    t: 'Lemah'
                },
                {
                    w: '50%',
                    c: '#e67e22',
                    t: 'Sedang'
                },
                {
                    w: '75%',
                    c: '#f1c40f',
                    t: 'Cukup Kuat'
                },
                {
                    w: '100%',
                    c: '#27ae60',
                    t: 'Sangat Kuat'
                },
            ];
            const lvl = levels[score - 1] || levels[0];
            bar.style.width = lvl.w;
            bar.style.background = lvl.c;
            label.textContent = lvl.t;
            label.style.color = lvl.c;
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
