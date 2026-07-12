@extends('layouts.main')

@section('title', $news->title)

@section('content')
<div class="min-vh-100 py-5" style="background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Breadcrumbs / Back button -->
                <div class="mb-4">
                    <a href="{{ route('news.index') }}" class="btn btn-light shadow-sm rounded-pill px-4 py-2 text-secondary fw-semibold btn-back-modern d-inline-flex align-items-center gap-2">
                        <i class="fas fa-arrow-left text-primary transition-arrow"></i>
                        <span>Kembali ke Berita</span>
                    </a>
                </div>

                <!-- Main Card for Article Content -->
                <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 16px; background-color: #ffffff; border: 1px solid #e2e8f0;">
                    <!-- Article Header -->
                    <header class="mb-4">
                        <h1 class="fw-bold text-dark mb-3" style="line-height: 1.3; font-size: 2.2rem; letter-spacing: -0.5px; font-weight: 800;">{{ $news->title }}</h1>
                        <div class="d-flex align-items-center gap-3 text-muted small pb-3 border-bottom">
                            <span>
                                <i class="fas fa-calendar-alt text-primary me-1"></i> 
                                {{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->format('d F Y') : $news->created_at->format('d F Y') }}
                            </span>
                            <span>•</span>
                            <span>
                                <i class="fas fa-user text-primary me-1"></i> 
                                {{ $news->user->name ?? 'Admin' }}
                            </span>
                        </div>
                    </header>

                    <!-- Article Image -->
                    @if($news->image)
                    <div class="mb-4 text-center rounded-3 overflow-hidden shadow-sm border" style="max-height: 480px;">
                        <img src="{{ asset('storage/' . $news->image) }}" class="img-fluid w-100" alt="{{ $news->title }}" style="width: 100%; object-fit: cover;">
                    </div>
                    @endif

                    <!-- Article Content -->
                    <article class="text-dark" style="line-height: 1.8; text-align: justify; white-space: pre-wrap; font-size: 1.1rem; color: #334155 !important;">{{ $news->content }}</article>
                    
                    <!-- Bottom Back Link -->
                    <div class="mt-5 pt-4 border-top text-center">
                        <a href="{{ route('news.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 shadow-sm fw-semibold d-inline-flex align-items-center gap-2 btn-back-bottom">
                            <i class="fas fa-arrow-left transition-arrow-bottom"></i> <span>Kembali ke Daftar Berita</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Sleek Back Button Modern */
.btn-back-modern {
    background: #ffffff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid #e2e8f0 !important;
}

.btn-back-modern:hover {
    background: #f8fafc;
    color: var(--primary) !important;
    transform: translateX(-4px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1) !important;
}

.btn-back-modern .transition-arrow {
    transition: transform 0.3s ease;
}

.btn-back-modern:hover .transition-arrow {
    transform: translateX(-3px);
}

/* Bottom Back Button Modern */
.btn-back-bottom {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-back-bottom:hover {
    transform: translateX(-4px);
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.1) !important;
    background-color: #0d6efd;
    color: #ffffff !important;
}

.btn-back-bottom .transition-arrow-bottom {
    transition: transform 0.3s ease;
}

.btn-back-bottom:hover .transition-arrow-bottom {
    transform: translateX(-3px);
}
</style>
@endsection
