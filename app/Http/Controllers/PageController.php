<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    /** Pages simples : une vue dans resources/views/pages/ */
    public const PAGES = [
        'about',
        'blog',
        'blog-2-columns-sidebar',
        'blog-grid-2',
        'blog-grid-3',
        'blog-grid-4',
        'blog-grid-overlay',
        'blog-list',
        'contact',
        'end-to-end-oil-and-gas-solutions',
        'faq',
        'home-2',
        'home-3',
        'home-4',
        'home-5',
        'landing-page',
        'portfolio',
        'portfolio-grid-2',
        'portfolio-grid-3',
        'portfolio-grid-4',
        'service',
        'service-classic-pro',
        'service-classic-style',
        'service-modern-style',
        'services-default',
        'team',
        'testimonial',
    ];

    /** Pages « détail » : resources/views/{groupe}/{slug}.blade.php */
    public const GROUPS = ['blog', 'portfolio', 'service', 'team'];

    public function home()
    {
        return view('pages.home');
    }

    public function show(string $page)
    {
        abort_unless(in_array($page, self::PAGES, true), 404);

        return view('pages.' . $page);
    }

    public function detail(string $group, string $slug)
    {
        abort_unless(in_array($group, self::GROUPS, true), 404);
        abort_unless(view()->exists($group . '.' . $slug), 404);

        return view($group . '.' . $slug);
    }
}
