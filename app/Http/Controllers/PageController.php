<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    /** Pages simples : une vue dans resources/views/pages/ */
    public const PAGES = [
        'about',
        'blog',
        'contact',
        'faq',
        'portfolio',
        'service',
        'team',
        'testimonial',
    ];

    /** Pages « détail » : resources/views/{groupe}/{slug}.blade.php (une méthode par groupe ci-dessous) */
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

    public function blog(string $slug)
    {
        return $this->detail('blog', $slug);
    }

    public function portfolio(string $slug)
    {
        return $this->detail('portfolio', $slug);
    }

    public function service(string $slug)
    {
        return $this->detail('service', $slug);
    }

    public function team(string $slug)
    {
        return $this->detail('team', $slug);
    }

    private function detail(string $group, string $slug)
    {
        abort_unless(view()->exists($group . '.' . $slug), 404);

        return view($group . '.' . $slug);
    }
}
