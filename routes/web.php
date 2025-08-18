<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::get('/', [ProjectController::class, 'index'])->name('home');

Route::post('/projects',[ProjectController::class, 'store'])->name('projects.store');

Route::post('/tasks',[TaskController::class, 'store'])->name('tasks.store');

Route::delete('/tasks/{task}', [TaskController::class, 'delete'])->name('tasks.delete');

Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');

Route::get('/projects/{project}/tasks', [TaskController::class, 'getByProject'])->name('tasks.byProject');

Route::post('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');

