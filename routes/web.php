<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;

// Landing page
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});


Route::middleware('auth')->group(function () {
    // Dashboard - semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // User management - hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class);
        Route::get('/fines/report', [FineController::class, 'report'])->name('fines.report');
        
        // Report routes - hanya admin
        Route::get('/reports', [ReportController::class, 'index'])->name('report.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('report.export');
        Route::get('/reports/export-borrowings', [ReportController::class, 'exportBorrowings'])->name('report.export-borrowings');
        Route::get('/reports/export-fines', [ReportController::class, 'exportFines'])->name('report.export-fines');
        Route::get('/reports/export-items', [ReportController::class, 'exportItems'])->name('report.export-items');

        // Activity Log routes - hanya admin
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/activity-logs/filter', [ActivityLogController::class, 'filter'])->name('activity-logs.filter');
        Route::get('/activity-logs/login', [ActivityLogController::class, 'loginActivities'])->name('activity-logs.login');
        Route::get('/activity-logs/{log}', [ActivityLogController::class, 'show'])->name('activity-logs.show');
    });

    // Item management - admin dan petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('items', ItemController::class);
    });

    // Borrowing - semua role
    Route::resource('borrowings', BorrowingController::class);
    Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::post('/borrowings/{borrowing}/confirm-borrow', [BorrowingController::class, 'confirmBorrow'])->name('borrowings.confirmBorrow');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return');
    Route::post('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');

    // Fine management
    Route::resource('fines', FineController::class, ['only' => ['index', 'show']]);
    Route::post('/fines/{fine}/pay', [FineController::class, 'payFine'])->name('fines.pay');
    Route::post('/fines/check-overdue', [FineController::class, 'checkOverdue'])->name('fines.checkOverdue');
});

require __DIR__.'/auth.php';
