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
    <h1>Formulir Data Diri</h1>
    <p>Lengkapi formulir pendaftaran di bawah ini untuk proses verifikasi berkas.</p>
</div>

<div class="form-card">
    <h3 class="mb-4"><i class="fas fa-user-edit text-success me-2"></i>Data Pribadi Calon Siswa</h3>

    <form action="{{ route('user.formulir.update') }}" method="POST">
        @csrf
        
        <div class="form-grid">
            
            <!-- Nama Lengkap -->
            <div class="form-group-modern">
                <label for="name"><i class="fas fa-address-card"></i> Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap" required>
            </div>

            <!-- Email (Read-Only) -->
            <div class="form-group-modern">
                <label for="email"><i class="fas fa-envelope"></i> Email (Akun Login)</label>
                <input type="email" id="email" value="{{ $user->email }}" readonly disabled title="Email login tidak dapat diubah">
            </div>

            <!-- Tingkatan (Read-Only) -->
            <div class="form-group-modern">
                <label for="tingkatan"><i class="fas fa-graduation-cap"></i> Tingkatan</label>
                <select id="tingkatan" disabled>
                    <option value="smp-it" {{ $user->tingkatan === 'smp-it' ? 'selected' : '' }}>SMP-IT</option>
                    <option value="ma" {{ $user->tingkatan === 'ma' ? 'selected' : '' }}>MA</option>
                </select>
            </div>

            <!-- Jenis Pendaftaran (Read-Only) -->
            <div class="form-group-modern">
                <label for="jenis_pendaftaran"><i class="fas fa-clipboard-list"></i> Jenis Pendaftaran</label>
                <select id="jenis_pendaftaran" disabled>
                    <option value="baru" {{ $user->jenis_pendaftaran === 'baru' ? 'selected' : '' }}>Siswa Baru</option>
                    <option value="pindahan" {{ $user->jenis_pendaftaran === 'pindahan' ? 'selected' : '' }}>Siswa Pindahan</option>
                </select>
            </div>

            <!-- Nomor HP -->
            <div class="form-group-modern">
                <label for="no_hp"><i class="fas fa-phone"></i> Nomor HP / WhatsApp</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 08123456789" required>
            </div>

            <!-- Asal Sekolah -->
            <div class="form-group-modern">
                <label for="asal_sekolah"><i class="fas fa-school"></i> Asal Sekolah (SD/MI/SMP/MTs)</label>
                <input type="text" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah', $user->asal_sekolah) }}" placeholder="Masukkan asal sekolah sebelumnya" required>
            </div>

            <!-- Tempat Lahir -->
            <div class="form-group-modern">
                <label for="tempat_lahir"><i class="fas fa-map-marker-alt"></i> Tempat Lahir</label>
                <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}" placeholder="Masukkan kota lahir" required>
            </div>

            <!-- Tanggal Lahir -->
            <div class="form-group-modern">
                <label for="tanggal_lahir"><i class="fas fa-calendar-day"></i> Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" required>
            </div>

            <!-- Nama Orang Tua -->
            <div class="form-group-modern form-grid-full">
                <label for="nama_ortu"><i class="fas fa-user-friends"></i> Nama Orang Tua / Wali</label>
                <input type="text" id="nama_ortu" name="nama_ortu" value="{{ old('nama_ortu', $user->nama_ortu) }}" placeholder="Masukkan nama ayah, ibu, atau wali" required>
            </div>

            <!-- Alamat Lengkap -->
            <div class="form-group-modern form-grid-full">
                <label for="alamat"><i class="fas fa-map-marked-alt"></i> Alamat Lengkap Tempat Tinggal</label>
                <textarea id="alamat" name="alamat" rows="4" placeholder="Ketik alamat lengkap beserta RT/RW, Dusun, Desa/Kelurahan, Kecamatan, Kabupaten/Kota, dan Provinsi" required>{{ old('alamat', $user->alamat) }}</textarea>
            </div>

        </div>

        <div class="mt-4 text-end">
            <button type="submit" class="btn-primary-modern">
                <i class="fas fa-save"></i> Simpan Formulir Pendaftaran
            </button>
        </div>

    </form>
</div>

@endsection
