<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyTaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('projects', ProjectController::class);
    Route::resource('projects.tasks', TaskController::class)->scoped();
    Route::patch(
        '/projects/{project}/tasks/{task}/status',
        [TaskController::class, 'updateStatus']
    )->scopeBindings()->name('projects.tasks.status');

    Route::resource('tags', TagController::class)->except(['show']);
    Route::get('/my-tasks', [MyTaskController::class, 'index'])->name('tasks.my-tasks');
    Route::resource('users', UserController::class)->except(['show']);

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
});

require __DIR__ . '/auth.php';
