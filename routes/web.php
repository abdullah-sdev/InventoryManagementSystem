<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')
    ->middleware('role:admin')
    ->group(function (): void {

        Route::prefix('admin')
            ->name('admin.')
            ->group(
                function (): void {

                    Route::prefix('categories')->name('categories.')->group(
                        function (): void {
                            Route::get('/', [CategoryController::class, 'index'])->name('index');
                            Route::get('/create', [CategoryController::class, 'create'])->name('create');
                            Route::post('/', [CategoryController::class, 'store'])->name('store');
                            Route::get('/{category:id}/edit', [CategoryController::class, 'edit'])->name('edit');
                            Route::put('/{category:id}', [CategoryController::class, 'update'])->name('update');
                            Route::delete('/{category:id}', [CategoryController::class, 'destroy'])->name('destroy');

                        }
                    );

                    Route::prefix('suppliers')->name('suppliers.')->group(
                        function (): void {
                            Route::get('/', [SupplierController::class, 'index'])->name('index');
                            Route::get('/create', [SupplierController::class, 'create'])->name('create');
                            Route::post('/', [SupplierController::class, 'store'])->name('store');
                            Route::get('/{supplier:id}', [SupplierController::class, 'show'])->name('show');
                            Route::get('/{supplier:id}/edit', [SupplierController::class, 'edit'])->name('edit');
                            Route::put('/{supplier:id}', [SupplierController::class, 'update'])->name('update');
                            Route::delete('/{supplier:id}', [SupplierController::class, 'destroy'])->name('destroy');
                        }
                    );

                    Route::prefix('products')->name('products.')->group(
                        function (): void {
                            Route::get('/', [ProductController::class, 'index'])->name('index');
                            Route::get('/create', [ProductController::class, 'create'])->name('create');
                            Route::post('/', [ProductController::class, 'store'])->name('store');
                            Route::get('/{product}', [ProductController::class, 'show'])->name('show');
                            Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
                            Route::put('/{product}', [ProductController::class, 'update'])->name('update');
                            Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
                        }
                    );

                    Route::prefix('stocks')->name('stocks.')->group(
                        function (): void {
                            Route::get('/', [StockController::class, 'index'])->name('index');
                            Route::get('/create', [StockController::class, 'create'])->name('create');
                            Route::post('/', [StockController::class, 'store'])->name('store');
                            Route::get('/{product}', [StockController::class, 'show'])->name('show');
                            Route::get('/{product}/edit', [StockController::class, 'edit'])->name('edit');
                            Route::put('/{product}', [StockController::class, 'update'])->name('update');
                            Route::delete('/{product}', [StockController::class, 'destroy'])->name('destroy');
                        }
                    );

                    Route::prefix('purchaseorders')->name('purchaseorders.')->group(
                        function (): void {
                            Route::get('/', [PurchaseOrderController::class, 'index'])->name('index');
                            Route::get('/create', [PurchaseOrderController::class, 'create'])->name('create');
                            Route::post('/', [PurchaseOrderController::class, 'store'])->name('store');
                            Route::get('/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('show');
                            Route::get('/{purchaseOrder}/edit', [PurchaseOrderController::class, 'edit'])->name('edit');
                            Route::put('/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->name('update');
                            Route::delete('/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->name('destroy');

                            Route::post('/{purchaseOrder}/receive', [PurchaseOrderController::class, 'markAsReceived'])->name('purchase-orders.receive');
                        }
                    );

                }
            );
    });

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
