<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:30'],
            'role' => ['required', 'in:talent,casting_director'],
            'company_name' => ['nullable', 'required_if:role,casting_director', 'string', 'max:150'],
            'category' => ['nullable', 'required_if:role,talent', 'in:male_actor,female_actor,male_model,female_model,child_artist'],
            'city_id' => ['nullable', 'required_if:role,talent', 'exists:cities,id'],
            'age' => ['nullable', 'required_if:role,talent', 'integer', 'min:1', 'max:95'],
            'gender' => ['nullable', 'required_if:role,talent', 'in:male,female,other'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
