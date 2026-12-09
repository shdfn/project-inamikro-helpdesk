<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Portal INAmikro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --inamikro-red: #c81926;
            --inamikro-red-hover: #a8121d;
            --left-bg: #fdf6f6;
            --circle-soft: #f9e6e8;
            --ink-dark: #1e2430;
            --ink-muted: #647084;
            --input-border: #dce4f0;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--ink-dark);
            background-color: #ffffff;
            overflow-x: hidden;
        }

        .login-page {
            display: flex;
            min-height: 100vh;
            width: 100%;
            position: relative;
        }

        /* Aksen lengkung pojok kiri atas & kanan bawah */
        .wave-tl {
            position: fixed;
            top: 0;
            left: 0;
            width: 120px;
            height: 120px;
            z-index: 10;
            pointer-events: none;
        }

        .wave-br {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 135px;
            height: 135px;
            z-index: 10;
            pointer-events: none;
        }

        /* Kolom Kiri */
        .panel-left {
            position: relative;
            width: 50%;
            background-color: var(--left-bg);
            padding: 2.25rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            border-right: 1px solid #f6e8ea;
        }

        .soft-circle {
            position: absolute;
            border-radius: 50%;
            background-color: var(--circle-soft);
            pointer-events: none;
            z-index: 0;
        }

        .circle-1 {
            width: 310px;
            height: 310px;
            top: 10%;
            right: -95px;
        }

        .circle-2 {
            width: 250px;
            height: 250px;
            bottom: 12%;
            left: -95px;
        }

        .panel-left > *:not(.soft-circle) {
            position: relative;
            z-index: 2;
        }

        .brand-top {
            padding-left: 1.5rem;
        }

        .brand-logo {
            height: 30px;
            width: auto;
            object-fit: contain;
        }

        .brand-sub {
            font-size: 0.85rem;
            color: var(--ink-muted);
            margin-top: 0.35rem;
            margin-bottom: 0.5rem;
        }

        .brand-line {
            width: 36px;
            height: 3px;
            background-color: var(--inamikro-red);
            border-radius: 2px;
        }

        .badge-agen {
            background-color: #ffffff;
            color: var(--inamikro-red);
            border: 1px solid #f0d5d8;
            border-radius: 999px;
            padding: 0.35rem 0.9rem;
            font-size: 0.78rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .center-illustration {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 0;
        }

        .agent-img {
            width: 100%;
            max-width: 440px;
            max-height: 330px;
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .fallback-svg {
            width: 100%;
            max-width: 420px;
            height: auto;
            display: none;
        }

        .left-bottom {
            padding-left: 1.5rem;
        }

        .left-bottom h2 {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            letter-spacing: -0.015em;
        }

        .left-bottom p {
            font-size: 0.9rem;
            color: var(--ink-muted);
            margin: 0;
        }

        /* Kolom Kanan */
        .panel-right {
            position: relative;
            width: 50%;
            background-color: #ffffff;
            padding: 2.5rem 3.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .right-orb {
            position: absolute;
            top: -55px;
            right: -55px;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background-color: #fdf2f3;
            pointer-events: none;
            z-index: 0;
        }

        .form-box {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 2;
        }

        .form-box h1 {
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.35rem;
        }

        .form-box .lead-text {
            font-size: 0.9rem;
            color: var(--ink-muted);
            margin-bottom: 1.6rem;
        }

        .field-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--ink-dark);
            margin-bottom: 0.45rem;
        }

        .field-wrap {
            position: relative;
        }

        .field-icon {
            position: absolute;
            left: 0.95rem;
            top: 50%;
            transform: translateY(-50%);
            color: #d96b73;
            font-size: 1rem;
            pointer-events: none;
        }

        .field-input {
            width: 100%;
            height: 46px;
            padding: 0.5rem 1rem 0.5rem 2.65rem;
            font-size: 0.92rem;
            color: var(--ink-dark);
            background-color: #f8faff;
            border: 1px solid var(--input-border);
            border-radius: 10px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .field-input.with-eye {
            padding-right: 2.75rem;
        }

        .field-input::placeholder {
            color: #9aa5b8;
        }

        .field-input:focus {
            outline: none;
            background-color: #ffffff;
            border-color: var(--inamikro-red);
            box-shadow: 0 0 0 3px rgba(200, 25, 38, 0.12);
        }

        .eye-btn {
            position: absolute;
            right: 0.4rem;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            color: #647084;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .eye-btn:hover {
            color: var(--ink-dark);
            background-color: #f1f5f9;
        }

        .forgot-link {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--inamikro-red);
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: var(--inamikro-red-hover);
        }

        .form-check-input:checked {
            background-color: var(--inamikro-red);
            border-color: var(--inamikro-red);
        }

        .btn-masuk {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background-color: var(--inamikro-red);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(200, 25, 38, 0.24);
            transition: background-color 0.15s ease, transform 0.1s ease;
        }

        .btn-masuk:hover {
            background-color: var(--inamikro-red-hover);
        }

        .btn-masuk:active {
            transform: scale(0.99);
        }

        .footer-bar {
            margin-top: 1.75rem;
            padding-top: 0.95rem;
            border-top: 1px solid #eef1f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.76rem;
            color: #8a94a6;
        }

        @media (max-width: 991.98px) {
            .login-page {
                flex-direction: column;
            }

            .panel-left,
            .panel-right {
                width: 100%;
            }

            .panel-left {
                padding: 1.75rem 1.5rem;
                border-right: none;
                border-bottom: 1px solid #f6e8ea;
                gap: 1rem;
            }

            .brand-top,
            .left-bottom {
                padding-left: 1.5rem;
            }

            .agent-img,
            .fallback-svg {
                max-width: 300px;
                max-height: 220px;
            }

            .panel-right {
                padding: 2.25rem 1.5rem 3.5rem;
            }
        }
    </style>
</head>
<body>
    {{-- Aksen sudut kiri atas --}}
    <svg class="wave-tl" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 0H112C76 12 46 42 22 86C13 102 6 112 0 118V0Z" fill="#C81926"/>
    </svg>

    {{-- Aksen sudut kanan bawah --}}
    <svg class="wave-br" viewBox="0 0 135 135" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M135 135H12C48 118 78 86 106 38C116 21 125 9 135 0V135Z" fill="#C81926"/>
    </svg>

    <div class="login-page">
        {{-- PANEL KIRI --}}
        <section class="panel-left">
            <div class="soft-circle circle-1"></div>
            <div class="soft-circle circle-2"></div>

            <div class="d-flex align-items-start justify-content-between gap-2 brand-top">
                <div>
                    <img
                        src="{{ asset('images/logo-inamikro.png') }}"
                        alt="INAmikro"
                        class="brand-logo"
                        onerror="this.style.display='none';"
                    >
                    <p class="brand-sub">Portal Layanan Bantuan &amp; Manajemen Tiket Terpadu</p>
                    <div class="brand-line"></div>
                </div>
                <span class="badge-agen">Ruang Kerja Agen</span>
            </div>

            <div class="center-illustration">
                <img
                    src="{{ asset('images/login-agent.png') }}"
                    alt="Ilustrasi Agen Helpdesk"
                    class="agent-img"
                    onerror="this.style.display='none'; document.getElementById('agentFallbackSvg').style.display='block';"
                >
                <svg id="agentFallbackSvg" class="fallback-svg" viewBox="0 0 440 300" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="220" cy="152" r="112" fill="#F6E5E8" opacity="0.7"/>
                    <rect x="112" y="152" width="54" height="80" rx="14" fill="#334155"/>
                    <path d="M138 164C138 148 150 138 166 138H192C208 138 220 148 220 164V220H138V164Z" fill="#C81926"/>
                    <circle cx="179" cy="108" r="27" fill="#FDBA9B"/>
                    <path d="M150 108C150 89 163 76 179 76C195 76 208 89 208 108" stroke="#334155" stroke-width="4" fill="none"/>
                    <rect x="145" y="102" width="8" height="16" rx="4" fill="#C81926"/>
                    <rect x="205" y="102" width="8" height="16" rx="4" fill="#C81926"/>
                    <rect x="86" y="214" width="256" height="10" rx="5" fill="#CBD5E1"/>
                    <path d="M196 168L246 168L235 214L185 214L196 168Z" fill="#E2E8F0" stroke="#94A3B8" stroke-width="2"/>
                </svg>
            </div>

            <div class="left-bottom">
                <h2>Selamat Datang di <span class="text-danger">Portal INAmikro</span></h2>
                <p>Solusi cepat untuk setiap kendala aplikasi dan layanan Anda.</p>
            </div>
        </section>

        {{-- PANEL KANAN --}}
        <section class="panel-right">
            <div class="right-orb"></div>

            <div class="form-box">
                <h1>Selamat bertugas kembali</h1>
                <p class="lead-text">Masuk menggunakan akun internal Anda untuk melanjutkan penanganan tiket hari ini.</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success py-2 px-3 small rounded-3 mb-3">
                        <i class="bi bi-check-circle me-1"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="login" class="field-label">Email atau Username</label>
                        <div class="field-wrap">
                            <i class="bi bi-person-fill field-icon"></i>
                            <input
                                id="login"
                                type="text"
                                name="login"
                                value="{{ old('login') }}"
                                class="field-input @error('login') is-invalid @enderror"
                                placeholder="Masukkan email atau username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="field-label mb-0">Kata Sandi</label>
                            <a href="{{ route('password.request') }}" class="forgot-link">Lupa Kata Sandi?</a>
                        </div>
                        <div class="field-wrap">
                            <i class="bi bi-lock-fill field-icon"></i>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="field-input with-eye @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi"
                                required
                            >
                            <button
                                type="button"
                                id="togglePassword"
                                class="eye-btn"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                            >
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label class="form-check-label small text-secondary" for="remember">
                            Ingat sesi saya di perangkat ini
                        </label>
                    </div>

                    <button type="submit" class="btn-masuk">
                        <span>Masuk ke Portal</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <div class="footer-bar">
                    <span>&copy; {{ date('Y') }} INAmikro &middot; Portal Internal Tim Layanan</span>
                    <span>v2.4</span>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('togglePassword')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            if (!input || !icon) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('bi-eye', !isPassword);
            icon.classList.toggle('bi-eye-slash', isPassword);
        });
    </script>
</body>
</html>