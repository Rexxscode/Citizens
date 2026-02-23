<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskCommentRequest;
use App\Http\Requests\TaskRequest;
use App\Models\Project;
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
        /** @var User $manager */
        $manager = $request->user();

        $tasks = Task::query()
            ->forManager($manager)
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
            ->when($request->string('priority')->toString(), fn ($query, string $priority) => $query->where('priority', $priority))
            ->with(['project:id,name', 'assignedWorker:id,name,minecraft_username'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Manager/Tasks/Index', [
            'tasks' => $tasks,
            'filters' => $request->only(['status', 'priority']),
            'projects' => Project::query()->where('manager_id', $manager->id)->select(['id', 'name'])->orderBy('name')->get(),
            'workers' => User::query()->role('worker')->select(['id', 'name', 'minecraft_username'])->orderBy('name')->get(),
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $project = Project::query()->findOrFail($request->integer('project_id'));
        $this->authorize('update', $project);

        /** @var User $manager */
        $manager = $request->user();

        $this->taskService->create($request->validated(), $manager);

        return redirect()->route('manager.tasks.index')->with('success', 'Task berhasil dibuat.');
    }

    public function show(Task $task): Response
    {
        $this->authorize('view', $task);

        return Inertia::render('Manager/Tasks/Show', [
            'task' => $task->load([
                'project:id,name,status,progress_percentage',
                'assignedWorker:id,name,minecraft_username',
                'comments.user:id,name,minecraft_username',
                'resourceUsages.resource:id,name,unit',
            ]),
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        /** @var User $manager */
        $manager = $request->user();

        $this->taskService->update($task, $request->validated(), $manager);

        return redirect()->route('manager.tasks.show', $task)->with('success', 'Task berhasil diperbarui.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('manager.tasks.index')->with('success', 'Task berhasil dihapus (soft delete).');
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

        /** @var User $manager */
        $manager = $request->user();

        $this->taskService->addComment($task, $manager, $payload);

        return redirect()->route('manager.tasks.show', $task)->with('success', 'Komentar berhasil ditambahkan.');
    }

    private function storeTaskFile(Task $task, UploadedFile $file, string $folder): string
    {
        return $file->store("tasks/{$task->id}/{$folder}", 'public');
    }
}
