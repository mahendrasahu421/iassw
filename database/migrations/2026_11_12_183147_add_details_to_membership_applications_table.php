<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable()->after('status');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->string('organization_name', 200)->nullable()->after('last_name');
            $table->text('address')->nullable()->after('organization_name');
            $table->string('city', 100)->nullable()->after('address');
            $table->string('postal_code', 50)->nullable()->after('city');
            $table->string('payment_status', 30)->default('pending')->after('status');
            $table->json('pricing_breakdown')->nullable()->after('applied_total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'organization_name',
                'address',
                'city',
                'postal_code',
                'payment_status',
                'pricing_breakdown',
            ]);
        });
    }
};
