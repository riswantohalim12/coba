<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\NilaiMapelController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Models\Agenda;
use App\Models\Galeri;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $pengumuman = Pengumuman::orderBy('id', 'DESC')->take(3)->get();
    $agenda = Agenda::orderBy('id', 'DESC')->take(3)->get();
    $galeri = Galeri::orderBy('id', 'DESC')->take(3)->get();


    return view('landing.home', ['pengumuman'=>$pengumuman, 'agenda'=>$agenda, 'galeri'=>$galeri]);
})->name('landing.home');

Route::get('/about', function () {
    return view('landing.about');
})->name('landing.about');

Route::get('agenda/all',[AgendaController::class, 'all'])->name('agenda.all');
Route::get('guru/all',[GuruController::class, 'all'])->name('guru.all');
Route::get('galeri/all',[GaleriController::class, 'all'])->name('galeri.all');
Route::get('pengumuman/all',[PengumumanController::class, 'all'])->name('pengumuman.all');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('agenda', AgendaController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('galeri', GaleriController::class);
    Route::resource('pengumuman', PengumumanController::class);

    Route::resource('siswa', SiswaController::class);
    Route::resource('mapel', MapelController::class);
    Route::resource('nilai-mapel', NilaiMapelController::class);
    Route::resource('kelas', KelasController::class);

    Route::get('/siswa/kelas/{id}', [SiswaController::class, 'siswaKelas'])->name('siswa.kelas');

});

require __DIR__.'/auth.php';
