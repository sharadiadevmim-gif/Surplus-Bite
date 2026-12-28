<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'address',
        'city',
        'latitude',
        'longitude',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    // Dynamic verified status derived solely from user_verifications (Single Source of Truth)
    public function getIsVerifiedAttribute(): bool
    {
        // Admins and volunteers do not require verification documents
        if ($this->isAdmin() || $this->isVolunteer()) {
            return true;
        }

        return $this->verification?->status === 'approved';
    }

    // Role helpers
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin(): bool
    {
        return $this->role?->slug === Role::ADMIN;
    }

    public function isDonor(): bool
    {
        return $this->role?->slug === Role::DONOR;
    }

    public function isNgo(): bool
    {
        return $this->role?->slug === Role::NGO;
    }

    public function isVolunteer(): bool
    {
        return $this->role?->slug === Role::VOLUNTEER;
    }

    // Feature 2: Verification
    public function verification(): HasOne
    {
        return $this->hasOne(UserVerification::class);
    }

    // Feature 3: Food Listings (for donors)
    public function foodListings(): HasMany
    {
        return $this->hasMany(FoodListing::class, 'donor_id');
    }

    // Feature 7: Food Claims (for NGOs)
    public function foodClaims(): HasMany
    {
        return $this->hasMany(FoodClaim::class, 'ngo_id');
    }

    // Feature 9 & 10: Deliveries (for Volunteers)
    public function volunteerDeliveries(): HasMany
    {
        return $this->hasMany(Delivery::class, 'volunteer_id');
    }

    // Feature 14: Impact logs
    public function donorImpacts(): HasMany
    {
        return $this->hasMany(ImpactLog::class, 'donor_id');
    }

    public function ngoImpacts(): HasMany
    {
        return $this->hasMany(ImpactLog::class, 'ngo_id');
    }
}
