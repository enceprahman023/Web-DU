@extends('layouts.main')

@section('title', 'Sarana & Prasarana - Darul Ulum')

@section('content')

<section class="sarana py-5">
  <div class="container">

    <h2 class="text-center mb-4 fw-bold">Sarana & Prasarana</h2>
    <p class="text-center mb-5 text-muted">
      Fasilitas yang menunjang kenyamanan, pendidikan, dan pembinaan santri di Darul Ulum Boarding School.
    </p>

    <div class="row g-4 justify-content-center">
      @if(isset($saranaItems) && $saranaItems->count() > 0)
        @foreach($saranaItems as $item)
          <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 transition-hover-card" style="border-radius: 12px; overflow: hidden; background: #ffffff; border-top: 4px solid var(--bs-primary, #0d6efd) !important;">
              @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 200px; object-fit: cover; border-bottom: 2px solid #eef2f3;">
              @else
                <div class="bg-light card-img-top d-flex align-items-center justify-content-center text-muted" style="height: 200px; border-bottom: 2px solid #eef2f3;">
                  <i class="fas fa-image fa-2x"></i>
                </div>
              @endif
              <div class="card-body text-center p-4">
                <h5 class="card-title fw-bold text-dark mb-2" style="font-size: 1.15rem; letter-spacing: 0.5px;">{{ $item->title }}</h5>
                <!-- Garis pembatas (divider) cantik -->
                <div class="mx-auto my-3" style="width: 40px; height: 3px; background-color: var(--bs-primary, #0d6efd); border-radius: 2px; opacity: 0.85;"></div>
                <p class="card-text text-muted small mb-0" style="line-height: 1.6;">{{ $item->content }}</p>
              </div>
            </div>
          </div>
        @endforeach
      @else
        <div class="col-12 text-center text-muted py-5 bg-white rounded shadow-sm border border-light">
          <i class="fas fa-cubes fa-3x mb-3 text-black-50"></i>
          <h5>Sarana & Prasarana Belum Tersedia</h5>
          <p class="mb-0">Data sarana dan prasarana belum ditambahkan oleh administrator.</p>
        </div>
      @endif
    </div>

  </div>
</section>

@endsection
