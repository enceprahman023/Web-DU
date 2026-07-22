@extends('layouts.admin')

@section('title', 'Manajemen Konten & Galeri')

@section('page-title', 'Manajemen Konten & Galeri')
@section('page-subtitle', 'Kelola foto, video, teks, dan galeri di seluruh halaman website.')

@section('content')
<div class="container-fluid px-4 py-2">
    <!-- Tab Navigation -->
    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <ul class="nav nav-tabs nav-fill border-0 bg-light p-1" style="border-radius: 12px;" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill py-3 fw-bold d-flex align-items-center justify-content-center gap-2 border-0 {{ $activeTab == 'home' ? 'active bg-white shadow-sm text-primary' : 'text-muted' }}" 
                            onclick="window.location.href='?tab=home'">
                        <i class="fas fa-home"></i> <span>Halaman Utama</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill py-3 fw-bold d-flex align-items-center justify-content-center gap-2 border-0 {{ $activeTab == 'pesantren' ? 'active bg-white shadow-sm text-primary' : 'text-muted' }}" 
                            onclick="window.location.href='?tab=pesantren'">
                        <i class="fas fa-school"></i> <span>Tentang Pesantren</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill py-3 fw-bold d-flex align-items-center justify-content-center gap-2 border-0 {{ $activeTab == 'smpit' ? 'active bg-white shadow-sm text-primary' : 'text-muted' }}" 
                            onclick="window.location.href='?tab=smpit'">
                        <i class="fas fa-graduation-cap"></i> <span>SMP-IT</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill py-3 fw-bold d-flex align-items-center justify-content-center gap-2 border-0 {{ $activeTab == 'ma' ? 'active bg-white shadow-sm text-primary' : 'text-muted' }}" 
                            onclick="window.location.href='?tab=ma'">
                        <i class="fas fa-university"></i> <span>MA (Madrasah Aliyah)</span>
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-4">
            @php
                $tabContents = $groupedContents->get($activeTab, collect());
                
                // Define the categories we want to display for the active tab
                $categoriesConfig = [
                    'home' => [
                        'hero' => ['name' => 'Carousel Beranda (Hero)', 'desc' => 'Foto slider besar di bagian atas Halaman Utama.', 'type' => 'collection'],
                        'keunggulan' => ['name' => 'Keunggulan Sekolah', 'desc' => 'Daftar keunggulan sekolah di Halaman Utama (ikon/foto + judul + teks).', 'type' => 'collection'],
                        'info_biaya' => ['name' => 'Informasi Biaya (Pendaftaran/SPP/Brosur)', 'desc' => 'Item biaya pendaftaran, biaya awal masuk, SPP bulanan, dan brosur.', 'type' => 'collection'],
                        'biaya_bulanan' => ['name' => 'Tabel Infaq Bulanan', 'desc' => 'Daftar baris tabel infaq bulanan (Nama Infaq + Nominal angka saja). Total akan dihitung otomatis.', 'type' => 'collection'],
                        'biaya_note' => ['name' => 'Catatan Biaya (Alert)', 'desc' => 'Teks catatan penting di bawah tabel biaya infaq.', 'type' => 'single'],
                        'dokumentasi' => ['name' => 'Galeri Kegiatan (Dokumentasi)', 'desc' => 'Grid dokumentasi foto kegiatan pesantren di bagian bawah.', 'type' => 'collection'],
                        'faq' => ['name' => 'Pertanyaan (FAQ Accordion)', 'desc' => 'Daftar pertanyaan dan jawaban singkat di Halaman Utama.', 'type' => 'collection'],
                        'lokasi' => ['name' => 'Lokasi Pesantren (Maps)', 'desc' => 'Konfigurasi alamat, link Google Maps redirect, dan link embed iframe map.', 'type' => 'single'],
                        'kontak' => ['name' => 'Kontak Footer', 'desc' => 'Informasi kontak di bagian bawah (Alamat, No HP, Email, Sosial Media).', 'type' => 'single']
                    ],
                    'pesantren' => [
                        'visi' => ['name' => 'Visi Pesantren (Teks & Logo)', 'desc' => 'Pernyataan visi, deskripsi tambahan, dan logo/foto visi.', 'type' => 'single'],
                        'visi_point' => ['name' => 'Poin-poin Visi (List)', 'desc' => 'Daftar butir-butir poin visi pesantren.', 'type' => 'collection'],
                        'misi_header' => ['name' => 'Misi Pesantren (Teks & Logo)', 'desc' => 'Pernyataan misi, deskripsi tambahan, dan logo/foto misi.', 'type' => 'single'],
                        'misi' => ['name' => 'Poin-poin Misi (List)', 'desc' => 'Daftar butir-butir poin misi pesantren.', 'type' => 'collection'],
                        'sejarah' => ['name' => 'Sejarah Pesantren', 'desc' => 'Bagian-bagian cerita sejarah pesantren (Awal, Perkembangan, Era Modern).', 'type' => 'collection'],
                        'program_image' => ['name' => 'Gambar & Deskripsi Program Harian', 'desc' => 'Gambar/foto utama dan deskripsi pada halaman Program Harian Santri.', 'type' => 'single'],
                        'program' => ['name' => 'Program Harian Santri (Tabel)', 'desc' => 'Baris data tabel program harian (Waktu + Kegiatan + Keterangan).', 'type' => 'collection'],
                        'sarana' => ['name' => 'Data Lembaga', 'desc' => 'Fasilitas-fasilitas pesantren (Masjid, Asrama, Lapangan, dll).', 'type' => 'collection'],
                        'selayang' => ['name' => 'Selayang Pandang', 'desc' => 'Informasi/artikel selayang pandang mengenai pesantren.', 'type' => 'collection'],
                        'ekskul_pesantren' => ['name' => 'Ekstrakurikuler Pesantren', 'desc' => 'Daftar kegiatan ekskul santri (Tahfidz, Hadrah, Qiroah).', 'type' => 'collection'],
                        'guru_pesantren' => ['name' => 'Profil Guru Pesantren', 'desc' => 'Daftar nama, jabatan, foto, dan tentang guru pesantren.', 'type' => 'collection']
                    ],
                    'smpit' => [
                        'hero' => ['name' => 'Gambar Banner Atas (Hero)', 'desc' => 'Foto latar belakang banner atas profil SMPIT.', 'type' => 'single'],
                        'visi' => ['name' => 'Visi SMPIT', 'desc' => 'Pernyataan visi SMPIT.', 'type' => 'single'],
                        'misi' => ['name' => 'Misi SMPIT', 'desc' => 'Butir-butir misi sekolah SMPIT.', 'type' => 'collection'],
                        'profil_singkat' => ['name' => 'Profil Singkat', 'desc' => 'Foto dan teks deskripsi singkat tentang SMPIT.', 'type' => 'single'],
                        'kepsek' => ['name' => 'Profil Kepala Sekolah', 'desc' => 'Foto, Nama, Jabatan, serta Visi & Misi Kepala Sekolah.', 'type' => 'single'],
                        'ekskul_smp' => ['name' => 'Ekstrakurikuler SMPIT', 'desc' => 'Daftar kegiatan ekskul siswa SMPIT.', 'type' => 'collection'],
                        'prestasi_smp' => ['name' => 'Prestasi SMPIT', 'desc' => 'Daftar prestasi sekolah & siswa SMPIT.', 'type' => 'collection'],
                        'guru_smp' => ['name' => 'Profil Guru SMPIT', 'desc' => 'Daftar nama, mata pelajaran, NIP, email, dan foto guru SMPIT.', 'type' => 'collection'],
                        'kurikulum' => ['name' => 'Kurikulum SMPIT', 'desc' => 'Daftar kurikulum pembelajaran SMPIT.', 'type' => 'collection'],
                        'tenaga_pendidikan' => ['name' => 'Tenaga Kependidikan', 'desc' => 'Daftar staff & tenaga kependidikan SMPIT.', 'type' => 'collection']
                    ],
                    'ma' => [
                        'hero' => ['name' => 'Gambar Banner Atas (Hero)', 'desc' => 'Foto latar belakang banner atas profil MA.', 'type' => 'single'],
                        'visi' => ['name' => 'Visi MA', 'desc' => 'Pernyataan visi MA.', 'type' => 'single'],
                        'misi' => ['name' => 'Misi MA', 'desc' => 'Butir-butir misi sekolah MA.', 'type' => 'collection'],
                        'profil_singkat' => ['name' => 'Profil Singkat', 'desc' => 'Foto dan teks deskripsi singkat tentang MA.', 'type' => 'single'],
                        'kepsek' => ['name' => 'Profil Kepala Sekolah', 'desc' => 'Foto, Nama, Jabatan, serta Visi & Misi Kepala Sekolah.', 'type' => 'single'],
                        'ekskul_ma' => ['name' => 'Ekstrakurikuler MA', 'desc' => 'Daftar kegiatan ekskul siswa MA.', 'type' => 'collection'],
                        'prestasi_ma' => ['name' => 'Prestasi MA', 'desc' => 'Daftar prestasi sekolah & siswa MA.', 'type' => 'collection'],
                        'guru_ma' => ['name' => 'Profil Guru MA', 'desc' => 'Daftar nama, mata pelajaran, NIP, email, dan foto guru MA.', 'type' => 'collection'],
                        'kurikulum' => ['name' => 'Kurikulum MA', 'desc' => 'Daftar kurikulum pembelajaran MA.', 'type' => 'collection'],
                        'tenaga_pendidikan' => ['name' => 'Tenaga Kependidikan', 'desc' => 'Daftar staff & tenaga kependidikan MA.', 'type' => 'collection']
                    ]
                ];

                $activeConfigs = $categoriesConfig[$activeTab] ?? [];
            @endphp

            @if(count($activeConfigs) > 0)
                @foreach($activeConfigs as $catKey => $catInfo)
                    @php
                        $catItems = $tabContents->where('category', $catKey)->sortBy('order');
                        $isSingle = $catInfo['type'] == 'single';
                        $hasData = $catItems->count() > 0;
                    @endphp
                    
                    <div class="mb-5 p-4 bg-white rounded-3 border border-light shadow-sm" style="border-radius: 12px;">
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 pb-3 border-bottom">
                            <div>
                                <h4 class="fw-bold text-dark mb-1">
                                    {{ $catInfo['name'] }}
                                    @if($isSingle)
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill small ms-2" style="font-size: 0.7rem; font-weight: 500;">Single Block</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary rounded-pill small ms-2" style="font-size: 0.7rem; font-weight: 500;">List / Gallery</span>
                                    @endif
                                </h4>
                                <p class="text-muted mb-0 small">{{ $catInfo['desc'] }}</p>
                            </div>
                            
                            @if(!$isSingle || !$hasData)
                                <a href="{{ route('admin.page-contents.create', ['page' => $activeTab, 'category' => $catKey]) }}" 
                                   class="btn btn-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 fw-semibold shadow-sm transition-all" style="font-size: 0.85rem;">
                                    <i class="fas fa-plus"></i> 
                                    <span>Tambah Konten</span>
                                </a>
                            @endif
                        </div>

                        @if($hasData)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light text-secondary small text-uppercase">
                                        <tr>
                                            <th style="width: 60px;" class="text-center">Urutan</th>
                                            <th style="width: 100px;">Gambar</th>
                                            <th>Judul / Teks Utama</th>
                                            <th>Subjudul / Info</th>
                                            <th>Keterangan / Konten</th>
                                            <th style="width: 100px;" class="text-center">Status</th>
                                            <th style="width: 150px;" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($catItems as $item)
                                            <tr>
                                                <td class="text-center fw-bold text-muted">{{ $item->order }}</td>
                                                <td>
                                                    @if($item->image)
                                                        <div class="rounded overflow-hidden border shadow-sm" style="width: 80px; height: 60px;">
                                                            <img src="{{ asset('storage/' . $item->image) }}" class="w-100 h-100" style="object-fit: cover;" alt="Thumbnail">
                                                        </div>
                                                    @else
                                                        <div class="rounded bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 80px; height: 60px;">
                                                            <i class="fas fa-image fa-lg"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark">{{ $item->title ?? '-' }}</div>
                                                </td>
                                                <td>
                                                    <div class="small text-muted">{{ $item->subtitle ?? '-' }}</div>
                                                    @if($item->extra_1)
                                                        <div class="small text-primary mt-1" style="font-size: 0.75rem;"><i class="fas fa-info-circle me-1"></i>{{ $item->extra_1 }}</div>
                                                    @endif
                                                    @if($item->extra_2)
                                                        <div class="small text-secondary" style="font-size: 0.75rem;"><i class="fas fa-id-card me-1"></i>{{ $item->extra_2 }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="text-muted small" style="max-width: 300px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                                        {{ $item->content ?? '-' }}
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if($item->status == 'active')
                                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.75rem;">Aktif</span>
                                                    @else
                                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.75rem;">Nonaktif</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a href="{{ route('admin.page-contents.edit', $item->id) }}" 
                                                           class="btn btn-outline-primary btn-sm rounded-circle d-flex align-items-center justify-content-center" 
                                                           style="width: 34px; height: 34px;" title="Edit">
                                                            <i class="fas fa-edit small"></i>
                                                        </a>
                                                        <form action="{{ route('admin.page-contents.destroy', $item->id) }}" 
                                                              method="POST" 
                                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus konten ini?')" 
                                                              class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-outline-danger btn-sm rounded-circle d-flex align-items-center justify-content-center" 
                                                                    style="width: 34px; height: 34px;" title="Hapus">
                                                                <i class="fas fa-trash-alt small"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    @if($catKey === 'biaya_bulanan')
                                        @php
                                            $adminTotalInfaq = 0;
                                            foreach($catItems as $item) {
                                                $cleanSub = preg_replace('/[^0-9]/', '', $item->subtitle);
                                                if (is_numeric($cleanSub) && $cleanSub !== '') {
                                                    $adminTotalInfaq += (float)$cleanSub;
                                                }
                                            }
                                        @endphp
                                        <tfoot class="table-light">
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold text-secondary">Total Biaya Bulanan (Infaq):</td>
                                                <td colspan="4" class="text-start fw-bold text-success" style="font-size: 1.05rem;">
                                                    Rp {{ number_format($adminTotalInfaq, 0, ',', '.') }},-
                                                </td>
                                            </tr>
                                        </tfoot>
                                    @endif
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5 text-muted bg-light rounded-3">
                                <i class="fas fa-folder-open fa-3x mb-3 text-black-50"></i>
                                <h5>Belum Ada Konten</h5>
                                <p class="mb-0">Silakan klik tombol "Tambah Konten" di atas untuk mengisi bagian ini.</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                    <h5>Konfigurasi Tab Salah</h5>
                    <p>Tab "{{ $activeTab }}" tidak terdaftar dalam sistem.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
