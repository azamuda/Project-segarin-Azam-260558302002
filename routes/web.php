<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Livewire\User\Dashboard;
use App\Livewire\User\InventoryManager;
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
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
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
    Route::get('/statistics', WasteStatistics::class)->name('statistics');
    Route::get('/tips', StorageTips::class)->name('tips');
    Route::get('/profile', UserProfile::class)->name('profile');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    /**
     * Rute khusus Administrator (dilindungi middleware 'admin').
     */
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/users/{user}/toggle-role', [AdminDashboardController::class, 'toggleUserRole'])->name('users.toggle-role');
        Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
    });
});
