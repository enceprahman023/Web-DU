<?php

use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\User\AuthController as UserAuthController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC ROUTES ====================

// Halaman Beranda
Route::get('/', [\App\Http\Controllers\User\PublicPageController::class, 'home'])->name('home');

// Daftar Berita Publik
Route::get('/berita', function () {
    $news = \App\Models\News::where('status', 'published')->latest()->paginate(12);
    return view('pages.berita', compact('news'));
})->name('news.index');

// Detail Berita Publik
Route::get('/berita/{news:slug}', function (\App\Models\News $news) {
    if ($news->status !== 'published') {
        abort(404);
    }
    return view('pages.news_detail', compact('news'));
})->name('news.detail');

// PPDB
Route::get('/ppdb', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'user') {
            return redirect('/dashboard');
        }
    }
    return view('pages.ppdb');
})->name('ppdb');

// Tentang Pesantren Darul Ulum
Route::get('/selayang-pandang', [\App\Http\Controllers\User\PublicPageController::class, 'selayangPandang'])->name('selayang-pandang');
Route::get('/visi-misi', [\App\Http\Controllers\User\PublicPageController::class, 'visiMisi'])->name('visi-misi');
Route::get('/sejarah', [\App\Http\Controllers\User\PublicPageController::class, 'sejarah'])->name('sejarah');
Route::get('/program', [\App\Http\Controllers\User\PublicPageController::class, 'program'])->name('program');
Route::get('/sarana_prasarana', [\App\Http\Controllers\User\PublicPageController::class, 'saranaPrasarana'])->name('sarana_prasarana');
Route::get('/eskul_pesantren', [\App\Http\Controllers\User\PublicPageController::class, 'eskulPesantren'])->name('eskul_pesantren');
Route::get('/profile_guru', [\App\Http\Controllers\User\PublicPageController::class, 'profileGuru'])->name('profile_guru');

// Tentang SMP-IT
Route::get('/profile_smp', [\App\Http\Controllers\User\PublicPageController::class, 'profileSmp'])->name('profile_smp');
Route::get('/guru_smp', [\App\Http\Controllers\User\PublicPageController::class, 'guruSmp'])->name('guru_smp');
Route::get('/prestasi_smp', [\App\Http\Controllers\User\PublicPageController::class, 'prestasiSmp'])->name('prestasi_smp');
Route::get('/eskul_smp', [\App\Http\Controllers\User\PublicPageController::class, 'eskulSmp'])->name('eskul_smp');
Route::get('/kurikulum_smp', [\App\Http\Controllers\User\PublicPageController::class, 'kurikulumSmp'])->name('kurikulum_smp');
Route::get('/tendik_smp', [\App\Http\Controllers\User\PublicPageController::class, 'tendikSmp'])->name('tendik_smp');

// Tentang MA
Route::get('/profile_ma', [\App\Http\Controllers\User\PublicPageController::class, 'profileMa'])->name('profile_ma');
Route::get('/guru_ma', [\App\Http\Controllers\User\PublicPageController::class, 'guruMa'])->name('guru_ma');
Route::get('/prestasi_ma', [\App\Http\Controllers\User\PublicPageController::class, 'prestasiMa'])->name('prestasi_ma');
Route::get('/eskul_ma', [\App\Http\Controllers\User\PublicPageController::class, 'eskulMa'])->name('eskul_ma');
Route::get('/kurikulum_ma', [\App\Http\Controllers\User\PublicPageController::class, 'kurikulumMa'])->name('kurikulum_ma');
Route::get('/tendik_ma', [\App\Http\Controllers\User\PublicPageController::class, 'tendikMa'])->name('tendik_ma');

// ==================== AUTHENTICATION ROUTES MANUAL ====================

Route::get('/login-admin', [AdminAuthController::class, 'showAdminLogin'])->name('login.admin');
Route::post('/login-admin', [AdminAuthController::class, 'adminLogin']);
Route::get('/register-admin', [AdminAuthController::class, 'showAdminRegister'])->name('register.admin');
Route::post('/register-admin', [AdminAuthController::class, 'adminRegister']);
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
Route::get('/login', function() {
    return redirect('/ppdb');
})->name('login');


