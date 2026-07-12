@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang di panel admin')

@section('content')
    <!-- Statistics Cards -->
    <section class="stats-grid">
        <!-- Card 1: Total Berita -->
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Total Berita</h3>
                <div class="stat-icon bg-primary">
                    <i class="fas fa-newspaper"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ \App\Models\News::count() }}</h2>
            <p class="stat-desc">Jumlah berita yang telah dibuat</p>
        </div>
        
        <!-- Card 2: Published -->
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Berita Published</h3>
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ \App\Models\News::where('status', 'published')->count() }}</h2>
            <p class="stat-desc">Sudah dipublikasikan</p>
        </div>
        
        <!-- Card 3: Draft -->
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Berita Draft</h3>
                <div class="stat-icon bg-warning">
                    <i class="fas fa-edit"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ \App\Models\News::where('status', 'draft')->count() }}</h2>
            <p class="stat-desc">Belum dipublikasikan</p>
        </div>
        
        <!-- Card 4: PPDB -->
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">PPDB Pendaftar</h3>
                <div class="stat-icon bg-info">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ \App\Models\User::where('role', 'user')->count() }}</h2>
            <p class="stat-desc">Total calon siswa terdaftar</p>
        </div>
    </section>
    
    <!-- Quick Actions -->
    <section class="actions-section">
        <h3 class="actions-title">Aksi Cepat</h3>
        <div class="actions-grid">
            <a href="/admin/news/create" class="action-btn">
                <div class="action-icon bg-primary">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="action-label">Tambah Berita</div>
                <div class="action-desc">Buat berita baru</div>
            </a>
            
            <a href="/admin/news" class="action-btn">
                <div class="action-icon bg-success">
                    <i class="fas fa-list"></i>
                </div>
                <div class="action-label">Kelola Berita</div>
                <div class="action-desc">Edit atau hapus berita</div>
            </a>
            
            <a href="#" class="action-btn">
                <div class="action-icon bg-warning">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="action-label">Laporan</div>
                <div class="action-desc">Lihat statistik lengkap</div>
            </a>
            
            <a href="#" class="action-btn">
                <div class="action-icon bg-info">
                    <i class="fas fa-cog"></i>
                </div>
                <div class="action-label">Pengaturan</div>
                <div class="action-desc">Konfigurasi sistem</div>
            </a>
        </div>
    </section>
@endsection