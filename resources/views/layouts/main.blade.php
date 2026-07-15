<!-- resources/views/layouts/main.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Darul Ulum')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/logodu.png') }}" type="image/png">

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

    {{-- Navbar --}} 
    @include('partials.navbar')

    {{-- Konten --}}
    <div class="container-fluid p-0 m-0">
        @yield('content')
    </div>

    {{-- Footer --}}
    @include('partials.footer_section')

    <!-- Modal Detail Berita Global -->
    <div class="modal fade" id="newsDetailModal" tabindex="-1" aria-labelledby="newsDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg position-relative overflow-hidden" style="border-radius: 24px; background: #f5f7fb !important; background-color: #f5f7fb !important; opacity: 1 !important;">
                
                <!-- Aksen Garis Gradien di Atas Modal -->
                <div style="height: 6px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%); width: 100%;"></div>
                

                
                <div class="modal-body px-4 px-md-5 pt-3 pb-3">
                    <!-- Info Publisher / Tanggal -->
                    <div class="d-flex align-items-center gap-3 text-muted small mb-4 pb-3 border-bottom mt-2">
                        <span class="d-inline-flex align-items-center gap-2">
                            <i class="fas fa-calendar-alt text-primary"></i>
                            <span id="modalNewsDate" class="text-secondary">-</span>
                        </span>
                        <span class="text-secondary opacity-50">|</span>
                        <span class="d-inline-flex align-items-center gap-2">
                            <i class="fas fa-user text-primary"></i>
                            <span id="modalNewsAuthor" class="text-secondary">-</span>
                        </span>
                    </div>

                    <!-- Judul Berita -->
                    <h3 class="fw-bold text-dark mb-4 text-center" id="modalNewsTitle" style="line-height: 1.4; font-size: 1.85rem; letter-spacing: -0.5px; font-weight: 800; color: #1e293b !important; text-align: center;">-</h3>

                    <!-- Gambar Utama -->
                    <div class="d-flex justify-content-center mb-4">
                        <div id="modalNewsImageWrapper" class="rounded-4 overflow-hidden border shadow-sm" style="max-height: 280px; max-width: 480px; display: none; width: 100%;">
                            <img id="modalNewsImage" src="" class="w-100 h-100" style="object-fit: cover; min-height: 200px; max-height: 280px;" alt="-">
                        </div>
                    </div>

                    <!-- Isi Berita -->
                    <article id="modalNewsContent" class="text-secondary" style="line-height: 1.8; text-align: justify; font-size: 1.05rem; color: #475569 !important;">
                        -
                    </article>
                </div>
                
                <div class="modal-footer border-0 pt-0 px-4 px-md-5 pb-4 d-flex justify-content-end">
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary border" data-bs-dismiss="modal" style="transition: all 0.2s ease;">Tutup Halaman</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Style Kustom close button modal & transisi -->
    <style>
        #newsDetailModal.modal .modal-content {
            background: #f5f7fb !important;
            background-color: #f5f7fb !important;
            opacity: 1 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 24px !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important;
        }
        #newsDetailModal.modal .modal-header {
            position: static !important;
            width: 100% !important;
            padding: 1.5rem 1.5rem 0 1.5rem !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }
        #newsDetailModal.modal .btn-close-news {
            background-color: #f1f5f9 !important;
            border: none !important;
            border-radius: 50% !important;
            width: 38px !important;
            height: 38px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #64748b !important;
            font-size: 1rem !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05) !important;
        }
        #newsDetailModal.modal .btn-close-news:hover {
            background-color: #e2e8f0 !important;
            color: #ef4444 !important;
            transform: rotate(90deg) scale(1.05) !important;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.15) !important;
        }
        #newsDetailModal.modal .btn-close-news i {
            transition: none !important;
            transform: none !important;
        }
        #newsDetailModal .modal-footer .btn-light:hover {
            background-color: #f1f5f9;
            color: #1e293b !important;
            border-color: #cbd5e1 !important;
        }
    </style>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Pemroses Modal Berita Dinamis -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const newsModal = document.getElementById('newsDetailModal');
            if (newsModal) {
                newsModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    
                    const title = button.getAttribute('data-title');
                    const date = button.getAttribute('data-date');
                    const author = button.getAttribute('data-author');
                    const image = button.getAttribute('data-image');
                    const content = button.getAttribute('data-content');
                    
                    document.getElementById('modalNewsTitle').textContent = title;
                    document.getElementById('modalNewsDate').textContent = date;
                    document.getElementById('modalNewsAuthor').textContent = author;
                    
                    // Format teks dengan membagi per paragraf agar rapi
                    const contentContainer = document.getElementById('modalNewsContent');
                    contentContainer.innerHTML = '';
                    
                    if (content) {
                        const paragraphs = content.split(/\n+/);
                        paragraphs.forEach(para => {
                            if (para.trim() !== '') {
                                const p = document.createElement('p');
                                p.className = 'mb-3';
                                p.style.lineHeight = '1.8';
                                p.style.textAlign = 'justify';
                                p.style.fontSize = '1.05rem';
                                p.style.color = '#334155';
                                p.textContent = para.trim();
                                contentContainer.appendChild(p);
                            }
                        });
                    }
                    
                    const imgWrapper = document.getElementById('modalNewsImageWrapper');
                    const imgElement = document.getElementById('modalNewsImage');
                    
                    if (image && image !== '') {
                        imgElement.src = image;
                        imgElement.alt = title;
                        imgWrapper.style.display = 'block';
                    } else {
                        imgElement.src = '';
                        imgWrapper.style.display = 'none';
                    }
                });
            }
        });
    </script>
</body>
</html>
