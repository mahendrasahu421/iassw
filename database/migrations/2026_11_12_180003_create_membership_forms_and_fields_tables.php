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
        // 9. Membership Forms (Container)
        Schema::create('membership_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 100)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });

        // 10. Form Versions (Immutable Published / Draft snapshots)
        Schema::create('membership_form_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_form_id')->constrained('membership_forms')->onDelete('cascade');
            $table->unsignedInteger('version_number')->default(1);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft')->index();
            $table->longText('schema_json')->nullable(); // Complete frozen JSON schema of all fields & rules
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['membership_form_id', 'version_number'], 'form_version_unique');
        });

        // 11. Form Fields (Relational schema for designer & query builder)
        Schema::create('membership_form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_version_id')->constrained('membership_form_versions')->onDelete('cascade');
            $table->string('field_key', 80)->index(); // unique per version
            $table->string('label', 200);
            // 27 supported field types:
            $table->string('field_type', 40)->default('text');
            $table->string('placeholder', 255)->nullable();
            $table->text('help_text')->nullable();
            $table->text('default_value')->nullable();
            $table->boolean('is_required')->default(false);
            $table->integer('min_length')->nullable();
            $table->integer('max_length')->nullable();
            $table->decimal('min_value', 15, 2)->nullable();
            $table->decimal('max_value', 15, 2)->nullable();
            $table->string('validation_rules', 255)->nullable();
            $table->string('field_width', 10)->default('100%'); // 25%, 50%, 75%, 100%
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('css_class', 100)->nullable();
            $table->text('custom_error_message')->nullable();
            $table->json('conditional_rules')->nullable(); // Condition logic: show if field_x == val
            $table->timestamps();

            $table->unique(['form_version_id', 'field_key'], 'version_field_key_unique');
        });

        // 12. Field Options (For select, multi_select, radio, checkbox)
        Schema::create('membership_field_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_field_id')->constrained('membership_form_fields')->onDelete('cascade');
            $table->string('option_label', 200);
            $table->string('option_value', 200);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // Form-to-Plan Assignment (Mapping forms to plans with optional country overrides)
        Schema::create('membership_plan_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_plan_id')->constrained('membership_plans')->onDelete('cascade');
            $table->foreignId('membership_form_id')->constrained('membership_forms')->onDelete('cascade');
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('cascade');
            $table->boolean('is_mandatory')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_plan_forms');
        Schema::dropIfExists('membership_field_options');
        Schema::dropIfExists('membership_form_fields');
        Schema::dropIfExists('membership_form_versions');
        Schema::dropIfExists('membership_forms');
    }
};
