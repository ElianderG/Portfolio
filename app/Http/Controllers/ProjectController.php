<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function show(Project $project): Response
    {
        $projects = Project::query()
            ->orderByRaw("case when category = 'profissional' then 0 else 1 end")
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $index = $projects->search(fn (Project $item): bool => $item->is($project));
        $next = is_int($index) && $projects->count() > 1
            ? $projects[($index + 1) % $projects->count()]
            : null;

        return Inertia::render('Projects/Show', [
            'project' => ProjectResource::make($project)->resolve(),
            'next' => $next ? ProjectResource::make($next)->resolve() : null,
        ]);
    }
}
