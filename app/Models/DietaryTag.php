<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DietaryTag extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function foodListings(): BelongsToMany
    {
        return $this->belongsToMany(FoodListing::class, 'food_listing_dietary_tag');
    }
}
