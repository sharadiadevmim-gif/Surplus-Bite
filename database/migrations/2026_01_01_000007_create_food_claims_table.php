<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_listing_id')->constrained('food_listings')->onDelete('cascade');
            $table->foreignId('ngo_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'accepted', 'rejected', 'completed', 'cancelled'])->default('pending')->index();
            $table->text('request_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('decision_at')->nullable();
            $table->timestamps();

            // One claim row per NGO per listing (cancelled claim can be updated)
            $table->unique(['food_listing_id', 'ngo_id'], 'food_claims_listing_ngo_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_claims');
    }
};
