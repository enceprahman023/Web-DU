@extends('layouts.main')

@section('title', 'Sejarah Pesantren')

@section('content')

<section class="sejarah py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary">Sejarah Pesantren</h2>
      <p class="text-muted">Perjalanan panjang membangun generasi berilmu dan berakhlak mulia</p>
    </div>

    @if(isset($sejarahSections) && $sejarahSections->count() > 0)
      @foreach($sejarahSections as $index => $section)
        <div class="row align-items-center mb-5 {{ $index % 2 !== 0 ? 'flex-md-row-reverse' : '' }} fade-up">
          <div class="col-md-6">
            @if($section->image)
              <img src="{{ asset('storage/' . $section->image) }}" 
                   alt="{{ $section->title }}" 
                   class="img-fluid rounded shadow-lg w-100" style="max-height: 380px; object-fit: cover;">
            @else
              <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border shadow-sm" style="height: 300px; width: 100%;">
                <i class="fas fa-image fa-3x"></i>
              </div>
            @endif
          </div>
          <div class="col-md-6">
            <h3 class="fw-bold">{{ $section->title }}</h3>
            <p class="text-muted" style="text-align: justify; white-space: pre-line;">
              {{ $section->content }}
            </p>
          </div>
        </div>
      @endforeach
    @else
      <div class="col-12 text-center text-muted py-5 bg-white rounded shadow-sm border border-light">
        <i class="fas fa-history fa-3x mb-3 text-black-50"></i>
        <h5>Sejarah Belum Tersedia</h5>
        <p class="mb-0">Konten sejarah belum ditambahkan oleh administrator.</p>
      </div>
    @endif

  </div>
</section>

{{-- Script animasi muncul --}}
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const elements = document.querySelectorAll(".fade-up");
    function checkScroll() {
      elements.forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
          el.classList.add("appear");
        }
      });
    }
    window.addEventListener("scroll", checkScroll);
    checkScroll();
  });
</script>

@endsection
