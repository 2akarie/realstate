<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Property categories (Residential, Commercial, Land, etc.)
        Schema::create('property_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('property_categories')->nullOnDelete();
            $table->string('name', 100);
            $table->string('name_so', 100)->nullable();
            $table->string('name_ar', 100)->nullable();
            $table->string('slug', 120)->unique();
            $table->string('icon', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Amenities / Features definitions
        Schema::create('property_features', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('name_so', 100)->nullable();
            $table->string('name_ar', 100)->nullable();
            $table->string('icon', 50)->nullable();
            $table->enum('field_type', ['boolean', 'text', 'number'])->default('boolean');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_features');
        Schema::dropIfExists('property_categories');
    }
};
