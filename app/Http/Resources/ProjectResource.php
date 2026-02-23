<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'server_name' => $this->server_name,
            'coordinates' => [
                'x' => $this->world_x,
                'y' => $this->world_y,
                'z' => $this->world_z,
            ],
            'status' => $this->status,
            'progress_percentage' => $this->progress_percentage,
            'difficulty_level' => $this->difficulty_level,
            'difficulty_rating' => $this->difficulty_rating,
            'risk_indicator' => $this->risk_indicator,
            'infrastructure_tier' => $this->infrastructure_tier,
            'estimated_completion' => $this->estimated_completion?->toDateString(),
            'manager' => $this->whenLoaded('manager', fn () => [
                'id' => $this->manager?->id,
                'name' => $this->manager?->name,
                'minecraft_username' => $this->manager?->minecraft_username,
            ]),
            'workers' => $this->whenLoaded('workers', fn () => $this->workers->map(fn ($worker) => [
                'id' => $worker->id,
                'name' => $worker->name,
                'minecraft_username' => $worker->minecraft_username,
            ])),
            'resources' => $this->whenLoaded('projectResources', fn () => $this->projectResources->map(fn ($allocation) => [
                'resource_id' => $allocation->resource_id,
                'resource_name' => $allocation->resource?->name,
                'allocated' => $allocation->allocated_quantity,
                'used' => $allocation->used_quantity,
                'remaining' => $allocation->remaining_quantity,
            ])),
            'tasks' => TaskResource::collection($this->whenLoaded('tasks')),
            'infrastructures' => $this->whenLoaded('infrastructures'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
