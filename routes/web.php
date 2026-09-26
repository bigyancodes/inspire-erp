<?php

use App\Http\Controllers\AccountsController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CandidateDocumentController;
use App\Http\Controllers\CandidateLedgerController;
use App\Http\Controllers\CandidatePaymentController;
use App\Http\Controllers\CandidateProcessingController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\DocumentVerificationController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\LotSearchController;
use App\Http\Controllers\MasterData\CountryController;
use App\Http\Controllers\MasterData\DocumentTypeController;
use App\Http\Controllers\MasterData\ExpenseCategoryController;
use App\Http\Controllers\MasterData\JobCategoryController;
use App\Http\Controllers\PassportOcrController;
use App\Http\Controllers\ProCommissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Superuser\UserController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;

// Public / Guest routes
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Authenticated staff routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Password settings
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Phase 05: Lot Search (Available to all staff roles)
    Route::get('/lots/search', [LotSearchController::class, 'index'])->name('lots.search');

    // Phase 05: Companies Management
    Route::middleware('role:superuser,head,pro')->group(function () {
        Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::post('/companies/{company}/toggle-status', [CompanyController::class, 'toggleStatus'])->name('companies.toggle-status');
    });
    Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');

    // Phase 05: Demands & Lots Management
    Route::middleware('role:superuser,head,pro')->group(function () {
        Route::get('/demands/create', [DemandController::class, 'create'])->name('demands.create');
        Route::post('/demands', [DemandController::class, 'store'])->name('demands.store');
        Route::get('/demands/{demand}/edit', [DemandController::class, 'edit'])->name('demands.edit');
        Route::put('/demands/{demand}', [DemandController::class, 'update'])->name('demands.update');
        Route::post('/demands/{demand}/toggle-status', [DemandController::class, 'toggleStatus'])->name('demands.toggle-status');
    });
    Route::get('/demands', [DemandController::class, 'index'])->name('demands.index');
    Route::get('/demands/{demand}', [DemandController::class, 'show'])->name('demands.show');

    // Phase 06: Candidates Management & Registration Core
    Route::get('/candidates/check-passport', [CandidateController::class, 'checkPassport'])->name('candidates.check-passport');
    Route::post('/candidates/passport-ocr', [PassportOcrController::class, 'scan'])->name('candidates.passport-ocr');
    Route::post('/candidates/smart-dossier-scan', [PassportOcrController::class, 'scanDossier'])->name('candidates.smart-dossier-scan');

    Route::middleware('role:superuser,head,pro,reception,documentation')->group(function () {
        Route::get('/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');
        Route::post('/candidates', [CandidateController::class, 'store'])->name('candidates.store');
        Route::get('/candidates/{candidate}/edit', [CandidateController::class, 'edit'])->name('candidates.edit');
        Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update');
        Route::post('/candidates/{candidate}/assign-demand', [CandidateController::class, 'assignDemand'])->name('candidates.assign-demand');
        Route::post('/candidates/{candidate}/update-status', [CandidateController::class, 'updateStatus'])->name('candidates.update-status');
    });

    Route::middleware('role:superuser,head')->group(function () {
        Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy');
    });

    Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
    Route::get('/candidates/{candidate}', [CandidateController::class, 'show'])->name('candidates.show');

    // Phase 07: Candidate Document Management & Verification
    Route::get('/documentation/verification-queue', [DocumentVerificationController::class, 'index'])
        ->name('documents.queue')
        ->middleware('role:superuser,head,documentation');

    // Document Manager & Secure Streaming
    Route::get('/candidates/{candidate}/documents', [CandidateDocumentController::class, 'index'])->name('candidates.documents.index');
    Route::get('/candidates/{candidate}/documents/{document}/download', [CandidateDocumentController::class, 'download'])->name('candidates.documents.download');
    Route::get('/candidates/{candidate}/documents/{document}/preview', [CandidateDocumentController::class, 'preview'])->name('candidates.documents.preview');

    // Document Upload (Operational staff: reception, pro, documentation, head, superuser)
    Route::post('/candidates/{candidate}/documents', [CandidateDocumentController::class, 'store'])
        ->name('candidates.documents.store')
        ->middleware('role:superuser,head,documentation,pro,reception');
    Route::post('/candidates/{candidate}/documents/batch-upload', [CandidateDocumentController::class, 'batchStore'])
        ->name('candidates.documents.batch-store')
        ->middleware('role:superuser,head,documentation,pro,reception');

    // Document Verification & Rejection (Documentation, Head, Superuser)
    Route::middleware('role:superuser,head,documentation')->group(function () {
        Route::post('/candidates/{candidate}/documents/{document}/verify', [CandidateDocumentController::class, 'verify'])->name('candidates.documents.verify');
        Route::post('/candidates/{candidate}/documents/{document}/reject', [CandidateDocumentController::class, 'reject'])->name('candidates.documents.reject');
        Route::delete('/candidates/{candidate}/documents/{document}', [CandidateDocumentController::class, 'destroy'])->name('candidates.documents.destroy');
    });

    // Phase 08: Processing Pipeline & Deployment
    Route::get('/processing', [CandidateProcessingController::class, 'index'])->name('processing.index');
    Route::get('/processing/{candidate}', [CandidateProcessingController::class, 'show'])->name('processing.show');

    Route::middleware('role:superuser,head,documentation')->group(function () {
        Route::post('/processing/{candidate}/medical', [CandidateProcessingController::class, 'updateMedical'])->name('processing.medical');
        Route::post('/processing/{candidate}/mol', [CandidateProcessingController::class, 'updateMol'])->name('processing.mol');
        Route::post('/processing/{candidate}/visa', [CandidateProcessingController::class, 'updateVisa'])->name('processing.visa');
        Route::post('/processing/{candidate}/labour', [CandidateProcessingController::class, 'updateLabour'])->name('processing.labour');
        Route::post('/processing/{candidate}/deployment', [CandidateProcessingController::class, 'updateDeployment'])->name('processing.deployment');
        Route::post('/processing/{candidate}/passport-movement', [CandidateProcessingController::class, 'logPassportMovement'])->name('processing.passport-movement');
    });

    // Phase 09: Accounts & Finance Core
    Route::get('/accounts', [AccountsController::class, 'index'])
        ->name('accounts.index')
        ->middleware('role:superuser,head,account');

    // Candidate Payments & Receipts
    Route::get('/accounts/payments', [CandidatePaymentController::class, 'index'])
        ->name('accounts.payments.index')
        ->middleware('role:superuser,head,account,reception');
    Route::get('/accounts/payments/create', [CandidatePaymentController::class, 'create'])
        ->name('accounts.payments.create')
        ->middleware('role:superuser,head,account,reception');
    Route::post('/accounts/payments', [CandidatePaymentController::class, 'store'])
        ->name('accounts.payments.store')
        ->middleware('role:superuser,head,account,reception');
    Route::get('/accounts/payments/{payment}/receipt', [CandidatePaymentController::class, 'receipt'])
        ->name('accounts.payments.receipt')
        ->middleware('role:superuser,head,account,reception');
    Route::post('/accounts/payments/{payment}/cancel', [CandidatePaymentController::class, 'cancel'])
        ->name('accounts.payments.cancel')
        ->middleware('role:superuser,head,account');

    // Candidate Statement & Running Ledger
    Route::get('/candidates/{candidate}/ledger', [CandidateLedgerController::class, 'show'])
        ->name('candidates.ledger.show')
        ->middleware('role:superuser,head,account,pro,reception');
    Route::put('/candidates/{candidate}/fee', [CandidateLedgerController::class, 'updateFee'])
        ->name('candidates.ledger.update-fee')
        ->middleware('role:superuser,head,account');
    Route::get('/candidates/{candidate}/ledger/print', [CandidateLedgerController::class, 'printStatement'])
        ->name('candidates.ledger.print')
        ->middleware('role:superuser,head,account,pro,reception');

    // Expenses & Approvals
    Route::get('/accounts/expenses', [ExpenseController::class, 'index'])
        ->name('accounts.expenses.index')
        ->middleware('role:superuser,head,account');
    Route::get('/accounts/expenses/create', [ExpenseController::class, 'create'])
        ->name('accounts.expenses.create')
        ->middleware('role:superuser,head,account');
    Route::post('/accounts/expenses', [ExpenseController::class, 'store'])
        ->name('accounts.expenses.store')
        ->middleware('role:superuser,head,account');
    Route::get('/accounts/expenses/{expense}', [ExpenseController::class, 'show'])
        ->name('accounts.expenses.show')
        ->middleware('role:superuser,head,account');
    Route::post('/accounts/expenses/{expense}/approve', [ExpenseController::class, 'approve'])
        ->name('accounts.expenses.approve')
        ->middleware('role:superuser,head');
    Route::post('/accounts/expenses/{expense}/reject', [ExpenseController::class, 'reject'])
        ->name('accounts.expenses.reject')
        ->middleware('role:superuser,head');

    // PRO Commissions
    Route::get('/accounts/commissions', [ProCommissionController::class, 'index'])
        ->name('accounts.commissions.index')
        ->middleware('role:superuser,head,account,pro');
    Route::get('/accounts/commissions/create', [ProCommissionController::class, 'create'])
        ->name('accounts.commissions.create')
        ->middleware('role:superuser,head,account');
    Route::post('/accounts/commissions', [ProCommissionController::class, 'store'])
        ->name('accounts.commissions.store')
        ->middleware('role:superuser,head,account');
    Route::post('/accounts/commissions/{commission}/approve', [ProCommissionController::class, 'approve'])
        ->name('accounts.commissions.approve')
        ->middleware('role:superuser,head');
    Route::post('/accounts/commissions/{commission}/pay', [ProCommissionController::class, 'pay'])
        ->name('accounts.commissions.pay')
        ->middleware('role:superuser,head,account');

    // Phase 10: Operational Reports & Analytics (Milestone E)
    Route::middleware('role:superuser,head,account,documentation')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        // Candidate Lifecycle Report
        Route::get('/reports/candidates', [ReportController::class, 'candidates'])->name('reports.candidates');
        Route::get('/reports/candidates/export-csv', [ReportController::class, 'exportCandidatesCsv'])->name('reports.candidates.export-csv');
        Route::get('/reports/candidates/print', [ReportController::class, 'printCandidates'])->name('reports.candidates.print');

        // Demand Quota Fulfillment Report
        Route::get('/reports/demands', [ReportController::class, 'demands'])->name('reports.demands');
        Route::get('/reports/demands/export-csv', [ReportController::class, 'exportDemandsCsv'])->name('reports.demands.export-csv');
        Route::get('/reports/demands/print', [ReportController::class, 'printDemands'])->name('reports.demands.print');

        // PRO Performance Report
        Route::get('/reports/pro-performance', [ReportController::class, 'proPerformance'])->name('reports.pro-performance');
        Route::get('/reports/pro-performance/export-csv', [ReportController::class, 'exportProPerformanceCsv'])->name('reports.pro-performance.export-csv');
        Route::get('/reports/pro-performance/print', [ReportController::class, 'printProPerformance'])->name('reports.pro-performance.print');

        // Finance Audit & Ledger Report
        Route::get('/reports/finance', [ReportController::class, 'finance'])->name('reports.finance');
        Route::get('/reports/finance/export-csv', [ReportController::class, 'exportFinanceCsv'])->name('reports.finance.export-csv');
        Route::get('/reports/finance/print', [ReportController::class, 'printFinance'])->name('reports.finance.print');
    });

    // Phase 11: System Safety, Audit Logs, Trash & Disaster Recovery
    Route::middleware('role:superuser,head')->prefix('safety')->name('safety.')->group(function () {
        // Audit Logs
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs');

        // Trash Bin / Soft Delete Management
        Route::get('/trash', [TrashController::class, 'index'])->name('trash');
        Route::post('/trash/{type}/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
        Route::delete('/trash/{type}/{id}', [TrashController::class, 'forceDelete'])->name('trash.force-delete');

        // Backups & Disaster Recovery
        Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups/database', [BackupController::class, 'createDatabaseBackup'])->name('backups.database');
        Route::post('/backups/documents', [BackupController::class, 'createDocumentsBackup'])->name('backups.documents');
        Route::get('/backups/download/{type}/{filename}', [BackupController::class, 'download'])->name('backups.download');
        Route::delete('/backups/{type}/{filename}', [BackupController::class, 'destroy'])->name('backups.destroy');
        Route::post('/backups/test-restore/{filename}', [BackupController::class, 'testRestore'])->name('backups.test-restore');
    });

    // Superuser only: Staff User Management & System Settings
    Route::prefix('superuser')->name('superuser.')->middleware('role:superuser')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Master Data Management
        // 1. Countries
        Route::get('/countries', [CountryController::class, 'index'])->name('countries.index');
        Route::get('/countries/create', [CountryController::class, 'create'])->name('countries.create');
        Route::post('/countries', [CountryController::class, 'store'])->name('countries.store');
        Route::get('/countries/{country}/edit', [CountryController::class, 'edit'])->name('countries.edit');
        Route::put('/countries/{country}', [CountryController::class, 'update'])->name('countries.update');
        Route::post('/countries/{country}/toggle-status', [CountryController::class, 'toggleStatus'])->name('countries.toggle-status');

        // 2. Job Categories / Trades
        Route::get('/jobs', [JobCategoryController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/create', [JobCategoryController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobCategoryController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [JobCategoryController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}', [JobCategoryController::class, 'update'])->name('jobs.update');
        Route::post('/jobs/{job}/toggle-status', [JobCategoryController::class, 'toggleStatus'])->name('jobs.toggle-status');

        // 3. Document Types
        Route::get('/document-types', [DocumentTypeController::class, 'index'])->name('document-types.index');
        Route::get('/document-types/create', [DocumentTypeController::class, 'create'])->name('document-types.create');
        Route::post('/document-types', [DocumentTypeController::class, 'store'])->name('document-types.store');
        Route::get('/document-types/{documentType}/edit', [DocumentTypeController::class, 'edit'])->name('document-types.edit');
        Route::put('/document-types/{documentType}', [DocumentTypeController::class, 'update'])->name('document-types.update');
        Route::post('/document-types/{documentType}/toggle-status', [DocumentTypeController::class, 'toggleStatus'])->name('document-types.toggle-status');

        // 4. Expense Categories
        Route::get('/expense-categories', [ExpenseCategoryController::class, 'index'])->name('expense-categories.index');
        Route::get('/expense-categories/create', [ExpenseCategoryController::class, 'create'])->name('expense-categories.create');
        Route::post('/expense-categories', [ExpenseCategoryController::class, 'store'])->name('expense-categories.store');
        Route::get('/expense-categories/{expenseCategory}/edit', [ExpenseCategoryController::class, 'edit'])->name('expense-categories.edit');
        Route::put('/expense-categories/{expenseCategory}', [ExpenseCategoryController::class, 'update'])->name('expense-categories.update');
        Route::post('/expense-categories/{expenseCategory}/toggle-status', [ExpenseCategoryController::class, 'toggleStatus'])->name('expense-categories.toggle-status');
    });
});
