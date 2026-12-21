<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskStatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('task_statuses', TaskStatusController::class)
    ->parameters(['task_statuses' => 'taskStatus'])
    ->middleware('auth')
    ->except(['index']);
Route::get('task_statuses', [TaskStatusController::class, 'index'])->name('task_statuses.index');

Route::resource('tasks', TaskController::class)
    ->parameters(['tasks' => 'task'])
    ->middleware('auth')
    ->except(['index', 'show']);
Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::get('tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');

require __DIR__.'/auth.php';
