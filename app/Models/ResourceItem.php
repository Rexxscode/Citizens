<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResourceItem extends Model
{
    use SoftDeletes;

    protected $table = 'resources';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'rarity',
        'unit',
        'is_custom',
        'global_stock',
        'reserved_stock',
        'threshold',
    ];

    protected function casts(): array
    {
        return [
            'is_custom' => 'boolean',
        ];
    }

    public function projectAllocations(): HasMany
    {
        return $this->hasMany(ProjectResource::class, 'resource_id');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_resources', 'resource_id', 'project_id')
            ->withPivot(['allocated_quantity', 'used_quantity', 'notes'])
            ->withTimestamps();
    }

    public function taskUsages(): HasMany
    {
        return $this->hasMany(TaskResourceUsage::class, 'resource_id');
    }

    public function getAvailableStockAttribute(): int
    {
        return (int) max(0, $this->global_stock - $this->reserved_stock);
    }
}
