<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

// Projects routes

Route::get('/', [ProjectController::class, 'index'])->name('project.index');
Route::get('/projects/create', [ProjectController::class, 'create'])->name('project.create');
Route::post('/projects/create', [ProjectController::class, 'store'])->name('project.store');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('project.show');
Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])->name('project.edit');
Route::put('/projects/{id}', [ProjectController::class, 'update'])->name('project.update');
Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])->name('project.destroy');
