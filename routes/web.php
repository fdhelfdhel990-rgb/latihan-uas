<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth'])->prefix('tasks')->group(function () {
    // BUG 1: Salah nama method controller ('list' seharusnya 'index')
    Route::get('/', [TaskController::class, 'list'])->name('tasks.index');
    Route::post('/', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/{task}', [TaskController::class, 'update'])->name('tasks.update')->middleware('task.owner');
    Route::delete('/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy')->middleware('task.owner');
});
