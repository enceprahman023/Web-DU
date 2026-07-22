@extends('layouts.admin')

@section('title', 'Ubah Konten')

@section('page-title', 'Ubah Konten')
@section('page-subtitle', 'Ubah data teks dan foto yang sudah tersimpan.')

@section('content')
<div class="container-fluid px-4 py-2">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="mb-4">
                <a href="{{ route('admin.page-contents.index', ['tab' => $content->page]) }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold btn-back-modern d-inline-flex align-items-center gap-2">
                    <i class="fas fa-arrow-left text-primary transition-arrow"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-5">
                    <h3 class="fw-bold text-dark mb-0">Form Ubah Konten</h3>
                    <p class="text-muted small mb-0">Ubah data di bawah. Kosongkan unggah gambar jika tidak ingin mengubah gambar saat ini.</p>
                </div>
                
                <div class="card-body px-5 py-4">
                    <form action="{{ route('admin.page-contents.update', $content->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4">
                            <!-- Page Selection -->
                            <div class="col-md-6">
                                <label for="page" class="form-label fw-bold text-secondary">Halaman Target <span class="text-danger">*</span></label>
                                <select class="form-select @error('page') is-invalid @enderror" id="page" name="page" required style="border-radius: 10px; padding: 12px;">
                                    <option value="home" {{ $content->page == 'home' ? 'selected' : '' }}>Halaman Utama (Home)</option>
                                    <option value="pesantren" {{ $content->page == 'pesantren' ? 'selected' : '' }}>Tentang Pesantren</option>
                                    <option value="smpit" {{ $content->page == 'smpit' ? 'selected' : '' }}>SMP-IT</option>
                                    <option value="ma" {{ $content->page == 'ma' ? 'selected' : '' }}>MA (Madrasah Aliyah)</option>
                                </select>
                                @error('page')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category Selection -->
                            <div class="col-md-6">
                                <label for="category" class="form-label fw-bold text-secondary">Kategori Konten <span class="text-danger">*</span></label>
                                <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required style="border-radius: 10px; padding: 12px;">
                                    <!-- Options will be populated via JavaScript -->
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <!-- Title -->
                            <div class="col-12">
                                <label for="title" class="form-label fw-bold text-secondary" id="label-title">Judul Utama / Nama</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $content->title) }}" placeholder="Masukkan judul..." style="border-radius: 10px; padding: 12px;">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Subtitle -->
                            <div class="col-12">
                                <label for="subtitle" class="form-label fw-bold text-secondary" id="label-subtitle">Subjudul / Jabatan</label>
                                <input type="text" class="form-control @error('subtitle') is-invalid @enderror" id="subtitle" name="subtitle" value="{{ old('subtitle', $content->subtitle) }}" placeholder="Masukkan subjudul..." style="border-radius: 10px; padding: 12px;">
                                @error('subtitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Content/Description -->
                            <div class="col-12">
                                <label for="content" class="form-label fw-bold text-secondary" id="label-content">Deskripsi / Konten Teks</label>
                                <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="5" placeholder="Tulis deskripsi konten..." style="border-radius: 10px; padding: 12px;">{{ old('content', $content->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Custom Metadata Fields (Extra 1 & 2) -->
                            <div class="col-md-6" id="wrapper-extra1">
                                <label for="extra_1" class="form-label fw-bold text-secondary" id="label-extra1">Metadata 1</label>
                                <input type="text" class="form-control @error('extra_1') is-invalid @enderror" id="extra_1" name="extra_1" value="{{ old('extra_1', $content->extra_1) }}" placeholder="Info tambahan..." style="border-radius: 10px; padding: 12px;">
                                <select class="form-select" id="extra_1_select" style="border-radius: 10px; padding: 12px; display: none;">
                                    <option value="dot" {{ old('extra_1', $content->extra_1) === 'dot' ? 'selected' : '' }}>Titik / Bulatan (Bullet)</option>
                                    <option value="number" {{ old('extra_1', $content->extra_1) === 'number' ? 'selected' : '' }}>Angka / Nomor (Numbered)</option>
                                </select>
                                <div class="form-text small text-muted" id="help-extra1"></div>
                                @error('extra_1')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6" id="wrapper-extra2">
                                <label for="extra_2" class="form-label fw-bold text-secondary" id="label-extra2">Metadata 2</label>
                                <input type="text" class="form-control @error('extra_2') is-invalid @enderror" id="extra_2" name="extra_2" value="{{ old('extra_2', $content->extra_2) }}" placeholder="Info tambahan..." style="border-radius: 10px; padding: 12px;">
                                <div class="form-text small text-muted" id="help-extra2"></div>
                                @error('extra_2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Image Upload & Preview -->
                            <div class="col-12" id="wrapper-image">
                                <label class="form-label fw-bold text-secondary">Unggah Gambar / Foto</label>
                                <div class="upload-simple" onclick="document.getElementById('image').click()">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                                    <p class="mb-1 text-dark fw-semibold">Pilih file baru untuk mengganti gambar saat ini</p>
                                    <p class="mb-0 text-muted small">Maksimal ukuran file 2MB (JPG, JPEG, PNG)</p>
                                </div>
                                <input type="file" id="image" name="image" class="d-none" accept="image/*" onchange="previewImage(this)">
                                
                                <!-- Current Image Info -->
                                <div class="preview-wrapper mt-3 {{ $content->image ? '' : 'd-none' }}" id="imagePreviewContainer">
                                    <div class="rounded overflow-hidden border shadow-sm" style="width: 150px; height: 110px;">
                                        <img id="imagePreview" src="{{ $content->image ? asset('storage/' . $content->image) : '' }}" class="w-100 h-100" style="object-fit: cover;" alt="Preview">
                                    </div>
                                    <div class="file-details">
                                        <div class="file-name" id="previewFileName">Gambar Saat Ini</div>
                                        <div class="file-meta" id="previewFileSize">Sudah tersimpan di server</div>
                                        <button type="button" class="btn btn-sm btn-danger mt-2 rounded-pill px-3" onclick="removeImage()">
                                            <i class="fas fa-trash-alt me-1"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                                @error('image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Display Order & Status -->
                            <div class="col-md-6">
                                <label for="order" class="form-label fw-bold text-secondary">Urutan Tampilan</label>
                                <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $content->order) }}" style="border-radius: 10px; padding: 12px;">
                                <div class="form-text small">Nomor urut tampilan di halaman web (angka lebih kecil muncul lebih awal).</div>
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label fw-bold text-secondary">Status Konten</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" style="border-radius: 10px; padding: 12px;">
                                    <option value="active" {{ $content->status == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ $content->status == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit / Cancel -->
                            <div class="col-12 mt-5 text-end">
                                <a href="{{ route('admin.page-contents.index', ['tab' => $content->page]) }}" class="btn btn-light rounded-pill px-4 py-2 me-2 border fw-semibold">Batal</a>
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
    // Category mapping config
    const categoryMap = {
        home: [
            { val: 'hero', text: 'Carousel Beranda (Hero)', fields: { title: 'Judul Utama', subtitle: 'Subjudul', content: 'Deskripsi Carousel', extra1: '', extra2: '' } },
            { val: 'dokumentasi', text: 'Galeri Kegiatan (Dokumentasi)', fields: { title: 'Judul Dokumentasi', subtitle: '', content: 'Deskripsi Kegiatan', extra1: '', extra2: '' } },
            { val: 'keunggulan', text: 'Keunggulan Sekolah', fields: { title: 'Judul Keunggulan', subtitle: '', content: 'Deskripsi Keunggulan', extra1: '', extra2: '' } },
            { val: 'info_biaya', text: 'Informasi Biaya (Pendaftaran/SPP/Brosur)', fields: { title: 'Nama Biaya (e.g. Biaya Pendaftaran)', subtitle: '', content: 'Deskripsi Biaya', extra1: 'Link Brosur (Opsional)', extra2: '' } },
            { val: 'biaya_bulanan', text: 'Tabel Infaq Bulanan', fields: { title: 'Nama Infaq (e.g. Infaq Pendidikan)', subtitle: 'Nominal Angka saja (e.g. 500000)', content: '', extra1: 'Satuan Waktu (e.g. / bulan)', extra2: '' } },
            { val: 'biaya_note', text: 'Catatan Penting Biaya (Alert Box)', fields: { title: 'Judul Catatan (e.g. Informasi Penting)', subtitle: '', content: 'Isi Catatan Penting', extra1: '', extra2: '' } },
            { val: 'faq', text: 'Pertanyaan (FAQ Accordion)', fields: { title: 'Pertanyaan', subtitle: '', content: 'Jawaban', extra1: '', extra2: '' } },
            { val: 'lokasi', text: 'Lokasi Pesantren (Maps)', fields: { title: 'Judul (e.g. Lokasi Pesantren)', subtitle: 'Alamat Lengkap', content: 'Deskripsi Lokasi / Keterangan', extra1: 'Link Google Maps (Redirect)', extra2: 'Link Embed Iframe Maps (src)' } },
            { val: 'kontak', text: 'Kontak Footer', fields: { title: 'Alamat Lengkap', subtitle: 'Nomor Telepon/WA', content: 'Slogan / Info Sampingan', extra1: 'Alamat Email', extra2: 'Sosmed: fb_url|twitter_url|ig_url|yt_url' } }
        ],
        pesantren: [
            { val: 'visi', text: 'Visi Pesantren (Teks & Logo)', fields: { title: 'Pernyataan Visi', subtitle: '', content: 'Deskripsi Tambahan Visi', extra1: '', extra2: '' } },
            { val: 'visi_point', text: 'Poin Visi (List)', fields: { title: 'Butir Poin Visi', subtitle: '', content: '', extra1: '', extra2: '' } },
            { val: 'misi_header', text: 'Misi Pesantren (Teks & Logo)', fields: { title: 'Pernyataan Misi', subtitle: '', content: 'Deskripsi Tambahan Misi', extra1: '', extra2: '' } },
            { val: 'misi', text: 'Poin Misi (List)', fields: { title: 'Butir Poin Misi', subtitle: '', content: '', extra1: '', extra2: '' } },
            { val: 'sejarah', text: 'Sejarah Pesantren', fields: { title: 'Judul Bab Sejarah', subtitle: '', content: 'Isi Sejarah Detail', extra1: '', extra2: '' } },
            { val: 'program_image', text: 'Gambar & Deskripsi Program Harian', fields: { title: 'Deskripsi Jadwal Harian', subtitle: '', content: '', extra1: '', extra2: '' } },
            { val: 'program', text: 'Program Harian Santri (Tabel)', fields: { title: 'Waktu (e.g. 04:30)', subtitle: 'Nama Kegiatan (e.g. Shalat Subuh)', content: 'Keterangan Kegiatan', extra1: '', extra2: '' } },
            { val: 'sarana', text: 'Data Lembaga', fields: { title: 'Nama Fasilitas', subtitle: '', content: 'Deskripsi Fasilitas', extra1: '', extra2: '' } },
            { val: 'selayang', text: 'Selayang Pandang', fields: { title: 'Judul Konten', subtitle: '', content: 'Deskripsi / Detail Konten', extra1: '', extra2: '' } },
            { val: 'ekskul_pesantren', text: 'Ekstrakurikuler Pesantren', fields: { title: 'Nama Ekskul', subtitle: '', content: 'Deskripsi Ekskul', extra1: '', extra2: '' } },
            { val: 'guru_pesantren', text: 'Profil Guru Pesantren', fields: { title: 'Nama Lengkap Guru', subtitle: 'Jabatan / Mata Pelajaran', content: '', extra1: 'Email', extra2: 'NIP' } }
        ],
        smpit: [
            { val: 'hero', text: 'Gambar Banner Atas (Hero)', fields: { title: 'Judul Banner', subtitle: 'Subjudul Banner', content: '', extra1: '', extra2: '' } },
            { val: 'visi', text: 'Visi SMPIT', fields: { title: 'Visi Teks', subtitle: '', content: '', extra1: '', extra2: '' } },
            { val: 'misi', text: 'Misi SMPIT', fields: { title: 'Butir Misi', subtitle: '', content: '', extra1: '', extra2: '' } },
            { val: 'profil_singkat', text: 'Profil Singkat', fields: { title: 'Judul Profil', subtitle: '', content: 'Isi Deskripsi Profil', extra1: '', extra2: '' } },
            { val: 'kepsek', text: 'Profil Kepala Sekolah', fields: { title: 'Nama Lengkap Kepsek', subtitle: 'Jabatan Kepsek', content: '', extra1: 'Visi Kepsek (Pemisah | jika > 1)', extra2: 'Misi Kepsek (Pemisah | jika > 1)' } },
            { val: 'ekskul_smp', text: 'Ekstrakurikuler SMPIT', fields: { title: 'Nama Ekskul', subtitle: '', content: 'Deskripsi Ekskul', extra1: '', extra2: '' } },
            { val: 'prestasi_smp', text: 'Prestasi SMPIT', fields: { title: 'Nama Prestasi', subtitle: '', content: 'Deskripsi Prestasi', extra1: '', extra2: '' } },
            { val: 'guru_smp', text: 'Profil Guru SMPIT', fields: { title: 'Nama Lengkap Guru', subtitle: 'Mata Pelajaran', content: '', extra1: 'Email', extra2: 'NIP' } },
            { val: 'kurikulum', text: 'Kurikulum SMPIT', fields: { title: 'Judul Kurikulum', subtitle: '', content: 'Poin-Poin Kurikulum (Tulis per baris)', extra1: 'Jenis List (Tulis: dot ATAU number)', extra2: '' } },
            { val: 'tenaga_pendidikan', text: 'Tenaga Kependidikan', fields: { title: 'Kelompok/Divisi Staf', subtitle: '', content: 'Poin Nama Staf (Tulis per baris)', extra1: 'Jenis List (Tulis: dot ATAU number)', extra2: '' } }
        ],
        ma: [
            { val: 'hero', text: 'Gambar Banner Atas (Hero)', fields: { title: 'Judul Banner', subtitle: 'Subjudul Banner', content: '', extra1: '', extra2: '' } },
            { val: 'visi', text: 'Visi MA', fields: { title: 'Visi Teks', subtitle: '', content: '', extra1: '', extra2: '' } },
            { val: 'misi', text: 'Misi MA', fields: { title: 'Butir Misi', subtitle: '', content: '', extra1: '', extra2: '' } },
            { val: 'profil_singkat', text: 'Profil Singkat', fields: { title: 'Judul Profil', subtitle: '', content: 'Isi Deskripsi Profil', extra1: '', extra2: '' } },
            { val: 'kepsek', text: 'Profil Kepala Sekolah', fields: { title: 'Nama Lengkap Kepsek', subtitle: 'Jabatan Kepsek', content: '', extra1: 'Visi Kepsek (Pemisah | jika > 1)', extra2: 'Misi Kepsek (Pemisah | jika > 1)' } },
            { val: 'ekskul_ma', text: 'Ekstrakurikuler MA', fields: { title: 'Nama Ekskul', subtitle: '', content: 'Deskripsi Ekskul', extra1: '', extra2: '' } },
            { val: 'prestasi_ma', text: 'Prestasi MA', fields: { title: 'Nama Prestasi', subtitle: '', content: 'Deskripsi Prestasi', extra1: '', extra2: '' } },
            { val: 'guru_ma', text: 'Profil Guru MA', fields: { title: 'Nama Lengkap Guru', subtitle: 'Mata Pelajaran', content: '', extra1: 'Email', extra2: 'NIP' } },
            { val: 'kurikulum', text: 'Kurikulum MA', fields: { title: 'Judul Kurikulum', subtitle: '', content: 'Poin-Poin Kurikulum (Tulis per baris)', extra1: 'Jenis List (Tulis: dot ATAU number)', extra2: '' } },
            { val: 'tenaga_pendidikan', text: 'Tenaga Kependidikan', fields: { title: 'Kelompok/Divisi Staf', subtitle: '', content: 'Poin Nama Staf (Tulis per baris)', extra1: 'Jenis List (Tulis: dot ATAU number)', extra2: '' } }
        ]
    };

    // Prefill config from database record
    const currentCategory = "{{ $content->category }}";

    function updateCategories() {
        const pageSelect = document.getElementById('page');
        const catSelect = document.getElementById('category');
        const selectedPage = pageSelect.value;
        
        // Clear previous options
        catSelect.innerHTML = '';
        
        const categories = categoryMap[selectedPage] || [];
        categories.forEach(cat => {
            const opt = document.createElement('option');
            opt.value = cat.val;
            opt.textContent = cat.text;
            if (cat.val === currentCategory) {
                opt.selected = true;
            }
            catSelect.appendChild(opt);
        });

        // Trigger dynamic field labels
        updateFieldLabels();
    }

    function updateFieldLabels() {
        const pageVal = document.getElementById('page').value;
        const catVal = document.getElementById('category').value;
        
        const categories = categoryMap[pageVal] || [];
        const currentCat = categories.find(c => c.val === catVal);
        
        if (currentCat && currentCat.fields) {
            const f = currentCat.fields;
            
            // Adjust labels or hide/show input fields
            document.getElementById('label-title').textContent = f.title || 'Judul Utama';
            
            if (f.subtitle) {
                document.getElementById('subtitle').parentElement.style.display = 'block';
                document.getElementById('label-subtitle').textContent = f.subtitle;
            } else {
                document.getElementById('subtitle').parentElement.style.display = 'none';
            }

            if (f.content !== undefined) {
                if (f.content) {
                    document.getElementById('content').parentElement.style.display = 'block';
                    document.getElementById('label-content').textContent = f.content;
                } else {
                    document.getElementById('content').parentElement.style.display = 'none';
                }
            } else {
                document.getElementById('content').parentElement.style.display = 'block';
                document.getElementById('label-content').textContent = 'Deskripsi / Konten Teks';
            }

            if (f.extra1) {
                document.getElementById('wrapper-extra1').style.display = 'block';
                document.getElementById('label-extra1').textContent = f.extra1;
                let helpText1 = "";
                if (catVal === 'lokasi') {
                    helpText1 = "Masukkan URL Google Maps biasa untuk tombol redirect (misal: https://maps.app.goo.gl/... atau https://google.com/maps/place/...)";
                }
                document.getElementById('help-extra1').textContent = helpText1;

                // Toggle select dropdown vs text input for Kurikulum / Tenaga Kependidikan
                if (catVal === 'kurikulum' || catVal === 'tenaga_pendidikan') {
                    document.getElementById('extra_1').style.display = 'none';
                    document.getElementById('extra_1_select').style.display = 'block';
                    // set default input to select value if empty
                    if (!document.getElementById('extra_1').value) {
                        document.getElementById('extra_1').value = document.getElementById('extra_1_select').value;
                    }
                } else {
                    document.getElementById('extra_1').style.display = 'block';
                    document.getElementById('extra_1_select').style.display = 'none';
                }
            } else {
                document.getElementById('wrapper-extra1').style.display = 'none';
            }

            if (f.extra2) {
                document.getElementById('wrapper-extra2').style.display = 'block';
                document.getElementById('label-extra2').textContent = f.extra2;
                let helpText2 = "";
                if (catVal === 'lokasi') {
                    helpText2 = "Tempel link embed peta dari Google Maps (misal: https://www.google.com/maps/embed?...). Anda juga bisa langsung menyalin dan menempelkan seluruh kode <iframe> dari Google Maps Share menu.";
                }
                document.getElementById('help-extra2').textContent = helpText2;
            } else {
                document.getElementById('wrapper-extra2').style.display = 'none';
            }

            // Exclude images for specific text-only fields
            const noImageCats = ['misi', 'visi_point', 'program', 'biaya_bulanan', 'biaya_note', 'faq', 'lokasi', 'kontak', 'kurikulum', 'tenaga_pendidikan'];
            if (noImageCats.includes(catVal) || (pageVal === 'smpit' && catVal === 'visi') || (pageVal === 'ma' && catVal === 'visi')) {
                document.getElementById('wrapper-image').style.display = 'none';
            } else {
                document.getElementById('wrapper-image').style.display = 'block';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize
        updateCategories();
        
        // Listeners
        document.getElementById('page').addEventListener('change', updateCategories);
        document.getElementById('category').addEventListener('change', updateFieldLabels);

        // Sync extra_1 input with select values
        document.getElementById('extra_1_select').addEventListener('change', function() {
            document.getElementById('extra_1').value = this.value;
        });
    });

    // Image Preview functions
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('previewFileName').textContent = file.name;
                document.getElementById('previewFileSize').textContent = (file.size / 1024).toFixed(1) + ' KB';
                document.getElementById('imagePreviewContainer').classList.remove('d-none');
            }
            
            reader.readAsDataURL(file);
        }
    }

    function removeImage() {
        document.getElementById('image').value = '';
        document.getElementById('imagePreviewContainer').classList.add('d-none');
        document.getElementById('imagePreview').src = '';
    }
</script>
@endsection
