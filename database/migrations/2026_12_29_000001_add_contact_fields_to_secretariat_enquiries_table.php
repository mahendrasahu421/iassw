<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('secretariat_enquiries')) {
            Schema::table('secretariat_enquiries', function (Blueprint $table) {
                if (!Schema::hasColumn('secretariat_enquiries', 'source')) {
                    $table->string('source', 40)->default('secretariat')->after('id')->index();
                }
                if (!Schema::hasColumn('secretariat_enquiries', 'institution')) {
                    $table->string('institution', 200)->nullable()->after('email');
                }
                if (!Schema::hasColumn('secretariat_enquiries', 'country_id')) {
                    $table->unsignedBigInteger('country_id')->nullable()->after('institution')->index();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('secretariat_enquiries')) {
            Schema::table('secretariat_enquiries', function (Blueprint $table) {
                foreach (['country_id', 'institution', 'source'] as $col) {
                    if (Schema::hasColumn('secretariat_enquiries', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
