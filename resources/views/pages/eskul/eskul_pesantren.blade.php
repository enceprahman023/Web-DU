@extends('layouts.main')

{{-- Mengatur judul halaman --}}
@section('title', 'Ekstrakurikuler Pesantren - Darul Ulum')

{{-- Bagian konten utama --}}
@section('content')

<h1 class="judul-eskul-pesantren">Ekstrakurikuler Pesantren</h1>

@if(isset($eskulItems) && $eskulItems->count() > 0)
    @foreach($eskulItems as $index => $item)
        <section class="ekskul-pesantren my-5 py-3">
            <div class="ekskul-container d-md-flex align-items-center gap-5">
                {{-- Tampilkan gambar di sebelah kiri untuk indeks genap --}}
                @if($loop->index % 2 === 0)
                    <div class="ekskul-image flex-fill w-100 mb-4 mb-md-0">
                        <div class="rounded-4 overflow-hidden shadow-sm border bg-white p-2 transition-transform-hover" style="border-radius: 20px;">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="img-fluid rounded-3 w-100" style="max-height: 380px; object-fit: cover; border-radius: 16px;">
                            @else
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="height: 300px; width: 100%; border-radius: 16px;">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Teks deskripsi --}}
                <div class="ekskul-text flex-fill w-100">
                    <h2 class="fw-bold text-dark mb-3" style="font-size: 2.1rem; letter-spacing: -0.5px; color: #003366 !important;">{{ $item->title }}</h2>
                    <p class="text-muted" style="line-height: 1.9; text-align: justify; font-size: 1.05rem; white-space: pre-line;">
                        {{ $item->content }}
                    </p>
                </div>

                {{-- Tampilkan gambar di sebelah kanan untuk indeks ganjil --}}
                @if($loop->index % 2 !== 0)
                    <div class="ekskul-image flex-fill w-100 mt-4 mt-md-0">
                        <div class="rounded-4 overflow-hidden shadow-sm border bg-white p-2 transition-transform-hover" style="border-radius: 20px;">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="img-fluid rounded-3 w-100" style="max-height: 380px; object-fit: cover; border-radius: 16px;">
                            @else
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="height: 300px; width: 100%; border-radius: 16px;">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endforeach
@else
    <div class="col-12 text-center text-muted py-5 bg-white rounded shadow-sm border border-light" style="max-width: 1200px; margin: 0 auto 50px; padding: 0 20px;">
        <i class="fas fa-running fa-3x mb-3 text-black-50"></i>
        <h5>Ekstrakurikuler Belum Tersedia</h5>
        <p class="mb-0">Data kegiatan ekstrakurikuler belum ditambahkan oleh administrator.</p>
    </div>
@endif

<style>
    /* Styling Header */
    .judul-eskul-pesantren {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 800;
        color: #003366; /* Biru tua premium */
        margin: 50px 0 40px;
        position: relative;
    }

    .judul-eskul-pesantren::after {
        content: '';
        display: block;
        width: 75px;
        height: 4px;
        background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%);
        margin: 15px auto 0;
        border-radius: 2px;
    }

    /* Container & Section */
    .ekskul-pesantren {
        max-width: 1200px;
        margin: 0 auto 60px;
        padding: 0 20px;
    }

    .transition-transform-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .transition-transform-hover:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.08) !important;
    }
</style>

@endsection