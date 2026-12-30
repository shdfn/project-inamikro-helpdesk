<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INAmikro - @yield('judul', 'Helpdesk')</title>

    {{-- ⭐ SCRIPT ANTI-FLICKER: Diletakkan paling atas agar tema langsung diterapkan --}}
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    {{-- Bootstrap CSS via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons via CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --inamikro-red: #d81b21;
            --inamikro-bg: #f4f6f9;
            --sidebar-width: 230px;

            /* Variabel Halaman Autentikasi */
            --auth-red: #c81926;
            --auth-red-hover: #a8121d;
            --auth-left-bg: #fdf6f6;
            --auth-circle-soft: #f9e6e8;
            --auth-ink-dark: #1e2430;
            --auth-ink-muted: #647084;
            --auth-input-border: #dce4f0;
        }

        /* ═══════════════════════════════════════════ */
        /* GLOBAL & SCROLL LAYOUT                      */
        /* ═══════════════════════════════════════════ */
        html {
            font-size: 14px;
        }

        body {
            background-color: var(--inamikro-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 0.9rem;
            line-height: 1.45;
            color: #333;
            margin: 0;
            height: 100vh;
            overflow: hidden;
            transition: background-color 0.3s, color 0.3s;
        }

        /* ═══════════════════════════════════════════ */
        /* SIDEBAR                                     */
        /* ═══════════════════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background-color: white;
            border-right: 1px solid #e0e0e0;
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            padding: 1rem;
            transition: background-color 0.3s, border-color 0.3s;
        }

        /* ═══════════════════════════════════════════ */
        /* MAIN WRAPPER                                */
        /* ═══════════════════════════════════════════ */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            height: 100vh;
            display: flex;
            flex-direction: column;
            width: calc(100% - var(--sidebar-width));
        }

        /* ═══════════════════════════════════════════ */
        /* TOPBAR                                      */
        /* ═══════════════════════════════════════════ */
        .topbar-wrapper {
            position: sticky;
            top: 0;
            z-index: 999;
            background-color: white;
            border-bottom: 1px solid #e0e0e0;
            transition: background-color 0.3s, border-color 0.3s;
        }

        /* ═══════════════════════════════════════════ */
        /* CONTENT AREA                                */
        /* ═══════════════════════════════════════════ */
        .content-area {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1rem;
        }

        /* ═══════════════════════════════════════════ */
        /* HEADING                                     */
        /* ═══════════════════════════════════════════ */
        h1 { font-size: 1.6rem; }
        h2 { font-size: 1.35rem; }
        h3 { font-size: 1.15rem; }
        h4 { font-size: 1.05rem; }
        h5 { font-size: 1rem; }
        h6 { font-size: 0.9rem; }

        /* ═══════════════════════════════════════════ */
        /* CARD (Border & Efek Hover Merah Global)     */
        /* ═══════════════════════════════════════════ */
        .card-custom {
            border: 1px solid var(--bs-border-color);
            border-radius: 14px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.04);
            transition: transform .18s ease, border-color .18s ease, background-color 0.3s, color 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-2px);
            border-color: #d81b21 !important;
        }
        .card-custom.p-4 { padding: 1.1rem !important; }
        .card-custom.p-3 { padding: 0.9rem !important; }

        /* ═══════════════════════════════════════════ */
        /* NAVIGASI SIDEBAR                            */
        /* ═══════════════════════════════════════════ */
        .sidebar .nav-link {
            color: #333;
            font-weight: 500;
            padding: 9px 14px;
            border-radius: 8px;
            margin-bottom: 3px;
            font-size: 0.875rem;
        }
        .sidebar .nav-link i { margin-right: 6px; }
        .sidebar .nav-link.active {
            background-color: var(--inamikro-red);
            color: white;
        }
        .sidebar .nav-link:hover:not(.active) {
            background-color: #f0f0f0;
        }

        /* ═══════════════════════════════════════════ */
        /* BUTTON & FORM (Search, Filter & Date)       */
        /* ═══════════════════════════════════════════ */
        .btn-inamikro {
            background-color: var(--inamikro-red);
            color: white;
            border: none;
        }
        .btn-inamikro:hover {
            background-color: #b0151a;
            color: white;
        }
        .btn { font-size: 0.85rem; padding: 6px 14px; }
        .btn-sm { font-size: 0.78rem; padding: 4px 10px; }

        .form-control, .form-select {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-color: #d6dce5;
            border-radius: 8px;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }
        .form-control-sm, .form-select-sm {
            font-size: 0.8rem;
            padding: 4px 10px;
        }
        .input-group-text {
            font-size: 0.85rem;
            border-color: #d6dce5;
            background-color: #f8f9fb;
            color: #64748b;
            transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }
        .form-control:hover,
        .form-select:hover {
            border-color: #b4bcc8;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--inamikro-red) !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .input-group:focus-within .input-group-text {
            border-color: var(--inamikro-red) !important;
            color: var(--inamikro-red);
        }

        /* ═══════════════════════════════════════════ */
        /* TABLE & BADGE                               */
        /* ═══════════════════════════════════════════ */
        .table {
            font-size: 0.85rem;
            margin-bottom: 0;
            color: #333;
        }
        .table th {
            padding: 9px 12px;
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .table td {
            padding: 10px 12px;
            vertical-align: middle;
        }

        .badge {
            font-size: 0.72rem;
            font-weight: 500;
            padding: 4px 9px;
        }
        .badge-soft-danger    { background-color: #f8d7da; color: #dc3545; }
        .badge-soft-warning   { background-color: #fff3cd; color: #856404; }
        .badge-soft-success   { background-color: #d1e7dd; color: #198754; }
        .badge-soft-primary   { background-color: #cfe2ff; color: #0d6efd; }
        .badge-soft-info      { background-color: #cff4fc; color: #055160; }
        .badge-soft-secondary { background-color: #e2e3e5; color: #41464b; }

        /* ═══════════════════════════════════════════ */
        /* SPACING                                     */
        /* ═══════════════════════════════════════════ */
        .mb-4 { margin-bottom: 1rem !important; }
        .mb-3 { margin-bottom: 0.75rem !important; }
        .mt-4 { margin-top: 1rem !important; }
        .mt-3 { margin-top: 0.75rem !important; }

        /* ═══════════════════════════════════════════ */
        /* ALERT (Notifikasi)                          */
        /* ═══════════════════════════════════════════ */
        .alert {
            font-size: 0.85rem;
            padding: 10px 14px;
            border-radius: 8px;
        }
        .alert-dismissible .btn-close {
            padding: 0.75rem 1rem;
        }

        /* ═══════════════════════════════════════════ */
        /* PROGRESS BAR                                */
        /* ═══════════════════════════════════════════ */
        .progress {
            background-color: #e9ecef;
            border-radius: 8px;
        }

        /* ═══════════════════════════════════════════ */
        /* SCROLLBAR CUSTOM                            */
        /* ═══════════════════════════════════════════ */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background-color: #c1c1c1; border-radius: 4px; }
        ::-webkit-scrollbar-track { background-color: #f1f1f1; }

        /* ═══════════════════════════════════════════ */
        /* TIMELINE SLA                                */
        /* ═══════════════════════════════════════════ */
        .timeline-container {
            position: relative;
            margin-left: 8px;
        }
        .timeline-item {
            position: relative;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            top: 15px;
            bottom: -5px;
            left: 5px;
            width: 2px;
            background-color: #e0e0e0;
            z-index: 1;
        }
        .timeline-item.is-active::before {
            background-color: #d81b21;
        }
        .timeline-item:last-child::before {
            display: none;
        }
        .timeline-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            left: 0;
            top: 5px;
            z-index: 2;
            background-color: #6c757d;
        }
        .timeline-dot.is-active {
            background-color: #d81b21;
        }

        /* ═══════════════════════════════════════════ */
        /* RESPONSIVE (Mobile)                         */
        /* ═══════════════════════════════════════════ */
        @media (max-width: 768px) {
            :root { --sidebar-width: 0px; }
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; width: 100%; }
        }

        /* ═══════════════════════════════════════════ */
        /* CUSTOM PAGINATION — Tema INAmikro (Merah)   */
        /* ═══════════════════════════════════════════ */
        .pagination .page-item.active .page-link {
            background-color: var(--inamikro-red) !important;
            border-color: var(--inamikro-red) !important;
            color: white !important;
        }
        .pagination .page-link {
            color: var(--inamikro-red) !important;
        }
        .pagination .page-link:focus {
            box-shadow: 0 0 0 0.25rem rgba(216, 27, 33, 0.25) !important;
        }
        .pagination .page-item .page-link {
            border-radius: 6px;
            margin: 0 2px;
        }

        /* ═══════════════════════════════════════════ */
        /* DARK MODE OVERRIDES                         */
        /* ═══════════════════════════════════════════ */
        [data-bs-theme="dark"] body {
            background-color: #121212;
            color: #e0e0e0;
        }
        
        [data-bs-theme="dark"] .card-custom,
        [data-bs-theme="dark"] .sidebar,
        [data-bs-theme="dark"] .bg-white,
        [data-bs-theme="dark"] .topbar-wrapper {
            background-color: #1e1e1e !important;
            color: #e0e0e0;
            border-color: #333 !important;
        }

        [data-bs-theme="dark"] .card-custom:hover {
            border-color: #d81b21 !important;
        }

        [data-bs-theme="dark"] .sidebar .nav-link {
            color: #e0e0e0;
        }

        [data-bs-theme="dark"] .sidebar .nav-link:hover:not(.active) {
            background-color: #2c2c2c;
        }

        [data-bs-theme="dark"] .text-dark,
        [data-bs-theme="dark"] .table {
            color: #e0e0e0 !important;
        }

        [data-bs-theme="dark"] .table-hover tbody tr:hover {
            background-color: #2c2c2c;
        }

        [data-bs-theme="dark"] .bg-light {
            background-color: #2c2c2c !important;
        }

        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select,
        [data-bs-theme="dark"] .input-group-text {
            background-color: #252525;
            border-color: #3d3d3d;
            color: #e0e0e0;
        }

        [data-bs-theme="dark"] .form-control:hover,
        [data-bs-theme="dark"] .form-select:hover {
            border-color: #555;
        }

        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            border-color: var(--inamikro-red) !important;
            box-shadow: none !important;
            outline: none !important;
        }

        [data-bs-theme="dark"] .input-group:focus-within .input-group-text {
            border-color: var(--inamikro-red) !important;
            color: #f87171;
        }

        [data-bs-theme="dark"] .border-bottom,
        [data-bs-theme="dark"] .border-top,
        [data-bs-theme="dark"] .border-start,
        [data-bs-theme="dark"] .border-end {
            border-color: #444 !important;
        }

        /* ═══════════════════════════════════════════ */
        /* WARNA & UKURAN LOGO INAMIKRO DINAMIS        */
        /* ═══════════════════════════════════════════ */
        .brand-text {
            font-size: 1.90rem;
            font-family: 'Segoe UI', sans-serif;
            letter-spacing: -0.5px;
        }

        .text-ina {
            color: #000000;
            transition: color 0.3s ease;
        }

        [data-bs-theme="dark"] .text-ina {
            color: #ffffff !important;
        }

        .sidebar-profile-box {
            background-color: #f8f9fa;
            transition: background-color 0.3s;
        }
        [data-bs-theme="dark"] .sidebar-profile-box {
            background-color: #2c2c2c !important;
        }

        /* ═══════════════════════════════════════════ */
        /* CUSTOM CHAT BUBBLE DI DARK MODE             */
        /* ═══════════════════════════════════════════ */
        .chat-bubble-right {
            background-color: #f4c7c9;
            color: #000;
        }
        .chat-bubble-left {
            background-color: #f8f9fa;
            color: #000;
        }

        [data-bs-theme="dark"] .chat-bubble-right {
            background-color: #8b1e23;
            color: #ffffff;
        }
        [data-bs-theme="dark"] .chat-bubble-left {
            background-color: #2c2c2c;
            color: #ffffff;
        }
        [data-bs-theme="dark"] .chat-bubble-right a,
        [data-bs-theme="dark"] .chat-bubble-left a {
            color: #90caf9 !important;
        }

        /* ═══════════════════════════════════════════ */
        /* CUSTOM FORM LAPOR KENDALA (BULATAN & BANNER)*/
        /* ═══════════════════════════════════════════ */
        .form-wrapper {
            position: relative;
            padding: 2rem 0;
            min-height: 80vh; 
        }

        .decor-circle {
            position: absolute;
            border-radius: 50%;
            z-index: 0; 
            pointer-events: none; 
        }

        .circle-1 {
            top: -20px;
            right: -50px;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(216, 27, 33, 0.1) 0%, rgba(216, 27, 33, 0) 70%);
        }

        .circle-2 {
            bottom: -50px;
            left: -80px;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(216, 27, 33, 0.08) 0%, rgba(216, 27, 33, 0) 70%);
        }

        .circle-3 {
            top: 40%;
            left: 15%;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(216, 27, 33, 0.05) 0%, rgba(216, 27, 33, 0) 70%);
        }

        .form-card {
            position: relative;
            z-index: 1; 
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden; 
            background-color: #fff;
        }

        .form-header-banner {
            background: linear-gradient(135deg, #d81b21 0%, #b0151a 100%);
            color: white;
            padding: 1.5rem 2rem;
        }

        .upload-box {
            border: 2px dashed #d81b21 !important;
            background-color: #fffafa !important;
            transition: all 0.3s ease;
        }
        .upload-box:hover {
            background-color: #fff0f1 !important;
            border-color: #b0151a !important;
        }

        /* Dark Mode Support untuk Form Custom */
        [data-bs-theme="dark"] .form-card { background-color: #1e1e1e; }
        [data-bs-theme="dark"] .circle-1, 
        [data-bs-theme="dark"] .circle-2, 
        [data-bs-theme="dark"] .circle-3 {
            background: radial-gradient(circle, rgba(216, 27, 33, 0.15) 0%, rgba(216, 27, 33, 0) 70%);
        }
        [data-bs-theme="dark"] .upload-box {
            background-color: #2c1a1b !important;
            border-color: #8b1e23 !important;
        }
        [data-bs-theme="dark"] .upload-box:hover {
            background-color: #3a2223 !important;
        }

        /* ═══════════════════════════════════════════ */
        /* AUTH PAGES (Login, Forgot & Reset Password) */
        /* ═══════════════════════════════════════════ */
        body.auth-body {
            margin: 0;
            padding: 0;
            height: auto !important;
            min-height: 100vh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--auth-ink-dark) !important;
            background-color: #ffffff !important;
            overflow-y: auto !important;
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
            background-color: var(--auth-left-bg);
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
            background-color: var(--auth-circle-soft);
            pointer-events: none;
            z-index: 0;
        }

        .panel-left .circle-1 {
            width: 310px;
            height: 310px;
            top: 10%;
            right: -95px;
            left: auto;
            background: var(--auth-circle-soft);
        }

        .panel-left .circle-2 {
            width: 250px;
            height: 250px;
            bottom: 12%;
            left: -95px;
            background: var(--auth-circle-soft);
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
            color: var(--auth-ink-muted);
            margin-top: 0.35rem;
            margin-bottom: 0.5rem;
        }

        .brand-line {
            width: 36px;
            height: 3px;
            background-color: var(--auth-red);
            border-radius: 2px;
        }

        .badge-agen {
            background-color: #ffffff;
            color: var(--auth-red);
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
            color: var(--auth-ink-dark);
        }

        .left-bottom p {
            font-size: 0.9rem;
            color: var(--auth-ink-muted);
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
            color: var(--auth-ink-dark);
        }

        .form-box .lead-text {
            font-size: 0.9rem;
            color: var(--auth-ink-muted);
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .field-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--auth-ink-dark);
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
            color: var(--auth-ink-dark);
            background-color: #f8faff;
            border: 1px solid var(--auth-input-border);
            border-radius: 10px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .field-input.with-eye {
            padding-right: 2.75rem;
        }

        .field-input:disabled {
            background-color: #eef2f8;
            color: #647084;
            cursor: not-allowed;
        }

        .field-input::placeholder {
            color: #9aa5b8;
        }

        .field-input:focus {
            outline: none;
            background-color: #ffffff;
            border-color: var(--auth-red);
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
            color: var(--auth-ink-dark);
            background-color: #f1f5f9;
        }

        .forgot-link {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--auth-red);
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: var(--auth-red-hover);
        }

        .auth-body .form-check-input:checked {
            background-color: var(--auth-red);
            border-color: var(--auth-red);
        }

        .btn-masuk {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background-color: var(--auth-red);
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
            background-color: var(--auth-red-hover);
        }

        .btn-masuk:active {
            transform: scale(0.99);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--auth-ink-muted);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .back-link:hover {
            color: var(--auth-red);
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
<body class="@yield('body_class')">

    @hasSection('auth_layout')
        {{-- ═══ LAYOUT HALAMAN AUTENTIKASI (Login, Lupa Sandi, Reset Sandi) ═══ --}}
        @yield('auth_layout')
    @else
        {{-- ═══ SIDEBAR (Fixed) ═══ --}}
        @include('partials.sidebar')

        {{-- ═══ MAIN WRAPPER ═══ --}}
        <div class="main-wrapper">

            {{-- TOPBAR (Sticky) --}}
            <div class="topbar-wrapper">
                @include('partials.topbar')
            </div>

            {{-- CONTENT AREA (Scroll Only Here) --}}
            <div class="content-area">

                {{-- ═══ NOTIFIKASI ═══ --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center justify-content-between" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('status'))
                    <div class="alert alert-info alert-dismissible fade show d-flex align-items-center justify-content-between" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <div>{{ session('status') }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- KONTEN UTAMA --}}
                @yield('konten')

            </div>
        </div>
    @endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Auto dismiss notifikasi setelah 5 detik
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            });
        }, 5000);
    });

    // === LOGIKA LIGHT/DARK MODE ===
    document.addEventListener('DOMContentLoaded', function () {
        const htmlElement = document.documentElement;
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        if (themeToggle) {
            // Cek tema saat ini dari atribut yang sudah di-set di head
            const currentTheme = htmlElement.getAttribute('data-bs-theme') || 'light';
            updateIcon(currentTheme);

            // Fungsi klik tombol toggle
            themeToggle.addEventListener('click', function () {
                const newTheme = htmlElement.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
                
                htmlElement.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateIcon(newTheme);
            });

            // Fungsi untuk mengganti ikon (Matahari/Bulan)
            function updateIcon(theme) {
                if (theme === 'dark') {
                    themeIcon.classList.remove('bi-moon-fill');
                    themeIcon.classList.add('bi-sun-fill');
                } else {
                    themeIcon.classList.remove('bi-sun-fill');
                    themeIcon.classList.add('bi-moon-fill');
                }
            }
        }
    });
