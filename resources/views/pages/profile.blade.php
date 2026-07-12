@extends('layouts.user')

@section('content')

{{-- Alert Sukses / Error --}}
@if(session('success'))
    <div class="alert-dashboard alert-dashboard-success">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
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
    <h1>Edit Profil & Akun</h1>
    <p>Perbarui informasi akun login Anda seperti nama, email, dan kata sandi di sini.</p>
</div>

<div class="form-card">
    <h3 class="mb-4"><i class="fas fa-user-cog text-success me-2"></i>Pengaturan Akun</h3>

    <form action="{{ route('user.profile.update') }}" method="POST">
        @csrf
        
        <div class="form-grid">
            
            <!-- Nama Lengkap -->
            <div class="form-group-modern">
                <label for="name"><i class="fas fa-user"></i> Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap" required>
            </div>

            <!-- Email -->
            <div class="form-group-modern">
                <label for="email"><i class="fas fa-envelope"></i> Email (Akun Login)</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Masukkan email aktif" required>
            </div>

            <!-- Password Baru -->
            <div class="form-group-modern">
                <label for="password"><i class="fas fa-key"></i> Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                <div class="position-relative">
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi baru (min. 6 karakter)" class="w-100 pe-5">
                    <i class="fas fa-eye toggle-password" style="position: absolute; right: 18px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--gray-text);"></i>
                </div>
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group-modern">
                <label for="password_confirmation"><i class="fas fa-key"></i> Konfirmasi Kata Sandi Baru</label>
                <div class="position-relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru" class="w-100 pe-5">
                    <i class="fas fa-eye toggle-password" style="position: absolute; right: 18px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--gray-text);"></i>
                </div>
            </div>

        </div>

        <div class="mt-4 text-end">
            <button type="submit" class="btn-primary-modern">
                <i class="fas fa-save"></i> Simpan Perubahan Profil
            </button>
        </div>

    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Password Visibility Toggle
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                if (input.type === 'password') {
                    input.type = 'text';
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
                }
            });
        });
    });
</script>

@endsection
