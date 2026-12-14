<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditionController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarrantyController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // Tous les rôles : consultation du stock et ventes au comptoir
    Route::get('/articles', [ProductController::class, 'index'])->name('products.index');
    Route::get('/alertes', AlertController::class)->name('alerts.index');
    Route::get('/garanties', WarrantyController::class)->name('warranty.index');
    Route::get('/ventes', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/ventes/nouvelle', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/ventes', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/ventes/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::get('/ventes/{sale}/ticket', [SaleController::class, 'receipt'])->name('sales.receipt');

    // Administrateur et gestionnaire de stock
    Route::middleware('role:admin,gestionnaire')->group(function () {
        Route::get('/articles/nouveau', [ProductController::class, 'create'])->name('products.create');
        Route::post('/articles', [ProductController::class, 'store'])->name('products.store');
        Route::get('/articles/{product}/modifier', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/articles/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/articles/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('fournisseurs', SupplierController::class)
            ->parameters(['fournisseurs' => 'supplier'])->names('suppliers');

        Route::get('/mouvements', [StockMovementController::class, 'index'])->name('movements.index');
        Route::get('/mouvements/entree', [StockMovementController::class, 'createEntry'])->name('movements.entry');
        Route::post('/mouvements/entree', [StockMovementController::class, 'storeEntry'])->name('movements.entry.store');
        Route::get('/mouvements/sortie', [StockMovementController::class, 'createExit'])->name('movements.exit');
        Route::post('/mouvements/sortie', [StockMovementController::class, 'storeExit'])->name('movements.exit.store');

        Route::get('/inventaire', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventaire', [InventoryController::class, 'store'])->name('inventory.store');

        Route::post('/ventes/{sale}/annuler', [SaleController::class, 'cancel'])->name('sales.cancel');
        Route::get('/rapports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/rapports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/editions', [EditionController::class, 'index'])->name('editions.index');
        Route::get('/editions/{type}', [EditionController::class, 'show'])->name('editions.show');
    });

    Route::get('/articles/{product}', [ProductController::class, 'show'])->name('products.show');

    // Administrateur uniquement
    Route::middleware('role:admin')->group(function () {
        Route::resource('utilisateurs', UserController::class)
            ->parameters(['utilisateurs' => 'user'])->names('users')->except('show');
    });
});
