<?php

use App\Http\Controllers\JurusanController;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MapelController;

Route::get('/', function () {
    return view('pages.index');
});

// jurusan
Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
Route::get('/jurusan/create', function() {
    return view('pages.jurusan.jurusan_tambah');
})->name('jurusan.create');
Route::post('/jurusan/store', [JurusanController::class, 'store'])->name('jurusan.store');
Route::put('/jurusan/update/{id}', [JurusanController::class, 'update'])->name('jurusan.update');
Route::delete('/jurusan/destroy/{id}', [JurusanController::class, 'destroy'])->name('jurusan.destroy');

// kelas
Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/create', function() {
    return view('pages.kelas.kelas_tambah');
})->name('kelas.create');
Route::post('/kelas/store', [KelasController::class, 'store'])->name('kelas.store');
Route::put('/kelas/update/{id}', [KelasController::class, 'update'])->name('kelas.update');
Route::delete('/kelas/destroy/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

// siswa
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
Route::put('/siswa/update/{id}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/destroy/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

// guru
Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
Route::get('/guru/create', function() {
    return view('pages.guru.guru_tambah');
})->name('guru.create');
Route::post('/guru/store', [GuruController::class, 'store'])->name('guru.store');
Route::put('/guru/update/{id}', [GuruController::class, 'update'])->name('guru.update');
Route::delete('/guru/destroy/{id}', [GuruController::class, 'destroy'])->name('guru.destroy');

// mapel
Route::get('/mapel', [MapelController::class, 'index'])->name('mapel.index');
Route::get('/mapel/create', [MapelController::class, 'create'])->name('mapel.create');
Route::post('/mapel/store', [MapelController::class, 'store'])->name('mapel.store');
Route::put('/mapel/update/{id}', [MapelController::class, 'update'])->name('mapel.update');
Route::delete('/mapel/destroy/{id}', [MapelController::class, 'destroy'])->name('mapel.destroy');