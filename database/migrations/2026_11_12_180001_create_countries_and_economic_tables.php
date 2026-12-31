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
        // 1. Countries
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('iso2', 2)->unique();
            $table->string('iso3', 3)->nullable()->index();
            $table->string('num_code', 6)->nullable();
            $table->string('phone_code', 10)->nullable();
            $table->string('currency_code', 3)->default('USD')->index();
            $table->string('currency_symbol', 10)->default('$');
            $table->string('flag_emoji', 20)->nullable();
            $table->string('flag_url', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. Economic Categories (Category A/B/C/D)
        Schema::create('economic_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // CAT_A, CAT_B, CAT_C, CAT_D
            $table->string('name', 100);          // High Income, Upper Middle, etc.
            $table->text('description')->nullable();
            $table->decimal('min_gdp', 15, 2)->nullable();
            $table->decimal('max_gdp', 15, 2)->nullable();
            $table->enum('indicator', ['gdp_per_capita', 'total_gdp', 'ppp', 'gni_per_capita'])->default('gdp_per_capita');
            $table->decimal('price_multiplier', 5, 2)->default(1.00);
            $table->string('badge_color', 20)->default('#0284c7');
            $table->string('badge_bg', 20)->default('#e0f2fe');
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Country Economic Data (Historical & World Bank cache)
        Schema::create('country_economic_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
            $table->string('indicator_type', 40)->default('gdp_per_capita')->index(); // gdp_per_capita, total_gdp, ppp
            $table->decimal('indicator_value', 18, 2)->nullable();
            $table->unsignedSmallInteger('indicator_year')->nullable()->index();
            $table->string('source', 50)->default('world_bank'); // world_bank, imf, manual
            $table->json('raw_payload')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->unique(['country_id', 'indicator_type', 'indicator_year'], 'country_econ_indicator_year_unique');
        });

        // 4. Economic Category Countries Assignment (Supports overrides)
        Schema::create('economic_category_countries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('economic_category_id')->constrained('economic_categories')->onDelete('cascade');
            $table->foreignId('country_id')->unique()->constrained('countries')->onDelete('cascade');
            $table->boolean('is_override')->default(false);
            $table->text('override_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('economic_category_countries');
        Schema::dropIfExists('country_economic_data');
        Schema::dropIfExists('economic_categories');
        Schema::dropIfExists('countries');
    }
};
