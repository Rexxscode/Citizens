<?php

namespace App\Events;

use App\Models\Task;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskProgressUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public Task $task)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('projects.'.$this->task->project_id),
            new PrivateChannel('users.'.$this->task->assigned_worker_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'task.progress.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'task_id' => $this->task->id,
            'project_id' => $this->task->project_id,
            'status' => $this->task->status,
            'progress_percentage' => $this->task->progress_percentage,
            'updated_at' => $this->task->updated_at?->toIso8601String(),
        ];
    }
}
