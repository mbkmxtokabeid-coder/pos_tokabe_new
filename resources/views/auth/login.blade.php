<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login &mdash; POS Tokabe | PT. Total Karya Berkah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Sistem POS & Invoice PT. Total Karya Berkah (Tokabe.id)" name="description" />
    <meta content="PT. Total Karya Berkah" name="author" />

    <!-- App favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}?v=3">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}?v=3">
    <link rel="icon" type="image/png" href="{{ asset('images/LogoTKB.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}?v=3">

    <!-- Bootstrap & Icons Css -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-Regular.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-Medium.ttf') }}') format('truetype');
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-SemiBold.ttf') }}') format('truetype');
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('{{ asset('fonts/PlusJakartaSans-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }

        :root {
            --tkb-green: #009944;
            --tkb-green-deep: #007A36;
            --tkb-green-soft: #E9F5EE;
            --tkb-page-bg: #F2F6F3;
            --tkb-card-bg: #FFFFFF;
            --tkb-input-bg: #F8FBF9;
            --tkb-border: #DCE7E0;
            --tkb-text: #1B2A22;
            --tkb-muted: #5F7267;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--tkb-page-bg);
            color: var(--tkb-text);
            -webkit-font-smoothing: antialiased;
        }

        .tkb-auth-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
            background:
                radial-gradient(ellipse 720px 380px at 15% 10%, rgba(0, 153, 68, 0.08) 0%, rgba(0, 153, 68, 0) 70%),
                radial-gradient(ellipse 620px 360px at 88% 90%, rgba(0, 153, 68, 0.07) 0%, rgba(0, 153, 68, 0) 70%),
                var(--tkb-page-bg);
        }

        .tkb-shell {
            width: 100%;
            max-width: 820px;
            background: var(--tkb-card-bg);
            border: 1px solid var(--tkb-border);
            border-radius: 18px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 320px 1fr;
            box-shadow: 0 18px 45px rgba(15, 46, 28, 0.08);
        }

        /* PANEL KIRI: HIJAU TKB + PUTIH */
        .tkb-brand-panel {
            background: linear-gradient(155deg, #009944 0%, #007E38 62%, #00662D 100%);
            color: #FFFFFF;
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .tkb-brand-panel::before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            top: -80px;
            right: -80px;
            pointer-events: none;
        }

        .tkb-brand-panel::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            bottom: -70px;
            left: -60px;
            pointer-events: none;
        }

        .tkb-brand-top {
            position: relative;
            z-index: 1;
        }

        .tkb-logo-badge {
            width: 74px;
            height: 74px;
            border-radius: 50%;
            background: #FFFFFF;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 22px rgba(0, 48, 20, 0.22);
            margin-bottom: 18px;
        }

        .tkb-logo-badge img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            display: block;
        }

        .tkb-brand-name {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #FFFFFF;
            margin: 0 0 4px;
        }

        .tkb-brand-company {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
            margin: 0 0 18px;
        }

        .tkb-brand-desc {
            font-size: 13px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.82);
            margin: 0;
        }

        .tkb-brand-bottom {
            position: relative;
            z-index: 1;
            margin-top: 28px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            font-size: 11.5px;
            color: rgba(255, 255, 255, 0.82);
        }

        /* PANEL KANAN: FORM LOGIN PUTIH BERSIH */
        .tkb-form-panel {
            padding: 42px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--tkb-card-bg);
        }

        .tkb-form-header {
            margin-bottom: 24px;
        }

        .tkb-form-header h1 {
            font-size: 21px;
            font-weight: 700;
            color: var(--tkb-text);
            margin: 0 0 6px;
        }

        .tkb-form-header p {
            font-size: 13.5px;
            color: var(--tkb-muted);
            margin: 0;
        }

        .tkb-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #34473D;
            margin-bottom: 7px;
            display: block;
        }

        .tkb-input-wrap {
            position: relative;
        }

        .tkb-input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #799083;
            font-size: 16px;
            pointer-events: none;
        }

        .tkb-input {
            width: 100%;
            height: 44px;
            padding: 10px 14px 10px 40px;
            background-color: var(--tkb-input-bg);
            border: 1px solid #D3E1D8;
            border-radius: 10px;
            color: var(--tkb-text);
            font-size: 13.5px;
            font-family: inherit;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        .tkb-input::placeholder {
            color: #93A69B;
        }

        .tkb-input:focus {
            outline: none;
            background-color: #FFFFFF;
            border-color: var(--tkb-green);
            box-shadow: 0 0 0 3px rgba(0, 153, 68, 0.14);
        }

        .tkb-input.is-invalid {
            border-color: #DC2626;
        }

        .tkb-input-pass {
            padding-right: 44px;
        }

        .tkb-pass-toggle {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #6B8275;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .tkb-pass-toggle:hover {
            color: var(--tkb-green-deep);
            background-color: var(--tkb-green-soft);
        }

        .tkb-btn-submit {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 10px;
            background: var(--tkb-green);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.2px;
            cursor: pointer;
            transition: background-color 0.16s ease, box-shadow 0.16s ease, transform 0.12s ease;
            box-shadow: 0 6px 16px rgba(0, 153, 68, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .tkb-btn-submit:hover {
            background: var(--tkb-green-deep);
            box-shadow: 0 8px 20px rgba(0, 122, 54, 0.28);
            transform: translateY(-1px);
        }

        .tkb-btn-submit:active {
            transform: translateY(0);
        }

        .tkb-alert {
            border-radius: 10px;
            font-size: 13px;
            padding: 10px 14px;
            margin-bottom: 18px;
            border: 1px solid transparent;
        }

        .tkb-alert-danger {
            background: #FEF2F2;
            border-color: #FECACA;
            color: #B91C1C;
        }

        .tkb-alert-success {
            background: #ECFDF5;
            border-color: #A7F3D0;
            color: #047857;
        }

        .tkb-footer {
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            color: var(--tkb-muted);
        }

        .tkb-footer strong {
            color: var(--tkb-text);
            font-weight: 600;
        }

        @media (max-width: 767px) {
            .tkb-shell {
                grid-template-columns: 1fr;
                max-width: 440px;
            }
            .tkb-brand-panel {
                padding: 28px 24px 24px;
                text-align: center;
            }
            .tkb-logo-badge {
                width: 64px;
                height: 64px;
                margin-bottom: 12px;
            }
            .tkb-brand-desc,
            .tkb-brand-bottom {
                display: none;
            }
            .tkb-brand-company {
                margin-bottom: 0;
            }
            .tkb-form-panel {
                padding: 28px 24px;
            }
        }
    </style>
</head>

<body>
    <div class="tkb-auth-wrapper">
        <div class="tkb-shell">
            {{-- PANEL KIRI: IDENTITAS HIJAU TKB --}}
            <div class="tkb-brand-panel">
                <div class="tkb-brand-top">
                    <div class="tkb-logo-badge">
                        <img src="{{ asset('images/LogoTKB.png') }}" alt="Logo PT. Total Karya Berkah">
                    </div>
                    <h2 class="tkb-brand-name">TOKABE.ID</h2>
                    <p class="tkb-brand-company">PT. Total Karya Berkah</p>
                    <p class="tkb-brand-desc">
                        Sistem manajemen POS, Invoice, Surat Tugas, dan Laporan Keuangan terpadu untuk operasional harian tim Tokabe.
                    </p>
                </div>
                <div class="tkb-brand-bottom">
                    Member of KADIN INDONESIA
                </div>
            </div>

            {{-- PANEL KANAN: FORM LOGIN --}}
            <div class="tkb-form-panel">
                <div class="tkb-form-header">
                    <h1>Selamat Datang</h1>
                    <p>Silakan masuk menggunakan akun Anda untuk melanjutkan.</p>
                </div>

                @if(session()->has('error'))
                    <div class="tkb-alert tkb-alert-danger d-flex align-items-center justify-content-between" role="alert">
                        <span><i class="ri-error-warning-line me-1"></i>{{ session('error') }}</span>
                        <button type="button" class="btn-close btn-sm ms-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="tkb-alert tkb-alert-success d-flex align-items-center justify-content-between" role="alert">
                        <span><i class="ri-checkbox-circle-line me-1"></i>{{ session('success') }}</span>
                        <button type="button" class="btn-close btn-sm ms-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" id="login_form">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="tkb-label">Email</label>
                        <div class="tkb-input-wrap">
                            <i class="ri-mail-line tkb-input-icon"></i>
                            <input type="email"
                                class="tkb-input @error('email') is-invalid @enderror"
                                id="username"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                autofocus
                                placeholder="Masukkan email Anda">
                        </div>
                        @error('email')
                            <div class="text-danger mt-1" style="font-size: 12px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password-input" class="tkb-label">Password</label>
                        <div class="tkb-input-wrap">
                            <i class="ri-lock-2-line tkb-input-icon"></i>
                            <input type="password"
                                class="tkb-input tkb-input-pass @error('password') is-invalid @enderror"
                                id="password-input"
                                name="password"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan password">
                            <button class="tkb-pass-toggle" type="button" id="password-addon" aria-label="Tampilkan password">
                                <i class="ri-eye-line fs-16" id="password-eye-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger mt-1" style="font-size: 12px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="tkb-btn-submit" type="submit">
                        <span>Log In</span>
                        <i class="ri-arrow-right-line fs-16"></i>
                    </button>

                    @if (Route::has('password.request'))
                        <div class="text-center mt-3">
                            <a href="{{ route('password.request') }}" style="color: var(--tkb-green-deep); font-size: 12.5px; font-weight: 600; text-decoration: none;">
                                Lupa Password?
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <div class="tkb-footer">
            &copy; <script>document.write(new Date().getFullYear())</script> <strong>PT. Total Karya Berkah</strong> &mdash; Tokabe.id
        </div>
    </div>

    <script src="{{ asset('libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        (function () {
            var toggleBtn = document.getElementById('password-addon');
            var passInput = document.getElementById('password-input');
            var eyeIcon = document.getElementById('password-eye-icon');
            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', function () {
                    var isHidden = passInput.type === 'password';
                    passInput.type = isHidden ? 'text' : 'password';
                    if (eyeIcon) {
                        eyeIcon.className = isHidden ? 'ri-eye-off-line fs-16' : 'ri-eye-line fs-16';
                    }
                });
            }
        })();
    </script>
</body>

</html>
