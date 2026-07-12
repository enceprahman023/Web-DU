@extends('layouts.admin')

@section('title', 'PPDB Online')
@section('page-title', 'PPDB Online')
@section('page-subtitle', 'Kelola pendaftaran calon siswa baru')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-users me-2"></i>Daftar Pendaftar</h6>
            <button class="btn btn-sm btn-outline-success">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </button>
        </div>
        <div class="card-body">
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Filter Form -->
            <form action="{{ route('admin.ppdb.index') }}" method="GET" class="mb-4" id="filter-form">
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
                        <label class="form-label text-muted small fw-bold">Jenis Pendaftaran</label>
                        <select name="jenis" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="baru" {{ request('jenis') == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="pindahan" {{ request('jenis') == 'pindahan' ? 'selected' : '' }}>Pindahan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100" id="filter-submit-btn">
                            <i class="fas fa-filter me-1" id="filter-btn-icon"></i> <span id="filter-btn-text">Filter Data</span>
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="table-container-wrapper" id="table-wrapper">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Tingkatan</th>
                                <th>Jenis Pendaftaran</th>
                                <th>No. Handphone</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftars as $index => $pendaftar)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $pendaftar->name }}</td>
                                <td>
                                    @if(strtolower($pendaftar->tingkatan) == 'smp-it')
                                        <span class="badge bg-info"><i class="fas fa-school me-1"></i> SMP-IT</span>
                                    @elseif(strtolower($pendaftar->tingkatan) == 'ma')
                                        <span class="badge" style="background-color: #6f42c1;"><i class="fas fa-graduation-cap me-1"></i> MA</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if(strtolower($pendaftar->jenis_pendaftaran) == 'baru')
                                        <span class="badge bg-success">Siswa Baru</span>
                                    @elseif(strtolower($pendaftar->jenis_pendaftaran) == 'pindahan')
                                        <span class="badge bg-warning text-dark">Pindahan</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>{{ $pendaftar->no_hp ?? '-' }}</td>
                                <td>{{ $pendaftar->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.ppdb.show', $pendaftar->id) }}" class="btn btn-sm btn-info text-white">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block text-black-50"></i>
                                    Belum ada pendaftar PPDB.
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
    const filterForm = document.getElementById('filter-form');
    const tableWrapper = document.getElementById('table-wrapper');
    const filterBtn = document.getElementById('filter-submit-btn');
    const filterIcon = document.getElementById('filter-btn-icon');
    const filterText = document.getElementById('filter-btn-text');
    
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
                    // Trigger submit event agar loading animation berjalan
                    filterForm.dispatchEvent(new Event('submit'));
                    filterForm.submit();
                });
            });
        }
    }
});
</script>
@endpush
