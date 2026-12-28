<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\FoodListing;
use App\Models\FoodListingImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FoodListingService
{
    /**
     * Create a new surplus food listing.
     *
     * @param array<string, mixed> $data
     * @param array<UploadedFile> $photos
     */
    public function createListing(array $data, User $donor, array $photos = []): FoodListing
    {
        return DB::transaction(function () use ($data, $donor, $photos) {
            // Default weight estimation (industry avg: 0.40kg per meal) if not specified
            $weightKg = !empty($data['weight_kg']) 
                ? (float) $data['weight_kg'] 
                : ($data['unit'] === 'kg' ? (float) $data['quantity'] : ((int) $data['estimated_servings'] * 0.40));

            $listing = FoodListing::create([
                'donor_id' => $donor->id,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'quantity' => $data['quantity'],
                'unit' => $data['unit'],
                'estimated_servings' => $data['estimated_servings'],
                'weight_kg' => round($weightKg, 2),
                'prepared_at' => $data['prepared_at'] ?? null,
                'expiry_date' => $data['expiry_date'],
                'pickup_start_time' => $data['pickup_start_time'],
                'pickup_end_time' => $data['pickup_end_time'],
                'pickup_address' => $data['pickup_address'],
                'city' => $data['city'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'pickup_instructions' => $data['pickup_instructions'] ?? null,
                'storage_condition' => $data['storage_condition'],
                'packaging_status' => $data['packaging_status'],
                'safety_checklist_agreed' => true,
                'safety_notes' => $data['safety_notes'] ?? null,
                'status' => 'available',
            ]);

            // Sync dietary tags (Many-to-Many)
            if (!empty($data['dietary_tags'])) {
                $listing->dietaryTags()->sync($data['dietary_tags']);
            }

            // Upload and attach photos
            if (!empty($photos)) {
                $this->storePhotos($listing, $photos);
            }

            // Audit Trail (Feature 15)
            ActivityLog::create([
                'user_id' => $donor->id,
                'action' => 'listing_created',
                'entity_type' => 'food_listing',
                'entity_id' => $listing->id,
                'description' => "Donor {$donor->name} created food donation '{$listing->title}' ({$listing->quantity} {$listing->unit}).",
                'ip_address' => request()->ip(),
            ]);

            return $listing->fresh(['category', 'dietaryTags', 'images']);
        });
    }

    /**
     * Update an existing available surplus food listing.
     *
     * @param array<string, mixed> $data
     * @param array<UploadedFile> $newPhotos
     * @param array<int> $deletedPhotoIds
     */
    public function updateListing(FoodListing $listing, array $data, array $newPhotos = [], array $deletedPhotoIds = []): FoodListing
    {
        return DB::transaction(function () use ($listing, $data, $newPhotos, $deletedPhotoIds) {
            $locked = FoodListing::where('id', $listing->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'available') {
                throw ValidationException::withMessages([
                    'status' => ['Only food listings currently in available status can be modified.'],
                ]);
            }

            $weightKg = !empty($data['weight_kg']) 
                ? (float) $data['weight_kg'] 
                : ($data['unit'] === 'kg' ? (float) $data['quantity'] : ((int) $data['estimated_servings'] * 0.40));

            $locked->update([
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'quantity' => $data['quantity'],
                'unit' => $data['unit'],
                'estimated_servings' => $data['estimated_servings'],
                'weight_kg' => round($weightKg, 2),
                'prepared_at' => $data['prepared_at'] ?? null,
                'expiry_date' => $data['expiry_date'],
                'pickup_start_time' => $data['pickup_start_time'],
                'pickup_end_time' => $data['pickup_end_time'],
                'pickup_address' => $data['pickup_address'],
                'city' => $data['city'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'pickup_instructions' => $data['pickup_instructions'] ?? null,
                'storage_condition' => $data['storage_condition'],
                'packaging_status' => $data['packaging_status'],
                'safety_notes' => $data['safety_notes'] ?? null,
            ]);

            // Sync dietary tags
            $locked->dietaryTags()->sync($data['dietary_tags'] ?? []);

            // Remove deleted photos
            if (!empty($deletedPhotoIds)) {
                $imagesToDelete = FoodListingImage::where('food_listing_id', $locked->id)
                    ->whereIn('id', $deletedPhotoIds)
                    ->get();

                foreach ($imagesToDelete as $img) {
                    if (Storage::disk('public')->exists($img->image_path)) {
                        Storage::disk('public')->delete($img->image_path);
                    }
                    $img->delete();
                }
            }

            // Store new photos
            if (!empty($newPhotos)) {
                $this->storePhotos($locked, $newPhotos);
            }

            // Ensure there is always a primary photo if photos exist
            $this->ensurePrimaryPhoto($locked);

            // Audit Trail
            ActivityLog::create([
                'user_id' => $locked->donor_id,
                'action' => 'listing_updated',
                'entity_type' => 'food_listing',
                'entity_id' => $locked->id,
                'description' => "Food listing '{$locked->title}' was updated by donor.",
                'ip_address' => request()->ip(),
            ]);

            return $locked->fresh(['category', 'dietaryTags', 'images']);
        });
    }

    /**
     * Cancel an available food listing.
     */
    public function cancelListing(FoodListing $listing, User $donor): FoodListing
    {
        return DB::transaction(function () use ($listing, $donor) {
            $locked = FoodListing::where('id', $listing->id)->lockForUpdate()->firstOrFail();

            if ($locked->donor_id !== $donor->id) {
                throw ValidationException::withMessages([
                    'authorization' => ['You are not authorized to cancel this listing.'],
                ]);
            }

            if ($locked->status !== 'available') {
                throw ValidationException::withMessages([
                    'status' => ["Cannot cancel listing: status is currently '{$locked->status}'."],
                ]);
            }

            $locked->update(['status' => 'cancelled']);

            ActivityLog::create([
                'user_id' => $donor->id,
                'action' => 'listing_cancelled',
                'entity_type' => 'food_listing',
                'entity_id' => $locked->id,
                'description' => "Food donation '{$locked->title}' was cancelled by donor {$donor->name}.",
                'ip_address' => request()->ip(),
            ]);

            return $locked->fresh();
        });
    }

    /**
     * Store and associate uploaded photos with the listing.
     *
     * @param array<UploadedFile> $photos
     */
    protected function storePhotos(FoodListing $listing, array $photos): void
    {
        $hasExistingPrimary = $listing->images()->where('is_primary', true)->exists();

        foreach ($photos as $index => $photo) {
            $path = $photo->store('food_listings', 'public');
            $isPrimary = (!$hasExistingPrimary && $index === 0);

            FoodListingImage::create([
                'food_listing_id' => $listing->id,
                'image_path' => $path,
                'is_primary' => $isPrimary,
            ]);

            if ($isPrimary) {
                $hasExistingPrimary = true;
            }
        }
    }

    /**
     * Ensure at least one image is marked primary if any exist.
     */
    protected function ensurePrimaryPhoto(FoodListing $listing): void
    {
        $images = $listing->images()->get();
        if ($images->isEmpty()) {
            return;
        }

        if (!$images->contains('is_primary', true)) {
            $first = $images->first();
            $first->update(['is_primary' => true]);
        }
    }
}
