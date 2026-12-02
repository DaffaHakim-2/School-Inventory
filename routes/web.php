<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLoanController;
use App\Http\Controllers\AdminReturnController;
use App\Http\Controllers\AdminReportController;

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\UserDashboardController;


// HALAMAN UTAMA

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

//  DASHBOARD PENGARAH BERDASARKAN ROLE

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ROUTE KHUSUS ADMIN

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD

        Route::get('dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // KATEGORI

        Route::get('categories/trashed', [CategoryController::class, 'trashed'])
            ->name('categories.trashed');

        Route::patch('categories/{category}/restore', [CategoryController::class, 'restore'])
            ->name('categories.restore');

        Route::resource('categories', CategoryController::class);

        // BARANG

        Route::get('items/trashed', [ItemController::class, 'trashed'])
            ->name('items.trashed');

        Route::patch('items/{item}/restore', [ItemController::class, 'restore'])
            ->name('items.restore');

        Route::post('items/{item}/adjust-stock', [ItemController::class, 'adjustStock'])
            ->name('items.adjust-stock');

        Route::resource('items', ItemController::class);

        // PENGGUNA

        Route::get('users/trashed', [UserController::class, 'trashed'])
            ->name('users.trashed');

        Route::patch('users/{user}/restore', [UserController::class, 'restore'])
            ->name('users.restore');

        Route::resource('users', UserController::class);

        Route::put('users/{user}/reset-password', [UserController::class, 'resetPassword'])
            ->name('users.reset-password');


        // PEMINJAMAN

        Route::get('loans', [AdminLoanController::class, 'index'])
            ->name('loans.index');

        Route::get('loans/{loan}', [AdminLoanController::class, 'show'])
            ->name('loans.show');

        Route::post('loans/{loan}/approve', [AdminLoanController::class, 'approve'])
            ->name('loans.approve');

        Route::post('loans/{loan}/reject', [AdminLoanController::class, 'reject'])
            ->name('loans.reject');

        Route::post('loans/{loan}/issue', [AdminLoanController::class, 'issue'])
            ->name('loans.issue');

        // PENGEMBALIAN

        Route::get('returns', [AdminReturnController::class, 'index'])
            ->name('returns.index');

        Route::post('loans/{loan}/returns', [AdminReturnController::class, 'store'])
            ->name('loans.returns.store');

        // LAPORAN
        Route::get('reports', [AdminReportController::class, 'index'])
            ->name('reports.index');

        Route::get('reports/loans/pdf', [AdminReportController::class, 'loansPdf'])
            ->name('reports.loans.pdf');

        Route::get('reports/returns/pdf', [AdminReportController::class, 'returnsPdf'])
            ->name('reports.returns.pdf');

        Route::get('reports/stock-in/pdf', [AdminReportController::class, 'stockInPdf'])
            ->name('reports.stock-in.pdf');

        Route::get('reports/stock-out/pdf', [AdminReportController::class, 'stockOutPdf'])
            ->name('reports.stock-out.pdf');

        Route::get('reports/damaged/pdf', [AdminReportController::class, 'damagedPdf'])
            ->name('reports.damaged.pdf');

        // LOG AKTIVITAS
        Route::get('activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');
    });
 
// ROUTE KHUSUS USER

Route::middleware(['auth', 'verified', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // DASHBOARD

        Route::get('dashboard', [UserDashboardController::class, 'index'])
            ->name('dashboard');

        // PEMINJAMAN

        Route::get('loans', [LoanController::class, 'index'])
            ->name('loans.index');

        Route::get('loans/create', [LoanController::class, 'create'])
            ->name('loans.create');

        Route::post('loans', [LoanController::class, 'store'])
            ->name('loans.store');

        Route::get('loans/{loan}', [LoanController::class, 'show'])
            ->name('loans.show');
    });

// ROUTE PROFILE

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ROUTE AUTENTIKASI LARAVEL BREEZE

require __DIR__ . '/auth.php';
