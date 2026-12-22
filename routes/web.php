<?php

use Illuminate\Support\Facades\Route;
use App\Models\Kegiatan;
use App\Http\Controllers\AdminAuthController;

// Halaman Beranda
Route::get('/', function () {
    return view('pages.beranda');
});

// Halaman Seminar
Route::get('/seminar', function () {
    return view('pages.seminar');
});

// Halaman Lomba
Route::get('/lomba', function () {
    return view('pages.lomba');
});

// Halaman Semua Kegiatan
Route::get('/kegiatan', function () {
    $kegiatan = Kegiatan::with('kategori')->get();

    return view('pages.kegiatan', compact('kegiatan'));
});

// Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);

// Logout Admin
Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

Route::get('/admin/kegiatan', function () {
    return view('pages.admin-kegiatan');
})->middleware('admin');
