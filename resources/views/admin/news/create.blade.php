@extends('layouts.admin')

@section('title', 'Tambah Berita Baru')

@section('page-title', 'Tambah Berita Baru')
@section('page-subtitle', 'Buat berita atau artikel baru')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- Tombol Kembali -->
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
    
    <!-- Form -->
    <div class="card shadow border-0">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Judul -->
                <div class="mb-4">
                    <label for="title" class="form-label fw-bold">
                        Judul Berita <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" 
                           id="title" name="title" value="{{ old('title') }}" 
                           placeholder="Contoh: Pentas Seni Sekolah 2024" required>
                    <div class="form-text text-muted">Masukkan judul yang menarik dan deskriptif</div>
                </div>
                
                <!-- Gambar -->
                <div class="mb-4">
                    <label class="form-label fw-bold">
                        Gambar Utama <span class="text-danger">*</span>
                    </label>
                    
                    <!-- Upload Input -->
                    <input type="file" class="form-control" id="image" name="image" 
                           accept="image/*" required onchange="previewImage(this)">
                    <div class="form-text text-muted">
                        Format: JPG, PNG, GIF. Maksimal 2MB.
                    </div>
                    
                    <!-- Preview Area -->
                    <div class="preview-wrapper mt-3" id="previewWrapper" style="display: none;">
                        <div class="d-flex align-items-start gap-3">
                            <!-- Thumbnail -->
                            <div class="position-relative">
                                <img id="imagePreview" class="img-thumbnail rounded" alt="Preview" 
                                     style="width: 160px; height: 100px; object-fit: cover;">
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle" 
                                        onclick="removeImage()" style="width: 24px; height: 24px; padding: 0;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            
                            <!-- File Details -->
                            <div class="flex-grow-1">
                                <div class="fw-bold text-success mb-1" id="fileName">nama-file.jpg</div>
                                <div class="text-muted small mb-2" id="fileMeta">
                                    <span id="fileSize">1.23 MB</span> • 
                                    <span id="fileType">JPG</span>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Klik tombol <i class="fas fa-times"></i> untuk hapus gambar
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Konten -->
                <div class="mb-4">
                    <label for="content" class="form-label fw-bold">
                        Isi Berita <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control" id="content" name="content" 
                              rows="10" placeholder="Tulis isi berita lengkap di sini..." 
                              required>{{ old('content') }}</textarea>
                    <div class="form-text text-muted">Gunakan paragraf yang jelas dan mudah dipahami</div>
                </div>
                
                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label fw-bold">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                            Simpan sebagai Draft
                        </option>
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                            Publish Sekarang
                        </option>
                    </select>
                    <div class="form-text mt-3 d-flex align-items-center gap-3">
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-edit me-1"></i> Draft
                        </span>
                        <span class="small text-muted">Hanya admin yang bisa melihat</span>
                        
                        <span class="badge bg-success ms-3">
                            <i class="fas fa-check-circle me-1"></i> Published
                        </span>
                        <span class="small text-muted">Tampil di website publik</span>
                    </div>
                </div>
                
                <!-- Buttons -->
                <div class="d-flex gap-2 pt-4 border-top">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-save me-2"></i> Simpan Berita
                    </button>
                    <button type="reset" class="btn btn-outline-secondary" onclick="removeImage()">
                        <i class="fas fa-redo me-2"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Image Preview Function
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewWrapper = document.getElementById('previewWrapper');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const fileType = document.getElementById('fileType');
    
    const file = input.files[0];
    
    if (file) {
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewWrapper.style.display = 'block';
        }
        reader.readAsDataURL(file);
        
        // Show file info
        fileName.textContent = file.name;
        
        // Show file meta
        const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
        const type = file.type.split('/')[1].toUpperCase();
        fileSize.textContent = `${sizeMB} MB`;
        fileType.textContent = type;
    }
}

// Remove Image Function
function removeImage() {
    const input = document.getElementById('image');
    const preview = document.getElementById('imagePreview');
    const previewWrapper = document.getElementById('previewWrapper');
    
    if (input) {
        input.value = '';
    }
    if (preview) {
        preview.src = '';
    }
    if (previewWrapper) {
        previewWrapper.style.display = 'none';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('image');
    
    // Check if file already selected (on form validation error)
    if (input && input.files && input.files.length > 0) {
        previewImage(input);
    }
});
</script>
@endsection