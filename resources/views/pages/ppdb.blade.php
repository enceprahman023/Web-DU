<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB - Pondok Pesantren Darul Ulum</title>
    <link rel="icon" href="{{ asset('assets/img/logodu.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

    <style>
        :root {
            --du-green: #14532d;
            --du-green-dark: #0f3f22;
            --du-green-soft: #f0fdf4;
            --du-gold: #ca8a04;
            --du-gold-light: #fde047;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --page-bg: #f1f5f9;
        }

        body.ppdb-page {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--page-bg);
            color: var(--slate-900);
            overflow-x: hidden;
        }

        .ppdb-page h1,
        .ppdb-page h2,
        .ppdb-page h3,
        .ppdb-page h4,
        .ppdb-page h5,
        .ppdb-page h6 {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        /* ===== HERO & LOGIN SECTION ===== */
        .ppdb-hero-section {
            background-color: var(--du-green-dark);
            color: #ffffff;
            padding: 56px 0 64px 0;
            border-bottom: 3px solid var(--du-gold);
            position: relative;
        }

        .ppdb-hero-grid {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1.25fr 400px;
            gap: 48px;
            align-items: center;
        }

        .ppdb-hero-info {
            cursor: pointer;
            user-select: none;
        }

        .ppdb-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 10px;
            padding: 6px 14px 6px 8px;
            margin-bottom: 22px;
        }

        .ppdb-hero-badge-logo {
            width: 30px;
            height: 30px;
            background: #ffffff;
            border-radius: 7px;
            padding: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ppdb-hero-badge-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .ppdb-hero-badge span {
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--du-gold-light);
        }

        .ppdb-slide {
            display: none;
            animation: ppdbFadeIn 0.35s ease;
            min-height: 270px;
        }

        .ppdb-slide.aktif {
            display: block;
        }

        @keyframes ppdbFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ppdb-slide h1 {
            font-size: 2.35rem;
            font-weight: 800;
            line-height: 1.22;
            color: #ffffff;
            margin-bottom: 16px;
        }

        .ppdb-slide h1::after {
            content: '';
            display: block;
            width: 64px;
            height: 3px;
            background-color: var(--du-gold);
            margin-top: 14px;
            border-radius: 2px;
        }

        .ppdb-slide p {
            font-size: 1.02rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.84);
            max-width: 560px;
            margin-bottom: 22px;
        }

        .ppdb-slide-cue {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--du-gold-light);
        }

        .ppdb-slide-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            max-width: 560px;
        }

        .ppdb-slide-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.92rem;
            font-weight: 500;
            color: #ffffff;
        }

        .ppdb-slide-list li i {
            color: var(--du-gold-light);
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .ppdb-slider-dots {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
        }

        .ppdb-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            border: none;
            padding: 0;
            background: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .ppdb-dot.active {
            width: 28px;
            background: var(--du-gold-light);
        }

        /* Login Card */
        .ppdb-login-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-top: 4px solid var(--du-gold);
            border-radius: 14px;
            padding: 34px 30px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.22);
            color: var(--slate-900);
        }

        .ppdb-card-heading {
            margin-bottom: 22px;
        }

        .ppdb-card-heading h2 {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--slate-900);
            margin: 0 0 6px 0;
        }

        .ppdb-card-heading p {
            font-size: 0.86rem;
            color: var(--slate-500);
            margin: 0;
            line-height: 1.5;
        }

        /* Form Fields (Selaras dengan Login/Register Admin) */
        .ppdb-label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: 6px;
        }

        .ppdb-field-box {
            display: flex;
            align-items: center;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            transition: border-color 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }

        .ppdb-field-box:focus-within {
            border-color: var(--du-green);
            box-shadow: 0 0 0 3px rgba(20, 83, 45, 0.12);
        }

        .ppdb-field-box .form-control,
        .ppdb-field-box .form-select {
            border: none;
            box-shadow: none !important;
            padding: 10px 14px;
            font-size: 0.92rem;
            color: var(--slate-900);
            background-color: transparent;
            flex: 1;
            width: 100%;
        }

        .ppdb-field-box .form-control::placeholder {
            color: #94a3b8;
        }

        .ppdb-field-box input:-webkit-autofill,
        .ppdb-field-box input:-webkit-autofill:hover,
        .ppdb-field-box input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            -webkit-text-fill-color: var(--slate-900) !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .ppdb-toggle-password {
            border: none;
            background: transparent;
            color: var(--slate-500);
            padding: 0 12px;
            height: 100%;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }

        .ppdb-toggle-password:hover {
            color: var(--du-green);
        }

        .ppdb-btn-primary {
            background-color: var(--du-green);
            border: 1px solid var(--du-green);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.94rem;
            padding: 11px 18px;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.15s;
        }

        .ppdb-btn-primary:hover,
        .ppdb-btn-primary:focus {
            background-color: var(--du-green-dark);
            border-color: var(--du-green-dark);
            color: #ffffff;
        }

        .ppdb-btn-primary:active {
            transform: translateY(1px);
        }

        .ppdb-auth-switch {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--slate-200);
            text-align: center;
            font-size: 0.875rem;
            color: var(--slate-500);
            margin-bottom: 0;
        }

        .ppdb-auth-switch a {
            color: var(--du-green);
            font-weight: 600;
            text-decoration: none;
        }

        .ppdb-auth-switch a:hover {
            text-decoration: underline;
        }

        /* Alert Styling */
        .ppdb-alert {
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 0.86rem;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .ppdb-alert i {
            margin-top: 2px;
            flex-shrink: 0;
        }

        .ppdb-alert-success {
            background-color: var(--du-green-soft);
            color: var(--du-green);
            border: 1px solid #bbf7d0;
        }

        .ppdb-alert-danger {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* ===== REGISTRATION SECTION (SPLIT CARD) ===== */
        .ppdb-register-section {
            padding: 64px 20px;
            background-color: var(--page-bg);
        }

        .ppdb-reg-shell {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
            overflow: hidden;
            display: grid;
            grid-template-columns: 360px 1fr;
        }

        .ppdb-reg-aside {
            background-color: var(--du-green-dark);
            color: #ffffff;
            padding: 40px 30px;
            border-right: 3px solid var(--du-gold);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .ppdb-reg-brand {
            text-align: center;
        }

        .ppdb-crest-box {
            width: 82px;
            height: 82px;
            background: #ffffff;
            border-radius: 16px;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
            margin: 0 auto 18px auto;
        }

        .ppdb-crest-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .ppdb-reg-eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--du-gold-light);
            margin-bottom: 6px;
        }

        .ppdb-reg-title {
            font-size: 1.32rem;
            font-weight: 700;
            line-height: 1.35;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .ppdb-reg-subtitle {
            font-size: 0.85rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.78);
            margin: 0 auto;
            max-width: 280px;
        }

        .ppdb-steps-list {
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .ppdb-step-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 14px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            text-align: left;
        }

        .ppdb-step-num {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background-color: var(--du-gold);
            color: #0f172a;
            font-size: 0.82rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .ppdb-step-body h5 {
            font-size: 0.88rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 3px 0;
        }

        .ppdb-step-body p {
            font-size: 0.79rem;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.75);
            margin: 0;
        }

        .ppdb-reg-form-pane {
            padding: 40px 42px;
        }

        /* ===== STATISTICS SECTION ===== */
        .ppdb-stats-section {
            padding: 60px 20px;
            background-color: #ffffff;
            border-top: 1px solid var(--slate-200);
        }

        .ppdb-stats-inner {
            max-width: 1140px;
            margin: 0 auto;
        }

        .ppdb-stats-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .ppdb-stats-eyebrow {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--du-green);
            margin-bottom: 6px;
        }

        .ppdb-stats-title {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--slate-900);
            margin: 0;
        }

        .ppdb-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .ppdb-stat-card {
            background: #f8fafc;
            border: 1px solid var(--slate-200);
            border-top: 3px solid var(--du-green);
            border-radius: 12px;
            padding: 24px 20px;
            text-align: center;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
        }

        .ppdb-stat-card:hover {
            border-color: var(--du-green);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
            transform: translateY(-2px);
        }

        .ppdb-stat-icon {
            width: 44px;
            height: 44px;
            margin: 0 auto 14px auto;
            border-radius: 10px;
            background-color: var(--du-green-soft);
            color: var(--du-green);
            border: 1px solid #bbf7d0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .ppdb-stat-card h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--slate-700);
            margin-bottom: 8px;
        }

        .ppdb-stat-value {
            font-size: 1.7rem;
            font-weight: 800;
            color: var(--du-green);
            margin: 0;
        }

        .ppdb-stat-value span {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--slate-500);
        }

        /* ===== PRELOADER FORM ===== */
        .ppdb-preloader {
            position: fixed;
            inset: 0;
            background-color: rgba(255, 255, 255, 0.94);
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .ppdb-preloader.active {
            opacity: 1;
            visibility: visible;
        }

        .ppdb-preloader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .ppdb-preloader-spinner-wrap {
            position: relative;
            width: 112px;
            height: 112px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ppdb-preloader-spinner {
            position: absolute;
            width: 96px;
            height: 96px;
            border: 4px solid #e2e8f0;
            border-top-color: var(--du-green);
            border-right-color: var(--du-gold);
            border-radius: 50%;
            animation: ppdbSpin 1s linear infinite;
        }

        .ppdb-preloader-logo {
            width: 62px;
            height: 62px;
            object-fit: contain;
            z-index: 2;
        }

        .ppdb-preloader-text {
            margin-top: 16px;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--du-green-dark);
        }

        @keyframes ppdbSpin {
            to { transform: rotate(360deg); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991.98px) {
            .ppdb-hero-grid {
                grid-template-columns: 1fr;
                gap: 36px;
            }

            .ppdb-slide {
                min-height: auto;
            }

            .ppdb-login-card {
                max-width: 480px;
                width: 100%;
                margin: 0 auto;
            }

            .ppdb-reg-shell {
                grid-template-columns: 1fr;
            }

            .ppdb-reg-aside {
                border-right: none;
                border-bottom: 3px solid var(--du-gold);
                padding: 28px 24px;
            }

            .ppdb-reg-form-pane {
                padding: 32px 26px;
            }

            .ppdb-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .ppdb-hero-section {
                padding: 40px 0 48px 0;
            }

            .ppdb-slide h1 {
                font-size: 1.75rem;
            }

            .ppdb-slide-list {
                grid-template-columns: 1fr;
            }

            .ppdb-login-card {
                padding: 26px 20px;
            }

            .ppdb-register-section {
                padding: 40px 14px;
            }

            .ppdb-reg-form-pane {
                padding: 26px 20px;
            }

            .ppdb-stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="ppdb-page">

<!-- Preloader Form (Login & Register) -->
<div id="form-preloader" class="ppdb-preloader">
    <div class="ppdb-preloader-content">
        <div class="ppdb-preloader-spinner-wrap">
            <div class="ppdb-preloader-spinner"></div>
            <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Ponpes Darul Ulum" class="ppdb-preloader-logo">
        </div>
        <div class="ppdb-preloader-text" id="preloader-text">Mohon Bersabar...</div>
    </div>
</div>

{{-- Navbar --}}
@include('partials.navbar')

{{-- Hero & Login Section --}}
<section class="ppdb-hero-section">
    <div class="ppdb-hero-grid">
        {{-- Slide Info di Kiri --}}
        <div class="ppdb-hero-info" id="ppdbLeft" title="Klik untuk melihat alur dan syarat">
            <div class="ppdb-hero-badge">
                <div class="ppdb-hero-badge-logo">
                    <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Ponpes Darul Ulum">
                </div>
                <span>PPDB Online &bull; Ponpes Darul Ulum</span>
            </div>

            <div class="ppdb-slide aktif">
                <h1>Selamat Datang di PPDB Online</h1>
                <p>
                    Sistem Penerimaan Peserta Didik Baru (PPDB) Pondok Pesantren Darul Ulum memudahkan calon santri dan siswa mendaftar secara online dengan aman, mudah, dan terstruktur.
                </p>
                <div class="ppdb-slide-cue">
                    <span>Klik area ini untuk melihat alur &amp; syarat pendaftaran</span>
                    <i class="fas fa-arrow-right"></i>
                </div>
            </div>

            <div class="ppdb-slide">
                <h1>Alur Pendaftaran</h1>
                <p>Tahapan pendaftaran calon santri baru SMP-IT &amp; MA Pondok Pesantren Darul Ulum:</p>
                <ul class="ppdb-slide-list">
                    <li><i class="fas fa-check-circle"></i><span>Buat Akun Siswa</span></li>
                    <li><i class="fas fa-check-circle"></i><span>Login ke Dashboard</span></li>
                    <li><i class="fas fa-check-circle"></i><span>Isi Formulir Lengkap</span></li>
                    <li><i class="fas fa-check-circle"></i><span>Upload Berkas Syarat</span></li>
                    <li><i class="fas fa-check-circle"></i><span>Verifikasi &amp; Kelulusan</span></li>
                </ul>
            </div>

            <div class="ppdb-slide">
                <h1>Syarat Pendaftaran</h1>
                <p>Persiapkan pindaian (scan) dokumen berikut untuk diunggah melalui dashboard setelah mendaftar:</p>
                <ul class="ppdb-slide-list">
                    <li><i class="fas fa-file-alt"></i><span>Scan Kartu Keluarga (KK)</span></li>
                    <li><i class="fas fa-file-alt"></i><span>Scan Akta Kelahiran</span></li>
                    <li><i class="fas fa-file-alt"></i><span>Scan Ijazah / SKL</span></li>
                    <li><i class="fas fa-portrait"></i><span>Pas Foto 3&times;4 Terbaru</span></li>
                </ul>
            </div>

            <div class="ppdb-slider-dots">
                <button type="button" class="ppdb-dot active" data-slide="0" aria-label="Slide 1"></button>
                <button type="button" class="ppdb-dot" data-slide="1" aria-label="Slide 2"></button>
                <button type="button" class="ppdb-dot" data-slide="2" aria-label="Slide 3"></button>
            </div>
        </div>

        {{-- Login Card di Kanan --}}
        <div>
            <div class="ppdb-login-card" id="login">
                <div class="ppdb-card-heading">
                    <h2>Masuk Akun</h2>
                    <p>Masuk ke dashboard calon santri menggunakan email dan kata sandi Anda.</p>
                </div>

                @if(session('success'))
                    <div class="ppdb-alert ppdb-alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any() && !session('register_error'))
                    <div class="ppdb-alert ppdb-alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.user') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="ppdb-label">Email</label>
                        <div class="ppdb-field-box">
                            <input type="email" class="form-control" id="email" name="email"
                                   value="{{ session('register_error') ? '' : old('email') }}" placeholder="Masukkan email aktif" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="ppdb-label">Kata Sandi</label>
                        <div class="ppdb-field-box">
                            <input type="password" class="form-control" id="password" name="password"
                                   placeholder="Masukkan kata sandi" required>
                            <button type="button" class="ppdb-toggle-password" aria-label="Tampilkan kata sandi">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="ppdb-btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk Sekarang
                    </button>
                </form>

                <p class="ppdb-auth-switch">
                    Belum punya akun? <a href="#register">Daftar Sekarang</a>
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Registration Form Section --}}
<section id="register" class="ppdb-register-section">
    <div class="ppdb-reg-shell">
        {{-- Panel Identitas & Langkah Pendaftaran --}}
        <aside class="ppdb-reg-aside">
            <div class="ppdb-reg-brand">
                <div class="ppdb-crest-box">
                    <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Ponpes Darul Ulum">
                </div>
                <div class="ppdb-reg-eyebrow">Penerimaan Santri Baru</div>
                <h2 class="ppdb-reg-title">Pondok Pesantren<br>Darul Ulum</h2>
                <p class="ppdb-reg-subtitle">
                    Bergabunglah bersama kami dalam membina ilmu pengetahuan, akhlak mulia, dan kemandirian santri.
                </p>
            </div>

            <div class="ppdb-steps-list">
                <div class="ppdb-step-item">
                    <div class="ppdb-step-num">1</div>
                    <div class="ppdb-step-body">
                        <h5>Pendaftaran Akun</h5>
                        <p>Isi formulir di samping dengan data diri calon santri yang valid.</p>
                    </div>
                </div>
                <div class="ppdb-step-item">
                    <div class="ppdb-step-num">2</div>
                    <div class="ppdb-step-body">
                        <h5>Akses Dashboard PPDB</h5>
                        <p>Login menggunakan email &amp; kata sandi untuk melengkapi biodata dan berkas.</p>
                    </div>
                </div>
                <div class="ppdb-step-item">
                    <div class="ppdb-step-num">3</div>
                    <div class="ppdb-step-body">
                        <h5>Verifikasi Dokumen</h5>
                        <p>Pantau hasil verifikasi berkas dan status kelulusan langsung dari dashboard.</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Panel Form Pendaftaran --}}
        <div class="ppdb-reg-form-pane">
            <div class="ppdb-card-heading">
                <h2>Formulir Pendaftaran</h2>
                <p>Lengkapi data awal calon siswa/santri di bawah ini untuk membuat akun PPDB.</p>
            </div>

            @if($errors->any() && session('register_error'))
                <div class="ppdb-alert ppdb-alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('register.user') }}" method="POST" class="register-form">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="jenis_pendaftaran" class="ppdb-label">Jenis Pendaftaran</label>
                        <div class="ppdb-field-box">
                            <select class="form-select" id="jenis_pendaftaran" name="jenis_pendaftaran" required>
                                <option value="" disabled {{ old('jenis_pendaftaran') ? '' : 'selected' }}>Pilih jenis pendaftaran</option>
                                <option value="baru" {{ old('jenis_pendaftaran') === 'baru' ? 'selected' : '' }}>Baru</option>
                                <option value="pindahan" {{ old('jenis_pendaftaran') === 'pindahan' ? 'selected' : '' }}>Pindahan</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="tingkatan" class="ppdb-label">Tingkatan</label>
                        <div class="ppdb-field-box">
                            <select class="form-select" id="tingkatan" name="tingkatan" required>
                                <option value="" disabled {{ old('tingkatan') ? '' : 'selected' }}>Pilih tingkatan</option>
                                <option value="smp-it" {{ old('tingkatan') === 'smp-it' ? 'selected' : '' }}>SMP-IT</option>
                                <option value="ma" {{ old('tingkatan') === 'ma' ? 'selected' : '' }}>MA (Madrasah Aliyah)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="reg_name" class="ppdb-label">Nama Lengkap</label>
                    <div class="ppdb-field-box">
                        <input type="text" class="form-control" id="reg_name" name="name"
                               value="{{ old('name') }}" placeholder="Masukkan nama lengkap calon siswa" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="reg_email" class="ppdb-label">Email</label>
                        <div class="ppdb-field-box">
                            <input type="email" class="form-control" id="reg_email" name="email"
                                   value="{{ old('email') }}" placeholder="Masukkan email aktif" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="no_hp" class="ppdb-label">No. HP / WhatsApp</label>
                        <div class="ppdb-field-box">
                            <input type="text" class="form-control" id="no_hp" name="no_hp"
                                   value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tempat_lahir" class="ppdb-label">Tempat Lahir</label>
                        <div class="ppdb-field-box">
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                   value="{{ old('tempat_lahir') }}" placeholder="Masukkan kota lahir" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="ppdb-label">Tanggal Lahir</label>
                        <div class="ppdb-field-box">
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                   value="{{ old('tanggal_lahir') }}" required>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="reg_password" class="ppdb-label">Password</label>
                        <div class="ppdb-field-box">
                            <input type="password" class="form-control" id="reg_password" name="password"
                                   placeholder="Minimal 6 karakter" required>
                            <button type="button" class="ppdb-toggle-password" aria-label="Tampilkan password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="reg_password_confirmation" class="ppdb-label">Konfirmasi Password</label>
                        <div class="ppdb-field-box">
                            <input type="password" class="form-control" id="reg_password_confirmation" name="password_confirmation"
                                   placeholder="Ulangi password" required>
                            <button type="button" class="ppdb-toggle-password" aria-label="Tampilkan konfirmasi password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="ppdb-btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Daftar Akun PPDB
                </button>

                <p class="ppdb-auth-switch">
                    Sudah memiliki akun? <a href="#login">Login di sini</a>
                </p>
            </form>
        </div>
    </div>
