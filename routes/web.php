<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/shop', [PageController::class, 'shop'])->name('shop');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/account', [PageController::class, 'account'])->name('account');
Route::get('/cart', [PageController::class, 'cart'])->name('cart');
Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout');
Route::get('/wishlist', [PageController::class, 'wishlist'])->name('wishlist');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => to_route('admin.dashboard'),
        'user' => to_route('user.dashboard'),
        default => abort(403),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::view('/admin/dashboard', 'admin.dashboard')
        ->middleware('admin')
        ->name('admin.dashboard');

    Route::view('/user/dashboard', 'user.dashboard')
        ->middleware('user')
        ->name('user.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::fallback([PageController::class, 'notFound'])->name('not-found');
