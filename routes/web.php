<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RekamMedisController;
use App\Models\Pasien;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    
    // =========================================================================
    // PERBAIKAN MUTLAK: ROUTE DASHBOARD DIALIKAN KE PASIENCONTROLLER
    // =========================================================================
    Route::get('/dashboard', [PasienController::class, 'dashboard'])
        ->middleware(['verified'])
        ->name('dashboard');
    // =========================================================================

    // 2. Route Cetak PDF
    Route::get('/pasien/cetak', [PasienController::class, 'cetak_pdf'])->name('pasien.cetak');

    // 3. Route Manajemen Pasien (Index, Create, Store, Show, Edit, Update, Destroy)
    Route::resource('pasien', PasienController::class);

    // 4. Route Rekam Medis
    Route::get('/rekam-medis/create', [RekamMedisController::class, 'create'])->name('rekam-medis.create');
    Route::post('/rekam-medis', [RekamMedisController::class, 'store'])->name('rekam-medis.store');

    // 5. Route Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';