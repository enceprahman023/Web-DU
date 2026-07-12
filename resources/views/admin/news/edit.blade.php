@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('page-title', 'Edit Berita')
@section('page-subtitle', 'Perbarui informasi berita yang sudah ada')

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
            
            <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Judul -->
                <div class="mb-4">
                    <label for="title" class="form-label fw-bold">
                        Judul Berita <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" 
                           id="title" name="title" value="{{ old('title', $news->title) }}" 
                           placeholder="Judul berita" required>
                </div>
                
                <!-- Gambar Saat Ini -->
                <div class="mb-4">
                    <label class="form-label fw-bold d-block mb-3">Gambar Saat Ini</label>
                    
                    @if($news->image)
                        <div class="current-image-wrapper mb-3">
                            <img src="{{ asset('storage/' . $news->image) }}" 
                                 class="img-thumbnail rounded" 
                                 alt="Current Image"
                                 style="max-width: 300px; height: auto;">
                        </div>
                    @else
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle me-2"></i> Berita ini belum memiliki gambar
                        </div>
                    @endif
                    
                    <!-- Upload Gambar Baru -->
                    <label for="image" class="form-label fw-bold">
                        Upload Gambar Baru (opsional)
                    </label>
                    <input type="file" class="form-control" id="image" name="image" 
                           accept="image/*" onchange="previewNewImage(this)">
                    <div class="form-text text-muted">
                        Kosongkan jika tidak ingin mengganti gambar. Format: JPG, PNG, GIF. Maksimal 2MB.
                    </div>
                    
                    <!-- Preview Gambar Baru -->
                    <div class="mt-3" id="newImagePreviewWrapper" style="display: none;">
                        <label class="form-label fw-bold d-block mb-2">Preview Gambar Baru</label>
                        <img id="newImagePreview" class="img-thumbnail rounded" 
                             style="max-width: 300px; height: auto;">
                    </div>
                </div>
                
                <!-- Konten -->
                <div class="mb-4">
                    <label for="content" class="form-label fw-bold">
                        Isi Berita <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control" id="content" name="content" 
                              rows="10" required>{{ old('content', $news->content) }}</textarea>
                </div>
                
                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label fw-bold">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="draft" {{ old('status', $news->status) == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="published" {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>
                            Published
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
                        <i class="fas fa-save me-2"></i> Update Berita
                    </button>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Preview new image
function previewNewImage(input) {
    const preview = document.getElementById('newImagePreview');
    const wrapper = document.getElementById('newImagePreviewWrapper');
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            wrapper.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        wrapper.style.display = 'none';
    }
}

// Check if new image already selected (on form validation error)
document.addEventListener('DOMContentLoaded', function() {
    const newImageInput = document.getElementById('image');
    if (newImageInput && newImageInput.files && newImageInput.files.length > 0) {
        previewNewImage(newImageInput);
    }
});
</script>
@endsection