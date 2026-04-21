<?php

use App\Http\Controllers\Api\CategoryService;
use App\Http\Controllers\Api\BeritaService; // Pastikan ini BeritaService
use Illuminate\Support\Facades\Route;

// Route Group untuk API Kategori
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryService::class, 'get']);          
    Route::get('/{id}', [CategoryService::class, 'detail']);   
    Route::post('/', [CategoryService::class, 'store']);       
    Route::put('/{id}', [CategoryService::class, 'update']);   
    Route::delete('/{id}', [CategoryService::class, 'destroy']); 
});

// Route Group untuk API Berita (Menggunakan BeritaService)
Route::prefix('news')->group(function () {
    Route::get('/', [BeritaService::class, 'get']);          // Ambil semua berita
    Route::get('/{id}', [BeritaService::class, 'detail']);   // Detail berita
    Route::post('/', [BeritaService::class, 'store']);       // Tambah berita
    Route::put('/{id}', [BeritaService::class, 'update']);   // Update berita
    Route::delete('/{id}', [BeritaService::class, 'destroy']); // Hapus berita
});