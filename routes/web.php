<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupTaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskCommentController;
use Illuminate\Support\Facades\Route;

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
});

require __DIR__.'/auth.php';