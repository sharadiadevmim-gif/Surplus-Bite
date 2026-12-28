<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_claim_id')->unique()->constrained('food_claims')->onDelete('cascade');
            $table->foreignId('food_listing_id')->unique()->constrained('food_listings')->onDelete('cascade');
            $table->foreignId('volunteer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null');

            // Starts at unassigned upon claim acceptance
            $table->enum('status', ['unassigned', 'assigned', 'picked_up', 'delivered', 'failed'])->default('unassigned')->index();

            $table->string('pickup_address', 255);
            $table->string('dropoff_address', 255);
            $table->decimal('dropoff_latitude', 10, 7)->nullable();
            $table->decimal('dropoff_longitude', 10, 7)->nullable();

            // QR Code Verification Tokens (single-use, verified against volunteer)
            $table->string('pickup_qr_token', 64)->unique();
            $table->timestamp('pickup_verified_at')->nullable();
            $table->foreignId('pickup_verified_by')->nullable()->constrained('users')->onDelete('set null');

            $table->string('delivery_qr_token', 64)->unique();
            $table->timestamp('delivery_verified_at')->nullable();
            $table->foreignId('delivery_verified_by')->nullable()->constrained('users')->onDelete('set null');

            $table->string('proof_photo', 255)->nullable();
            $table->text('delivery_notes')->nullable();

            // Milestone Timestamps (Feature 10 Lifecycle tracking)
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
