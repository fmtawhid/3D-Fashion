<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/shop', [PageController::class, 'shop'])->name('shop');
Route::get('/articles', [PageController::class, 'articles'])->name('articles.index');
Route::get('/articles/{article:slug}', [PageController::class, 'article'])->name('articles.show');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::get('/account', [PageController::class, 'account'])->name('account');
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/items/{product}', [CartController::class, 'add'])->name('cart.items.store');
Route::patch('/cart/items/{itemKey}', [CartController::class, 'update'])->name('cart.items.update');
Route::delete('/cart/items/{itemKey}', [CartController::class, 'destroy'])->name('cart.items.destroy');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/coupon-preview', [CheckoutController::class, 'previewCoupon'])
    ->middleware('throttle:60,1')
    ->name('checkout.coupon.preview');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/orders/confirmation/{token}', [CheckoutController::class, 'confirmation'])->name('orders.confirmation');
Route::get('/track-order', [OrderTrackingController::class, 'show'])
    ->middleware('throttle:10,1')
    ->name('orders.track');
Route::get('/wishlist', [PageController::class, 'wishlist'])->name('wishlist');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => to_route('admin.dashboard'),
        'user' => to_route('user.dashboard'),
        default => abort(403),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/products/{product:slug}/reviews', [ProductReviewController::class, 'store'])
        ->name('products.reviews.store');
    Route::put('/products/{product:slug}/reviews/{review}', [ProductReviewController::class, 'update'])
        ->name('products.reviews.update');

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->middleware('user')
        ->name('user.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

Route::fallback([PageController::class, 'notFound'])->name('not-found');
