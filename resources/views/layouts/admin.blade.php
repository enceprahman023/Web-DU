<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'Sekolah') }}</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/logodu.png') }}" type="image/png">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* Additional inline styles if needed */
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        * { box-sizing: border-box; }
    </style>
    
    @stack('styles')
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
            border-top: 4px solid #003366;
            border-right: 4px solid #0d6efd;
            border-bottom: 4px solid #6610f2;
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

    <div class="admin-container">
        <!-- ===== SIDEBAR ===== -->
        <aside class="admin-sidebar">
            <!-- Logo Sekolah -->
            <div class="school-brand">
                <div class="school-logo" style="background: white; border: 2px solid rgba(255,255,255,0.2);">
                    <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo" style="width: 80%; height: 80%; object-fit: contain;">
                </div>
                <div class="school-name">PPDB DARUL ULUM</div>
                <div class="school-subtitle">Darul Ulum Boarding School</div>
            </div>
            
            <!-- Navigation Menu -->
            <nav class="admin-nav">
                <div class="nav-item">
                    <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-tachometer-alt"></i></span>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="/admin/news" class="nav-link {{ request()->is('admin/news*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-newspaper"></i></span>
                        <span>Berita</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.ppdb.index') }}" class="nav-link {{ request()->is('admin/ppdb*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-users"></i></span>
                        <span>PPDB Online</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.persyaratan.index') }}" class="nav-link {{ request()->is('admin/persyaratan*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-file-invoice"></i></span>
                        <span>Kelola Persyaratan</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-user-cog"></i></span>
                        <span>Kelola Akun</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.page-contents.index') }}" class="nav-link {{ request()->is('admin/page-contents*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-images"></i></span>
                        <span>Galeri & Konten</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon"><i class="fas fa-cog"></i></span>
                        <span>Pengaturan</span>
                    </a>
                </div>
            </nav>
            
            <!-- Sidebar Footer (System Info) -->
            <div class="sidebar-footer">
                <div class="system-info">
                    <div class="system-info-item">
                        <span>Versi Sistem</span>
                        <span>v1.0.0</span>
                    </div>
                    <div class="system-info-item">
                        <span>Last Login</span>
                        <span>{{ auth()->user()->updated_at->format('d/m H:i') }}</span>
                    </div>
                    <div class="system-info-item">
                        <span>Status</span>
                        <span class="text-success">● Online</span>
                    </div>
                </div>
            </div>
        </aside>
        
        <!-- ===== MAIN CONTENT AREA ===== -->
        <main class="admin-content">
            <!-- Page Header (bisa di-override) -->
            @hasSection('header')
                @yield('header')
            @else
                <!-- Default Header -->
                <header class="content-header">
                    <div class="d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-outline-primary d-md-none me-3" id="mobile-menu-toggle">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h1 class="page-title">
                                @yield('page-title', 'Dashboard')
                            </h1>
                        </div>
                        <p class="text-muted mb-0 small mt-1 d-none d-sm-block">
                            @yield('page-subtitle', 'Selamat datang di panel admin')
                        </p>
                    </div>
                    
                    <div class="dropdown">
                        <div class="user-info dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer; user-select: none;">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="d-none d-md-block text-start" style="line-height: 1.2;">
                                <div class="fw-semibold text-dark small">{{ auth()->user()->name }}</div>
                                <small class="text-muted text-capitalize" style="font-size: 10px;">{{ auth()->user()->role }}</small>
                            </div>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2 py-2" aria-labelledby="userDropdown" style="min-width: 180px;">
                            <li class="px-3 py-2 border-bottom d-md-none">
                                <div class="fw-semibold text-dark small">{{ auth()->user()->name }}</div>
                                <small class="text-muted text-capitalize" style="font-size: 10px;">{{ auth()->user()->role }}</small>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 text-danger d-flex align-items-center gap-2" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </header>
            @endif
            
            <!-- MAIN CONTENT -->
            @yield('content')
        </main>
    </div>
    
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus data ini?<br>
                <small class="text-danger">Aksi ini tidak dapat dibatalkan!</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
            </div>
        </div>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title"><i class="fas fa-sign-out-alt me-2"></i>Konfirmasi Logout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 text-center">
                <i class="fas fa-exclamation-circle text-danger fa-3x mb-3"></i>
                <h5 class="fw-bold">Apakah Anda yakin ingin keluar?</h5>
                <p class="text-muted mb-0">Anda harus login kembali untuk mengakses panel admin.</p>
            </div>
            <div class="modal-footer border-top-0 d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger px-4">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Success Notification Modal -->
@if(session('success'))
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center py-4">
                <i class="fas fa-check-circle text-success fa-3x mb-3 animate__animated animate__bounceIn"></i>
                <h5 class="fw-bold mb-2">Sukses!</h5>
                <p class="text-muted mb-0 small">{{ session('success') }}</p>
            </div>
            <div class="modal-footer border-top-0 d-flex justify-content-center pt-0">
                <button type="button" class="btn btn-primary btn-sm px-4 rounded-pill" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endif

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Active nav link (backup for JavaScript-based activation)
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
            
            // Mobile menu toggle
            const menuToggle = document.getElementById('mobile-menu-toggle');
            const adminSidebar = document.querySelector('.admin-sidebar');
            if(menuToggle && adminSidebar) {
                menuToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    adminSidebar.classList.toggle('active');
                });
                
                // Close sidebar when clicking outside of it on mobile
                document.addEventListener('click', function(e) {
                    if (adminSidebar.classList.contains('active') && !adminSidebar.contains(e.target) && e.target !== menuToggle) {
                        adminSidebar.classList.remove('active');
                    }
                });
            }

            // Success notification modal trigger
            const successModalEl = document.getElementById('successModal');
            if (successModalEl) {
                const successModal = new bootstrap.Modal(successModalEl);
                successModal.show();
            }

            // Intercept native confirm dialogs and replace with SweetAlert2
            document.querySelectorAll('form').forEach(form => {
                const onsubmitAttr = form.getAttribute('onsubmit');
                if (onsubmitAttr && onsubmitAttr.includes('confirm(')) {
                    // Extract the confirm message
                    const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
                    const message = match ? match[1] : 'Apakah Anda yakin ingin melakukan tindakan ini?';
                    
                    // Remove the native onsubmit attribute so it doesn't fire
                    form.removeAttribute('onsubmit');
                    
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Konfirmasi Tindakan',
                            text: message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            cancelButtonColor: '#64748b',
                            confirmButtonText: 'Ya, Lanjutkan!',
                            cancelButtonText: 'Batal',
                            customClass: {
                                popup: 'rounded-4 border-0 shadow-lg'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                }
            });
        });

        // Reload page on back button navigation to ensure up-to-date data
        window.addEventListener('pageshow', function(event) {
            var historyTraversal = event.persisted || 
                (typeof window.performance != 'undefined' && (
                    window.performance.navigation.type === 2 ||
                    (window.performance.getEntriesByType && 
                     window.performance.getEntriesByType("navigation")[0] && 
                     window.performance.getEntriesByType("navigation")[0].type === "back_forward")
                ));
            if (historyTraversal) {
                window.location.reload();
            }
        });
    </script>
    
    @stack('scripts')
    @yield('scripts')
</body>
</html>