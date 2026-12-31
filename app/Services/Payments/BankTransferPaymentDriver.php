<?php

namespace App\Services\Payments;

use App\Models\MembershipApplication;
use App\Models\MembershipPayment;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BankTransferPaymentDriver implements PaymentGatewayInterface
{
    protected PaymentGateway $gateway;
    protected array $config;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
        $config = $gateway->config;
        $this->config = is_string($config) ? (json_decode($config, true) ?: []) : ($config ?? []);
    }

    public function initialize(MembershipApplication $application, array $options = []): array
    {
        $receipt = $options['receipt'] ?? null;
        unset($options['receipt']);
        $receiptPath = null;
        try {
            $payment = DB::transaction(function () use ($application, $options, $receipt, &$receiptPath) {
                $locked = MembershipApplication::lockForUpdate()->findOrFail($application->id);
                abort_if($locked->payment_status === 'paid', 409, 'This application has already been paid.');
                $existing = $locked->payments()->where('gateway_name', 'bank_transfer')
                    ->where('status', 'pending')
                    ->where('payment_method_details->transfer_proof->transaction_id', $options['transaction_id'])
                    ->first();
                if ($receipt) {
                    $receiptPath = $receipt->store('checkout-receipts/'.$locked->id, 'local');
                    if (!$receiptPath) {
                        throw new \RuntimeException('Could not save the transfer receipt.');
                    }
                }

                if ($existing) {
                    $details = $existing->payment_method_details;
                    $previousPath = $details['transfer_proof']['receipt_path'] ?? null;
                    $details['transfer_proof'] = $options + ['receipt_path' => $receiptPath ?? $previousPath];
                    $existing->update(['payment_method_details' => $details]);
                    if ($receiptPath && $previousPath) {
                        DB::afterCommit(fn () => Storage::disk('local')->delete($previousPath));
                    }
                    return $existing;
                }

                return $this->createPayment($locked, $options + ['receipt_path' => $receiptPath]);
            });
        } catch (\Throwable $error) {
            if ($receiptPath) {
                Storage::disk('local')->delete($receiptPath);
            }
            throw $error;
        }

        return [
            'success' => true,
            'order_id' => $payment->gateway_order_id,
            'payment_id' => $payment->id,
            'is_offline' => true,
            'instructions' => $this->config['instructions'] ?? 'Note: PLEASE INCLUDE YOUR INVOICE NUMBER IN ALL ELECTRONIC TRANSFERS',
            'bank_details' => collect($payment->payment_method_details)
                ->only([
                    'bank_name',
                    'account_name',
                    'beneficiary_address',
                    'account_number',
                    'swift_bic',
                    'intermediary_bank',
                    'intermediary_account_number',
                    'intermediary_swift',
                    'wire_reference',
                ])->all()
                + ['amount' => (float) $payment->amount, 'currency' => $payment->currency],
        ];
    }

    private function createPayment(MembershipApplication $application, array $proof): MembershipPayment
    {
        $wireRef = 'WIRE-' . strtoupper(Str::random(8));
        return MembershipPayment::create([
            'membership_application_id' => $application->id,
            'user_id' => $application->user_id,
            'payment_gateway_id' => $this->gateway->id,
            'gateway_name' => 'bank_transfer',
            'transaction_id' => $wireRef,
            'gateway_order_id' => $wireRef,
            'amount' => $application->applied_total_amount,
            'currency' => strtoupper($application->applied_currency ?: 'USD'),
            'status' => 'pending',
            'payment_method_details' => [
                'method' => 'bank_wire',
                'transfer_proof' => $proof,
                'bank_name' => $this->config['bank_name'] ?? 'Amalgamated Bank',
                'account_name' => $this->config['account_name'] ?? 'International Association of Schools of Social Work',
                'beneficiary_address' => $this->config['beneficiary_address'] ?? '1701 Duke St, Suite 200, Alexandria, VA 22314, USA',
                'account_number' => $this->config['account_number'] ?? '81034736',
                'swift_bic' => $this->config['swift_bic'] ?? 'ANYOUS31',
                'intermediary_bank' => $this->config['intermediary_bank'] ?? 'Chase Bank, 270 Park Ave, New York, NY 10017, USA',
                'intermediary_account_number' => $this->config['intermediary_account_number'] ?? '310001293',
                'intermediary_swift' => $this->config['intermediary_swift'] ?? 'CHASUS33',
                'wire_reference' => $wireRef,
            ],
        ]);
    }

    public function verify(Request $request): array
    {
        return ['success' => false, 'error' => 'Bank transfers require manual verification.'];
    }

    public function handleWebhook(Request $request): array
    {
        return ['status' => 200, 'message' => 'Not applicable for offline wire transfers'];
    }

    public function refund(MembershipPayment $payment, ?float $amount = null, ?string $reason = null): array
    {
        $payment->update(['status' => 'refunded']);
        return ['success' => true];
    }
}
