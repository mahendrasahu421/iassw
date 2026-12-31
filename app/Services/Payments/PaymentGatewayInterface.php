<?php

namespace App\Services\Payments;

use App\Models\MembershipApplication;
use App\Models\MembershipPayment;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    /**
     * Initialize payment intent / order for the application.
     *
     * @return array [
     *   'success' => bool,
     *   'order_id' => string,
     *   'client_secret' => string|null,
     *   'checkout_url' => string|null,
     *   'payment_id' => int,
     *   'payload' => array
     * ]
     */
    public function initialize(MembershipApplication $application, array $options = []): array;

    /**
     * Verify payment return from client-side redirect or modal.
     */
    public function verify(Request $request): array;

    /**
     * Handle incoming asynchronous webhook.
     */
    public function handleWebhook(Request $request): array;

    /**
     * Process a refund.
     */
    public function refund(MembershipPayment $payment, ?float $amount = null, ?string $reason = null): array;
}
