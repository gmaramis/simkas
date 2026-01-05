<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
        // Transaction routes
        Route::get('/transactions', [App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions/income', [App\Http\Controllers\TransactionController::class, 'addIncome'])->name('transactions.income');
        Route::post('/transactions/expense', [App\Http\Controllers\TransactionController::class, 'addExpense'])->name('transactions.expense');
    
    // Approval routes
    Route::get('/approval', [App\Http\Controllers\ApprovalController::class, 'index'])->name('approval.index');
    Route::post('/approval/approve/{id}', [App\Http\Controllers\ApprovalController::class, 'approve'])->name('approval.approve');
    Route::post('/approval/reject/{id}', [App\Http\Controllers\ApprovalController::class, 'reject'])->name('approval.reject');
    
    // Realization routes
    Route::get('/realization', [App\Http\Controllers\RealizationController::class, 'index'])->name('realization.index');
    Route::get('/realization/{id}', [App\Http\Controllers\RealizationController::class, 'show'])->name('realization.show');
    Route::get('/realization/{id}/detail', [App\Http\Controllers\RealizationController::class, 'detail'])->name('realization.detail');
    Route::post('/realization/{id}/realize', [App\Http\Controllers\RealizationController::class, 'realize'])->name('realization.realize');
    Route::get('/realization/{id}/download/{type?}', [App\Http\Controllers\RealizationController::class, 'downloadReceipt'])->name('realization.download');
    Route::get('/realization/{id}/preview/{type?}', [App\Http\Controllers\RealizationController::class, 'previewReceipt'])->name('realization.preview');
    
    // Reports routes
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/export', [App\Http\Controllers\ReportController::class, 'export'])->name('reports.export');
    
    // POS Management routes
    Route::get('/pos', function() { return view('pos.index'); })->name('pos.index');
    
    // User Management routes
    Route::get('/users', function() { return view('users.index'); })->name('users.index');
    
    // Reimbursement routes
    Route::get('/reimbursement', [App\Http\Controllers\ReimbursementController::class, 'index'])->name('reimbursement.index');
    Route::get('/reimbursement/{id}', [App\Http\Controllers\ReimbursementController::class, 'show'])->name('reimbursement.show');
    Route::post('/reimbursement/{id}/approve', [App\Http\Controllers\ReimbursementController::class, 'approve'])->name('reimbursement.approve');
    Route::post('/reimbursement/{id}/reject', [App\Http\Controllers\ReimbursementController::class, 'reject'])->name('reimbursement.reject');
    Route::post('/reimbursement/{id}/upload-transfer-proof', [App\Http\Controllers\ReimbursementController::class, 'uploadTransferProof'])->name('reimbursement.upload-transfer-proof');
    Route::get('/reimbursement/{id}/download-transfer-proof', [App\Http\Controllers\ReimbursementController::class, 'downloadTransferProof'])->name('reimbursement.download-transfer-proof');
    Route::get('/reimbursement/{id}/preview-transfer-proof', [App\Http\Controllers\ReimbursementController::class, 'previewTransferProof'])->name('reimbursement.preview-transfer-proof');
    
    // Cash Book routes
    Route::get('/cash-book', [App\Http\Controllers\CashBookController::class, 'index'])->name('cash-book.index');
    Route::get('/cash-book/{id}', [App\Http\Controllers\CashBookController::class, 'show'])->name('cash-book.show');
    Route::get('/cash-book/export', [App\Http\Controllers\CashBookController::class, 'export'])->name('cash-book.export');
    
    // Setup routes (Admin only)
    Route::middleware(['auth'])->group(function () {
        Route::get('/setup/initial-balance', [App\Http\Controllers\SetupController::class, 'initialBalance'])->name('setup.initial-balance');
        Route::post('/setup/initial-balance', [App\Http\Controllers\SetupController::class, 'storeInitialBalance'])->name('setup.store-initial-balance');
        Route::get('/setup/summary', [App\Http\Controllers\SetupController::class, 'summary'])->name('setup.summary');
    });
    
    // Income Sources routes (Admin only)
    Route::middleware('permission:manage-income-sources')->group(function () {
        Route::get('/income-sources', [App\Http\Controllers\IncomeSourceController::class, 'index'])->name('income-sources.index');
        Route::get('/income-sources/create', [App\Http\Controllers\IncomeSourceController::class, 'create'])->name('income-sources.create');
        Route::post('/income-sources', [App\Http\Controllers\IncomeSourceController::class, 'store'])->name('income-sources.store');
        Route::get('/income-sources/{id}', [App\Http\Controllers\IncomeSourceController::class, 'show'])->name('income-sources.show');
        Route::get('/income-sources/{id}/edit', [App\Http\Controllers\IncomeSourceController::class, 'edit'])->name('income-sources.edit');
        Route::put('/income-sources/{id}', [App\Http\Controllers\IncomeSourceController::class, 'update'])->name('income-sources.update');
        Route::delete('/income-sources/{id}', [App\Http\Controllers\IncomeSourceController::class, 'destroy'])->name('income-sources.destroy');
        Route::post('/income-sources/{id}/toggle-status', [App\Http\Controllers\IncomeSourceController::class, 'toggleStatus'])->name('income-sources.toggle-status');
    });
    
    // Kas Kecil routes
    Route::get('/kas-kecil', [App\Http\Controllers\KasKecilController::class, 'index'])->name('kas-kecil.index');
    Route::get('/kas-kecil/create', [App\Http\Controllers\KasKecilController::class, 'create'])->name('kas-kecil.create');
    Route::post('/kas-kecil', [App\Http\Controllers\KasKecilController::class, 'store'])->name('kas-kecil.store');
    Route::post('/kas-kecil/transfer-from-offering', [App\Http\Controllers\KasKecilController::class, 'transferFromOffering'])->name('kas-kecil.transfer-from-offering');
    Route::post('/kas-kecil/{id}/approve', [App\Http\Controllers\KasKecilController::class, 'approve'])->name('kas-kecil.approve');
    Route::post('/kas-kecil/{id}/reject', [App\Http\Controllers\KasKecilController::class, 'reject'])->name('kas-kecil.reject');
    Route::get('/kas-kecil/report', [App\Http\Controllers\KasKecilController::class, 'report'])->name('kas-kecil.report');
    Route::get('/kas-kecil/export-pdf', [App\Http\Controllers\KasKecilController::class, 'exportPdf'])->name('kas-kecil.export-pdf');
});
