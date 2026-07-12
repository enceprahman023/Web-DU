<?php

namespace Database\Seeders;

use App\Models\PageContent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class PageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure storage directory exists
        $storageDir = storage_path('app/public/page_contents');
        if (!File::isDirectory($storageDir)) {
            File::makeDirectory($storageDir, 0755, true);
        }

        // Helper function to copy public asset to storage and return storage path
        $copyAsset = function ($fileName) use ($storageDir) {
            $source = public_path('assets/img/' . $fileName);
            if (File::exists($source)) {
                $targetName = time() . '_' . str_replace(' ', '_', $fileName);
                $target = $storageDir . '/' . $targetName;
                File::copy($source, $target);
                return 'page_contents/' . $targetName;
            }
            return null;
        };

        // Get an admin user to associate with (or create one)
        $admin = User::where('role', 'admin')->first() ?: User::where('role', 'superadmin')->first();
        if (!$admin) {
            $admin = User::first();
        }
        $adminId = $admin ? $admin->id : null;

        // 1. HOME CONTENTS
        // Hero Carousel
        $homeHero = [
            [
                'title' => 'Group Qasidah Akhwat Dan Group Hadroh Ikhwan',
                'subtitle' => 'Dokumentasi sebelum tampil di acara Karang Taruna HUT RI yang ke 80',
                'image' => 'kegiatan marawis.jpg',
                'order' => 1,
            ],
            [
                'title' => 'Kegiatan Amalan Kepesantrenan Sebelum Kegiatan Sekolah',
                'subtitle' => 'Seluruh Santri/Siswa sebelum melaksanakan sekolah di wajibkan untuk melaksanakan shalat Dhuha dan Mengaji QS Al-Waqiah berjamaah',
                'image' => 'santri.jpg',
                'order' => 2,
            ],
            [
                'title' => 'KEGIATAN AMALAN SETELAH SHALAT SHUBUH BERJAMA\'AH',
                'subtitle' => 'Seluruh santri di wajibkan membaca QS Yasin Berjamaah dan Talaran',
                'image' => 'ntaps.jpg',
                'order' => 3,
            ],
            [
                'title' => 'Kegiatan Muhadoroh/Latihan Pidato 3 Bahasa',
                'subtitle' => 'Di laksanakan setiap malam senin setelah shalat Maghrib berjamaah guna melatih mental santri/siswa',
                'image' => 'kegiatan muhadoroh.jpg',
                'order' => 4,
            ],
        ];

        foreach ($homeHero as $item) {
            PageContent::create([
                'page' => 'home',
                'category' => 'hero',
                'title' => $item['title'],
                'subtitle' => $item['subtitle'],
                'image' => $copyAsset($item['image']),
                'order' => $item['order'],
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Dokumentasi / Galeri Kegiatan
        $homeDokumen = [
            [
                'title' => 'Ziarah/Rihlah',
                'content' => 'Ziarah ke makam pendiri pondok pesantren.',
                'image' => 'asrama.jpg',
                'order' => 1,
            ],
            [
                'title' => 'Kegiatan Amalan Sebelum Sekolah',
                'content' => 'Melaksanakan shalat Dhuha berjamaah.',
                'image' => 'santri.jpg',
                'order' => 2,
            ],
            [
                'title' => 'Kegiatan Belajar Mengajar',
                'content' => 'Proses belajar santri di ruang kelas.',
                'image' => 'lapang.jpg',
                'order' => 3,
            ],
        ];

        foreach ($homeDokumen as $item) {
            PageContent::create([
                'page' => 'home',
                'category' => 'dokumentasi',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $item['order'],
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Keunggulan
        $homeKeunggulan = [
            ['title' => 'Integrasi Ilmu Akademik & Agama', 'content' => 'Program khusus dengan SDM kompeten menghasilkan santri berprestasi dan penghafal Al-Qur’an.', 'image' => 'santri.jpg', 'order' => 1],
            ['title' => 'Lingkungan Luas & Sehat', 'content' => 'Area pesantren luas dan asri, mendukung santri agar betah dan nyaman belajar.', 'image' => 'kegiatan marawis.jpg', 'order' => 2],
            ['title' => 'Fasilitas Asrama', 'content' => 'Asrama nyaman dengan kapasitas ideal, diawasi wali asrama untuk pembinaan penuh.', 'image' => 'ntaps.jpg', 'order' => 3],
            ['title' => 'Fasilitas Lengkap', 'content' => 'Laboratorium, olahraga, hingga tempat ibadah tersedia menunjang pengembangan santri.', 'image' => 'kegiatan marawis.jpg', 'order' => 4],
        ];
        foreach ($homeKeunggulan as $item) {
            PageContent::create([
                'page' => 'home',
                'category' => 'keunggulan',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $item['order'],
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Info Biaya
        $homeInfoBiaya = [
            ['title' => 'Biaya Pendaftaran', 'content' => 'Rp 500.000,- (sudah termasuk formulir, tes seleksi, dan administrasi awal).', 'image' => 'fotbar ikhwan 2.jpg', 'order' => 1],
            ['title' => 'Biaya Awal Masuk', 'content' => 'Rp 3.500.000,- mencakup seragam, buku paket, dan fasilitas asrama bulan pertama.', 'image' => 'kegiatan muhadoroh.jpg', 'order' => 2],
            ['title' => 'SPP Bulanan', 'content' => 'Rp 750.000,- mencakup biaya makan, kegiatan, serta pembinaan rutin.', 'image' => 'mengliwet 1.jpg', 'order' => 3],
            ['title' => 'Brosur Lengkap', 'content' => 'Unduh informasi biaya dalam format PDF untuk detail lebih lengkap.', 'image' => '1 juz.jpg', 'extra_1' => 'assets/file/brosur-biaya.pdf', 'order' => 4],
        ];
        foreach ($homeInfoBiaya as $item) {
            PageContent::create([
                'page' => 'home',
                'category' => 'info_biaya',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'extra_1' => $item['extra_1'] ?? null,
                'order' => $item['order'],
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Biaya Bulanan
        $homeBiayaBulanan = [
            ['title' => 'Infaq Pendidikan', 'subtitle' => '500000', 'extra_1' => '/ bulan', 'order' => 1],
            ['title' => 'Infaq Asrama & Makan', 'subtitle' => '750000', 'extra_1' => '/ bulan', 'order' => 2],
            ['title' => 'Infaq Kegiatan & Ekstrakurikuler', 'subtitle' => '250000', 'extra_1' => '/ bulan', 'order' => 3],
        ];
        foreach ($homeBiayaBulanan as $item) {
            PageContent::create([
                'page' => 'home',
                'category' => 'biaya_bulanan',
                'title' => $item['title'],
                'subtitle' => $item['subtitle'],
                'extra_1' => $item['extra_1'],
                'order' => $item['order'],
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Biaya Note
        PageContent::create([
            'page' => 'home',
            'category' => 'biaya_note',
            'title' => 'Informasi Penting',
            'content' => "Infaq bulanan digunakan untuk mendukung operasional pendidikan, pembinaan, asrama, serta kegiatan santri.\n**Nominal dapat disesuaikan oleh pihak sekolah bila ada perubahan.**",
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // FAQs
        $homeFaqs = [
            ['title' => 'Seperti apa suasana belajar di pesantren?', 'content' => 'Suasana belajar berlangsung dengan penuh kedisiplinan, namun tetap hangat dan interaktif bersama para guru dan teman.', 'order' => 1],
            ['title' => 'Apa saja kegiatan sebelum tidur santri?', 'content' => 'Santri diwajibkan membaca Surah Al-Mulk dan Al-Kahfi sebagai amalan rutin sebelum tidur.', 'order' => 2],
            ['title' => 'Apakah ada kegiatan ekstrakurikuler?', 'content' => 'Ya, tersedia berbagai kegiatan seperti olahraga, seni, tahfidz, hingga muhadhoroh (latihan pidato).', 'order' => 3],
        ];
        foreach ($homeFaqs as $item) {
            PageContent::create([
                'page' => 'home',
                'category' => 'faq',
                'title' => $item['title'],
                'content' => $item['content'],
                'order' => $item['order'],
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Lokasi
        PageContent::create([
            'page' => 'home',
            'category' => 'lokasi',
            'title' => 'Lokasi Pesantren',
            'subtitle' => 'Jl. Pesantren No. 123, Serang - Banten',
            'content' => 'Kami berada di lokasi strategis, mudah diakses dari pusat kota, serta dikelilingi suasana yang tenang untuk mendukung kegiatan belajar santri.',
            'extra_1' => 'https://goo.gl/maps/xxx',
            'extra_2' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.345708768148!2d106.14224877499877!3d-6.444349664759018!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e41d5cdbdb7c4c7%3A0x123456789abcdef!2sPesantren%20Contoh!5e0!3m2!1sid!2sid!4v1696000000000!5m2!1sid!2sid',
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Kontak
        PageContent::create([
            'page' => 'home',
            'category' => 'kontak',
            'title' => 'Jl. Contoh No.123, Serang',
            'subtitle' => '0812-3456-7890',
            'extra_1' => 'info@darululum.sch.id',
            'extra_2' => 'https://facebook.com/|https://twitter.com/|https://instagram.com/|https://youtube.com/',
            'content' => 'Mencetak Generasi Unggul dan Berkarakter',
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // 2. PESANTREN CONTENTS
        // Visi
        PageContent::create([
            'page' => 'pesantren',
            'category' => 'visi',
            'title' => 'Menjadi pesantren yang mencetak generasi Islami berakhlak mulia, berilmu, dan mandiri.',
            'image' => $copyAsset('logo_pesantren.png'),
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Misi
        $misiPesantren = [
            'Menanamkan akhlak mulia dan keimanan melalui pembelajaran agama.',
            'Menyediakan pendidikan akademik dan keagamaan yang seimbang.',
            'Mendorong kemandirian dan disiplin siswa melalui kegiatan asrama.',
            'Mengembangkan kreativitas dan bakat siswa melalui ekstrakurikuler.',
            'Membentuk generasi siap berkontribusi di masyarakat dan umat.',
        ];
        foreach ($misiPesantren as $index => $misi) {
            PageContent::create([
                'page' => 'pesantren',
                'category' => 'misi',
                'title' => $misi,
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Sejarah
        $sejarahPesantren = [
            [
                'title' => 'Awal Berdirinya',
                'content' => "Pesantren Darul Ulum berdiri pada tahun 2005 sebagai wujud kepedulian terhadap pendidikan Islam di daerah.\nBerawal dari satu ruang belajar sederhana, kini berkembang menjadi lembaga pendidikan berasrama yang modern.",
                'image' => 'kegiatan hadroh.jpg',
                'order' => 1,
            ],
            [
                'title' => 'Perkembangan Pesantren',
                'content' => "Seiring waktu, pesantren terus memperluas fasilitas dan meningkatkan kualitas pendidikan.\nTenaga pengajar profesional dan kurikulum terpadu menjadikan pesantren ini pilihan utama bagi masyarakat.",
                'image' => 'kegiatan marawis.jpg',
                'order' => 2,
            ],
            [
                'title' => 'Era Modernisasi',
                'content' => "Kini, Pesantren Darul Ulum mengintegrasikan teknologi dan pembelajaran digital tanpa meninggalkan nilai-nilai Islam.\nVisi utama tetap sama: mencetak generasi Islami yang berakhlak mulia, berilmu, dan mandiri.",
                'image' => 'logo_pesantren.png',
                'order' => 3,
            ],
        ];
        foreach ($sejarahPesantren as $item) {
            PageContent::create([
                'page' => 'pesantren',
                'category' => 'sejarah',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $item['order'],
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Program Harian Image
        PageContent::create([
            'page' => 'pesantren',
            'category' => 'program_image',
            'title' => 'Jadwal Harian Santri',
            'image' => $copyAsset('logo_pesantren.png'),
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Sarana Prasarana
        $saranaPesantren = [
            ['title' => 'Masjid', 'content' => 'Tempat ibadah utama dan pusat kegiatan spiritual santri.', 'image' => 'masjid.jpg'],
            ['title' => 'Kobong (Asrama Santri)', 'content' => 'Asrama tempat tinggal santri dengan lingkungan yang bersih dan nyaman.', 'image' => 'asrama.jpg'],
            ['title' => 'Sekolah', 'content' => 'Gedung sekolah tempat kegiatan belajar mengajar berlangsung setiap hari.', 'image' => 'lapang.jpg'],
            ['title' => 'Lapangan', 'content' => 'Tempat olahraga dan kegiatan kebersamaan antar santri.', 'image' => 'lapang.jpg'],
            ['title' => 'Kantin', 'content' => 'Tempat santri membeli kebutuhan makanan dengan suasana kekeluargaan.', 'image' => 'kantin.jpg'],
            ['title' => 'Toilet / WC', 'content' => 'Fasilitas sanitasi yang bersih dan terjaga untuk seluruh warga pesantren.', 'image' => 'wc.jpg'],
            ['title' => 'Aula', 'content' => 'Tempat pertemuan, acara keagamaan, dan kegiatan besar pesantren.', 'image' => 'aula.jpg'],
        ];
        foreach ($saranaPesantren as $index => $item) {
            PageContent::create([
                'page' => 'pesantren',
                'category' => 'sarana',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Ekskul Pesantren
        $ekskulPesantren = [
            ['title' => 'Tahfidz Al-Qur\'an', 'content' => 'Ekstrakurikuler Tahfidz bertujuan menumbuhkan kecintaan siswa terhadap Al-Qur\'an melalui kegiatan menghafal, muraja’ah, dan kajian tafsir.', 'image' => 'guru3.jpg'],
            ['title' => 'Hadrah', 'content' => 'Hadrah mengajarkan seni musik islami yang berpadu dengan shalawat and irama rebana. Melatih kekompakan, ritme, dan semangat kebersamaan.', 'image' => 'asrama.jpg'],
            ['title' => 'Qiro’ah', 'content' => 'Qiro’ah melatih siswa dalam melantunkan ayat-ayat suci dengan tajwid dan makhraj yang benar serta suara yang indah dan beradab.', 'image' => 'logo_pesantren.png'],
        ];
        foreach ($ekskulPesantren as $index => $item) {
            PageContent::create([
                'page' => 'pesantren',
                'category' => 'ekskul_pesantren',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Guru Pesantren
        $guruPesantren = [
            [
                'title' => 'Ibu Siti Rahma',
                'subtitle' => 'Guru BK',
                'extra_1' => 'sitirahma@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Membimbing siswa dengan pendekatan empati.',
                'image' => 'guru1.jpg'
            ],
            [
                'title' => 'Susilawati Angreini',
                'subtitle' => 'Guru Matematika',
                'extra_1' => 'susis025@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Pengajar yang sabar dan fokus pada logika siswa.',
                'image' => 'guru2.jpg'
            ],
            [
                'title' => 'Asep Saefulloh',
                'subtitle' => 'Guru Bahasa Inggris',
                'extra_1' => 'asep.saefulloh@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Membantu siswa menguasai bahasa global untuk masa depan cerah.',
                'image' => 'guru3.jpg'
            ],
            [
                'title' => 'Bapak Rizki Hidayat',
                'subtitle' => 'Guru Olahraga',
                'extra_1' => 'rizki.hidayat@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Mengembangkan bakat olahraga siswa dengan disiplin.',
                'image' => 'guru4.jpg'
            ],
        ];
        foreach ($guruPesantren as $index => $item) {
            PageContent::create([
                'page' => 'pesantren',
                'category' => 'guru_pesantren',
                'title' => $item['title'],
                'subtitle' => $item['subtitle'],
                'extra_1' => $item['extra_1'],
                'extra_2' => $item['extra_2'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // 3. SMPIT CONTENTS
        // Hero
        PageContent::create([
            'page' => 'smpit',
            'category' => 'hero',
            'title' => 'SMPIT DARUL ULUM',
            'subtitle' => '“Berkarakter, Berprestasi, dan Berbudaya”',
            'image' => $copyAsset('lapang.jpg'),
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Visi
        PageContent::create([
            'page' => 'smpit',
            'category' => 'visi',
            'title' => 'Menjadi sekolah unggul yang menghasilkan peserta didik berkarakter, cerdas, dan berdaya saing global.',
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Misi
        $misiSmp = [
            'Meningkatkan mutu pendidikan berbasis teknologi dan karakter.',
            'Mendorong siswa berprestasi di bidang akademik dan non-akademik.',
            'Membangun budaya disiplin, peduli, dan bertanggung jawab.',
        ];
        foreach ($misiSmp as $index => $misi) {
            PageContent::create([
                'page' => 'smpit',
                'category' => 'misi',
                'title' => $misi,
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Profil Singkat
        PageContent::create([
            'page' => 'smpit',
            'category' => 'profil_singkat',
            'title' => 'Profil Singkat Sekolah',
            'content' => 'SMPIT Darul Ulum berdiri sejak tahun 1990 dan telah menjadi salah satu sekolah unggulan di daerah ini. Dengan lebih dari 500 siswa dan 40 tenaga pendidik profesional, sekolah ini berkomitmen mencetak generasi penerus bangsa yang unggul dan berkarakter.',
            'image' => $copyAsset('pembagian piala muhadoroh 2.jpg'),
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Kepala Sekolah
        PageContent::create([
            'page' => 'smpit',
            'category' => 'kepsek',
            'title' => 'Bapak Ahmad Supriyadi, S.Pd',
            'subtitle' => 'Kepala Sekolah SMPIT Darul Ulum',
            'extra_1' => 'Menjadikan SMPIT Darul Ulum sebagai sekolah unggul yang mengedepankan karakter, kreativitas, dan prestasi siswa dalam lingkungan yang aman dan nyaman.',
            'extra_2' => 'Mendorong guru dan siswa berinovasi dalam pembelajaran berbasis teknologi.|Meningkatkan budaya disiplin dan tanggung jawab di lingkungan sekolah.|Membangun kerja sama harmonis antara sekolah, orang tua, dan masyarakat.',
            'image' => $copyAsset('guru1.jpg'),
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Guru SMPIT
        $guruSmp = [
            [
                'title' => 'Ibu Siti Rahma',
                'subtitle' => 'Guru BK',
                'extra_1' => 'sitirahma@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Membimbing siswa dengan pendekatan empati dan karakter yang kuat.',
                'image' => 'guru1.jpg'
            ],
            [
                'title' => 'Susilawati Angreini',
                'subtitle' => 'Guru Matematika',
                'extra_1' => 'susis025@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Menginspirasi siswa untuk mencintai logika dan angka.',
                'image' => 'guru2.jpg'
            ],
            [
                'title' => 'Asep Saefulloh',
                'subtitle' => 'Guru Bahasa Inggris',
                'extra_1' => 'asep.saefulloh@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Membantu siswa menguasai bahasa global untuk masa depan cerah.',
                'image' => 'guru3.jpg'
            ],
            [
                'title' => 'Bapak Rizki Hidayat',
                'subtitle' => 'Guru Olahraga',
                'extra_1' => 'rizki.hidayat@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Mendorong kebugaran dan sportivitas melalui pendidikan jasmani.',
                'image' => 'guru4.jpg'
            ],
        ];
        foreach ($guruSmp as $index => $item) {
            PageContent::create([
                'page' => 'smpit',
                'category' => 'guru_smp',
                'title' => $item['title'],
                'subtitle' => $item['subtitle'],
                'extra_1' => $item['extra_1'],
                'extra_2' => $item['extra_2'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Ekskul SMPIT
        $ekskulSmp = [
            ['title' => 'Pramuka', 'content' => 'Ekstrakurikuler Pramuka melatih kedisiplinan, kerja sama, dan kemandirian. Kegiatan ini juga membentuk karakter tangguh dan kepemimpinan bagi siswa.', 'image' => 'asrama.jpg'],
            ['title' => 'Paskibra', 'content' => 'Paskibra adalah wadah bagi siswa untuk melatih kedisiplinan dan rasa nasionalisme. Mereka berlatih baris-berbaris, kepemimpinan, serta semangat kebangsaan.', 'image' => 'guru2.jpg'],
            ['title' => 'KIR (Karya Ilmiah Remaja)', 'content' => 'KIR mengembangkan kemampuan berpikir kritis dan kreatif siswa dalam penelitian ilmiah. Anggota KIR sering mengikuti lomba karya tulis dan penelitian ilmiah tingkat sekolah hingga nasional.', 'image' => 'guru3.jpg'],
        ];
        foreach ($ekskulSmp as $index => $item) {
            PageContent::create([
                'page' => 'smpit',
                'category' => 'ekskul_smp',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Prestasi SMPIT
        $prestasiSmp = [
            ['title' => 'Juara 1 Lomba Cerdas Cermat', 'content' => 'Diraih oleh tim SMPIT Darul Ulum pada ajang tingkat kabupaten tahun 2025.', 'image' => 'guru3.jpg'],
            ['title' => 'Juara Umum Olimpiade Sains', 'content' => 'Siswa berprestasi dalam bidang IPA dan Matematika tingkat provinsi.', 'image' => 'guru2.jpg'],
            ['title' => 'Juara 2 Lomba Futsal Antar Sekolah', 'content' => 'Tim futsal SMPIT Darul Ulum berhasil meraih posisi ke-2 tingkat kota.', 'image' => 'guru4.jpg'],
        ];
        foreach ($prestasiSmp as $index => $item) {
            PageContent::create([
                'page' => 'smpit',
                'category' => 'prestasi_smp',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // 4. MA CONTENTS
        // Hero
        PageContent::create([
            'page' => 'ma',
            'category' => 'hero',
            'title' => 'MA DARUL ULUM',
            'subtitle' => '“Berkarakter, Berprestasi, dan Berbudaya”',
            'image' => $copyAsset('lapang.jpg'),
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Visi
        PageContent::create([
            'page' => 'ma',
            'category' => 'visi',
            'title' => 'Menjadi sekolah unggul yang menghasilkan peserta didik berkarakter, cerdas, dan berdaya saing global.',
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Misi
        $misiMa = [
            'Meningkatkan mutu pendidikan berbasis teknologi dan karakter.',
            'Mendorong siswa berprestasi di bidang akademik dan non-akademik.',
            'Membangun budaya disiplin, peduli, dan bertanggung jawab.',
        ];
        foreach ($misiMa as $index => $misi) {
            PageContent::create([
                'page' => 'ma',
                'category' => 'misi',
                'title' => $misi,
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Profil Singkat
        PageContent::create([
            'page' => 'ma',
            'category' => 'profil_singkat',
            'title' => 'Profil Singkat Sekolah',
            'content' => 'MA Darul Ulum merupakan lembaga pendidikan yang berkomitmen mencetak generasi unggul berkarakter serta berprestasi di berbagai bidang. Dengan tenaga pendidik profesional, sekolah ini terus berkembang menuju pendidikan modern dan berdaya saing.',
            'image' => $copyAsset('pembagian piala muhadoroh 2.jpg'),
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Kepala Sekolah
        PageContent::create([
            'page' => 'ma',
            'category' => 'kepsek',
            'title' => 'Bapak Ahmad Supriyadi, S.Pd',
            'subtitle' => 'Kepala Sekolah MA Darul Ulum',
            'extra_1' => 'Menjadikan MA Darul Ulum sebagai sekolah unggul yang mengedepankan karakter, kreativitas, dan prestasi siswa dalam lingkungan yang aman dan nyaman.',
            'extra_2' => 'Mendorong inovasi pembelajaran berbasis teknologi.|Meningkatkan budaya disiplin dan tanggung jawab.|Membangun kerja sama harmonis antara sekolah, orang tua, dan masyarakat.',
            'image' => $copyAsset('guru2.jpg'),
            'status' => 'active',
            'user_id' => $adminId,
        ]);

        // Guru MA
        $guruMa = [
            [
                'title' => 'Ibu Siti Rahma',
                'subtitle' => 'Guru BK',
                'extra_1' => 'sitirahma@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Membimbing siswa dengan pendekatan empati.',
                'image' => 'guru3.jpg'
            ],
            [
                'title' => 'Susilawati Angreini',
                'subtitle' => 'Guru Matematika',
                'extra_1' => 'susis025@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Pengajar yang sabar dan fokus pada logika siswa.',
                'image' => 'guru2.jpg'
            ],
            [
                'title' => 'Asep Saefulloh',
                'subtitle' => 'Guru Bahasa Inggris',
                'extra_1' => 'aseps@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Memotivasi siswa dengan pendekatan komunikatif.',
                'image' => 'guru3.jpg'
            ],
            [
                'title' => 'Bapak Rizki Hidayat',
                'subtitle' => 'Guru Olahraga',
                'extra_1' => 'rizki.hidayat@sekolah.sch.id',
                'extra_2' => '19781204 200501 2 001',
                'content' => 'Mengembangkan bakat olahraga siswa dengan disiplin.',
                'image' => 'guru4.jpg'
            ],
        ];
        foreach ($guruMa as $index => $item) {
            PageContent::create([
                'page' => 'ma',
                'category' => 'guru_ma',
                'title' => $item['title'],
                'subtitle' => $item['subtitle'],
                'extra_1' => $item['extra_1'],
                'extra_2' => $item['extra_2'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Ekskul MA
        $ekskulMa = [
            ['title' => 'Pramuka', 'content' => 'Ekstrakurikuler Pramuka melatih kedisiplinan, kerja sama, dan kemandirian. Kegiatan ini juga membentuk karakter tangguh dan kepemimpinan bagi siswa.', 'image' => 'asrama.jpg'],
            ['title' => 'Paskibra', 'content' => 'Paskibra adalah wadah bagi siswa untuk melatih kedisiplinan dan rasa nasionalisme. Mereka berlatih baris-berbaris, kepemimpinan, serta semangat kebangsaan.', 'image' => 'guru2.jpg'],
            ['title' => 'KIR (Karya Ilmiah Remaja)', 'content' => 'KIR mengembangkan kemampuan berpikir kritis dan kreatif siswa dalam penelitian ilmiah. Anggota KIR sering mengikuti lomba karya tulis dan penelitian ilmiah tingkat sekolah hingga nasional.', 'image' => 'guru3.jpg'],
        ];
        foreach ($ekskulMa as $index => $item) {
            PageContent::create([
                'page' => 'ma',
                'category' => 'ekskul_ma',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }

        // Prestasi MA
        $prestasiMa = [
            ['title' => 'Juara 1 Lomba Cerdas Cermat', 'content' => 'Diraih oleh tim MA Darul Ulum pada ajang tingkat kabupaten tahun 2025.', 'image' => 'guru3.jpg'],
            ['title' => 'Juara Umum Olimpiade Sains', 'content' => 'Siswa berprestasi dalam bidang IPA dan Matematika tingkat provinsi.', 'image' => 'guru2.jpg'],
            ['title' => 'Juara 2 Lomba Futsal Antar Sekolah', 'content' => 'Tim futsal MA Darul Ulum berhasil meraih posisi ke-2 tingkat kota.', 'image' => 'guru4.jpg'],
        ];
        foreach ($prestasiMa as $index => $item) {
            PageContent::create([
                'page' => 'ma',
                'category' => 'prestasi_ma',
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $copyAsset($item['image']),
                'order' => $index + 1,
                'status' => 'active',
                'user_id' => $adminId,
            ]);
        }
    }
}
