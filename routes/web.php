<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserSettingsController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ArticleCategoryController;

// ==========================================
// TRASY PUBLICZNE (dostępne dla wszystkich)
// ==========================================
Route::get('/', [ArticleController::class, 'publicIndex'])->name('welcome');
Route::get('/artykuly/{article}', [ArticleController::class, 'publicShow'])->name('articles.show');

// ==========================================
// TRASY GOŚCIA (tylko dla niezalogowanych)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/logowanie', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/logowanie', [AuthController::class, 'login']);

    Route::get('/rejestracja', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/rejestracja', [AuthController::class, 'register']);

    Route::get('/zapomnialem-hasla', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/zapomnialem-hasla', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-hasla/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-hasla', [PasswordResetController::class, 'reset'])->name('password.update');
});

// ==========================================
// TRASY CHRONIONE (tylko dla zalogowanych)
// ==========================================
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pulpit
    Route::get('/pulpit', [DashboardController::class, 'index'])->name('dashboard');

    // Kontrahenci
    Route::get('/kontrahenci', [ContractorController::class, 'index'])->name('contractors.index');
    Route::get('/kontrahenci/dodaj', [ContractorController::class, 'create'])->name('contractors.create');
    Route::post('/kontrahenci', [ContractorController::class, 'store'])->name('contractors.store');
    Route::get('/kontrahenci/{contractor}', [ContractorController::class, 'show'])->name('contractors.show');
    Route::get('/kontrahenci/{contractor}/edit', [ContractorController::class, 'edit'])->name('contractors.edit');
    Route::put('/kontrahenci/{contractor}', [ContractorController::class, 'update'])->name('contractors.update');
    Route::delete('/kontrahenci/{contractor}', [ContractorController::class, 'destroy'])->name('contractors.destroy');

    // Kategorie
    Route::get('/kategorie', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/kategorie/dodaj', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/kategorie', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/kategorie/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/kategorie/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategorie/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Przychody
    Route::get('/przychody', [IncomeController::class, 'index'])->name('incomes.index');
    Route::get('/przychody/dodaj', [IncomeController::class, 'create'])->name('incomes.create');
    Route::post('/przychody', [IncomeController::class, 'store'])->name('incomes.store');
    Route::get('/przychody/{income}', [IncomeController::class, 'show'])->name('incomes.show');
    Route::get('/przychody/{income}/edit', [IncomeController::class, 'edit'])->name('incomes.edit');
    Route::put('/przychody/{income}', [IncomeController::class, 'update'])->name('incomes.update');
    Route::delete('/przychody/{income}', [IncomeController::class, 'destroy'])->name('incomes.destroy');

    // Koszty
    Route::get('/koszty', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/koszty/dodaj', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/koszty', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/koszty/{expense}', [ExpenseController::class, 'show'])->name('expenses.show');
    Route::get('/koszty/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/koszty/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/koszty/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // Ewidencja / Raporty
    Route::get('/ewidencja', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/ewidencja/generuj', [ReportController::class, 'generateSalesRegister'])->name('reports.generate');

    // Ustawienia konta użytkownika
    Route::get('/ustawienia', [UserSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/ustawienia/dane', [UserSettingsController::class, 'update'])->name('settings.update');
    Route::put('/ustawienia/haslo', [UserSettingsController::class, 'updatePassword'])->name('settings.updatePassword');
    Route::delete('/ustawienia/konto', [UserSettingsController::class, 'deleteAccount'])->name('settings.deleteAccount');

    // ==========================================
    // STREFA ADMINISTRATORA
    // ==========================================
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Statystyki
        Route::get('/statystyki', [AdminController::class, 'stats'])->name('stats');

        // Zarządzanie użytkownikami
        Route::get('/uzytkownicy', [AdminController::class, 'users'])->name('users');
        Route::get('/uzytkownicy/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/uzytkownicy/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/uzytkownicy/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        // Ustawienia globalne
        Route::get('/ustawienia', [AdminController::class, 'settings'])->name('settings');
        Route::put('/ustawienia', [AdminController::class, 'updateSettings'])->name('settings.update');

        // Kategorie artykułów
        Route::get('/article-categories', [ArticleCategoryController::class, 'index'])->name('article-categories.index');
        Route::get('/article-categories/create', [ArticleCategoryController::class, 'create'])->name('article-categories.create');
        Route::post('/article-categories', [ArticleCategoryController::class, 'store'])->name('article-categories.store');
        Route::get('/article-categories/{articleCategory}/edit', [ArticleCategoryController::class, 'edit'])->name('article-categories.edit');
        Route::put('/article-categories/{articleCategory}', [ArticleCategoryController::class, 'update'])->name('article-categories.update');
        Route::delete('/article-categories/{articleCategory}', [ArticleCategoryController::class, 'destroy'])->name('article-categories.destroy');

        // Artykuły
        Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
        Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    });
});
