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


//nout found{404}
Route::get('/404', function () {
    abort(404);
});
