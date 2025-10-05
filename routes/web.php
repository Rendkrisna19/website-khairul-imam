<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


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
Route::get('/kontak', function () {
    return view('kontak.index');
})->name('kontak');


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


//akademik
Route::get('/kurikulum-sekolah', function () {
    return view('kurikulum-sekolah.index');
})->name('kurikulum-sekolah');
Route::get('/program-sekolah', function () {
    return view('program-sekolah.index');
})->name('program-sekolah');
Route::get('/ekstrakulikuler', function () {
    return view('ekstrakulikuler.index');
})->name('ekstrakulikuler');
Route::get('/tenaga-pendidik', function () {
    return view('tenaga-pendidik.index');
})->name('tenaga-pendidik');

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


//galery
Route::get('/galery', function () {
    return view('galery.index');
})->name('galery');

//berita
Route::get('/berita', function () {
    return view('berita.index');
})->name('berita');

//nout found{404}
Route::get('/404', function () {
    abort(404);
});
