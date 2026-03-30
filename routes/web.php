<?php
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// USER ROUTES
Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/cart', [UserController::class, 'cart'])->name('user.cart');
    Route::get('/user/add-to-cart/{id}', [UserController::class, 'addToCart'])->name('user.addToCart');
    Route::get('/user/remove-from-cart/{id}', [UserController::class, 'removeFromCart'])->name('user.removeFromCart');
    Route::get('/user/checkout', [UserController::class, 'checkout'])->name('user.checkout');
});


// ADMIN ROUTES
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [HomeController::class, 'index'])->name('admin.index');
});

Route::get('/customer', [HomeController::class, 'customer'])->name('customer');
// Route::get('/edit', [HomeController::class, 'edit'])->name('edit');
// Route::post('/update', [HomeController::class, 'update'])->name('update');
// Route::get('/delete/{id}', [HomeController::class, 'delete'])->name('delete');



// POS Routes
Route::get('/pos', [PosController::class, 'index'])->name('pos');
Route::get('/pos/add-to-cart/{id}', [PosController::class, 'addToCart'])->name('pos.addToCart');
Route::get('/pos/remove-from-cart/{id}', [PosController::class, 'removeFromCart'])->name('pos.removeFromCart');
Route::get('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');

// Category routes
Route::controller(CategoryController::class)->group(function () {
    Route::get('/category', 'index')->name('category');
    Route::post('/category/update/{id}', 'update')->name('category.update');
    Route::get('/category/delete/{id}', 'delete')->name('category.deleted');
    Route::post('/category/store', 'store')->name('category.store');
});

// Product routes
Route::controller(ProductController::class)->group(function () {
    Route::get('/product','index')->name('product');
    Route::post('/product/store','store')->name('product.store');
    Route::put('/product/update/{id}', 'update')->name('product.update');
    Route::delete('/product/delete/{id}', 'delete')->name('product.delete');
});
