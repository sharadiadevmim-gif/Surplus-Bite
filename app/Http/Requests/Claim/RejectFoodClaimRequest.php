<?php

namespace App\Http\Requests\Claim;

use Illuminate\Foundation\Http\FormRequest;

class RejectFoodClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        $claim = $this->route('claim');

        return $this->user()
            && $this->user()->isDonor()
            && $claim
            && $claim->listing
            && $claim->listing->donor_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rejection_reason.required' => 'Please provide a brief reason for rejecting this claim request.',
            'rejection_reason.min' => 'The rejection reason must be at least 5 characters.',
        ];
    }
}
