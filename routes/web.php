<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('contact', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Signed-in users
Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Portfolio owner only
Route::middleware(['auth', 'can:manage-projects'])->group(function () {
    Route::get('manage-projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('inbox', [MessageController::class, 'index'])->name('messages.index');
    Route::patch('messages/{message}/read', [MessageController::class, 'markAsRead'])->name('messages.read');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';