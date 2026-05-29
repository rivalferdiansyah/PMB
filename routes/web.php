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
    
    // 1. Dashboard Utama
    Route::get('/dashboard', function () {
        $bulanSekarang = date('m');
        $tahunSekarang = date('Y');

        $countPasien = Pasien::whereMonth('created_at', $bulanSekarang)
                             ->whereYear('created_at', $tahunSekarang)
                             ->count();

        $totalDuit = Pasien::whereMonth('created_at', $bulanSekarang)
                           ->whereYear('created_at', $tahunSekarang)
                           ->sum('harga');

        $countLahiran = Pasien::where('kategori', 'lahiran')
                              ->whereMonth('created_at', $bulanSekarang)
                              ->count();

        $countImunisasi = Pasien::where('kategori', 'imunisasi')
                                ->whereMonth('created_at', $bulanSekarang)
                                ->count();
        
        $labelGrafik = [];
        $dataGrafik = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = \Carbon\Carbon::now()->subDays($i);
            $labelGrafik[] = $tanggal->translatedFormat('d M');
            
            $dataGrafik[] = Pasien::whereDate('created_at', $tanggal->toDateString())->count();
        }

        return view('dashboard', compact('countPasien', 'totalDuit', 'countLahiran', 'countImunisasi', 'labelGrafik', 'dataGrafik'));
    })->middleware(['auth', 'verified'])->name('dashboard');

    // 2. Route Cetak PDF
    Route::get('/pasien/cetak', [PasienController::class, 'cetak_pdf'])->name('pasien.cetak');

    // 3. Route Manajemen Pasien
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