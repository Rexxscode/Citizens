<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectResource;
use App\Models\ResourceItem;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ResourceTrackingService
{
    public function allocate(Project $project, int $resourceId, int $quantity, ?string $notes = null): ProjectResource
    {
        if ($quantity < 0) {
            throw new InvalidArgumentException('Allocated quantity must be zero or positive.');
        }

        return DB::transaction(function () use ($project, $resourceId, $quantity, $notes): ProjectResource {
            /** @var ResourceItem $resource */
            $resource = ResourceItem::query()->findOrFail($resourceId);

            $allocation = ProjectResource::query()->firstOrCreate(
                [
                    'project_id' => $project->id,
                    'resource_id' => $resource->id,
                ],
                [
                    'allocated_quantity' => 0,
                    'used_quantity' => 0,
                ],
            );

            $allocation->allocated_quantity += $quantity;
            $allocation->notes = $notes ?: $allocation->notes;
            $allocation->save();

            $resource->reserved_stock += $quantity;
            $resource->save();

            return $allocation->fresh();
        });
    }

    public function consume(Project $project, int $resourceId, int $quantity): ProjectResource
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Used quantity must be above zero.');
        }

        return DB::transaction(function () use ($project, $resourceId, $quantity): ProjectResource {
            /** @var ProjectResource $allocation */
            $allocation = ProjectResource::query()
                ->where('project_id', $project->id)
                ->where('resource_id', $resourceId)
                ->firstOrFail();

            if (($allocation->allocated_quantity - $allocation->used_quantity) < $quantity) {
                throw new InvalidArgumentException('Resource allocation is insufficient for this operation.');
            }

            /** @var ResourceItem $resource */
            $resource = ResourceItem::query()->findOrFail($resourceId);

            $allocation->used_quantity += $quantity;
            $allocation->save();

            $resource->reserved_stock = max(0, $resource->reserved_stock - $quantity);
            $resource->global_stock = max(0, $resource->global_stock - $quantity);
            $resource->save();

            return $allocation->fresh();
        });
    }
}
