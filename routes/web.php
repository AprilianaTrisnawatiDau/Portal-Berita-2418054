<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Pengguna\BeritaPenggunaController;
use App\Models\Berita;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Route;



// Route untuk pengunjung melihat semua kategori
Route::get('/daftar-kategori', function () {
    $categories = Category::all(); // Mengambil data yang kamu input di Admin
    return view('pengguna.kategori', compact('categories'));
})->name('pengguna.kategori.index');

Route::get('/admin/dashboard', function () {
    $beritaCount = Berita::count();
    $categoryCount = Category::count();
    $userCount = User::count();
    return view('admin.dashboard', compact('beritaCount', 'categoryCount', 'userCount'));
})->middleware('auth')->name('admin.dashboard');

Route::group([
    'prefix' => 'admin',
    'middleware' => 'auth'
], function () {
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

Route::group([
    'prefix' => 'admin',
    'middleware' => 'auth'
], function () {
    Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('berita.show');
    Route::get('/berita/{berita}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{berita}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{berita}', [BeritaController::class, 'destroy'])->name('berita.destroy');
});

// Route untuk Pengguna
Route::get('/', [BeritaPenggunaController::class, 'index'])->name('user.index');
Route::get('/about', [BeritaPenggunaController::class, 'about']);
Route::get('/berita/{id}', [BeritaPenggunaController::class, 'show']);

Route::group([
    'prefix' => 'auth'
],function(){
    Route::get('login',[AuthController::class, 'showLogin'])->name('login');
    Route::post('login',[AuthController::class, 'login'])->name('login.store');
    Route::get('register',[AuthController::class, 'showRegister'])->name('register');
    Route::post('register',[AuthController::class, 'register'])->name('register.store');
    Route::get('logout',[AuthController::class, 'logout'])->name('logout');
    
});