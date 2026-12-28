<?php

namespace App\Http\Requests\FoodListing;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFoodListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $listing = $this->route('listing');

        return $this->user() 
            && $this->user()->isDonor() 
            && $listing 
            && $listing->donor_id === $this->user()->id
            && $listing->status === 'available';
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

            // Dietary Tags
            'dietary_tags' => ['nullable', 'array'],
            'dietary_tags.*' => ['integer', 'exists:dietary_tags,id'],

            // Photos
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'deleted_photos' => ['nullable', 'array'],
            'deleted_photos.*' => ['integer', 'exists:food_listing_images,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'photos.max' => 'You can upload a maximum of 5 photos per listing.',
            'photos.*.uploaded' => 'One of the selected photos failed to upload (it may exceed the server upload size limit). Please upload a JPG, PNG, or WEBP image under 5 MB.',
            'photos.*.max' => 'Each image must not exceed 5 MB in file size.',
            'photos.*.image' => 'Uploaded files must be valid images (JPG, PNG, or WEBP).',
        ];
    }
}
