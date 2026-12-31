<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class EmailTemplate extends Model
{
    public const STANDARD_VARIABLES = [
        'member_name'       => 'Full name of the member or primary contact',
        'membership_number' => 'Automated IASSW Membership Number (e.g. 038-5-5-USA)',
        'plan_name'         => 'Membership Category / Plan Name (e.g. Student Membership)',
        'category_heading'  => 'Uppercase Certificate Category (e.g. INDIVIDUAL STUDENT MEMBER)',
        'category_article'  => 'Grammar article before category ("is an" or "is a")',
        'institution_name'  => 'University, School, or Organisation Name',
        'country_name'      => 'Member Country Name',
        'amount_paid'       => 'Amount Paid (e.g. 20)',
        'currency'          => 'Payment Currency (e.g. USD)',
        'duration_label'    => 'Duration wording (e.g. one year / Lifetime)',
        'membership_year'   => 'Covered Membership Year(s) (e.g. 2027)',
        'valid_from'        => 'Membership Start Date (e.g. 1 January 2027)',
        'valid_until'       => 'Membership Expiry Date (e.g. 31 December 2027)',
        'validity_period'   => 'Full period text (e.g. 1 January 2027 to 31 December 2027 (one year))',
        'payment_date'      => 'Date of payment / confirmation letter date',
        'days_remaining'    => 'Days remaining until renewal (for reminder emails)',
        'login_email'       => 'Member Portal Login Email',
        'temp_password'     => 'Temporary Password (for newly provisioned accounts)',
        'invoice_number'    => 'Invoice Number (e.g. IASSWS-2027-156)',
        'invoice_amount'    => 'Invoice Amount (e.g. 345)',
        'invoice_date'      => 'Invoice Issue Date (e.g. 09/12/26)',
        'due_date'          => 'Invoice Due Date (e.g. 31/03/27)',
        'invoice_url'       => 'Direct URL to view / download Invoice PDF',
        'login_url'         => 'Direct Member Login Page URL',
        'help_url'          => 'Membership Renewal Help / FAQ Guide URL',
        'portal_url'        => 'Direct link to Member Dashboard (/members/portal)',
        'certificate_url'   => 'Direct link to printable Certificate & Confirmation Letter',
        'renew_url'         => 'Direct link to Membership Renewal page',
        'site_url'          => 'Main IASSW website URL (www.iassw-aiets.org)',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'email_category_id',
        'membership_plan_id',
        'subject',
        'body_html',
        'description',
        'available_variables',
        'is_active',
        'is_system',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'available_variables' => 'array',
        'is_active'           => 'boolean',
        'is_system'           => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        try {
            Cache::forget('iassw_email_templates_all_v1');
            Cache::forget('sidebar_email_tpl_count');
        } catch (\Throwable $e) {
            // ignore
        }
    }

    public function emailCategory(): BelongsTo
    {
        return $this->belongsTo(EmailCategory::class, 'email_category_id');
    }

    public function membershipPlan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    /**
     * Resolve an active template by slug, automatically preferring a plan-specific variant when available.
     */
    public static function resolveFor(string $slug, ?int $planId = null): ?self
    {
        try {
            if (!Schema::hasTable('email_templates')) {
                return null;
            }
            $all = Cache::remember('iassw_email_templates_all_v1', 600, fn () => static::with('emailCategory')->where('is_active', true)->get());

            if ($planId) {
                // 1. Exact plan match with matching slug prefix (e.g. membership_welcome_student linked to plan 5)
                $planMatch = $all->first(fn (self $t) => (int) $t->membership_plan_id === $planId
                    && ($t->slug === $slug || str_starts_with($t->slug, $slug . '_')));
                if ($planMatch) {
                    return $planMatch;
                }
            }

            // 2. Exact slug match (global default)
            $exact = $all->first(fn (self $t) => $t->slug === $slug);
            if ($exact) {
                return $exact;
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    /**
     * Render subject and HTML body by replacing {{variable}} merge tags cleanly.
     */
    public function render(array $variables = []): array
    {
        $defaults = [
            'site_url'        => 'www.iassw-aiets.org',
            'portal_url'      => url('/members/portal'),
            'certificate_url' => url('/members/portal/certificate'),
            'renew_url'       => url('/members/join'),
            'invoice_url'     => url('/members/portal/next-year-invoice'),
            'login_url'       => url('/member/login'),
            'help_url'        => url('/members/faq'),
            'payment_date'    => now()->format('d/m/y'),
            'invoice_date'    => now()->format('d/m/y'),
        ];

        $merged = array_merge($defaults, $variables);

        $replaceFn = function (string $text) use ($merged): string {
            return preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', function ($m) use ($merged) {
                $key = $m[1];
                if (!array_key_exists($key, $merged) || $merged[$key] === null) {
                    return '';
                }
                return (string) $merged[$key];
            }, $text);
        };

        $renderedBody = $replaceFn((string) $this->body_html);
        // Ensure relative signature/logo paths become absolute URLs for email clients (Gmail/Outlook)
        $renderedBody = str_replace('src="/images/', 'src="' . rtrim(url('/images'), '/') . '/', $renderedBody);

        return [
            'subject' => $replaceFn((string) $this->subject),
            'body'    => $renderedBody,
        ];
    }

    /**
     * Sample variable values for Admin Live Preview & Test Send.
     */
    public static function sampleVariables(): array
    {
        return [
            'member_name'       => 'Emryn Lessie',
            'membership_number' => '038-5-5-USA',
            'plan_name'         => 'Student Membership',
            'category_heading'  => 'INDIVIDUAL STUDENT MEMBER',
            'category_article'  => 'is an',
            'institution_name'  => 'School of Social Work',
            'country_name'      => 'United States',
            'amount_paid'       => '20',
            'currency'          => 'USD',
            'duration_label'    => 'one year',
            'membership_year'   => '2027',
            'valid_from'        => '1 January 2027',
            'valid_until'       => '31 December 2027',
            'validity_period'   => '1 January 2027 to 31 December 2027 (one year)',
            'payment_date'      => now()->format('d/m/y'),
            'days_remaining'    => '15',
            'login_email'       => 'gmathbor@monmouth.edu',
            'temp_password'     => 'Iassw@2027',
            'invoice_number'    => 'IASSWS-2027-156',
            'invoice_amount'    => '345',
            'invoice_date'      => now()->format('d/m/y'),
            'due_date'          => '31/03/' . substr((string) ((int) date('Y') + 1), -2),
            'invoice_url'       => url('/members/portal/next-year-invoice'),
            'login_url'         => url('/member/login'),
            'help_url'          => url('/members/faq'),
            'portal_url'        => url('/members/portal'),
            'certificate_url'   => url('/members/portal/certificate'),
            'renew_url'         => url('/members/join'),
            'site_url'          => 'www.iassw-aiets.org',
        ];
    }

    /**
     * Determine whether this template uses the IASSW blue-banner Invoice email wrapper.
     */
    public function isInvoiceLayout(): bool
    {
        return str_contains(strtolower((string) $this->slug), 'invoice');
    }
}