</section>

{{-- Statistics Section --}}
<section class="ppdb-stats-section">
    <div class="ppdb-stats-inner">
        <div class="ppdb-stats-header">
            <div class="ppdb-stats-eyebrow">Data Pendaftar</div>
            <h2 class="ppdb-stats-title">Statistik Asal Sekolah Pendaftar</h2>
        </div>

        <div class="ppdb-stats-grid">
            <div class="ppdb-stat-card">
                <div class="ppdb-stat-icon"><i class="fas fa-school"></i></div>
                <h3>SDN Cimahi</h3>
                <p class="ppdb-stat-value">120 <span>Siswa</span></p>
            </div>

            <div class="ppdb-stat-card">
                <div class="ppdb-stat-icon"><i class="fas fa-school"></i></div>
                <h3>SDN Cibeber</h3>
                <p class="ppdb-stat-value">85 <span>Siswa</span></p>
            </div>

            <div class="ppdb-stat-card">
                <div class="ppdb-stat-icon"><i class="fas fa-school"></i></div>
                <h3>SD IT Al-Falah</h3>
                <p class="ppdb-stat-value">64 <span>Siswa</span></p>
            </div>

            <div class="ppdb-stat-card">
                <div class="ppdb-stat-icon"><i class="fas fa-school"></i></div>
                <h3>SDN Leuwigajah</h3>
                <p class="ppdb-stat-value">40 <span>Siswa</span></p>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
