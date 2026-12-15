<?php

use App\Http\Controllers\AdminCommentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// ---------- Pages for everyone ----------
// Home page: the list of newest posts
Route::get('/', [PostController::class, 'index'])->name('home');

// One post, e.g. /posts/5 ({post} must be a number, so "/posts/create" is not mistaken for a post)
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show')->whereNumber('post');

// A user's public profile, e.g. /users/2 (the admin has none)
Route::get('/users/{user}', [ProfileController::class, 'show'])->name('profile.show')->whereNumber('user');

// ---------- Only for visitors who are NOT logged in ----------
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');

    // throttle:5,1 = at most 5 login attempts per minute from the same visitor.
    // The 6th gets "429 Too Many Requests" for the rest of that minute. This stops bots guessing passwords.
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

// ---------- Only for logged-in users ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Posts: write, edit and delete (PostPolicy decides WHO may edit or delete)
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Comments: write and delete (CommentPolicy decides WHO may)
    // The {post} in the URL tells us which post the comment belongs to
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

// ---------- Only for administrators ----------
// prefix('admin'): every URL inside starts with /admin
// name('admin.'):  every route name inside starts with admin.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // /admin  →  admin.dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // One line creates the routes for index, store, edit, update and destroy
    // (/admin/categories, /admin/categories/{category}/edit, ...).
    // We don't need "create" (the add form is on the list page) or "show".
    // See them all with: php artisan route:list --path=admin
    Route::resource('categories', CategoryController::class)->except(['create', 'show']);

    // Manage users, posts and comments: only the list page and delete.
    // "only" is the opposite of "except".
    Route::resource('users', AdminUserController::class)->only(['index', 'destroy']);
    Route::resource('posts', AdminPostController::class)->only(['index', 'destroy']);
    Route::resource('comments', AdminCommentController::class)->only(['index', 'destroy']);
});
