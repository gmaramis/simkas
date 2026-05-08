<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SsoLoginController;
use App\Http\Controllers\BookPeriodController;
use App\Http\Controllers\CashBookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IbadahController;
use App\Http\Controllers\IncomeSourceController;
use App\Http\Controllers\KasKecilCategoryController;
use App\Http\Controllers\KasKecilController;
use App\Http\Controllers\KasKecilSubcategoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RbacController;
use App\Http\Controllers\RealizationController;
use App\Http\Controllers\ReimbursementController;
use App\Http\Controllers\ReleaseNotesController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\SocialFundController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\YouthFundController;
use Illuminate\Support\Facades\Route;

// Public routes — akar aplikasi mengarah ke form login (halaman beranda publik dihapus)
Route::redirect('/', '/login');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/auth/sso', [SsoLoginController::class, 'redirectToProvider'])->name('login.sso');
Route::get('/auth/sso/callback', [SsoLoginController::class, 'handleCallback'])->name('login.sso.callback');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes - Optimasi: Group semua routes yang memerlukan auth
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (profil sendiri)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.update-photo');
    Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('profile.remove-photo');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');

    Route::get('/versi', [ReleaseNotesController::class, 'index'])->name('release-notes.index');

    // Transaction routes (bukan gembala pemuda — mereka memakai /dana-youth)
    Route::middleware('permission:create-transactions|view-all-transactions')->group(function () {
        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [TransactionController::class, 'index'])->name('index');
            Route::post('/income', [TransactionController::class, 'addIncome'])->name('income');
            Route::post('/expense', [TransactionController::class, 'addExpense'])->name('expense');
        });
    });

    Route::middleware('permission:view-youth-fund|create-transactions|view-all-transactions')->group(function () {
        Route::get('/dana-youth', [YouthFundController::class, 'index'])->name('youth-fund.index');
    });

    Route::middleware('permission:manage-youth-fund-transactions|create-transactions')->group(function () {
        Route::post('/dana-youth/income', [YouthFundController::class, 'storeIncome'])->name('youth-fund.income');
        Route::post('/dana-youth/expense', [YouthFundController::class, 'storeExpense'])->name('youth-fund.expense');
    });

    Route::middleware('permission:view-social-fund|create-transactions|view-all-transactions')->group(function () {
        Route::get('/dana-sosial', [SocialFundController::class, 'index'])->name('social-fund.index');
    });

    Route::middleware('permission:manage-social-fund-transactions|create-transactions')->group(function () {
        Route::post('/dana-sosial/income', [SocialFundController::class, 'storeIncome'])->name('social-fund.income');
        Route::post('/dana-sosial/expense', [SocialFundController::class, 'storeExpense'])->name('social-fund.expense');
    });

    // Approval routes (gembala pemuda tidak dapat mengakses langsung)
    Route::middleware(['finance_except_youth', 'finance_except_kas_office'])->prefix('approval')->name('approval.')->group(function () {
        Route::get('/', [ApprovalController::class, 'index'])->name('index');
        Route::post('/approve/{id}', [ApprovalController::class, 'approve'])->name('approve');
        Route::post('/reject/{id}', [ApprovalController::class, 'reject'])->name('reject');
    });

    // Realisation: gembala pemuda hanya melihat pengajuan Youth miliknya (filter di controller)
    // Realisasi: gembala youth tetap perlu akses; staf kas saja yang diblok di sini
    Route::middleware(['finance_except_kas_office'])->prefix('realization')->name('realization.')->group(function () {
        Route::get('/', [RealizationController::class, 'index'])->name('index');
        Route::get('/{id}/purchase-receipts/{purchaseReceipt}/download', [RealizationController::class, 'downloadPurchaseReceiptLine'])->name('download-purchase-line');
        Route::get('/{id}/purchase-receipts/{purchaseReceipt}/preview', [RealizationController::class, 'previewPurchaseReceiptLine'])->name('preview-purchase-line');
        Route::get('/{id}', [RealizationController::class, 'show'])->name('show');
        Route::get('/{id}/detail', [RealizationController::class, 'detail'])->name('detail');
        Route::post('/{id}/realize', [RealizationController::class, 'realize'])->name('realize');
        Route::get('/{id}/download/{type?}', [RealizationController::class, 'downloadReceipt'])->name('download');
        Route::get('/{id}/preview/{type?}', [RealizationController::class, 'previewReceipt'])->name('preview');
    });

    // Reports routes
    Route::middleware(['finance_except_youth', 'finance_except_kas_office'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::post('/export', [ReportController::class, 'export'])->name('export');
    });

    // POS Management routes
    Route::middleware(['role_or_permission:admin|manage-pos', 'finance_except_youth', 'finance_except_kas_office'])
        ->prefix('pos')
        ->name('pos.')
        ->group(function () {
            Route::get('/', [PosController::class, 'index'])->name('index');
            Route::post('/', [PosController::class, 'store'])->name('store');
            Route::get('/{pos}', [PosController::class, 'show'])->name('show');
            Route::put('/{pos}', [PosController::class, 'update'])->name('update');
            Route::post('/{pos}/toggle-active', [PosController::class, 'toggleActive'])->name('toggle-active');
        });

    // User Management routes (multi-role)
    Route::middleware(['permission:manage-users', 'finance_except_youth', 'finance_except_kas_office'])->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/password', [UserManagementController::class, 'updatePassword'])->name('users.update-password');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

        // RBAC management
        Route::prefix('admin/rbac')->name('admin.rbac.')->group(function () {
            Route::get('/', [RbacController::class, 'index'])->name('index');
            Route::post('/roles', [RbacController::class, 'storeRole'])->name('roles.store');
            Route::put('/roles/{role}', [RbacController::class, 'updateRole'])->name('roles.update');
            Route::post('/roles/{role}/permissions', [RbacController::class, 'syncRolePermissions'])->name('roles.sync-permissions');
            Route::post('/permissions', [RbacController::class, 'storePermission'])->name('permissions.store');
            Route::put('/permissions/{permission}', [RbacController::class, 'updatePermission'])->name('permissions.update');
        });
    });

    // Reimbursement routes
    Route::middleware(['finance_except_youth', 'finance_except_kas_office'])->prefix('reimbursement')->name('reimbursement.')->group(function () {
        Route::get('/', [ReimbursementController::class, 'index'])->name('index');
        Route::get('/{id}', [ReimbursementController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [ReimbursementController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [ReimbursementController::class, 'reject'])->name('reject');
        Route::post('/{id}/upload-transfer-proof', [ReimbursementController::class, 'uploadTransferProof'])->name('upload-transfer-proof');
        Route::get('/{id}/download-transfer-proof', [ReimbursementController::class, 'downloadTransferProof'])->name('download-transfer-proof');
        Route::get('/{id}/preview-transfer-proof', [ReimbursementController::class, 'previewTransferProof'])->name('preview-transfer-proof');
    });

    // Cash Book routes
    Route::middleware(['finance_except_youth', 'finance_except_kas_office'])->prefix('cash-book')->name('cash-book.')->group(function () {
        Route::get('/', [CashBookController::class, 'index'])->name('index');
        // Harus sebelum /{id} agar "export" tidak dianggap id transaksi
        Route::get('/export', [CashBookController::class, 'export'])->name('export');
        Route::get('/{id}', [CashBookController::class, 'show'])->name('show');
    });

    // Tutup buku periode (transaksi umum & kas kecil)
    Route::middleware(['permission:manage-book-periods', 'finance_except_youth', 'finance_except_kas_office'])
        ->prefix('book-periods')
        ->name('book-periods.')
        ->group(function () {
            Route::get('/', [BookPeriodController::class, 'index'])->name('index');
            Route::post('/close', [BookPeriodController::class, 'close'])->name('close');
            Route::delete('/reopen', [BookPeriodController::class, 'reopen'])->name('reopen');
        });

    // Setup routes
    Route::middleware(['finance_except_youth', 'finance_except_kas_office'])->prefix('setup')->name('setup.')->group(function () {
        Route::get('/initial-balance', [SetupController::class, 'initialBalance'])->name('initial-balance');
        Route::post('/initial-balance', [SetupController::class, 'storeInitialBalance'])->name('store-initial-balance');
        Route::get('/summary', [SetupController::class, 'summary'])->name('summary');
    });

    // Income Sources routes (Admin only)
    Route::middleware(['permission:manage-income-sources', 'finance_except_youth', 'finance_except_kas_office'])
        ->prefix('income-sources')
        ->name('income-sources.')
        ->group(function () {
            Route::get('/', [IncomeSourceController::class, 'index'])->name('index');
            Route::get('/create', [IncomeSourceController::class, 'create'])->name('create');
            Route::post('/', [IncomeSourceController::class, 'store'])->name('store');
            Route::get('/{id}', [IncomeSourceController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [IncomeSourceController::class, 'edit'])->name('edit');
            Route::put('/{id}', [IncomeSourceController::class, 'update'])->name('update');
            Route::delete('/{id}', [IncomeSourceController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/toggle-status', [IncomeSourceController::class, 'toggleStatus'])->name('toggle-status');
        });

    // Ibadah (Jenis Ibadah) routes
    Route::middleware(['permission:manage-income-sources', 'finance_except_youth', 'finance_except_kas_office'])
        ->prefix('ibadah')
        ->name('ibadah.')
        ->group(function () {
            Route::get('/', [IbadahController::class, 'index'])->name('index');
            Route::get('/create', [IbadahController::class, 'create'])->name('create');
            Route::post('/', [IbadahController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [IbadahController::class, 'edit'])->name('edit');
            Route::put('/{id}', [IbadahController::class, 'update'])->name('update');
            Route::delete('/{id}', [IbadahController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/toggle-status', [IbadahController::class, 'toggleStatus'])->name('toggle-status');
        });

    // Kas Kecil routes
    Route::middleware(['finance_except_youth', 'permission:access-kas-kecil|manage-kas-kecil|manage-kas-kecil-categories|view-all-transactions|create-transactions'])->prefix('kas-kecil')->name('kas-kecil.')->group(function () {
        Route::get('/', [KasKecilController::class, 'index'])->name('index');
        Route::get('/create', [KasKecilController::class, 'create'])->name('create');
        Route::post('/', [KasKecilController::class, 'store'])->name('store');
        Route::post('/transfer-from-offering', [KasKecilController::class, 'transferFromOffering'])->name('transfer-from-offering');

        Route::middleware('permission:manage-kas-kecil')->group(function () {
            Route::get('/settings', [KasKecilController::class, 'settings'])->name('settings');
            Route::put('/settings', [KasKecilController::class, 'updateSettings'])->name('settings.update');
        });

        Route::get('/{id}/receipt-lines/{receiptItem}/download', [KasKecilController::class, 'downloadRealizationReceiptLine'])->name('receipt-line.download');
        Route::get('/{id}/receipt-lines/{receiptItem}/preview', [KasKecilController::class, 'previewRealizationReceiptLine'])->name('receipt-line.preview');
        Route::get('/{id}/realize', [KasKecilController::class, 'realizeForm'])->name('realize');
        Route::post('/{id}/realize', [KasKecilController::class, 'realizeStore'])->name('realize.store');
        Route::get('/{id}/edit', [KasKecilController::class, 'edit'])->name('edit');
        Route::put('/{id}', [KasKecilController::class, 'update'])->name('update');
        Route::delete('/{id}', [KasKecilController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/approve', [KasKecilController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [KasKecilController::class, 'reject'])->name('reject');
        Route::post('/{id}/adjustment', [KasKecilController::class, 'createAdjustment'])->name('adjustment');
        Route::get('/report', [KasKecilController::class, 'report'])->name('report');
        Route::get('/export-pdf', [KasKecilController::class, 'exportPdf'])->name('export-pdf');

        // Kategori & Sub-kategori Kas Kecil (khusus pengeluaran); staf kantor: izin kategori saja
        Route::middleware('permission:manage-kas-kecil|manage-kas-kecil-categories')->group(function () {
            Route::get('/categories', [KasKecilCategoryController::class, 'index'])->name('categories.index');
            Route::get('/categories/create', [KasKecilCategoryController::class, 'create'])->name('categories.create');
            Route::post('/categories', [KasKecilCategoryController::class, 'store'])->name('categories.store');
            Route::get('/categories/{category}/edit', [KasKecilCategoryController::class, 'edit'])->name('categories.edit');
            Route::put('/categories/{category}', [KasKecilCategoryController::class, 'update'])->name('categories.update');
            Route::post('/categories/{category}/toggle', [KasKecilCategoryController::class, 'toggle'])->name('categories.toggle');

            Route::get('/categories/{category}/subcategories', [KasKecilSubcategoryController::class, 'index'])->name('categories.subcategories.index');
            Route::get('/categories/{category}/subcategories/create', [KasKecilSubcategoryController::class, 'create'])->name('categories.subcategories.create');
            Route::post('/categories/{category}/subcategories', [KasKecilSubcategoryController::class, 'store'])->name('categories.subcategories.store');
            Route::get('/categories/{category}/subcategories/{subcategory}/edit', [KasKecilSubcategoryController::class, 'edit'])->name('categories.subcategories.edit');
            Route::put('/categories/{category}/subcategories/{subcategory}', [KasKecilSubcategoryController::class, 'update'])->name('categories.subcategories.update');
            Route::post('/categories/{category}/subcategories/{subcategory}/toggle', [KasKecilSubcategoryController::class, 'toggle'])->name('categories.subcategories.toggle');
        });
    });
});
