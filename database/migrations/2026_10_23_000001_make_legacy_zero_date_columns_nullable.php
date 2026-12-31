<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('IASSW_arm_login_history', function (Blueprint $table) {
            $table->dateTime('arm_logout_date')->nullable()->change();
        });

        Schema::table('IASSW_jetpack_sync_queue', function (Blueprint $table) {
            $table->timestamp('timestamp')->nullable()->useCurrent()->change();
        });

        Schema::table('iassw_student', function (Blueprint $table) {
            $table->date('Paid_through')->nullable()->change();
        });
    }

    public function down(): void
    {
        // The original create-table migrations also define these columns as
        // nullable. Do not coerce imported nulls into invalid zero dates when
        // this migration is rolled back before those tables are dropped.
    }
};
