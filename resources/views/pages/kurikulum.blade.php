@extends('layouts.main')

@section('title', $title . ' - Darul Ulum')

@section('content')

<section class="py-5" style="background-color: #f8fafc;">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="fw-bold text-dark mb-3">{{ $title }}</h2>
      <div class="mx-auto" style="width: 80px; height: 4px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%); border-radius: 2px;"></div>
      <p class="text-muted mt-3 max-width-600 mx-auto">
        {{ $sub }}
      </p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        @if(isset($kurikulumItems) && $kurikulumItems->count() > 0)
          @foreach($kurikulumItems as $item)
            <div class="mb-5 p-4 bg-white rounded-4 shadow-sm border border-light">
              <h3 class="fw-bold text-dark mb-3" style="font-size: 1.4rem; letter-spacing: -0.5px;">
                {{ $item->title }}
              </h3>
              <div class="mb-4" style="width: 50px; height: 3px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%); border-radius: 2px;"></div>
              
              @php
                // Pecah isi berdasarkan baris baru
                $points = array_filter(array_map('trim', explode("\n", $item->content)));
                $listType = $item->extra_1 === 'number' ? 'ol' : 'ul';
              @endphp

              @if(count($points) > 0)
                <{{ $listType }} class="ps-3 text-secondary" style="font-size: 1.05rem; line-height: 1.8;">
                  @foreach($points as $point)
                    <li class="mb-2" style="text-align: justify;">{{ $point }}</li>
                  @endforeach
                </{{ $listType }}>
              @else
                <p class="text-muted italic">Poin kurikulum belum ditambahkan.</p>
              @endif
            </div>
          @endforeach
        @else
          <div class="text-center text-muted py-5 bg-white rounded-4 shadow-sm border border-light">
            <i class="fas fa-book-open fa-3x mb-3 text-black-50"></i>
            <h5>Kurikulum Belum Tersedia</h5>
            <p class="mb-0">Kurikulum pembelajaran belum ditambahkan oleh administrator.</p>
          </div>
        @endif
      </div>
    </div>

  </div>
</section>

@endsection
