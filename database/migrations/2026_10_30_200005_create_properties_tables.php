<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 20)->unique();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('description');
            $table->string('description_so')->nullable(); // Somali
            $table->string('description_ar')->nullable(); // Arabic

            // Classification
            $table->foreignId('category_id')->constrained('property_categories');
            $table->enum('listing_type', ['for_rent', 'for_sale']);
            $table->enum('status', [
                'available', 'rented', 'sold', 'under_contract', 'maintenance', 'archived'
            ])->default('available');

            // Specifications
            $table->decimal('area_sqm', 10, 2)->nullable();
            $table->tinyInteger('bedrooms')->nullable()->unsigned();
            $table->tinyInteger('bathrooms')->nullable()->unsigned();
            $table->tinyInteger('floors')->nullable()->unsigned();
            $table->year('year_built')->nullable();

            // Pricing
            $table->decimal('price', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('price_period', ['monthly', 'yearly', 'one_time'])->nullable();

            // Location
            $table->foreignId('location_id')->constrained('locations');
            $table->string('address', 255);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // Ownership & Assignment
            $table->foreignId('owner_id')->nullable()->constrained('property_owners')->nullOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('employees')->nullOnDelete();

            // Publishing
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('published_at')->nullable();

            // SEO
            $table->string('meta_title', 200)->nullable();
            $table->string('meta_description', 300)->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for search performance
            $table->index('listing_type');
            $table->index('status');
            $table->index('is_featured');
            $table->index('price');
        });

        // Property images
        Schema::create('property_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('alt_text', 200)->nullable();
            $table->boolean('is_cover')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Property videos
        Schema::create('property_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['upload', 'youtube', 'vimeo'])->default('youtube');
            $table->string('url');
            $table->string('title', 200)->nullable();
            $table->timestamps();
        });

        // Property features pivot (e.g. Parking: Yes, Pool: Yes, Rooms: 5)
        Schema::create('property_feature_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained('property_features')->cascadeOnDelete();
            $table->string('value', 100)->default('1'); // '1' = true for boolean
            $table->timestamps();

            $table->unique(['property_id', 'feature_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_feature_values');
        Schema::dropIfExists('property_videos');
        Schema::dropIfExists('property_images');
        Schema::dropIfExists('properties');
    }
};
