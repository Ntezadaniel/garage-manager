<?php

use App\Http\Controllers\CashTransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\WorkOrderItemController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('customers/{customer_id}', [CustomerController::class, 'show'])->name('customers.show');

        Route::get('vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
        Route::post('vehicles', [VehicleController::class, 'store'])->name('vehicles.store');

        Route::get('work-orders', [WorkOrderController::class, 'index'])->name('work-orders.index');
        Route::get('work-orders/create', [WorkOrderController::class, 'create'])->name('work-orders.create');
        Route::post('work-orders', [WorkOrderController::class, 'store'])->name('work-orders.store');
        Route::get('work-orders/{work_order}', [WorkOrderController::class, 'show'])->name('work-orders.show');
        Route::put('work-orders/{work_order}', [WorkOrderController::class, 'update'])->name('work-orders.update');

        // Work Order Items (Line Items)
        Route::get('work-orders/{work_order}/items/create', [WorkOrderItemController::class, 'create'])->name('work-orders.items.create');
        Route::post('work-orders/{work_order}/items', [WorkOrderItemController::class, 'store'])->name('work-orders.items.store');
        Route::get('work-orders/{work_order}/items/{item}/edit', [WorkOrderItemController::class, 'edit'])->name('work-orders.items.edit');
        Route::put('work-orders/{work_order}/items/{item}', [WorkOrderItemController::class, 'update'])->name('work-orders.items.update');
        Route::delete('work-orders/{work_order}/items/{item}', [WorkOrderItemController::class, 'destroy'])->name('work-orders.items.destroy');

        // Cash Transactions
        Route::get('cash-transactions', [CashTransactionController::class, 'index'])->name('cash-transactions.index');
        Route::get('cash-transactions/create', [CashTransactionController::class, 'create'])->name('cash-transactions.create');
        Route::post('cash-transactions', [CashTransactionController::class, 'store'])->name('cash-transactions.store');
        Route::get('cash-transactions/{cashTransaction}', [CashTransactionController::class, 'show'])->name('cash-transactions.show');
        Route::get('cash-transactions/{cashTransaction}/edit', [CashTransactionController::class, 'edit'])->name('cash-transactions.edit');
        Route::put('cash-transactions/{cashTransaction}', [CashTransactionController::class, 'update'])->name('cash-transactions.update');
        Route::delete('cash-transactions/{cashTransaction}', [CashTransactionController::class, 'destroy'])->name('cash-transactions.destroy');
    });

require __DIR__.'/settings.php';
