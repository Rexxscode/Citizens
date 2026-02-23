<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->user()?->hasRole('admin')) {
            return true;
        }

        return $this->user()?->hasRole('project_manager') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'server_name' => ['required', 'string', 'max:255'],
            'world_x' => ['nullable', 'integer', 'between:-30000000,30000000'],
            'world_y' => ['nullable', 'integer', 'between:-64,320'],
            'world_z' => ['nullable', 'integer', 'between:-30000000,30000000'],
            'estimated_completion' => ['nullable', 'date'],
            'status' => ['required', 'in:planning,in_progress,completed,delayed'],
            'difficulty_level' => ['required', 'integer', 'between:1,5'],
            'risk_indicator' => ['required', 'in:low,medium,high,critical'],
            'infrastructure_tier' => ['required', 'in:basic,advanced,legendary'],
            'difficulty_rating' => ['required', 'integer', 'between:1,5'],
            'resource_requirements' => ['nullable', 'array'],
            'resource_requirements.*.resource_id' => ['required_with:resource_requirements', 'exists:resources,id'],
            'resource_requirements.*.estimated_quantity' => ['required_with:resource_requirements', 'integer', 'min:0'],
            'approval_status' => ['sometimes', 'in:pending,approved,rejected'],
            'progress_percentage' => ['sometimes', 'integer', 'between:0,100'],
            'worker_ids' => ['nullable', 'array'],
            'worker_ids.*' => ['exists:users,id'],
        ];
    }
}
