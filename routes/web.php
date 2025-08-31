<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirstController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// Login routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Admin routes (authenticated users only)
// Categories

// Admin dashboard (authenticated users only)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // Admin Products
    Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products/store', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/edit/{id}', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::post('/admin/products/update/{id}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/delete/{id}', [ProductController::class, 'destroy'])->name('admin.products.delete');

    // Admin Categories
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/admin/categories/store', [CategoryController::class, 'store'])->name('admin.categories.store');

    Route::get('/admin/categories/edit/{id}', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/update/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.delete');

    // Admin Messages
    Route::get('/admin/messages', [ContactAdminController::class, 'index'])->name('admin.messages');
});


    Route::get('/admin/messages', [ContactAdminController::class, 'index'])->name('admin.messages');


// Frontend routes
Route::get('/', [FirstController::class, 'MainPage'])->name('home');
Route::get('/product/{catid?}', [FirstController::class, 'CatgProduct']);
Route::get('/category', [FirstController::class, 'GetAllCateg']);
Route::get('/products', [FirstController::class, 'index'])->name('products.index');

// Single product page
Route::get('/singleproduct/{id}', [ProductController::class, 'show'])->name('product.show');

// Cart routes
Route::post('/product/{productId}/add-to-cart', [ProductController::class, 'addToCart'])->name('product.addToCart');
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

// Contact
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::delete('/messages/{id}', [ContactController::class, 'destroy'])->name('messages.destroy');

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// Search
Route::post('/search', [ProductController::class, 'search'])->name('product.search');
