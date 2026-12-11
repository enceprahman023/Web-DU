<section class="pre-footer du-pre-footer py-5">
    <div class="container">
        <div class="row text-white">

            @php
                $kontak = \App\Models\PageContent::where('page', 'home')->where('category', 'kontak')->where('status', 'active')->first();
                $socials = isset($kontak->extra_2) ? explode('|', $kontak->extra_2) : [];
                $fb = $socials[0] ?? '#';
                $twitter = $socials[1] ?? '#';
                $ig = $socials[2] ?? '#';
                $yt = $socials[3] ?? '#';
            @endphp

            <div class="col-md-4 mb-4 mb-md-0 px-0">
                <div class="d-flex align-items-center">
                    <div class="du-footer-logo me-3">
                        <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Sekolah" class="img-fluid">
                    </div>
                    <div class="school-text">
                        <p class="mb-1 fw-bold school-name">PONPES SMP-IT &amp; MA</p>
                        <p class="mb-1 fw-bold school-name">DARUL ULUM BOARDING SCHOOL</p>
                        <p class="mb-0 school-loc">Ciwidey - Pasirjambu - Cikabuyutan</p>
                    </div>
                </div>
                @if(isset($kontak) && $kontak->content)
                <p class="mt-3 fst-italic motto">
                    &ldquo;{{ $kontak->content }}&rdquo;
                </p>
                @endif
            </div>

            <div class="col-md-4 mb-4 mb-md-0 ps-md-5">
                <h5 class="du-footer-heading">Menu Cepat</h5>
                <ul class="list-unstyled footer-menu">
                    <li><a href="{{ url('/selayang-pandang') }}">Profil Sekolah</a></li>
                    <li><a href="{{ url('/kurikulum_smp') }}">Kurikulum</a></li>
                    <li><a href="{{ url('/eskul_pesantren') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ url('/berita') }}">Berita &amp; Pengumuman</a></li>
                    <li><a href="{{ url('/ppdb') }}">PPDB Online</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4 mb-md-0 ps-md-5 ps-lg-5">
                @if(isset($kontak))
                    <h5 class="du-footer-heading">Kontak</h5>
                    <p class="du-footer-contact"><i class="fas fa-map-marker-alt me-2"></i><span>{{ $kontak->title }}</span></p>
                    <p class="du-footer-contact"><i class="fas fa-phone me-2"></i><span>{{ $kontak->subtitle }}</span></p>
                    <p class="du-footer-contact"><i class="fas fa-envelope me-2"></i><span>{{ $kontak->extra_1 }}</span></p>
                    <div class="mt-3 d-flex align-items-center gap-2 du-footer-socials">
                        @if($fb !== '#' && $fb !== '') <a href="{{ $fb }}" class="social-link" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a> @endif
                        @if($twitter !== '#' && $twitter !== '') <a href="{{ $twitter }}" class="social-link" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a> @endif
                        @if($ig !== '#' && $ig !== '') <a href="{{ $ig }}" class="social-link" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a> @endif
                        @if($yt !== '#' && $yt !== '') <a href="{{ $yt }}" class="social-link" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a> @endif
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

<footer class="main-footer du-main-footer text-center py-3">
    <div class="container">
        <p class="mb-1">&copy; 2026 <strong>Darul Ulum Boarding School</strong>. All Rights Reserved.</p>
        <p class="small mb-0">Developed by Enri-Dev</p>
    </div>
</footer>
