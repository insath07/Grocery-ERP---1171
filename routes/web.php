<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('role:manager')->name('dashboard');

    Route::get('/product-search', [ProductController::class, 'search'])->middleware('role:manager,cashier')->name('products.search');

    Route::resource('categories', CategoryController::class)->except(['show'])->middleware('role:manager');
    Route::resource('products', ProductController::class)->middleware('role:manager');
    Route::resource('suppliers', SupplierController::class)->middleware('role:manager');
    Route::resource('customers', CustomerController::class)->middleware('role:manager,cashier');

    Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'show'])->middleware('role:manager');

    Route::get('/pos', [PosController::class, 'index'])->middleware('role:cashier')->name('pos.index');
    Route::get('/pos/search', [PosController::class, 'search'])->middleware('role:cashier')->name('pos.search');
    Route::post('/pos/sales', [PosController::class, 'store'])->middleware('role:cashier')->name('pos.store');
    Route::get('/pos/today', [PosController::class, 'today'])->middleware('role:cashier')->name('pos.today');

    Route::get('/sales/{sale}/invoice', [SaleController::class, 'invoice'])->middleware('role:manager,cashier')->name('sales.invoice');
    Route::get('/sales/{sale}/pdf', [SaleController::class, 'pdf'])->middleware('role:manager,cashier')->name('sales.pdf');
    Route::resource('sales', SaleController::class)->only(['index', 'show'])->middleware('role:manager,cashier');

    Route::get('/inventory', [InventoryController::class, 'index'])->middleware('role:manager')->name('inventory.index');
    Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->middleware('role:manager')->name('inventory.adjust');

    Route::get('/finance', [FinanceController::class, 'index'])->middleware('role:manager')->name('finance.index');
    Route::post('/finance/expenses', [FinanceController::class, 'storeExpense'])->middleware('role:manager')->name('finance.expenses.store');

    Route::get('/reports', [ReportController::class, 'index'])->middleware('role:manager')->name('reports.index');
    Route::get('/reports/{type}/export/{format}', [ReportController::class, 'export'])->middleware('role:manager')->name('reports.export');
    Route::get('/reports/{type}', [ReportController::class, 'show'])->middleware('role:manager')->name('reports.show');

    Route::get('/notifications', [NotificationController::class, 'index'])->middleware('role:manager,cashier')->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->middleware('role:manager,cashier')->name('notifications.read');

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::patch('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/settings/backup', [SettingController::class, 'backup'])->name('settings.backup');
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
