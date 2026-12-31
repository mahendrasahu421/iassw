<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('states')) {
            Schema::create('states', function (Blueprint $table) {
                $table->id();
                $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
                $table->string('name', 150);
                $table->string('state_code', 20)->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();

                $table->index(['country_id', 'name'], 'states_country_name_idx');
            });
        }

        if (!Schema::hasTable('cities')) {
            Schema::create('cities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('state_id')->constrained('states')->onDelete('cascade');
                $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
                $table->string('name', 150);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();

                $table->index(['state_id', 'name'], 'cities_state_name_idx');
                $table->index(['country_id', 'name'], 'cities_country_name_idx');
            });
        }

        if (Schema::hasTable('membership_applications')) {
            Schema::table('membership_applications', function (Blueprint $table) {
                if (!Schema::hasColumn('membership_applications', 'state_id')) {
                    $table->unsignedBigInteger('state_id')->nullable()->index()->after('country_id');
                }
                if (!Schema::hasColumn('membership_applications', 'city_id')) {
                    $table->unsignedBigInteger('city_id')->nullable()->index()->after('state_id');
                }
                if (!Schema::hasColumn('membership_applications', 'state')) {
                    $table->string('state', 120)->nullable()->after('address');
                }
            });
        }

        if (Schema::hasTable('iassw_arm_members')) {
            Schema::table('iassw_arm_members', function (Blueprint $table) {
                if (!Schema::hasColumn('iassw_arm_members', 'country_id')) {
                    $table->unsignedBigInteger('country_id')->nullable()->index();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'state_id')) {
                    $table->unsignedBigInteger('state_id')->nullable()->index();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'city_id')) {
                    $table->unsignedBigInteger('city_id')->nullable()->index();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('iassw_arm_members')) {
            Schema::table('iassw_arm_members', function (Blueprint $table) {
                $cols = array_filter(['country_id', 'state_id', 'city_id'], fn($c) => Schema::hasColumn('iassw_arm_members', $c));
                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('membership_applications')) {
            Schema::table('membership_applications', function (Blueprint $table) {
                $cols = array_filter(['state_id', 'city_id', 'state'], fn($c) => Schema::hasColumn('membership_applications', $c));
                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }

        Schema::dropIfExists('cities');
        Schema::dropIfExists('states');
    }
};
