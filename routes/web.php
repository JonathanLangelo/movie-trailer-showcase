<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

// Main Routes
Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/movie/{id}', [MovieController::class, 'show'])->name('movie.show');
Route::get('/genres', [MovieController::class, 'genres'])->name('genres');
Route::get('/trending', [MovieController::class, 'trending'])->name('trending');

// Additional Features (Optional)
Route::get('/search', [MovieController::class, 'search'])->name('search');
Route::get('/filter/{genre}', [MovieController::class, 'filterByGenre'])->name('filter.genre');