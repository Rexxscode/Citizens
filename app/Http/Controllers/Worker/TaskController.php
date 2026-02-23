<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskCommentRequest;
use App\Http\Requests\TaskProgressRequest;
use App\Http\Requests\TaskResourceUsageRequest;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService)
    {
    }

    public function index(Request $request): Response
    {
        /** @var User $worker */
        $worker = $request->user();

        $tasks = Task::query()
            ->forWorker($worker)
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
            ->with(['project:id,name,status,server_name'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Worker/Tasks/Index', [
            'tasks' => $tasks,
            'filters' => $request->only('status'),
        ]);
    }

    public function show(Task $task): Response
    {
        $this->authorize('view', $task);

        $projectResources = $task->project
            ? $task->project->projectResources()->with('resource:id,name,unit')->get()
            : collect();

        return Inertia::render('Worker/Tasks/Show', [
            'task' => $task->load([
                'project:id,name,status,server_name',
                'comments.user:id,name,minecraft_username',
                'resourceUsages.resource:id,name,unit',
            ]),
            'availableResources' => $projectResources
                ->map(fn ($allocation): array => [
                    'id' => $allocation->resource_id,
                    'name' => $allocation->resource?->name ?? 'Unknown Resource',
                    'unit' => $allocation->resource?->unit,
                    'allocated_quantity' => $allocation->allocated_quantity,
                    'used_quantity' => $allocation->used_quantity,
                    'remaining_quantity' => $allocation->remaining_quantity,
                ])
                ->values(),
        ]);
    }

    public function updateProgress(TaskProgressRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('updateProgress', $task);

        $payload = $request->validated();

        if ($request->hasFile('proof_image')) {
            $payload['screenshot_path'] = $this->storeTaskFile($task, $request->file('proof_image'), 'proofs');
        }

        if ($request->hasFile('report_file')) {
            $payload['report_file_path'] = $this->storeTaskFile($task, $request->file('report_file'), 'reports');
        }

        /** @var User $worker */
        $worker = $request->user();

        $this->taskService->updateProgress($task, $payload, $worker);

        return redirect()->route('worker.tasks.show', $task)->with('success', 'Progres task berhasil diperbarui.');
    }

    public function storeComment(TaskCommentRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('comment', $task);

        $payload = $request->validated();

        if ($request->hasFile('proof_image')) {
            $payload['screenshot_path'] = $this->storeTaskFile($task, $request->file('proof_image'), 'comment-proofs');
        }

        if ($request->hasFile('attachments')) {
            $payload['attachments'] = collect($request->file('attachments'))
                ->filter(fn (?UploadedFile $file): bool => $file instanceof UploadedFile)
                ->map(fn (UploadedFile $file): string => $this->storeTaskFile($task, $file, 'attachments'))
                ->values()
                ->all();
        }

        /** @var User $worker */
        $worker = $request->user();

        $this->taskService->addComment($task, $worker, $payload);

        return redirect()->route('worker.tasks.show', $task)->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function storeResourceUsage(TaskResourceUsageRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('updateProgress', $task);

        $resourceId = (int) $request->integer('resource_id');
        $resourceAllocated = $task->project?->projectResources()
            ->where('resource_id', $resourceId)
            ->exists();

        if (!$resourceAllocated) {
            return back()->with('error', 'Resource tidak dialokasikan untuk proyek ini.');
        }

        /** @var User $worker */
        $worker = $request->user();

        $this->taskService->addResourceUsage($task, $worker, $request->validated());

        return redirect()->route('worker.tasks.show', $task)->with('success', 'Penggunaan resource berhasil dicatat.');
    }

    private function storeTaskFile(Task $task, UploadedFile $file, string $folder): string
    {
        return $file->store("tasks/{$task->id}/{$folder}", 'public');
    }
}
