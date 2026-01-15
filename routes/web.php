<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController; 

Route::get('/', [HomeController::class, 'index'])->name('home');

//navigasi beranda
Route::get('/sambutan-kepala-sekolah', function () {
    return view('kepala-sekolah.index');
})->name('kepala-sekolah.index');
Route::get('/visi-misi-dan-skl', function () {
    return view('visi-misi-dan-skl.index');
})->name('visi-misi-dan-skl.index');
Route::get('/fasilitas', function () {
    return view('fasilitas.index');
})->name('fasilitas');
Route::get('/mengapa-memilih-khairul-imam-islamic-school', function () {
    return view('mengapa-memilih-khairul-imam-islamic-school.index');
})->name('mengapa');
Route::get('/sejarah', function () {
    return view('sejarah.index');
})->name('sejarah');
Route::get('/kontak', function () {
    return view('kontak.index');
})->name('kontak');
Route::get('/struktur-yayasan', function () {
    return view('struktur-yayasan.index');
})->name('struktur-yayasan');


//profile
Route::get('/penasihat-yayasan', function () {
    return view('penasihat-sekolah.index');
})->name('penasihat.sekolah');
Route::get('/sambutan-ketua-yayasan', function () {
    return view('sambutan-ketua-yayasan.index');
})->name('sambutan-ketua-yayasan');
Route::get('/visi-misi-tujuan', function () {
    return view('visi-misi-tujuan.index');
})->name('visi-misi-tujuan');

Route::prefix('profile/pegawai')->name('profile.pegawai.')->group(function () {
    Route::view('/struktur', 'profile.pegawai.struktur-unit')->name('struktur');
    Route::view('/visi-misi', 'profile.pegawai.visi-misi')->name('visi-misi');

});



//route baru
// == RUTE PROFIL UNIT SEKOLAH (SESUAI FOLDER) ==
// --- Unit RA ---
Route::get('/profile/ra/sambutan-kepala-sekolah', function () {
    return view('profile.RA.sambutan-kepala-sekolah.index');
})->name('profile.ra.sambutan');

Route::get('/profile/ra/struktur-unit', function () {
    return view('profile.RA.struktur-unit.index');
})->name('profile.ra.struktur');

Route::get('/profile/ra/visi-misi', function () {
    return view('profile.RA.visi-misi.index');
})->name('profile.ra.visi-misi');


// --- Unit TK ---
Route::get('/profile/tk/sambutan-kepala-sekolah', function () {
    return view('profile.TK.sambutan-kepala-sekolah.index');
})->name('profile.tk.sambutan');

Route::get('/profile/tk/struktur-unit', function () {
    return view('profile.TK.struktur-unit.index');
})->name('profile.tk.struktur');

Route::get('/profile/tk/visi-misi', function () {
    return view('profile.TK.visi-misi.index');
})->name('profile.tk.visi-misi');
// --- Unit SD ---
Route::get('/profile/sd/sambutan-kepala-sekolah', function () {
    return view('profile.SD.sambutan-kepala-sekolah.index');
})->name('profile.sd.sambutan');

Route::get('/profile/sd/struktur-unit', function () {
    return view('profile.SD.struktur-unit.index');
})->name('profile.sd.struktur');

Route::get('/profile/sd/visi-misi', function () {
    return view('profile.SD.visi-misi.index');
})->name('profile.sd.visi-misi');
// --- Unit SMP ---
Route::get('/profile/smp/sambutan-kepala-sekolah', function () {
    return view('profile.SMP.sambutan-kepala-sekolah.index');
})->name('profile.smp.sambutan');

Route::get('/profile/smp/struktur-unit', function () {
    return view('profile.SMP.struktur-unit.index');
})->name('profile.smp.struktur');

