<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;

// ─── Blog public ──────────────────────────────────────────────
Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/articles', [PostController::class, 'articles'])->name('posts.index');
Route::get('/categories', [PostController::class, 'categories'])->name('posts.categories');
Route::get('/a-propos', [PostController::class, 'about'])->name('posts.about');
Route::get('/articles/{post:slug}', [PostController::class, 'show'])->name('posts.show');

// ─── Commentaires (auth requise) ──────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/articles/{post:slug}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

// ─── Dashboard (auth requise) ─────────────────────────────────
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // Articles
    Route::get('/articles', [DashboardController::class, 'articles'])->name('articles');
    Route::post('/articles', [DashboardController::class, 'storePost'])->name('articles.store');
    Route::put('/articles/{post}', [DashboardController::class, 'updatePost'])->name('articles.update');
    Route::delete('/articles/{post}', [DashboardController::class, 'destroyPost'])->name('articles.destroy');

    // Catégories
    Route::get('/categories', [DashboardController::class, 'categories'])->name('categories');
    Route::post('/categories', [DashboardController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [DashboardController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [DashboardController::class, 'destroyCategory'])->name('categories.destroy');

    // Commentaires
    Route::get('/comments', [DashboardController::class, 'comments'])->name('comments');
    Route::delete('/comments/{comment}', [DashboardController::class, 'destroyComment'])->name('comments.destroy');

    // Utilisateurs
    Route::get('/users', [DashboardController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [DashboardController::class, 'destroyUser'])->name('users.destroy');
});

require __DIR__.'/auth.php';
