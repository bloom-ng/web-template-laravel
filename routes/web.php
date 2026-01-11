<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store']);

Route::get('/blog', [PostController::class, 'index']);
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('blog.show');

Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index']);

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');

// Admin Routes for Post
Route::resource('admin/posts', App\Http\Controllers\Admin\PostController::class);

// Admin Routes for ContactEntry
Route::resource('admin/contact-entries', App\Http\Controllers\Admin\ContactEntryController::class);
