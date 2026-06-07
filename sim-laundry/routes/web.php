<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\CekAdmin;
use App\Http\Controllers\LaporanController;
use App\Models\Transaksi;
use Illuminate\Http\Request;

// Rute Halaman Depan & Fitur Lacak Cucian
Route::get('/', function (\Illuminate\Http\Request $request) {
    $nota = $request->input('nota');
    $transaksi = null;
    $pesan = null;

    if ($nota) {
        // Mencari cucian berdasarkan nomor nota pelanggan
        $transaksi = \App\Models\Transaksi::where('no_nota', $nota)->first();
        
        if (!$transaksi) {
            $pesan = "Cucian dengan No. Nota $nota tidak ditemukan.";
        }
    }

    return view('welcome', compact('transaksi', 'nota', 'pesan'));
})->name('home');

   
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // --- Rute Profil ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // ========================================================
    // --- RUTE UMUM (Bisa diakses Admin & Kasir) ---
    // ========================================================
    Route::resource('pelanggan', PelangganController::class); 
    
    // Rute cetak nota (harus di atas resource transaksi)
    Route::get('/transaksi/{id}/cetak', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');
    Route::resource('transaksi', TransaksiController::class);

    // ========================================================
    // --- RUTE KHUSUS ADMIN (Dijaga ketat oleh CekAdmin) ---
    // ========================================================
    Route::middleware([CekAdmin::class])->group(function () {
        // Kasir tidak akan bisa mengotak-atik harga layanan lagi!
        Route::resource('layanan', LayananController::class);
        
        // Kasir tidak bisa melihat atau mengedit akun teman/admin
        Route::resource('user', UserController::class);
    });
});
// ========================================================
    // --- RUTE KHUSUS ADMIN (Dijaga ketat oleh CekAdmin) ---
    // ========================================================
    Route::middleware([CekAdmin::class])->group(function () {
        Route::resource('layanan', LayananController::class);
        Route::resource('user', UserController::class);

        // Rute Laporan Pendapatan (Hanya Admin)
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });

require __DIR__.'/auth.php';