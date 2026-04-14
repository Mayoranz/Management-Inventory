<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VarianProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CardStockController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
});

# 🔥 ROOT → arahkan ke login (JANGAN view langsung)
Route::get('/', function () {
    return redirect()->route('login');
});

# 🔥 AUTH (cukup sekali!)
Auth::routes();

# 🔥 AFTER LOGIN
Route::get('/home', [HomeController::class, 'index'])
    ->name('home');

# 🔥 USER AREA (LOGIN WAJIB)
Route::middleware(['auth'])->group(function () {

    Route::prefix('master-data')->name('master-data.')->group(function () {

        Route::resource('categories', CategoryProductController::class);
        Route::resource('products', ProductController::class);

        Route::resource('varian-products', VarianProductController::class)
            ->only(['store', 'update', 'destroy']);

        Route::resource('inventories', InventoryController::class)
            ->only(['index']);
    });

    Route::get('/card-stock/{no_sku}', 
        [CardStockController::class, 'cardStock']
    )->name('card-stock.cardStock');

});