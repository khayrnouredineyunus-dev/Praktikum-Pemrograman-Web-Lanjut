<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * GET /api/projects
     * Parameter opsional: search, category (slug), page.
     */
    public function index(Request $request)
    {
        $cari     = trim((string) $request->query('search', ''));
        $kategori = trim((string) $request->query('category', ''));

        $projects = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->when($cari !== '', fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('judul', 'like', "%{$cari}%")
                  ->orWhere('short_description', 'like', "%{$cari}%");
            }))
            ->when($kategori !== '', fn ($q) => $q->whereHas(
                'category',
                fn ($w) => $w->where('slug', $kategori)
            ))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    /**
     * GET /api/projects/{slug}
     * Project draft dianggap tidak ada, karena API ini terbuka untuk umum.
     */
    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        return new ProjectResource($project->load(['category', 'technologies']));
    }
}
