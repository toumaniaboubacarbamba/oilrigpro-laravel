<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', [PageController::class, 'switchLanguage'])
    ->whereIn('locale', ['fr', 'en'])
    ->name('lang.switch');

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/service/{slug}', [PageController::class, 'service'])->name('service.show');
Route::get('/projects/{slug}', [PageController::class, 'blog'])->name('projects.show');
Route::get('/blog/{slug}', [PageController::class, 'blog'])->name('blog.show');
Route::get('/team/{slug}', [PageController::class, 'team'])->name('team.show');

Route::get('/{page}', [PageController::class, 'show'])
    ->where('page', 'about|team|faq|testimonial|contact|service|projects|blog|blog-2-columns-sidebar|blog-grid-2|blog-grid-3|blog-grid-4|blog-grid-overlay|blog-list')
    ->name('page.show');
