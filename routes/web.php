<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/skills', [PageController::class, 'skills'])->name('skills');
Route::get('/experience', [PageController::class, 'experience'])->name('experience');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/project/{id}', [PageController::class, 'projectDetail'])->name('project.detail');