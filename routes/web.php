<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Auth::routes();

// Public Routes
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/category/{slug}', [ArticleController::class, 'category'])->name('articles.category');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// Home
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Admin Routes (harus login)
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD User
    Route::resource('users', UserController::class);

    // CRUD Category
    Route::resource('categories', CategoryController::class)
        ->except('show');

    // CRUD Article
    Route::resource('articles', ArticleController::class)
        ->except('show');
});