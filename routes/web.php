<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])->name('dashboard');

// Developer reference page, available only in local/testing environments.
if (app()->environment(['local', 'testing'])) {
    Route::view('/ui-kit', 'ui-kit')->name('ui-kit');
}

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('groups', GroupController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('groups/join', [GroupController::class, 'join'])
        ->middleware('throttle:10,1') // batasi percobaan tebak kode undangan
        ->name('groups.join');

});

require __DIR__.'/auth.php';
