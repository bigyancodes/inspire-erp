<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterData\CountryController;
use App\Http\Controllers\MasterData\DocumentTypeController;
use App\Http\Controllers\MasterData\ExpenseCategoryController;
use App\Http\Controllers\MasterData\JobCategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Superuser\UserController;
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
