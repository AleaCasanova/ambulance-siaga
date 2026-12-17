<?php

use App\Http\Controllers\LaporanExportController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Masyarakat\Beranda;
use App\Livewire\Masyarakat\Donasi;
use App\Livewire\Masyarakat\InfoGsc;
use App\Livewire\Masyarakat\MitraArmada;
use App\Livewire\Masyarakat\MitraPengemudi;
use App\Livewire\Masyarakat\OrderComplete;
use App\Livewire\Masyarakat\OrderCreate;
use App\Livewire\Masyarakat\OrderIndex as MasyarakatOrderIndex;
use App\Livewire\Masyarakat\OrderTracking;
use App\Livewire\Masyarakat\Ulasan;
use App\Livewire\Supir\Dashboard as SupirDashboard;
use App\Livewire\Supir\OrderShow as SupirOrderShow;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes Ambulans Siaga - Platform Tanggap Darurat Medis
|--------------------------------------------------------------------------
*/

// Webhook Midtrans
Route::post('/midtrans/callback', [MidtransController::class, 'callback']);

// Halaman utama: Beranda Ambulans Siaga
Route::get('/', Beranda::class)->name('home');

// Halaman Tentang Kami
Route::get('/tentang-kami', InfoGsc::class)->name('masyarakat.info');

// Halaman Donasi Operasional
Route::get('/donasi', Donasi::class)->name('donasi');
Route::get('/donasi/{id}/kuitansi', [\App\Http\Controllers\KuitansiController::class, 'donasi'])->name('donasi.kuitansi');

// Halaman Ulasan & Rating Masyarakat (Ala Play Store)
Route::get('/ulasan', Ulasan::class)->name('ulasan');

// Halaman Kemitraan
Route::get('/mitra/pengemudi', MitraPengemudi::class)->name('mitra.pengemudi');
Route::get('/mitra/armada', MitraArmada::class)->name('mitra.armada');

// Halaman Buat Pesanan Darurat (Dapat diakses langsung)
Route::get('/order/new', OrderCreate::class)->name('masyarakat.order.create');
Route::get('/order/{id}/complete', OrderComplete::class)->middleware('auth')->name('masyarakat.order.complete');
Route::get('/order/{id}/tracking', OrderTracking::class)->name('masyarakat.tracking');

// Smart Redirector untuk /dashboard berdasarkan Role
Route::middleware('auth')->get('/dashboard', function () {
    $user = auth()->user();

    if (config('auth.otp_enabled', true) && ! $user->hasVerifiedEmail()) {
        session(['verification_email' => $user->email]);
        return redirect()->route('verification.otp.show');
    }

    if ($user->hasRole('admin')) {
        return redirect()->route('filament.admin.pages.dashboard');
    } elseif ($user->hasRole('mitra')) {
        return redirect()->route('filament.mitra.pages.dashboard');
    } elseif ($user->hasRole('operator')) {
        return redirect()->route('filament.operator.pages.dashboard');
    } elseif ($user->hasRole('supir')) {
        return redirect()->route('supir.dashboard');
    }

    return redirect()->route('masyarakat.dashboard');
})->name('dashboard');

// Group Protected Routes
Route::middleware('auth')->group(function () {
    // Bookmark redirects menuju Panel Filament
    Route::redirect('/admin/dashboard', '/admin');
    Route::redirect('/operator/dashboard', '/operator');
    Route::redirect('/mitra/dashboard', '/mitra');

    // Profile Controller Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. MODUL MASYARAKAT
    Route::prefix('masyarakat')->name('masyarakat.')->group(function () {
        Route::get('/dashboard', \App\Livewire\Masyarakat\Dashboard::class)->name('dashboard');
        Route::get('/orders', MasyarakatOrderIndex::class)->name('order.index');
        Route::get('/orders-list', MasyarakatOrderIndex::class)->name('orders.index');
    });

    // 2. MODUL SUPIR AMBULANS
    Route::middleware('role:supir')->prefix('supir')->name('supir.')->group(function () {
        Route::get('/dashboard', SupirDashboard::class)->name('dashboard');
        Route::get('/tugas', \App\Livewire\Supir\TugasIndex::class)->name('tugas.index');
        Route::get('/riwayat', \App\Livewire\Supir\RiwayatIndex::class)->name('riwayat.index');
        Route::get('/perjalanan-aktif', \App\Livewire\Supir\PerjalananAktif::class)->name('perjalanan.aktif');
        Route::get('/orders/{id}', SupirOrderShow::class)->name('orders.show');
        Route::get('/tugas/{id}', SupirOrderShow::class)->name('tugas.detail');
    });

    // 3. EKSPOR LAPORAN ADMIN (Dipanggil dari Filament Admin LaporanPage)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/laporan/export-pdf', [LaporanExportController::class, 'exportPdf'])->name('laporan.export.pdf');
        Route::get('/laporan/export-excel', [LaporanExportController::class, 'exportExcel'])->name('laporan.export.excel');
    });
});

require __DIR__.'/auth.php';

// Fallback route for storage files in case symlink is missing or broken on Windows/Laragon
Route::get('/storage/{path}', function (string $path) {
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
        return \Illuminate\Support\Facades\Storage::disk('public')->response($path);
    }
    abort(404);
})->where('path', '.*');
