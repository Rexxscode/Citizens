<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectResource extends Model
{
    protected $fillable = [
        'project_id',
        'resource_id',
        'allocated_quantity',
        'used_quantity',
        'notes',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(ResourceItem::class, 'resource_id');
    }

    public function getRemainingQuantityAttribute(): int
    {
        return (int) max(0, $this->allocated_quantity - $this->used_quantity);
    }
}
