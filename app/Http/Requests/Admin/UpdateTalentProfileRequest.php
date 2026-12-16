<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTalentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'exists:users,id'],
            'full_name' => ['required', 'string', 'max:150'],
            'gender' => ['required', 'in:male,female,other'],
            'category' => ['required', 'in:male_actor,female_actor,male_model,female_model,child_artist'],
            'age' => ['required', 'integer', 'min:1', 'max:95'],
            'city_id' => ['required', 'exists:cities,id'],
            'height' => ['nullable', 'string', 'max:50'],
            'languages' => ['nullable', 'string', 'max:500'],
            'skills' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string', 'max:4000'],
            'showreel_url' => ['nullable', 'url', 'max:255'],
            'cover_photo' => ['nullable', 'image', 'max:5120'],
            'cover_photo_url' => ['nullable', 'url', 'max:500'],
            'gallery_photos.*' => ['nullable', 'image', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ];
    }
}
