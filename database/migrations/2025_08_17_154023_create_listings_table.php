<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();

            $table->string('address');
            $table->string('city');
            $table->string('province');

            $table->string('image')->nullable();
            
            $table->json('gallery')->nullable();
            $table->json('house_rules')->nullable();
            $table->json('accommodate')->nullable();

            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();

            $table->decimal('new_price', 8, 2);
            $table->decimal('cleaning_fee', 8, 2)->nullable();
            $table->decimal('service_fee', 8, 2)->nullable();
            $table->enum('listing_type', ['Entire Home', 'Private Room', 'Shared Room'])->default('Entire Home');
            $table->integer('minimum_nights')->default(1);

            $table->enum('cancellation_policy', ['flexible', 'moderate', 'strict'])->default('flexible');

            $table->boolean('instant_bookable')->default(false);
            $table->boolean('status')->default(false);

            $table->integer('views')->default(0);

            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('category_id');
        });

        Schema::create('amenity_listing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('amenity_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['listing_id', 'amenity_id']);
        });

        Schema::create('availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->enum('status', ['available', 'booked', 'blocked'])->default('available');
            $table->timestamps();
        });

        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('price_per_night', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_rules');
        Schema::dropIfExists('availabilities');
        Schema::dropIfExists('amenity_listing');
        Schema::dropIfExists('listings');
    }
};