@extends('layouts.user')

@section('content')

{{-- Alert Sukses / Error jika ada --}}
@if(session('success'))
    <div class="alert-dashboard alert-dashboard-success">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="alert-dashboard alert-dashboard-danger">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

<div class="dashboard-header">
    <h1>Dashboard Calon Siswa</h1>
    <p>Pantau status pendaftaran dan kelengkapan dokumen Anda di sini.</p>
</div>

<!-- Welcome Card -->
<div class="welcome-card">
    <div class="welcome-text">
        <h2>Selamat Datang, {{ $user->name }}!</h2>
        <p>Anda terdaftar sebagai calon santri baru untuk tingkatan <strong>{{ strtoupper($user->tingkatan) }}</strong> dengan jenis pendaftaran <strong>{{ ucfirst($user->jenis_pendaftaran) }}</strong>.</p>
    </div>
    <div class="welcome-badge">
        ID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}
    </div>
</div>

<div class="dashboard-cards">

    <!-- Card 1: Status Pendaftaran -->
    <div class="card-dashboard">
        <h3><i class="fas fa-user-check"></i> Status Pendaftaran</h3>
        <p class="status">
            @if($user->status_pendaftaran == 'Belum Diverifikasi')
                <span class="status-badge badge-pending">Belum Diverifikasi</span>
            @elseif($user->status_pendaftaran == 'Diverifikasi')
                <span class="status-badge badge-success">Diverifikasi / Lolos</span>
            @else
                <span class="status-badge badge-danger">{{ $user->status_pendaftaran }}</span>
            @endif
        </p>
        <p class="desc">Akun Anda sedang dalam antrean verifikasi data oleh panitia.</p>
    </div>

    <!-- Card 2: Kelengkapan Berkas -->
    <div class="card-dashboard">
        <h3><i class="fas fa-file-alt"></i> Kelengkapan Berkas</h3>
        <p class="status">
            @if($isFilesComplete)
                <span class="status-badge badge-success">Lengkap</span>
            @else
                <span class="status-badge badge-pending">Belum Lengkap</span>
            @endif
        </p>
        <p class="desc">Unggah scan KK, Akta Kelahiran, Ijazah, dan Pas Foto untuk melanjutkan.</p>
    </div>

    <!-- Card 3: Status Pembayaran -->
    <div class="card-dashboard">
        <h3><i class="fas fa-money-bill-wave"></i> Status Pembayaran</h3>
        <p class="status">
            @if($user->status_pembayaran == 'Belum Dibayar')
                <span class="status-badge badge-danger">Belum Dibayar</span>
            @elseif($user->status_pembayaran == 'Menunggu Verifikasi')
                <span class="status-badge badge-pending">Menunggu Verifikasi</span>
            @elseif($user->status_pembayaran == 'Lunas')
                <span class="status-badge badge-success">Lunas / Terverifikasi</span>
            @else
                <span class="status-badge badge-danger">{{ $user->status_pembayaran }}</span>
            @endif
        </p>
        <p class="desc">Biaya pendaftaran sebesar {{ $user->tingkatan === 'ma' ? 'Rp 200.000' : 'Rp 150.000' }}.</p>
    </div>

</div>

<!-- Panduan Langkah Pendaftaran -->
<div class="form-card">
    <h3 class="mb-4"><i class="fas fa-tasks text-success me-2"></i>Langkah-Langkah Pendaftaran Selanjutnya</h3>
    
    <div class="list-group list-group-flush">
        
        <!-- Langkah 1 -->
        <div class="d-flex align-items-start gap-3 py-3 border-bottom">
            <div class="rounded-circle {{ $isProfileComplete ? 'bg-success text-white' : 'bg-primary text-white' }} d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; flex-shrink: 0; font-weight: 700;">
                @if($isProfileComplete) <i class="fas fa-check"></i> @else 1 @endif
            </div>
            <div>
                <h5 class="mb-1 {{ $isProfileComplete ? 'text-decoration-line-through text-muted' : '' }}">Lengkapi Formulir Data Diri</h5>
                <p class="text-muted mb-2 small">Lengkapi data pribadi, nama orang tua, alamat, dan asal sekolah pada menu formulir.</p>
                @if(!$isProfileComplete)
                    <a href="{{ route('user.formulir') }}" class="btn btn-sm btn-primary-modern py-1 px-3" style="font-size: 0.85rem;">Isi Formulir <i class="fas fa-arrow-right ms-1"></i></a>
                @else
                    <span class="text-success fw-bold small"><i class="fas fa-check-circle"></i> Selesai diisi</span>
                @endif
            </div>
        </div>

        <!-- Langkah 2 -->
        <div class="d-flex align-items-start gap-3 py-3 border-bottom">
            <div class="rounded-circle {{ $isFilesComplete ? 'bg-success text-white' : 'bg-primary text-white' }} d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; flex-shrink: 0; font-weight: 700;">
                @if($isFilesComplete) <i class="fas fa-check"></i> @else 2 @endif
            </div>
            <div>
                <h5 class="mb-1 {{ $isFilesComplete ? 'text-decoration-line-through text-muted' : '' }}">Upload Berkas Persyaratan</h5>
                <p class="text-muted mb-2 small">Unggah dokumen persyaratan administrasi seperti Kartu Keluarga, Akta Kelahiran, Ijazah, dan Pas Foto.</p>
                @if(!$isFilesComplete)
                    <a href="{{ route('user.upload') }}" class="btn btn-sm btn-primary-modern py-1 px-3" style="font-size: 0.85rem;">Upload Berkas <i class="fas fa-arrow-right ms-1"></i></a>
                @else
                    <span class="text-success fw-bold small"><i class="fas fa-check-circle"></i> Berkas lengkap</span>
                @endif
            </div>
        </div>

        <!-- Langkah 3 -->
        <div class="d-flex align-items-start gap-3 py-3 border-bottom">
            <div class="rounded-circle {{ $user->status_pembayaran !== 'Belum Dibayar' ? 'bg-success text-white' : 'bg-primary text-white' }} d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; flex-shrink: 0; font-weight: 700;">
                @if($user->status_pembayaran !== 'Belum Dibayar') <i class="fas fa-check"></i> @else 3 @endif
            </div>
            <div>
                <h5 class="mb-1 {{ $user->status_pembayaran !== 'Belum Dibayar' ? 'text-decoration-line-through text-muted' : '' }}">Pembayaran Biaya Pendaftaran</h5>
                <p class="text-muted mb-2 small">Lakukan transfer ke rekening resmi pondok pesantren dan unggah foto bukti pembayarannya.</p>
                @if($user->status_pembayaran == 'Belum Dibayar')
                    <a href="{{ route('user.pembayaran') }}" class="btn btn-sm btn-primary-modern py-1 px-3" style="font-size: 0.85rem;">Unggah Bukti Transfer <i class="fas fa-arrow-right ms-1"></i></a>
                @elseif($user->status_pembayaran == 'Menunggu Verifikasi')
                    <span class="text-warning fw-bold small"><i class="fas fa-clock"></i> Bukti bayar terunggah, menunggu verifikasi panitia</span>
                @else
                    <span class="text-success fw-bold small"><i class="fas fa-check-circle"></i> Pembayaran lunas</span>
                @endif
            </div>
        </div>

        <!-- Langkah 4 -->
        <div class="d-flex align-items-start gap-3 py-3">
            <div class="rounded-circle {{ $user->status_pendaftaran == 'Diverifikasi' ? 'bg-success text-white' : 'bg-primary text-white' }} d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; flex-shrink: 0; font-weight: 700;">
                @if($user->status_pendaftaran == 'Diverifikasi') <i class="fas fa-check"></i> @else 4 @endif
            </div>
            <div>
                <h5 class="mb-1 {{ $user->status_pendaftaran == 'Diverifikasi' ? 'text-success fw-bold' : '' }}">Pengumuman Kelulusan</h5>
                <p class="text-muted mb-0 small">Setelah berkas dan pembayaran diverifikasi, status pendaftaran Anda akan berubah menjadi "Diverifikasi / Lolos".</p>
            </div>
        </div>

    </div>
</div>

@endsection