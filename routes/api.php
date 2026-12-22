
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KegiatanController;

// Menampilkan semua kegiatan
Route::get('/kegiatan', [KegiatanController::class, 'index']);

// Menampilkan kegiatan berdasarkan kategori
Route::get('/kegiatan/kategori/{id}', [KegiatanController::class, 'kategori']);

// Menampilkan detail kegiatan
Route::get('/kegiatan/{id}', [KegiatanController::class, 'show']);

// Route khusus admin
Route::middleware(['web', 'admin'])->group(function () {

    // Menambahkan kegiatan
    Route::post('/kegiatan', [KegiatanController::class, 'store']);

    // Mengedit kegiatan
    Route::put('/kegiatan/{id}', [KegiatanController::class, 'update']);

    // Menghapus kegiatan
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy']);

});
