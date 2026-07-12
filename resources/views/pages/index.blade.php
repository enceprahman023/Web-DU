<html lang="en">
@extends('layouts.main')
@section('title', 'Home')
@section('content')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pondok Pesantren Darul Ulum | Ciwidey Pasirjambu</title>
    <!--Link Boostrap  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- link Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>
<body>
  <!-- Awal Hero Section  -->
  @if(isset($heroSlides) && $heroSlides->count() > 0)
        <div id="carouselExampleCaptions" class="carousel slide">
                <div class="carousel-indicators">
                    @foreach($heroSlides as $index => $slide)
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
        <div class="carousel-inner">
                @foreach($heroSlides as $index => $slide)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/' . $slide->image) }}" 
                 data-full="{{ asset('storage/' . $slide->image) }}"
                 class="d-block w-100"
                 alt="{{ $slide->title }}"
                 data-bs-toggle="modal"
                 data-bs-target="#imageModal"
                 onclick="showCarouselImage(this.dataset.full || this.src, '{{ addslashes($slide->title) }}', '{{ addslashes($slide->content ?? $slide->subtitle ?? "") }}')">
                <div class="carousel-caption d-none d-md-block">
                    <h5>{{ $slide->title }}</h5>
                    @if($slide->subtitle)
                        <p class="mb-1 fw-semibold">{{ $slide->subtitle }}</p>
                    @endif
                    @if($slide->content)
                        <p class="small mb-0">{{ $slide->content }}</p>
                    @endif
                </div>
                </div>
                @endforeach
        </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
  @endif
  <!-- Akhir Hero Section  -->
<!-- Modal untuk full image -->
<div class="modal fade" id="imageModal" tabindex="-1" data-bs-backdrop="true" data-bs-keyboard="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-header border-0">
        <button type="button" class="btn-close-custom" onclick="closeModal()" aria-label="Close">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="modal-body p-0">
        <div class="image-container">
          <img id="modalImage" src="" class="img-fluid rounded shadow-lg" alt="Full size">
          <div class="image-info">
            <h5 id="modalTitle" class="text-white fw-bold mb-2"></h5>
            <p id="modalDescription" class="text-white-50 mb-0" style="white-space: pre-line;"></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@if(isset($keunggulanItems) && $keunggulanItems->count() > 0)
<section class="py-5 bg-light">
  <div class="container">
    <!-- Judul -->
    <div class="text-center mb-5">
      <h6 class="text-primary">Berbagai Keunggulan</h6>
      <h2 class="fw-bold">Kenapa Memilih <br> Darul Ulum Boarding School?</h2>
    </div>

    <!-- Grid Keunggulan -->
    <div class="row g-4">
        @foreach($keunggulanItems as $item)
          <div class="col-md-6 d-flex">
            @if($item->image)
              <img src="{{ asset('storage/' . $item->image) }}" class="rounded me-3" alt="{{ $item->title }}" style="width:100px; height:80px; object-fit:cover;">
            @else
              <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center text-muted border" style="width:100px; height:80px; min-width: 100px;"><i class="fas fa-image"></i></div>
            @endif
            <div>
              <h5 class="fw-bold">{{ $item->title }}</h5>
              <p class="mb-0">{{ $item->content }}</p>
            </div>
          </div>
        @endforeach
    </div>
  </div>
</section>
@endif

<!-- Informasi Biaya -->
@if(isset($infoBiayaItems) && $infoBiayaItems->count() > 0)
<section class="mt-5">
  <div class="container ">
    <h3 class="fw-bold text-primary mb-2 text-center">INFORMASI BIAYA</h3>
         <h2 class="text-center ">Informasi Biaya Pendidikan</h2>
    <div class="row">
        @foreach($infoBiayaItems as $item)
          <div class="col-md-6 d-flex mb-3">
            @if($item->image)
              <img src="{{ asset('storage/' . $item->image) }}" class="rounded me-3" alt="{{ $item->title }}" style="width:100px; height:80px; object-fit:cover;">
            @else
              <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center text-muted border" style="width:100px; height:80px; min-width: 100px;"><i class="fas fa-image"></i></div>
            @endif
            <div>
              <h5 class="fw-bold">{{ $item->title }}</h5>
              @if($item->extra_1)
                <p class="mb-1">{{ $item->content }}</p>
                <a href="{{ $item->extra_1 }}" class="btn btn-sm btn-primary" target="_blank">Download Brosur</a>
              @else
                <p class="mb-0">{{ $item->content }}</p>
              @endif
            </div>
          </div>
        @endforeach
    </div>
  </div>
</section>
@endif

