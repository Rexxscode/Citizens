<?php

use App\Http\Controllers\Worker\DashboardController;
use App\Http\Controllers\Worker\NotificationController;
use App\Http\Controllers\Worker\ProgressController;
use App\Http\Controllers\Worker\ResourceLogController;
use App\Http\Controllers\Worker\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:worker'])->prefix('worker')->name('worker.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/progress', [ProgressController::class, 'index'])->name('progress.index');
    Route::get('/resources', [ResourceLogController::class, 'index'])->name('resources.index');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::put('/tasks/{task}/progress', [TaskController::class, 'updateProgress'])->name('tasks.progress');
    Route::post('/tasks/{task}/comments', [TaskController::class, 'storeComment'])->name('tasks.comments.store');
    Route::post('/tasks/{task}/resource-usage', [TaskController::class, 'storeResourceUsage'])->name('tasks.resource-usage.store');
});
