<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\IsProfessor;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks/{task}/apply', [TaskController::class, 'apply']);
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks/{task}/apply', [TaskController::class, 'apply']);
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
    Route::post('/admin/{user}/update-role', [AdminController::class, 'updateRole']);
});
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
});
Route::middleware(['auth', IsProfessor::class])->group(function () {
    Route::get('/professor/tasks', [TaskController::class, 'professorIndex']);
    Route::post('/professor/tasks', [TaskController::class, 'store']);
    Route::post('/professor/tasks/{task}/approve', [TaskController::class, 'approve']);
});

require __DIR__.'/auth.php';
