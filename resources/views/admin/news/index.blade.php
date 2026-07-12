@extends('layouts.admin')

@section('title', 'Kelola Berita')

@section('page-title', 'Kelola Berita')
@section('page-subtitle', 'Manajemen berita dan artikel website sekolah')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- Header HANYA tombol aksi -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0 text-secondary"><i class="fas fa-newspaper me-2"></i>Daftar Berita & Pengumuman</h5>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary shadow-sm btn-sm px-3 py-2">
            <i class="fas fa-plus me-1"></i> Tambah Berita
        </a>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Total Berita -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <div class="text-xs text-muted text-uppercase fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Total Berita</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ $totalCount ?? 0 }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-newspaper fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Published -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <div class="text-xs text-muted text-uppercase fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Published</div>
                        <h3 class="fw-bold mb-0 text-success">{{ $publishedCount ?? 0 }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-check-circle fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Draft -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <div class="text-xs text-muted text-uppercase fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Draft</div>
                        <h3 class="fw-bold mb-0 text-warning">{{ $draftCount ?? 0 }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-edit fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Hari Ini -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <div class="text-xs text-muted text-uppercase fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Hari Ini</div>
                        <h3 class="fw-bold mb-0 text-info">{{ $todayCount ?? 0 }}</h3>
                    </div>
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-calendar-day fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Berita -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list me-2"></i> Daftar Berita
            </h6>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                        data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-1"></i> Filter Status
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                    <li><a class="dropdown-item py-2" href="?status=all">Semua</a></li>
                    <li><a class="dropdown-item py-2" href="?status=published">Published</a></li>
                    <li><a class="dropdown-item py-2" href="?status=draft">Draft</a></li>
                </ul>
            </div>
        </div>
        <div class="card-body p-0">
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="60" class="ps-4">No</th>
                            <th>Judul Berita</th>
                            <th width="130">Status</th>
                            <th width="150">Tanggal</th>
                            <th width="150">Penulis</th>
                            <th width="120" class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($news as $item)
                        <tr>
                            <td class="ps-4">
                                @if(method_exists($news, 'currentPage') && method_exists($news, 'perPage'))
                                    {{ $loop->iteration + ($news->currentPage() - 1) * $news->perPage() }}
                                @else
                                    {{ $loop->iteration }}
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" 
                                         alt="{{ $item->title }}"
                                         class="rounded me-3 border shadow-sm" 
                                         width="60" height="40" style="object-fit: cover;">
                                    @else
                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center border"
                                         style="width: 60px; height: 40px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <strong class="text-dark">{{ Str::limit($item->title, 50) }}</strong><br>
                                        <small class="text-muted">
                                            <i class="fas fa-link me-1"></i>/berita/{{ $item->slug }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($item->status == 'published')
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i> Published
                                </span>
                                @else
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-edit me-1"></i> Draft
                                </span>
                                @endif
                            </td>
                            <td>
                                {{ $item->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex 
                                                align-items-center justify-content-center me-2 fw-semibold" style="width: 28px; height: 28px; font-size: 12px;">
                                        {{ strtoupper(substr($item->user->name ?? 'A', 0, 1)) }}
                                    </div>
                                    <span class="small">{{ $item->user->name ?? 'Admin' }}</span>
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.news.edit', $item) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmDelete({{ $item->id }})"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $item->id }}" 
                                          action="{{ route('admin.news.destroy', $item) }}" 
                                          method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <i class="fas fa-newspaper fa-3x mb-3 text-black-50"></i><br>
                                    @if(request('status') == 'draft')
                                        Tidak ada berita dengan status Draft.
                                    @elseif(request('status') == 'published')
                                        Tidak ada berita dengan status Published.
                                    @else
                                        Belum ada berita.
                                    @endif
                                    <br>
                                    <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm mt-3 shadow-sm">
                                        <i class="fas fa-plus me-1"></i> Buat Berita Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(method_exists($news, 'hasPages') && $news->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3 px-4 pb-4">
                <div class="text-muted small">
                    Menampilkan {{ $news->firstItem() }} - {{ $news->lastItem() }} dari {{ $news->total() }} berita
                </div>
                <nav aria-label="Page navigation">
                    {{ $news->links() }}
                </nav>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(id) {
    window.deleteFormId = id;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (window.deleteFormId) {
        document.getElementById('delete-form-' + window.deleteFormId).submit();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection