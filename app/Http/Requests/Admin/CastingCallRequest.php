<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CastingCallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'city_id' => ['required', 'exists:cities,id'],
            'age_range' => ['required', 'string', 'max:60'],
            'gender_requirement' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'audition_deadline' => ['required', 'date'],
            'status' => ['required', 'in:open,closed'],
            'banner_image' => ['nullable', 'image', 'max:5120'],
            'banner_image_url' => ['nullable', 'url', 'max:500'],
        ];
    }
}
