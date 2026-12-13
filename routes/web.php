<?php

use App\Http\Controllers\Admin\AdminCatalogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\FoodWasteReportController;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\User\Dashboard;
use App\Livewire\User\InventoryManager;
use App\Livewire\User\KitchenAssistant;
use App\Livewire\User\RecipeSuggestions;
use App\Livewire\User\ShoppingList;
use App\Livewire\User\StorageTips;
use App\Livewire\User\UsageHistory;
use App\Livewire\User\UserProfile;
use App\Livewire\User\WasteStatistics;
use Illuminate\Support\Facades\Route;

/**
 * Halaman depan / Landing page SegarIn.
 */
Route::get('/', function () {
    return view('welcome');
})->name('home');

/**
 * Rute khusus tamu (belum login).
 */
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

/**
 * Rute yang memerlukan autentikasi login (Area User Keluarga SegarIn).
 */
Route::middleware('auth')->group(function () {
    // Livewire Full-Page Components
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/inventory', InventoryManager::class)->name('inventory');
    Route::get('/shopping', ShoppingList::class)->name('shopping');
    Route::get('/history', UsageHistory::class)->name('history');
    Route::get('/recipes', RecipeSuggestions::class)->name('recipes');
    Route::get('/assistant', KitchenAssistant::class)->name('assistant');
    Route::get('/statistics', WasteStatistics::class)->name('statistics');
    Route::get('/tips', StorageTips::class)->name('tips');
    Route::get('/profile', UserProfile::class)->name('profile');
    Route::get('/reports/usage/export', [FoodWasteReportController::class, 'exportUser'])
        ->middleware('throttle:20,1')
        ->name('reports.usage.csv');

    Route::post('/logout', LogoutController::class)->name('logout');

    /**
     * Rute khusus Administrator (dilindungi middleware 'admin').
     */
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/reports/usage/export', [FoodWasteReportController::class, 'exportAdmin'])
            ->middleware('throttle:20,1')
            ->name('reports.usage.csv');
        Route::patch('/users/{user}/role', [AdminDashboardController::class, 'toggleUserRole'])
            ->whereNumber('user')
            ->name('users.toggle-role');
        Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])
            ->whereNumber('user')
            ->name('users.destroy');

        Route::post('/categories', [AdminCatalogController::class, 'storeCategory'])->name('categories.store');
        Route::patch('/categories/{foodCategory}', [AdminCatalogController::class, 'updateCategory'])
            ->whereNumber('foodCategory')
            ->name('categories.update');
        Route::delete('/categories/{foodCategory}', [AdminCatalogController::class, 'destroyCategory'])
            ->whereNumber('foodCategory')
            ->name('categories.destroy');

        Route::post('/recipes', [AdminCatalogController::class, 'storeRecipe'])->name('recipes.store');
        Route::patch('/recipes/{curatedRecipe}', [AdminCatalogController::class, 'updateRecipe'])
            ->whereNumber('curatedRecipe')
            ->name('recipes.update');
        Route::delete('/recipes/{curatedRecipe}', [AdminCatalogController::class, 'destroyRecipe'])
            ->whereNumber('curatedRecipe')
            ->name('recipes.destroy');

        Route::post('/tips', [AdminCatalogController::class, 'storeTip'])->name('tips.store');
        Route::patch('/tips/{storageTip}', [AdminCatalogController::class, 'updateTip'])
            ->whereNumber('storageTip')
            ->name('tips.update');
        Route::delete('/tips/{storageTip}', [AdminCatalogController::class, 'destroyTip'])
            ->whereNumber('storageTip')
            ->name('tips.destroy');
    });
});
