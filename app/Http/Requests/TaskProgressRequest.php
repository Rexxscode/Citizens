<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'project_manager', 'worker']) ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:backlog,in_progress,review,completed,blocked'],
            'progress_percentage' => ['required', 'integer', 'between:0,100'],
            'actual_hours' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'screenshot_path' => ['nullable', 'string', 'max:2048'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'report_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt', 'max:10240'],
        ];
    }
}
