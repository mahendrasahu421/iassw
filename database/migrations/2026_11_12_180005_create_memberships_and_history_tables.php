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
        // 17. Active Provisioned Memberships
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->string('membership_number', 50)->unique(); // e.g. MEM-2026-0001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('membership_application_id')->nullable()->constrained('membership_applications')->onDelete('set null');
            $table->foreignId('membership_plan_id')->constrained('membership_plans')->onDelete('cascade');
            $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');

            $table->enum('status', ['active', 'expired', 'suspended', 'cancelled'])->default('active')->index();
            $table->date('starts_at')->index();
            $table->date('expires_at')->nullable()->index(); // null for lifetime
            $table->boolean('is_lifetime')->default(false)->index();
            $table->boolean('voting_eligible')->default(true);
            $table->string('institution_name', 200)->nullable();
            $table->string('delegate_name', 150)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        // 18. Status Histories (Audit log for applications & memberships)
        Schema::create('membership_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_application_id')->nullable()->constrained('membership_applications')->onDelete('cascade');
            $table->foreignId('membership_id')->nullable()->constrained('memberships')->onDelete('cascade');
            $table->string('from_status', 50)->nullable();
            $table->string('to_status', 50);
            $table->text('comment')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 19. Membership Notifications
        Schema::create('membership_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('membership_application_id')->nullable()->constrained('membership_applications')->onDelete('cascade');
            $table->string('type', 60)->default('application_status');
            $table->string('title', 200);
            $table->text('message');
            $table->string('action_url', 255)->nullable();
            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_notifications');
        Schema::dropIfExists('membership_status_histories');
        Schema::dropIfExists('memberships');
    }
};
