<!-- resources/views/partials/navbar.blade.php -->
<header>
    <nav class="navbar">
        <div class="logo">
            <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Sekolah">
            <div class="logo-text">
                <span>Ponpes Darul 'Ulum</span>
                <p class="tagline">Ciwidey-Pasirjambu-Cikabuyutan</p>
            </div>
        </div>
        
        <!-- Hamburger Menu Button for Mobile -->
        <button class="mobile-menu-btn" id="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-links">
            <li><a href="{{ url('/') }}">HOME</a></li>
            <li><a href="{{ url('/selayang-pandang') }}">SELAYANG PANDANG</a></li>
            <li><a href="{{ url('/ppdb') }}">PPDB</a></li>

            <li class="dropdown">
                <a href="#">Pesantren ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ url('/visi-misi') }}">Visi & Misi</a></li>
                    <li><a href="{{ url('/sejarah') }}">Sejarah</a></li>
                    <li><a href="{{ url('/program') }}">Program</a></li>
                    <li><a href="{{ url('/sarana_prasarana') }}">Data Lembaga</a></li>
                    <li><a href="{{ url('/eskul_pesantren') }}">Ekstrakulikuler</a></li>
                    <li><a href="{{ url('/profile_guru') }}">Profile Guru & Staff</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="#">SMPIT-IT ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ url('/profile_smp') }}">Profil SMPIT</a></li>
                    <li><a href="{{ url('/guru_smp') }}">Guru</a></li>
                    <li><a href="{{ url('/prestasi_smp') }}">Prestasi</a></li>
                    <li><a href="{{ url('/eskul_smp') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/kurikulum_smp') }}">Kurikulum</a></li>
                    <li><a href="{{ url('/tendik_smp') }}">Tenaga Kependidikan</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="#">MA ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ url('/profile_ma') }}">Profil MA</a></li>
                    <li><a href="{{ url('/guru_ma') }}">Guru</a></li>
                    <li><a href="{{ url('/prestasi_ma') }}">Prestasi</a></li>
                    <li><a href="{{ url('/eskul_ma') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/kurikulum_ma') }}">Kurikulum</a></li>
                    <li><a href="{{ url('/tendik_ma') }}">Tenaga Kependidikan</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="#">DOKUMENTASI ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ url('/#dokumentasi') }}">Dokumentasi</a></li>
                    <li><a href="{{ url('/berita') }}">Berita</a></li>
                </ul>
            </li>

        </ul>
    </nav>

    <!-- Mobile Sidebar Drawer -->
    <div class="mobile-sidebar" id="mobile-sidebar">
        <div class="mobile-sidebar-header">
            <div class="logo">
                <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Sekolah">
                <div class="logo-text">
                    <span style="font-size: 16px; font-weight: bold; color: white;">Ponpes Darul 'Ulum</span>
                </div>
            </div>
            <button class="mobile-sidebar-close" id="mobile-sidebar-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <ul class="mobile-nav-links">
            <li><a href="{{ url('/') }}">HOME</a></li>
            <li><a href="{{ url('/selayang-pandang') }}">SELAYANG PANDANG</a></li>
            <li><a href="{{ url('/ppdb') }}">PPDB</a></li>
            
            <li class="mobile-dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">PESANTREN <i class="fas fa-chevron-down ms-auto"></i></a>
                <ul class="mobile-dropdown-menu">
                    <li><a href="{{ url('/visi-misi') }}">Visi & Misi</a></li>
                    <li><a href="{{ url('/sejarah') }}">Sejarah</a></li>
                    <li><a href="{{ url('/program') }}">Program</a></li>
                    <li><a href="{{ url('/sarana_prasarana') }}">Data Lembaga</a></li>
                    <li><a href="{{ url('/eskul_pesantren') }}">Ekstrakulikuler</a></li>
                    <li><a href="{{ url('/profile_guru') }}">Profile Guru & Staff</a></li>
                </ul>
            </li>

            <li class="mobile-dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">SMPIT-IT <i class="fas fa-chevron-down ms-auto"></i></a>
                <ul class="mobile-dropdown-menu">
                    <li><a href="{{ url('/profile_smp') }}">Profil SMPIT</a></li>
                    <li><a href="{{ url('/guru_smp') }}">Guru</a></li>
                    <li><a href="{{ url('/prestasi_smp') }}">Prestasi</a></li>
                    <li><a href="{{ url('/eskul_smp') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/kurikulum_smp') }}">Kurikulum</a></li>
                    <li><a href="{{ url('/tendik_smp') }}">Tenaga Kependidikan</a></li>
                </ul>
            </li>

            <li class="mobile-dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">MA <i class="fas fa-chevron-down ms-auto"></i></a>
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
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">DOKUMENTASI <i class="fas fa-chevron-down ms-auto"></i></a>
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
  <!-- Akhir Menu Navigasi -->

  <!-- Mobile Sidebar Drawer Javascript -->
  <script>
      document.addEventListener('DOMContentLoaded', function() {
          const menuBtn = document.getElementById('mobile-menu-btn');
          const closeBtn = document.getElementById('mobile-sidebar-close');
          const sidebar = document.getElementById('mobile-sidebar');
          const overlay = document.getElementById('mobile-sidebar-overlay');
          
          if (menuBtn && sidebar && overlay) {
              menuBtn.addEventListener('click', function() {
                  sidebar.classList.add('active');
                  overlay.classList.add('active');
                  document.body.style.overflow = 'hidden'; // prevent scrolling background
              });
              
              const closeSidebar = function() {
                  sidebar.classList.remove('active');
                  overlay.classList.remove('active');
                  document.body.style.overflow = '';
              };
              
              if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
              overlay.addEventListener('click', closeSidebar);
          }
          
          // Handle mobile dropdowns toggle
          const dropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');
          dropdownToggles.forEach(toggle => {
              toggle.addEventListener('click', function(e) {
                  e.preventDefault();
                  const parent = this.parentElement;
                  parent.classList.toggle('active');
                  
                  // Toggle icon
                  const icon = this.querySelector('i');
                  if (icon) {
                      if (parent.classList.contains('active')) {
                          icon.className = 'fas fa-chevron-up ms-auto';
                      } else {
                          icon.className = 'fas fa-chevron-down ms-auto';
                      }
                  }
              });
          });
      });
  </script>