<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('food_categories')->onDelete('restrict');
            $table->string('title', 200);
            $table->text('description');
            $table->decimal('quantity', 10, 2);
            $table->string('unit', 50)->default('portions');
            $table->unsignedInteger('estimated_servings')->default(1);
            $table->decimal('weight_kg', 10, 2)->default(0.00);

            // Expiry & Times (Feature 4: Scheduler Auto-Expiry)
            $table->timestamp('prepared_at')->nullable();
            $table->timestamp('expiry_date');
            $table->timestamp('pickup_start_time');
            $table->timestamp('pickup_end_time');

            // Location & Map Discovery (Features 5 & 6)
            $table->string('pickup_address', 255);
            $table->string('city', 100)->index();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->text('pickup_instructions')->nullable();

            // Food Safety Checklist (Feature 13)
            $table->enum('storage_condition', ['room_temperature', 'refrigerated', 'frozen', 'heated'])->default('room_temperature');
            $table->enum('packaging_status', ['sealed', 'boxed', 'wrapped', 'individual_containers'])->default('boxed');
            $table->boolean('safety_checklist_agreed')->default(false);
            $table->text('safety_notes')->nullable();

            // Status: single source of truth for listing lifecycle
            $table->enum('status', ['available', 'claimed', 'completed', 'expired', 'cancelled'])->default('available')->index();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for fast scheduler queries and map lookups
            $table->index(['status', 'expiry_date']);
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_listings');
    }
};