Route::get('/profile/smp/visi-misi', function () {
    return view('profile.SMP.visi-misi.index');
})->name('profile.smp.visi-misi');
// --- Unit SMA ---
Route::get('/profile/sma/sambutan-kepala-sekolah', function () {
    return view('profile.SMA.sambutan-kepala-sekolah.index');
})->name('profile.sma.sambutan');

Route::get('/profile/sma/struktur-unit', function () {
    return view('profile.SMA.struktur-unit.index');
})->name('profile.sma.struktur');

Route::get('/profile/sma/visi-misi', function () {
    return view('profile.SMA.visi-misi.index');
})->name('profile.sma.visi-misi');


//akademik
// Group Akademik
Route::prefix('akademik')->name('akademik.')->group(function () {
    
    // Kalender Akademik
    Route::prefix('kalender')->name('kalender.')->group(function () {
        Route::get('/ra', function () { return view('akademik.kalender.ra.index'); })->name('ra');
        Route::get('/tk', function () { return view('akademik.kalender.tk.index'); })->name('tk');
        Route::get('/sd', function () { return view('akademik.kalender.sd.index'); })->name('sd');
        Route::get('/smp', function () { return view('akademik.kalender.smp.index'); })->name('smp');
        Route::get('/sma', function () { return view('akademik.kalender.sma.index'); })->name('sma');
    });

    // Program Sekolah
    Route::prefix('program')->name('program.')->group(function () {
        Route::get('/ra', function () { return view('akademik.program.ra.index'); })->name('ra');
        Route::get('/tk', function () { return view('akademik.program.tk.index'); })->name('tk');
        Route::get('/sd', function () { return view('akademik.program.sd.index'); })->name('sd');
        Route::get('/smp', function () { return view('akademik.program.smp.index'); })->name('smp');
        Route::get('/sma', function () { return view('akademik.program.sma.index'); })->name('sma');
    });
});

// Menu Akademik Lainnya
Route::get('/kurikulum-sekolah', function () { return view('akademik.kurikulum.index'); })->name('kurikulum-sekolah');
Route::get('/ekstrakulikuler', function () { return view('akademik.ekstrakulikuler.index'); })->name('ekstrakulikuler');
Route::get('/prestasi-akademik', function () { return view('akademik.prestasi.index'); })->name('prestasi-akademik');





//PMB
Route::get('/alur-pendaftaran', function () {
    return view('alur-pendaftaran.index');
})->name('alur-pendaftaran');
Route::get('/syarat-pendaftaran', function () {
    return view('syarat-pendaftaran.index');
})->name('syarat-pendaftaran');
Route::get('/materi-seleksi', function () {
    return view('materi-seleksi.index');
})->name('materi-seleksi');
Route::get('/faq', function () {
    return view('faq.index');
})->name('faq');
Route::get('/faq', function () {
    return view('faq.index');
})->name('faq');
// Route untuk PMB - Biaya Pendaftaran
Route::get('/pmb/biaya', function () {
    return view('pmb.biaya');
})->name('pmb.biaya');


//galery
Route::get('/galery', function () {
    return view('galery.index');
})->name('galery');

//berita
// Route Halaman Berita
Route::get('/berita', [App\Http\Controllers\PublicController::class, 'berita'])->name('berita');

//nout found{404}
Route::get('/404', function () {
    abort(404);
});



Route::middleware(['auth', 'is_admin'])->group(function () {
    
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard'); 
    })->name('admin.dashboard');

    Route::resource('admin/articles', ArticleController::class)->names([
        'index' => 'admin.articles.index',
        'create' => 'admin.articles.create',
        'store' => 'admin.articles.store',
        'edit' => 'admin.articles.edit',
        'update' => 'admin.articles.update',
        'destroy' => 'admin.articles.destroy',
    ]);
});


Route::middleware('guest')->group(function () {
    // Halaman Login
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    // Proses Login
    Route::post('/login', [AuthController::class, 'authenticate']);
});

// Proses Logout (Bisa diakses oleh Admin yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
