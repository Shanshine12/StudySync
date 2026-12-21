<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupTaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskCommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\WorkloadController;
use App\Http\Controllers\RescueController;
use App\Http\Controllers\OutsideActivityController;
use App\Http\Controllers\ReminderController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/calendar', [DashboardController::class, 'calendar'])->name('calendar');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('groups', GroupController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('groups/{group}/workload', [WorkloadController::class, 'show'])->name('groups.workload');
    Route::get('groups/{group}/rescue', [RescueController::class, 'index'])->name('groups.rescue');
    Route::post('groups/{group}/unavailabilities', [RescueController::class, 'store'])->name('groups.unavailabilities.store');
    Route::post('groups/{group}/unavailabilities/{unavailability}/accept', [RescueController::class, 'accept'])->name('groups.unavailabilities.accept');
    Route::delete('groups/{group}/unavailabilities/{unavailability}', [RescueController::class, 'destroy'])->name('groups.unavailabilities.destroy');
    Route::post('groups/join', [GroupController::class, 'join'])
        ->middleware('throttle:10,1') // batasi percobaan tebak kode undangan
        ->name('groups.join');

    Route::post('groups/{group}/tasks', [GroupTaskController::class, 'store'])
        ->name('groups.tasks.store');
    Route::patch('groups/{group}/tasks/{task}/assign', [GroupTaskController::class, 'assign'])
        ->name('groups.tasks.assign');
    Route::patch('groups/{group}/tasks/{task}/status', [GroupTaskController::class, 'updateStatus'])
        ->name('groups.tasks.status');
    Route::delete('groups/{group}/tasks/{task}', [GroupTaskController::class, 'destroy'])
        ->name('groups.tasks.destroy');
    Route::post('groups/{group}/tasks/{task}/comments', [TaskCommentController::class, 'store'])
        ->name('groups.tasks.comments.store');
    Route::resource('tasks', TaskController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::patch('tasks/{task}/status', [TaskController::class, 'status'])->name('tasks.status');
    Route::resource('activities', OutsideActivityController::class)->only(['index', 'store', 'destroy']);
    Route::get('reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('reminders/read', [ReminderController::class, 'markAllRead'])->name('reminders.read');
});

require __DIR__.'/auth.php';

Route::post('/preferences', [PreferenceController::class, 'update'])->name('preferences.update');