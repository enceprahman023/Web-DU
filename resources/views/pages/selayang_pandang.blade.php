@extends('layouts.main')

@section('title', 'Selayang Pandang - Darul Ulum')

@section('content')

<section class="py-5" style="background-color: #f8fafc;">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="fw-bold text-dark mb-3">Selayang Pandang</h2>
      <div class="mx-auto" style="width: 80px; height: 4px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%); border-radius: 2px;"></div>
      <p class="text-muted mt-3 max-width-600 mx-auto">
        Selayang pandang mengenai sejarah, profil, dan perkembangan Pondok Pesantren Darul Ulum.
      </p>
    </div>

    <div class="selayang-content">
      @if(isset($selayangItems) && $selayangItems->count() > 0)
        @foreach($selayangItems as $index => $item)
          <div class="row align-items-center py-4 mb-5 {{ $index % 2 !== 0 ? 'flex-md-row-reverse' : '' }}">
            
            <!-- Teks -->
            <div class="col-md-6 {{ $index % 2 !== 0 ? 'ps-md-5' : 'pe-md-5' }} mb-4 mb-md-0">
              <h3 class="fw-bold text-dark mb-3" style="font-size: 1.8rem; letter-spacing: -0.5px;">
                {{ $item->title }}
              </h3>
              <div class="text-secondary" style="line-height: 1.8; font-size: 1.05rem; text-align: justify; white-space: pre-line;">
                {{ $item->content }}
              </div>
            </div>

            <!-- Foto -->
            <div class="col-md-6 text-center">
              @if($item->image)
                <div class="position-relative d-inline-block rounded-4 overflow-hidden shadow-lg" style="transition: transform 0.3s ease; max-width: 100%;">
                  <img src="{{ asset('storage/' . $item->image) }}" class="img-fluid rounded-4" alt="{{ $item->title }}" style="max-height: 380px; width: 100%; object-fit: cover; transition: transform 0.5s ease;">
                </div>
              @else
                <div class="bg-light rounded-4 d-flex align-items-center justify-content-center text-muted border shadow-sm mx-auto" style="height: 300px; max-width: 450px; width: 100%;">
                  <i class="fas fa-image fa-3x"></i>
                </div>
              @endif
            </div>

          </div>
        @endforeach
      @else
        <div class="text-center text-muted py-5 bg-white rounded-4 shadow-sm border border-light">
          <i class="fas fa-newspaper fa-3x mb-3 text-black-50"></i>
          <h5>Selayang Pandang Belum Tersedia</h5>
          <p class="mb-0">Informasi selayang pandang belum ditambahkan oleh administrator.</p>
        </div>
      @endif
    </div>

  </div>
</section>

<!-- CSS Kustom untuk Efek Hover Premium -->
<style>
  .selayang-content .row .position-relative:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
  }
  .selayang-content .row .position-relative:hover img {
    transform: scale(1.03);
  }
</style>

@endsection
