<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('secretariat_enquiries')) {
            Schema::create('secretariat_enquiries', function (Blueprint $table) {
                $table->id();
                $table->string('name', 160);
                $table->string('email', 190);
                $table->text('message');
                $table->string('status', 30)->default('new')->index();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('secretariat_enquiries');
    }
};
