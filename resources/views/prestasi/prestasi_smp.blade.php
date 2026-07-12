@extends('layouts.main')

@section('title', 'Prestasi Sekolah')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

<section class="prestasi py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark display-6 position-relative d-inline-block pb-3" style="color: #003366 !important;">
                Prestasi Sekolah
                <span class="position-absolute start-50 translate-middle-x bottom-0" style="width: 70px; height: 4px; border-radius: 2px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%);"></span>
            </h2>
        </div>

        <div class="row g-4 justify-content-center">
            @if(isset($prestasiItems) && $prestasiItems->count() > 0)
                @foreach($prestasiItems as $item)
                    <div class="col-md-4">
                        <div class="prestasi-card h-100 border-0 shadow-sm transition-hover-card" style="overflow: hidden; border-radius: 16px; background: #ffffff;">
                            <div class="prestasi-img" style="height: 220px; overflow: hidden;">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="prestasi-img-clickable" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 100%;"><i class="fas fa-trophy fa-3x"></i></div>
                                @endif
                            </div>
                            <div class="prestasi-content p-4">
                                <h5 class="fw-bold mb-2" style="color: #003366 !important;">{{ $item->title }}</h5>
                                <p class="text-secondary mb-0" style="line-height: 1.6; font-size: 0.95rem;">
                                    {{ $item->content }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center text-muted py-5 bg-white rounded-4 shadow-sm border border-light w-100" style="max-width: 800px;">
                    <i class="fas fa-trophy fa-3x mb-3 text-black-50"></i>
                    <h5>Prestasi Belum Tersedia</h5>
                    <p class="mb-0">Data prestasi belum ditambahkan oleh administrator.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Modal Zoom Foto -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-header border-0 p-0 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 shadow-none" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1055; filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.8));"></button>
            </div>
            <div class="modal-body p-0 text-center">
                <img id="modalImage" src="" alt="Prestasi Detail" class="img-fluid rounded-4 shadow-lg border border-light" style="max-height: 80vh; object-fit: contain; background: #000;">
                <h5 id="modalTitle" class="text-white mt-3 fw-bold px-3 py-2 rounded-pill d-inline-block" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.8); background: rgba(0,0,0,0.6);"></h5>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .transition-hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.08) !important;
    }
    .prestasi-img-clickable {
        cursor: pointer;
        transition: transform 0.3s ease, filter 0.3s ease;
    }
    .prestasi-img-clickable:hover {
        transform: scale(1.05);
        filter: brightness(0.9);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageModalEl = document.getElementById('imageModal');
        if (imageModalEl) {
            const imageModal = new bootstrap.Modal(imageModalEl);
            const modalImage = document.getElementById('modalImage');
            const modalTitle = document.getElementById('modalTitle');

            document.querySelectorAll('.prestasi-img-clickable').forEach(img => {
                img.addEventListener('click', function () {
                    modalImage.src = this.getAttribute('src');
                    modalTitle.textContent = this.getAttribute('alt');
                    imageModal.show();
                });
            });
        }
    });
</script>

@endsection
