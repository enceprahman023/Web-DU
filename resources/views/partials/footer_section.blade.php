<section class="pre-footer py-5">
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
                    <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Sekolah" class="img-fluid me-3">
                    <div class="school-text">
                        <p class="mb-0 fw-bold">PONPES SMP-IT DAN MA</p>
                        <p class="mb-0 fw-bold">DARUL ULUM BOARDING SCHOOL</p>
                        <p class="mb-0">Ciwidey - Pasirjambu - Cikabuyutan</p>
                    </div>
                </div>
                @if(isset($kontak) && $kontak->content)
                <p class="mt-5 fst-italic">
                    {{ $kontak->content }}
                </p>
                @endif
            </div>

            <div class="col-md-4 mb-4 mb-md-0 ps-md-5">
                <h5>Menu</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white text-decoration-none">Profil Sekolah</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Kurikulum</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Ekstrakurikuler</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Berita</a></li>
                    <li><a href="#" class="text-white text-decoration-none">PPDB</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4 mb-md-0 ps-md-5 ps-lg-5">
                @if(isset($kontak))
                    <h5>Kontak</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i>{{ $kontak->title }}</p>
                    <p><i class="fas fa-phone me-2"></i>{{ $kontak->subtitle }}</p>
                    <p><i class="fas fa-envelope me-2"></i>{{ $kontak->extra_1 }}</p>
                    <div class="mt-2">
                        @if($fb !== '#' && $fb !== '') <a href="{{ $fb }}" class="btn btn-light btn-sm rounded-circle me-2" target="_blank"><i class="fab fa-facebook-f"></i></a> @endif
                        @if($twitter !== '#' && $twitter !== '') <a href="{{ $twitter }}" class="btn btn-light btn-sm rounded-circle me-2" target="_blank"><i class="fab fa-twitter"></i></a> @endif
                        @if($ig !== '#' && $ig !== '') <a href="{{ $ig }}" class="btn btn-light btn-sm rounded-circle me-2" target="_blank"><i class="fab fa-instagram"></i></a> @endif
                        @if($yt !== '#' && $yt !== '') <a href="{{ $yt }}" class="btn btn-light btn-sm rounded-circle" target="_blank"><i class="fab fa-youtube"></i></a> @endif
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

<footer class="main-footer text-center py-3">
    <div class="container">
        <p class="mb-0">&copy; 2025 <strong>Darul Ulum Boarding School</strong>. All Rights Reserved.</p>
        <p class="small text-light">Developed by Enri-Dev</p>
    </div>
</footer>
