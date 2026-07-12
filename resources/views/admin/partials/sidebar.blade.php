<!-- Sidebar -->
<div class="col-md-3 col-lg-2 sidebar">
    <div class="sidebar-brand">
        <h4><i class="fas fa-school"></i> Admin Panel</h4>
        <small>Sistem Informasi Sekolah</small>
    </div>
    <nav class="nav flex-column mt-4">
        <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" 
           href="/admin/dashboard">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        <a class="nav-link {{ request()->is('admin/news*') ? 'active' : '' }}" 
           href="/admin/news">
            <i class="fas fa-newspaper me-2"></i> Berita
        </a>
        <a class="nav-link" href="#">
            <i class="fas fa-users me-2"></i> PPDB
        </a>
        <a class="nav-link" href="#">
            <i class="fas fa-file-alt me-2"></i> Halaman
        </a>
        <a class="nav-link" href="#">
            <i class="fas fa-images me-2"></i> Galeri
        </a>
        <div class="mt-4 p-3">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </div>
    </nav>
</div>