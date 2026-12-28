<?php

namespace App\Http\Requests\Delivery;

use Illuminate\Foundation\Http\FormRequest;

class AssignVolunteerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $delivery = $this->route('delivery');
        $user = $this->user();

        if (!$user || !$delivery) {
            return false;
        }

        return $user->isAdmin() || ($user->isNgo() && $delivery->claim?->ngo_id === $user->id);
    }

    public function rules(): array
    {
        return [
            'volunteer_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'volunteer_id.required' => 'Please select a volunteer to assign.',
            'volunteer_id.exists' => 'The selected volunteer account does not exist.',
        ];
    }
}
