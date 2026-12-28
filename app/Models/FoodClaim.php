<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FoodClaim extends Model
{
    protected $fillable = [
        'food_listing_id',
        'ngo_id',
        'status',
        'request_notes',
        'rejection_reason',
        'decision_at',
    ];

    protected function casts(): array
    {
        return [
            'decision_at' => 'datetime',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(FoodListing::class, 'food_listing_id');
    }

    public function ngo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ngo_id');
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class, 'food_claim_id');
    }
}
