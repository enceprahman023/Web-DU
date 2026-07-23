@extends('layouts.admin')

@section('title', 'Kelola Akun')

@section('page-title', 'Kelola Akun')
@section('page-subtitle', 'Kelola data akun administrator, staf, dan akun pendaftar siswa (user).')

@push('styles')
<style>
    /* Styling responsif untuk tab navigation */
    .custom-nav-tabs {
        min-width: 320px;
    }
    
    @media (max-width: 576px) {
        .card-header-flex {
            padding-left: 12px !important;
            padding-right: 12px !important;
            padding-top: 16px !important;
        }
        .card-header-flex > div {
            flex-direction: column;
            align-items: stretch !important;
            gap: 12px !important;
        }
        .custom-nav-tabs {
            min-width: unset !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .custom-nav-tabs .nav-link {
            padding: 8px 10px !important;
            font-size: 0.85rem !important;
            gap: 4px !important;
        }
        .btn-add-account {
            width: 100% !important;
            justify-content: center !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 py-2">
    
    <!-- Error Alert (jika ada, misalnya gagal menghapus diri sendiri) -->
    @if(session('error'))
        <div class="alert alert-danger border-0 alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius: 12px;">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-3 fa-lg"></i>
                <div>
                    <strong>Pemberitahuan:</strong> {{ session('error') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <!-- Tab Navigation Header -->
        <div class="card-header bg-white border-0 pt-4 px-4 card-header-flex">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <ul class="nav nav-tabs nav-fill border-0 bg-light p-1 flex-grow-1 flex-md-grow-0 custom-nav-tabs" style="border-radius: 12px;" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill py-2.5 fw-bold d-flex align-items-center justify-content-center gap-2 border-0 {{ $activeTab == 'admin' ? 'active bg-white shadow-sm text-primary' : 'text-muted' }}" 
                                onclick="window.location.href='?tab=admin'">
                            <i class="fas fa-user-shield"></i> <span>Admin & Staff</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill py-2.5 fw-bold d-flex align-items-center justify-content-center gap-2 border-0 {{ $activeTab == 'user' ? 'active bg-white shadow-sm text-primary' : 'text-muted' }}" 
                                onclick="window.location.href='?tab=user'">
                            <i class="fas fa-user-graduate"></i> <span>Siswa (User)</span>
                        </button>
                    </li>
                </ul>

                <a href="{{ route('admin.users.create') }}" 
                   class="btn btn-primary rounded-pill px-4 py-2.5 d-inline-flex align-items-center gap-2 fw-semibold shadow-sm transition-all btn-add-account" style="font-size: 0.9rem;">
                    <i class="fas fa-user-plus"></i> 
                    <span>Tambah Akun Baru</span>
                </a>
            </div>
        </div>
        
        <!-- Tab Content Body -->
        <div class="card-body p-4">
            @if($activeTab == 'admin')
                <!-- TAB ADMIN & STAFF -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-secondary small text-uppercase">
                            <tr>
                                <th style="width: 60px;" class="text-center">No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Level Hak Akses (Role)</th>
                                <th>No. Telepon / WA</th>
                                <th>Dibuat Pada</th>
                                <th style="width: 150px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($admins as $index => $admin)
                                <tr>
                                    <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-3 shadow-sm" style="width: 38px; height: 38px; font-size: 14px;">
                                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $admin->name }}</div>
                                                @if($admin->id === auth()->id())
                                                    <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 9px; font-weight: 600;">Sedang Aktif</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="text-muted">{{ $admin->email }}</span></td>
                                    <td>
                                        @if($admin->role == 'superadmin')
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">Super Admin</span>
                                        @else
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">Admin</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $admin->no_hp ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <div class="small text-muted">{{ $admin->created_at->format('d M Y') }}</div>
                                        <div class="small text-black-50" style="font-size: 10px;">{{ $admin->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.users.edit', $admin->id) }}" 
                                               class="btn btn-outline-primary btn-sm rounded-circle d-flex align-items-center justify-content-center" 
                                               style="width: 34px; height: 34px;" title="Edit Akun">
                                                <i class="fas fa-edit small"></i>
                                            </a>
                                            
                                            @if($admin->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $admin->id) }}" 
                                                      method="POST" 
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun admin ini?')" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger btn-sm rounded-circle d-flex align-items-center justify-content-center" 
                                                            style="width: 34px; height: 34px;" title="Hapus Akun">
                                                        <i class="fas fa-trash-alt small"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-outline-secondary btn-sm rounded-circle d-flex align-items-center justify-content-center disabled" 
                                                        style="width: 34px; height: 34px; opacity: 0.5;" title="Tidak dapat menghapus diri sendiri" disabled>
                                                    <i class="fas fa-trash-alt small"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-user-shield fa-3x mb-3 text-black-50"></i>
                                        <h5>Belum Ada Akun Admin</h5>
                                        <p class="mb-0 small text-black-50">Silakan klik "Tambah Akun Baru" di atas untuk menambahkan admin baru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <!-- TAB USER (SISWA/PENDAFTAR) -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-secondary small text-uppercase">
                            <tr>
                                <th style="width: 60px;" class="text-center">No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>No. HP / WA</th>
                                <th class="text-center">Tingkatan</th>
                                <th>Jenis Pendaftaran</th>
                                <th>TTL / Asal</th>
                                <th style="width: 150px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $user)
                                <tr>
                                    <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold me-3 shadow-sm" style="width: 38px; height: 38px; font-size: 14px;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                                                <small class="text-muted" style="font-size: 10px;">Terdaftar: {{ $user->created_at->format('d/m/Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="text-muted">{{ $user->email }}</span></td>
                                    <td>
                                        @if($user->no_hp)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $user->no_hp) }}" target="_blank" class="text-decoration-none text-muted">
                                                <i class="fab fa-whatsapp text-success me-1"></i>{{ $user->no_hp }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($user->tingkatan == 'MA')
                                            <span class="badge bg-purple-subtle text-purple rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px; background-color: #f3e8ff; color: #7e22ce;">MA</span>
                                        @elseif($user->tingkatan == 'SMP')
                                            <span class="badge bg-info-subtle text-info rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">SMP-IT</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->jenis_pendaftaran)
                                            <span class="text-dark small fw-medium">{{ $user->jenis_pendaftaran }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->tempat_lahir || $user->tanggal_lahir)
                                            <div class="small text-dark">{{ $user->tempat_lahir ?? '-' }}</div>
                                            <div class="small text-muted" style="font-size: 11px;">
                                                {{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('d M Y') : '' }}
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.users.edit', $user->id) }}" 
                                               class="btn btn-outline-primary btn-sm rounded-circle d-flex align-items-center justify-content-center" 
                                               style="width: 34px; height: 34px;" title="Edit Akun">
                                                <i class="fas fa-edit small"></i>
                                            </a>
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pendaftar ini?')" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger btn-sm rounded-circle d-flex align-items-center justify-content-center" 
                                                        style="width: 34px; height: 34px;" title="Hapus Akun">
                                                    <i class="fas fa-trash-alt small"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-user-graduate fa-3x mb-3 text-black-50"></i>
                                        <h5>Belum Ada Akun Pendaftar (Siswa)</h5>
                                        <p class="mb-0 small text-black-50">Siswa baru akan terdaftar otomatis saat mendaftar melalui form registrasi PPDB.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
