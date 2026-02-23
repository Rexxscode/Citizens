<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'manager_id',
        'approved_by',
        'server_name',
        'world_x',
        'world_y',
        'world_z',
        'estimated_completion',
        'status',
        'difficulty_level',
        'risk_indicator',
        'resource_requirements',
        'progress_percentage',
        'approval_status',
        'approved_at',
        'started_at',
        'completed_at',
        'infrastructure_tier',
        'difficulty_rating',
    ];

    protected function casts(): array
    {
        return [
            'estimated_completion' => 'date',
            'resource_requirements' => 'array',
            'approved_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['assignment_role', 'joined_at'])
            ->withTimestamps();
    }

    public function workers(): BelongsToMany
    {
        return $this->members()->wherePivot('assignment_role', 'worker');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function infrastructures(): HasMany
    {
        return $this->hasMany(Infrastructure::class);
    }

    public function projectResources(): HasMany
    {
        return $this->hasMany(ProjectResource::class);
    }

    public function resources(): BelongsToMany
    {
        return $this->belongsToMany(ResourceItem::class, 'project_resources', 'project_id', 'resource_id')
            ->withPivot(['allocated_quantity', 'used_quantity', 'notes'])
            ->withTimestamps();
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->hasRole('admin')) {
            return $query;
        }

        if ($user->hasRole('project_manager')) {
            return $query->where('manager_id', $user->id);
        }

        return $query->whereHas('workers', fn (Builder $builder) => $builder->where('users.id', $user->id));
    }

    public function refreshProgress(): void
    {
        $taskCount = $this->tasks()->count();
        $progress = $taskCount > 0
            ? (int) round($this->tasks()->avg('progress_percentage'))
            : 0;

        $status = $this->status;

        if ($progress >= 100) {
            $status = 'completed';
        } elseif ($progress > 0 && $status === 'planning') {
            $status = 'in_progress';
        }

        $this->forceFill([
            'progress_percentage' => $progress,
            'status' => $status,
            'completed_at' => $progress >= 100 ? now() : null,
        ])->save();
    }
}
