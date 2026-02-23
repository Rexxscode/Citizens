<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(
        ?User $actor,
        string $action,
        Model|string|null $subject = null,
        ?string $description = null,
        array $properties = [],
        ?Request $request = null,
    ): ActivityLog {
        $subjectType = $subject instanceof Model ? $subject->getMorphClass() : (is_string($subject) ? $subject : null);
        $subjectId = $subject instanceof Model ? $subject->getKey() : null;

        return ActivityLog::query()->create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'description' => $description,
            'properties' => $properties,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
