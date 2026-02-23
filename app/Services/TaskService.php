<?php

namespace App\Services;

use App\Events\TaskProgressUpdated;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskResourceUsage;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use App\Notifications\TaskProgressNotification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly GamificationService $gamificationService,
        private readonly ResourceTrackingService $resourceTrackingService,
    ) {
    }

    public function create(array $data, User $creator): Task
    {
        $task = Task::query()->create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $task->load(['assignedWorker', 'project.manager']);

        if ($task->assignedWorker) {
            $task->assignedWorker->notify(new TaskAssignedNotification($task));
        }

        $this->activityLogService->log($creator, 'task.created', $task, 'Task created.');

        return $task->load(['project', 'assignedWorker']);
    }

    public function update(Task $task, array $data, User $actor): Task
    {
        $task->update($data);

        $this->activityLogService->log($actor, 'task.updated', $task, 'Task updated.', [
            'changes' => array_keys($data),
        ]);

        return $task->refresh()->load(['project', 'assignedWorker']);
    }

    public function updateProgress(Task $task, array $data, User $actor): Task
    {
        return DB::transaction(function () use ($task, $data, $actor): Task {
            $oldProgress = (int) $task->progress_percentage;

            $task->fill([
                'status' => $data['status'],
                'progress_percentage' => (int) $data['progress_percentage'],
                'actual_hours' => Arr::get($data, 'actual_hours', $task->actual_hours),
                'screenshot_path' => Arr::get($data, 'screenshot_path', $task->screenshot_path),
                'report_file_path' => Arr::get($data, 'report_file_path', $task->report_file_path),
            ]);

            if ($task->status === 'in_progress' && !$task->started_at) {
                $task->started_at = now();
            }

            if ($task->status === 'completed' || $task->progress_percentage >= 100) {
                $task->status = 'completed';
                $task->progress_percentage = 100;
                $task->completed_at = now();
            }

            $task->save();

            if ($task->assignedWorker && $actor->id === $task->assigned_worker_id) {
                $this->gamificationService->rewardTaskProgress(
                    $task->assignedWorker,
                    $task,
                    $oldProgress,
                    (int) $task->progress_percentage,
                );
            }

            $task->project?->refreshProgress();

            $this->activityLogService->log($actor, 'task.progress_updated', $task, 'Task progress updated.', [
                'old_progress' => $oldProgress,
                'new_progress' => $task->progress_percentage,
                'status' => $task->status,
            ]);

            if ($task->project?->manager) {
                $task->project->manager->notify(new TaskProgressNotification($task));
            }

            broadcast(new TaskProgressUpdated($task->fresh(['project', 'assignedWorker'])))->toOthers();

            return $task->refresh()->load(['project', 'assignedWorker']);
        });
    }

    public function addComment(Task $task, User $actor, array $data): TaskComment
    {
        $comment = $task->comments()->create([
            'user_id' => $actor->id,
            'comment' => $data['comment'],
            'screenshot_path' => Arr::get($data, 'screenshot_path'),
            'attachments' => Arr::get($data, 'attachments'),
        ]);

        $this->activityLogService->log($actor, 'task.comment_added', $task, 'Task comment added.');

        return $comment->load('user:id,name,minecraft_username');
    }

    public function addResourceUsage(Task $task, User $actor, array $data): TaskResourceUsage
    {
        return DB::transaction(function () use ($task, $actor, $data): TaskResourceUsage {
            $usage = $task->resourceUsages()->create([
                'resource_id' => (int) $data['resource_id'],
                'recorded_by' => $actor->id,
                'quantity_used' => (int) $data['quantity_used'],
                'notes' => Arr::get($data, 'notes'),
            ]);

            $this->resourceTrackingService->consume(
                $task->project,
                (int) $data['resource_id'],
                (int) $data['quantity_used'],
            );

            $this->activityLogService->log($actor, 'task.resource_usage_recorded', $task, 'Resource usage recorded.', [
                'resource_id' => $data['resource_id'],
                'quantity' => $data['quantity_used'],
            ]);

            return $usage->load('resource');
        });
    }
}
