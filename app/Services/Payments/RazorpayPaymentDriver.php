<?php

namespace App\Services\Payments;

use App\Models\MembershipApplication;
use App\Models\MembershipPayment;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RazorpayPaymentDriver implements PaymentGatewayInterface
{
    protected PaymentGateway $gateway;
    protected array $config;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
        $this->config = json_decode($gateway->config ?? '{}', true) ?: [];
    }

    protected function getKeyId(): string
    {
        return $this->config['key_id'] ?? env('RAZORPAY_KEY', '');
    }

    protected function getKeySecret(): string
    {
        return $this->config['key_secret'] ?? env('RAZORPAY_SECRET', '');
    }

    public function initialize(MembershipApplication $application, array $options = []): array
    {
        $amount = (float) $application->applied_total_amount;
        $currency = strtoupper($application->applied_currency ?: 'INR');
        $keyId = $this->getKeyId();
        $keySecret = $this->getKeySecret();

        // Amount in sub-units (paise / cents)
        $amountSubunits = (int) round($amount * 100);

        $txnId = 'tx_rzp_' . Str::random(16);
        $payment = MembershipPayment::create([
            'membership_application_id' => $application->id,
            'user_id' => $application->user_id,
            'payment_gateway_id' => $this->gateway->id,
            'gateway_name' => 'razorpay',
            'transaction_id' => $txnId,
            'amount' => $amount,
            'currency' => $currency,
            'status' => 'pending',
            'payment_method_details' => ['method' => 'razorpay_standard'],
        ]);

        if (empty($keyId) || str_contains($keyId, 'sample')) {
            $mockOrderId = 'order_test_' . Str::random(16);
            $payment->update([
                'gateway_order_id' => $mockOrderId,
                'gateway_response' => ['mode' => 'test_simulation'],
            ]);

            return [
                'success' => true,
                'order_id' => $mockOrderId,
                'payment_id' => $payment->id,
                'is_simulation' => true,
                'key_id' => $keyId,
                'payload' => [
                    'key' => $keyId,
                    'amount' => $amountSubunits,
                    'currency' => $currency,
                    'name' => 'IASSW',
                    'description' => "Membership #{$application->application_number}",
                    'order_id' => $mockOrderId,
                    'prefill' => [
                        'name' => $application->first_name . ' ' . $application->last_name,
                        'email' => $application->email,
                        'contact' => $application->phone,
                    ],
                ]
            ];
        }

        try {
            $response = Http::withBasicAuth($keyId, $keySecret)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => $amountSubunits,
                    'currency' => $currency,
                    'receipt' => 'APP-' . $application->id,
                    'notes' => [
                        'application_id' => (string) $application->id,
                        'application_number' => $application->application_number,
                    ],
                ]);

            if ($response->successful()) {
                $order = $response->json();
                $payment->update([
                    'gateway_order_id' => $order['id'],
                    'gateway_response' => $order,
                ]);

                return [
                    'success' => true,
                    'order_id' => $order['id'],
                    'payment_id' => $payment->id,
                    'is_simulation' => false,
                    'key_id' => $keyId,
                    'payload' => [
                        'key' => $keyId,
                        'amount' => $order['amount'],
                        'currency' => $order['currency'],
                        'name' => 'IASSW',
                        'description' => "Membership #{$application->application_number}",
                        'order_id' => $order['id'],
                        'prefill' => [
                            'name' => $application->first_name . ' ' . $application->last_name,
                            'email' => $application->email,
                            'contact' => $application->phone,
                        ],
                    ],
                ];
            } else {
                Log::error('Razorpay order creation failed', ['body' => $response->body()]);
                return [
                    'success' => false,
                    'error' => $response->json('error.description') ?? 'Failed to initialize Razorpay order.',
                ];
            }
        } catch (\Exception $e) {
            Log::error('Razorpay error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function verify(Request $request): array
    {
        $orderId = $request->input('razorpay_order_id');
        $paymentId = $request->input('razorpay_payment_id');
        $signature = $request->input('razorpay_signature');
        $keySecret = $this->getKeySecret();

        if (empty($orderId) || empty($paymentId)) {
            return ['success' => false, 'error' => 'Missing razorpay order/payment id.'];
        }

        // Test simulation bypass (strictly local/testing only — never allowed in production/UAT)
        if (str_starts_with($orderId, 'order_test_') && app()->environment('local', 'testing')) {
            $payment = MembershipPayment::where('gateway_order_id', $orderId)->first();
            if ($payment) {
                $payment->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                    'transaction_id' => $paymentId ?: ('pay_mock_' . Str::random(12)),
                    'webhook_verified' => true,
                ]);
                return ['success' => true, 'payment' => $payment];
            }
        }

        // Verify SHA256 HMAC
        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);
        if (hash_equals($expectedSignature, (string) $signature)) {
            $payment = MembershipPayment::where('gateway_order_id', $orderId)->first();
            if ($payment) {
                $payment->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                    'transaction_id' => $paymentId,
                    'webhook_verified' => true,
                ]);
                return ['success' => true, 'payment' => $payment];
            }
        }

        return ['success' => false, 'error' => 'Razorpay signature verification failed.'];
    }

    public function handleWebhook(Request $request): array
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $webhookSecret = trim((string) ($this->config['webhook_secret'] ?? env('RAZORPAY_WEBHOOK_SECRET', '')));

        if ($webhookSecret === '') {
            Log::warning('Razorpay webhook rejected: webhook_secret is not configured.');
            return ['status' => 400, 'message' => 'Razorpay webhook secret not configured'];
        }

        $expected = hash_hmac('sha256', $payload, $webhookSecret);
        if (!hash_equals($expected, (string) $signature)) {
            Log::warning('Razorpay webhook rejected: invalid signature.');
            return ['status' => 400, 'message' => 'Invalid signature'];
        }

        $event = json_decode($payload, true);
        $eventName = $event['event'] ?? '';

        if ($eventName === 'payment.captured') {
            $paymentEntity = $event['payload']['payment']['entity'] ?? [];
            $orderId = $paymentEntity['order_id'] ?? null;
            if ($orderId) {
                $payment = MembershipPayment::where('gateway_order_id', $orderId)->first();
                if ($payment && $payment->status !== 'completed') {
                    $payment->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                        'transaction_id' => $paymentEntity['id'] ?? $payment->transaction_id,
                        'webhook_verified' => true,
                        'gateway_response' => $paymentEntity,
                    ]);
                    $payment->application->transitionStatus('under_review', 'Payment captured via Razorpay webhook.', null);
                }
            }
        }

        return ['status' => 200, 'message' => 'Processed'];
    }

    public function refund(MembershipPayment $payment, ?float $amount = null, ?string $reason = null): array
    {
        $keyId = $this->getKeyId();
        $keySecret = $this->getKeySecret();

        try {
            $url = "https://api.razorpay.com/v1/payments/{$payment->transaction_id}/refund";
            $params = [];
            if ($amount) {
                $params['amount'] = (int) round($amount * 100);
            }
            $response = Http::withBasicAuth($keyId, $keySecret)->post($url, $params);
            if ($response->successful()) {
                $payment->update(['status' => 'refunded']);
                return ['success' => true];
            }
        } catch (\Exception $e) {
            Log::error('Razorpay refund failed: ' . $e->getMessage());
        }
        return ['success' => false, 'error' => 'Refund failed'];
    }
}
