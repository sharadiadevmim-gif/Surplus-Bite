<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_listing_dietary_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_listing_id')->constrained('food_listings')->onDelete('cascade');
            $table->foreignId('dietary_tag_id')->constrained('dietary_tags')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['food_listing_id', 'dietary_tag_id'], 'listing_dietary_tag_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_listing_dietary_tag');
    }
};
