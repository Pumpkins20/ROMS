<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BeanController;
use App\Http\Controllers\RoastBatchController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Beans Management Routes
    Route::resource('beans', BeanController::class);
    Route::post('/beans/{id}/stock', [BeanController::class, 'updateStock'])->name('beans.updateStock');

    // Roast Batches Management Routes
    Route::resource('roasts', RoastBatchController::class);
    Route::post('/roasts/{id}/start', [RoastBatchController::class, 'startRoasting'])->name('roasts.start');
    Route::post('/roasts/{id}/finish', [RoastBatchController::class, 'finishRoasting'])->name('roasts.finish');
    Route::post('/roasts/{id}/report', [RoastBatchController::class, 'generateReport'])->name('roasts.report');
    Route::get('/roasts/{id}/download-report', [RoastBatchController::class, 'downloadReport'])->name('roasts.download-report');
    
    // AI Consultation Export Routes
    Route::post('/roasts/{id}/export-json', [RoastBatchController::class, 'exportForAI'])->name('roasts.export-ai');
    Route::get('/roasts/{id}/download/{filename}', [RoastBatchController::class, 'downloadAIExport'])->name('roasts.download-ai-export');
});

require __DIR__.'/auth.php';
