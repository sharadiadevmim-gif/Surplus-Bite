<?php

namespace App\Http\Requests\Delivery;

use Illuminate\Foundation\Http\FormRequest;

class VerifyQrTokenRequest extends FormRequest
{
    public function authorize(): bool
    {
        $delivery = $this->route('delivery');
        $user = $this->user();

        if (!$user || !$delivery) {
            return false;
        }

        return $user->isAdmin() || $delivery->volunteer_id === $user->id;
    }

    public function rules(): array
    {
        return [
            'qr_token' => ['required', 'string', 'min:6', 'max:100'],
            'proof_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'qr_token.required' => 'Please scan a QR code or paste the verification token.',
            'proof_photo.image' => 'The proof photo must be a valid image (JPG, PNG, or WEBP).',
            'proof_photo.max' => 'The proof photo must not exceed 5 MB.',
        ];
    }
}
