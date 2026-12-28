<?php

namespace App\Http\Requests\Claim;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoodClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isNgo() && $this->user()->is_verified;
    }

    public function rules(): array
    {
        return [
            'request_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'request_notes.max' => 'Your pickup note cannot exceed 1,000 characters.',
        ];
    }
}
