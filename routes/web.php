<?php
// routes/web.php

use App\Http\Controllers\PageController;
use App\Http\Controllers\RecipeController;

// Static Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Recipe CRUD Routes
Route::resource('recipes', RecipeController::class);