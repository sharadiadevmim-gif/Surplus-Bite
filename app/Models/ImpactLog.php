<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpactLog extends Model
{
    protected $fillable = [
        'food_listing_id',
        'delivery_id',
        'donor_id',
        'ngo_id',
        'weight_kg',
        'estimated_meals',
        'co2_saved_kg',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'co2_saved_kg' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(FoodListing::class, 'food_listing_id');
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class, 'delivery_id');
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function ngo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ngo_id');
    }
}
