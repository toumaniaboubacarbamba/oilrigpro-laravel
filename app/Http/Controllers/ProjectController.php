<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        return view('portfolio.index', [
            'projects' => Project::published()->get(),
        ]);
    }

    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);

        $all = Project::published()->get(['id', 'title', 'slug']);
        $position = $all->search(fn ($p) => $p->id === $project->id);

        return view('portfolio.show', [
            'project' => $project,
            'prev' => $position !== false && $position > 0 ? $all[$position - 1] : null,
            'next' => $position !== false && $position < $all->count() - 1 ? $all[$position + 1] : null,
        ]);
    }
}
