<?php

namespace App\Services;

use App\Models\DietaryTag;
use App\Models\FoodCategory;
use App\Models\FoodListing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class FoodDiscoveryService
{
    /**
     * Build the filtered Eloquent query for food listings.
     * By default ('availability' => 'all'), shows active available items FIRST
     * and expired/unavailable items clearly marked AFTER them until removed by an admin.
     *
     * @param array<string, mixed> $filters
     */
    public function buildQuery(array $filters): Builder
    {
        $availability = $filters['availability'] ?? 'all';

        $query = match ($availability) {
            'available' => FoodListing::available(),
            'expired' => FoodListing::expiredOrOverdue(),
            default => FoodListing::discoverable(),
        };

        $query->with(['category', 'dietaryTags', 'primaryImage', 'images', 'donor']);

        // Keyword Search (title, description, address, city, or donor name)
        if (!empty($filters['q'])) {
            $term = $filters['q'];
            $query->where(function (Builder $q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhere('pickup_address', 'like', "%{$term}%")
                  ->orWhere('city', 'like', "%{$term}%")
                  ->orWhereHas('donor', function (Builder $dq) use ($term) {
                      $dq->where('name', 'like', "%{$term}%");
                  });
            });
        }

        // Category Filter
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // City Filter
        if (!empty($filters['city'])) {
            $query->where('city', $filters['city']);
        }

        // Storage Condition Filter (Feature 13 metadata)
        if (!empty($filters['storage_condition'])) {
            $query->where('storage_condition', $filters['storage_condition']);
        }

        // Minimum Estimated Servings
        if (!empty($filters['min_servings'])) {
            $query->where('estimated_servings', '>=', (int) $filters['min_servings']);
        }

        // Expiring Within X Hours
        if (!empty($filters['expiring_within'])) {
            $query->where('expiry_date', '<=', now()->addHours((int) $filters['expiring_within']));
        }

        // Dietary Tags Filter (listing must match ALL selected tags)
        if (!empty($filters['dietary_tags'])) {
            foreach ($filters['dietary_tags'] as $tagId) {
                $query->whereHas('dietaryTags', function (Builder $tq) use ($tagId) {
                    $tq->where('dietary_tags.id', $tagId);
                });
            }
        }

        // Proximity Filter (Haversine distance in km)
        $hasCoords = isset($filters['lat'], $filters['lng']);
        if ($hasCoords) {
            $radius = (float) ($filters['radius'] ?? 25.0);
            $query->nearby((float) $filters['lat'], (float) $filters['lng'], $radius);
        }

        // Sorting: always place claimable/available items before expired/unavailable items
        if (($filters['availability'] ?? 'all') === 'all') {
            $query->orderByRaw(
                "CASE WHEN status = 'available' AND expiry_date > ? THEN 0 ELSE 1 END ASC",
                [now()]
            );
        }

        $sort = $filters['sort'] ?? ($hasCoords ? 'nearest' : 'expiring_soon');
        switch ($sort) {
            case 'nearest':
                if ($hasCoords) {
                    $query->orderBy('distance', 'asc');
                } else {
                    $query->orderBy('expiry_date', 'asc');
                }
                break;
            case 'largest':
                $query->orderBy('estimated_servings', 'desc');
                break;
            case 'newest':
                $query->latest('food_listings.created_at');
                break;
            case 'expiring_soon':
            default:
                $query->orderBy('expiry_date', 'asc');
                break;
        }

        return $query;
    }

    /**
     * Paginated list of matching food donations.
     *
     * @param array<string, mixed> $filters
     */
    public function search(array $filters, int $perPage = 9): LengthAwarePaginator
    {
        return $this->buildQuery($filters)->paginate($perPage)->withQueryString();
    }

    /**
     * Collection of matching listings formatted as Leaflet map markers.
     *
     * @param array<string, mixed> $filters
     * @return Collection<int, array<string, mixed>>
     */
    public function getMapMarkers(array $filters, int $limit = 200): Collection
    {
        $listings = $this->buildQuery($filters)->limit($limit)->get();

        return $listings->map(fn (FoodListing $listing) => $this->formatMarker($listing));
    }

    /**
     * Format a single listing for Leaflet map popups & sidebar syncing.
     *
     * @return array<string, mixed>
     */
    public function formatMarker(FoodListing $listing): array
    {
        $image = $listing->primaryImage ?? $listing->images->first();
        $isExpired = $listing->isExpired();
        $hoursRemaining = (!$isExpired && $listing->expiry_date)
            ? max(0, now()->diffInMinutes($listing->expiry_date, false) / 60)
            : null;

        // Marker urgency color bucket
        $urgency = $isExpired ? 'expired' : 'fresh';
        if (!$isExpired && $hoursRemaining !== null) {
            if ($hoursRemaining <= 2) {
                $urgency = 'critical';
            } elseif ($hoursRemaining <= 6) {
                $urgency = 'soon';
            }
        }

        return [
            'id' => $listing->id,
            'title' => $listing->title,
            'status' => $listing->displayStatus(),
            'is_expired' => $isExpired,
            'is_claimable' => $listing->isClaimable(),
            'category' => $listing->category?->name ?? 'General',
            'category_icon' => $listing->category?->icon ?? 'bi-basket2',
            'donor_name' => $listing->donor?->name ?? 'Verified Donor',
            'quantity' => (float) $listing->quantity,
            'unit' => $listing->unit,
            'estimated_servings' => (int) $listing->estimated_servings,
            'weight_kg' => (float) $listing->weight_kg,
            'storage_condition' => ucfirst(str_replace('_', ' ', $listing->storage_condition)),
            'pickup_address' => $listing->pickup_address,
            'city' => $listing->city,
            'lat' => (float) $listing->latitude,
            'lng' => (float) $listing->longitude,
            'distance_km' => isset($listing->distance) ? round((float) $listing->distance, 2) : null,
            'expiry_formatted' => $listing->expiry_date?->format('M d, Y h:i A'),
            'expiry_human' => $listing->expiry_date?->diffForHumans(),
            'hours_remaining' => $hoursRemaining !== null ? round($hoursRemaining, 1) : null,
            'urgency' => $urgency,
            'image_url' => $image ? asset('storage/' . $image->image_path) : null,
            'dietary_tags' => $listing->dietaryTags->pluck('name')->values()->all(),
            'url' => route('discover.show', $listing),
        ];
    }

    /**
     * Load reusable filter dropdown options.
     *
     * @return array<string, mixed>
     */
    public function getFilterOptions(): array
    {
        $categories = FoodCategory::where('is_active', true)
            ->withCount(['listings as available_count' => function (Builder $q) {
                $q->whereIn('status', ['available', 'expired']);
            }])
            ->orderBy('name')
            ->get();

        $dietaryTags = DietaryTag::orderBy('name')->get();

        $cities = FoodListing::discoverable()
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $totalAvailable = FoodListing::available()->count();
        $totalExpired = FoodListing::expiredOrOverdue()->count();

        return compact('categories', 'dietaryTags', 'cities', 'totalAvailable', 'totalExpired');
    }

    /**
     * Determine initial map center from filters, authenticated user, markers, or default.
     *
     * @param array<string, mixed> $filters
     * @param Collection<int, array<string, mixed>> $markers
     * @return array{lat: float, lng: float, zoom: int}
     */
    public function resolveMapCenter(array $filters, Collection $markers, $user = null): array
    {
        if (isset($filters['lat'], $filters['lng'])) {
            $radius = (float) ($filters['radius'] ?? 25.0);
            $zoom = match (true) {
                $radius <= 3 => 14,
                $radius <= 10 => 12,
                $radius <= 25 => 11,
                $radius <= 60 => 10,
                default => 8,
            };

            return ['lat' => (float) $filters['lat'], 'lng' => (float) $filters['lng'], 'zoom' => $zoom];
        }

        if ($markers->isNotEmpty()) {
            $avgLat = (float) $markers->avg('lat');
            $avgLng = (float) $markers->avg('lng');
            return ['lat' => round($avgLat, 6), 'lng' => round($avgLng, 6), 'zoom' => 12];
        }

        if ($user && $user->latitude && $user->longitude) {
            return ['lat' => (float) $user->latitude, 'lng' => (float) $user->longitude, 'zoom' => 12];
        }

        return ['lat' => 40.7128, 'lng' => -74.0060, 'zoom' => 12];
    }
}
