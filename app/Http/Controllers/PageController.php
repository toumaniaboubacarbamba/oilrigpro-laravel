<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\HomeSlide;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;

class PageController extends Controller
{
    /** Pages simples : une vue dans resources/views/pages/ */
    public const PAGES = [
        'about',
        'blog',
        'contact',
        'faq',
        'service',
        'team',
        'testimonial',
    ];

    /** Pages « détail » : resources/views/{groupe}/{slug}.blade.php (une méthode par groupe ci-dessous) */
    public const GROUPS = ['blog', 'service', 'team'];

    public function home()
    {
        return view('pages.home-ces', [
            'slides' => HomeSlide::published()->get(),
            'partners' => Partner::published()->get(),
            'services' => Service::published()->take(4)->get(),
            'posts' => Post::published()->take(6)->get(),
            'faqs' => Faq::published()->take(4)->get(),
            'testimonials' => Testimonial::published()->take(4)->get(),
        ]);
    }

    public function show(string $page)
    {
        abort_unless(in_array($page, self::PAGES, true), 404);

        $data = match ($page) {
            'service' => ['services' => Service::published()->get()],
            'team' => ['members' => TeamMember::published()->get()],
            'blog' => ['posts' => Post::published()->get()],
            'testimonial' => ['testimonials' => Testimonial::published()->get()],
            'faq' => ['faqs' => Faq::published()->get()],
            'contact' => [],
            default => [],
        };

        $view = match ($page) {
            'about' => 'pages.about-ces',
            'contact' => 'pages.contact-ces',
            'service' => 'pages.service-ces',
            'team' => 'pages.team-ces',
            'blog' => 'pages.blog-ces',
            'testimonial' => 'pages.testimonial-ces',
            'faq' => 'pages.faq-ces',
            default => 'pages.' . $page,
        };

        return view($view, $data);
    }

    public function blog(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('blog.dynamic', ['post' => $post]);
    }

    public function service(string $slug)
    {
        $service = Service::published()->where('slug', $slug)->firstOrFail();

        return view('service.dynamic', ['service' => $service]);
    }

    public function team(string $slug)
    {
        $member = TeamMember::published()->where('slug', $slug)->firstOrFail();

        return view('team.dynamic', ['member' => $member]);
    }

    private function detail(string $group, string $slug)
    {
        abort_unless(view()->exists($group . '.' . $slug), 404);

        return view($group . '.' . $slug);
    }

    public function storeContact()
    {
        $validated = request()->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Votre message a bien été envoyé.');
    }
}
