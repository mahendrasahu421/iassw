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
        // 5. Membership Plans
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->string('tag', 50)->nullable(); // Institutional, Educator / Practitioner, etc.
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable()->default('fa fa-user');
            $table->string('image', 255)->nullable();
            $table->string('color', 20)->default('#0c4c81');
            $table->enum('billing_frequency', ['annual', 'monthly', 'lifetime', 'one_time', 'free'])->default('annual');
            $table->unsignedInteger('duration_days')->nullable()->default(365); // 0 or null for lifetime
            $table->string('base_currency', 3)->default('USD');
            $table->decimal('base_price', 10, 2)->default(0.00);
            $table->decimal('registration_fee', 10, 2)->default(0.00);
            $table->boolean('is_free')->default(false)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('voting_rights', 255)->nullable();
            $table->text('rules_text')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        // 6. Membership Plan Features
        Schema::create('membership_plan_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_plan_id')->constrained('membership_plans')->onDelete('cascade');
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->boolean('is_highlighted')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 7. Membership Category Prices (Economic Tier based prices: Cat A, Cat B, etc.)
        Schema::create('membership_category_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_plan_id')->constrained('membership_plans')->onDelete('cascade');
            $table->foreignId('economic_category_id')->constrained('economic_categories')->onDelete('cascade');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->decimal('registration_fee', 10, 2)->default(0.00);
            $table->timestamps();

            $table->unique(['membership_plan_id', 'economic_category_id'], 'plan_econ_cat_unique');
        });

        // 8. Membership Country Prices (Direct country-specific overrides)
        Schema::create('membership_country_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_plan_id')->constrained('membership_plans')->onDelete('cascade');
            $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->decimal('registration_fee', 10, 2)->default(0.00);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique(['membership_plan_id', 'country_id'], 'plan_country_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_country_prices');
        Schema::dropIfExists('membership_category_prices');
        Schema::dropIfExists('membership_plan_features');
        Schema::dropIfExists('membership_plans');
    }
};
