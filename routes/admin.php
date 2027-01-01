<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductReviewController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\RackController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::middleware('can:dashboard.view')->get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('media', [MediaController::class, 'index'])->middleware('can:media.view')->name('media.index');
        Route::post('media', [MediaController::class, 'store'])->middleware('can:media.create')->name('media.store');
        Route::delete('media', [MediaController::class, 'destroy'])->middleware('can:media.delete')->name('media.destroy');
        Route::get('contact-messages', [ContactMessageController::class, 'index'])
            ->middleware('can:contact_messages.view')
            ->name('contact-messages.index');
        Route::resource('products', ProductController::class)
            ->middlewareFor(['index', 'show'], 'can:products.view')
            ->middlewareFor(['create', 'store'], 'can:products.create')
            ->middlewareFor(['edit', 'update'], 'can:products.edit')
            ->middlewareFor('destroy', 'can:products.delete');
        Route::resource('articles', ArticleController::class)
            ->middlewareFor(['index', 'show'], 'can:articles.view')
            ->middlewareFor(['create', 'store'], 'can:articles.create')
            ->middlewareFor(['edit', 'update'], 'can:articles.edit')
            ->middlewareFor('destroy', 'can:articles.delete');
        Route::get('reviews', [ProductReviewController::class, 'index'])->middleware('can:reviews.view')->name('reviews.index');
        Route::patch('reviews/{review}/status', [ProductReviewController::class, 'updateStatus'])->middleware('can:reviews.edit')->name('reviews.status');
        Route::delete('reviews/{review}', [ProductReviewController::class, 'destroy'])->middleware('can:reviews.delete')->name('reviews.destroy');
        Route::resource('racks', RackController::class)
            ->middlewareFor(['index', 'show'], 'can:racks.view')
            ->middlewareFor(['create', 'store'], 'can:racks.create')
            ->middlewareFor(['edit', 'update'], 'can:racks.edit')
            ->middlewareFor('destroy', 'can:racks.delete');
        Route::resource('attributes', AttributeController::class)
            ->middlewareFor(['index', 'show'], 'can:attributes.view')
            ->middlewareFor(['create', 'store'], 'can:attributes.create')
            ->middlewareFor(['edit', 'update'], 'can:attributes.edit')
            ->middlewareFor('destroy', 'can:attributes.delete');
        Route::resource('suppliers', SupplierController::class)
            ->middlewareFor(['index', 'show'], 'can:suppliers.view')
            ->middlewareFor(['create', 'store'], 'can:suppliers.create')
            ->middlewareFor(['edit', 'update'], 'can:suppliers.edit')
            ->middlewareFor('destroy', 'can:suppliers.delete');
        Route::resource('purchases', PurchaseController::class)
            ->middlewareFor(['index', 'show'], 'can:purchases.view')
            ->middlewareFor(['create', 'store'], 'can:purchases.create')
            ->middlewareFor(['edit', 'update'], 'can:purchases.edit')
            ->middlewareFor('destroy', 'can:purchases.delete');
        Route::post('purchases/{purchase}/confirm', [PurchaseController::class, 'confirm'])
            ->middleware('can:purchases.edit')
            ->name('purchases.confirm');
        Route::post('orders/bulk-print', [OrderController::class, 'bulkPrint'])
            ->middleware('can:orders.view')
            ->name('orders.bulk-print');
        Route::get('orders/{order}/invoice', [OrderController::class, 'invoice'])
            ->middleware('can:orders.view')
            ->name('orders.invoice');
        Route::resource('orders', OrderController::class)
            ->only(['index', 'show'])
            ->middlewareFor(['index', 'show'], 'can:orders.view');
        Route::get('notifications', [NotificationController::class, 'index'])
            ->middleware('can:notifications.view')
            ->name('notifications.index');
        Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
            ->middleware('can:notifications.edit')
            ->name('notifications.read');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->middleware('can:orders.edit')
            ->name('orders.status');
        Route::get('reports', [ReportController::class, 'index'])
            ->middleware('can:reports.view')
            ->name('reports.index');
        Route::get('inventory', [InventoryController::class, 'index'])
            ->middleware('can:inventory.view')
            ->name('inventory.index');
        Route::post('inventory/adjustments', [InventoryController::class, 'adjust'])
            ->middleware('can:inventory.edit')
            ->name('inventory.adjust');
        Route::post('inventory/transfers', [InventoryController::class, 'transfer'])
            ->middleware('can:inventory.edit')
            ->name('inventory.transfer');
        Route::resource('warehouses', WarehouseController::class)
            ->middlewareFor(['index', 'show'], 'can:warehouses.view')
            ->middlewareFor(['create', 'store'], 'can:warehouses.create')
            ->middlewareFor(['edit', 'update'], 'can:warehouses.edit')
            ->middlewareFor('destroy', 'can:warehouses.delete');
        Route::get('pos', [PosController::class, 'index'])->middleware('can:pos.view')->name('pos.index');
        Route::post('pos', [PosController::class, 'store'])->middleware('can:pos.create')->name('pos.store');
        Route::resource('customers', CustomerController::class)
            ->middlewareFor(['index', 'show'], 'can:customers.view')
            ->middlewareFor(['create', 'store'], 'can:customers.create')
            ->middlewareFor(['edit', 'update'], 'can:customers.edit')
            ->middlewareFor('destroy', 'can:customers.delete');
        Route::resource('categories', CategoryController::class)
            ->middlewareFor(['index', 'show'], 'can:categories.view')
            ->middlewareFor(['create', 'store'], 'can:categories.create')
            ->middlewareFor(['edit', 'update'], 'can:categories.edit')
            ->middlewareFor('destroy', 'can:categories.delete');
        Route::resource('coupons', CouponController::class)
            ->except('show')
            ->middlewareFor('index', 'can:coupons.view')
            ->middlewareFor(['create', 'store'], 'can:coupons.create')
            ->middlewareFor(['edit', 'update'], 'can:coupons.edit')
            ->middlewareFor('destroy', 'can:coupons.delete');
        Route::middleware('can:users.view')->group(function (): void {
            Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        });
        Route::middleware('can:users.create')->group(function (): void {
            Route::get('users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
        });
        Route::middleware('can:users.edit')->group(function (): void {
            Route::get('users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        });
        Route::delete('users/{user}', [AdminUserController::class, 'destroy'])
            ->middleware('can:users.delete')
            ->name('users.destroy');
        Route::middleware('can:roles.view')->group(function (): void {
            Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        });
        Route::middleware('can:roles.create')->group(function (): void {
            Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
            Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
        });
        Route::middleware('can:roles.edit')->group(function (): void {
            Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
            Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        });
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])
            ->middleware('can:roles.delete')
            ->name('roles.destroy');
        Route::get('settings', [SettingController::class, 'edit'])->middleware('can:settings.view')->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->middleware('can:settings.edit')->name('settings.update');
    });
