<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class FoodListing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'donor_id',
        'category_id',
        'title',
        'description',
        'quantity',
        'unit',
        'estimated_servings',
        'weight_kg',
        'prepared_at',
        'expiry_date',
        'pickup_start_time',
        'pickup_end_time',
        'pickup_address',
        'city',
        'latitude',
        'longitude',
        'pickup_instructions',
        'storage_condition',
        'packaging_status',
        'safety_checklist_agreed',
        'safety_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'safety_checklist_agreed' => 'boolean',
            'quantity' => 'decimal:2',
            'weight_kg' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'prepared_at' => 'datetime',
            'expiry_date' => 'datetime',
            'pickup_start_time' => 'datetime',
            'pickup_end_time' => 'datetime',
        ];
    }

    // Relationships
    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FoodCategory::class, 'category_id');
    }

    public function dietaryTags(): BelongsToMany
    {
        return $this->belongsToMany(DietaryTag::class, 'food_listing_dietary_tag');
    }

    public function images(): HasMany
    {
        return $this->hasMany(FoodListingImage::class, 'food_listing_id');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(FoodListingImage::class, 'food_listing_id')->where('is_primary', true);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(FoodClaim::class);
    }

    public function approvedClaim(): HasOne
    {
        return $this->hasOne(FoodClaim::class)->where('status', 'accepted');
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    // Expiry / Availability Helpers (Feature 4)
    public function isExpired(): bool
    {
        return $this->status === 'expired'
            || ($this->status === 'available' && $this->expiry_date !== null && $this->expiry_date->lte(now()));
    }

    public function isClaimable(): bool
    {
        return $this->status === 'available'
            && $this->expiry_date !== null
            && $this->expiry_date->gt(now());
    }

    public function isUnavailable(): bool
    {
        return !$this->isClaimable();
    }

    public function displayStatus(): string
    {
        if ($this->isExpired()) {
            return 'expired';
        }

        return $this->status;
    }

    // Scopes for Feature 4 (Scheduler Auto-Expiry) & Feature 5 (Search)
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'available')
                     ->where('expiry_date', '>', now());
    }

    /**
     * Listings visible in public discovery: active available PLUS expired/unavailable items
     * waiting for an administrator to remove them.
     */
    public function scopeDiscoverable(Builder $query): Builder
    {
        return $query->whereIn('status', ['available', 'expired']);
    }

    public function scopeExpiredOrOverdue(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('status', 'expired')
              ->orWhere(function (Builder $sub) {
                  $sub->where('status', 'available')
                      ->where('expiry_date', '<=', now());
              });
        });
    }

    public function scopeExpiredPendingUpdate(Builder $query): Builder
    {
        return $query->where('status', 'available')
                     ->where('expiry_date', '<=', now());
    }

    /**
     * Proximity Search:
     * 1. Uses B-tree index on (latitude, longitude) with a bounding-box prefilter (BETWEEN)
     * 2. Computes exact distance (km) via clamped Haversine formula compatible with MySQL strict mode & paginate().
     */
    public function scopeNearby(Builder $query, float $latitude, float $longitude, float $radiusKm = 10): Builder
    {
        // Clamp latitude cosine to avoid division by zero near poles
        $cosLat = max(0.0001, abs(cos(deg2rad($latitude))));
        // ~1 deg latitude ≈ 111 km
        $latDelta = $radiusKm / 111.0;
        // ~1 deg longitude ≈ 111 km * cos(lat)
        $lngDelta = $radiusKm / (111.0 * $cosLat);

        $minLat = max(-90.0, $latitude - $latDelta);
        $maxLat = min(90.0, $latitude + $latDelta);
        $minLng = max(-180.0, $longitude - $lngDelta);
        $maxLng = min(180.0, $longitude + $lngDelta);

        $haversine = "(6371 * ACOS(LEAST(1.0, GREATEST(-1.0, COS(RADIANS(?)) * COS(RADIANS(latitude)) * COS(RADIANS(longitude) - RADIANS(?)) + SIN(RADIANS(?)) * SIN(RADIANS(latitude))))))";

        return $query->whereBetween('latitude', [$minLat, $maxLat])
                     ->whereBetween('longitude', [$minLng, $maxLng])
                     ->selectRaw("food_listings.*, {$haversine} AS distance", [$latitude, $longitude, $latitude])
                     ->whereRaw("{$haversine} <= ?", [$latitude, $longitude, $latitude, $radiusKm]);
    }
}
