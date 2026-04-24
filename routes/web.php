<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartControl;
use App\Http\Controllers\CartItemController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/', [ProductController::class, 'showProductList'])->name('products.list');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::put('/cart/{id}', [CartController::class, 'updateCartItem'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/cart/complete', [CartController::class, 'Cartcomplete'])->name('cart.complete');
Route::post('/cart/add/{id}', [CartController::class, 'addCart'])->name('cart.add');
Route::get('/orders/{id}', [CartController::class, 'listOrders'])->name('orders.info');
Route::post('/cart/cancel/{id}', [CartController::class, 'cancelCart'])->name('cart.cancel');
Route::get('/orders/details/{id}', [CartController::class, 'orderDetails'])->name('orders.details');




Route::prefix('carts')->group(function () {
Route::get('/', [CartControl::class, 'index'])->name('carts.index');
Route::get('/create', [CartControl::class, 'create'])->name('carts.create');
Route::post('/', [CartControl::class, 'store'])->name('carts.store');
Route::get('/{id}/edit', [CartControl::class, 'edit'])->name('carts.edit');
Route::put('/{id}', [CartControl::class, 'update'])->name('admin.update');
Route::delete('/{id}', [CartControl::class, 'destroy'])->name('carts.destroy');
Route::post('/approved/{id}', [CartControl::class, 'approved'])->name('carts.approved');
})->middleware('isAdmin');

Route::prefix('carts/{cartId}/items')->group(function () {
    Route::get('/', [CartItemController::class, 'index'])->name('cart_items.index');
    Route::get('/create', [CartItemController::class, 'create'])->name('cart_items.create');
    Route::post('/', [CartItemController::class, 'store'])->name('cart_items.store');
    Route::get('/{itemId}/edit', [CartItemController::class, 'edit'])->name('cart_items.edit');
    Route::put('/{itemId}', [CartItemController::class, 'update'])->name('cart_items.update');
    Route::delete('/{itemId}', [CartItemController::class, 'destroy'])->name('cart_items.destroy');
})->middleware('isAdmin');
