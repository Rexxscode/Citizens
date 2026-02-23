<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'seed' => 'nullable|string|max:100',
            'minecraft_version' => 'nullable|string|max:20',
            'mode' => 'required|in:survival,creative',
            'status' => 'required|in:active,archived,maintenance',
            'world_size' => 'nullable|integer|min:100|max:10000',
            'owner_id' => 'required|exists:users,id',
            'banner_url' => 'nullable|url|max:500',
            'settings' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kota wajib diisi',
            'mode.required' => 'Mode permainan wajib dipilih',
            'owner_id.required' => 'Pemilik kota wajib dipilih',
        ];
    }
}
