<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Pages simples (/about, /faq, /home-2, /blog-list, /portfolio-grid-3…)
foreach (PageController::PAGES as $page) {
    Route::get('/' . $page, [PageController::class, 'show'])
        ->defaults('page', $page)
        ->name($page);
}

// Réalisations temporairement masquées : aucune information CES disponible.

// Pages détail : /blog/{slug}, /service/{slug}, /team/{slug}
// (la méthode du contrôleur porte le nom du groupe : blog(), portfolio(), service(), team())
foreach (PageController::GROUPS as $group) {
    Route::get('/' . $group . '/{slug}', [PageController::class, $group])
        ->where('slug', '[a-z0-9-]+')
        ->name($group . '.detail');
}

Route::post('/contact', [PageController::class, 'storeContact'])->name('contact.store');
