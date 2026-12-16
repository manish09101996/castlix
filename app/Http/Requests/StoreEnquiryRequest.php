<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'enquiry_type' => ['required', 'in:general,talent_booking,shortlist_booking,portfolio_shoot'],
            'talent_profile_id' => ['nullable', 'integer', 'exists:talent_profiles,id'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ];
    }
}
