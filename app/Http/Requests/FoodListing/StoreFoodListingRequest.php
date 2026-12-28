<?php

namespace App\Http\Requests\FoodListing;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoodListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isDonor() && $this->user()->is_verified;
    }

    public function rules(): array
    {
        return [
            // Core Info
            'title' => ['required', 'string', 'min:3', 'max:200'],
            'category_id' => ['required', 'integer', 'exists:food_categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            
            // Quantities & Metrics
            'quantity' => ['required', 'numeric', 'min:0.1', 'max:99999.99'],
            'unit' => ['required', 'string', 'max:50'],
            'estimated_servings' => ['required', 'integer', 'min:1', 'max:10000'],
            'weight_kg' => ['nullable', 'numeric', 'min:0.01', 'max:10000'],

            // Dates & Times
            'prepared_at' => ['nullable', 'date'],
            'pickup_start_time' => ['required', 'date'],
            'pickup_end_time' => ['required', 'date', 'after:pickup_start_time'],
            'expiry_date' => ['required', 'date', 'after:pickup_start_time'],

            // Pickup Location (Leaflet coordinates)
            'pickup_address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'pickup_instructions' => ['nullable', 'string', 'max:1000'],

            // Food Safety Checklist (Feature 13)
            'storage_condition' => ['required', 'in:room_temperature,refrigerated,frozen,heated'],
            'packaging_status' => ['required', 'in:sealed,boxed,wrapped,individual_containers'],
            'safety_checklist_agreed' => ['accepted'],
            'safety_notes' => ['nullable', 'string', 'max:1000'],

            // Dietary Tags (Many-to-Many)
            'dietary_tags' => ['nullable', 'array'],
            'dietary_tags.*' => ['integer', 'exists:dietary_tags,id'],

            // Product Photos
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please provide a clear title for the food donation.',
            'category_id.required' => 'Please select a food category.',
            'category_id.exists' => 'The selected food category is invalid.',
            'quantity.required' => 'Please specify the available quantity.',
            'estimated_servings.required' => 'Please provide an estimated number of servings.',
            'pickup_end_time.after' => 'The pickup end time must be after the start time.',
            'expiry_date.after' => 'The expiry date must be later than the pickup start time.',
            'latitude.required' => 'Please pick a location on the interactive map.',
            'longitude.required' => 'Please pick a location on the interactive map.',
            'safety_checklist_agreed.accepted' => 'You must agree to the food safety declaration before publishing.',
            'photos.max' => 'You can upload a maximum of 5 photos per listing.',
            'photos.*.uploaded' => 'One of the selected photos failed to upload (it may exceed the server upload size limit). Please upload a JPG, PNG, or WEBP image under 5 MB.',
            'photos.*.max' => 'Each image must not exceed 5 MB in file size.',
            'photos.*.image' => 'Uploaded files must be valid images (JPG, PNG, or WEBP).',
        ];
    }
}
