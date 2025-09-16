<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\ResultsDashboard;
use App\Http\Livewire\MarketCharts;
use App\Http\Livewire\Admin\MarketsManager;
use App\Http\Livewire\Admin\ResultsManager;

// User Panel Routes
Route::get('/', ResultsDashboard::class)->name('home');
Route::get('/market/{market}', MarketCharts::class)->name('market.charts');

// Admin Panel Routes
Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('admin.dashboard');

    Route::get('/markets', MarketsManager::class)->name('admin.markets');
    Route::get('/results', ResultsManager::class)->name('admin.results');
});

// If using Laravel Fortify for auth, you may need to adjust the default auth routes.
// For simplicity, we assume you will handle the login view and logic.
// A simple login route can be added to the default auth routes file or here if needed.
// For example, in routes/auth.php or here:
// require __DIR__.'/auth.php'; // This line is usually in web.php by default