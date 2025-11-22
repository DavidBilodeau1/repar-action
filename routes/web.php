<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/submit-item', [PublicController::class, 'create'])->name('public.submit');
Route::post('/submit-item', [PublicController::class, 'store'])->name('public.store');

// Language switcher
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'fr'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// Approval pending page
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
    ->get('/approval-pending', function () {
        return view('approval-pending');
    })->name('approval.pending');

// Admin routes
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/analytics', [App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics');

        // User management
        Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/approve', [App\Http\Controllers\Admin\UserController::class, 'approve'])->name('users.approve');
        Route::post('/users/{user}/reject', [App\Http\Controllers\Admin\UserController::class, 'reject'])->name('users.reject');
        Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

        // Item management
        Route::get('/items', [App\Http\Controllers\Admin\ItemController::class, 'index'])->name('items.index');
        Route::get('/items/{item}/edit', [App\Http\Controllers\Admin\ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [App\Http\Controllers\Admin\ItemController::class, 'update'])->name('items.update');
        Route::post('/items/{item}/approve', [App\Http\Controllers\Admin\ItemController::class, 'approve'])->name('items.approve');
        Route::post('/items/{item}/assign', [App\Http\Controllers\Admin\ItemController::class, 'assign'])->name('items.assign');
        Route::delete('/items/{item}', [App\Http\Controllers\Admin\ItemController::class, 'destroy'])->name('items.destroy');

        // Event management
        Route::get('/events', [App\Http\Controllers\Admin\ReparActionController::class, 'index'])->name('events.index');
        Route::get('/events/create', [App\Http\Controllers\Admin\ReparActionController::class, 'create'])->name('events.create');
        Route::post('/events', [App\Http\Controllers\Admin\ReparActionController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [App\Http\Controllers\Admin\ReparActionController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [App\Http\Controllers\Admin\ReparActionController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [App\Http\Controllers\Admin\ReparActionController::class, 'destroy'])->name('events.destroy');
    });

// Répar-acteur routes
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', 'approved'])
    ->prefix('reparacteur')
    ->name('reparacteur.')
    ->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Reparacteur\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/items/{item}/edit', [App\Http\Controllers\Reparacteur\DashboardController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [App\Http\Controllers\Reparacteur\DashboardController::class, 'update'])->name('items.update');
    });

// Authenticated user routes (approved users only)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'approved',
])->group(function () {
    Route::get('/dashboard', function () {
        // Redirect based on role
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('reparacteur.dashboard');
    })->name('dashboard');
});
