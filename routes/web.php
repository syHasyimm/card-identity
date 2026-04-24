<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KartuPdfController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\Siswa\SiswaIndex;
use App\Livewire\DesainCard\DesainIndex;
use App\Livewire\BuatKartu\GenerateCard;
use App\Livewire\CetakKartu\CetakKartu;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    // App routes
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/siswa', SiswaIndex::class)->name('siswa.index');
    Route::get('/desain', DesainIndex::class)->name('desain.index');
    Route::get('/kartu/generate', GenerateCard::class)->name('kartu.generate');
    Route::get('/kartu/cetak', CetakKartu::class)->name('kartu.cetak');
    Route::get('/kartu/download', [KartuPdfController::class, 'download'])->name('kartu.download');

    // Profile routes (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
