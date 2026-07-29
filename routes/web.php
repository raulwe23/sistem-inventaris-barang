<?php

use App\Http\Controllers\AccessRequestController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalCategories = Category::count();
    $totalItems = Item::count();
    $totalStock = Item::sum('stock');
    $recentCategories = Category::latest()->take(5)->get();

    return view('dashboard', compact('totalCategories', 'totalItems', 'totalStock', 'recentCategories'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');

    // Bisa diakses admin & staff
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);

    // Kategori - permission 'categories.manage'
    Route::middleware('permission:categories.manage')->group(function () {
        Route::resource('categories', CategoryController::class);
    });

    // Barang & Transaksi & Laporan - granular per aksi
    Route::middleware('permission:items.create')->group(function () {
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    });
    Route::middleware('permission:items.edit')->group(function () {
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    });
    Route::middleware('permission:items.delete')->group(function () {
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    });
    Route::middleware('permission:transactions.edit')->group(function () {
        Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
        Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    });
    Route::middleware('permission:transactions.delete')->group(function () {
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    });
    Route::middleware('admin')->group(function () {
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::put('/permissions', [PermissionController::class, 'update'])->name('permissions.update');
    });

    Route::middleware('permission:reports.view')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/transactions/pdf', [ReportController::class, 'transactionsPdf'])->name('reports.transactions.pdf');
        Route::get('/reports/transactions/excel', [ReportController::class, 'transactionsExcel'])->name('reports.transactions.excel');
        Route::get('/reports/stock/pdf', [ReportController::class, 'stockPdf'])->name('reports.stock.pdf');
    });

    // Permintaan Akses (Staff <-> Admin)
    Route::get('/access-requests', [AccessRequestController::class, 'index'])->name('access-requests.index');
    Route::get('/access-requests/create', [AccessRequestController::class, 'create'])->name('access-requests.create');
    Route::post('/access-requests', [AccessRequestController::class, 'store'])->name('access-requests.store');
    Route::middleware('admin')->group(function () {
        Route::put('/access-requests/{accessRequest}/approve', [AccessRequestController::class, 'approve'])->name('access-requests.approve');
        Route::put('/access-requests/{accessRequest}/reject', [AccessRequestController::class, 'reject'])->name('access-requests.reject');
    });
});

require __DIR__.'/auth.php';
