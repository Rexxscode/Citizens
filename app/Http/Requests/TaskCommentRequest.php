<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'project_manager', 'worker']) ?? false;
    }

    public function rules(): array
    {
        return [
            'comment' => ['required', 'string', 'min:2'],
            'screenshot_path' => ['nullable', 'string', 'max:2048'],
            'attachments' => ['nullable', 'array'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,txt', 'max:10240'],
        ];
    }
}
