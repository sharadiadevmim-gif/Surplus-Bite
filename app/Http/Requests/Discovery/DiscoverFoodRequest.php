<?php

namespace App\Http\Requests\Discovery;

use Illuminate\Foundation\Http\FormRequest;

class DiscoverFoodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'integer', 'exists:food_categories,id'],
            'city' => ['nullable', 'string', 'max:100'],
            'storage_condition' => ['nullable', 'in:room_temperature,refrigerated,frozen,heated'],
            'dietary_tags' => ['nullable', 'array'],
            'dietary_tags.*' => ['integer', 'exists:dietary_tags,id'],
            'min_servings' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'expiring_within' => ['nullable', 'in:2,6,12,24,48'],
            'availability' => ['nullable', 'in:all,available,expired'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'numeric', 'min:1', 'max:500'],
            'sort' => ['nullable', 'in:newest,expiring_soon,nearest,largest'],
        ];
    }

    /**
     * Normalized filter array with defaults.
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        $validated = $this->validated();

        $hasCoords = isset($validated['lat'], $validated['lng'])
            && $validated['lat'] !== ''
            && $validated['lng'] !== '';

        return [
            'q' => isset($validated['q']) ? trim((string) $validated['q']) : null,
            'category_id' => !empty($validated['category_id']) ? (int) $validated['category_id'] : null,
            'city' => !empty($validated['city']) ? trim((string) $validated['city']) : null,
            'storage_condition' => $validated['storage_condition'] ?? null,
            'dietary_tags' => array_map('intval', $validated['dietary_tags'] ?? []),
            'min_servings' => !empty($validated['min_servings']) ? (int) $validated['min_servings'] : null,
            'expiring_within' => !empty($validated['expiring_within']) ? (int) $validated['expiring_within'] : null,
            'availability' => $validated['availability'] ?? 'all',
            'lat' => $hasCoords ? (float) $validated['lat'] : null,
            'lng' => $hasCoords ? (float) $validated['lng'] : null,
            'radius' => !empty($validated['radius']) ? (float) $validated['radius'] : 25.0,
            'sort' => $validated['sort'] ?? ($hasCoords ? 'nearest' : 'expiring_soon'),
        ];
    }
}
