<?php

use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\NilaiAlternatifController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VikorController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/alternatif/upload', [AlternatifController::class, 'upload'])->name('alternatif.upload');

    // Pastikan ini terdefinisi SEBELUM Route::resource agar tidak tertimpa
    Route::delete('/alternatif/destroy-all', [AlternatifController::class, 'destroyAll'])->name('alternatif.destroyAll');
    // PERBAIKAN UTAMA DI SINI: Ubah URI agar sesuai dengan nama route (destroy-selected)
    Route::delete('/alternatif/destroy-selected', [AlternatifController::class, 'destroySelected'])->name('alternatif.destroySelected');

    Route::resource('alternatif', AlternatifController::class); // Ini sudah otomatis membuat route alternatif.destroy

    Route::delete('/kriteria/delete-selected', [KriteriaController::class, 'destroySelected'])->name('kriteria.delete.selected');

    Route::resource('kriteria', KriteriaController::class)->parameters([
        'kriteria' => 'kriteria'
    ]);
    Route::resource('nilai-alternatif', NilaiAlternatifController::class);
    Route::delete('/nilai-alternatif/mass-delete', [NilaiAlternatifController::class, 'massDelete'])->name('nilai-alternatif.massDelete');

    Route::get('/vikor/export-pdf', [VikorController::class, 'exportPDF'])->name('vikor.export-pdf');
    Route::get('/vikor', [VikorController::class, 'index'])->name('vikor.index');
});

require __DIR__ . '/auth.php';
