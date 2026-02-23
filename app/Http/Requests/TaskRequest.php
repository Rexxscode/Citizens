<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'project_manager']) ?? false;
    }

    public function rules(): array
    {
        return [
            'project_id' => ['required', 'exists:projects,id'],
            'infrastructure_id' => ['nullable', 'exists:infrastructures,id'],
            'assigned_worker_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:backlog,in_progress,review,completed,blocked'],
            'deadline' => ['nullable', 'date'],
            'progress_percentage' => ['required', 'integer', 'between:0,100'],
            'estimated_hours' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'actual_hours' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'blueprint_path' => ['nullable', 'string', 'max:2048'],
            'screenshot_path' => ['nullable', 'string', 'max:2048'],
            'resource_usage' => ['nullable', 'array'],
        ];
    }
}
