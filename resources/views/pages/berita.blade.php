@extends('layouts.main')

@section('title', 'Berita & Artikel')

@section('content')
<div class="min-vh-100 py-5" style="background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);">
    <div class="container">
        <!-- Header -->
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase" style="letter-spacing: 2px; font-size: 0.85rem;">Pondok Pesantren Darul Ulum</h6>
            <h1 class="fw-extrabold text-dark mt-2" style="font-size: 2.5rem; letter-spacing: -0.5px; font-weight: 800;">Berita & Pengumuman</h1>
            <p class="text-muted mx-auto" style="max-width: 600px;">Kumpulan informasi terbaru, kabar kegiatan, dan pengumuman resmi dari pesantren kami.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse($news as $item)
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 border-0 shadow-sm transition-hover-card" style="border-radius: 16px; overflow: hidden; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid #e2e8f0; background-color: #ffffff;">
                    <!-- Image Wrapper -->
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
                    <!-- Body Content -->
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark mb-2" style="line-height: 1.4; height: 50px; font-size: 1.1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ Str::limit($item->title, 60) }}
                        </h5>
                        <p class="card-text text-muted small flex-grow-1 mb-3" style="line-height: 1.6; height: 75px; color: #64748b !important; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ Str::limit(strip_tags($item->content), 120) }}
                        </p>
                        <div class="pt-3 border-top mt-auto">
                            <div class="mb-3 d-flex align-items-center gap-2">
                                <span class="small text-muted">
                                    <i class="fas fa-user me-1 text-primary"></i> {{ $item->user->name ?? 'Admin' }}
                                </span>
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
            <div class="col-12 text-center py-5 text-muted">
                <div class="py-5 bg-white rounded-3 shadow-sm border" style="border-radius: 16px;">
                    <i class="fas fa-newspaper fa-4x mb-3 text-black-50"></i>
                    <h5 class="fw-bold">Belum Ada Berita</h5>
                    <p class="mb-0 text-muted">Silakan kembali lagi nanti untuk informasi terbaru.</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(method_exists($news, 'hasPages') && $news->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $news->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<style>
  .transition-hover-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 32px rgba(59, 130, 246, 0.12) !important;
    border-color: rgba(59, 130, 246, 0.25) !important;
    background-color: #ffffff !important;
  }
  .transition-hover-card:hover .transition-zoom {
    transform: scale(1.04);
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
@endsection
