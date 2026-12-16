<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTalentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTalent() ?? false;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'gender' => ['required', 'in:male,female,other'],
            'category' => ['required', 'in:male_actor,female_actor,male_model,female_model,child_artist'],
            'age' => ['required', 'integer', 'min:1', 'max:95'],
            'city_id' => ['required', 'exists:cities,id'],
            'height' => ['nullable', 'string', 'max:50'],
            'languages' => ['nullable', 'string', 'max:500'],
            'skills' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'showreel_url' => ['nullable', 'url', 'max:255'],
            'cover_photo' => ['nullable', 'image', 'max:5120'],
            'gallery_photos.*' => ['nullable', 'image', 'max:5120'],
        ];
    }
}
