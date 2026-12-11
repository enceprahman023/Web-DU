<!-- resources/views/partials/navbar.blade.php -->
<header class="du-site-header">
    <nav class="navbar du-navbar">
        <a href="{{ url('/') }}" class="logo du-brand text-decoration-none">
            <div class="du-brand-logo">
                <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Ponpes Darul 'Ulum">
            </div>
            <div class="logo-text">
                <span>Ponpes Darul 'Ulum</span>
                <p class="tagline mb-0">Ciwidey - Pasirjambu - Cikabuyutan</p>
            </div>
        </a>

        <!-- Hamburger Menu Button for Mobile -->
        <button type="button" class="mobile-menu-btn" id="mobile-menu-btn" aria-label="Buka Menu Navigasi">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-links du-nav-links mb-0">
            <li>
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
            </li>
            <li>
                <a href="{{ url('/selayang-pandang') }}" class="{{ request()->is('selayang-pandang') ? 'active' : '' }}">Selayang Pandang</a>
            </li>

            <li class="dropdown">
                <a href="javascript:void(0)" class="{{ request()->is('visi-misi', 'sejarah', 'program', 'sarana_prasarana', 'eskul_pesantren', 'profile_guru') ? 'active' : '' }}">
                    <span>Pesantren</span>
                    <i class="fas fa-chevron-down du-chevron"></i>
                </a>
                <ul class="dropdown-menu du-dropdown-menu">
                    <li><a href="{{ url('/visi-misi') }}" class="{{ request()->is('visi-misi') ? 'active' : '' }}">Visi &amp; Misi</a></li>
                    <li><a href="{{ url('/sejarah') }}" class="{{ request()->is('sejarah') ? 'active' : '' }}">Sejarah</a></li>
                    <li><a href="{{ url('/program') }}" class="{{ request()->is('program') ? 'active' : '' }}">Program</a></li>
                    <li><a href="{{ url('/sarana_prasarana') }}" class="{{ request()->is('sarana_prasarana') ? 'active' : '' }}">Data Lembaga</a></li>
                    <li><a href="{{ url('/eskul_pesantren') }}" class="{{ request()->is('eskul_pesantren') ? 'active' : '' }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/profile_guru') }}" class="{{ request()->is('profile_guru') ? 'active' : '' }}">Profil Guru &amp; Staff</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="javascript:void(0)" class="{{ request()->is('profile_smp', 'guru_smp', 'prestasi_smp', 'eskul_smp', 'kurikulum_smp', 'tendik_smp') ? 'active' : '' }}">
                    <span>SMP-IT</span>
                    <i class="fas fa-chevron-down du-chevron"></i>
                </a>
                <ul class="dropdown-menu du-dropdown-menu">
                    <li><a href="{{ url('/profile_smp') }}" class="{{ request()->is('profile_smp') ? 'active' : '' }}">Profil SMP-IT</a></li>
                    <li><a href="{{ url('/guru_smp') }}" class="{{ request()->is('guru_smp') ? 'active' : '' }}">Guru</a></li>
                    <li><a href="{{ url('/prestasi_smp') }}" class="{{ request()->is('prestasi_smp') ? 'active' : '' }}">Prestasi</a></li>
                    <li><a href="{{ url('/eskul_smp') }}" class="{{ request()->is('eskul_smp') ? 'active' : '' }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/kurikulum_smp') }}" class="{{ request()->is('kurikulum_smp') ? 'active' : '' }}">Kurikulum</a></li>
                    <li><a href="{{ url('/tendik_smp') }}" class="{{ request()->is('tendik_smp') ? 'active' : '' }}">Tenaga Kependidikan</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="javascript:void(0)" class="{{ request()->is('profile_ma', 'guru_ma', 'prestasi_ma', 'eskul_ma', 'kurikulum_ma', 'tendik_ma') ? 'active' : '' }}">
                    <span>MA</span>
                    <i class="fas fa-chevron-down du-chevron"></i>
                </a>
                <ul class="dropdown-menu du-dropdown-menu">
                    <li><a href="{{ url('/profile_ma') }}" class="{{ request()->is('profile_ma') ? 'active' : '' }}">Profil MA</a></li>
                    <li><a href="{{ url('/guru_ma') }}" class="{{ request()->is('guru_ma') ? 'active' : '' }}">Guru</a></li>
                    <li><a href="{{ url('/prestasi_ma') }}" class="{{ request()->is('prestasi_ma') ? 'active' : '' }}">Prestasi</a></li>
                    <li><a href="{{ url('/eskul_ma') }}" class="{{ request()->is('eskul_ma') ? 'active' : '' }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/kurikulum_ma') }}" class="{{ request()->is('kurikulum_ma') ? 'active' : '' }}">Kurikulum</a></li>
                    <li><a href="{{ url('/tendik_ma') }}" class="{{ request()->is('tendik_ma') ? 'active' : '' }}">Tenaga Kependidikan</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="javascript:void(0)" class="{{ request()->is('berita*') ? 'active' : '' }}">
                    <span>Dokumentasi</span>
                    <i class="fas fa-chevron-down du-chevron"></i>
                </a>
                <ul class="dropdown-menu du-dropdown-menu">
                    <li><a href="{{ url('/#dokumentasi') }}">Dokumentasi</a></li>
                    <li><a href="{{ url('/berita') }}" class="{{ request()->is('berita*') ? 'active' : '' }}">Berita</a></li>
                </ul>
            </li>

            <li class="du-nav-cta-item">
                <a href="{{ url('/ppdb') }}" class="du-nav-cta {{ request()->is('ppdb') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate me-1"></i> PPDB
                </a>
            </li>
        </ul>
    </nav>

    <!-- Mobile Sidebar Drawer -->
    <div class="mobile-sidebar" id="mobile-sidebar">
        <div class="mobile-sidebar-header">
            <div class="logo">
                <div class="du-brand-logo du-brand-logo-sm">
                    <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Sekolah">
                </div>
                <div class="logo-text">
                    <span>Ponpes Darul 'Ulum</span>
                    <p class="tagline mb-0">Portal Informasi</p>
                </div>
            </div>
            <button type="button" class="mobile-sidebar-close" id="mobile-sidebar-close" aria-label="Tutup Menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <ul class="mobile-nav-links">
            <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ url('/selayang-pandang') }}" class="{{ request()->is('selayang-pandang') ? 'active' : '' }}">Selayang Pandang</a></li>
            <li>
                <a href="{{ url('/ppdb') }}" class="mobile-ppdb-link {{ request()->is('ppdb') ? 'active' : '' }}">
                    <span><i class="fas fa-user-graduate me-2"></i>PPDB Online</span>
                </a>
            </li>

            <li class="mobile-dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">
                    <span>Pesantren</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                <ul class="mobile-dropdown-menu">
                    <li><a href="{{ url('/visi-misi') }}">Visi &amp; Misi</a></li>
                    <li><a href="{{ url('/sejarah') }}">Sejarah</a></li>
                    <li><a href="{{ url('/program') }}">Program</a></li>
                    <li><a href="{{ url('/sarana_prasarana') }}">Data Lembaga</a></li>
                    <li><a href="{{ url('/eskul_pesantren') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/profile_guru') }}">Profil Guru &amp; Staff</a></li>
                </ul>
            </li>

            <li class="mobile-dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">
                    <span>SMP-IT</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                <ul class="mobile-dropdown-menu">
                    <li><a href="{{ url('/profile_smp') }}">Profil SMP-IT</a></li>
                    <li><a href="{{ url('/guru_smp') }}">Guru</a></li>
                    <li><a href="{{ url('/prestasi_smp') }}">Prestasi</a></li>
                    <li><a href="{{ url('/eskul_smp') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/kurikulum_smp') }}">Kurikulum</a></li>
                    <li><a href="{{ url('/tendik_smp') }}">Tenaga Kependidikan</a></li>
                </ul>
            </li>

            <li class="mobile-dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">
                    <span>MA</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                <ul class="mobile-dropdown-menu">
                    <li><a href="{{ url('/profile_ma') }}">Profil MA</a></li>
                    <li><a href="{{ url('/guru_ma') }}">Guru</a></li>
                    <li><a href="{{ url('/prestasi_ma') }}">Prestasi</a></li>
                    <li><a href="{{ url('/eskul_ma') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/kurikulum_ma') }}">Kurikulum</a></li>
                    <li><a href="{{ url('/tendik_ma') }}">Tenaga Kependidikan</a></li>
                </ul>
            </li>

            <li class="mobile-dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">
                    <span>Dokumentasi</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                <ul class="mobile-dropdown-menu">
                    <li><a href="{{ url('/#dokumentasi') }}">Dokumentasi</a></li>
                    <li><a href="{{ url('/berita') }}">Berita</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <!-- Mobile Sidebar Backdrop Overlay -->
    <div class="mobile-sidebar-overlay" id="mobile-sidebar-overlay"></div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuBtn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('mobile-sidebar-close');
        const sidebar = document.getElementById('mobile-sidebar');
        const overlay = document.getElementById('mobile-sidebar-overlay');

        if (menuBtn && sidebar && overlay) {
            const closeSidebar = function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            };

            menuBtn.addEventListener('click', function() {
                sidebar.classList.add('active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            overlay.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('active')) {
                    closeSidebar();
                }
            });
        }

        const dropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');

                const icon = this.querySelector('i');
                if (icon) {
                    icon.className = parent.classList.contains('active')
                        ? 'fas fa-chevron-up ms-auto'
                        : 'fas fa-chevron-down ms-auto';
                }
            });
        });
    });
</script>
