<?php

use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Manager\NotificationController;
use App\Http\Controllers\Manager\ProjectController;
use App\Http\Controllers\Manager\ResourceOverviewController;
use App\Http\Controllers\Manager\TaskController;
use App\Http\Controllers\Manager\ReportController;
use App\Http\Controllers\Manager\TeamController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:project_manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::get('/resources', [ResourceOverviewController::class, 'index'])->name('resources.index');

    Route::resource('projects', ProjectController::class);
    Route::get('/projects/{project}/kanban', [ProjectController::class, 'kanban'])->name('projects.kanban');
    Route::get('/projects/{project}/timeline', [ProjectController::class, 'timeline'])->name('projects.timeline');

    Route::resource('tasks', TaskController::class)->except(['create', 'edit']);
    Route::post('/tasks/{task}/comments', [TaskController::class, 'storeComment'])->name('tasks.comments.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/projects/{project}/pdf', [ReportController::class, 'projectPdf'])->name('reports.project.pdf');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});
