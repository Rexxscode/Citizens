<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskResourceUsageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'project_manager', 'worker']) ?? false;
    }

    public function rules(): array
    {
        return [
            'resource_id' => ['required', 'exists:resources,id'],
            'quantity_used' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
