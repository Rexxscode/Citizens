<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\City;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['city', 'manager', 'tasks'])
            ->withCount(['tasks', 'pendingTasks', 'completedTasks'])
            ->paginate(15);

        return Inertia::render('Admin/Projects/Index', [
            'projects' => $projects,
        ]);
    }

    public function create()
    {
        $cities = City::where('status', 'active')->get();

        return Inertia::render('Admin/Projects/Create', [
            'cities' => $cities,
        ]);
    }

    public function store(ProjectRequest $request)
    {
        $project = Project::create($request->validated());

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dibuat');
    }

    public function show(Project $project)
    {
        $project->load(['city', 'manager', 'tasks.worker']);

        return Inertia::render('Admin/Projects/Show', [
            'project' => $project,
        ]);
    }

    public function edit(Project $project)
    {
        $cities = City::where('status', 'active')->get();

        return Inertia::render('Admin/Projects/Edit', [
            'project' => $project,
            'cities' => $cities,
        ]);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $project->update($request->validated());

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil diperbarui');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus');
    }

    public function updateProgress(Project $project)
    {
        $project->updateProgress();

        return back()->with('success', 'Progress proyek berhasil diperbarui');
    }
}
