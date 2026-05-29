<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;

// Projects routes

Route::get('/', [ProjectController::class, 'index'])->name('project.index');
Route::get('/projects/create', [ProjectController::class, 'create'])->name('project.create');
Route::post('/projects', [ProjectController::class, 'store'])->name('project.store');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('project.show');
Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])->name('project.edit');
Route::put('/projects/{id}', [ProjectController::class, 'update'])->name('project.update');
Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])->name('project.destroy');


// Issues routes

Route::get('/projects/{project_id}/issues/new', [IssueController::class, 'create'])->name('issue.create');
Route::post('/projects/{project_id}/issues', [IssueController::class, 'store'])->name('issues.store');
Route::get('/issues/{id}/edit', [IssueController::class, 'edit'])->name('issues.edit');
Route::put('/issues/{id}', [IssueController::class, 'update'])->name('issues.update');
Route::delete('/issues/{id}', [IssueController::class, 'destroy'])->name('issues.destroy');
