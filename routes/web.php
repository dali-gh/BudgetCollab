<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CollaborationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Socialite\ProviderRedirectController;
use App\Http\Controllers\Socialite\ProviderCallbackController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    // OAuth - Google & GitHub
    Route::get('/auth/{provider}', ProviderRedirectController::class)->name('social.redirect');
    Route::get('/auth/{provider}/callback', ProviderCallbackController::class)->name('social.callback');
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.updateAvatar');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::delete('/profile', [ProfileController::class, 'requestDeletion'])->name('profile.delete');

    // Transactions
    Route::get('/transactions/export/pdf', [TransactionController::class, 'exportPdf'])->name('transactions.export.pdf');
    Route::resource('transactions', TransactionController::class);

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Budgets
    Route::get('/budgets/{budget}/export', [BudgetController::class, 'exportReport'])->name('budgets.export');
    Route::put('/budgets/{budget}/limits', [BudgetController::class, 'updateLimits'])->name('budgets.limits.update');
    Route::resource('budgets', BudgetController::class);

    // Collaboration
    Route::prefix('collaboration')->name('collaboration.')->group(function () {
        Route::get('/', [CollaborationController::class, 'index'])->name('index');
        Route::post('/invite', [CollaborationController::class, 'invite'])->name('invite');
        Route::post('/store', [CollaborationController::class, 'store'])->name('store');
    });

    // Admin routes
    Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/users/admin', [AdminController::class, 'inviteAdmin'])->name('users.inviteAdmin');
        Route::put('/users/{user}/validate', [AdminController::class, 'validateUser'])->name('users.validate');
        Route::put('/users/{user}/role', [AdminController::class, 'toggleRole'])->name('users.toggleRole');
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
    });
});
