@extends('layouts.admin')

@section('title', 'Detail Calon Siswa')
@section('page-title', 'Detail Calon Siswa')
@section('page-subtitle', 'Verifikasi dokumen dan status pendaftaran calon santri')

@section('content')
<div class="container-fluid py-4 px-4">
    
    <!-- Tombol Kembali & Alert -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.ppdb.index') }}" class="btn btn-light shadow-sm rounded-pill px-4 py-2 text-secondary fw-semibold btn-back-modern d-inline-flex align-items-center gap-2">
            <i class="fas fa-arrow-left text-primary transition-arrow"></i>
            <span>Kembali ke Daftar Calon Siswa</span>
        </a>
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
@endsection
