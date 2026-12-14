<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Toont het dashboard met het takenoverzicht.
Route::get('/', DashboardController::class)->name('dashboard');

// Slaat een nieuwe taak op.
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

// Werkt de status van een bestaande taak bij.
Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');

// Verwijdert een taak.
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
