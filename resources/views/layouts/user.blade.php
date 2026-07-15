<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard PPDB - Pondok Pesantren Darul Ulum</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/logodu.png') }}" type="image/png">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- Main stylesheet fallback --}}
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    {{-- Custom user dashboard stylesheet --}}
    <link rel="stylesheet" href="{{ asset('assets/css/user_dashboard.css') }}">
</head>
<body>

    <!-- Preloader Global -->
    <div id="preloader" class="preloader-wrapper">
        <div class="preloader-content">
            <div class="preloader-spinner-container">
                <div class="preloader-spinner"></div>
                <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Ponpes Darul 'Ulum" class="preloader-logo">
            </div>
            <div class="preloader-text">Mohon Bersabar...</div>
        </div>
    </div>

    <style>
        .preloader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.4s ease, visibility 0.4s ease;
            opacity: 1;
            visibility: visible;
        }
        .preloader-wrapper.fade-out {
            opacity: 0;
            visibility: hidden;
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

    <script>
        // Sembunyikan preloader setelah halaman selesai dimuat
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.classList.add('fade-out');
            }
        });

        // Tampilkan preloader saat navigasi ke halaman internal
        document.addEventListener('DOMContentLoaded', function() {
            const currentDomain = window.location.hostname;
            document.querySelectorAll('a').forEach(link => {
                const href = link.getAttribute('href');
                if (href && 
                    !href.startsWith('#') && 
                    !href.startsWith('javascript:') && 
                    !link.hasAttribute('data-bs-toggle') && 
                    !link.hasAttribute('data-bs-dismiss') && 
                    link.getAttribute('target') !== '_blank') {
                    
                    try {
                        const linkUrl = new URL(link.href, window.location.href);
                        if (linkUrl.hostname === currentDomain && linkUrl.pathname !== window.location.pathname) {
                            link.addEventListener('click', function() {
                                const preloader = document.getElementById('preloader');
                                if (preloader) {
                                    preloader.classList.remove('fade-out');
                                }
                            });
                        }
                    } catch (e) {
                        // Abaikan jika URL tidak valid
                    }
                }
            });
        });
    </script>

<div class="dashboard-container">

    <!-- MOBILE HEADER -->
    <header class="mobile-header">
        <div class="mobile-logo">
            <img src="{{ asset('images/logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=Darul+Ulum&color=ffffff&background=0e3d1c'" alt="Logo">
            <span>PPDB Darul Ulum</span>
        </div>
        <button id="user-mobile-menu-toggle" class="btn btn-link text-white p-0">
            <i class="fas fa-bars fa-lg"></i>
        </button>
    </header>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- LOGO AREA -->
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=Darul+Ulum&color=ffffff&background=0e3d1c'" alt="Logo Sekolah">
            <h3>Darul Ulum</h3>
        </div>

        <!-- MENU -->
        <nav class="sidebar-menu">
            <a href="{{ route('user.dashboard') }}"
               class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
               <i class="fas fa-chart-line"></i> Dashboard
            </a>

            <a href="{{ route('user.profile') }}"
               class="{{ request()->routeIs('user.profile') ? 'active' : '' }}">
               <i class="fas fa-user-cog"></i> Edit Profil
            </a>

            <a href="{{ route('user.formulir') }}"
               class="{{ request()->routeIs('user.formulir') ? 'active' : '' }}">
               <i class="fas fa-file-signature"></i> Data Formulir
            </a>

            <a href="{{ route('user.upload') }}"
               class="{{ request()->routeIs('user.upload') ? 'active' : '' }}">
               <i class="fas fa-file-upload"></i> Upload Berkas
            </a>

            <a href="{{ route('user.pembayaran') }}"
               class="{{ request()->routeIs('user.pembayaran') ? 'active' : '' }}">
               <i class="fas fa-credit-card"></i> Pembayaran
            </a>
        </nav>

        <!-- LOGOUT TRIGGER -->
        <div class="logout-form">
            <button type="button" class="logout-btn" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </div>

    </aside>

    <!-- CONTENT -->
    <main class="content">
        @yield('content')
    </main>

</div>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border-0 shadow-lg text-center p-4" style="border-radius: 24px; background-color: #ffffff;">
            <!-- Close Button Top Right -->
            <button type="button" class="btn-close ms-auto mb-2" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.85rem; filter: opacity(0.5);"></button>
            
            <!-- Warning / Alert Icon with Premium Circle Ring -->
            <div class="d-inline-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px; border-radius: 50%; background: rgba(14, 61, 28, 0.08); border: 2px solid rgba(14, 61, 28, 0.15); transition: var(--transition);">
                <i class="fas fa-sign-out-alt text-success fa-2x"></i>
            </div>
            
            <!-- Modal Body Content -->
            <h4 class="fw-bold mb-2" style="font-family: 'Outfit', sans-serif; color: #0e3d1c;">Konfirmasi Keluar</h4>
            <p class="text-muted px-3 mb-4" style="font-size: 0.95rem; line-height: 1.6;">Apakah Anda yakin ingin keluar? Anda harus masuk kembali menggunakan email & kata sandi untuk mengakses dashboard PPDB Anda.</p>
            
            <!-- Modal Footer Buttons -->
            <div class="d-flex justify-content-center gap-3 px-2 pb-2">
                <button type="button" class="btn btn-light w-50 py-3 fw-bold text-secondary" data-bs-dismiss="modal" style="border-radius: 14px; border: 1.5px solid #dcdfdc; font-size: 0.95rem; transition: all 0.2s ease;">Batal</button>
                <form action="{{ route('logout') }}" method="POST" class="w-50">
                    @csrf
                    <button type="submit" class="btn btn-primary-modern w-100 py-3 fw-bold" style="border-radius: 14px; font-size: 0.95rem; box-shadow: 0 4px 15px rgba(14, 61, 28, 0.2);">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Mobile Sidebar Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('user-mobile-menu-toggle');
        const sidebar = document.querySelector('.sidebar');
        
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('active');
            });
            
            // Close sidebar when clicking outside of it on mobile
            document.addEventListener('click', function(e) {
                if (sidebar.classList.contains('active') && !sidebar.contains(e.target) && e.target !== toggleBtn) {
                    sidebar.classList.remove('active');
                }
            });
        }
    });
</script>

</body>
</html>