<!-- Informasi Biaya Bulanan Infaq -->
@if(isset($biayaBulananItems) && $biayaBulananItems->count() > 0)
<section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
  <div class="container">
    <div class="text-center mb-5">
      <h3 class="fw-bold text-primary mb-2" style="font-size: 1.1rem; letter-spacing: 2px;">BIAYA BULANAN</h3>
      <h2 class="fw-bold" style="color: #2c3e50;">Infaq Pendidikan</h2>
      <p class="text-muted mt-2">Transparansi biaya untuk kemajuan pendidikan santri</p>
    </div>

    <!-- Tabel Biaya dengan styling cantik -->
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="table-container" style="background: white; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); overflow: hidden; border: 2px solid rgba(52, 144, 220, 0.3);">
          <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0" style="border: none; margin: 0;">
              <thead style="background: linear-gradient(135deg, #3490dc 0%, #2980b9 100%); color: white;">
                <tr>
                  <th style="border: 2px solid rgba(255,255,255,0.3); border-left: none; border-top: none; padding: 20px 15px; font-weight: 600; font-size: 1.1rem; letter-spacing: 0.5px; vertical-align: middle;">
                    <i class="fas fa-list-alt me-2"></i>Keterangan
                  </th>
                  <th style="border: 2px solid rgba(255,255,255,0.3); border-right: none; border-top: none; padding: 20px 15px; font-weight: 600; font-size: 1.1rem; letter-spacing: 0.5px; vertical-align: middle;">
                    <i class="fas fa-money-bill-wave me-2"></i>Nominal
                  </th>
                </tr>
              </thead>
              <tbody>
                  @php
                    $totalNominal = 0;
                    $hasInvalidNominal = false;
                  @endphp
                  @foreach($biayaBulananItems as $index => $item)
                    @php
                      $iconClass = 'fa-money-bill-wave text-primary';
                      if ($index === 0) $iconClass = 'fa-graduation-cap text-primary';
                      elseif ($index === 1) $iconClass = 'fa-home text-success';
                      elseif ($index === 2) $iconClass = 'fa-running text-warning';
                      
                      $nominal = $item->subtitle;
                      $cleanNominal = preg_replace('/[^0-9]/', '', $nominal);
                      if (is_numeric($cleanNominal) && $cleanNominal !== '') {
                          $totalNominal += (float)$cleanNominal;
                          $nominalFormatted = 'Rp ' . number_format((float)$cleanNominal, 0, ',', '.') . ',-';
                      } else {
                          $hasInvalidNominal = true;
                          $nominalFormatted = $nominal;
                      }
                    @endphp
                    <tr style="border-bottom: 2px solid #e9ecef; transition: all 0.3s ease;" 
                        onmouseover="this.style.background='linear-gradient(135deg, #f8f9ff 0%, #e3f2fd 100%)'; this.style.transform='translateY(-2px)'" 
                        onmouseout="this.style.background='white'; this.style.transform='translateY(0)'">
                      <td style="border: 2px solid #e9ecef; border-left: none; border-top: none; padding: 20px 15px; font-weight: 500; color: #2c3e50; vertical-align: middle; text-align: left;">
                        <i class="fas {{ $iconClass }} me-2"></i>{{ $item->title }}
                      </td>
                      <td style="border: 2px solid #e9ecef; border-right: none; border-top: none; padding: 20px 15px; font-weight: 600; color: #27ae60; font-size: 1.1rem; vertical-align: middle; text-align: center;">
                        {{ $nominalFormatted }} <small class="text-muted">{{ $item->extra_1 ?? '/ bulan' }}</small>
                      </td>
                    </tr>
                  @endforeach
              </tbody>
            </table>
          </div>
        </div>
        
        <!-- Total Biaya -->
        <div class="mt-4 p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; color: white;">
          <div class="row align-items-center">
            <div class="col-md-8">
              <h5 class="mb-1" style="font-weight: 600;">
                <i class="fas fa-calculator me-2"></i>Total Biaya Bulanan
              </h5>
              <p class="mb-0 opacity-75">Semua infaq bulanan yang harus dibayarkan</p>
            </div>
            <div class="col-md-4 text-md-end">
              <h4 class="mb-0 fw-bold">
                Rp {{ number_format($totalNominal, 0, ',', '.') }},-
              </h4>
              <small class="opacity-75">per bulan</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Catatan dengan styling yang lebih menarik -->
    @if(isset($biayaNote))
    <div class="row justify-content-center mt-4">
      <div class="col-lg-8">
        <div class="alert alert-info border-0" style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border-radius: 15px; border-left: 5px solid #2196f3;">
          <div class="d-flex align-items-start">
            <i class="fas fa-info-circle text-primary me-3 mt-1" style="font-size: 1.2rem;"></i>
            <div>
              <h2 class="alert-heading fw-bold text-primary mb-2">{{ $biayaNote->title }}</h2>
              <p class="mb-0 text-dark">
                {!! nl2br(e($biayaNote->content)) !!}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endif
  </div>
