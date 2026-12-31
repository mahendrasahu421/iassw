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
        // 20. Payment Gateways
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique(); // stripe, razorpay, bank_transfer, offline
            $table->string('display_name', 100);
            $table->text('description')->nullable();
            $table->json('supported_currencies')->nullable(); // ['USD', 'EUR', 'INR', 'GBP']
            $table->json('supported_countries')->nullable();  // ISO codes or null for all
            $table->text('config')->nullable(); // encrypted/JSON keys (public_key, secret_key, webhook_secret)
            $table->boolean('is_active')->default(false)->index();
            $table->boolean('is_test_mode')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 21. Membership Payments
        Schema::create('membership_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_application_id')->constrained('membership_applications')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('payment_gateway_id')->nullable()->constrained('payment_gateways')->onDelete('set null');
            $table->string('gateway_name', 50)->default('stripe');
            $table->string('transaction_id', 150)->unique();
            $table->string('gateway_order_id', 150)->nullable()->index();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending')->index();
            $table->json('payment_method_details')->nullable();
            $table->json('gateway_response')->nullable();
            $table->boolean('webhook_verified')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        // 22. Membership Invoices
        Schema::create('membership_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique(); // e.g. INV-2026-0001
            $table->foreignId('membership_application_id')->constrained('membership_applications')->onDelete('cascade');
            $table->foreignId('membership_payment_id')->nullable()->constrained('membership_payments')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');

            $table->string('billing_name', 150);
            $table->string('billing_email', 150);
            $table->string('billing_organization', 200)->nullable();
            $table->text('billing_address')->nullable();
            $table->string('billing_country', 100)->nullable();
            $table->string('tax_id', 50)->nullable();

            $table->decimal('subtotal', 10, 2);
            $table->decimal('registration_fee', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('status', ['unpaid', 'paid', 'cancelled', 'refunded'])->default('unpaid')->index();
            $table->string('pdf_path', 255)->nullable();
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_invoices');
        Schema::dropIfExists('membership_payments');
        Schema::dropIfExists('payment_gateways');
    }
};
