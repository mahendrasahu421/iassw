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
        // 13. Membership Applications
        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number', 50)->unique(); // e.g. IASSW-2026-0001
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('membership_plan_id')->constrained('membership_plans')->onDelete('cascade');
            $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
            $table->foreignId('economic_category_id')->nullable()->constrained('economic_categories')->onDelete('set null');
            $table->foreignId('form_version_id')->nullable()->constrained('membership_form_versions')->onDelete('set null');

            // Locked-in financial snapshot
            $table->string('currency', 3)->default('USD');
            $table->decimal('applied_base_price', 10, 2)->default(0.00);
            $table->decimal('applied_reg_fee', 10, 2)->default(0.00);
            $table->decimal('applied_total_amount', 10, 2)->default(0.00);
            $table->enum('price_source', ['country_override', 'category_tier', 'default_base'])->default('default_base');

            // Workflow status
            $table->enum('status', [
                'draft',
                'pending_payment',
                'submitted',
                'under_review',
                'info_requested',
                'approved',
                'rejected',
                'cancelled'
            ])->default('pending_payment')->index();

            $table->string('applicant_name', 150)->nullable();
            $table->string('applicant_email', 150)->nullable()->index();
            $table->string('applicant_phone', 50)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('info_requested_notes')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        // 14. Membership Form Submissions
        Schema::create('membership_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_application_id')->constrained('membership_applications')->onDelete('cascade');
            $table->foreignId('membership_form_id')->constrained('membership_forms')->onDelete('cascade');
            $table->foreignId('form_version_id')->constrained('membership_form_versions')->onDelete('cascade');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        // 15. Form Submission Values (EAV format with field label snapshot)
        Schema::create('membership_submission_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_submission_id')->constrained('membership_form_submissions')->onDelete('cascade');
            $table->string('field_key', 80)->index();
            $table->string('field_label', 200);
            $table->string('field_type', 40)->default('text');
            $table->longText('field_value')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->timestamps();
        });

        // 16. Membership Documents (Uploaded files, certificates, letters)
        Schema::create('membership_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_application_id')->constrained('membership_applications')->onDelete('cascade');
            $table->string('field_key', 80)->nullable();
            $table->string('document_title', 200);
            $table->string('original_name', 255);
            $table->string('file_path', 255);
            $table->string('file_type', 50)->nullable();
            $table->unsignedBigInteger('file_size')->default(0); // in bytes
            $table->string('mime_type', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_documents');
        Schema::dropIfExists('membership_submission_values');
        Schema::dropIfExists('membership_form_submissions');
        Schema::dropIfExists('membership_applications');
    }
};
