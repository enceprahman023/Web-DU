@extends('layouts.main')

@section('title', 'Ekstrakurikuler SMP-IT - Darul Ulum')

@section('content')

<section class="py-5 bg-light position-relative">
    <div class="container">
        <!-- Header -->
        <div class="text-center mb-5 pb-3">
            <h1 class="fw-bold text-primary display-5" style="letter-spacing: -1px;">Ekstrakurikuler SMP-IT</h1>
            <p class="text-muted mx-auto" style="max-width: 600px; font-size: 1.1rem;">Berbagai kegiatan pengembangan minat, bakat, kepemimpinan, dan kreativitas siswa SMP-IT Darul Ulum.</p>
            <div class="mx-auto mt-3" style="width: 75px; height: 4px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%); border-radius: 2px;"></div>
        </div>

        @if(isset($eskulItems) && $eskulItems->count() > 0)
            @foreach($eskulItems as $index => $item)
                <!-- Row eskul selang-seling -->
                <div class="row align-items-center mb-5 py-3 {{ $index % 2 !== 0 ? 'flex-md-row-reverse' : '' }}">
                    <!-- Kolom Gambar -->
                    <div class="col-md-6 mb-4 mb-md-0">
                        <div class="rounded-4 overflow-hidden shadow-sm border bg-white p-2 transition-transform-hover" style="border-radius: 20px;">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="img-fluid rounded-3 w-100" style="max-height: 360px; object-fit: cover; border-radius: 16px;">
                            @else
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="height: 300px; width: 100%; border-radius: 16px;">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- Kolom Teks -->
                    <div class="col-md-6 px-md-5">
                        <div class="pe-md-3">
                            <h2 class="fw-bold text-dark mb-4 position-relative d-inline-block pb-3" style="font-size: 2.1rem; letter-spacing: -0.5px; color: #003366 !important;">
                                {{ $item->title }}
                                <span class="position-absolute start-0 bottom-0" style="width: 70px; height: 4px; border-radius: 2px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%);"></span>
                            </h2>
                            <p class="text-muted" style="line-height: 1.8; text-align: justify; font-size: 1.05rem; white-space: pre-line;">
                                {{ $item->content }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-light w-100">
                <i class="fas fa-running fa-3x mb-3 text-black-50"></i>
                <h5>Ekstrakurikuler Belum Tersedia</h5>
                <p class="mb-0 text-muted">Data kegiatan ekstrakurikuler belum ditambahkan oleh administrator.</p>
            </div>
        @endif
    </div>
</section>

<!-- Custom css hover -->
<style>
    .transition-transform-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .transition-transform-hover:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.08) !important;
    }
</style>

@endsection