</section>
@endif

<!-- GALERI -->
@if(isset($galleryItems) && $galleryItems->count() > 0)
<section id="dokumentasi" class="py-5 gallery-section" 
         style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 50%, #dee2e6 100%);">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-header">
        <span class="section-subtitle">GALERI</span>
        <h2 class="section-title">Dokumentasi Kegiatan</h2>
        <p class="section-description">Berbagai momen kegiatan siswa dan kegiatan sekolah</p>
      </div>
    </div>

    <div class="row g-4 gallery-grid">
        @foreach($galleryItems as $gItem)
        <div class="col-lg-4 col-md-6">
          <div class="gallery-card" onclick="showImage('{{ asset('storage/' . $gItem->image) }}', '{{ addslashes($gItem->title) }}', '{{ addslashes($gItem->content) }}')">
            <div class="card-image-container">
              <img src="{{ asset('storage/' . $gItem->image) }}" class="card-image" alt="{{ $gItem->title }}">
              <div class="card-overlay">
                <div class="overlay-content">
                  <i class="fas fa-eye"></i>
                  <span>Lihat Detail</span>
                </div>
              </div>
            </div>
            <div class="card-content">
              <h5 class="card-title">{{ $gItem->title }}</h5>
              <p class="card-description">{{ $gItem->content }}</p>
            </div>
          </div>
        </div>
        @endforeach
    </div>
  </div>
</section>
@endif

<!-- BERITA DAN ARTIKEL TERBARU -->
<section class="py-5" style="background-color: #ffffff;">
  <div class="container">
    <div class="text-center mb-5">
      <h6 class="text-primary fw-bold text-uppercase" style="letter-spacing: 1px;">Informasi Terkini</h6>
      <h2 class="fw-bold text-dark">Berita & Artikel Terbaru</h2>
      <p class="text-muted">Ikuti terus perkembangan dan kegiatan di Pondok Pesantren Darul Ulum</p>
    </div>

    <div class="row g-4 justify-content-center">
      @forelse($news as $item)
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card h-100 border-0 shadow-sm transition-hover-card" style="border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid #e2e8f0; background-color: #f8fafc;">
          <div style="position: relative; height: 180px; overflow: hidden;">
            @if($item->image)
              <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top w-100 h-100 transition-zoom" alt="{{ $item->title }}" style="object-fit: cover; transition: transform 0.5s ease;">
            @else
              <div class="bg-light w-100 h-100 d-flex align-items-center justify-content-center">
                <i class="fas fa-image fa-3x text-muted"></i>
              </div>
            @endif
            <span class="badge bg-primary position-absolute top-0 start-0 m-3 px-3 py-2" style="font-weight: 500; font-size: 0.8rem; border-radius: 20px;">
              <i class="fas fa-calendar-alt me-1"></i> {{ $item->created_at->format('d M Y') }}
            </span>
          </div>
          <div class="card-body p-4 d-flex flex-column">
            <h5 class="card-title fw-bold text-dark mb-2" style="line-height: 1.4; height: 50px; font-size: 1.1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
              {{ Str::limit($item->title, 60) }}
            </h5>
            <p class="card-text text-muted small flex-grow-1 mb-3" style="line-height: 1.6; height: 75px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
              {{ Str::limit(strip_tags($item->content), 100) }}
            </p>
            <div class="pt-3 border-top mt-auto">
              <div class="mb-3 d-flex align-items-center gap-2">
                <span class="small text-muted"><i class="fas fa-user me-1 text-primary"></i> {{ $item->user->name ?? 'Admin' }}</span>
              </div>
              <button type="button" 
                      class="btn btn-outline-primary btn-sm rounded-pill fw-semibold py-2 px-3 w-100 d-inline-flex align-items-center justify-content-center gap-2 transition-all-btn"
                      data-bs-toggle="modal" 
                      data-bs-target="#newsDetailModal"
                      data-title="{{ $item->title }}"
                      data-date="{{ $item->created_at->format('d M Y') }}"
                      data-author="{{ $item->user->name ?? 'Admin' }}"
                      data-image="{{ $item->image ? asset('storage/' . $item->image) : '' }}"
                      data-content="{{ e($item->content) }}">
                <span>Baca Selengkapnya</span> <i class="fas fa-arrow-right small"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      @empty
      <div class="col-12 text-center py-4 text-muted">
        <i class="fas fa-newspaper fa-2x mb-2 text-black-50"></i>
        <p class="mb-0">Belum ada berita yang dipublikasikan.</p>
      </div>
      @endforelse
    </div>
  </div>
