<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Projets', Project::count())
                ->description(Project::where('is_published', true)->count() . ' publiés')
                ->color('success'),
            Stat::make('Services', Service::count())
                ->description(Service::where('is_published', true)->count() . ' actifs')
                ->color('info'),
            Stat::make('Articles', Post::count())
                ->description(Post::where('is_published', true)->count() . ' publiés')
                ->color('warning'),
            Stat::make('Équipe', TeamMember::count())
                ->description('Profils enregistrés')
                ->color('primary'),
            Stat::make('Messages', ContactMessage::count())
                ->description(ContactMessage::where('is_read', false)->count() . ' non lus')
                ->color('danger'),
        ];
    }
}
