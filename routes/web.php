<?php

use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\BidangController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InfografisController;
use App\Http\Controllers\Admin\InovasiDaerahController;
use App\Http\Controllers\Admin\KajianController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\RuanganController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DisplayController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index']);

// Kajian
Route::get('/kajian', [App\Http\Controllers\KajianController::class, 'index'])->name('kajian');

// Inovasi
Route::get('/inovasi', [App\Http\Controllers\InovasiDaerahController::class, 'index'])->name('inovasi');

// Infografis
Route::get('/infografis', [App\Http\Controllers\InfografisController::class, 'index'])->name('infografis');
Route::post('/infografis/{id}/view', [App\Http\Controllers\InfografisController::class, 'incrementView'])->name('publik.infografis.view');

// Display
Route::get('/display', [DisplayController::class, 'index'])->name('display');
Route::get('/display-pimpinan', [DisplayController::class, 'pimpinan'])->name('display-pimpinan');

//Register
Route::get('/register', [HomeController::class, 'index']);

//Login
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::prefix('admin')->middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard'); // Dashboard
    Route::resource('/users', UserController::class); // User
    Route::resource('/bidangs', BidangController::class); // Bidang
    Route::resource('/agendas', AgendaController::class); // Agenda
    Route::resource('/ruangans', RuanganController::class); // Ruangan
    Route::resource('/kegiatans', KegiatanController::class); // Kegiatan
    Route::resource('/medias', MediaController::class); // Media
    Route::resource('/kajians', KajianController::class); // Kajian
    Route::resource('/infografis', InfografisController::class); // Infografis
    Route::resource('/inovasis', InovasiDaerahController::class); // Inovasi
});

