<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Static views directly available under resources/views/pages.
     *
     * @var array<string, string>
     */
    private const PAGES = [
        'home' => 'pages.home',
        'about' => 'pages.about',
        'team' => 'pages.team',
        'faq' => 'pages.faq',
        'testimonial' => 'pages.testimonial',
        'contact' => 'pages.contact',
        'service' => 'pages.services-default',
        'projects' => 'pages.blog',
        'blog' => 'pages.blog',
        'blog-2-columns-sidebar' => 'pages.blog-2-columns-sidebar',
        'blog-grid-2' => 'pages.blog-grid-2',
        'blog-grid-3' => 'pages.blog-grid-3',
        'blog-grid-4' => 'pages.blog-grid-4',
        'blog-grid-overlay' => 'pages.blog-grid-overlay',
        'blog-list' => 'pages.blog-list',
    ];

    /**
     * Service detail catalog.
     *
     * @var array<string, array{title: string, short: string, subtitle: string, lead: string, body: string, image: string}>
     */
    private const SERVICES = [
        'end-to-end-oil-and-gas-solutions' => [
            'title' => 'End-to-End Oil and Gas Solutions',
            'short' => 'End-to-End Oil and Gas Solutions',
            'subtitle' => 'Integrated Offshore & Oilfield Operations',
            'lead' => 'Our offshore drilling and oilfield services are engineered to support safe, efficient, and high-performance energy production.',
            'body' => 'We deliver end-to-end offshore and oilfield service solutions focused on operational excellence and long-term performance.',
            'image' => 'assets/images/services/svc-1.webp',
        ],
        'energy-project-planning-and-execution' => [
            'title' => 'Energy Project Planning and Execution',
            'short' => 'Energy Project Planning',
            'subtitle' => 'Disciplined Project Engineering & Delivery',
            'lead' => 'From feasibility studies and engineering design to full-scale commissioning, we keep complex energy projects on schedule and within budget.',
            'body' => 'Our multidisciplinary planning teams coordinate procurement, scheduling, risk mitigation, and field execution across onshore and offshore assets.',
            'image' => 'assets/images/services/svc-2.webp',
        ],
        'oil-and-gas-supply-chain-solutions' => [
            'title' => 'Oil and Gas Supply Chain Solutions',
            'short' => 'Oil and Gas Supply Chain',
            'subtitle' => 'Resilient Logistics & Equipment Mobilization',
            'lead' => 'We manage global sourcing, inventory control, and offshore logistics to ensure uninterrupted field operations.',
            'body' => 'By aligning vendor networks, marine transport, and warehouse tracking, we eliminate bottlenecks and keep critical rigs supplied.',
            'image' => 'assets/images/services/svc-3.webp',
        ],
        'offshore-oil-and-gas-support-services' => [
            'title' => 'Offshore Oil and Gas Support Services',
            'short' => 'Offshore Oil and Gas Support',
            'subtitle' => 'Dedicated Marine & Platform Support',
            'lead' => 'Comprehensive offshore support covering platform maintenance, deck crew coordination, and subsea inspection logistics.',
            'body' => 'Our offshore specialists maintain strict safety protocols while optimizing turnaround times across deepwater and shallow-water facilities.',
            'image' => 'assets/images/services/svc-4.webp',
        ],
        'field-engineering-and-technical-support' => [
            'title' => 'Field Engineering and Technical Support',
            'short' => 'Field Engineering and Technical',
            'subtitle' => 'On-Site Diagnostics & Systems Optimization',
            'lead' => 'Experienced field engineers providing rapid troubleshooting, instrumentation calibration, and asset integrity reviews.',
            'body' => 'We deploy specialized technical teams directly to production sites to maximize uptime, efficiency, and equipment longevity.',
            'image' => 'assets/images/services/svc-5.webp',
        ],
        'oil-and-gas-safety-compliance-services' => [
            'title' => 'Oil and Gas Safety Compliance Services',
            'short' => 'Oil and Gas Safety Compliance',
            'subtitle' => 'International HSE Audits & Risk Governance',
            'lead' => 'Protecting personnel, infrastructure, and marine environments through continuous safety audits and regulatory compliance.',
            'body' => 'Our HSE engineers implement proactive hazard identification, crew certification, and emergency preparedness protocols.',
            'image' => 'assets/images/services/svc-6.webp',
        ],
    ];

    /**
     * Blog post catalog.
     *
     * @var array<string, array{title: string, category: string, date: string, lead: string, image: string}>
     */
    private const POSTS = [
        'oil-and-gas-operations-overview' => [
            'title' => 'Oil and Gas Operations Overview',
            'category' => 'Refining',
            'date' => 'November 12, 2025',
            'lead' => 'How integrated engineering workflows align upstream exploration, midstream transport, and downstream refining.',
            'image' => 'assets/images/blog/blog-big-overview.webp',
        ],
        'oil-exploration-and-drilling-operations-2' => [
            'title' => 'Oil Exploration and Drilling Operations',
            'category' => 'Production',
            'date' => 'November 12, 2025',
            'lead' => 'Best practices in geological surveying, directional drilling, and offshore well integrity management.',
            'image' => 'assets/images/blog/blog-big-exploration.webp',
        ],
        'upstream-oil-and-gas-operations' => [
            'title' => 'Upstream Oil and Gas Operations',
            'category' => 'Onshore',
            'date' => 'November 12, 2025',
            'lead' => 'Optimizing early-stage field development and reservoir performance with modern monitoring systems.',
            'image' => 'assets/images/blog/blog-big-upstream.webp',
        ],
        'pipeline-operations-in-oil-industry' => [
            'title' => 'Pipeline Operations in Oil Industry',
            'category' => 'Transport',
            'date' => 'November 10, 2025',
            'lead' => 'Ensuring continuous pipeline flow, pressure regulation, and corrosion prevention across long-distance corridors.',
            'image' => 'assets/images/blog/blog-1.webp',
        ],
        'industrial-automation-in-oil-operations' => [
            'title' => 'Industrial Automation in Oil Operations',
            'category' => 'Automation',
            'date' => 'November 8, 2025',
            'lead' => 'Deploying smart sensors and SCADA telemetry to boost plant reliability and reduce manual exposure.',
            'image' => 'assets/images/blog/blog-2.webp',
        ],
        'oil-exploration-and-drilling-operations' => [
            'title' => 'Offshore Exploration and Drilling',
            'category' => 'Offshore',
            'date' => 'November 6, 2025',
            'lead' => 'Key operational considerations when mobilizing drilling rigs across deepwater energy basins.',
            'image' => 'assets/images/blog/blog-3.webp',
        ],
        'energy-transportation-and-pipeline' => [
            'title' => 'Energy Transportation and Pipeline',
            'category' => 'Logistics',
            'date' => 'November 4, 2025',
            'lead' => 'Coordinating marine tankers, terminals, and pipeline networks for resilient global energy supply.',
            'image' => 'assets/images/blog/blog-4.webp',
        ],
        'oil-and-gas-safety-operations' => [
            'title' => 'Oil and Gas Safety Operations',
            'category' => 'Safety',
            'date' => 'November 2, 2025',
            'lead' => 'Building a zero-incident culture on offshore rigs through training, audits, and proactive risk management.',
            'image' => 'assets/images/blog/blog-5.webp',
        ],
    ];

    /**
     * Team member catalog.
     *
     * @var array<string, array{name: string, role: string, department: string, bio: string, image: string}>
     */
    private const TEAM = [
        'adam-lin' => [
            'name' => 'Adam Lin',
            'role' => 'Executive Officer',
            'department' => 'Executive Leadership',
            'bio' => 'Oversees global operations strategy, offshore partnerships, and long-term capital infrastructure initiatives.',
            'image' => 'assets/images/team/team-adam.webp',
        ],
        'mei-tanaka' => [
            'name' => 'Mei Tanaka',
            'role' => 'Consultant',
            'department' => 'Energy Advisory',
            'bio' => 'Specializes in energy transition strategy, regulatory compliance, and reservoir optimization programs.',
            'image' => 'assets/images/team/team-mei.webp',
        ],
        'victor-ahmed' => [
            'name' => 'Victor Ahmed',
            'role' => 'Executive Officer',
            'department' => 'Offshore Operations',
            'bio' => 'Directs offshore drilling execution, rig mobilization, and international HSE governance standards.',
            'image' => 'assets/images/team/team-victor.webp',
        ],
        'karen-blake' => [
            'name' => 'Karen Blake',
            'role' => 'Lead Engineer',
            'department' => 'Field Engineering',
            'bio' => 'Leads multidisciplinary engineering teams on structural integrity, pipeline design, and commissioning.',
            'image' => 'assets/images/team/team-karen.webp',
        ],
        'carlos-ramirez' => [
            'name' => 'Carlos Ramirez',
            'role' => 'Operations Manager',
            'department' => 'Supply Chain & Logistics',
            'bio' => 'Coordinates offshore logistics, marine vessel scheduling, and critical equipment procurement.',
            'image' => 'assets/images/team/team-carlos.webp',
        ],
        'david-morgan' => [
            'name' => 'David Morgan',
            'role' => 'HSE Director',
            'department' => 'Health, Safety & Environment',
            'bio' => 'Champions zero-incident field protocols, crew safety certification, and environmental stewardship.',
            'image' => 'assets/images/team/team-david.webp',
        ],
    ];

    /**
     * Switch the active session locale between French and English.
     */
    public function switchLanguage(Request $request, string $locale): RedirectResponse|JsonResponse
    {
        if (! in_array($locale, ['fr', 'en'], true)) {
            abort(404);
        }

        $request->session()->put('locale', $locale);
        app()->setLocale($locale);

        if ($request->expectsJson()) {
            return response()->json(['locale' => $locale]);
        }

        return redirect()->back(fallback: route('home'));
    }

    /**
     * Render the home page.
     */
    public function home(): View
    {
        return view('pages.home');
    }

    /**
     * Render a named static page.
     */
    public function show(string $page): View
    {
        if (! array_key_exists($page, self::PAGES)) {
            abort(404);
        }

        return view(self::PAGES[$page]);
    }

    /**
     * Render a service detail page.
     */
    public function service(string $slug): View
    {
        if ($slug === 'end-to-end-oil-and-gas-solutions') {
            return view('pages.end-to-end-oil-and-gas-solutions');
        }

        if (! array_key_exists($slug, self::SERVICES)) {
            abort(404);
        }

        return view('pages.service-detail', [
            'slug' => $slug,
            'service' => self::SERVICES[$slug],
            'services' => self::SERVICES,
        ]);
    }

    /**
     * Render a blog article detail page.
     */
    public function blog(string $slug): View
    {
        if (! array_key_exists($slug, self::POSTS)) {
            abort(404);
        }

        return view('pages.blog-detail', [
            'slug' => $slug,
            'post' => self::POSTS[$slug],
        ]);
    }

    /**
     * Render a team member profile page.
     */
    public function team(string $slug): View
    {
        if (! array_key_exists($slug, self::TEAM)) {
            abort(404);
        }

        return view('pages.team-detail', [
            'slug' => $slug,
            'member' => self::TEAM[$slug],
        ]);
    }
}
