<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('gallery_items')) {
            Schema::create('gallery_items', function (Blueprint $table) {
                $table->id();
                $table->string('title', 200);
                $table->string('category', 80)->default('General')->index();
                $table->string('image_path', 500);
                $table->text('caption')->nullable();
                $table->date('event_date')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('membership_wire_proofs')) {
            Schema::create('membership_wire_proofs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('arm_member_id')->nullable()->index();
                $table->unsignedBigInteger('membership_application_id')->nullable()->index();
                $table->unsignedBigInteger('membership_plan_id')->nullable()->index();
                $table->string('member_name', 200)->nullable();
                $table->string('member_email', 200)->nullable()->index();
                $table->decimal('amount', 10, 2)->default(0);
                $table->string('currency', 10)->default('USD');
                $table->string('bank_name', 200)->nullable();
                $table->string('transaction_reference', 150);
                $table->date('transfer_date')->nullable();
                $table->string('proof_file_path', 500);
                $table->text('notes')->nullable();
                $table->string('status', 30)->default('pending')->index(); // pending, approved, rejected
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->dateTime('reviewed_at')->nullable();
                $table->text('admin_remarks')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('membership_reminder_logs')) {
            Schema::create('membership_reminder_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('arm_member_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('email', 200)->index();
                $table->string('reminder_type', 30)->index(); // 30_days, 15_days
                $table->date('expiry_date_snapshot')->index();
                $table->dateTime('sent_at');
                $table->timestamps();

                $table->unique(['arm_member_id', 'reminder_type', 'expiry_date_snapshot'], 'uniq_member_reminder_snapshot');
            });
        }

        if (Schema::hasTable('iassw_arm_members')) {
            Schema::table('iassw_arm_members', function (Blueprint $table) {
                if (!Schema::hasColumn('iassw_arm_members', 'membership_number')) {
                    $table->string('membership_number', 80)->nullable()->index();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'institution_name')) {
                    $table->string('institution_name', 250)->nullable();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'bulk_discount_percent')) {
                    $table->decimal('bulk_discount_percent', 5, 2)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('iassw_arm_members')) {
            Schema::table('iassw_arm_members', function (Blueprint $table) {
                $cols = array_filter(['membership_number', 'institution_name', 'bulk_discount_percent'], fn ($c) => Schema::hasColumn('iassw_arm_members', $c));
                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }
        Schema::dropIfExists('membership_reminder_logs');
        Schema::dropIfExists('membership_wire_proofs');
        Schema::dropIfExists('gallery_items');
    }
};
