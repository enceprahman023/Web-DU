@extends('layouts.admin')

@section('title', 'Ubah Data Akun')

@section('page-title', 'Ubah Data Akun')
@section('page-subtitle', 'Perbarui kredensial akun administrator atau data pendaftar siswa.')

@section('content')
<div class="container-fluid px-4 py-2">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="mb-4">
                <a href="{{ route('admin.users.index', ['tab' => $user->role === 'user' ? 'user' : 'admin']) }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold btn-back-modern d-inline-flex align-items-center gap-2">
                    <i class="fas fa-arrow-left text-primary transition-arrow"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-5">
                    <h3 class="fw-bold text-dark mb-0">Form Ubah Akun</h3>
                    <p class="text-muted small mb-0">Ubah kredensial akun. Kosongkan bidang Kata Sandi jika Anda tidak ingin merubah sandi saat ini.</p>
                </div>
                
                <div class="card-body px-5 py-4">
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap..." required style="border-radius: 10px; padding: 12px;">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold text-secondary">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Masukkan alamat email..." required style="border-radius: 10px; padding: 12px;">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password (optional on edit) -->
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-bold text-secondary">Kata Sandi Baru <small class="text-muted fw-normal">(Kosongkan jika tidak diubah)</small></label>
                                <div class="position-relative">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan sandi baru jika ingin diubah..." style="border-radius: 10px; padding: 12px 46px 12px 12px;">
                                    <button type="button" id="togglePasswordBtn" class="btn border-0 bg-transparent text-secondary position-absolute top-50 end-0 translate-middle-y me-1 px-2" aria-label="Tampilkan atau sembunyikan kata sandi" style="box-shadow: none;">
                                        <i class="far fa-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Role selection -->
                            <div class="col-md-6">
                                <label for="role" class="form-label fw-bold text-secondary">Level Hak Akses (Role) <span class="text-danger">*</span></label>
                                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required style="border-radius: 10px; padding: 12px;" onchange="toggleUserFields()">
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Pengelola Website)</option>
                                    <option value="superadmin" {{ old('role', $user->role) == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Siswa (User / Pendaftar PPDB)</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- No HP -->
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label fw-bold text-secondary">Nomor Telepon / WhatsApp</label>
                                <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="e.g. 08123456789..." style="border-radius: 10px; padding: 12px;">
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12" id="user-fields-divider">
                                <hr class="my-3 text-muted opacity-25">
                                <h5 class="fw-bold text-primary mb-0"><i class="fas fa-id-card me-2"></i>Informasi Pendaftaran PPDB</h5>
                                <p class="text-muted small mb-0">Isi data tambahan berikut untuk akun pendaftar siswa.</p>
                            </div>

                            <!-- User fields container -->
                            <div class="row g-4 m-0 p-0 w-100" id="user-only-fields">
                                <!-- Tingkatan -->
                                <div class="col-md-6">
                                    <label for="tingkatan" class="form-label fw-bold text-secondary">Tingkatan Sekolah <span class="text-danger">*</span></label>
                                    <select class="form-select @error('tingkatan') is-invalid @enderror" id="tingkatan" name="tingkatan" style="border-radius: 10px; padding: 12px;">
                                        <option value="" disabled>Pilih Tingkatan...</option>
                                        <option value="SMP" {{ old('tingkatan', $user->tingkatan) == 'SMP' ? 'selected' : '' }}>SMP-IT</option>
                                        <option value="MA" {{ old('tingkatan', $user->tingkatan) == 'MA' ? 'selected' : '' }}>MA (Madrasah Aliyah)</option>
                                    </select>
                                    @error('tingkatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Jenis Pendaftaran -->
                                <div class="col-md-6">
                                    <label for="jenis_pendaftaran" class="form-label fw-bold text-secondary">Jenis Jalur Pendaftaran <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_pendaftaran') is-invalid @enderror" id="jenis_pendaftaran" name="jenis_pendaftaran" style="border-radius: 10px; padding: 12px;">
                                        <option value="" disabled>Pilih Jalur...</option>
                                        <option value="Umum" {{ old('jenis_pendaftaran', $user->jenis_pendaftaran) == 'Umum' ? 'selected' : '' }}>Umum</option>
                                        <option value="Beasiswa Prestasi" {{ old('jenis_pendaftaran', $user->jenis_pendaftaran) == 'Beasiswa Prestasi' ? 'selected' : '' }}>Beasiswa Prestasi</option>
                                    </select>
                                    @error('jenis_pendaftaran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Tempat Lahir -->
                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label fw-bold text-secondary">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}" placeholder="Masukkan kota lahir..." style="border-radius: 10px; padding: 12px;">
                                    @error('tempat_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Tanggal Lahir -->
                                <div class="col-md-6">
                                    <label for="tanggal_lahir" class="form-label fw-bold text-secondary">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" style="border-radius: 10px; padding: 12px;">
                                    @error('tanggal_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit / Cancel -->
                            <div class="col-12 mt-5 text-end">
                                <a href="{{ route('admin.users.index', ['tab' => $user->role === 'user' ? 'user' : 'admin']) }}" class="btn btn-light rounded-pill px-4 py-2 me-2 border fw-semibold">Batal</a>
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-semibold shadow-sm">Simpan Perubahan</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleUserFields() {
        const role = document.getElementById('role').value;
        const userFields = document.getElementById('user-only-fields');
        const divider = document.getElementById('user-fields-divider');
        
        const inputs = userFields.querySelectorAll('select, input');
        
        if (role === 'user') {
            userFields.style.display = 'flex';
            divider.style.display = 'block';
            inputs.forEach(input => {
                input.required = true;
            });
        } else {
            userFields.style.display = 'none';
            divider.style.display = 'none';
            inputs.forEach(input => {
                input.required = false;
            });
        }
    }

    // Run on load
    document.addEventListener('DOMContentLoaded', function() {
        toggleUserFields();

        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');

        if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
            togglePasswordBtn.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    togglePasswordIcon.classList.remove('fa-eye');
                    togglePasswordIcon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    togglePasswordIcon.classList.remove('fa-eye-slash');
                    togglePasswordIcon.classList.add('fa-eye');
                }
            });
        }
    });
</script>
@endsection
