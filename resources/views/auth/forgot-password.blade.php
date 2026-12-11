@extends('template')

@section('judul', 'Lupa Kata Sandi')
@section('body_class', 'auth-body')

@section('auth_layout')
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
                <h1>Permintaan Reset Sandi</h1>
                <p class="lead-text">
                    Masukkan email terdaftar Anda. Sistem akan mengirimkan permintaan ke <strong>IT Support</strong> untuk mereset sandi Anda.
                </p>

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

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="field-label">Email Terdaftar</label>
                        <div class="field-wrap">
                            <i class="bi bi-envelope-fill field-icon"></i>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="field-input @error('email') is-invalid @enderror"
                                placeholder="Masukkan email terdaftar"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn-masuk">
                        <span>Minta Reset ke IT Support</span>
                        <i class="bi bi-send"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="back-link">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Login</span>
                    </a>
                </div>

                <div class="footer-bar">
                    <span>&copy; {{ date('Y') }} INAmikro &middot; Portal Internal Tim Layanan</span>
                    <span>v2.4</span>
                </div>
            </div>
        </section>
    </div>
@endsection