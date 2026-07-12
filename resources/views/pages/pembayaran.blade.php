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
    <h1>Informasi Biaya & Pembayaran</h1>
    <p>Selesaikan pembayaran biaya pendaftaran untuk memproses pendaftaran dan verifikasi berkas administrasi.</p>
</div>

<!-- Bank Transfer Account Box -->
<div class="bank-info-box">
    <div class="bank-logo">
        <i class="fas fa-university"></i>
    </div>
    <div class="bank-details">
        <h3><i class="fas fa-arrow-alt-circle-right text-success"></i> Rekening Tujuan Transfer</h3>
        <ul>
            <li>Bank Penerima: <strong>Bank Syariah Indonesia (BSI)</strong></li>
            <li>Nomor Rekening: <strong>777-888-999-1</strong></li>
            <li>Nama Penerima: <strong>Pondok Pesantren Darul Ulum PPDB</strong></li>
            <li>Nominal Transfer: <strong class="text-success" style="font-size: 1.25rem;">Rp {{ number_format($nominal, 0, ',', '.') }}</strong></li>
        </ul>
    </div>
</div>

<div class="row">
    
    <!-- Informasi Tagihan -->
    <div class="col-lg-6 mb-4">
        <div class="form-card h-100">
            <h3 class="mb-3"><i class="fas fa-receipt text-success me-2"></i>Rincian Tagihan Pendaftaran</h3>
            
            <table class="table table-borderless">
                <tbody>
                    <tr class="border-bottom">
                        <td class="text-muted py-3">Tingkatan Seleksi</td>
                        <td class="fw-bold py-3 text-end">{{ strtoupper($user->tingkatan) }}</td>
                    </tr>
                    <tr class="border-bottom">
                        <td class="text-muted py-3">Jenis Pendaftaran</td>
                        <td class="fw-bold py-3 text-end">{{ $user->jenis_pendaftaran === 'baru' ? 'Siswa Baru' : 'Siswa Pindahan' }}</td>
                    </tr>
                    <tr class="border-bottom">
                        <td class="text-muted py-3">Biaya Pendaftaran (PPDB)</td>
                        <td class="fw-bold py-3 text-end">Rp {{ number_format($nominal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted py-3 fw-bold">Total yang Harus Dibayar</td>
                        <td class="fw-bold py-3 text-end text-success" style="font-size: 1.2rem;">Rp {{ number_format($nominal, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="alert alert-warning mt-3 border-0" style="background-color: #fff9db; color: #f08c00; border-radius: 10px; padding: 15px;">
                <i class="fas fa-info-circle me-2"></i>
                Pastikan mentransfer nominal yang sesuai. Tuliskan nama lengkap calon siswa pada kolom catatan berita transfer bila memungkinkan.
            </div>
        </div>
    </div>

    <!-- Upload Bukti Bayar -->
    <div class="col-lg-6 mb-4">
        <div class="form-card h-100">
            <h3 class="mb-3"><i class="fas fa-upload text-success me-2"></i>Konfirmasi Bukti Transfer</h3>
            
            <div class="mb-4">
                <span class="text-muted d-block mb-2">Status Pembayaran Saat Ini:</span>
                @if($user->status_pembayaran === 'Belum Dibayar')
                    <span class="status-badge badge-danger fs-6 px-3 py-2"><i class="fas fa-times-circle me-1"></i> Belum Dibayar</span>
                @elseif($user->status_pembayaran === 'Menunggu Verifikasi')
                    <span class="status-badge badge-pending fs-6 px-3 py-2"><i class="fas fa-clock me-1"></i> Menunggu Verifikasi</span>
                @elseif($user->status_pembayaran === 'Lunas')
                    <span class="status-badge badge-success fs-6 px-3 py-2"><i class="fas fa-check-circle me-1"></i> Lunas / Terverifikasi</span>
                @endif
            </div>

            @if($user->status_pembayaran === 'Lunas')
                <div class="text-center py-4">
                    <i class="fas fa-check-circle text-success fa-4x mb-3"></i>
                    <h5 class="fw-bold text-success">Pembayaran Telah Diverifikasi</h5>
                    <p class="text-muted">Terima kasih, pembayaran pendaftaran Anda telah dikonfirmasi dan lunas.</p>
                    @if($user->file_pembayaran)
                        <a href="{{ asset('storage/' . $user->file_pembayaran) }}" target="_blank" class="btn btn-outline-success btn-sm rounded-pill mt-2">
                            <i class="fas fa-image me-1"></i> Lihat Bukti Pembayaran
                        </a>
                    @endif
                </div>
            @else
                @if($user->status_pembayaran === 'Menunggu Verifikasi')
                    <div class="alert alert-info border-0 mb-4" style="background-color: #ebfbee; color: #2b8a3e; border-radius: 10px;">
                        <i class="fas fa-info-circle me-2"></i>
                        Bukti pembayaran Anda sudah dikirim dan sedang dalam pemeriksaan panitia. Anda tetap dapat mengunggah ulang bukti bayar jika terjadi kesalahan pengiriman.
                    </div>
                    @if($user->file_pembayaran)
                        <div class="upload-preview mb-4">
                            <span><i class="fas fa-image text-success me-2"></i> {{ basename($user->file_pembayaran) }}</span>
                            <a href="{{ asset('storage/' . $user->file_pembayaran) }}" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Gambar</a>
                        </div>
                    @endif
                @endif

                <form action="{{ route('user.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group-modern mb-4">
                        <label for="file_pembayaran"><i class="fas fa-file-image"></i> Pilih Gambar Bukti Transfer (Format: JPG, JPEG, PNG. Maks: 2MB)</label>
                        
                        <div class="upload-zone">
                            <i class="fas fa-camera"></i>
                            <p>Klik untuk memilih gambar struk/bukti bayar</p>
                            <input type="file" id="file_pembayaran" name="file_pembayaran" accept=".jpg,.jpeg,.png" required>
                            <div class="selected-file-name text-success mt-2 fw-semibold small"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-modern w-100">
                        <i class="fas fa-paper-plane"></i> Kirim Konfirmasi Pembayaran
                    </button>
                </form>
            @endif
        </div>
    </div>

</div>

<script>
    // JS sederhana untuk menampilkan nama file terpilih di upload-zone
    document.getElementById('file_pembayaran')?.addEventListener('change', function() {
        const fileNameDiv = this.parentElement.querySelector('.selected-file-name');
        if (this.files && this.files.length > 0) {
            fileNameDiv.innerHTML = `<i class="fas fa-check-circle me-1"></i> File dipilih: ${this.files[0].name}`;
        } else {
            fileNameDiv.innerHTML = '';
        }
    });
</script>

@endsection
