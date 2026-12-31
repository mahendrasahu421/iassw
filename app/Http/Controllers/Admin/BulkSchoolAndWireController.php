<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\MemberWelcomeMail;
use App\Models\ArmMember;
use App\Models\ArmPaymentLog;
use App\Models\ArmSubscriptionPlan;
use App\Models\Country;
use App\Models\Membership;
use App\Models\MembershipReminderLog;
use App\Models\MembershipWireProof;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BulkSchoolAndWireController extends Controller
{
    /**
     * Show School / Bulk Membership Excel/CSV Import page (MOM Point 6).
     */
    public function bulkImportForm()
    {
        $countries = Country::where('is_active', true)->orderBy('name')->get(['id', 'name', 'iso2', 'flag_emoji']);
        $schoolPlans = ArmSubscriptionPlan::where('arm_subscription_plan_is_delete', 0)
            ->orderBy('arm_subscription_plan_id')
            ->get();

        return view('backend.members.bulk-import', compact('countries', 'schoolPlans'));
    }

    /**
     * Download ready-to-use Excel/CSV template for School Bulk Membership.
     */
    public function downloadBulkTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="iassw_school_bulk_import_template.csv"',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            fputs($out, "\xEF\xBB\xBF");
            fputcsv($out, ['School Name', 'IASSW Membership Number', 'Contact Person Name', 'Email Address']);
            fputcsv($out, ['University of Tokyo — School of Social Work', 'IASSW-JP-001', 'Prof. Kenji Takahashi', 'ktakahashi@example.jp']);
            fputcsv($out, ['Osaka Metropolitan University', 'IASSW-JP-002', 'Dr. Haruka Sato', 'hsato@example.jp']);
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Process uploaded Excel (.xlsx) or CSV school membership spreadsheet with 25% bulk discount.
     */
    public function processBulkImport(Request $request)
    {
        $request->validate([
            'import_file'     => 'required|file|mimes:csv,txt,xlsx|max:10240',
            'country_id'      => 'nullable|exists:countries,id',
            'arm_plan_id'     => 'required|integer',
            'discount_pct'    => 'required|numeric|min:0|max:100',
            'starts_at'       => 'required|date',
            'expires_at'      => 'required|date|after:starts_at',
            'create_logins'   => 'nullable|boolean',
            'send_welcome'    => 'nullable|boolean',
        ]);

        $plan = ArmSubscriptionPlan::findOrFail((int) $request->input('arm_plan_id'));
        $discountPct = (float) $request->input('discount_pct', 25);
        $baseAmount = (float) $plan->arm_subscription_plan_amount;
        $netFeePerSchool = round($baseAmount * (1 - ($discountPct / 100)), 2);

        $startsAt = Carbon::parse($request->input('starts_at'))->startOfDay();
        $expiresAt = Carbon::parse($request->input('expires_at'))->endOfDay();
        $countryId = $request->input('country_id') ?: null;
        $createLogins = $request->boolean('create_logins', true);
        $sendWelcome = $request->boolean('send_welcome', false);

        $file = $request->file('import_file');
        $ext = strtolower($file->getClientOriginalExtension());
        $rows = ($ext === 'xlsx')
            ? $this->parseXlsx($file->getRealPath())
            : $this->parseCsv($file->getRealPath());

        if (count($rows) < 2) {
            return back()->with('error', 'The uploaded file appears empty or has no data rows.');
        }

        // Map header columns flexibly
        $headerRow = array_map(fn ($h) => strtolower(trim((string) $h)), array_shift($rows));
        $colIdx = [
            'school' => $this->findCol($headerRow, ['school name', 'school', 'institution', 'institution name', 'organization']),
            'number' => $this->findCol($headerRow, ['iassw membership number', 'membership number', 'member id', 'membership id', 'id']),
            'contact' => $this->findCol($headerRow, ['contact person name', 'contact person', 'contact name', 'name', 'delegate']),
            'email'  => $this->findCol($headerRow, ['email address', 'email', 'contact email']),
        ];

        if ($colIdx['email'] === null) {
            return back()->with('error', 'Could not find an "Email Address" column in the header row.');
        }

        $created = 0;
        $updated = 0;
        $loginsCreated = 0;
        $emailsSent = 0;
        $skipped = 0;

        $maxUserId = (int) DB::table('iassw_arm_members')->max('arm_user_id');

        foreach ($rows as $row) {
            $email = trim(strtolower((string) ($row[$colIdx['email']] ?? '')));
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            $schoolName = trim((string) ($colIdx['school'] !== null ? ($row[$colIdx['school']] ?? '') : ''));
            $memNumber  = trim((string) ($colIdx['number'] !== null ? ($row[$colIdx['number']] ?? '') : ''));
            $contact    = trim((string) ($colIdx['contact'] !== null ? ($row[$colIdx['contact']] ?? '') : ''));
            $displayName = $contact !== '' ? ($schoolName !== '' ? "{$schoolName} ({$contact})" : $contact) : ($schoolName ?: $email);

            $existing = ArmMember::whereRaw('LOWER(arm_user_email) = ?', [$email])->first();
            $serializedPlan = serialize([(int) $plan->arm_subscription_plan_id]);

            $payload = [
                'arm_display_name'      => Str::limit($displayName, 248, ''),
                'arm_primary_status'    => 1,
                'arm_user_plan_ids'     => $serializedPlan,
                'country_id'            => $countryId ?: ($existing->country_id ?? null),
                'is_paid'               => true,
                'is_lifetime'           => false,
                'latest_plan_id'        => (int) $plan->arm_subscription_plan_id,
                'membership_started_at' => $startsAt,
                'membership_expires_at' => $expiresAt,
                'last_paid_amount'      => $netFeePerSchool,
                'last_payment_at'       => $startsAt,
                'membership_number'     => $memNumber !== '' ? $memNumber : ($existing->membership_number ?? null),
                'institution_name'      => $schoolName !== '' ? $schoolName : ($existing->institution_name ?? null),
                'bulk_discount_percent' => $discountPct,
            ];

            if ($existing) {
                $existing->update($payload);
                $member = $existing;
                $updated++;
            } else {
                $maxUserId++;
                $baseLogin = Str::slug($schoolName ?: $contact ?: explode('@', $email)[0]) ?: 'school';
                $login = Str::limit($baseLogin, 48, '');
                if (ArmMember::where('arm_user_login', $login)->exists()) {
                    $login = Str::limit($baseLogin, 40, '') . '_' . $maxUserId;
                }

                $member = ArmMember::create(array_merge($payload, [
                    'arm_user_id'                 => $maxUserId,
                    'arm_user_login'              => $login,
                    'arm_user_pass'               => Hash::make(Str::random(12)),
                    'arm_user_nicename'           => Str::limit($login, 48, ''),
                    'arm_user_email'              => $email,
                    'arm_user_url'                => '',
                    'arm_user_registered'         => now(),
                    'arm_user_activation_key'     => '',
                    'arm_user_status'             => 0,
                    'arm_user_type'               => 1,
                    'arm_secondary_status'        => 0,
                    'arm_user_suspended_plan_ids' => '',
                ]));
                $created++;
            }

            // Record discounted payment entry
            ArmPaymentLog::create([
                'arm_user_id'            => $member->arm_user_id,
                'arm_plan_id'            => (int) $plan->arm_subscription_plan_id,
                'arm_payment_gateway'    => 'bulk_school_import',
                'arm_payment_type'       => 'one_time',
                'arm_token'              => $memNumber ?: ('BULK-' . date('Y') . '-' . $member->arm_member_id),
                'arm_payer_email'        => $email,
                'arm_transaction_id'     => 'BULK-' . date('Ymd') . '-' . $member->arm_member_id,
                'arm_amount'             => $netFeePerSchool,
                'arm_currency'           => 'USD',
                'arm_transaction_status' => 'success',
                'arm_payment_date'       => $startsAt,
                'arm_created_date'       => now(),
            ]);

            // Create individual portal login account if requested
            $tempPassword = null;
            if ($createLogins) {
                $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
                if (!$user) {
                    $tempPassword = 'Iassw' . rand(1000, 9999) . '!';
                    User::create([
                        'name'     => Str::limit($contact ?: $schoolName ?: $email, 250, ''),
                        'email'    => $email,
                        'password' => Hash::make($tempPassword),
                        'role'     => 'member',
                    ]);
                    $loginsCreated++;
                }
            }

            // Send automated personalized welcome email if requested
            if ($sendWelcome) {
                try {
                    Mail::to($email)->send(new MemberWelcomeMail(
                        memberName: $contact ?: $schoolName ?: 'Member',
                        planName: $plan->arm_subscription_plan_name . " ({$discountPct}% Bulk Discount)",
                        membershipNumber: $member->membership_number ?: ('IASSW-' . $member->arm_member_id),
                        startsAt: $startsAt->format('d/m/y'),
                        expiresAt: $expiresAt->format('d/m/y'),
                        isLifetime: false,
                        loginEmail: $tempPassword ? $email : null,
                        tempPassword: $tempPassword,
                    ));
                    $emailsSent++;
                } catch (\Throwable $e) {
                    Log::warning("Bulk import welcome mail failed for {$email}: " . $e->getMessage());
                }
            }
        }

        $processed = $created + $updated;
        $totalNet = number_format($processed * $netFeePerSchool, 2);

        return redirect()->route('admin.members.bulk-import')
            ->with('ok', "Bulk import completed: {$created} created, {$updated} updated, {$loginsCreated} portal logins created, {$emailsSent} welcome emails sent, {$skipped} skipped. Net fee per school: \${$netFeePerSchool} ({$discountPct}% off \${$baseAmount}) — Total: \${$totalNet} USD.");
    }

    /**
     * List Member Bank/Wire Transfer Proofs uploaded via Member Portal (MOM Point 5).
     */
    public function wireProofsIndex(Request $request)
    {
        $status = $request->input('status', 'all');
        $query = MembershipWireProof::with(['plan', 'armMember', 'reviewer'])->orderByDesc('id');
        if ($status !== 'all' && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $proofs = $query->paginate(20)->withQueryString();
        $counts = [
            'all'      => MembershipWireProof::count(),
            'pending'  => MembershipWireProof::where('status', 'pending')->count(),
            'approved' => MembershipWireProof::where('status', 'approved')->count(),
            'rejected' => MembershipWireProof::where('status', 'rejected')->count(),
        ];

        $recentReminders = MembershipReminderLog::orderByDesc('sent_at')->limit(15)->get();

        return view('backend.members.wire-proofs', compact('proofs', 'counts', 'status', 'recentReminders'));
    }

    /**
     * Approve a Bank / Wire Transfer Proof and automatically activate/renew membership.
     */
    public function approveWireProof(Request $request, $id)
    {
        $proof = MembershipWireProof::with(['plan', 'armMember'])->findOrFail($id);
        if ($proof->status === 'approved') {
            return back()->with('ok', 'This wire transfer proof is already approved.');
        }

        $emailLower = trim(strtolower((string) $proof->member_email));
        $member = $proof->armMember ?: ($emailLower !== ''
            ? ArmMember::whereRaw('LOWER(arm_user_email) = ?', [$emailLower])->first()
            : null);

        $paymentDate = $proof->transfer_date ? Carbon::parse($proof->transfer_date) : now();
        $isRenewal = (bool) ($member && ($member->is_paid || !empty($member->membership_expires_at)));
        $validity = \App\Services\MembershipNumberService::calculateValidityDates(
            paymentDate: $paymentDate,
            plan: $proof->plan,
            existingExpiry: ($member && $member->membership_expires_at && $member->membership_expires_at->gt(now())) ? $member->membership_expires_at : null,
            years: 1,
            isRenewal: $isRenewal
        );
        $isLifetime = (bool) $validity['is_lifetime'];
        $baseStart  = $validity['starts_at'];
        $newExpiry  = $validity['expires_at'];

        $assignedNumber = $member ? trim((string) ($member->membership_number ?? '')) : '';
        if ($assignedNumber === '') {
            $assignedNumber = \App\Services\MembershipNumberService::generate(
                $proof->plan,
                $member?->country,
                $proof->plan->name ?? null
            );
        }

        if ($member) {
            $member->update([
                'arm_primary_status'    => 1,
                'is_paid'               => true,
                'is_lifetime'           => $isLifetime,
                'membership_number'     => $assignedNumber,
                'membership_started_at' => $member->membership_started_at ?: $baseStart,
                'membership_expires_at' => $newExpiry,
                'last_paid_amount'      => (float) $proof->amount,
                'last_payment_at'       => $paymentDate,
            ]);

            ArmPaymentLog::create([
                'arm_user_id'            => $member->arm_user_id,
                'arm_plan_id'            => (int) ($member->latest_plan_id ?: 0),
                'arm_payment_gateway'    => 'bank_wire_transfer',
                'arm_payment_type'       => $isLifetime ? 'one_time' : 'subscription',
                'arm_token'              => $proof->transaction_reference,
                'arm_payer_email'        => $proof->member_email,
                'arm_transaction_id'     => $proof->transaction_reference,
                'arm_amount'             => (float) $proof->amount,
                'arm_currency'           => $proof->currency ?: 'USD',
                'arm_transaction_status' => 'success',
                'arm_payment_date'       => $proof->transfer_date ?: now(),
                'arm_created_date'       => now(),
            ]);
        }

        // Also update active Portal Membership record if present
        if ($proof->user_id) {
            $portalMem = Membership::where('user_id', $proof->user_id)->orderByDesc('id')->first();
            if ($portalMem) {
                $portalMem->update([
                    'status'      => 'active',
                    'is_lifetime' => $isLifetime,
                    'expires_at'  => $newExpiry ? $newExpiry->toDateString() : null,
                ]);
            }
        }

        $proof->update([
            'status'        => 'approved',
            'reviewed_by'   => auth()->id(),
            'reviewed_at'   => now(),
            'admin_remarks' => $request->input('admin_remarks', 'Wire transfer verified and membership renewed.'),
        ]);

        // Send personalized confirmation email via dynamic EmailTemplate CMS
        try {
            if ($proof->member_email && filter_var($proof->member_email, FILTER_VALIDATE_EMAIL)) {
                $amountStr = rtrim(rtrim(number_format((float) $proof->amount, 2, '.', ''), '0'), '.');
                Mail::to($proof->member_email)->send(new MemberWelcomeMail(
                    memberName: $proof->member_name ?: 'Member',
                    planName: $proof->plan->name ?? 'IASSW Membership',
                    membershipNumber: $assignedNumber,
                    startsAt: $validity['cert_start_date']->format('d/m/y'),
                    expiresAt: $newExpiry ? $newExpiry->format('d/m/y') : null,
                    isLifetime: $isLifetime,
                    membershipPlanId: $proof->plan?->id,
                    countryName: $member?->country?->name ?? 'International',
                    institutionName: $member?->institution_name,
                    amountPaid: $amountStr,
                    currency: $proof->currency ?: 'USD',
                    validityPeriod: $validity['period_label'],
                    membershipYear: $validity['membership_year'],
                    durationLabel: $isLifetime ? 'Lifetime' : 'one year',
                    isRenewal: (bool) ($member && $member->is_paid),
                ));
            }
        } catch (\Throwable $e) {
            Log::warning('Wire approval confirmation mail failed: ' . $e->getMessage());
        }

        return back()->with('ok', "Wire transfer proof #{$proof->id} approved! Membership renewed through " . ($isLifetime ? 'Lifetime' : $newExpiry->format('d/m/y')) . '.');
    }

    /**
     * Reject a Bank / Wire Transfer Proof with remarks.
     */
    public function rejectWireProof(Request $request, $id)
    {
        $request->validate(['admin_remarks' => 'required|string|max:500']);
        $proof = MembershipWireProof::findOrFail($id);
        $proof->update([
            'status'        => 'rejected',
            'reviewed_by'   => auth()->id(),
            'reviewed_at'   => now(),
            'admin_remarks' => $request->input('admin_remarks'),
        ]);

        return back()->with('ok', "Wire transfer proof #{$proof->id} marked as rejected.");
    }

    /**
     * Run automated 30-day & 15-day renewal reminder sweep on demand from Admin.
     */
    public function runRenewalReminders(Request $request)
    {
        $dryRun = $request->boolean('dry_run', false);
        Artisan::call('membership:send-renewal-reminders', $dryRun ? ['--dry-run' => true] : []);
        $output = trim(Artisan::output());

        return back()->with('ok', $output ?: 'Renewal reminder check completed.');
    }

    /**
     * Admin view of any member's Official Joining Letter & Membership Certificate (MOM Point 8).
     */
    public function memberCertificate(Request $request, $id)
    {
        $docMode = strtolower(trim((string) $request->query('doc', 'both')));
        if (!in_array($docMode, ['cert', 'letter', 'both'], true)) {
            $docMode = 'both';
        }

        $member = ArmMember::with(['country', 'latestPlan'])->findOrFail($id);
        $plans = ArmSubscriptionPlan::pluck('arm_subscription_plan_name', 'arm_subscription_plan_id')->toArray();

        // Check linked Portal Membership by membership_number or email for exact plan & delegate info
        $memNum = trim((string) ($member->membership_number ?? ''));
        $emailLower = trim(strtolower((string) ($member->arm_user_email ?? '')));
        $portalMembership = null;
        if ($memNum !== '') {
            $portalMembership = Membership::with(['membershipPlan', 'country', 'application'])
                ->where('membership_number', $memNum)
                ->first();
        }
        if (!$portalMembership && $emailLower !== '') {
            $u = User::whereRaw('LOWER(email) = ?', [$emailLower])->first();
            if ($u) {
                $portalMembership = Membership::with(['membershipPlan', 'country', 'application'])
                    ->where('user_id', $u->id)
                    ->orderByDesc('id')
                    ->first();
            }
        }

        $pid = $member->latest_plan_id ?: ($member->effective_plan_ids[0] ?? null);
        $matchedPlan = $portalMembership?->membershipPlan;
        $planName = $matchedPlan?->name
            ?? (($pid && isset($plans[$pid])) ? $plans[$pid] : 'IASSW Membership');

        if (!$matchedPlan) {
            $matchedPlan = \App\Models\MembershipPlan::where('name', 'like', '%' . strtok($planName, ' ') . '%')->first();
        }
        if ($memNum === '') {
            $memNum = trim((string) ($portalMembership->membership_number ?? ''));
        }
        if ($memNum === '') {
            $memNum = \App\Services\MembershipNumberService::generate($matchedPlan, $member->country ?? $portalMembership?->country, $planName);
            $member->update(['membership_number' => $memNum]);
        }

        $rawStart = $portalMembership?->starts_at ?? $member->membership_started_at ?? $member->last_payment_at ?? $member->arm_user_registered ?? now();
        $rawStart = Carbon::parse($rawStart);
        $isLifetime = (bool) ($member->is_lifetime || ($portalMembership && $portalMembership->is_lifetime));
        $rawEndVal = $portalMembership?->expires_at ?? $member->membership_expires_at;
        $rawEnd = $isLifetime ? null : ($rawEndVal ? Carbon::parse($rawEndVal) : null);

        if ($isLifetime) {
            $periodLabel = 'Lifetime (Permanent Standing)';
            $memYear = 'Lifetime';
            $certStartLabel = $rawStart->format('d/m/y');
            $certEndLabel = 'Lifetime (Permanent Standing)';
        } elseif ($rawEnd) {
            if ($rawEnd->month === 12 && $rawEnd->day === 31) {
                $certStart = ($rawStart->month >= 10 && $rawEnd->year > $rawStart->year)
                    ? Carbon::create($rawStart->year + 1, 1, 1)
                    : Carbon::create($rawEnd->year, 1, 1);
                $yearsDiff = max(1, ($rawEnd->year - $certStart->year) + 1);
            } else {
                $certStart = $rawStart->copy();
                $yearsDiff = max(1, (int) round($certStart->diffInDays($rawEnd) / 365));
            }
            $yearWord = $yearsDiff === 1 ? 'one year' : "{$yearsDiff} years";
            $periodLabel = sprintf('%s to %s (%s)', $certStart->format('d/m/y'), $rawEnd->format('d/m/y'), $yearWord);
            $memYear = ($certStart->year === $rawEnd->year) ? (string) $rawEnd->year : ($certStart->year . '–' . $rawEnd->year);
            $certStartLabel = $certStart->format('d/m/y');
            $certEndLabel = $rawEnd->format('d/m/y');
        } else {
            $periodLabel = $rawStart->format('d/m/y');
            $memYear = (string) $rawStart->year;
            $certStartLabel = $rawStart->format('d/m/y');
            $certEndLabel = '—';
        }

        $memberName = trim((string) ($member->arm_display_name ?: ($portalMembership?->delegate_name ?: $member->arm_user_login)));
        $institutionName = $member->institution_name ?: ($portalMembership?->institution_name ?? null);
        $amountNum = $member->last_paid_amount
            ?? $portalMembership?->application?->applied_total_amount
            ?? $matchedPlan?->base_price
            ?? 0;
        $amountStr = rtrim(rtrim(number_format((float) $amountNum, 2, '.', ''), '0'), '.');

        $catHeading = \App\Services\MembershipNumberService::certificateCategoryHeading($planName);
        $catArticle = preg_match('/^[AEIOU]/i', $catHeading) ? 'is an' : 'is a';
        $tplVars = [
            'member_name'       => $memberName,
            'membership_number' => $memNum,
            'plan_name'         => $planName,
            'category_heading'  => $catHeading,
            'category_article'  => $catArticle,
            'institution_name'  => $institutionName ?? '',
            'country_name'      => $member->country->name ?? ($portalMembership?->country?->name ?? 'International'),
            'amount_paid'       => $amountStr,
            'currency'          => 'USD',
            'duration_label'    => $isLifetime ? 'Lifetime' : 'one year',
            'membership_year'   => $memYear,
            'valid_from'        => $certStartLabel,
            'valid_until'       => $certEndLabel,
            'validity_period'   => $periodLabel,
            'payment_date'      => $rawStart->format('d/m/y'),
            'portal_url'        => url('/members/portal'),
            'certificate_url'   => url('/members/portal/certificate'),
            'site_url'          => 'www.iassw-aiets.org',
        ];
        $certTpl = \App\Models\EmailTemplate::resolveFor('membership_certificate', $matchedPlan?->id);
        $certBodyHtml = $certTpl ? $certTpl->render($tplVars)['body'] : null;
        $tpl = \App\Models\EmailTemplate::resolveFor('membership_welcome', $matchedPlan?->id);
        $letterHtml = $tpl ? $tpl->render($tplVars)['body'] : null;

        $certData = [
            'member_name'       => $memberName,
            'institution_name'  => $institutionName,
            'membership_number' => $memNum,
            'plan_name'         => $planName,
            'category_heading'  => $catHeading,
            'country_name'      => $member->country->name ?? ($portalMembership?->country?->name ?? 'International'),
            'starts_at'         => $certStartLabel,
            'expires_at'        => $certEndLabel,
            'period_label'      => $periodLabel,
            'membership_year'   => $memYear,
            'amount_paid'       => $amountStr,
            'currency'          => 'USD',
            'issued_on'         => $rawStart->format('d/m/y'),
            'is_lifetime'       => $isLifetime,
            'cert_body_html'    => $certBodyHtml,
            'letter_html'       => $letterHtml,
            'default_mode'      => $docMode,
        ];

        return view('frontend.member_certificate', compact('certData'));
    }

    /**
     * Generate and stream the Official 2-Page IASSW Membership Invoice PDF for any member.
     */
    public function memberInvoicePdf(Request $request, $id)
    {
        $member = ArmMember::with(['country', 'latestPlan'])->findOrFail($id);
        $plans = ArmSubscriptionPlan::pluck('arm_subscription_plan_name', 'arm_subscription_plan_id')->toArray();

        $memNum = trim((string) ($member->membership_number ?? ''));
        $emailLower = trim(strtolower((string) ($member->arm_user_email ?? '')));
        $portalMembership = null;
        if ($memNum !== '') {
            $portalMembership = Membership::with(['membershipPlan', 'country', 'application'])
                ->where('membership_number', $memNum)
                ->first();
        }
        if (!$portalMembership && $emailLower !== '') {
            $u = User::whereRaw('LOWER(email) = ?', [$emailLower])->first();
            if ($u) {
                $portalMembership = Membership::with(['membershipPlan', 'country', 'application'])
                    ->where('user_id', $u->id)
                    ->orderByDesc('id')
                    ->first();
            }
        }

        $pid = $member->latest_plan_id ?: ($member->effective_plan_ids[0] ?? null);
        $matchedPlan = $portalMembership?->membershipPlan;
        $planName = $matchedPlan?->name
            ?? (($pid && isset($plans[$pid])) ? $plans[$pid] : 'IASSW Membership');

        $targetYear = (int) date('Y') + ((int) date('n') >= 10 ? 1 : 0);
        $memberName = trim((string) ($member->arm_display_name ?: ($portalMembership?->delegate_name ?: $member->arm_user_login)));
        $amountNum = $member->last_paid_amount
            ?? $portalMembership?->application?->applied_total_amount
            ?? $matchedPlan?->base_price
            ?? 0;

        $invoiceData = [
            'member_name'         => $memberName,
            'institution_name'    => $member->institution_name ?: ($portalMembership?->institution_name ?? ''),
            'country_name'        => $member->country->name ?? ($portalMembership?->country?->name ?? 'International'),
            'membership_number'   => $memNum ?: ('IASSW-' . $member->arm_member_id),
            'invoice_number'      => 'IASSWS-' . $targetYear . '-' . $member->arm_member_id,
            'invoice_date'        => now()->format('d/m/y'),
            'due_date'            => '31/03/' . substr((string) $targetYear, -2),
            'invoice_amount'      => (string) $amountNum,
            'plan_name'           => $planName,
            'membership_year'     => (string) $targetYear,
            'invoice_period_line' => "January 1 to December 31, {$targetYear}",
            'login_url'           => url('/member/login'),
            'login_email'         => $member->arm_user_email ?: 'member@iassw-aiets.org',
            'temp_password'       => 'Use your portal password (or Reset Password on login page)',
            'help_url'            => url('/members/faq'),
        ];

        $pdfBytes = \App\Services\InvoicePdfService::generate($invoiceData);
        $filename = \App\Services\InvoicePdfService::filename($invoiceData);

        return response($pdfBytes, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    private function findCol(array $headers, array $candidates): ?int
    {
        foreach ($candidates as $cand) {
            foreach ($headers as $idx => $h) {
                if ($h === $cand || str_contains($h, $cand)) {
                    return $idx;
                }
            }
        }
        return null;
    }

    private function parseCsv(string $path): array
    {
        $rows = [];
        if (($fh = fopen($path, 'r')) !== false) {
            while (($data = fgetcsv($fh)) !== false) {
                if (!empty($data) && isset($data[0])) {
                    $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]);
                }
                if (count(array_filter($data, fn ($v) => trim((string) $v) !== '')) > 0) {
                    $rows[] = $data;
                }
            }
            fclose($fh);
        }
        return $rows;
    }

    private function parseXlsx(string $path): array
    {
        $rows = [];
        if (!class_exists(\ZipArchive::class)) {
            return $rows;
        }
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return $rows;
        }

        $shared = [];
        if (($ssXml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $sx = @simplexml_load_string($ssXml);
            if ($sx) {
                foreach ($sx->si as $si) {
                    $text = '';
                    if (isset($si->t)) {
                        $text = (string) $si->t;
                    } elseif (isset($si->r)) {
                        foreach ($si->r as $r) {
                            $text .= (string) $r->t;
                        }
                    }
                    $shared[] = $text;
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheetXml === false) {
            return $rows;
        }

        $sx = @simplexml_load_string($sheetXml);
        if (!$sx || !isset($sx->sheetData->row)) {
            return $rows;
        }

        foreach ($sx->sheetData->row as $r) {
            $rowVals = [];
            foreach ($r->c as $c) {
                $ref = (string) $c['r'];
                preg_match('/^([A-Z]+)/', $ref, $cm);
                $colNum = 0;
                foreach (str_split($cm[1] ?? 'A') as $ch) {
                    $colNum = $colNum * 26 + (ord($ch) - 64);
                }
                $colIdx = max(0, $colNum - 1);
                $type = (string) $c['t'];
                $val = (string) $c->v;
                if ($type === 's') {
                    $val = $shared[(int) $val] ?? '';
                } elseif ($type === 'inlineStr' && isset($c->is->t)) {
                    $val = (string) $c->is->t;
                }
                while (count($rowVals) < $colIdx) {
                    $rowVals[] = '';
                }
                $rowVals[$colIdx] = $val;
            }
            if (count(array_filter($rowVals, fn ($v) => trim((string) $v) !== '')) > 0) {
                $rows[] = $rowVals;
            }
        }

        return $rows;
    }
}
