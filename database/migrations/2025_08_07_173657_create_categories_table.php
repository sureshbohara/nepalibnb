<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade')->index();
            $table->string('name')->unique();
            $table->string('slug')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('image')->nullable();
            $table->string('font_icon')->nullable();
            $table->integer('order_level')->default(0);
            $table->enum('display_on', ['home', 'menu', 'search_filter', 'all'])->default('home');
            $table->enum('category_type', ['listing', 'blog', 'service', 'other'])->default('listing');
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
