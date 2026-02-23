// app/Models/TaskLog.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TaskLog extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'status_from',
        'status_to',
        'log_type',
        'description',
        'hours_spent',
        'materials_used',
        'screenshot_url',
        'coordinates',
    ];

    protected $casts = [
        'materials_used' => 'array',
        'coordinates' => 'array',
        'hours_spent' => 'decimal:2',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
}
