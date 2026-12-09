<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - INAmikro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --inamikro-red: #d81b21;
            --inamikro-bg: #fdfafb;
        }

        body {
            background-color: var(--inamikro-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        /* ═══ LAYOUT SPLIT SCREEN ═══ */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* ═══ KOLOM KIRI (ILUSTRASI) ═══ */
        .login-left {
            background-color: #fdfafb;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            overflow: hidden;
        }

        /* Aksen Lengkungan Kiri Atas */
        .bg-corner-accent {
            position: absolute;
            top: 0;
            left: 0;
            width: 200px;
            height: 150px;
            background-image: url('{{ asset("images/corner-red.png") }}');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: top left;
            z-index: 0;
            pointer-events: none;
        }

        .login-left::after {
            content: '';
            position: absolute;
            bottom: -10%;
            right: -10%;
            width: 400px;
            height: 400px;
            background-color: #fce8e9;
            border-radius: 50%;
            z-index: 0;
        }

        .illustration-img {
            max-width: 60%;
            height: auto;
            z-index: 1;
            position: relative;
            margin-bottom: 40px;
        }

        .welcome-text {
            text-align: left;
            width: 100%;
            max-width: 400px;
            z-index: 1;
            position: relative;
        }

        /* ═══ KOLOM KANAN (FORM) ═══ */
        .login-right {
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 80px;
            position: relative;
            overflow: hidden; /* Penting agar lengkungan tidak keluar */
        }

        /* ⭐ Aksen Lengkungan Kanan Bawah ⭐ */
        .bg-corner-bottom-right {
            position: absolute;
            bottom: -10px;
            right: -10px;
            width: 280px;
            height: 150px;
            background-image: url('{{ asset("images/corner-red.png") }}');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: bottom right;
            transform: rotate(180deg); /* Memutar agar menghadap ke atas */
            z-index: 0;
            pointer-events: none;
        }

        .form-container {
            max-width: 420px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 1; /* Di atas lengkungan */
        }

        /* ═══ STYLING FORM ═══ */
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-control {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: var(--inamikro-red);
            box-shadow: 0 0 0 3px rgba(216, 27, 33, 0.1);
        }

        .input-group-text {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-right: none;
            color: #999;
            border-radius: 8px 0 0 8px;
        }

        .form-control.with-icon {
            border-left: none;
            border-radius: 0 8px 8px 0;
        }

        .btn-inamikro {
            background-color: var(--inamikro-red);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-inamikro:hover {
            background-color: #b0151a;
            color: white;
            box-shadow: 0 4px 12px rgba(216, 27, 33, 0.2);
        }

        .footer-text {
            font-size: 0.75rem;
            color: #999;
            margin-top: auto;
            padding-top: 30px;
        }

        /* Brand Logo di kiri atas */
        .brand-top-left {
            position: absolute;
            top: 60px;
            left: 60px;
            z-index: 10;
            margin-bottom: 20px;
        }

        @media (max-width: 991px) {
            .login-left { display: none; }
            .login-right { padding: 30px; }
            .brand-top-left { position: relative; top: 0; left: 0; margin-bottom: 20px; display: flex; justify-content: center; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        
        {{-- ═══════════════════════════════════════════ --}}
        {{-- KOLOM KIRI: ILUSTRASI & WELCOME TEXT --}}
        {{-- ═══════════════════════════════════════════ --}}
        <div class="col-lg-6 login-left d-none d-lg-flex">
            
            {{-- GAMBAR LENGKUNGAN KIRI ATAS --}}
            <div class="bg-corner-accent"></div>

            {{-- Logo Brand --}}
            <div class="brand-top-left">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" style="height: 35px;">
                    <h4 class="fw-bold mb-0 text-dark">INAmikro</h4>
                </div>
                <small class="text-muted d-block">Portal Layanan Bantuan & Manajemen Tiket Terpadu</small>
                <div style="width: 40px; height: 3px; background-color: var(--inamikro-red); margin-top: 10px;"></div>
            </div>

            {{-- Ilustrasi --}}
            <img src="{{ asset('images/ilustrasi-loginn.png') }}" alt="Ilustrasi CS" class="illustration-img">

            {{-- Teks Sambutan --}}
            <div class="welcome-text">
                <h3 class="fw-bold mb-2">Selamat Datang di <span style="color: var(--inamikro-red);">Portal INAmikro</span></h3>
                <p class="text-muted">Solusi cepat untuk setiap kendala aplikasi dan layanan Anda.</p>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════ --}}
        {{-- KOLOM KANAN: FORM LOGIN --}}
        {{-- ═══════════════════════════════════════════ --}}
        <div class="col-lg-6 login-right">
            
            {{-- ⭐ GAMBAR LENGKUNGAN KANAN BAWAH ⭐ --}}
            <div class="bg-corner-bottom-right"></div>

            <div class="form-container">
                
                {{-- Badge Ruang Kerja Agen --}}
                <div class="d-flex justify-content-end mb-5 d-none d-lg-block">
                    <span class="badge bg-white text-danger border border-danger rounded-pill px-3 py-2">
                        Ruang Kerja Agen
                    </span>
                </div>

                {{-- Judul --}}
                <h2 class="fw-bold mb-1">Selamat bertugas kembali</h2>
                <p class="text-muted small mb-4">Masuk menggunakan akun internal Anda untuk melanjutkan penanganan tiket hari ini.</p>

                {{-- Pesan Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger small py-2">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                {{-- Form Login --}}
                <form method="POST" action="{{ url('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email atau Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="login" value="{{ old('login') }}" 
                                   class="form-control with-icon" placeholder="Masukkan email atau username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label">Kata Sandi</label>
                            <a href="{{ route('password.request') }}" class="text-decoration-none small" style="color: var(--inamikro-red); font-weight: 600;">Lupa Kata Sandi?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password" 
                                   class="form-control with-icon" placeholder="Masukkan kata sandi" required>
                            <span class="input-group-text" style="cursor: pointer; border-left: none; border-radius: 0 8px 8px 0;" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat sesi saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="btn btn-inamikro w-100">
                        Masuk ke Portal <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>

                <div class="footer-text d-flex justify-content-between">
                    <span>© 2026 INAmikro • Portal Internal Tim Layanan</span>
                    <span>v2.4</span>
                </div>

            </div>
        </div>
    </div>

    {{-- Script Toggle Password --}}
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>