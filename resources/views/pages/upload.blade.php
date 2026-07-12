@extends('layouts.user')

@section('content')

{{-- Alert Sukses / Error --}}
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

@if($errors->any())
    <div class="alert-dashboard alert-dashboard-danger">
        <i class="fas fa-exclamation-triangle"></i>
        <div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="dashboard-header">
    <h1>Upload Berkas Persyaratan</h1>
    <p>Unggah pindaian (scan) berkas persyaratan PPDB Anda dalam format gambar (JPG/PNG) atau PDF (Maks. 2MB per berkas).</p>
</div>

<form action="{{ route('user.upload.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="upload-grid">
        
        <!-- 1. Kartu Keluarga (KK) -->
        <div class="upload-card">
            <div>
                <div class="upload-card-header">
                    <h3>Kartu Keluarga (KK)</h3>
                    @if($user->file_kk)
                        <span class="status-badge badge-success"><i class="fas fa-check-circle"></i> Sudah Diunggah</span>
                    @else
                        <span class="status-badge badge-danger"><i class="fas fa-times-circle"></i> Belum Ada</span>
                    @endif
                </div>
                <p class="upload-info">Fotokopi scan Kartu Keluarga terbaru yang memperlihatkan nama calon siswa.</p>
                
                @if($user->file_kk)
                    <div class="upload-preview">
                        <span><i class="fas fa-file-pdf text-danger me-2"></i> {{ basename($user->file_kk) }}</span>
                        <a href="{{ asset('storage/' . $user->file_kk) }}" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Berkas</a>
                    </div>
                @endif
            </div>

            <div class="upload-zone">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Klik untuk memilih file KK</p>
                <input type="file" name="file_kk" accept=".pdf,.jpg,.jpeg,.png">
                <div class="selected-file-name text-success mt-2 fw-semibold small"></div>
            </div>
        </div>

        <!-- 2. Akta Kelahiran -->
        <div class="upload-card">
            <div>
                <div class="upload-card-header">
                    <h3>Akta Kelahiran</h3>
                    @if($user->file_akta)
                        <span class="status-badge badge-success"><i class="fas fa-check-circle"></i> Sudah Diunggah</span>
                    @else
                        <span class="status-badge badge-danger"><i class="fas fa-times-circle"></i> Belum Ada</span>
                    @endif
                </div>
                <p class="upload-info">Scan akta kelahiran resmi calon siswa dari Dinas Kependudukan dan Catatan Sipil.</p>
                
                @if($user->file_akta)
                    <div class="upload-preview">
                        <span><i class="fas fa-file-pdf text-danger me-2"></i> {{ basename($user->file_akta) }}</span>
                        <a href="{{ asset('storage/' . $user->file_akta) }}" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Berkas</a>
                    </div>
                @endif
            </div>

            <div class="upload-zone">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Klik untuk memilih file Akta</p>
                <input type="file" name="file_akta" accept=".pdf,.jpg,.jpeg,.png">
                <div class="selected-file-name text-success mt-2 fw-semibold small"></div>
            </div>
        </div>

        <!-- 3. Ijazah / SKL -->
        <div class="upload-card">
            <div>
                <div class="upload-card-header">
                    <h3>Ijazah Terakhir / Surat Keterangan Lulus</h3>
                    @if($user->file_ijazah)
                        <span class="status-badge badge-success"><i class="fas fa-check-circle"></i> Sudah Diunggah</span>
                    @else
                        <span class="status-badge badge-danger"><i class="fas fa-times-circle"></i> Belum Ada</span>
                    @endif
                </div>
                <p class="upload-info">Scan Ijazah sekolah asal atau Surat Keterangan Lulus (SKL) sementara jika belum diterbitkan.</p>
                
                @if($user->file_ijazah)
                    <div class="upload-preview">
                        <span><i class="fas fa-file-pdf text-danger me-2"></i> {{ basename($user->file_ijazah) }}</span>
                        <a href="{{ asset('storage/' . $user->file_ijazah) }}" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Berkas</a>
                    </div>
                @endif
            </div>

            <div class="upload-zone">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Klik untuk memilih file Ijazah</p>
                <input type="file" name="file_ijazah" accept=".pdf,.jpg,.jpeg,.png">
                <div class="selected-file-name text-success mt-2 fw-semibold small"></div>
            </div>
        </div>

        <!-- 4. Pas Foto 3x4 -->
        <div class="upload-card">
            <div>
                <div class="upload-card-header">
                    <h3>Pas Foto 3x4</h3>
                    @if($user->file_foto)
                        <span class="status-badge badge-success"><i class="fas fa-check-circle"></i> Sudah Diunggah</span>
                    @else
                        <span class="status-badge badge-danger"><i class="fas fa-times-circle"></i> Belum Ada</span>
                    @endif
                </div>
                <p class="upload-info">Pas foto formal berwarna terbaru ukuran 3x4 dengan pakaian rapi (Maks. 2MB, format gambar saja).</p>
                
                @if($user->file_foto)
                    <div class="upload-preview">
                        <span><i class="fas fa-image text-primary me-2"></i> {{ basename($user->file_foto) }}</span>
                        <a href="{{ asset('storage/' . $user->file_foto) }}" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Foto</a>
                    </div>
                @endif
            </div>

            <div class="upload-zone">
                <i class="fas fa-file-image"></i>
                <p>Klik untuk memilih pas foto</p>
                <input type="file" name="file_foto" accept=".jpg,.jpeg,.png">
                <div class="selected-file-name text-success mt-2 fw-semibold small"></div>
            </div>
        </div>

    </div>

    <div class="text-end mt-4">
        <button type="submit" class="btn-primary-modern">
            <i class="fas fa-cloud-upload-alt"></i> Unggah Berkas Terpilih
        </button>
    </div>

</form>

<script>
    // JS sederhana untuk menampilkan nama file terpilih di upload-zone
    document.querySelectorAll('.upload-zone input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const fileNameDiv = this.parentElement.querySelector('.selected-file-name');
            if (this.files && this.files.length > 0) {
                fileNameDiv.innerHTML = `<i class="fas fa-check-circle me-1"></i> File dipilih: ${this.files[0].name}`;
            } else {
                fileNameDiv.innerHTML = '';
            }
        });
    });
</script>

@endsection
