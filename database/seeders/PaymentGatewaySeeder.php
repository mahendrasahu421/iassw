<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentGateway;

class PaymentGatewaySeeder extends Seeder
{
    public function run(): void
    {
        PaymentGateway::updateOrCreate(
            ['name' => 'stripe'],
            [
                'display_name' => 'Credit / Debit Card (Stripe)',
                'description' => 'Pay securely using Visa, MasterCard, American Express, Apple Pay, or Google Pay via Stripe.',
                'supported_currencies' => ['USD', 'EUR', 'GBP', 'AUD', 'CAD', 'JPY', 'INR', 'SGD', 'CHF', 'NZD'],
                'supported_countries' => null, // Available globally
                'config' => json_encode([
                    'publishable_key' => env('STRIPE_KEY', 'pk_test_sample_stripe_key'),
                    'secret_key' => env('STRIPE_SECRET', 'sk_test_sample_stripe_secret'),
                    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', 'whsec_sample_webhook_secret'),
                ]),
                'is_active' => true,
                'is_test_mode' => true,
                'sort_order' => 1,
            ]
        );

        PaymentGateway::updateOrCreate(
            ['name' => 'razorpay'],
            [
                'display_name' => 'Razorpay (India & International)',
                'description' => 'Pay via UPI, Cards, Netbanking, or Wallets using Razorpay gateway.',
                'supported_currencies' => ['INR', 'USD', 'EUR', 'GBP', 'SGD', 'AED'],
                'supported_countries' => null,
                'config' => json_encode([
                    'key_id' => env('RAZORPAY_KEY', 'rzp_test_sample_key'),
                    'key_secret' => env('RAZORPAY_SECRET', 'sample_secret_key'),
                    'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
                ]),
                'is_active' => true,
                'is_test_mode' => true,
                'sort_order' => 2,
            ]
        );

        PaymentGateway::updateOrCreate(
            ['name' => 'bank_transfer'],
            [
                'display_name' => 'Bank Wire / Offline Transfer',
                'description' => 'Direct telegraphic transfer or international bank wire directly to IASSW account.',
                'supported_currencies' => ['USD', 'EUR'],
                'supported_countries' => null,
                'config' => json_encode([
                    'bank_name' => 'Barclays Bank PLC',
                    'account_name' => 'International Association of Schools of Social Work',
                    'account_number' => 'XXXX-XXXX-XXXX',
                    'swift_bic' => 'BARCGB22',
                    'iban' => 'GB29BARC20000000000000',
                    'instructions' => 'Please email receipt/wire slip with your application number to treasury@iassw-aiets.org upon completion.'
                ]),
                'is_active' => true,
                'is_test_mode' => false,
                'sort_order' => 3,
            ]
        );
    }
}
