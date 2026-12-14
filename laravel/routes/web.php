<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

// JSON API for the frontend catalog bridge (public/js/catalog.js)
Route::get('/api/products', function (): JsonResponse {
    return response()->json(Product::orderBy('id')->get()->map->toCatalog());
})->name('api.products');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/sarees', [PageController::class, 'sarees'])->name('sarees');
Route::get('/collections', [PageController::class, 'collections'])->name('collections');
Route::get('/product/{sku}', [PageController::class, 'show'])->name('product.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout');

/* ---------- auth ---------- */
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::post('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
