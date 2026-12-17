<?php

use Illuminate\Support\Facades\Route;

Route::get('/pemesanan', function () {
    return view('pemesanan');
});


/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ShopController::class, 'index'])->name('shop.index');
// {product:slug} = route model binding memakai kolom slug, bukan id.
Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::view('/styleguide', 'styleguide')->name('styleguide');
Route::get('/integrasi-api', [ThirdPartyApiController::class, 'index'])->name('integrasi-api');
Route::get('/api/wilayah/regencies/{provinceId}', [ThirdPartyApiController::class, 'regencies'])->name('api.wilayah.regencies');
Route::get('/api/cuaca', [ThirdPartyApiController::class, 'weather'])->name('api.cuaca');

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Panel admin (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Saat ini hanya Read. Pada praktikum CRUD, baris di bawah diganti dengan:
    // Route::resource('products', AdminProductController::class)->except('show');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
});
