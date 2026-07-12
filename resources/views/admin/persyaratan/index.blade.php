@extends('layouts.admin')

@section('title', 'Kelola Persyaratan PPDB')
@section('page-title', 'Kelola Persyaratan PPDB')
@section('page-subtitle', 'Pantau dan kelola kelengkapan dokumen persyaratan calon santri')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-file-invoice me-2"></i>Status Berkas Calon Siswa</h6>
        </div>
        <div class="card-body">
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Filter Form -->
            <form action="{{ route('admin.persyaratan.index') }}" method="GET" class="mb-4" id="filter-form-persyaratan">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">Cari Nama</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Ketik nama calon siswa..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">Tingkatan</label>
                        <select name="tingkatan" class="form-select">
                            <option value="">Semua Tingkatan</option>
                            <option value="smp-it" {{ request('tingkatan') == 'smp-it' ? 'selected' : '' }}>SMP-IT</option>
                            <option value="ma" {{ request('tingkatan') == 'ma' ? 'selected' : '' }}>MA</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">Status Kelengkapan</label>
                        <select name="status_kelengkapan" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="lengkap" {{ request('status_kelengkapan') == 'lengkap' ? 'selected' : '' }}>Lengkap (KK, Akta, Ijazah, Foto)</option>
                            <option value="belum_lengkap" {{ request('status_kelengkapan') == 'belum_lengkap' ? 'selected' : '' }}>Belum Lengkap</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100" id="filter-submit-btn-persyaratan">
                            <i class="fas fa-filter me-1" id="filter-btn-icon-persyaratan"></i> <span id="filter-btn-text-persyaratan">Filter</span>
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="table-container-wrapper" id="table-wrapper-persyaratan">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start" style="width: 5%;">No</th>
                                <th class="text-start" style="width: 25%;">Nama Lengkap</th>
                                <th style="width: 10%;">Tingkatan</th>
                                <th style="width: 10%;">Kartu Keluarga (KK)</th>
                                <th style="width: 10%;">Akta Lahir</th>
                                <th style="width: 10%;">Ijazah / SKL</th>
                                <th style="width: 10%;">Pas Foto</th>
                                <th style="width: 10%;">Bukti Transfer</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftars as $index => $pendaftar)
                            <tr>
                                <td class="text-start">{{ $index + 1 }}</td>
                                <td class="text-start fw-bold">{{ $pendaftar->name }}</td>
                                <td>
                                    @if(strtolower($pendaftar->tingkatan) == 'smp-it')
                                        <span class="badge bg-info">SMP-IT</span>
                                    @elseif(strtolower($pendaftar->tingkatan) == 'ma')
                                        <span class="badge" style="background-color: #6f42c1;">MA</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pendaftar->file_kk)
                                        <span class="badge bg-success" title="Sudah Ada"><i class="fas fa-check-circle fs-6"></i></span>
                                    @else
                                        <span class="badge bg-danger" title="Belum Ada"><i class="fas fa-times-circle fs-6"></i></span>
                                    @endif
                                </td>
                                <td>
                                    @if($pendaftar->file_akta)
                                        <span class="badge bg-success" title="Sudah Ada"><i class="fas fa-check-circle fs-6"></i></span>
                                    @else
                                        <span class="badge bg-danger" title="Belum Ada"><i class="fas fa-times-circle fs-6"></i></span>
                                    @endif
                                </td>
                                <td>
                                    @if($pendaftar->file_ijazah)
                                        <span class="badge bg-success" title="Sudah Ada"><i class="fas fa-check-circle fs-6"></i></span>
                                    @else
                                        <span class="badge bg-danger" title="Belum Ada"><i class="fas fa-times-circle fs-6"></i></span>
                                    @endif
                                </td>
                                <td>
                                    @if($pendaftar->file_foto)
                                        <span class="badge bg-success" title="Sudah Ada"><i class="fas fa-check-circle fs-6"></i></span>
                                    @else
                                        <span class="badge bg-danger" title="Belum Ada"><i class="fas fa-times-circle fs-6"></i></span>
                                    @endif
                                </td>
                                <td>
                                    @if($pendaftar->file_pembayaran)
                                        @if($pendaftar->status_pembayaran === 'Lunas')
                                            <span class="badge bg-success" title="Lunas"><i class="fas fa-check-double me-1"></i> Lunas</span>
                                        @elseif($pendaftar->status_pembayaran === 'Menunggu Verifikasi')
                                            <span class="badge bg-warning text-dark" title="Menunggu Verifikasi"><i class="fas fa-hourglass-half me-1"></i> Verifikasi</span>
                                        @else
                                            <span class="badge bg-info" title="Sudah Unggah">Ada</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary" title="Belum Upload">Kosong</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.ppdb.show', $pendaftar->id) }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 rounded-pill px-3">
                                        <i class="fas fa-cog"></i> <span>Kelola</span>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block text-black-50"></i>
                                    Belum ada data pendaftar.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $pendaftars->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-form-persyaratan');
    const tableWrapper = document.getElementById('table-wrapper-persyaratan');
    const filterBtn = document.getElementById('filter-submit-btn-persyaratan');
    const filterIcon = document.getElementById('filter-btn-icon-persyaratan');
    const filterText = document.getElementById('filter-btn-text-persyaratan');
    
    if (tableWrapper) {
        // Buat elemen overlay loading secara dinamis
        const overlay = document.createElement('div');
        overlay.className = 'loading-overlay';
        overlay.innerHTML = `
            <div class="text-center">
                <div class="spinner-premium mb-2"></div>
                <div class="text-primary fw-semibold small">Memuat Data...</div>
            </div>
        `;
        tableWrapper.appendChild(overlay);
        
        if (filterForm) {
            filterForm.addEventListener('submit', function() {
                overlay.classList.add('active');
                if (filterBtn) {
                    filterBtn.disabled = true;
                }
                if (filterIcon) {
                    filterIcon.className = 'fas fa-spinner fa-spin me-1';
                }
                if (filterText) {
                    filterText.innerText = 'Loading...';
                }
            });
            
            // Otomatis submit form ketika pilihan select diubah
            const selects = filterForm.querySelectorAll('select');
            selects.forEach(select => {
                select.addEventListener('change', function() {
                    filterForm.dispatchEvent(new Event('submit'));
                    filterForm.submit();
                });
            });
        }
    }
});
</script>
@endpush
