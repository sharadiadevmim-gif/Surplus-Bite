<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Delivery extends Model
{
    protected $fillable = [
        'food_claim_id',
        'food_listing_id',
        'volunteer_id',
        'assigned_by',
        'status',
        'pickup_address',
        'dropoff_address',
        'dropoff_latitude',
        'dropoff_longitude',
        'pickup_qr_token',
        'pickup_verified_at',
        'pickup_verified_by',
        'delivery_qr_token',
        'delivery_verified_at',
        'delivery_verified_by',
        'proof_photo',
        'delivery_notes',
        'assigned_at',
        'picked_up_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'dropoff_latitude' => 'decimal:7',
            'dropoff_longitude' => 'decimal:7',
            'pickup_verified_at' => 'datetime',
            'delivery_verified_at' => 'datetime',
            'assigned_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($delivery) {
            if (empty($delivery->pickup_qr_token)) {
                $delivery->pickup_qr_token = 'PU-' . Str::random(40);
            }
            if (empty($delivery->delivery_qr_token)) {
                $delivery->delivery_qr_token = 'DO-' . Str::random(40);
            }
        });
    }

    public function claim(): BelongsTo
    {
        return $this->belongsTo(FoodClaim::class, 'food_claim_id');
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(FoodListing::class, 'food_listing_id');
    }

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'volunteer_id');
    }

    public function assignedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function pickupVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pickup_verified_by');
    }

    public function deliveryVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivery_verified_by');
    }

    public function impactLog(): HasOne
    {
        return $this->hasOne(ImpactLog::class, 'delivery_id');
    }
}
