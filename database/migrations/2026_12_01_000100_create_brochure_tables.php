<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brochure_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('brochure_products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category')->default('Cookies');
            $table->string('badge')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('unit_label')->default('pc');
            $table->string('weight_size')->nullable();
            $table->string('short_description');
            $table->text('flavor_notes')->nullable();
            $table->string('allergens')->nullable();
            $table->string('image_path');
            $table->unsignedInteger('min_qty')->default(1);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        Schema::create('brochure_notes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('detail')->nullable();
            $table->string('icon_variant')->default('cookie');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('brochure_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('badge')->nullable();
            $table->string('address_line_1');
            $table->string('address_line_2');
            $table->string('hours')->nullable();
            $table->string('map_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('brochure_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name', 80);
            $table->string('location', 80)->nullable();
            $table->string('favorite_treat', 100)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('message');
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });

        Schema::create('brochure_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 32)->unique();
            $table->string('customer_name', 100);
            $table->string('contact_info', 120);
            $table->string('delivery_area', 80)->nullable();
            $table->string('preferred_date', 40)->nullable();
            $table->json('items_json')->nullable();
            $table->decimal('estimated_total', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brochure_inquiries');
        Schema::dropIfExists('brochure_reviews');
        Schema::dropIfExists('brochure_locations');
        Schema::dropIfExists('brochure_notes');
        Schema::dropIfExists('brochure_products');
        Schema::dropIfExists('brochure_settings');
    }
};