</script>

{{-- ⭐ MODAL PAKSA GANTI PASSWORD ⭐ --}}
@auth
    @if(auth()->user()->is_temporary_password)
        <div class="modal fade show" id="modalGantiPassword" data-bs-backdrop="static" data-bs-keyboard="false" style="display:block; background:rgba(0,0,0,0.7);" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="bi bi-shield-exclamation"></i> Keamanan Akun</h5>
                    </div>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <p class="fw-bold">Anda menggunakan kata sandi sementara.</p>
                            <p class="text-muted small">Demi keamanan, Anda <strong>wajib</strong> mengganti kata sandi Anda sekarang.</p>

                            {{-- Input Sandi Baru --}}
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Kata Sandi Baru</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="newPassword" class="form-control" placeholder="Minimal 8 karakter" required>
                                    <span class="input-group-text" style="cursor: pointer;" onclick="toggleModalPassword('newPassword', 'iconNewPass')">
                                        <i class="bi bi-eye" id="iconNewPass"></i>
                                    </span>
                                </div>
                            </div>

                            {{-- Input Konfirmasi Sandi Baru --}}
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Konfirmasi Kata Sandi Baru</label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" id="confirmPassword" class="form-control" placeholder="Ulangi sandi baru" required>
                                    <span class="input-group-text" style="cursor: pointer;" onclick="toggleModalPassword('confirmPassword', 'iconConfirmPass')">
                                        <i class="bi bi-eye" id="iconConfirmPass"></i>
                                    </span>
                                </div>
                            </div>
                            
                            {{-- Hidden fields --}}
                            <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                            <input type="hidden" name="username" value="{{ auth()->user()->username }}">
                            <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                            <input type="hidden" name="clear_temporary" value="1">
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-inamikro w-100">Simpan Sandi Baru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Script untuk Show/Hide Password di Modal --}}
        <script>
            function toggleModalPassword(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            }
        </script>
    @endif
@endauth

{{-- Script tambahan khusus per halaman (seperti toggle mata password) --}}
@stack('scripts')

</body>
</html>