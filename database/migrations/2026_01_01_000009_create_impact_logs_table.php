<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impact_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_listing_id')->constrained('food_listings')->onDelete('cascade');
            $table->foreignId('delivery_id')->unique()->constrained('deliveries')->onDelete('cascade');
            $table->foreignId('donor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('ngo_id')->constrained('users')->onDelete('cascade');
            $table->decimal('weight_kg', 10, 2)->default(0.00);
            $table->unsignedInteger('estimated_meals')->default(1);
            $table->decimal('co2_saved_kg', 10, 2)->default(0.00);
            $table->timestamp('completed_at')->index();
            $table->timestamps();

            $table->index('donor_id');
            $table->index('ngo_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impact_logs');
    }
};
