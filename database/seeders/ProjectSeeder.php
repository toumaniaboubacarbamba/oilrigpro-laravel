<?php

namespace Database\Seeders;

use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['petro-vision',   'Petro-Vision',   'Energy',      'pf-petro-vision.webp',   'November 10, 2025'],
            ['gas-glide',      'Gas-Glide',      'Distribution', 'pf-gas-glide.webp',      'November 18, 2025'],
            ['hydro-core',     'Hydro-Core',     'Energy',      'pf-hydro-core.webp',     'November 18, 2025'],
            ['fuel-frontier',  'Fuel-Frontier',  'Maintenance', 'pf-fuel-frontier.webp',  'November 18, 2025'],
            ['oil-sphere',     'Oil Sphere',     'Refining',    'pf-oil-sphere.webp',     'November 18, 2025'],
            ['oil-odyssey',    'Oil-Odyssey',    'Energy',      'pf-oil-odyssey.webp',    'November 18, 2025'],
            ['drill-dynamics', 'Drill-Dynamics', 'Energy',      'pf-drill-dynamics.webp', 'November 18, 2025'],
            ['energy-echo',    'Energy-Echo',    'Pipelines',   'pf-energy-echo.webp',    'November 18, 2025'],
        ];

        $description = <<<'TXT'
Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.

It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.
TXT;

        $strengths = [
            'Safety-first operational culture', 'Reliable global energy supply', 'Asset integrity and maintenance',
            'Environmental responsibility focus', 'Onshore and offshore operations', 'Regulatory compliance standards',
            'Efficient production management', 'Advanced drilling technologies', 'Cost-effective energy solutions',
        ];

        $quote = 'From exploration to transportation, oil and gas transform natural resources into dependable energy that fuels modern life, economic growth, and industrial development across nations.';

        foreach ($projects as $i => [$slug, $title, $category, $file, $date]) {
            $destination = 'projects/' . $file;
            if (! Storage::disk('public')->exists($destination) && is_file(public_path('images/' . $file))) {
                Storage::disk('public')->put($destination, file_get_contents(public_path('images/' . $file)));
            }

            Project::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'category' => $category,
                'image' => $destination,
                'project_date' => Carbon::parse($date),
                'client' => 'Samira & Rufus',
                'location' => 'Mongus St, UK',
                'service' => 'Pure Organic Farms',
                'description' => $description,
                'quote' => $quote,
                'quote_author' => 'Global Energy Forum',
                'strengths' => $strengths,
                'gallery' => [],
                'is_published' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
