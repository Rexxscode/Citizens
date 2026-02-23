<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Task extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'infrastructure_id',
        'created_by',
        'assigned_worker_id',
        'title',
        'description',
        'priority',
        'status',
        'deadline',
        'progress_percentage',
        'estimated_hours',
        'actual_hours',
        'blueprint_path',
        'screenshot_path',
        'report_file_path',
        'resource_usage',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'resource_usage' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    protected $appends = [
        'screenshot_url',
        'report_file_url',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function infrastructure(): BelongsTo
    {
        return $this->belongsTo(Infrastructure::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedWorker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_worker_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class);
    }

    public function resourceUsages(): HasMany
    {
        return $this->hasMany(TaskResourceUsage::class);
    }

    public function scopeForManager(Builder $query, User $user): Builder
    {
        return $query->whereHas('project', fn (Builder $projectQuery) => $projectQuery->where('manager_id', $user->id));
    }

    public function scopeForWorker(Builder $query, User $user): Builder
    {
        return $query->where('assigned_worker_id', $user->id);
    }

    protected static function booted(): void
    {
        static::saved(function (Task $task): void {
            $task->project?->refreshProgress();
        });

        static::deleted(function (Task $task): void {
            $task->project?->refreshProgress();
        });
    }

    public function getScreenshotUrlAttribute(): ?string
    {
        if (!$this->screenshot_path) {
            return null;
        }

        return Storage::disk('public')->url($this->screenshot_path);
    }

    public function getReportFileUrlAttribute(): ?string
    {
        if (!$this->report_file_path) {
            return null;
        }

        return Storage::disk('public')->url($this->report_file_path);
    }
}
