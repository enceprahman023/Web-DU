<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\PageContent;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    /**
     * Homepage
     */
    public function home()
    {
        $news = News::where('status', 'published')->latest()->take(3)->get();
        
        $heroSlides = PageContent::where('page', 'home')
            ->where('category', 'hero')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();
            
        $galleryItems = PageContent::where('page', 'home')
            ->where('category', 'dokumentasi')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        $keunggulanItems = PageContent::where('page', 'home')
            ->where('category', 'keunggulan')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        $infoBiayaItems = PageContent::where('page', 'home')
            ->where('category', 'info_biaya')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        $biayaBulananItems = PageContent::where('page', 'home')
            ->where('category', 'biaya_bulanan')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        $biayaNote = PageContent::where('page', 'home')
            ->where('category', 'biaya_note')
            ->where('status', 'active')
            ->first();

        $faqItems = PageContent::where('page', 'home')
            ->where('category', 'faq')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        $lokasi = PageContent::where('page', 'home')
            ->where('category', 'lokasi')
            ->where('status', 'active')
            ->first();

        return view('pages.index', compact(
            'news', 'heroSlides', 'galleryItems', 'keunggulanItems', 
            'infoBiayaItems', 'biayaBulananItems', 'biayaNote', 'faqItems', 'lokasi'
        ));
    }

    /**
     * Visi Misi Pesantren
     */
    public function visiMisi()
    {
        $visi = PageContent::where('page', 'pesantren')
            ->where('category', 'visi')
            ->where('status', 'active')
            ->first();

        $visiPoints = PageContent::where('page', 'pesantren')
            ->where('category', 'visi_point')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        $misiHeader = PageContent::where('page', 'pesantren')
            ->where('category', 'misi_header')
            ->where('status', 'active')
            ->first();

        $misi = PageContent::where('page', 'pesantren')
            ->where('category', 'misi')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.visi_misi', compact('visi', 'visiPoints', 'misiHeader', 'misi'));
    }

    /**
     * Sejarah Pesantren
     */
    public function sejarah()
    {
        $sejarahSections = PageContent::where('page', 'pesantren')
            ->where('category', 'sejarah')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.sejarah', compact('sejarahSections'));
    }

    /**
     * Program Harian
     */
    public function program()
    {
        $programImage = PageContent::where('page', 'pesantren')
            ->where('category', 'program_image')
            ->where('status', 'active')
            ->first();

        $programItems = PageContent::where('page', 'pesantren')
            ->where('category', 'program')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.program', compact('programImage', 'programItems'));
    }

    /**
     * Sarana Prasarana
     */
    public function saranaPrasarana()
    {
        $saranaItems = PageContent::where('page', 'pesantren')
            ->where('category', 'sarana')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.sarana_prasarana', compact('saranaItems'));
    }

    /**
     * Selayang Pandang
     */
    public function selayangPandang()
    {
        $selayangItems = PageContent::where('page', 'pesantren')
            ->where('category', 'selayang')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.selayang_pandang', compact('selayangItems'));
    }

    /**
     * Ekstrakurikuler Pesantren
     */
    public function eskulPesantren()
    {
        $eskulItems = PageContent::where('page', 'pesantren')
            ->where('category', 'ekskul_pesantren')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.eskul.eskul_pesantren', compact('eskulItems'));
    }

    /**
     * Profil Guru Pesantren
     */
    public function profileGuru()
    {
        $gurus = PageContent::where('page', 'pesantren')
            ->where('category', 'guru_pesantren')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('profile.profile_guru', compact('gurus'));
    }

    /**
     * Profil SMPIT
     */
    public function profileSmp()
    {
        $hero = PageContent::where('page', 'smpit')->where('category', 'hero')->where('status', 'active')->first();
        $visi = PageContent::where('page', 'smpit')->where('category', 'visi')->where('status', 'active')->first();
        $misi = PageContent::where('page', 'smpit')->where('category', 'misi')->where('status', 'active')->orderBy('order')->get();
        $profile = PageContent::where('page', 'smpit')->where('category', 'profil_singkat')->where('status', 'active')->first();
        $kepsek = PageContent::where('page', 'smpit')->where('category', 'kepsek')->where('status', 'active')->first();

        return view('profile.profile_smp', compact('hero', 'visi', 'misi', 'profile', 'kepsek'));
    }

    /**
     * Guru SMPIT
     */
    public function guruSmp()
    {
        $gurus = PageContent::where('page', 'smpit')
            ->where('category', 'guru_smp')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        // SMPIT guru uses the guru.guru_smp view. Let's verify if that view exists.
        return view('guru.guru_smp', compact('gurus'));
    }

    /**
     * Prestasi SMPIT
     */
    public function prestasiSmp()
    {
        $prestasiItems = PageContent::where('page', 'smpit')
            ->where('category', 'prestasi_smp')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('prestasi.prestasi_smp', compact('prestasiItems'));
    }

    /**
     * Ekstrakurikuler SMPIT
     */
    public function eskulSmp()
    {
        $eskulItems = PageContent::where('page', 'smpit')
            ->where('category', 'ekskul_smp')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.eskul.eskul_smp', compact('eskulItems'));
    }

    /**
     * Profil MA
     */
    public function profileMa()
    {
        $hero = PageContent::where('page', 'ma')->where('category', 'hero')->where('status', 'active')->first();
        $visi = PageContent::where('page', 'ma')->where('category', 'visi')->where('status', 'active')->first();
        $misi = PageContent::where('page', 'ma')->where('category', 'misi')->where('status', 'active')->orderBy('order')->get();
        $profile = PageContent::where('page', 'ma')->where('category', 'profil_singkat')->where('status', 'active')->first();
        $kepsek = PageContent::where('page', 'ma')->where('category', 'kepsek')->where('status', 'active')->first();

        return view('profile.profile_ma', compact('hero', 'visi', 'misi', 'profile', 'kepsek'));
    }

    /**
     * Guru MA
     */
    public function guruMa()
    {
        $gurus = PageContent::where('page', 'ma')
            ->where('category', 'guru_ma')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('guru.guru_ma', compact('gurus'));
    }

    /**
     * Prestasi MA
     */
    public function prestasiMa()
    {
        $prestasiItems = PageContent::where('page', 'ma')
            ->where('category', 'prestasi_ma')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('prestasi.prestasi_ma', compact('prestasiItems'));
    }

    /**
     * Ekstrakurikuler MA
     */
    public function eskulMa()
    {
        $eskulItems = PageContent::where('page', 'ma')
            ->where('category', 'ekskul_ma')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.eskul.eskul_ma', compact('eskulItems'));
    }

    /**
     * Kurikulum SMPIT
     */
    public function kurikulumSmp()
    {
        $kurikulumItems = PageContent::where('page', 'smpit')
            ->where('category', 'kurikulum')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.kurikulum', [
            'kurikulumItems' => $kurikulumItems,
            'title' => 'Kurikulum SMPIT',
            'sub' => 'Daftar kurikulum pembelajaran SMPIT Darul Ulum'
        ]);
    }

    /**
     * Kurikulum MA
     */
    public function kurikulumMa()
    {
        $kurikulumItems = PageContent::where('page', 'ma')
            ->where('category', 'kurikulum')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.kurikulum', [
            'kurikulumItems' => $kurikulumItems,
            'title' => 'Kurikulum MA',
            'sub' => 'Daftar kurikulum pembelajaran MA Darul Ulum'
        ]);
    }

    /**
     * Tenaga Kependidikan SMPIT
     */
    public function tendikSmp()
    {
        $kurikulumItems = PageContent::where('page', 'smpit')
            ->where('category', 'tenaga_pendidikan')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.kurikulum', [
            'kurikulumItems' => $kurikulumItems,
            'title' => 'Tenaga Kependidikan SMPIT',
            'sub' => 'Daftar tenaga kependidikan dan staff SMPIT Darul Ulum'
        ]);
    }

    /**
     * Tenaga Kependidikan MA
     */
    public function tendikMa()
    {
        $kurikulumItems = PageContent::where('page', 'ma')
            ->where('category', 'tenaga_pendidikan')
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('pages.kurikulum', [
            'kurikulumItems' => $kurikulumItems,
            'title' => 'Tenaga Kependidikan MA',
            'sub' => 'Daftar tenaga kependidikan dan staff MA Darul Ulum'
        ]);
    }
}
