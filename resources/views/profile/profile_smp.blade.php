@extends('layouts.main')

{{-- Mengatur judul halaman --}}
@section('title', 'Profil Sekolah - SMPIT Darul Ulum')

{{-- Bagian konten utama --}}
@section('content')

{{-- Hero Section --}}
<section class="hero d-flex align-items-center justify-content-center text-center text-white" style="background: linear-gradient(135deg, #003366 0%, #0056b3 100%);">
    @if(isset($hero) && $hero->image)
        <img src="{{ asset('storage/' . $hero->image) }}" alt="Foto Sekolah" class="hero-img position-absolute w-100 h-100" style="object-fit: cover; top: 0; left: 0; opacity: 0.6;">
    @endif
    <div class="position-relative" style="z-index: 2;">
        <h1 class="fw-bold text-uppercase text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">
            {{ isset($hero) && $hero->title ? $hero->title : 'SMPIT Darul Ulum' }}
        </h1>
        <p class="lead text-white-50" style="text-shadow: 1px 1px 3px rgba(0,0,0,0.6);">
            {{ isset($hero) && $hero->subtitle ? $hero->subtitle : '“Berkarakter, Berprestasi, dan Berbudaya”' }}
        </p>
    </div>
</section>

{{-- Visi & Misi --}}
<section class="visi-misi py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark display-6 position-relative d-inline-block pb-3" style="color: #003366 !important;">
                Visi & Misi
                <span class="position-absolute start-50 translate-middle-x bottom-0" style="width: 70px; height: 4px; border-radius: 2px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%);"></span>
            </h2>
        </div>
        <div class="row justify-content-center g-4">
            <div class="col-md-5">
                <div class="card p-4 shadow-sm h-100 border-0 transition-hover-card" style="border-radius: 16px;">
                    <h5 class="fw-bold mb-3" style="color: #003366 !important;"><i class="fas fa-compass me-2" style="color: #0d6efd !important;"></i> Visi</h5>
                    <ul class="list-unstyled mb-0">
                        @if(isset($visi) && $visi->title)
                            @foreach(explode('|', $visi->title) as $visiItem)
                                @if(trim($visiItem) !== '')
                                    <li class="d-flex align-items-start mb-3">
                                        <i class="fas fa-check-circle text-success me-2 mt-1" style="font-size: 1.15rem;"></i>
                                        <span class="text-secondary" style="line-height: 1.8; text-align: justify; font-size: 1.05rem;">{{ trim($visiItem) }}</span>
                                    </li>
                                @endif
                            @endforeach
                        @else
                            <li class="text-muted small">Visi belum diisi oleh admin.</li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card p-4 shadow-sm h-100 border-0 transition-hover-card" style="border-radius: 16px;">
                    <h5 class="fw-bold mb-3" style="color: #003366 !important;"><i class="fas fa-rocket me-2" style="color: #6610f2 !important;"></i> Misi</h5>
                    <ul class="list-unstyled mb-0">
                        @if(isset($misi) && $misi->count() > 0)
                            @foreach($misi as $item)
                                <li class="d-flex align-items-start mb-3">
                                    <i class="fas fa-check-circle text-success me-2 mt-1" style="font-size: 1.15rem;"></i>
                                    <span class="text-secondary" style="line-height: 1.8; text-align: justify; font-size: 1.05rem;">{{ $item->title }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="text-muted small">Misi belum diisi oleh admin.</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Profil Singkat --}}
<section class="profil-sekolah py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <h2 class="fw-bold text-dark mb-4 position-relative d-inline-block pb-3" style="color: #003366 !important;">
                    {{ isset($profile) && $profile->title ? $profile->title : 'Profil Singkat Sekolah' }}
                    <span class="position-absolute start-0 bottom-0" style="width: 70px; height: 4px; border-radius: 2px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%);"></span>
                </h2>
                <p class="{{ isset($profile) && $profile->content ? 'text-secondary' : 'text-muted fst-italic' }}" style="line-height: 1.9; text-align: justify; font-size: 1.05rem;">
                    {{ isset($profile) && $profile->content ? $profile->content : 'Deskripsi profil singkat belum diisi oleh admin.' }}
                </p>
            </div>
            <div class="col-md-6 text-center">
                @if(isset($profile) && $profile->image)
                    <img src="{{ asset('storage/' . $profile->image) }}" class="img-fluid rounded-4 shadow-sm w-100" alt="Kegiatan Sekolah" style="max-height: 350px; object-fit: cover;">
                @else
                    <div class="bg-secondary-subtle rounded-4 d-flex flex-column align-items-center justify-content-center text-muted border shadow-sm p-4" style="min-height: 250px;">
                        <i class="fas fa-image fa-3x mb-2 text-black-50"></i>
                        <span class="small">Foto profil sekolah belum diunggah</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Kepala Sekolah --}}