</section>

<style>
  .transition-hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(59, 130, 246, 0.08) !important;
    border-color: rgba(59, 130, 246, 0.2) !important;
    background-color: #f1f5f9 !important;
  }
  .transition-hover-card:hover .transition-zoom {
    transform: scale(1.05);
  }
  .transition-all-btn {
    transition: all 0.2s ease-in-out;
  }
  .transition-all-btn:hover {
    background-color: #0d6efd;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(13, 110, 253, 0.15);
  }
</style>

<!-- Halaman FAQ -->

@if(isset($faqItems) && $faqItems->count() > 0)
<section class="py-5" style="background: linear-gradient(135deg, #f0f4ff, #e1ecf7);">
  <div class="container">
    <h3 class="fw-bold text-primary text-center mb-3">PERTANYAAN</h3>
    <h2 class="fw-bold text-center mb-4">Tanya Jawab Singkat</h2>

    <div class="accordion" id="accordionPertanyaan">
        @foreach($faqItems as $index => $item)
          <div class="accordion-item">
            <h2 class="accordion-header" id="heading{{ $index }}">
              <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }} fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}">
                {{ $item->title }}
              </button>
            </h2>
            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-bs-parent="#accordionPertanyaan">
              <div class="accordion-body">
                {!! nl2br(e($item->content)) !!}
              </div>
            </div>
          </div>
        @endforeach
    </div>
  </div>
</section>
@endif
      <!-- Fitur Gmpas -->
@if(isset($lokasi))
<section class="py-5">
  <div class="container">
    <div class="row align-items-center">

        <!-- Kolom Teks -->
        <div class="col-md-5 mb-4 mb-md-0">
          <h3 class="fw-bold text-primary">{{ $lokasi->title ?? 'Lokasi Pesantren' }}</h3>
          <p class="mb-3">{{ $lokasi->subtitle }}</p>
          <p class="text-muted">{{ $lokasi->content }}</p>
          @if($lokasi->extra_1)
            <a href="{{ $lokasi->extra_1 }}" target="_blank" class="btn btn-primary">
              Buka di Google Maps
            </a>
          @endif
        </div>

        <!-- Kolom Maps Embed -->
        <div class="col-md-7">
          <div class="ratio ratio-16x9 shadow rounded">
            @if($lokasi->extra_2)
              @php
                $mapUrl = $lokasi->extra_2;
                // Jika input berupa tag iframe penuh, ambil URL di dalam atribut src
                if (preg_match('/src="([^"]+)"/', $mapUrl, $matches)) {
                    $mapUrl = $matches[1];
                }
              @endphp
              <iframe 
                src="{{ $mapUrl }}"
                style="border:0;" allowfullscreen="" loading="lazy">
              </iframe>
            @else
              <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="height: 100%;"><i class="fas fa-map-marked-alt fa-3x"></i></div>
            @endif
          </div>
        </div>

    </div>
  </div>
</section>
@endif
<!-- Pemanggilan Section Footer -->
  <div id="footer_section-placeholder"></div>

<!-- Load Google Maps API -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap"></script>

<script>
  // Simple function to close modal
  function closeModal() {
    const modalElement = document.getElementById('imageModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) {
      modal.hide();
    } else {
      // Force hide if no instance found
      modalElement.classList.remove('show');
      modalElement.style.display = 'none';
      modalElement.setAttribute('aria-hidden', 'true');
      modalElement.removeAttribute('aria-modal');
      document.body.classList.remove('modal-open');
      const backdrop = document.querySelector('.modal-backdrop');
      if (backdrop) {
        backdrop.remove();
      }
    }
  }

  // Function for gallery images
  function showImage(src, title, description) {
    document.getElementById("modalImage").src = src;
    document.getElementById("modalTitle").textContent = title;
    document.getElementById("modalDescription").textContent = description;
    
    // Close any existing modal first
    closeModal();
    
    // Show new modal
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
  }
  
  // Function for carousel images
  function showCarouselImage(src, title, description) {
    document.getElementById("modalImage").src = src;
    document.getElementById("modalTitle").textContent = title;
    document.getElementById("modalDescription").textContent = description;
    
    // Close any existing modal first
    closeModal();
    
    // Show new modal
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
  }
  
  // Keyboard support
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeModal();
    }
  });
  
  // Click outside to close
  document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeModal();
    }
  });
</script>

<!-- Memanggil Navigasi -->
<script>
  fetch('navbar.html?v=' + Date.now())
    .then(response => response.text())
    .then(data => {
      document.getElementById('navbar-placeholder').innerHTML = data;
    })
    .catch(error => console.log('Error loading navbar:', error));
</script>

<!-- Bootstrap JS Bundle (sudah include Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
@endsection
</html>