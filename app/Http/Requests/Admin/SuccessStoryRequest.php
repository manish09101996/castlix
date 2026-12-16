<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SuccessStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'client_brand' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'cover_image_url' => ['nullable', 'url', 'max:500'],
            'description' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
