@extends('layouts.main')

@section('title', 'Visi & Misi')

@section('content')

    <!-- VISI & MISI PESANTREN -->
    <section class="visi-misi py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary">Visi & Misi</h2>
                <p class="text-muted">Membangun generasi Islami yang unggul, berakhlak mulia, dan mandiri</p>
            </div>

            <div class="row align-items-center mb-5">
                <!-- Visi: Logo & Teks (Sebelah Kiri) -->
                <div class="col-md-6 mb-4 mb-md-0">
                    <div class="card-vision h-100 d-flex flex-column justify-content-center">
                        <h3 class="fw-bold text-center mb-3">Visi</h3>

                        @if(isset($visi))
                            <p class="text-center fst-italic">
                                {{ $visi->title }}
                            </p>
                            @if($visi->content)
                                <p class="text-center text-muted small mt-2">
                                    {{ $visi->content }}
                                </p>
                            @endif
                            <div class="text-center mt-3">
                                <img src="{{ $visi->image ? asset('storage/' . $visi->image) : asset('assets/img/logo_pesantren.png') }}"
                                     alt="Logo Visi"
                                     class="img-fluid illustration-vision" style="max-height: 200px; object-fit: contain;">
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-eye-slash fa-2x mb-2 text-black-50"></i>
                                <p class="mb-0">Visi belum ditambahkan oleh admin.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Visi: List Point (Sebelah Kanan) -->
                <div class="col-md-6">
                    <div class="row g-3">
                        @if(isset($visiPoints) && $visiPoints->count() > 0)
                            @foreach($visiPoints as $item)
                                <div class="col-12">
                                    <div class="card-mission">
                                        <p><i class="fas fa-check-circle text-primary me-2"></i>
                                            {{ $item->title }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center text-muted py-5 bg-white rounded shadow-sm border border-light">
                                <i class="fas fa-list fa-2x mb-2 text-black-50"></i>
                                <p class="mb-0">Poin Visi belum ditambahkan oleh admin.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <hr class="my-5">

            <div class="row align-items-center flex-column-reverse flex-md-row">
                <!-- Misi: List Point (Sebelah Kiri) -->
                <div class="col-md-6">
                    <div class="row g-3">
                        @if(isset($misi) && $misi->count() > 0)
                            @foreach($misi as $item)
                                <div class="col-12">
                                    <div class="card-mission">
                                        <p><i class="fas fa-check-circle text-primary me-2"></i>
                                            {{ $item->title }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center text-muted py-5 bg-white rounded shadow-sm border border-light">
                                <i class="fas fa-list fa-2x mb-2 text-black-50"></i>
                                <p class="mb-0">Misi belum ditambahkan oleh admin.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Misi: Logo & Teks (Sebelah Kanan) -->
                <div class="col-md-6 mb-4 mb-md-0">
                    <div class="card-vision h-100 d-flex flex-column justify-content-center">
                        <h3 class="fw-bold text-center mb-3">Misi</h3>

                        @if(isset($misiHeader))
                            <p class="text-center fst-italic">
                                {{ $misiHeader->title }}
                            </p>
                            @if($misiHeader->content)
                                <p class="text-center text-muted small mt-2">
                                    {{ $misiHeader->content }}
                                </p>
                            @endif
                            <div class="text-center mt-3">
                                <img src="{{ $misiHeader->image ? asset('storage/' . $misiHeader->image) : asset('assets/img/logo_pesantren.png') }}"
                                     alt="Logo Misi"
                                     class="img-fluid illustration-vision" style="max-height: 200px; object-fit: contain;">
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-eye-slash fa-2x mb-2 text-black-50"></i>
                                <p class="mb-0">Misi Header belum ditambahkan oleh admin.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection
