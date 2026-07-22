@extends('layouts.admin')

@section('title', 'Detail Calon Siswa')
@section('page-title', 'Detail Calon Siswa')
@section('page-subtitle', 'Verifikasi dokumen dan status pendaftaran calon santri')

@section('content')
<div class="container-fluid py-4 px-4 no-print">
    
    <!-- Tombol Kembali & Alert -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ $backUrl ?? route('admin.ppdb.index') }}" class="btn btn-light shadow-sm rounded-pill px-4 py-2 text-secondary fw-semibold btn-back-modern d-inline-flex align-items-center gap-2">
            <i class="fas fa-arrow-left text-primary transition-arrow"></i>
            <span>{{ isset($backUrl) && str_contains($backUrl, 'persyaratan') ? 'Kembali ke Kelola Persyaratan' : 'Kembali ke Daftar Calon Siswa' }}</span>
        </a>
        <button onclick="window.print()" class="btn btn-success shadow-sm rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
            <i class="fas fa-print"></i>
            <span>Cetak Berkas (PDF / Printer)</span>
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2 text-success"></i>
            <strong>Sukses!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
            <strong>Gagal!</strong> Periksa kembali isian form Anda.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        
        <!-- KOLOM KIRI: Profil & Form Verifikasi -->
        <div class="col-lg-4 mb-4">
            
            <!-- Profil Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-4">
                    <div class="mb-3">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: 700;">
                            {{ strtoupper(substr($pendaftar->name, 0, 1)) }}
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $pendaftar->name }}</h5>
                    <p class="text-muted small mb-3">{{ $pendaftar->email }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-2">
                        <span class="badge bg-primary px-3 py-2 fs-7 text-uppercase">{{ $pendaftar->tingkatan ?? 'Belum dipilih' }}</span>
                        <span class="badge bg-success px-3 py-2 fs-7 text-capitalize">Pendaftaran {{ $pendaftar->jenis_pendaftaran ?? 'Baru' }}</span>
                    </div>
                </div>
            </div>

            <!-- Form Verifikasi & Status -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-check-double me-2"></i>Verifikasi Pendaftaran</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.ppdb.verifikasi', $pendaftar->id) }}" method="POST">
                        @csrf
                        
                        <!-- Status Pendaftaran -->
                        <div class="mb-3">
                            <label for="status_pendaftaran" class="form-label text-muted small fw-bold">Status Seleksi / Pendaftaran</label>
                            <select name="status_pendaftaran" id="status_pendaftaran" class="form-select">
                                <option value="Belum Diverifikasi" {{ $pendaftar->status_pendaftaran === 'Belum Diverifikasi' ? 'selected' : '' }}>Belum Diverifikasi</option>
                                <option value="Diverifikasi" {{ $pendaftar->status_pendaftaran === 'Diverifikasi' ? 'selected' : '' }}>Diverifikasi / Lolos</option>
                                <option value="Ditolak" {{ $pendaftar->status_pendaftaran === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <!-- Status Pembayaran -->
                        <div class="mb-4">
                            <label for="status_pembayaran" class="form-label text-muted small fw-bold">Status Pembayaran</label>
                            <select name="status_pembayaran" id="status_pembayaran" class="form-select">
                                <option value="Belum Dibayar" {{ $pendaftar->status_pembayaran === 'Belum Dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                                <option value="Menunggu Verifikasi" {{ $pendaftar->status_pembayaran === 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="Lunas" {{ $pendaftar->status_pembayaran === 'Lunas' ? 'selected' : '' }}>Lunas / Terverifikasi</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold rounded-pill">
                            <i class="fas fa-save me-1"></i> Perbarui Status PPDB
                        </button>
                    </form>
                </div>
            </div>

        </div>
        
        <!-- KOLOM KANAN: Data Lengkap & Berkas -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle me-2"></i>Data Pribadi Calon Siswa</h6>
                </div>
                <div class="card-body">
                    
                    <!-- Tabel Data Diri -->
                    <table class="table table-borderless">
                        <tbody>
                            <tr class="border-bottom">
                                <th width="35%" class="text-muted py-2">Nama Lengkap</th>
                                <td class="fw-bold py-2">{{ $pendaftar->name }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <th class="text-muted py-2">Email</th>
                                <td class="py-2">{{ $pendaftar->email }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <th class="text-muted py-2">No. Handphone (WA)</th>
                                <td class="py-2">{{ $pendaftar->no_hp ?? '-' }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <th class="text-muted py-2">Tempat, Tanggal Lahir</th>
                                <td class="py-2">
                                    {{ $pendaftar->tempat_lahir ?? '-' }}, 
                                    {{ $pendaftar->tanggal_lahir ? \Carbon\Carbon::parse($pendaftar->tanggal_lahir)->format('d F Y') : '-' }}
                                </td>
                            </tr>
                            <tr class="border-bottom">
                                <th class="text-muted py-2">Asal Sekolah</th>
                                <td class="py-2 fw-semibold text-primary">{{ $pendaftar->asal_sekolah ?? 'Belum diisi' }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <th class="text-muted py-2">Nama Orang Tua / Wali</th>
                                <td class="py-2">{{ $pendaftar->nama_ortu ?? 'Belum diisi' }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <th class="text-muted py-2">Alamat Lengkap</th>
                                <td class="py-2" style="white-space: pre-line;">{{ $pendaftar->alamat ?? 'Belum diisi' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted py-2">Tanggal Pendaftaran Akun</th>
                                <td class="py-2 text-muted">{{ $pendaftar->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <hr class="my-4">

                    <!-- Berkas Persyaratan -->
                    <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-file-pdf me-2"></i>Dokumen Persyaratan Administrasi</h6>
                    
                    <div class="row g-3 mb-4">
                        
                        <!-- Kartu Keluarga (KK) -->
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light d-flex flex-column h-100 justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="small fw-bold text-muted">Kartu Keluarga (KK)</span>
                                        @if($pendaftar->file_kk)
                                            <span class="badge bg-success">Sudah Ada</span>
                                        @else
                                            <span class="badge bg-secondary">Belum Upload</span>
                                        @endif
                                    </div>
                                    @if($pendaftar->file_kk)
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $pendaftar->file_kk) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 d-inline-flex align-items-center justify-content-center gap-1">
                                                <i class="fas fa-external-link-alt"></i> <span>Buka File KK</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-2 border-top pt-2">
                                    <form action="{{ route('admin.ppdb.upload_persyaratan', $pendaftar->id) }}" method="POST" enctype="multipart/form-data" class="mb-2">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <input type="file" name="file_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <button class="btn btn-primary" type="submit" title="Upload berkas baru / ganti berkas">
                                                <i class="fas fa-upload"></i>
                                            </button>
                                        </div>
                                    </form>

                                    @if($pendaftar->file_kk)
                                        <form action="{{ route('admin.ppdb.hapus_persyaratan', [$pendaftar->id, 'file_kk']) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen Kartu Keluarga ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 w-100 text-center fw-semibold fs-7" style="text-decoration: none;">
                                                <i class="fas fa-trash-alt me-1"></i> Hapus Berkas
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Akta Kelahiran -->
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light d-flex flex-column h-100 justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="small fw-bold text-muted">Akta Kelahiran</span>
                                        @if($pendaftar->file_akta)
                                            <span class="badge bg-success">Sudah Ada</span>
                                        @else
                                            <span class="badge bg-secondary">Belum Upload</span>
                                        @endif
                                    </div>
                                    @if($pendaftar->file_akta)
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $pendaftar->file_akta) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 d-inline-flex align-items-center justify-content-center gap-1">
                                                <i class="fas fa-external-link-alt"></i> <span>Buka File Akta</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-2 border-top pt-2">
                                    <form action="{{ route('admin.ppdb.upload_persyaratan', $pendaftar->id) }}" method="POST" enctype="multipart/form-data" class="mb-2">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <input type="file" name="file_akta" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <button class="btn btn-primary" type="submit" title="Upload berkas baru / ganti berkas">
                                                <i class="fas fa-upload"></i>
                                            </button>
                                        </div>
                                    </form>

                                    @if($pendaftar->file_akta)
                                        <form action="{{ route('admin.ppdb.hapus_persyaratan', [$pendaftar->id, 'file_akta']) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen Akta Kelahiran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 w-100 text-center fw-semibold fs-7" style="text-decoration: none;">
                                                <i class="fas fa-trash-alt me-1"></i> Hapus Berkas
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Ijazah / SKL -->
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light d-flex flex-column h-100 justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="small fw-bold text-muted">Ijazah / SKL</span>
                                        @if($pendaftar->file_ijazah)
                                            <span class="badge bg-success">Sudah Ada</span>
                                        @else
                                            <span class="badge bg-secondary">Belum Upload</span>
                                        @endif
                                    </div>
                                    @if($pendaftar->file_ijazah)
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $pendaftar->file_ijazah) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 d-inline-flex align-items-center justify-content-center gap-1">
                                                <i class="fas fa-external-link-alt"></i> <span>Buka File Ijazah</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-2 border-top pt-2">
                                    <form action="{{ route('admin.ppdb.upload_persyaratan', $pendaftar->id) }}" method="POST" enctype="multipart/form-data" class="mb-2">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <input type="file" name="file_ijazah" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <button class="btn btn-primary" type="submit" title="Upload berkas baru / ganti berkas">
                                                <i class="fas fa-upload"></i>
                                            </button>
                                        </div>
                                    </form>

                                    @if($pendaftar->file_ijazah)
                                        <form action="{{ route('admin.ppdb.hapus_persyaratan', [$pendaftar->id, 'file_ijazah']) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen Ijazah / SKL ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 w-100 text-center fw-semibold fs-7" style="text-decoration: none;">
                                                <i class="fas fa-trash-alt me-1"></i> Hapus Berkas
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Pas Foto -->
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light d-flex flex-column h-100 justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="small fw-bold text-muted">Pas Foto Calon Siswa</span>
                                        @if($pendaftar->file_foto)
                                            <span class="badge bg-success">Sudah Ada</span>
                                        @else
                                            <span class="badge bg-secondary">Belum Upload</span>
                                        @endif
                                    </div>
                                    @if($pendaftar->file_foto)
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $pendaftar->file_foto) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 d-inline-flex align-items-center justify-content-center gap-1">
                                                <i class="fas fa-image"></i> <span>Lihat Pas Foto</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-2 border-top pt-2">
                                    <form action="{{ route('admin.ppdb.upload_persyaratan', $pendaftar->id) }}" method="POST" enctype="multipart/form-data" class="mb-2">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <input type="file" name="file_foto" class="form-control" accept=".jpg,.jpeg,.png" required>
                                            <button class="btn btn-primary" type="submit" title="Upload berkas baru / ganti berkas">
                                                <i class="fas fa-upload"></i>
                                            </button>
                                        </div>
                                    </form>

                                    @if($pendaftar->file_foto)
                                        <form action="{{ route('admin.ppdb.hapus_persyaratan', [$pendaftar->id, 'file_foto']) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Pas Foto ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 w-100 text-center fw-semibold fs-7" style="text-decoration: none;">
                                                <i class="fas fa-trash-alt me-1"></i> Hapus Berkas
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>

                    <hr class="my-4">

                    <!-- Bukti Pembayaran -->
                    <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-receipt me-2"></i>Bukti Transfer Biaya Pendaftaran</h6>
                    
                    <div class="border rounded p-3 bg-light">
                        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                            <div>
                                <span class="small text-muted d-block">Status Verifikasi Keuangan:</span>
                                <strong class="text-primary">{{ $pendaftar->status_pembayaran }}</strong>
                            </div>
                            @if($pendaftar->file_pembayaran)
                                <span class="badge bg-success">Bukti Terkirim</span>
                            @else
                                <span class="badge bg-secondary">Belum Ada Bukti</span>
                            @endif
                        </div>
                        
                        @if($pendaftar->file_pembayaran)
                            <div class="text-center bg-white p-3 border rounded mb-3">
                                <img src="{{ asset('storage/' . $pendaftar->file_pembayaran) }}" alt="Bukti Transfer" class="img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: contain;">
                            </div>
                            <div class="mb-3">
                                <a href="{{ asset('storage/' . $pendaftar->file_pembayaran) }}" target="_blank" class="btn btn-sm btn-primary w-100">
                                    <i class="fas fa-external-link-alt me-1"></i> Buka Gambar Bukti Transfer Lengkap
                                </a>
                            </div>
                        @else
                            <div class="alert alert-secondary text-center py-4 mb-3 border-0">
                                <i class="fas fa-receipt fa-2x mb-2 d-block text-muted"></i>
                                Calon siswa belum mengunggah bukti pembayaran biaya pendaftaran.
                            </div>
                        @endif

                        <div class="border-top pt-2 mt-2">
                            <span class="small fw-bold text-muted d-block mb-1">Kelola Bukti Pembayaran (Admin)</span>
                            <form action="{{ route('admin.ppdb.upload_persyaratan', $pendaftar->id) }}" method="POST" enctype="multipart/form-data" class="mb-2">
                                @csrf
                                <div class="input-group input-group-sm">
                                    <input type="file" name="file_pembayaran" class="form-control" accept=".jpg,.jpeg,.png" required>
                                    <button class="btn btn-primary" type="submit" title="Upload / Ganti Bukti Pembayaran">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                </div>
                            </form>

                            @if($pendaftar->file_pembayaran)
                                <form action="{{ route('admin.ppdb.hapus_persyaratan', [$pendaftar->id, 'file_pembayaran']) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Bukti Pembayaran ini? Status keuangan akan di-reset menjadi Belum Dibayar.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0 w-100 text-center fw-semibold fs-7" style="text-decoration: none;">
                                        <i class="fas fa-trash-alt me-1"></i> Hapus Bukti Pembayaran
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@php
    $isPdf = function($path) {
        if (!$path) return false;
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return $ext === 'pdf';
    };
@endphp

<!-- ===== PRINT AREA (HIDDEN ON SCREEN, ONLY VISIBLE ON PRINT) ===== -->
<div id="print-area" class="print-only">
    <!-- Halaman 1: Formulir Biodata -->
    <div class="print-page">
        <!-- Kop Surat -->
        <div class="d-flex align-items-center justify-content-center pb-3 mb-4" style="border-bottom: 3px double #000;">
            <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Ponpes" style="width: 80px; height: auto; margin-right: 20px;">
            <div class="text-center">
                <h3 class="fw-bold mb-1" style="font-family: 'Times New Roman', Times, serif; font-size: 1.6rem; letter-spacing: 0.5px; color: #000;">PANITIA PENERIMAAN SANTRI BARU (PPDB)</h3>
                <h4 class="fw-bold mb-1" style="font-family: 'Times New Roman', Times, serif; font-size: 1.4rem; color: #000;">PONDOK PESANTREN DARUL ULUM</h4>
                <p class="mb-0 text-muted small" style="font-size: 0.85rem; color: #000 !important;">Jl. Raya Pasirjambu No. KM 30, Pasirjambu, Kec. Pasirjambu, Bandung, Jawa Barat</p>
                <p class="mb-0 text-muted small" style="font-size: 0.85rem; color: #000 !important;">Website: ponpesdarululumpasirjambubandung.com | Email: darululum@gmail.com</p>
            </div>
        </div>

        <h4 class="text-center fw-bold mb-4" style="font-family: 'Times New Roman', Times, serif; text-decoration: underline; color: #000;">FORMULIR PENDAFTARAN SANTRI BARU</h4>

        <div class="row mt-4">
            <!-- Table data -->
            <div class="col-8">
                <table class="table table-bordered table-sm" style="font-size: 0.95rem; border-color: #000; color: #000;">
                    <tbody>
                        <tr>
                            <th width="35%" class="p-2 bg-light text-dark">Nama Lengkap</th>
                            <td class="p-2 fw-bold text-dark">{{ $pendaftar->name }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Email</th>
                            <td class="p-2 text-dark">{{ $pendaftar->email }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">No. Handphone (WA)</th>
                            <td class="p-2 text-dark">{{ $pendaftar->no_hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Tempat, Tanggal Lahir</th>
                            <td class="p-2 text-dark">
                                {{ $pendaftar->tempat_lahir ?? '-' }}, 
                                {{ $pendaftar->tanggal_lahir ? \Carbon\Carbon::parse($pendaftar->tanggal_lahir)->format('d F Y') : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Tingkatan Pilihan</th>
                            <td class="p-2 fw-semibold text-uppercase text-dark">{{ $pendaftar->tingkatan ?? 'Belum dipilih' }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Asal Sekolah</th>
                            <td class="p-2 text-dark">{{ $pendaftar->asal_sekolah ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Orang Tua / Wali</th>
                            <td class="p-2 text-dark">{{ $pendaftar->nama_ortu ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Alamat Lengkap</th>
                            <td class="p-2 text-dark" style="white-space: pre-line;">{{ $pendaftar->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Tanggal Daftar</th>
                            <td class="p-2 text-dark">{{ $pendaftar->created_at->format('d F Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Status Pendaftaran</th>
                            <td class="p-2 fw-semibold text-dark">{{ $pendaftar->status_pendaftaran }}</td>
                        </tr>
                        <tr>
                            <th class="p-2 bg-light text-dark">Status Keuangan</th>
                            <td class="p-2 fw-semibold text-dark">{{ $pendaftar->status_pembayaran === 'Lunas' ? 'Lunas / Terverifikasi' : $pendaftar->status_pembayaran }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pas Foto -->
            <div class="col-4 text-center">
                <div class="mb-3 fw-bold small text-dark">PAS FOTO (3x4)</div>
                @if($pendaftar->file_foto)
                    <div class="mx-auto" style="width: 140px; height: 185px; border: 2px solid #000; overflow: hidden; background: #fff;">
                        <img src="{{ asset('storage/' . $pendaftar->file_foto) }}" alt="Pas Foto" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                @else
                    <div class="mx-auto d-flex align-items-center justify-content-center text-dark border border-dark" style="width: 140px; height: 185px; background: #f8f9fa;">
                        <div>
                            <i class="fas fa-user-tie fa-2x d-block mb-2"></i>
                            <span style="font-size: 0.75rem;" class="fw-semibold">Foto Belum<br>Tersedia</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tanda Tangan Panitia -->
        <div class="row mt-5 pt-3">
            <div class="col-6"></div>
            <div class="col-6 text-center" style="font-size: 0.95rem; color: #000;">
                <p class="mb-0">Bandung, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
                <p class="fw-bold mb-5">Panitia Penerimaan Santri Baru</p>
                <br>
                <p class="mb-0 fw-bold">( ___________________________ )</p>
                <p class="small">Tanda tangan & Nama Terang</p>
            </div>
        </div>
    </div>

    <!-- Halaman 2: Lampiran Kartu Keluarga -->
    @if($pendaftar->file_kk)
    <div class="print-page">
        <h4 class="text-center fw-bold mb-3 pb-2 border-bottom" style="font-family: 'Times New Roman', Times, serif; color: #000; border-color: #000 !important;">LAMPIRAN: KARTU KELUARGA (KK)</h4>
        <p class="small mb-3" style="color: #000;">Nama Pendaftar: {{ $pendaftar->name }} | No HP/WA: {{ $pendaftar->no_hp ?? '-' }}</p>
        <div class="text-center py-4 border border-dark rounded bg-white" style="min-height: 400px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
            @if($isPdf($pendaftar->file_kk))
                <div class="d-flex flex-column align-items-center justify-content-center p-5 my-3" style="width: 100%; max-width: 500px; border: 2px dashed #ccc; border-radius: 12px; background: #fafafa;">
                    <i class="fas fa-file-pdf text-danger fa-4x mb-3 animate__animated animate__pulse"></i>
                    <h5 class="fw-bold text-dark mb-2">DOKUMEN KARTU KELUARGA (KK)</h5>
                    <span class="badge bg-danger mb-3 px-3 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.5px; font-size: 0.75rem;">Berkas Format PDF</span>
                    <p class="text-muted text-center mb-4 small" style="line-height: 1.6;">
                        Dokumen ini diunggah oleh calon santri dalam format PDF. Untuk menjaga kualitas cetak, detail resolusi, dan tata letak dokumen asli, silakan unduh/cetak dokumen secara terpisah melalui tombol "Buka File KK" di panel admin.
                    </p>
                    <a href="{{ asset('storage/' . $pendaftar->file_kk) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-4 py-2 no-print-btn" style="border: 2px solid #000; color: #000; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; gap: 2px;">
                        <i class="fas fa-external-link-alt"></i> <span>Buka File PDF</span>
                    </a>
                </div>
            @else
                <img src="{{ asset('storage/' . $pendaftar->file_kk) }}" alt="Kartu Keluarga" style="max-width: 95%; max-height: 750px; object-fit: contain;">
            @endif
        </div>
    </div>
    @endif
 
    <!-- Halaman 3: Lampiran Akta Kelahiran -->
    @if($pendaftar->file_akta)
    <div class="print-page">
        <h4 class="text-center fw-bold mb-3 pb-2 border-bottom" style="font-family: 'Times New Roman', Times, serif; color: #000; border-color: #000 !important;">LAMPIRAN: AKTA KELAHIRAN</h4>
        <p class="small mb-3" style="color: #000;">Nama Pendaftar: {{ $pendaftar->name }} | No HP/WA: {{ $pendaftar->no_hp ?? '-' }}</p>
        <div class="text-center py-4 border border-dark rounded bg-white" style="min-height: 400px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
            @if($isPdf($pendaftar->file_akta))
                <div class="d-flex flex-column align-items-center justify-content-center p-5 my-3" style="width: 100%; max-width: 500px; border: 2px dashed #ccc; border-radius: 12px; background: #fafafa;">
                    <i class="fas fa-file-pdf text-danger fa-4x mb-3 animate__animated animate__pulse"></i>
                    <h5 class="fw-bold text-dark mb-2">DOKUMEN AKTA KELAHIRAN</h5>
                    <span class="badge bg-danger mb-3 px-3 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.5px; font-size: 0.75rem;">Berkas Format PDF</span>
                    <p class="text-muted text-center mb-4 small" style="line-height: 1.6;">
                        Dokumen ini diunggah oleh calon santri dalam format PDF. Untuk menjaga kualitas cetak, detail resolusi, dan tata letak dokumen asli, silakan unduh/cetak dokumen secara terpisah melalui tombol "Buka File Akta" di panel admin.
                    </p>
                    <a href="{{ asset('storage/' . $pendaftar->file_akta) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-4 py-2 no-print-btn" style="border: 2px solid #000; color: #000; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; gap: 2px;">
                        <i class="fas fa-external-link-alt"></i> <span>Buka File PDF</span>
                    </a>
                </div>
            @else
                <img src="{{ asset('storage/' . $pendaftar->file_akta) }}" alt="Akta Kelahiran" style="max-width: 95%; max-height: 750px; object-fit: contain;">
            @endif
        </div>
    </div>
    @endif
 
    <!-- Halaman 4: Lampiran Ijazah / SKL -->
    @if($pendaftar->file_ijazah)
    <div class="print-page">
        <h4 class="text-center fw-bold mb-3 pb-2 border-bottom" style="font-family: 'Times New Roman', Times, serif; color: #000; border-color: #000 !important;">LAMPIRAN: IJAZAH / SKL</h4>
        <p class="small mb-3" style="color: #000;">Nama Pendaftar: {{ $pendaftar->name }} | No HP/WA: {{ $pendaftar->no_hp ?? '-' }}</p>
        <div class="text-center py-4 border border-dark rounded bg-white" style="min-height: 400px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
            @if($isPdf($pendaftar->file_ijazah))
                <div class="d-flex flex-column align-items-center justify-content-center p-5 my-3" style="width: 100%; max-width: 500px; border: 2px dashed #ccc; border-radius: 12px; background: #fafafa;">
                    <i class="fas fa-file-pdf text-danger fa-4x mb-3 animate__animated animate__pulse"></i>
                    <h5 class="fw-bold text-dark mb-2">DOKUMEN IJAZAH / SKL</h5>
                    <span class="badge bg-danger mb-3 px-3 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.5px; font-size: 0.75rem;">Berkas Format PDF</span>
                    <p class="text-muted text-center mb-4 small" style="line-height: 1.6;">
                        Dokumen ini diunggah oleh calon santri dalam format PDF. Untuk menjaga kualitas cetak, detail resolusi, dan tata letak dokumen asli, silakan unduh/cetak dokumen secara terpisah melalui tombol "Buka File Ijazah" di panel admin.
                    </p>
                    <a href="{{ asset('storage/' . $pendaftar->file_ijazah) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-4 py-2 no-print-btn" style="border: 2px solid #000; color: #000; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; gap: 2px;">
                        <i class="fas fa-external-link-alt"></i> <span>Buka File PDF</span>
                    </a>
                </div>
            @else
                <img src="{{ asset('storage/' . $pendaftar->file_ijazah) }}" alt="Ijazah / SKL" style="max-width: 95%; max-height: 750px; object-fit: contain;">
            @endif
        </div>
    </div>
    @endif
 
    <!-- Halaman 5: Lampiran Bukti Pembayaran -->
    @if($pendaftar->file_pembayaran)
    <div class="print-page">
        <h4 class="text-center fw-bold mb-3 pb-2 border-bottom" style="font-family: 'Times New Roman', Times, serif; color: #000; border-color: #000 !important;">LAMPIRAN: BUKTI PEMBAYARAN</h4>
        <p class="small mb-3" style="color: #000;">Nama Pendaftar: {{ $pendaftar->name }} | No HP/WA: {{ $pendaftar->no_hp ?? '-' }}</p>
        <div class="text-center py-4 border border-dark rounded bg-white" style="min-height: 400px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
            @if($isPdf($pendaftar->file_pembayaran))
                <div class="d-flex flex-column align-items-center justify-content-center p-5 my-3" style="width: 100%; max-width: 500px; border: 2px dashed #ccc; border-radius: 12px; background: #fafafa;">
                    <i class="fas fa-file-pdf text-danger fa-4x mb-3 animate__animated animate__pulse"></i>
                    <h5 class="fw-bold text-dark mb-2">BUKTI PEMBAYARAN</h5>
                    <span class="badge bg-danger mb-3 px-3 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.5px; font-size: 0.75rem;">Berkas Format PDF</span>
                    <p class="text-muted text-center mb-4 small" style="line-height: 1.6;">
                        Dokumen ini diunggah oleh calon santri dalam format PDF. Untuk menjaga kualitas cetak, detail resolusi, dan tata letak dokumen asli, silakan unduh/cetak dokumen secara terpisah melalui panel admin.
                    </p>
                    <a href="{{ asset('storage/' . $pendaftar->file_pembayaran) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-4 py-2 no-print-btn" style="border: 2px solid #000; color: #000; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; gap: 2px;">
                        <i class="fas fa-external-link-alt"></i> <span>Buka File PDF</span>
                    </a>
                </div>
            @else
                <img src="{{ asset('storage/' . $pendaftar->file_pembayaran) }}" alt="Bukti Pembayaran" style="max-width: 95%; max-height: 750px; object-fit: contain;">
            @endif
        </div>
    </div>
    @endif
</div>

<!-- CSS Kustom untuk Mode Cetak (Print Mode) -->
<style>
/* Sembunyikan print-area dari layar tetapi biarkan browser memuat gambarnya */
.print-only {
    position: absolute !important;
    left: -9999px !important;
    top: -9999px !important;
    width: 1px !important;
    height: 1px !important;
    overflow: hidden !important;
}

@media print {
    /* Sembunyikan semua elemen layar bawaan */
    .no-print, 
    .no-print *, 
    .admin-sidebar, 
    .admin-sidebar *, 
    .content-header, 
    .content-header *, 
    aside, 
    header, 
    nav, 
    footer, 
    button, 
    .modal {
        display: none !important;
        height: 0 !important;
        overflow: hidden !important;
    }
    
    /* Reset layout container admin agar area cetak memenuhi halaman */
    body, 
    .admin-container, 
    .admin-content {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        background: white !important;
    }
    
    /* Tampilkan dan posisikan area cetak di halaman utama */
    .print-only {
        position: relative !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        height: auto !important;
        overflow: visible !important;
        display: block !important;
    }
    
    #print-area, #print-area * {
        visibility: visible !important;
    }
    
    #print-area {
        background: white !important;
        color: black !important;
    }
    
    /* Atur page break / pembatas halaman kertas */
    .print-page {
        page-break-after: always !important;
        clear: both !important;
        padding-top: 20px !important;
    }
    .print-page:last-child {
        page-break-after: avoid !important;
    }
    /* Matikan bayangan & background berat untuk hemat tinta */
    .table, tr, td, th {
        border-color: #000 !important;
        color: #000 !important;
    }
    .bg-light {
        background-color: #f2f2f2 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .no-print-btn {
        display: none !important;
    }
}
</style>
@endsection
