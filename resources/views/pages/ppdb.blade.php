<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB - Pondok Pesantren Darul Ulum</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/logodu.png') }}" type="image/png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    
    <style>
        /* Custom Premium CSS for PPDB Page */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f7f5;
            color: #2c3e50;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }

        /* Navbar adjustment */
        header {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        /* Hero Section with high-end gradient and organic divider */
        .ppdb-section-1 {
            background: linear-gradient(135deg, #0e3d1c 0%, #1c522a 50%, #2a6f3d 100%);
            color: #fff;
            padding: 80px 0 0 0;
            position: relative;
            z-index: 2;
            overflow: hidden;
        }

        .ppdb-section-1::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 10% 20%, rgba(255, 215, 0, 0.1) 0%, transparent 40%),
                        radial-gradient(circle at 90% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .container-ppdb {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
            width: 85%;
            margin: auto;
            padding: 20px 0 60px 0;
        }

        /* Slide Styles on the Left */
        .ppdb-left {
            flex: 1.5;
            min-height: 380px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            cursor: pointer;
        }

        .ppdb-left .slide {
            display: none;
            animation: fadeEffect 0.6s ease-in-out forwards;
        }

        .ppdb-left .slide.aktif {
            display: block;
        }

        @keyframes fadeEffect {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ppdb-left .slide h1 {
            font-size: 3rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 20px;
            line-height: 1.2;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .ppdb-left .slide h1::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #ffd700;
            border-radius: 2px;
            margin-top: 15px;
        }

        .ppdb-left .slide p {
            font-size: 1.25rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.85);
            max-width: 580px;
            margin-bottom: 25px;
        }

        .ppdb-left .slide ul {
            list-style: none;
            padding-left: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 12px;
        }

        .ppdb-left .slide li {
            font-size: 1.1rem;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 16px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.3s ease;
        }

        .ppdb-left .slide li:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .ppdb-left .slide li::before {
            content: '\f058';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #ffd700;
        }

        /* Pagination indicators for slider clicks */
        .slider-indicator {
            display: flex;
            gap: 8px;
            margin-top: 25px;
        }

        .indicator-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .indicator-dot.active {
            background: #ffd700;
            width: 28px;
            border-radius: 5px;
        }

        /* Glassmorphism Login Card */
        .ppdb-right-login {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-login {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 24px;
            padding: 40px 30px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .card-login:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .card-login h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0e3d1c;
            margin-bottom: 25px;
            text-align: center;
            position: relative;
            padding-bottom: 12px;
        }

        .card-login h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: #ffd700;
            border-radius: 2px;
        }

        /* Inputs & Form styling */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c3e50;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #dcdfdc;
            outline: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            background-color: #fff;
            color: #2c3e50;
        }

        .form-group input:focus, 
        .form-group select:focus {
            border-color: #1c522a;
            box-shadow: 0 0 0 4px rgba(28, 82, 42, 0.12);
        }

        /* Custom icons inside inputs */
        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #95a5a6;
            transition: color 0.3s ease;
        }

        .form-group .input-icon-wrapper input {
            padding-left: 45px !important;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 45px !important;
        }

        .toggle-password {
            position: absolute;
            right: 16px !important;
            left: auto !important;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #95a5a6;
            z-index: 5;
            transition: color 0.2s ease;
        }

        .toggle-password:hover {
            color: #1c522a;
        }

        .input-icon-wrapper input:focus + i {
            color: #1c522a;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #0e3d1c 0%, #1c522a 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(14, 61, 28, 0.2);
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 61, 28, 0.3);
            filter: brightness(1.1);
        }

        .register-text {
            text-align: center;
            margin-top: 20px;
            font-size: 0.92rem;
            color: #7f8c8d;
        }

        .register-text a {
            color: #1c522a;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }

        .register-text a:hover {
            color: #ffd700;
            text-decoration: underline;
        }

        /* Wave dividers */
        .ppdb-section-1 svg {
            display: block;
            width: 100%;
            height: 120px;
            margin-top: 0;
        }

        /* Registration Form Section */
        #register {
            padding: 90px 0;
            background: linear-gradient(135deg, #0e3d1c 0%, #1c522a 100%) !important;
            color: #ffffff;
        }

        .ppdb-container {
            width: 85%;
            max-width: 1200px;
            margin: auto;
            display: flex;
            align-items: stretch;
            gap: 60px;
        }

        /* Left info side on Registration Section */
        #register .ppdb-left {
            flex: 1;
            min-height: auto;
            cursor: default;
        }

        #register .ppdb-left h1 {
            font-size: 2.7rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        #register .ppdb-left h1 span {
            color: #ffd700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        #register .ppdb-left p {
            font-size: 1.15rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.9);
        }

        .info-bullets {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .bullet-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .bullet-icon {
            width: 48px;
            height: 48px;
            background: #ffd700;
            color: #0e3d1c;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .bullet-text h5 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: #ffd700;
        }

        .bullet-text p {
            font-size: 0.95rem !important;
            margin-bottom: 0;
            color: rgba(255, 255, 255, 0.8) !important;
        }

        /* Right registration form card styling */
        .ppdb-right {
            flex: 1.3;
            background: #ffffff;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            border: 1px solid #eef2f0;
            max-height: none;
            overflow-y: visible;
        }

        .ppdb-right h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0e3d1c;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            padding-bottom: 12px;
        }

        .ppdb-right h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #ffd700;
            border-radius: 2px;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 0;
        }

        .register-form .form-group {
            margin-bottom: 20px;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #ffd700 0%, #ffbf00 100%);
            color: #0e3d1c;
            font-size: 1.1rem;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
            margin-top: 15px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
            filter: brightness(1.05);
        }

        .text-login {
            text-align: center;
            margin-top: 20px;
            font-size: 0.95rem;
            color: #7f8c8d;
        }

        .text-login a {
            color: #1c522a;
            font-weight: 700;
            text-decoration: none;
        }

        .text-login a:hover {
            color: #ffd700;
            text-decoration: underline;
        }

        /* Statistics Section styling */
        .statistik-section {
            padding: 80px 0;
            background-color: #eef3f0;
        }

        .statistik-card {
            width: 85%;
            max-width: 1200px;
            margin: auto;
        }

        .statistik-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0e3d1c;
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            padding-bottom: 15px;
        }

        .statistik-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 4px;
            background: #ffd700;
            border-radius: 2px;
        }

        .statistik-inner {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .stat-item {
            background: #ffffff;
            padding: 30px 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.04);
            border: 1px solid #e3e9e5;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, #1c522a, #ffd700);
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .stat-item h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 12px;
        }

        .stat-item p {
            font-size: 2rem;
            font-weight: 800;
            color: #1c522a;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .stat-item p::before {
            content: '\f501';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 1.3rem;
            color: #ffd700;
        }

        /* Success & Error Alert styling */
        .ppdb-alert {
            border-radius: 12px;
            padding: 15px 20px;
            font-size: 0.95rem;
            margin-bottom: 25px;
            border: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ppdb-alert-success {
            background-color: #eef9f2;
            color: #1e7e34;
            border-left: 4px solid #28a745;
        }

        .ppdb-alert-danger {
            background-color: #fdf2f2;
            color: #bd2130;
            border-left: 4px solid #dc3545;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .container-ppdb {
                flex-direction: column;
                gap: 50px;
                padding-bottom: 40px;
            }
            .ppdb-left {
                flex: none;
                width: 100%;
                min-height: auto;
                text-align: center;
            }
            .ppdb-left .slide h1::after {
                margin: 15px auto 0 auto;
            }
            .ppdb-left .slide p {
                margin-left: auto;
                margin-right: auto;
            }
            .ppdb-left .slide ul {
                justify-content: center;
            }
            .slider-indicator {
                justify-content: center;
            }
            .ppdb-right-login {
                width: 100%;
                max-width: 420px;
            }
            .ppdb-container {
                flex-direction: column-reverse;
                gap: 50px;
            }
            #register .ppdb-left {
                text-align: center;
            }
            .info-bullets {
                align-items: center;
            }
            .bullet-item {
                text-align: left;
                width: 100%;
                max-width: 480px;
            }
        }

        @media (max-width: 576px) {
            .container-ppdb, .ppdb-container {
                width: 90%;
            }
            .ppdb-left .slide h1 {
                font-size: 2.2rem;
            }
            .ppdb-left .slide p {
                font-size: 1.1rem;
            }
            .ppdb-right {
                padding: 25px 20px;
            }
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            .form-row > div {
                margin-right: 0 !important;
            }
            .statistik-title {
                font-size: 1.7rem;
            }
        }

        /* Preloader Styles for Form Submission */
        .preloader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.95);
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.4s ease, visibility 0.4s ease;
            opacity: 0;
            visibility: hidden;
        }
        .preloader-wrapper.active {
            opacity: 1;
            visibility: visible;
        }
        .preloader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .preloader-spinner-container {
            position: relative;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .preloader-logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            animation: pulseLogo 2s infinite ease-in-out;
            z-index: 10;
        }
        .preloader-spinner {
            position: absolute;
            width: 100px;
            height: 100px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #0e3d1c;
            border-right: 4px solid #28a745;
            border-bottom: 4px solid #198754;
            border-radius: 50%;
            animation: spinSpinner 1.2s infinite linear;
        }
        .preloader-text {
            font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
            color: #475569;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-top: 20px;
            text-transform: uppercase;
            animation: pulseText 1.5s infinite ease-in-out;
        }
        
        @keyframes spinSpinner {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes pulseLogo {
            0%, 100% { transform: scale(1); opacity: 0.9; }
            50% { transform: scale(1.1); opacity: 1; }
        }

        @keyframes pulseText {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }
    </style>
</head>
<body>

<!-- Preloader Form (Login & Register) -->
<div id="form-preloader" class="preloader-wrapper">
    <div class="preloader-content">
        <div class="preloader-spinner-container">
            <div class="preloader-spinner"></div>
            <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Ponpes Darul 'Ulum" class="preloader-logo">
        </div>
        <div class="preloader-text" id="preloader-text">Mohon Bersabar...</div>
    </div>
</div>

{{-- Navbar --}}
@include('partials.navbar')

{{-- Hero & Login Section --}}
<section class="ppdb-section-1">
    <div class="container-ppdb">
        {{-- Slide Info on the Left --}}
        <div class="ppdb-left" id="ppdbLeft" title="Klik untuk melihat alur dan syarat">
            <div class="slide aktif">
                <h1>Selamat Datang di PPDB Online</h1>
                <p>
                    Sistem Penerimaan Peserta Didik Baru (PPDB) Pondok Pesantren Darul Ulum memudahkan calon siswa mendaftar secara online dengan aman, mudah, dan cepat.
                </p>
                <div class="d-inline-flex align-items-center gap-2 text-warning fw-bold">
                    <span>Klik area ini untuk alur pendaftaran</span>
                    <i class="fas fa-arrow-right animate-arrow"></i>
                </div>
            </div>

            <div class="slide">
                <h1>Alur Pendaftaran</h1>
                <p>Prosedur pendaftaran calon santri baru di Pondok Pesantren Darul Ulum:</p>
                <ul>
                    <li>Buat Akun Siswa</li>
                    <li>Login ke Dashboard</li>
                    <li>Isi Formulir Lengkap</li>
                    <li>Upload Berkas Syarat</li>
                    <li>Verifikasi & Kelulusan</li>
                </ul>
            </div>

            <div class="slide">
                <h1>Syarat Pendaftaran</h1>
                <p>Persiapkan berkas scan dokumen berikut untuk diunggah pada dashboard setelah mendaftar:</p>
                <ul>
                    <li>Scan Kartu Keluarga (KK)</li>
                    <li>Scan Akta Kelahiran</li>
                    <li>Scan Ijazah / SKL</li>
                    <li>Pas Foto 3×4 Terbaru</li>
                </ul>
            </div>
            
            {{-- Slider indicator dots --}}
            <div class="slider-indicator">
                <div class="indicator-dot active"></div>
                <div class="indicator-dot"></div>
                <div class="indicator-dot"></div>
            </div>
        </div>

        {{-- Login Card on the Right --}}
        <div class="ppdb-right-login">
            <div class="card-login" id="login">
                <h2>Masuk Akun</h2>
                
                {{-- Handle Success & Error Notifications inside Card --}}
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
                    <div class="form-group">
                        <label for="email">Email / NISN</label>
                        <div class="input-icon-wrapper">
                            <input type="text" id="email" name="email" placeholder="Masukkan email atau NISN" required>
                            <i class="fas fa-user"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <div class="input-icon-wrapper password-wrapper">
                            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                            <i class="fas fa-lock"></i>
                            <i class="fas fa-eye toggle-password"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">Masuk Sekarang</button>
                </form>

                <p class="register-text">
                    Belum punya akun? <a href="#register">Daftar Sekarang</a>
                </p>
            </div>
        </div>
    </div>
    
    {{-- Wave SVG Divider --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path fill="#f4f7f5" fill-opacity="1" d="M0,96L60,112C120,128,240,160,360,154.7C480,149,600,107,720,106.7C840,107,960,149,1080,154.7C1200,160,1320,128,1380,112L1440,96L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
    </svg>
</section>

{{-- Registration Form Section --}}
<section id="register" class="ppdb-section">
    <div class="ppdb-container">
        {{-- Right Side: Form Card --}}
        <div class="ppdb-right">
            <h2>Formulir Pendaftaran</h2>
            
            {{-- Validation Errors specific to Registration --}}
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

                <div class="form-group">
                    <label><i class="fas fa-clipboard-list text-success"></i> Jenis Pendaftaran</label>
                    <select name="jenis_pendaftaran" required>
                        <option value="" disabled selected>Pilih jenis pendaftaran</option>
                        <option value="baru" {{ old('jenis_pendaftaran') === 'baru' ? 'selected' : '' }}>Baru</option>
                        <option value="pindahan" {{ old('jenis_pendaftaran') === 'pindahan' ? 'selected' : '' }}>Pindahan</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex:1; margin-right:10px;">
                        <label><i class="fas fa-graduation-cap text-success"></i> Tingkatan</label>
                        <select name="tingkatan" required>
                            <option value="" disabled selected>Pilih tingkatan</option>
                            <option value="smp-it" {{ old('tingkatan') === 'smp-it' ? 'selected' : '' }}>SMP-IT</option>
                            <option value="ma" {{ old('tingkatan') === 'ma' ? 'selected' : '' }}>MA</option>
                        </select>
                    </div>

                    <div class="form-group" style="flex:2;">
                        <label><i class="fas fa-address-card text-success"></i> Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex:1; margin-right:10px;">
                        <label><i class="fas fa-envelope text-success"></i> Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email aktif" required>
                    </div>

                    <div class="form-group" style="flex:1;">
                        <label><i class="fas fa-phone text-success"></i> No HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Masukkan nomor HP/WhatsApp" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex:1; margin-right:10px;">
                        <label><i class="fas fa-map-marker-alt text-success"></i> Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Masukkan kota lahir" required>
                    </div>

                    <div class="form-group" style="flex:1;">
                        <label><i class="fas fa-calendar-day text-success"></i> Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex:1; margin-right:10px;">
                        <label><i class="fas fa-key text-success"></i> Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" placeholder="Masukkan password (min. 6 karakter)" required>
                            <i class="fas fa-eye toggle-password"></i>
                        </div>
                    </div>

                    <div class="form-group" style="flex:1;">
                        <label><i class="fas fa-key text-success"></i> Konfirmasi Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                            <i class="fas fa-eye toggle-password"></i>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar Akun PPDB</button>

                <p class="text-login">
                    Sudah memiliki akun? <a href="#login">Login disini</a>
                </p>
            </form>
        </div>

        {{-- Left Info Column on Registration --}}
        <div class="ppdb-left">
            <h1>Mulai Langkah Anda di <span>Darul Ulum</span></h1>
            <p>Bergabunglah bersama kami untuk menuntut ilmu, membina akhlak mulia, dan berprestasi menuju masa depan yang cerah berlandaskan nilai-nilai keislaman.</p>
            
            <div class="info-bullets">
                <div class="bullet-item">
                    <div class="bullet-icon">1</div>
                    <div class="bullet-text">
                        <h5>Pendaftaran Akun</h5>
                        <p>Lengkapi formulir pendaftaran di samping dengan data diri calon santri yang valid.</p>
                    </div>
                </div>
                <div class="bullet-item">
                    <div class="bullet-icon">2</div>
                    <div class="bullet-text">
                        <h5>Akses Dashboard PPDB</h5>
                        <p>Gunakan email & kata sandi Anda untuk login dan mengakses kelengkapan dokumen pendaftaran.</p>
                    </div>
                </div>
                <div class="bullet-item">
                    <div class="bullet-icon">3</div>
                    <div class="bullet-text">
                        <h5>Verifikasi Dokumen</h5>
                        <p>Tunggu proses verifikasi berkas dan pengumuman hasil seleksi yang diumumkan langsung di dashboard Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Statistics Section --}}
<section class="statistik-section">
    <div class="statistik-card">
        <h2 class="statistik-title">Statistik Asal Sekolah Pendaftar</h2>

        <div class="statistik-inner">
            <div class="stat-item">
                <h3>SDN Cimahi</h3>
                <p>120 <span>Siswa</span></p>
            </div>

            <div class="stat-item">
                <h3>SDN Cibeber</h3>
                <p>85 <span>Siswa</span></p>
            </div>

            <div class="stat-item">
                <h3>SD IT Al-Falah</h3>
                <p>64 <span>Siswa</span></p>
            </div>

            <div class="stat-item">
                <h3>SDN Leuwigajah</h3>
                <p>40 <span>Siswa</span></p>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
@include('partials.footer_section')

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('register_success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('register_success') }}",
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#1e4d2b',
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

<!-- Defer / DOMReady Script for Slider -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const slides = document.querySelectorAll('.ppdb-left .slide');
        const dots = document.querySelectorAll('.slider-indicator .indicator-dot');
        let index = 0;
        let slideInterval;

        function showSlide(nextIndex) {
            slides[index].classList.remove('aktif');
            dots[index].classList.remove('active');
            
            index = nextIndex;
            
            slides[index].classList.add('aktif');
            dots[index].classList.add('active');
        }

        function nextSlide() {
            let nextIndex = (index + 1) % slides.length;
            showSlide(nextIndex);
        }

        // Click on left column to manually change slide
        const ppdbLeft = document.getElementById('ppdbLeft');
        if (ppdbLeft) {
            ppdbLeft.addEventListener('click', () => {
                nextSlide();
                resetTimer();
            });
        }

        // Automatic slide rotation
        function startTimer() {
            slideInterval = setInterval(nextSlide, 6000); // changes every 6s
        }

        function resetTimer() {
            clearInterval(slideInterval);
            startTimer();
        }

        startTimer();

        // Password Visibility Toggle
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                if (input.type === 'password') {
                    input.type = 'text';
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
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
