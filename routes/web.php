<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/product', [ProdukController::class, 'index']);
Route::get('/product/detail/{id}', [ProdukController::class, 'detail'])->name('product.detail');
Route::get('/product/delete/{id}', [ProdukController::class, 'delete'])->name('product.delete');

// Auth
Route::get('/member/login', [UserController::class, 'member'])->name('member.login');
Route::get('/administrator/login', [UserController::class, 'index'])->name('admin.login');
Route::post('/administrator/auth', [UserController::class, 'auth'])->name('admin.auth');
Route::post('/member/auth', [UserController::class, 'authMember'])->name('member.auth');

// Register member
Route::get('/register', [MemberController::class, 'registerForm'])->name('member.register');
Route::post('/register', [MemberController::class, 'registerSubmit'])->name('member.submit');


// Semua route khusus USER MEMBER
Route::middleware(['member'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/member/logout', [UserController::class, 'logoutMember'])->name('member.logout');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/{id}', [CartController::class, 'store'])->name('cart.store');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Pembayaran
    Route::get('/payment/{id}', [InvoiceController::class, 'payment'])->name('invoice.payment');
    Route::post('/payment/{id}', [InvoiceController::class, 'confirm'])->name('invoice.confirm');
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoice.index');

    // ============================
    //           TOKO
    // ============================

    // Index toko user
    Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
Route::get('/stores/create', [StoreController::class, 'create'])->name('stores.create');
Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');

Route::get('/stores/{id}', [StoreController::class, 'show'])->name('stores.show');
Route::get('/stores/{id}/edit', [StoreController::class, 'edit'])->name('stores.edit');
Route::put('/stores/{id}', [StoreController::class, 'update'])->name('stores.update');
Route::delete('/stores/{id}', [StoreController::class, 'destroy'])->name('stores.destroy');

// tambah produk di dalam toko
Route::get('/stores/{id}/add-product', [StoreController::class, 'addProduct'])->name('stores.addProduct');
Route::post('/stores/{id}/add-product', [StoreController::class, 'storeProduct'])->name('stores.storeProduct');
});


// Route Admin
Route::middleware(['admin'])->group(function () {
    Route::get('/administrator', [AdminController::class, 'index']);

    // Produk
    Route::get('/administrator/product', [AdminController::class, 'product']);
    Route::get('/administrator/product/create', [ProdukController::class, 'create'])->name('product-create');
    Route::post('/administrator/product/create', [ProdukController::class, 'store'])->name('product-store');
    Route::get('/administrator/product/edit/{id}', [ProdukController::class, 'edit'])->name('product.edit');
    Route::post('/administrator/product/edit/{id}', [ProdukController::class, 'update'])->name('product.update');

    // Category
    Route::get('/administrator/category', [AdminController::class, 'category'])->name('admin.category');
    Route::post('/administrator/category', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::get('/administrator/category/edit/{id}', [AdminController::class, 'category'])->name('admin.category.edit');
    Route::get('/administrator/category/delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');
    Route::post('/administrator/category/edit/{id}', [CategoryController::class, 'update'])->name('admin.category.update');

    // Member
    Route::get('/administrator/member', [AdminController::class, 'member'])->name('admin.member');
    Route::get('/administrator/member/create', [MemberController::class, 'create'])->name('admin.member.create');
    Route::post('/administrator/member/create', [MemberController::class, 'store'])->name('admin.member.store');
    Route::get('/administrator/member/edit/{id}', [MemberController::class, 'edit'])->name('admin.member.edit');
    Route::post('/administrator/member/edit/{id}', [MemberController::class, 'update'])->name('admin.member.update');
    Route::get('/administrator/member/delete/{id}', [MemberController::class, 'delete'])->name('admin.member.delete');

    // Invoice admin
    Route::get('/administrator/invoices', [InvoiceController::class, 'index'])->name('admin.invoice.index');
    Route::post('/administrator/invoices/{id}', [InvoiceController::class, 'update'])->name('admin.invoice.update');

    Route::get('/administrator/logout', [UserController::class, 'logout'])->name('admin.logout');
});
