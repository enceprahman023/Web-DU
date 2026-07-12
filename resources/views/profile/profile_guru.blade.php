@extends('layouts.main')

{{-- Mengatur judul halaman --}}
@section('title', 'Profil Guru - Darul Ulum')

{{-- Bagian konten utama --}}
@section('content')

<div class="container py-5">
    <h2 class="text-center mb-4 fw-bold text-dark">Profil Guru Pesantren</h2>

    <div class="row justify-content-center">
        @if(isset($gurus) && $gurus->count() > 0)
            @foreach($gurus as $guru)
                {{-- Guru Card --}}
                <div class="col-md-3 mb-4">
                    <div class="card text-center guru-card shadow border-0" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
                        @if($guru->image)
                            <img src="{{ asset('storage/' . $guru->image) }}" class="card-img-top" alt="{{ $guru->title }}" style="height: 250px; object-fit: cover;">
                        @else
                            <div class="bg-light card-img-top d-flex align-items-center justify-content-center text-muted" style="height: 250px;">
                                <i class="fas fa-user-tie fa-3x"></i>
                            </div>
                        @endif
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-dark mb-1">{{ $guru->title }}</h5>
                            <p class="text-muted small mb-3">{{ $guru->subtitle }}</p>
                            <button class="btn btn-primary rounded-pill px-3 py-1 btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#guruModal{{ $guru->id }}">Lihat Profil</button>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center text-muted py-5 bg-white rounded shadow-sm border border-light w-100">
                <i class="fas fa-user-friends fa-3x mb-3 text-black-50"></i>
                <h5>Profil Guru Belum Tersedia</h5>
                <p class="mb-0">Data profil guru belum ditambahkan oleh administrator.</p>
            </div>
        @endif
    </div>
</div>

@if(isset($gurus) && $gurus->count() > 0)
    @foreach($gurus as $guru)
        {{-- Guru Modal --}}
        <div class="modal fade" id="guruModal{{ $guru->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content card-modal shadow-lg" style="border-radius: 16px; overflow: hidden; border: 0;">
                    <div class="card border-0">
                        <div class="card-header bg-light border-0 text-center position-relative py-3">
                            <h5 class="modal-title fw-semibold text-dark">Profil Lengkap - {{ $guru->title }}</h5>
                            <button type="button" class="btn-close position-absolute end-0 top-50 translate-middle-y me-3" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-5 text-center mb-3 mb-md-0">
                                    @if($guru->image)
                                        <img src="{{ asset('storage/' . $guru->image) }}" alt="Foto Guru" class="profil-foto img-fluid rounded border shadow-sm" style="max-height: 280px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border shadow-sm" style="height: 250px; width: 100%;">
                                            <i class="fas fa-user-tie fa-4x"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-7 text-start">
                                    <table class="table-biodata w-100">
                                        <tr><th style="width: 120px; font-weight: 600; padding: 6px 0;">Nama :</th><td class="text-secondary" style="padding: 6px 0;">{{ $guru->title }}</td></tr>
                                        <tr><th style="font-weight: 600; padding: 6px 0;">Jabatan :</th><td class="text-secondary" style="padding: 6px 0;">{{ $guru->subtitle }}</td></tr>
                                        <tr><th style="font-weight: 600; padding: 6px 0;">NIP :</th><td class="text-secondary" style="padding: 6px 0;">{{ $guru->extra_2 ?? '-' }}</td></tr>
                                        <tr><th style="font-weight: 600; padding: 6px 0;">Email :</th><td class="text-secondary" style="padding: 6px 0;">{{ $guru->extra_1 ?? '-' }}</td></tr>
                                        <tr><th style="font-weight: 600; padding: 6px 0; vertical-align: top;">Tentang :</th><td class="text-secondary" style="padding: 6px 0; text-align: justify;">{{ $guru->content ?? '-' }}</td></tr>
                                    </table>
                                    <button type="button" class="btn btn-secondary rounded-pill px-4 mt-4" data-bs-dismiss="modal">Kembali</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif

@endsection

{{-- Bagian Script Tambahan (Opsional) --}}
{{-- Biasanya, Bootstrap JS dipanggil di layouts/main.blade.php. --}}
{{-- Jika tidak, Anda bisa menambahkannya di sini, tapi @extends sudah meng-handle-nya. --}}

{{-- @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endpush --}}