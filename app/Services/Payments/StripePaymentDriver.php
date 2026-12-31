<?php

namespace App\Services\Payments;

use App\Models\MembershipApplication;
use App\Models\MembershipPayment;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class StripePaymentDriver implements PaymentGatewayInterface
{
    protected PaymentGateway $gateway;
    protected array $config;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
        $this->config = json_decode($gateway->config ?? '{}', true) ?: [];
    }

    protected function getSecretKey(): string
    {
        return $this->config['secret_key'] ?? env('STRIPE_SECRET', '');
    }

    protected function getPublishableKey(): string
    {
        return $this->config['publishable_key'] ?? env('STRIPE_KEY', '');
    }

    public function initialize(MembershipApplication $application, array $options = []): array
    {
        $amount = (float) $application->applied_total_amount;
        $currency = strtolower($application->applied_currency ?: 'usd');
        $secretKey = $this->getSecretKey();

        // Amount in cents
        $unitAmount = (int) round($amount * 100);

        // Record a pending payment record
        $txnId = 'tx_str_' . Str::random(16);
        $payment = MembershipPayment::create([
            'membership_application_id' => $application->id,
            'user_id' => $application->user_id,
            'payment_gateway_id' => $this->gateway->id,
            'gateway_name' => 'stripe',
            'transaction_id' => $txnId,
            'amount' => $amount,
            'currency' => strtoupper($currency),
            'status' => 'pending',
            'payment_method_details' => ['method' => 'card'],
        ]);

        if (empty($secretKey) || str_contains($secretKey, 'sample')) {
            // Test simulation mode if secret key not yet configured
            $mockSessionId = 'cs_test_' . Str::random(24);
            $payment->update([
                'gateway_order_id' => $mockSessionId,
                'gateway_response' => ['mode' => 'test_simulation']
            ]);

            return [
                'success' => true,
                'order_id' => $mockSessionId,
                'client_secret' => 'pi_test_secret_' . Str::random(20),
                'payment_id' => $payment->id,
                'is_simulation' => true,
                'publishable_key' => $this->getPublishableKey(),
                'payload' => [
                    'application_number' => $application->application_number,
                    'amount' => $amount,
                    'currency' => strtoupper($currency),
                ]
            ];
        }

        try {
            // Call Stripe Checkout Sessions API
            $response = Http::withBasicAuth($secretKey, '')
                ->asForm()
                ->post('https://api.stripe.com/v1/checkout/sessions', [
                    'payment_method_types' => ['card'],
                    'line_items' => [
                        [
                            'price_data' => [
                                'currency' => $currency,
                                'unit_amount' => $unitAmount,
                                'product_data' => [
                                    'name' => "IASSW Membership: " . ($application->membershipPlan->name ?? 'Plan'),
                                    'description' => "Application #" . $application->application_number,
                                ],
                            ],
                            'quantity' => 1,
                        ]
                    ],
                    'mode' => 'payment',
                    'success_url' => route('membership.checkout.success', ['app_no' => $application->application_number]) . '?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('membership.checkout.cancel', ['app_no' => $application->application_number]),
                    'client_reference_id' => (string) $application->id,
                    'customer_email' => $application->email,
                    'metadata' => [
                        'application_id' => $application->id,
                        'application_number' => $application->application_number,
                        'payment_id' => $payment->id,
                    ],
                ]);

            if ($response->successful()) {
                $session = $response->json();
                $payment->update([
                    'gateway_order_id' => $session['id'],
                    'gateway_response' => $session,
                ]);

                return [
                    'success' => true,
                    'order_id' => $session['id'],
                    'checkout_url' => $session['url'] ?? null,
                    'payment_id' => $payment->id,
                    'is_simulation' => false,
                    'publishable_key' => $this->getPublishableKey(),
                ];
            } else {
                Log::error('Stripe API error', ['body' => $response->body()]);
                return [
                    'success' => false,
                    'error' => $response->json('error.message') ?? 'Failed to initialize Stripe checkout.',
                ];
            }
        } catch (\Exception $e) {
            Log::error('Stripe exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function verify(Request $request): array
    {
        $sessionId = $request->input('session_id');
        $secretKey = $this->getSecretKey();

        if (empty($sessionId)) {
            return ['success' => false, 'error' => 'Missing session_id'];
        }

        // Mock simulation bypass ONLY when payment was created in local/testing mock mode (no real Stripe key)
        if (str_starts_with($sessionId, 'cs_test_') && app()->environment('local', 'testing')) {
            $mockPayment = MembershipPayment::where('gateway_order_id', $sessionId)->first();
            $gwMode = is_array($mockPayment?->gateway_response) ? ($mockPayment->gateway_response['mode'] ?? null) : null;
            if ($mockPayment && $gwMode === 'test_simulation') {
                $mockPayment->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                    'webhook_verified' => true,
                ]);
                return ['success' => true, 'payment' => $mockPayment];
            }
        }

        try {
            $response = Http::withBasicAuth($secretKey, '')
                ->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");

            if ($response->successful()) {
                $session = $response->json();
                $isPaid = ($session['payment_status'] ?? '') === 'paid';

                $payment = MembershipPayment::where('gateway_order_id', $sessionId)->first();
                if ($payment && $isPaid) {
                    $payment->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                        'transaction_id' => $session['payment_intent'] ?? $payment->transaction_id,
                        'gateway_response' => $session,
                    ]);
                    return ['success' => true, 'payment' => $payment];
                }
            }
        } catch (\Exception $e) {
            Log::error('Stripe verification error: ' . $e->getMessage());
        }

        return ['success' => false, 'error' => 'Payment verification failed.'];
    }

    public function handleWebhook(Request $request): array
    {
        $payload = $request->getContent();
        $sigHeader = (string) $request->header('Stripe-Signature', '');
        $webhookSecret = trim((string) ($this->config['webhook_secret'] ?? env('STRIPE_WEBHOOK_SECRET', '')));

        if ($webhookSecret === '') {
            Log::warning('Stripe webhook rejected: webhook_secret is not configured.');
            return ['status' => 400, 'message' => 'Stripe webhook secret not configured'];
        }

        if (!$this->verifyStripeSignature($payload, $sigHeader, $webhookSecret)) {
            Log::warning('Stripe webhook rejected: invalid signature.');
            return ['status' => 400, 'message' => 'Invalid Stripe signature'];
        }

        // Parse event
        $event = json_decode($payload, true);
        if (!$event) {
            return ['status' => 400, 'message' => 'Invalid JSON'];
        }

        $eventType = $event['type'] ?? '';

        if ($eventType === 'checkout.session.completed') {
            $session = $event['data']['object'] ?? [];
            $sessionId = $session['id'] ?? null;
            if ($sessionId) {
                $payment = MembershipPayment::where('gateway_order_id', $sessionId)->first();
                if ($payment && $payment->status !== 'completed') {
                    $payment->update([
                        'webhook_verified' => true,
                        'transaction_id' => $session['payment_intent'] ?? $payment->transaction_id,
                        'gateway_response' => $session,
                    ]);

                    // Finalize payment_status='paid', generate invoice, and activate membership / route Student ID review
                    app(PaymentManager::class)->completePayment($payment);
                }
            }
        }

        return ['status' => 200, 'message' => 'Processed'];
    }

    public function refund(MembershipPayment $payment, ?float $amount = null, ?string $reason = null): array
    {
        // Implementation for Stripe refund endpoint
        $secretKey = $this->getSecretKey();
        try {
            $response = Http::withBasicAuth($secretKey, '')
                ->asForm()
                ->post('https://api.stripe.com/v1/refunds', [
                    'payment_intent' => $payment->transaction_id,
                    'amount' => $amount ? (int) round($amount * 100) : null,
                    'reason' => 'requested_by_customer',
                ]);

            if ($response->successful()) {
                $payment->update(['status' => 'refunded']);
                return ['success' => true];
            }
        } catch (\Exception $e) {
            Log::error('Stripe refund failed: ' . $e->getMessage());
        }
        return ['success' => false, 'error' => 'Refund could not be processed.'];
    }

    /**
     * Verify Stripe-Signature HMAC-SHA256 header with 5-minute replay tolerance.
     */
    protected function verifyStripeSignature(string $payload, string $sigHeader, string $secret, int $tolerance = 300): bool
    {
        if ($sigHeader === '') {
            return false;
        }

        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $sigHeader) as $part) {
            $kv = explode('=', trim($part), 2);
            if (count($kv) !== 2) {
                continue;
            }
            if ($kv[0] === 't') {
                $timestamp = (int) $kv[1];
            } elseif ($kv[0] === 'v1') {
                $signatures[] = $kv[1];
            }
        }

        if (!$timestamp || empty($signatures)) {
            return false;
        }

        if (abs(time() - $timestamp) > $tolerance) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);
        foreach ($signatures as $sig) {
            if (hash_equals($expected, $sig)) {
                return true;
            }
        }

        return false;
    }
}
