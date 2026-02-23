<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ReportController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        $manager = $request->user();

        $projects = Project::query()
            ->where('manager_id', $manager->id)
            ->withCount('tasks')
            ->select(['id', 'name', 'server_name', 'status', 'progress_percentage', 'updated_at'])
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Manager/Reports/Index', [
            'projects' => $projects,
            'summary' => [
                'total_projects' => Project::query()->where('manager_id', $manager->id)->count(),
                'completed_projects' => Project::query()->where('manager_id', $manager->id)->where('status', 'completed')->count(),
                'average_progress' => (int) round(Project::query()->where('manager_id', $manager->id)->avg('progress_percentage') ?? 0),
            ],
        ]);
    }

    public function projectPdf(Project $project)
    {
        $this->authorize('view', $project);

        $project->load([
            'manager:id,name,minecraft_username',
            'workers:id,name,minecraft_username',
            'tasks:id,project_id,title,status,priority,progress_percentage,deadline,screenshot_path,report_file_path,updated_at',
            'tasks.comments:id,task_id,user_id,comment,screenshot_path,attachments,created_at',
            'tasks.comments.user:id,name,minecraft_username',
            'projectResources.resource:id,name,unit',
        ]);

        $filename = sprintf('citizens-project-%d-report', $project->id);

        if (class_exists(Pdf::class)) {
            return Pdf::loadView('reports.project', ['project' => $project])
                ->setPaper('a4', 'portrait')
                ->download("{$filename}.pdf");
        }

        return response()
            ->view('reports.project', ['project' => $project], Response::HTTP_OK)
            ->header('Content-Disposition', "attachment; filename={$filename}.html");
    }
}
