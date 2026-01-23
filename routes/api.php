<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\WarehouseController;
use App\Http\Middleware\ApiAuthentication;
use Illuminate\Support\Facades\Route;


Route::post('/login', [AuthController::class, 'login']);// don


Route::middleware([ApiAuthentication::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Warehouse Routes
    Route::prefix('warehouses')->group(function () {
        Route::get('/', [WarehouseController::class, 'index']);// don
        Route::get('/{id}', [WarehouseController::class, 'show']); // don
        Route::post('/', [WarehouseController::class, 'store']); // don
        Route::put('/{id}', [WarehouseController::class, 'update']); // don
        Route::delete('/{id}', [WarehouseController::class, 'destroy']); // don
    });

    // Inventory Item Routes
    Route::prefix('inventory-items')->group(function () {
        Route::get('/', [InventoryItemController::class, 'index']); // don
        Route::get('/{id}', [InventoryItemController::class, 'show']); // don
        Route::post('/', [InventoryItemController::class, 'store']); // don
        Route::put('/{id}', [InventoryItemController::class, 'update']); // don
        Route::delete('/{id}', [InventoryItemController::class, 'destroy']); // don
    });


    // Stock Management Routes
    Route::prefix('stocks')->group(function () {
        Route::post('/add', [StockController::class, 'addStock']); // don
    });


    // Warehouse Inventory Routes
    Route::prefix('warehouses/{warehouseId}/inventory')->group(function () {
        Route::get('/', [InventoryItemController::class, 'warehouseInventory']); // don
    });

    Route::post('/stock-transfers', [StockController::class, 'transferStock']); // don

});
