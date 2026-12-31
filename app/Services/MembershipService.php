<?php

namespace App\Services;

use App\Models\ArmMember;
use App\Models\ArmPaymentLog;
use App\Models\ArmSubscriptionPlan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MembershipService
{
    /**
     * World Bank GDP Tiers Definitions.
     */
    public const TIERS = [
        'LT5K' => [
            'code' => 'LT5K',
            'name' => 'Tier 1 - Low Income',
            'threshold' => 'GDP < $5,000 USD',
            'desc' => 'Economies with gross domestic product per capita under $5,000 USD based on World Bank data.',
            'badge_color' => '#10b981',
            'badge_bg' => '#ecfdf5',
        ],
        'B5K10K' => [
            'code' => 'B5K10K',
            'name' => 'Tier 2 - Middle Income',
            'threshold' => 'GDP $5,000 - $10,000 USD',
            'desc' => 'Economies with gross domestic product per capita between $5,000 and $10,000 USD.',
            'badge_color' => '#f59e0b',
            'badge_bg' => '#fffbeb',
        ],
        'GT10K' => [
            'code' => 'GT10K',
            'name' => 'Tier 3 - High Income',
            'threshold' => 'GDP > $10,000 USD',
            'desc' => 'Economies with gross domestic product per capita exceeding $10,000 USD.',
            'badge_color' => '#3b82f6',
            'badge_bg' => '#eff6ff',
        ],
    ];

    /**
     * The 5 Official Membership Categories with Rules & Voting Rights.
     */
    public const CATEGORIES = [
        'school' => [
            'slug' => 'school',
            'name' => 'School / Institutional Membership',
            'tag' => 'Institutional',
            'for_who' => 'University faculties, colleges, departments, and tertiary schools delivering accredited social work education.',
            'voting_rights' => 'Institutional Voting Rights (1 official institutional delegate vote)',
            'billing' => 'Annual (Renews every calendar year)',
            'icon' => 'fa fa-university',
            'color' => '#0c4c81',
            'plans' => [
                'LT5K'   => ['code' => 'IMA', 'name' => 'School Membership (LT5K)', 'plan_id' => 11, 'amount' => 60],
                'B5K10K' => ['code' => 'IMB', 'name' => 'School Membership (B5K10K)', 'plan_id' => 12, 'amount' => 115],
                'GT10K'  => ['code' => 'IMC', 'name' => 'School Membership (GT10K)', 'plan_id' => 13, 'amount' => 345],
            ],
            'benefits' => [
                'Official Institutional Membership Certificate & Global Accreditation Recognition',
                'Institutional Voting Rights in IASSW General Assemblies and Executive Board Elections',
                'Eligibility to apply for IASSW Small Grants & International Project Funds (up to $10,000 USD)',
                'Discounted World Conference (SWESD) and regional congress registration for affiliated faculty',
                'Listing in the official IASSW International Directory of Social Work Schools',
                'Participation in global curriculum standards consultations and UN advocacy bodies',
            ],
            'rules' => 'Open to any university, tertiary department, or recognized faculty providing social work education. Requires naming 1 official voting contact and departmental verification.',
        ],
        'individual' => [
            'slug' => 'individual',
            'name' => 'Individual Annual Membership',
            'tag' => 'Educator / Practitioner',
            'for_who' => 'Individual social work educators, professors, lecturers, researchers, and professional practitioners worldwide.',
            'voting_rights' => 'Individual Annual Voting Rights (1 vote per member in assemblies & elections)',
            'billing' => 'Annual (Valid Jan 1 to Dec 31)',
            'icon' => 'fa fa-user-graduate',
            'color' => '#0284c7',
            'plans' => [
                'LT5K'   => ['code' => 'IM1', 'name' => 'Individual Membership (LT5K)', 'plan_id' => 2, 'amount' => 20],
                'B5K10K' => ['code' => 'IM2', 'name' => 'Individual Membership (B5K10K)', 'plan_id' => 3, 'amount' => 35],
                'GT10K'  => ['code' => 'IM3', 'name' => 'Individual Membership (GT10K)', 'plan_id' => 4, 'amount' => 50],
            ],
            'benefits' => [
                'Annual voting rights in all general assemblies, resolutions and board elections',
                'Exclusive access to IASSW digital library, member directory, and archival webinars',
                'Participation in 10 International Special Interest Groups (SIGs)',
                'Eligibility for prestigious IASSW honours and international academic awards',
                'Significant discount on IASSW world congress and regional conference tickets',
            ],
            'rules' => 'Must be active in social work education, training, research or professional practice. Renews annually before 31st December.',
        ],
        'life' => [
            'slug' => 'life',
            'name' => 'Individual Life Membership',
            'tag' => 'Lifetime Fellowship',
            'for_who' => 'Distinguished social work educators, scholars, and practitioners seeking permanent affiliation without annual renewal.',
            'voting_rights' => 'Permanent Lifetime Voting Rights',
            'billing' => 'One-time Payment (Lifetime access, no renewal)',
            'icon' => 'fa fa-gem',
            'color' => '#8b5cf6',
            'plans' => [
                'LT5K'   => ['code' => 'IM4', 'name' => 'Individual Life Membership (LT5K)', 'plan_id' => 5, 'amount' => 250],
                'B5K10K' => ['code' => 'IM5', 'name' => 'Individual Life Membership (B5K10K)', 'plan_id' => 6, 'amount' => 500],
                'GT10K'  => ['code' => 'IM6', 'name' => 'Individual Life Membership (GT10K)', 'plan_id' => 7, 'amount' => 1000],
            ],
            'benefits' => [
                'Permanent Lifetime Membership with zero future annual dues or renewal fees',
                'Permanent voting ballot in all general assemblies and leadership elections',
                'Special listing in the IASSW Honor Roll of Life Members',
                'Lifetime access to all scholarly publications, resources, and conferences discounts',
                'Distinctive Life Member Certificate of Honor',
            ],
            'rules' => 'One-time investment. Non-transferable. Valid for the lifetime of the member.',
        ],
        'affiliate' => [
            'slug' => 'affiliate',
            'name' => 'Affiliate Membership',
            'tag' => 'Organization / NGO',
            'for_who' => 'Non-governmental organizations (NGOs), regional associations, accreditation agencies, and allied bodies.',
            'voting_rights' => 'Consultative / Non-voting Affiliate Status',
            'billing' => 'Annual (Renews every calendar year)',
            'icon' => 'fa fa-hands-helping',
            'color' => '#059669',
            'plans' => [
                'LT5K'   => ['code' => 'IM7', 'name' => 'Affiliate Membership (LT5K)', 'plan_id' => 8, 'amount' => 60],
                'B5K10K' => ['code' => 'IM8', 'name' => 'Affiliate Membership (B5K10K)', 'plan_id' => 9, 'amount' => 115],
                'GT10K'  => ['code' => 'IM9', 'name' => 'Affiliate Membership (GT10K)', 'plan_id' => 10, 'amount' => 345],
            ],
            'benefits' => [
                'Official recognition as an IASSW Global Partner & Affiliate Body',
                'Co-sponsorship of regional events, webinars, and educational seminars',
                'Joint advocacy collaborations at the United Nations (ECOSOC & UNGSW)',
                'Member rates for organizational representatives at conferences',
            ],
            'rules' => 'For non-educational institutions, professional associations, and non-profits dedicated to social development.',
        ],
        'student' => [
            'slug' => 'student',
            'name' => 'Student Membership',
            'tag' => 'Emerging Scholar',
            'for_who' => 'Undergraduate, Master’s, and Doctoral (Ph.D.) students currently enrolled in social work or related social sciences.',
            'voting_rights' => 'Student Affiliate Access (Non-voting)',
            'billing' => 'Annual Flat Rate ($20 across all countries)',
            'icon' => 'fa fa-graduation-cap',
            'color' => '#d97706',
            'plans' => [
                'ALL' => ['code' => 'IMS', 'name' => 'Student Membership', 'plan_id' => 14, 'amount' => 20],
            ],
            'benefits' => [
                'Specially discounted flat rate ($20/year) regardless of home nation',
                'Access to international student networks, research webinars, and seminars',
                'Discounted student pass to IASSW World Conferences and Student Congress',
                'Full access to the IASSW electronic library and journal archives',
            ],
            'rules' => 'Must submit valid proof of current student status (Student ID card, enrollment letter, or faculty advisor confirmation).',
        ],
    ];

    /**
     * Comprehensive List of World Bank Countries with GDP Tiers.
     * LT5K: GDP < $5,000 | B5K10K: GDP $5,000 - $10,000 | GT10K: GDP > $10,000
     */
    public static function getCountries(): array
    {
        return [
            // Tier 1: LT5K (Low Income / GDP < $5,000)
            'AF' => ['name' => 'Afghanistan', 'tier' => 'LT5K'],
            'BD' => ['name' => 'Bangladesh', 'tier' => 'LT5K'],
            'BJ' => ['name' => 'Benin', 'tier' => 'LT5K'],
            'BT' => ['name' => 'Bhutan', 'tier' => 'LT5K'],
            'BF' => ['name' => 'Burkina Faso', 'tier' => 'LT5K'],
            'BI' => ['name' => 'Burundi', 'tier' => 'LT5K'],
            'KH' => ['name' => 'Cambodia', 'tier' => 'LT5K'],
            'CM' => ['name' => 'Cameroon', 'tier' => 'LT5K'],
            'CF' => ['name' => 'Central African Republic', 'tier' => 'LT5K'],
            'TD' => ['name' => 'Chad', 'tier' => 'LT5K'],
            'CD' => ['name' => 'Congo, Dem. Rep.', 'tier' => 'LT5K'],
            'CI' => ['name' => "Cote d'Ivoire", 'tier' => 'LT5K'],
            'EG' => ['name' => 'Egypt', 'tier' => 'LT5K'],
            'ER' => ['name' => 'Eritrea', 'tier' => 'LT5K'],
            'ET' => ['name' => 'Ethiopia', 'tier' => 'LT5K'],
            'GM' => ['name' => 'Gambia', 'tier' => 'LT5K'],
            'GH' => ['name' => 'Ghana', 'tier' => 'LT5K'],
            'GN' => ['name' => 'Guinea', 'tier' => 'LT5K'],
            'HT' => ['name' => 'Haiti', 'tier' => 'LT5K'],
            'HN' => ['name' => 'Honduras', 'tier' => 'LT5K'],
            'IN' => ['name' => 'India', 'tier' => 'LT5K'],
            'ID' => ['name' => 'Indonesia', 'tier' => 'LT5K'],
            'KE' => ['name' => 'Kenya', 'tier' => 'LT5K'],
            'LA' => ['name' => 'Laos', 'tier' => 'LT5K'],
            'LR' => ['name' => 'Liberia', 'tier' => 'LT5K'],
            'MG' => ['name' => 'Madagascar', 'tier' => 'LT5K'],
            'MW' => ['name' => 'Malawi', 'tier' => 'LT5K'],
            'ML' => ['name' => 'Mali', 'tier' => 'LT5K'],
            'MR' => ['name' => 'Mauritania', 'tier' => 'LT5K'],
            'MA' => ['name' => 'Morocco', 'tier' => 'LT5K'],
            'MZ' => ['name' => 'Mozambique', 'tier' => 'LT5K'],
            'MM' => ['name' => 'Myanmar', 'tier' => 'LT5K'],
            'NP' => ['name' => 'Nepal', 'tier' => 'LT5K'],
            'NI' => ['name' => 'Nicaragua', 'tier' => 'LT5K'],
            'NE' => ['name' => 'Niger', 'tier' => 'LT5K'],
            'NG' => ['name' => 'Nigeria', 'tier' => 'LT5K'],
            'PK' => ['name' => 'Pakistan', 'tier' => 'LT5K'],
            'PG' => ['name' => 'Papua New Guinea', 'tier' => 'LT5K'],
            'PH' => ['name' => 'Philippines', 'tier' => 'LT5K'],
            'RW' => ['name' => 'Rwanda', 'tier' => 'LT5K'],
            'SN' => ['name' => 'Senegal', 'tier' => 'LT5K'],
            'SL' => ['name' => 'Sierra Leone', 'tier' => 'LT5K'],
            'SO' => ['name' => 'Somalia', 'tier' => 'LT5K'],
            'LK' => ['name' => 'Sri Lanka', 'tier' => 'LT5K'],
            'SD' => ['name' => 'Sudan', 'tier' => 'LT5K'],
            'TZ' => ['name' => 'Tanzania', 'tier' => 'LT5K'],
            'TG' => ['name' => 'Togo', 'tier' => 'LT5K'],
            'UG' => ['name' => 'Uganda', 'tier' => 'LT5K'],
            'UZ' => ['name' => 'Uzbekistan', 'tier' => 'LT5K'],
            'VN' => ['name' => 'Vietnam', 'tier' => 'LT5K'],
            'YE' => ['name' => 'Yemen', 'tier' => 'LT5K'],
            'ZM' => ['name' => 'Zambia', 'tier' => 'LT5K'],
            'ZW' => ['name' => 'Zimbabwe', 'tier' => 'LT5K'],

            // Tier 2: B5K10K (Middle Income / GDP $5,000 - $10,000)
            'AL' => ['name' => 'Albania', 'tier' => 'B5K10K'],
            'AM' => ['name' => 'Armenia', 'tier' => 'B5K10K'],
            'AZ' => ['name' => 'Azerbaijan', 'tier' => 'B5K10K'],
            'BY' => ['name' => 'Belarus', 'tier' => 'B5K10K'],
            'BO' => ['name' => 'Bolivia', 'tier' => 'B5K10K'],
            'BA' => ['name' => 'Bosnia and Herzegovina', 'tier' => 'B5K10K'],
            'BW' => ['name' => 'Botswana', 'tier' => 'B5K10K'],
            'BR' => ['name' => 'Brazil', 'tier' => 'B5K10K'],
            'CO' => ['name' => 'Colombia', 'tier' => 'B5K10K'],
            'DO' => ['name' => 'Dominican Republic', 'tier' => 'B5K10K'],
            'EC' => ['name' => 'Ecuador', 'tier' => 'B5K10K'],
            'SV' => ['name' => 'El Salvador', 'tier' => 'B5K10K'],
            'FJ' => ['name' => 'Fiji', 'tier' => 'B5K10K'],
            'GE' => ['name' => 'Georgia', 'tier' => 'B5K10K'],
            'GT' => ['name' => 'Guatemala', 'tier' => 'B5K10K'],
            'IQ' => ['name' => 'Iraq', 'tier' => 'B5K10K'],
            'JM' => ['name' => 'Jamaica', 'tier' => 'B5K10K'],
            'JO' => ['name' => 'Jordan', 'tier' => 'B5K10K'],
            'KZ' => ['name' => 'Kazakhstan', 'tier' => 'B5K10K'],
            'MK' => ['name' => 'North Macedonia', 'tier' => 'B5K10K'],
            'PY' => ['name' => 'Paraguay', 'tier' => 'B5K10K'],
            'PE' => ['name' => 'Peru', 'tier' => 'B5K10K'],
            'RS' => ['name' => 'Serbia', 'tier' => 'B5K10K'],
            'ZA' => ['name' => 'South Africa', 'tier' => 'B5K10K'],
            'TH' => ['name' => 'Thailand', 'tier' => 'B5K10K'],
            'TN' => ['name' => 'Tunisia', 'tier' => 'B5K10K'],
            'TR' => ['name' => 'Turkey', 'tier' => 'B5K10K'],
            'UA' => ['name' => 'Ukraine', 'tier' => 'B5K10K'],

            // Tier 3: GT10K (High Income / GDP > $10,000)
            'AR' => ['name' => 'Argentina', 'tier' => 'GT10K'],
            'AU' => ['name' => 'Australia', 'tier' => 'GT10K'],
            'AT' => ['name' => 'Austria', 'tier' => 'GT10K'],
            'BE' => ['name' => 'Belgium', 'tier' => 'GT10K'],
            'CA' => ['name' => 'Canada', 'tier' => 'GT10K'],
            'CL' => ['name' => 'Chile', 'tier' => 'GT10K'],
            'CN' => ['name' => 'China', 'tier' => 'GT10K'],
            'CR' => ['name' => 'Costa Rica', 'tier' => 'GT10K'],
            'HR' => ['name' => 'Croatia', 'tier' => 'GT10K'],
            'CY' => ['name' => 'Cyprus', 'tier' => 'GT10K'],
            'CZ' => ['name' => 'Czech Republic', 'tier' => 'GT10K'],
            'DK' => ['name' => 'Denmark', 'tier' => 'GT10K'],
            'EE' => ['name' => 'Estonia', 'tier' => 'GT10K'],
            'FI' => ['name' => 'Finland', 'tier' => 'GT10K'],
            'FR' => ['name' => 'France', 'tier' => 'GT10K'],
            'DE' => ['name' => 'Germany', 'tier' => 'GT10K'],
            'GR' => ['name' => 'Greece', 'tier' => 'GT10K'],
            'HK' => ['name' => 'Hong Kong', 'tier' => 'GT10K'],
            'HU' => ['name' => 'Hungary', 'tier' => 'GT10K'],
            'IS' => ['name' => 'Iceland', 'tier' => 'GT10K'],
            'IE' => ['name' => 'Ireland', 'tier' => 'GT10K'],
            'IL' => ['name' => 'Israel', 'tier' => 'GT10K'],
            'IT' => ['name' => 'Italy', 'tier' => 'GT10K'],
            'JP' => ['name' => 'Japan', 'tier' => 'GT10K'],
            'KR' => ['name' => 'Korea, Rep. (South)', 'tier' => 'GT10K'],
            'KW' => ['name' => 'Kuwait', 'tier' => 'GT10K'],
            'LV' => ['name' => 'Latvia', 'tier' => 'GT10K'],
            'LT' => ['name' => 'Lithuania', 'tier' => 'GT10K'],
            'LU' => ['name' => 'Luxembourg', 'tier' => 'GT10K'],
            'MY' => ['name' => 'Malaysia', 'tier' => 'GT10K'],
            'MT' => ['name' => 'Malta', 'tier' => 'GT10K'],
            'MX' => ['name' => 'Mexico', 'tier' => 'GT10K'],
            'NL' => ['name' => 'Netherlands', 'tier' => 'GT10K'],
            'NZ' => ['name' => 'New Zealand', 'tier' => 'GT10K'],
            'NO' => ['name' => 'Norway', 'tier' => 'GT10K'],
            'OM' => ['name' => 'Oman', 'tier' => 'GT10K'],
            'PA' => ['name' => 'Panama', 'tier' => 'GT10K'],
            'PL' => ['name' => 'Poland', 'tier' => 'GT10K'],
            'PT' => ['name' => 'Portugal', 'tier' => 'GT10K'],
            'QA' => ['name' => 'Qatar', 'tier' => 'GT10K'],
            'RO' => ['name' => 'Romania', 'tier' => 'GT10K'],
            'SA' => ['name' => 'Saudi Arabia', 'tier' => 'GT10K'],
            'SG' => ['name' => 'Singapore', 'tier' => 'GT10K'],
            'SK' => ['name' => 'Slovakia', 'tier' => 'GT10K'],
            'SI' => ['name' => 'Slovenia', 'tier' => 'GT10K'],
            'ES' => ['name' => 'Spain', 'tier' => 'GT10K'],
            'SE' => ['name' => 'Sweden', 'tier' => 'GT10K'],
            'CH' => ['name' => 'Switzerland', 'tier' => 'GT10K'],
            'TW' => ['name' => 'Taiwan', 'tier' => 'GT10K'],
            'AE' => ['name' => 'United Arab Emirates', 'tier' => 'GT10K'],
            'GB' => ['name' => 'United Kingdom', 'tier' => 'GT10K'],
            'US' => ['name' => 'United States', 'tier' => 'GT10K'],
            'UY' => ['name' => 'Uruguay', 'tier' => 'GT10K'],
        ];
    }

    /**
     * Get GDP Tier for a given country ISO code or name.
     */
    public static function getCountryTier(string $countryCodeOrName): string
    {
        $countries = self::getCountries();
        $code = strtoupper(trim($countryCodeOrName));

        if (isset($countries[$code])) {
            return $countries[$code]['tier'];
        }

        foreach ($countries as $cCode => $info) {
            if (strcasecmp($info['name'], $countryCodeOrName) === 0) {
                return $info['tier'];
            }
        }

        return 'GT10K'; // Default fallback
    }

    /**
     * Resolve Plan details for a given category and country.
     */
    public static function resolvePlan(string $categorySlug, string $countryCodeOrName): ?array
    {
        $categories = self::CATEGORIES;
        if (!isset($categories[$categorySlug])) {
            return null;
        }

        $cat = $categories[$categorySlug];

        if ($categorySlug === 'student') {
            return array_merge($cat['plans']['ALL'], [
                'category_slug' => $categorySlug,
                'category_name' => $cat['name'],
                'tier'          => 'ALL',
                'tier_name'     => 'Standard Flat Rate',
            ]);
        }

        $tier = self::getCountryTier($countryCodeOrName);
        $planData = $cat['plans'][$tier] ?? ($cat['plans']['GT10K'] ?? null);

        if (!$planData) {
            return null;
        }

        return array_merge($planData, [
            'category_slug' => $categorySlug,
            'category_name' => $cat['name'],
            'tier'          => $tier,
            'tier_name'     => self::TIERS[$tier]['name'] ?? $tier,
        ]);
    }

    /**
     * Process and register a new membership application.
     */
    public static function registerApplication(array $data): array
    {
        $categorySlug = $data['category'] ?? 'individual';
        $country = $data['country'] ?? 'US';
        $plan = self::resolvePlan($categorySlug, $country);
        $planId = $plan['plan_id'] ?? 2;
        $amount = $plan['amount'] ?? 20;

        $displayName = trim($data['display_name'] ?? ($data['first_name'] . ' ' . ($data['last_name'] ?? '')));
        $email = trim(strtolower($data['user_email']));
        $username = trim($data['user_login'] ?? Str::slug($displayName) . '_' . rand(100, 999));

        // Check if user login already exists, generate alternative
        if (ArmMember::where('arm_user_login', $username)->exists()) {
            $username = Str::slug($displayName) . '_' . time();
        }

        // Unique Synthetic User ID
        $maxUserId = (int) DB::table('iassw_arm_members')->max('arm_user_id') + 1;

        // Create Member
        $member = ArmMember::create([
            'arm_user_id'                 => $maxUserId,
            'arm_user_login'              => $username,
            'arm_user_pass'               => bcrypt($data['password'] ?? Str::random(12)),
            'arm_user_nicename'           => Str::slug($displayName),
            'arm_user_email'              => $email,
            'arm_user_url'                => $data['institution_url'] ?? '',
            'arm_user_registered'         => now(),
            'arm_user_activation_key'     => Str::random(24),
            'arm_user_status'             => 0,
            'arm_display_name'            => $displayName,
            'arm_user_type'               => 1,
            'arm_primary_status'          => 1, // Active application
            'arm_secondary_status'        => 0,
            'arm_user_plan_ids'           => serialize([$planId]),
            'arm_user_suspended_plan_ids' => '',
        ]);

        // Generate Invoice & Reference Number
        $invoiceRef = 'INV-IASSW-' . date('Y') . '-' . str_pad($member->arm_member_id, 5, '0', STR_PAD_LEFT);
        $applicationRef = 'APP-' . date('Y') . '-' . strtoupper(Str::random(6));

        // Create Payment / Invoice Log
        $paymentType = $data['payment_method'] ?? 'bank_wire';
        $status = ($paymentType === 'card') ? 'success' : 'pending';

        ArmPaymentLog::create([
            'arm_invoice_id'              => $invoiceRef,
            'arm_user_id'                 => $maxUserId,
            'arm_first_name'              => $data['first_name'] ?? $displayName,
            'arm_last_name'               => $data['last_name'] ?? '',
            'arm_plan_id'                 => $planId,
            'arm_old_plan_id'             => 0,
            'arm_payment_gateway'         => $paymentType,
            'arm_payment_type'            => ($plan['category_slug'] === 'life') ? 'one_time' : 'subscription',
            'arm_token'                   => $applicationRef,
            'arm_payer_email'             => $email,
            'arm_receiver_email'          => 'invoicing@iassw-aiets.org',
            'arm_transaction_id'          => 'TXN-' . strtoupper(Str::random(10)),
            'arm_transaction_payment_type'=> $paymentType,
            'arm_transaction_status'      => $status,
            'arm_payment_date'            => now(),
            'arm_payment_mode'            => 'manual',
            'arm_payment_cycle'           => 1,
            'arm_bank_name'               => $data['institution_name'] ?? '',
            'arm_account_name'            => $displayName,
            'arm_additional_info'         => json_encode([
                'institution'   => $data['institution_name'] ?? '',
                'department'    => $data['department'] ?? '',
                'country'       => $country,
                'tier'          => $plan['tier'],
                'plan_code'     => $plan['code'],
                'phone'         => $data['phone'] ?? '',
                'po_reference'  => $data['po_reference'] ?? '',
                'comments'      => $data['comments'] ?? '',
            ]),
            'arm_payment_transfer_mode'   => 'online',
            'arm_amount'                  => $amount,
            'arm_currency'                => 'USD',
            'arm_extra_vars'              => '',
            'arm_response_text'           => 'Application submitted successfully',
            'arm_coupon_code'             => '',
            'arm_coupon_discount'         => 0,
            'arm_coupon_discount_type'    => '',
            'arm_coupon_on_each_subscriptions' => 0,
            'arm_is_post_payment'         => 0,
            'arm_paid_post_id'            => 0,
            'arm_is_gift_payment'         => 0,
            'arm_is_trial'                => 0,
            'arm_display_log'             => 1,
            'arm_created_date'            => now(),
        ]);

        return [
            'member'          => $member,
            'plan'            => $plan,
            'invoice_ref'     => $invoiceRef,
            'application_ref' => $applicationRef,
            'amount'          => $amount,
            'payment_method'  => $paymentType,
            'status'          => $status,
        ];
    }
}