@include('partials.footer_section')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('register_success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('register_success') }}",
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#14532d',
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                const loginCard = document.getElementById('login');
                if (loginCard) {
                    loginCard.scrollIntoView({ behavior: 'smooth' });
                } else {
                    window.location.hash = 'login';
                }
            }
        });
    });
</script>
@endif

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const slides = document.querySelectorAll('#ppdbLeft .ppdb-slide');
        const dots = document.querySelectorAll('.ppdb-slider-dots .ppdb-dot');
        let index = 0;
        let slideInterval;

        function showSlide(nextIndex) {
            if (!slides.length) return;
            slides[index].classList.remove('aktif');
            if (dots[index]) dots[index].classList.remove('active');

            index = nextIndex;

            slides[index].classList.add('aktif');
            if (dots[index]) dots[index].classList.add('active');
        }

        function nextSlide() {
            let nextIndex = (index + 1) % slides.length;
            showSlide(nextIndex);
        }

        function startTimer() {
            slideInterval = setInterval(nextSlide, 6000);
        }

        function resetTimer() {
            clearInterval(slideInterval);
            startTimer();
        }

        const ppdbLeft = document.getElementById('ppdbLeft');
        if (ppdbLeft) {
            ppdbLeft.addEventListener('click', () => {
                nextSlide();
                resetTimer();
            });
        }

        dots.forEach(dot => {
            dot.addEventListener('click', function(e) {
                e.stopPropagation();
                const target = parseInt(this.getAttribute('data-slide'), 10);
                if (!isNaN(target) && target !== index) {
                    showSlide(target);
                    resetTimer();
                }
            });
        });

        startTimer();

        // Password Visibility Toggle
        document.querySelectorAll('.ppdb-toggle-password').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                const icon = this.querySelector('i');
                if (!input || !icon) return;

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });

        // Form Loading Preloader Trigger
        const loginForm = document.querySelector('form[action*="login-user"]');
        const registerForm = document.querySelector('form[action*="register-user"]');
        const preloader = document.getElementById('form-preloader');
        const preloaderText = document.getElementById('preloader-text');

        function showPreloader(text) {
            if (preloader) {
                if (preloaderText) preloaderText.textContent = text;
                preloader.classList.add('active');
            }
        }

        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                if (loginForm.checkValidity()) {
                    showPreloader('Memproses Login...');
                }
            });
        }

        if (registerForm) {
            registerForm.addEventListener('submit', function() {
                if (registerForm.checkValidity()) {
                    showPreloader('Mendaftarkan Akun...');
                }
            });
        }
    });
</script>

</body>
</html>
