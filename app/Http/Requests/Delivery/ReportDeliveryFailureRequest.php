<?php

namespace App\Http\Requests\Delivery;

use Illuminate\Foundation\Http\FormRequest;

class ReportDeliveryFailureRequest extends FormRequest
{
    public function authorize(): bool
    {
        $delivery = $this->route('delivery');
        $user = $this->user();

        if (!$user || !$delivery) {
            return false;
        }

        return $user->isAdmin()
            || $delivery->volunteer_id === $user->id
            || ($user->isNgo() && $delivery->claim?->ngo_id === $user->id);
    }

    public function rules(): array
    {
        return [
            'failure_type' => ['required', 'in:recoverable,terminal'],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Please explain why the delivery could not be completed.',
            'reason.min' => 'The reason must be at least 5 characters.',
        ];
    }
}
