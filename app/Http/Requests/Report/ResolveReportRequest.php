<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class ResolveReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:under_review,resolved,dismissed'],
            'resolution_notes' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'resolution_notes.required' => 'Please document your investigation or resolution notes.',
            'resolution_notes.min' => 'Resolution notes must be at least 5 characters.',
        ];
    }
}
