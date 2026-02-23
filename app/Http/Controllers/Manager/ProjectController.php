<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\ResourceItem;
use App\Models\User;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectService $projectService)
    {
    }

    public function index(Request $request): Response
    {
        /** @var User $manager */
        $manager = $request->user();

        $projects = $this->projectService->paginateForManager($manager, $request->only(['search', 'status']));

        return Inertia::render('Manager/Projects/Index', [
            'projects' => $projects,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Manager/Projects/Create', [
            'workers' => User::query()->role('worker')->select(['id', 'name', 'minecraft_username'])->orderBy('name')->get(),
            'resources' => ResourceItem::query()->select(['id', 'name', 'unit', 'global_stock'])->orderBy('name')->get(),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        /** @var User $manager */
        $manager = $request->user();

        $project = $this->projectService->create($request->validated(), $manager);

        return redirect()->route('manager.projects.show', $project)->with('success', 'Proyek berhasil dibuat.');
    }

    public function show(Project $project): Response
    {
        $this->authorize('view', $project);

        $project->load([
            'workers:id,name,minecraft_username',
            'infrastructures',
            'projectResources.resource:id,name,unit',
            'tasks.assignedWorker:id,name,minecraft_username',
        ]);

        return Inertia::render('Manager/Projects/Show', [
            'project' => $project,
            'kanban' => $this->projectService->kanban($project),
            'timeline' => $this->projectService->timeline($project),
        ]);
    }

    public function edit(Project $project): Response
    {
        $this->authorize('update', $project);

        return Inertia::render('Manager/Projects/Edit', [
            'project' => $project->load(['workers:id,name,minecraft_username']),
            'workers' => User::query()->role('worker')->select(['id', 'name', 'minecraft_username'])->orderBy('name')->get(),
            'resources' => ResourceItem::query()->select(['id', 'name', 'unit', 'global_stock'])->orderBy('name')->get(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        /** @var User $manager */
        $manager = $request->user();

        $this->projectService->update($project, $request->validated(), $manager);

        return redirect()->route('manager.projects.show', $project)->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('manager.projects.index')->with('success', 'Proyek berhasil dihapus (soft delete).');
    }

    public function kanban(Project $project)
    {
        $this->authorize('view', $project);

        return response()->json([
            'data' => $this->projectService->kanban($project),
        ]);
    }

    public function timeline(Project $project)
    {
        $this->authorize('view', $project);

        return response()->json([
            'data' => $this->projectService->timeline($project),
        ]);
    }
}
