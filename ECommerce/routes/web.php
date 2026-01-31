<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\SlideshowController;
use App\Http\Controllers\ProdukPromoController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartDetailController;
use App\Http\Controllers\AlamatPengirimanController;

// Auth Routes
Auth::routes();

// Public Routes (Homepage)
Route::get('/', [HomepageController::class, 'index']);
Route::get('/about', [HomepageController::class, 'about']);
Route::get('/kontak', [HomepageController::class, 'kontak']);
Route::get('/kategori', [HomepageController::class, 'kategori']);
Route::get('/kategori/{slug}', [HomepageController::class, 'kategoribyslug']);
Route::get('/produk', [HomepageController::class, 'produk']);
Route::get('/produk/{id}', [HomepageController::class, 'produkdetail']);

// Admin Routes
Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function() {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('admin');

    // Manajemen Kategori
    Route::resource('/kategori', KategoriController::class)->names('kategori');
    Route::post('imagekategori', [KategoriController::class, 'uploadimage']);
    Route::delete('imagekategori/{id}', [KategoriController::class, 'deleteimage']);

    // Manajemen Produk
    Route::resource('/produk', ProdukController::class)->names('produk');
    Route::post('produkimage', [ProdukController::class, 'uploadimage']);
    Route::delete('produkimage/{id}', [ProdukController::class, 'deleteimage']);
    Route::get('loadprodukasync/{id}', [ProdukController::class, 'loadasync']);

    // Manajemen Promo & Slideshow
    Route::resource('promo', ProdukPromoController::class)->names('promo');
    Route::resource('slideshow', SlideshowController::class)->names('slideshow');

    // Manajemen Image Umum
    Route::get('/image', [ImageController::class, 'index'])->name('image.index');
    Route::post('/image', [ImageController::class, 'store'])->name('image.store');
    Route::delete('/image/{id}', [ImageController::class, 'destroy'])->name('image.destroy');

    // Manajemen Transaksi & Customer
    Route::resource('/transaksi', TransaksiController::class)->names('transaksi');
    Route::resource('/customer', CustomerController::class)->names('customer');

    // Manajemen User & Setting
    Route::get('/profil', [UserController::class, 'index'])->name('profil');
    Route::get('/setting', [UserController::class, 'setting'])->name('setting');
});

// Customer Routes (Shopping Cart) - requires authentication
Route::group(['middleware' => 'auth'], function() {
    // Cart & Checkout
    Route::resource('/cart', CartController::class);
    Route::patch('kosongkan/{id}', [CartController::class, 'kosongkan']);
    Route::resource('/cartdetail', CartDetailController::class);
    Route::resource('/alamatpengiriman', AlamatPengirimanController::class);
    Route::get('checkout', [CartController::class, 'checkout']);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
