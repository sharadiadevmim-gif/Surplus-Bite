<?php

namespace App\Http\Requests\Auth;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role_slug' => ['required', 'string', Rule::in([Role::DONOR, Role::NGO, Role::VOLUNTEER])],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'password' => ['required', 'confirmed', 'min:6'],

            // Conditional validation for Donor and NGO verification credentials
            'organization_name' => ['required_if:role_slug,donor,ngo', 'nullable', 'string', 'max:200'],
            'registration_number' => ['required_if:role_slug,donor,ngo', 'nullable', 'string', 'max:100'],
            'document_type' => ['required_if:role_slug,donor,ngo', 'nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'role_slug.required' => 'Please select whether you are a Food Donor, NGO, or Volunteer.',
            'organization_name.required_if' => 'Organization name is required for donors and charities.',
            'registration_number.required_if' => 'A valid license or registration number is required.',
            'password.confirmed' => 'The password confirmation does not match. Please make sure both password fields are identical.',
            'password.min' => 'The password must be at least 6 characters.',
        ];
    }
}