<section class="kepala-sekolah py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark display-6 position-relative d-inline-block pb-3" style="color: #003366 !important;">
                Kepala Sekolah
                <span class="position-absolute start-50 translate-middle-x bottom-0" style="width: 70px; height: 4px; border-radius: 2px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%);"></span>
            </h2>
        </div>
        <div class="row align-items-center justify-content-center g-4">
            {{-- Kiri: Foto + Nama --}}
            <div class="col-md-4 text-center">
                <div class="card border-0 shadow-sm p-4 d-flex flex-column align-items-center transition-hover-card" style="border-radius: 16px; background: #ffffff;">
                    @if(isset($kepsek) && $kepsek->image)
                        <img src="{{ asset('storage/' . $kepsek->image) }}" alt="Kepala Sekolah" class="foto-kepsek mb-3 shadow-sm border border-light" style="width: 180px; height: 220px; object-fit: cover; border-radius: 12px;">
                    @else
                        <div class="bg-secondary-subtle d-flex flex-column align-items-center justify-content-center text-muted mb-3 border" style="width: 180px; height: 220px; border-radius: 12px;">
                            <i class="fas fa-user-tie fa-4x mb-2 text-black-50"></i>
                            <span class="small px-2 text-center">Foto Kepala Sekolah belum diunggah</span>
                        </div>
                    @endif
                    <h5 class="fw-bold mb-1" style="color: #003366 !important;">
                        {{ isset($kepsek) && $kepsek->title ? $kepsek->title : 'Nama Kepala Sekolah' }}
                    </h5>
                    <p class="text-muted mb-0 small fw-medium">
                        {{ isset($kepsek) && $kepsek->subtitle ? $kepsek->subtitle : 'Kepala Sekolah' }}
                    </p>
                </div>
            </div>

            {{-- Kanan: Visi & Misi Kepala Sekolah --}}
            <div class="col-md-7 mt-4 mt-md-0">
                <div class="card border-0 shadow-sm p-4 transition-hover-card" style="border-radius: 16px; background: #ffffff;">
                    <h5 class="fw-bold mb-3" style="color: #003366 !important;"><i class="fas fa-compass me-2" style="color: #0d6efd !important;"></i> Visi Kepala Sekolah</h5>
                    <ul class="list-unstyled mb-3">
                        @if(isset($kepsek) && $kepsek->extra_1)
                            @foreach(explode('|', $kepsek->extra_1) as $visiItem)
                                @if(trim($visiItem) !== '')
                                    <li class="d-flex align-items-start mb-2">
                                        <i class="fas fa-check text-success me-2 mt-1"></i>
                                        <span class="text-secondary" style="line-height: 1.7; font-size: 1.05rem;">{{ trim($visiItem) }}</span>
                                    </li>
                                @endif
                            @endforeach
                        @else
                            <li class="text-muted fst-italic small">Visi kepala sekolah belum diisi oleh admin.</li>
                        @endif
                    </ul>
                    
                    <h5 class="fw-bold mt-2 mb-3" style="color: #003366 !important;"><i class="fas fa-rocket me-2" style="color: #6610f2 !important;"></i> Misi Kepala Sekolah</h5>
                    <ul class="list-unstyled mb-0">
                        @if(isset($kepsek) && $kepsek->extra_2)
                            @foreach(explode('|', $kepsek->extra_2) as $misiItem)
                                @if(trim($misiItem) !== '')
                                    <li class="d-flex align-items-start mb-2">
                                        <i class="fas fa-check text-success me-2 mt-1"></i>
                                        <span class="text-secondary" style="line-height: 1.7; font-size: 1.05rem;">{{ trim($misiItem) }}</span>
                                    </li>
                                @endif
                            @endforeach
                        @else
                            <li class="text-muted fst-italic small">Misi kepala sekolah belum diisi oleh admin.</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .transition-hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .transition-hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.08) !important;
    }
    .foto-kepsek {
        width: 180px;
        height: 220px;
        object-fit: cover;
        border-radius: 12px;
        transition: transform 0.3s ease;
    }
    .foto-kepsek:hover {
        transform: scale(1.03);
    }
</style>

@endsection