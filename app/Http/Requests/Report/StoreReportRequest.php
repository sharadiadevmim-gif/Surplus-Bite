<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'food_listing_id' => ['nullable', 'integer', 'exists:food_listings,id'],
            'delivery_id' => ['nullable', 'integer', 'exists:deliveries,id'],
            'reported_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'report_type' => [
                'required',
                'in:safety_violation,no_show,damaged_food,inaccurate_listing,unprofessional_behavior,other',
            ],
            'description' => ['required', 'string', 'min:15', 'max:2000'],
            'evidence_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'report_type.required' => 'Please select the type of safety violation or incident.',
            'description.required' => 'Please provide a detailed description of the issue.',
            'description.min' => 'Description must be at least 15 characters long.',
            'evidence_photo.image' => 'Evidence must be a valid image (JPG, PNG, or WEBP).',
            'evidence_photo.max' => 'Evidence photo must not exceed 5 MB.',
        ];
    }
}