// ==================== ADMIN ROUTES (PROTECTED) ====================
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // News Management
    Route::get('/news', [NewsController::class, 'index'])->name('admin.news.index');
    Route::get('/news/create', [NewsController::class, 'create'])->name('admin.news.create');
    Route::post('/news', [NewsController::class, 'store'])->name('admin.news.store');
    Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('admin.news.edit');
    Route::put('/news/{news}', [NewsController::class, 'update'])->name('admin.news.update');
    Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('admin.news.destroy');

    // PPDB Management
    Route::get('/ppdb', [\App\Http\Controllers\Admin\PPDBController::class, 'index'])->name('admin.ppdb.index');
    Route::get('/persyaratan', [\App\Http\Controllers\Admin\PPDBController::class, 'persyaratanIndex'])->name('admin.persyaratan.index');
    Route::get('/ppdb/{id}', [\App\Http\Controllers\Admin\PPDBController::class, 'show'])->name('admin.ppdb.show');
    Route::post('/ppdb/{id}/verifikasi', [\App\Http\Controllers\Admin\PPDBController::class, 'verifikasi'])->name('admin.ppdb.verifikasi');
    Route::post('/ppdb/{id}/upload-persyaratan', [\App\Http\Controllers\Admin\PPDBController::class, 'uploadPersyaratan'])->name('admin.ppdb.upload_persyaratan');
    Route::delete('/ppdb/{id}/hapus-persyaratan/{field}', [\App\Http\Controllers\Admin\PPDBController::class, 'hapusPersyaratan'])->name('admin.ppdb.hapus_persyaratan');

    // Page Content Management (CMS / Gallery)
    Route::get('/page-contents', [\App\Http\Controllers\Admin\PageContentController::class, 'index'])->name('admin.page-contents.index');
    Route::get('/page-contents/create', [\App\Http\Controllers\Admin\PageContentController::class, 'create'])->name('admin.page-contents.create');
    Route::post('/page-contents', [\App\Http\Controllers\Admin\PageContentController::class, 'store'])->name('admin.page-contents.store');
    Route::get('/page-contents/{content}/edit', [\App\Http\Controllers\Admin\PageContentController::class, 'edit'])->name('admin.page-contents.edit');
    Route::put('/page-contents/{content}', [\App\Http\Controllers\Admin\PageContentController::class, 'update'])->name('admin.page-contents.update');
    Route::delete('/page-contents/{content}', [\App\Http\Controllers\Admin\PageContentController::class, 'destroy'])->name('admin.page-contents.destroy');

    // Account Management (Users & Admins)
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
});

// ==================== REDIRECT ROUTES ====================
Route::get('/home', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if (in_array($user->role, ['admin', 'superadmin'])) {
            return redirect('/admin/dashboard');
        }
    }
    return redirect('/login-admin');
});

// ppdb From pendaftaran & login
Route::post('/register-user', [UserAuthController::class, 'registerUser'])->name('register.user');
Route::post('/login-user', [UserAuthController::class, 'loginUser'])->name('login.user');

// Routing dashboard user (Protected by auth and UserMiddleware)
Route::middleware(['auth', \App\Http\Middleware\UserMiddleware::class])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/dashboard/profile', [\App\Http\Controllers\User\DashboardController::class, 'profile'])->name('user.profile');
    Route::post('/dashboard/profile', [\App\Http\Controllers\User\DashboardController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/dashboard/formulir', [\App\Http\Controllers\User\DashboardController::class, 'formulir'])->name('user.formulir');
    Route::post('/dashboard/formulir', [\App\Http\Controllers\User\DashboardController::class, 'updateFormulir'])->name('user.formulir.update');
    Route::get('/dashboard/upload', [\App\Http\Controllers\User\DashboardController::class, 'upload'])->name('user.upload');
    Route::post('/dashboard/upload', [\App\Http\Controllers\User\DashboardController::class, 'storeUpload'])->name('user.upload.store');
    Route::get('/dashboard/pembayaran', [\App\Http\Controllers\User\DashboardController::class, 'pembayaran'])->name('user.pembayaran');
    Route::post('/dashboard/pembayaran', [\App\Http\Controllers\User\DashboardController::class, 'storePembayaran'])->name('user.pembayaran.store');
});