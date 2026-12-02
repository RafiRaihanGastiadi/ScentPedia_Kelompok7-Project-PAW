<?php

use Illuminate\Support\Facades\Route;
use App\Models\Perfume;
use App\Http\Controllers\Admin\PerfumeController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
<<<<<<< HEAD
=======
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\PerfumeDetailController;
use App\Http\Controllers\BrandController;
>>>>>>> aea8efcd6571fcedd68bc3899243da9dee46f1ef

// 1. Halaman Beranda (Home)
Route::get('/', function () {
    $featuredPerfumes = Perfume::with('brand')->take(4)->get();
    return view('welcome', compact('featuredPerfumes'));
})->name('home');

<<<<<<< HEAD
=======
// 2. Halaman Katalog & Detail Parfum
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/parfum/{id_parfum}', [PerfumeDetailController::class, 'show'])->name('perfumes.show');

// 3. Halaman Brand Publik (Daftar & Detail Brand)
Route::get('/brand', [BrandController::class, 'index'])->name('brands.index');
Route::get('/brand/{slug}', [BrandController::class, 'show'])->name('brands.show');

// 4. Guest Routes (Login & Register)
>>>>>>> aea8efcd6571fcedd68bc3899243da9dee46f1ef
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// 5. Auth Routes (Logout, Profile, & Wishlist)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
<<<<<<< HEAD
=======

    // Wishlist Management
    Route::prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/', [WishlistController::class, 'index'])->name('index');
        Route::post('/{perfume}', [WishlistController::class, 'store'])->name('store');
        Route::delete('/{perfume}', [WishlistController::class, 'destroy'])->name('destroy');
    });
>>>>>>> aea8efcd6571fcedd68bc3899243da9dee46f1ef
});

// 6. Admin Routes (Kelola Parfum & Kelola Brand)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Kelola Parfum
    Route::get('/perfumes', [PerfumeController::class, 'index'])->name('perfumes.index');
    Route::get('/perfumes/create', [PerfumeController::class, 'create'])->name('perfumes.create');
    Route::post('/perfumes', [PerfumeController::class, 'store'])->name('perfumes.store');
    Route::get('/perfumes/{id}/edit', [PerfumeController::class, 'edit'])->name('perfumes.edit');
    Route::put('/perfumes/{id}', [PerfumeController::class, 'update'])->name('perfumes.update');
    Route::delete('/perfumes/{id}', [PerfumeController::class, 'destroy'])->name('perfumes.destroy');

    // Kelola Brand (CRUD Admin)
    Route::resource('brands', AdminBrandController::class)
        ->parameters(['brands' => 'brand']);
});