<?php
namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductPhotoController;
use App\Http\Controllers\ReviewController;
use App\Models\Review;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');
// Route::get('/products',[ProductController::class , 'index'])->name("products.index");
Route::get('/products/{catid?}',[ProductController::class , 'show'])->name("products.show");
Route::get('/products/detail/{id}',[ProductController::class , 'details'])->name("products.details");
Route::get('/productsTable',[ProductController::class , 'productsTable'])->name("products.productsTable");
Route::delete('/products/remove/{id}',[ProductController::class , 'destroy'])->name('products.destroy');
Route::get('/products/edit/{id}',[ProductController::class , 'edit'])->name('products.edit');
Route::put('/products/update/{id}',[ProductController::class , 'update'])->name('products.update');
Route::put('/addProductsImages/{id}',[ProductPhotoController::class , 'index'])->name('productsPhotos.index');
Route::get('/categories',[CategoryController::class , 'index'])->name("categories.index");
// Route::get('/categories/{id}',[CategoryController::class , 'index'])->name("categories.show");
// Route::get('/products/details',function(){
// return view('welcome');
// });
Route::get('/createProducts',[ProductController::class , 'create'])->name('products.create');
Route::post('/addProducts',[ProductController::class , 'store'])->name('products.store');
Route::get('/reviews',[ReviewController::class , 'index'])->name('reviews.index');
Route::get('/cart',[CartController::class , 'index'])->name('cart.index')->middleware('auth');
// Route::post('/addToCart/{id}',[CartController::class , 'store'])->name('cart.store')->middleware('auth');
Route::get('/addToCart/{id}',[CartController::class , 'store'])->name('cart.store')->middleware('auth');
Route::delete('/cart/{id}',[CartController::class , 'destroy'])->name('cart.destroy')->middleware('auth');
Route::get('/checkoutForm',[CartController::class , 'checkoutForm'])->name('cart.checkoutForm')->middleware('auth');
Route::post('/storeOrder',[OrderController::class , 'store'])->name('order.store')->middleware('auth');

// Auth::routes(['register' => false]); //لو عايزين اسم المتخدم ميبقاش باين
Auth::routes(); 
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/admin' , function(){
    return "admin";
})->middleware('CheckRole:admin,salesman');
