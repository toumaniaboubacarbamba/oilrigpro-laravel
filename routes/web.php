<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Pages simples (/about, /faq, /home-2, /blog-list, /portfolio-grid-3…)
foreach (PageController::PAGES as $page) {
    Route::get('/' . $page, [PageController::class, 'show'])
        ->defaults('page', $page)
        ->name($page);
}

// Portfolio : alimenté par la base de données (table projects)
Route::get('/portfolio', [ProjectController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{project}', [ProjectController::class, 'show'])->name('portfolio.show');

// Pages détail : /blog/{slug}, /service/{slug}, /team/{slug}
// (la méthode du contrôleur porte le nom du groupe : blog(), portfolio(), service(), team())
foreach (PageController::GROUPS as $group) {
    Route::get('/' . $group . '/{slug}', [PageController::class, $group])
        ->where('slug', '[a-z0-9-]+')
        ->name($group . '.detail');
}
