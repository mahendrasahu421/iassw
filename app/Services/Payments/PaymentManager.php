<?php

namespace App\Services\Payments;

use App\Models\ArmMember;
use App\Models\Country;
use App\Models\Membership;
use App\Models\MembershipApplication;
use App\Models\MembershipInvoice;
use App\Models\MembershipPayment;
use App\Models\PaymentGateway;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentManager
{
    /**
     * Get active payment gateways for a specific country & currency.
     */
    public function getAvailableGateways(?Country $country = null, ?string $currency = 'USD'): Collection
    {
        return PaymentGateway::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->filter(function (PaymentGateway $gateway) use ($country, $currency) {
                // Check currency compatibility
                if (!empty($gateway->supported_currencies) && $currency) {
                    if (!in_array(strtoupper($currency), array_map('strtoupper', $gateway->supported_currencies))) {
                        // Allow if gateway is stripe or bank_transfer
                        if ($gateway->name !== 'stripe') {
                            return false;
                        }
                    }
                }
                // Check country whitelist if set
                if (!empty($gateway->supported_countries) && $country) {
                    if (!in_array(strtoupper($country->iso2), array_map('strtoupper', $gateway->supported_countries))) {
                        return false;
                    }
                }
                return true;
            });
    }

    /**
     * Resolve payment driver instance.
     */
    public function driver(PaymentGateway|string $gateway): PaymentGatewayInterface
    {
        if (is_string($gateway)) {
            $gatewayModel = PaymentGateway::where('name', $gateway)->firstOrFail();
        } else {
            $gatewayModel = $gateway;
        }

        return match ($gatewayModel->name) {
            'stripe' => new StripePaymentDriver($gatewayModel),
            'razorpay' => new RazorpayPaymentDriver($gatewayModel),
            'bank_transfer', 'offline' => new BankTransferPaymentDriver($gatewayModel),
            default => throw new Exception("Unsupported payment gateway: {$gatewayModel->name}"),
        };
    }

    /**
     * Finalize successful payment, generate invoice, and activate membership (or route to review).
     */
    public function completePayment(MembershipPayment $payment): array
    {
        $application = $payment->application;
        if (!$application) {
            return ['success' => false, 'error' => 'Application not found.'];
        }

        // Prevent double processing
        $existingInvoice = $application->invoices()->first();
        if ($payment->status === 'completed' && $application->payment_status === 'paid' && $existingInvoice) {
            return ['success' => true, 'application' => $application, 'invoice' => $existingInvoice];
        }

        $payment->update([
            'status' => 'completed',
            'paid_at' => $payment->paid_at ?: now(),
        ]);

        $application->update([
            'payment_status' => 'paid',
        ]);

        // Increment discount redemption counter if a promo/offer code was used
        if (!empty($application->discount_id) && \Illuminate\Support\Facades\Schema::hasTable('membership_discounts')) {
            \App\Models\MembershipDiscount::where('id', $application->discount_id)->increment('used_count');
        }

        // Generate Invoice
        $invoice = MembershipInvoice::firstOrCreate(
            ['membership_payment_id' => $payment->id],
            [
                'invoice_number' => MembershipInvoice::generateNumber(),
                'membership_application_id' => $application->id,
                'user_id' => $application->user_id,
                'billing_name' => $application->first_name . ' ' . $application->last_name,
                'billing_email' => $application->email,
                'billing_organization' => $application->organization_name,
                'billing_address' => $application->address . ', ' . $application->city,
                'billing_country' => $application->country->name ?? '',
                'subtotal' => $application->applied_plan_price,
                'registration_fee' => $application->applied_registration_fee ?? 0.00,
                'total' => $application->applied_total_amount,
                'currency' => $application->applied_currency ?: 'USD',
                'status' => 'paid',
                'invoice_date' => now()->toDateString(),
            ]
        );

        // All paid applications require explicit administrator approval before membership activation.
        // Payment is recorded and invoice is issued immediately, but status moves to 'under_review'
        // until an admin clicks Approve in /admin/applications/{id}.
        $application->loadMissing(['membershipPlan', 'country']);
        if ($application->status !== 'approved') {
            $planSlug = strtolower((string) ($application->membershipPlan->slug ?? ''));
            $planNameLower = strtolower((string) ($application->membershipPlan->name ?? ''));
            $isStudentPlan = ($planSlug === 'student-membership' || str_contains($planNameLower, 'student'));
            $reasonSuffix = $isStudentPlan
                ? 'Pending valid Student ID verification and administrator approval.'
                : 'Awaiting administrator approval to activate membership.';

            $application->transitionStatus(
                'under_review',
                'Payment completed (' . ($payment->transaction_id ?: 'verified') . '). ' . $reasonSuffix,
                null
            );

            return [
                'success' => true,
                'application' => $application->fresh(),
                'invoice' => $invoice,
                'payment' => $payment,
                'requires_approval' => true,
                'requires_student_id_approval' => $isStudentPlan,
            ];
        }

        // If the application was already approved prior to payment completion, activate now.
        $membership = $this->activatePaidApplication(
            $application,
            'Payment completed (' . ($payment->transaction_id ?: 'verified') . ') for pre-approved application. Membership activated.',
            null
        );

        return [
            'success' => true,
            'application' => $application->fresh(),
            'invoice' => $invoice,
            'payment' => $payment,
            'membership' => $membership,
        ];
    }

    /**
     * Activate membership immediately for a paid application and sync into the Members Directory (iassw_arm_members).
     */
    public function activatePaidApplication(MembershipApplication $application, ?string $note = null, ?int $actorId = null): Membership
    {
        $application->loadMissing(['membershipPlan', 'country']);
        $plan = $application->membershipPlan;
        $startDate = now();

        // Detect existing active membership / ArmMember record for THIS applicant (by email, or matching user_id with same email)
        $emailLower = trim(strtolower((string) ($application->email ?? '')));
        $existingMembership = null;
        if ($emailLower !== '') {
            $existingMembership = Membership::where('membership_application_id', '!=', $application->id)
                ->whereHas('application', function ($q) use ($emailLower) {
                    $q->whereRaw('LOWER(applicant_email) = ?', [$emailLower]);
                })
                ->orderByDesc('id')
                ->first();
        }
        if (!$existingMembership && $application->user_id) {
            $linkedUserEmail = strtolower(trim((string) optional($application->user)->email));
            if ($emailLower === '' || $linkedUserEmail === $emailLower) {
                $existingMembership = Membership::where('user_id', $application->user_id)
                    ->where('membership_application_id', '!=', $application->id)
                    ->orderByDesc('id')
                    ->first();
            }
        }
        $existingArm = $emailLower !== ''
            ? ArmMember::whereRaw('LOWER(arm_user_email) = ?', [$emailLower])->first()
            : null;

        $currentExpiry = null;
        if ($existingMembership && $existingMembership->expires_at) {
            $currentExpiry = \Carbon\Carbon::parse($existingMembership->expires_at);
        } elseif ($existingArm && $existingArm->membership_expires_at) {
            $currentExpiry = $existingArm->membership_expires_at->copy();
        }

        // Enforce Rashmi's official IASSW 1 October cutoff rule ONLY for Renewals:
        // Renewal payments made on or after 1 October of year Y (e.g. >= 1 Oct 2026) are valid through 31 December Y+1 (31 Dec 2027).
        // New/first-time memberships receive a full rolling term (+durationYears) from the payment date.
        $isRenewal     = (bool) ($existingMembership || ($existingArm && $existingArm->is_paid));
        $durationYears = max(1, (int) round((($plan->duration_months ?? 0) > 0 ? $plan->duration_months : 12) / 12));
        $validity = \App\Services\MembershipNumberService::calculateValidityDates(
            paymentDate: $startDate,
            plan: $plan,
            existingExpiry: ($currentExpiry && $currentExpiry->gt(now())) ? $currentExpiry : null,
            years: $durationYears,
            isRenewal: $isRenewal
        );

        $isLifetime = (bool) $validity['is_lifetime'];
        $endDate    = $validity['expires_at'];

        $membershipPayload = [
            'membership_application_id' => $application->id,
            'user_id'                   => $application->user_id,
            'membership_plan_id'        => $application->membership_plan_id,
            'country_id'                => $application->country_id,
            'status'                    => 'active',
            'starts_at'                 => $startDate->toDateString(),
            'expires_at'                => $endDate ? $endDate->toDateString() : null,
            'is_lifetime'               => $isLifetime,
            'institution_name'          => $application->organization_name,
            'delegate_name'             => trim(($application->first_name ?? '') . ' ' . ($application->last_name ?? '')),
        ];

        $appMembership = Membership::where('membership_application_id', $application->id)->first();
        if ($appMembership) {
            // Application already has a membership record — update in place (and upgrade legacy MEM- code if needed)
            $appMembership->update($membershipPayload);
            $membership = $appMembership->fresh();
        } elseif ($existingMembership) {
            // Same member renewing — update existing membership in place to preserve unique membership_number
            $existingMembership->update($membershipPayload);
            $membership = $existingMembership->fresh();
        } else {
            // Brand-new membership — reuse ArmMember official code if present & unique, else auto-generate {SEQ}-{CAT}-{REG}-{ISO3}
            $candidateNumber = trim((string) ($existingArm->membership_number ?? ''));
            if ($candidateNumber === '' || Membership::withTrashed()->where('membership_number', $candidateNumber)->exists()) {
                $candidateNumber = Membership::generateNumber($plan, $application->country, $plan->name ?? null);
            }

            $membership = Membership::create(array_merge($membershipPayload, [
                'membership_number' => $candidateNumber,
            ]));
        }

        if ($application->status !== 'approved') {
            $application->transitionStatus(
                'approved',
                $note ?: 'Payment verified. Membership activated.',
                $actorId
            );
            $application->update(['approved_at' => $application->approved_at ?: now()]);
        }

        $this->syncArmMemberFromMembership($application, $membership);

        // Send personalized automated Welcome / Confirmation Email using dynamic EmailTemplate CMS
        try {
            $email = trim((string) ($application->email ?? ''));
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $memberName = trim(($application->first_name ?? '') . ' ' . ($application->last_name ?? ''))
                    ?: ($application->applicant_name ?: 'Member');
                $amountVal = $application->applied_total_amount ?? ($plan->base_price ?? null);
                $amountStr = $amountVal !== null ? rtrim(rtrim(number_format((float) $amountVal, 2, '.', ''), '0'), '.') : '';
                \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\MemberWelcomeMail(
                    memberName: $memberName,
                    planName: $plan->name ?? 'IASSW Membership',
                    membershipNumber: $membership->membership_number,
                    startsAt: $validity['cert_start_date']->format('d/m/y'),
                    expiresAt: $endDate ? $endDate->format('d/m/y') : null,
                    isLifetime: $isLifetime,
                    membershipPlanId: $plan?->id,
                    countryName: $application->country->name ?? 'International',
                    institutionName: $application->organization_name,
                    amountPaid: $amountStr,
                    currency: $application->currency ?: ($plan->base_currency ?? 'USD'),
                    validityPeriod: $validity['period_label'],
                    membershipYear: $validity['membership_year'],
                    durationLabel: $isLifetime ? 'Lifetime' : ($durationYears === 1 ? 'one year' : "{$durationYears} years"),
                    isRenewal: $isRenewal,
                ));
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Welcome email dispatch failed: ' . $e->getMessage());
        }

        return $membership;
    }

    /**
     * Ensure an activated paid applicant exists and is marked Active (Paid) with expiry in iassw_arm_members.
     */
    public function syncArmMemberFromMembership(MembershipApplication $application, Membership $membership): void
    {
        $email = trim(strtolower((string) ($application->email ?? '')));
        if ($email === '') {
            return;
        }

        $displayName = trim(($application->first_name ?? '') . ' ' . ($application->last_name ?? ''))
            ?: ($application->applicant_name ?: $email);

        $member = ArmMember::whereRaw('LOWER(arm_user_email) = ?', [$email])->first();

        $startsAt = $membership->starts_at ? \Carbon\Carbon::parse($membership->starts_at) : now();
        $expiresAt = $membership->is_lifetime
            ? null
            : ($membership->expires_at
                ? \Carbon\Carbon::parse($membership->expires_at)->endOfDay()
                : \App\Services\MembershipNumberService::calculateValidityDates($startsAt, $application->membershipPlan, null, 1, (bool) ($member && $member->is_paid))['expires_at']);

        $payload = [
            'arm_primary_status'    => 1,
            'is_paid'               => true,
            'is_lifetime'           => (bool) $membership->is_lifetime,
            'membership_number'     => $membership->membership_number ?: ($member->membership_number ?? null),
            'institution_name'      => $membership->institution_name ?: ($member->institution_name ?? null),
            'membership_started_at' => $startsAt,
            'membership_expires_at' => $expiresAt,
            'last_paid_amount'      => (float) ($application->applied_total_amount ?? 0),
            'last_payment_at'       => now(),
            'country_id'            => $application->country_id ?: ($member->country_id ?? null),
            'state_id'              => $application->state_id ?: ($member->state_id ?? null),
            'city_id'               => $application->city_id ?: ($member->city_id ?? null),
        ];

        if ($member) {
            $member->update($payload);
            return;
        }

        $baseLogin = Str::slug($displayName) ?: 'member';
        $login = $baseLogin;
        if (ArmMember::where('arm_user_login', $login)->exists()) {
            $login = $baseLogin . '_' . ($application->id ?? rand(100, 999));
        }
        $maxUserId = (int) DB::table('iassw_arm_members')->max('arm_user_id') + 1;

        ArmMember::create(array_merge($payload, [
            'arm_user_id'                 => $maxUserId,
            'arm_user_login'              => $login,
            'arm_user_pass'               => bcrypt(Str::random(16)),
            'arm_user_nicename'           => Str::slug($displayName) ?: $login,
            'arm_user_email'              => $email,
            'arm_user_url'                => '',
            'arm_user_registered'         => $application->created_at ?: now(),
            'arm_user_activation_key'     => '',
            'arm_user_status'             => 0,
            'arm_display_name'            => $displayName,
            'arm_user_type'               => 1,
            'arm_secondary_status'        => 0,
            'arm_user_plan_ids'           => '',
            'arm_user_suspended_plan_ids' => '',
        ]));
    }
}
