<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => $this->status,
            'progress_percentage' => $this->progress_percentage,
            'deadline' => $this->deadline?->toIso8601String(),
            'actual_hours' => $this->actual_hours,
            'estimated_hours' => $this->estimated_hours,
            'blueprint_path' => $this->blueprint_path,
            'screenshot_path' => $this->screenshot_path,
            'screenshot_url' => $this->screenshot_url,
            'report_file_path' => $this->report_file_path,
            'report_file_url' => $this->report_file_url,
            'project' => $this->whenLoaded('project', fn () => [
                'id' => $this->project?->id,
                'name' => $this->project?->name,
                'status' => $this->project?->status,
                'server_name' => $this->project?->server_name,
            ]),
            'assigned_worker' => $this->whenLoaded('assignedWorker', fn () => [
                'id' => $this->assignedWorker?->id,
                'name' => $this->assignedWorker?->name,
                'minecraft_username' => $this->assignedWorker?->minecraft_username,
            ]),
            'comments' => $this->whenLoaded('comments', fn () => $this->comments->map(fn ($comment) => [
                'id' => $comment->id,
                'comment' => $comment->comment,
                'by' => $comment->user?->name,
                'screenshot_url' => $comment->screenshot_url,
                'attachment_urls' => $comment->attachment_urls,
                'created_at' => $comment->created_at?->toIso8601String(),
            ])),
            'resource_usage' => $this->whenLoaded('resourceUsages', fn () => $this->resourceUsages->map(fn ($usage) => [
                'resource_id' => $usage->resource_id,
                'resource_name' => $usage->resource?->name,
                'quantity_used' => $usage->quantity_used,
                'notes' => $usage->notes,
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
