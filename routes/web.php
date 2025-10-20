<?php

use App\Http\Controllers\cartController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\productController;
use App\Http\Controllers\RegisterAndLogInController;
use App\Http\Controllers\reviewController;
use App\Http\Controllers\shopController;
use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Route;


//FrontEnd
Route::get('/', [homeController::class, 'homePage'])->name('homePage');
Route::get('/shopPage', [shopController::class, 'shopPage'])->name('shopPage');
Route::get('/aboutUs', [shopController::class, 'aboutUs'])->name('aboutUs');
Route::get('/contactUs', [shopController::class, 'contactUs'])->name('contactUs');
Route::get('/productDetails/{slug}', [shopController::class, 'productDetails'])->name('productDetails');
Route::post('/products/{product}/reviews', [reviewController::class, 'reviewStore'])->name('reviewStore');
Route::post('/cart/add', action: [cartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'showCart'])->name('cart.show');
Route::post('/cart/remove/{cartItemId}', [cartController::class, 'removeFromCart'])->name('cart.remove');


//Register
Route::get('/showRegisterForm', [RegisterAndLogInController::class, 'showRegisterForm'])->name('showRegisterForm');
Route::post('/register', [RegisterAndLogInController::class, 'register'])->name('register');

//Login
Route::get('/showLogInForm', [RegisterAndLogInController::class, 'showLogInForm'])->name('showLogInForm');
Route::post('/logIn', [RegisterAndLogInController::class, 'logIn'])->name('logIn');

//Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/')->with('success', 'You have been logged out.');
})->name('logout');

Route::middleware(['auth', 'admin.email'])->group(function () {

    //user
    Route::get('/showUser', [userController::class, 'showUser'])->name('showUser');
    Route::get('/users/{user}/edit', [userController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [userController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [userController::class, 'destroy'])->name('users.destroy');

    //category
    Route::get('/categories/create', [categoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [categoryController::class, 'store'])->name('categories.store');
    Route::get('/showCategory', [categoryController::class, 'showCategory'])->name('showCategory');
    Route::get('/categories/{category}/edit', [categoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [categoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [categoryController::class, 'destroy'])->name('categories.destroy');

    //Product
    Route::get('/products/create', [productController::class, 'create'])->name('products.create');
    Route::post('/products', [productController::class, 'store'])->name('products.store');
    Route::get('/showProduct', [productController::class, 'showProduct'])->name('showProduct');
    Route::get('/products/{product}/edit', [productController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [productController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [productController::class, 'destroy'])->name('products.destroy');

});
