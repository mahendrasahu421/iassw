<?php

namespace App\Services;

use App\Models\ArmMember;
use App\Models\Country;
use App\Models\Membership;
use App\Models\MembershipPlan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MembershipNumberService
{
    /**
     * IASSW 5 Official Regions:
     * 1 = Africa (ASSWA)
     * 2 = Asia and the Pacific (APASWE)
     * 3 = Europe (EASSW)
     * 4 = Latin America (ALAEITS)
     * 5 = North America and the Caribbean (NACASSW)
     */
    private const AFRICA_ISO3 = [
        'DZA','AGO','BEN','BWA','BFA','BDI','CPV','CMR','CAF','TCD','COM','COG','COD','CIV','DJI','EGY',
        'GNQ','ERI','SWZ','ETH','GAB','GMB','GHA','GIN','GNB','KEN','LSO','LBR','LBY','MDG','MWI','MLI',
        'MRT','MUS','MYT','MAR','MOZ','NAM','NER','NGA','REU','RWA','SHN','STP','SEN','SYC','SLE','SOM',
        'ZAF','SSD','SDN','TZA','TGO','TUN','UGA','ESH','ZMB','ZWE',
    ];

    private const ASIA_PACIFIC_ISO3 = [
        'AFG','ARM','AUS','AZE','BHR','BGD','BTN','BRN','KHM','CHN','CXR','CCK','COK','FJI','PYF','GEO',
        'GUM','HKG','IND','IDN','IRN','IRQ','ISR','JPN','JOR','KAZ','KIR','PRK','KOR','KWT','KGZ','LAO',
        'LBN','MAC','MYS','MDV','MHL','FSM','MNG','MMR','NRU','NPL','NCL','NZL','NIU','NFK','MNP','OMN',
        'PAK','PLW','PSE','PNG','PHL','PCN','QAT','WSM','SAU','SGP','SLB','LKA','SYR','TWN','TJK','THA',
        'TLS','TKL','TON','TKM','TUV','ARE','UZB','VUT','VNM','WLF','YEM','SRL',
    ];

    private const EUROPE_ISO3 = [
        'ALA','ALB','AND','AUT','BLR','BEL','BIH','BGR','HRV','CYP','CZE','DNK','EST','FRO','FIN','FRA',
        'DEU','GIB','GRC','GGY','VAT','HUN','ISL','IRL','IMN','ITA','JEY','LVA','LIE','LTU','LUX','MLT',
        'MDA','MCO','MNE','NLD','MKD','NOR','POL','PRT','ROU','RUS','SMR','SRB','SVK','SVN','ESP','SJM',
        'SWE','CHE','TUR','UKR','GBR','XKX',
    ];

    private const LATIN_AMERICA_ISO3 = [
        'ARG','BLZ','BOL','BRA','CHL','COL','CRI','ECU','SLV','FLK','GUF','GTM','GUY','HND','MEX','NIC',
        'PAN','PRY','PER','SUR','URY','VEN',
    ];

    private const NORTH_AMERICA_CARIBBEAN_ISO3 = [
        'AIA','ATG','ABW','BHS','BRB','BMU','BES','VGB','CAN','CYM','CUB','CUW','DMA','DOM','GRL','GRD',
        'GLP','HTI','JAM','MTQ','MSR','PRI','BLM','KNA','LCA','MAF','SPM','VCT','SXM','TTO','TCA','USA',
        'VIR',
    ];

    /**
     * Resolve IASSW Membership Category Code (1..5):
     * 1 = School, 2 = Individual, 3 = Individual Life, 4 = Affiliate, 5 = Student
     */
    public static function resolveCategoryCode(?MembershipPlan $plan = null, ?string $planNameFallback = null): int
    {
        $slug = strtolower(trim((string) ($plan->slug ?? '')));
        $name = strtolower(trim((string) ($plan->name ?? $planNameFallback ?? '')));
        $haystack = $slug . ' ' . $name;

        if (str_contains($haystack, 'student')) {
            return 5;
        }
        if (str_contains($haystack, 'affiliate')) {
            return 4;
        }
        if (str_contains($haystack, 'life') || ($plan && ($plan->billing_frequency ?? '') === 'lifetime')) {
            return 3;
        }
        if (str_contains($haystack, 'individual')) {
            return 2;
        }
        if (str_contains($haystack, 'school') || str_contains($haystack, 'institution')) {
            return 1;
        }

        // Fall back to plan ID if in 1..5
        if ($plan && $plan->id >= 1 && $plan->id <= 5) {
            return (int) $plan->id;
        }

        return 2;
    }

    /**
     * Resolve IASSW Region Code (1..5) from a Country model or ISO3 code.
     */
    public static function resolveRegionCode(?Country $country = null, ?string $iso3Fallback = null): int
    {
        $iso3 = strtoupper(trim((string) ($country->iso3 ?? $iso3Fallback ?? '')));

        if (in_array($iso3, self::AFRICA_ISO3, true)) {
            return 1;
        }
        if (in_array($iso3, self::ASIA_PACIFIC_ISO3, true)) {
            return 2;
        }
        if (in_array($iso3, self::EUROPE_ISO3, true)) {
            return 3;
        }
        if (in_array($iso3, self::LATIN_AMERICA_ISO3, true)) {
            return 4;
        }
        if (in_array($iso3, self::NORTH_AMERICA_CARIBBEAN_ISO3, true)) {
            return 5;
        }

        return 5; // Safe default if unknown country
    }

    /**
     * Resolve 3-letter uppercase country code (ISO3, e.g. USA, IND, GBR, ZAF).
     */
    public static function resolveCountryIso3(?Country $country = null, ?string $fallback = null): string
    {
        $iso3 = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($country->iso3 ?? '')));
        if (strlen($iso3) === 3) {
            return $iso3;
        }
        $iso2 = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($country->iso2 ?? '')));
        if ($iso2 !== '') {
            return str_pad($iso2, 3, 'X');
        }
        $fb = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($fallback ?? '')));
        if (strlen($fb) >= 3) {
            return substr($fb, 0, 3);
        }
        return 'INT';
    }

    /**
     * Generate a guaranteed-unique automated IASSW membership number in the official format:
     *   {SEQ:03d}-{CATEGORY_CODE}-{REGION_CODE}-{ISO3}
     * Example: 038-5-5-USA (Student Member #38, Category 5 = Student, Region 5 = North America, USA)
     */
    public static function generate(?MembershipPlan $plan = null, ?Country $country = null, ?string $planNameFallback = null): string
    {
        $catCode = self::resolveCategoryCode($plan, $planNameFallback);
        $iso3    = self::resolveCountryIso3($country);
        $regCode = self::resolveRegionCode($country, $iso3);
        $suffix  = sprintf('-%d-%d-%s', $catCode, $regCode, $iso3);

        // Find highest existing numeric prefix matching this category+region+country across both tables
        $maxSeq = 0;

        $existingMemberships = Membership::withTrashed()
            ->where('membership_number', 'like', '%' . $suffix)
            ->pluck('membership_number');

        foreach ($existingMemberships as $code) {
            if (preg_match('/^(\d+)-/', (string) $code, $m)) {
                $maxSeq = max($maxSeq, (int) $m[1]);
            }
        }

        try {
            $existingArm = DB::table('iassw_arm_members')
                ->where('membership_number', 'like', '%' . $suffix)
                ->pluck('membership_number');
            foreach ($existingArm as $code) {
                if (preg_match('/^(\d+)-/', (string) $code, $m)) {
                    $maxSeq = max($maxSeq, (int) $m[1]);
                }
            }
        } catch (\Throwable $e) {
            // Ignore if column unavailable in minimal test setups
        }

        $seq = $maxSeq + 1;

        do {
            $candidate = sprintf('%03d%s', $seq, $suffix);
            $existsInMemberships = Membership::withTrashed()
                ->where('membership_number', $candidate)
                ->exists();
            $existsInArm = false;
            try {
                $existsInArm = ArmMember::where('membership_number', $candidate)->exists();
            } catch (\Throwable $e) {
                // ignore
            }
            $seq++;
        } while ($existsInMemberships || $existsInArm);

        return $candidate;
    }

    /**
     * Calculate official IASSW membership validity dates:
     * - Lifetime plans: expires_at = null, is_lifetime = true.
     * - RENEWALS ONLY ($isRenewal === true):
     *   • Payment ON OR AFTER 1 October of year Y (e.g. >= 1 Oct 2026) → valid until 31 December of year Y + years
     *     (e.g. 1 January 2027 to 31 December 2027 for a 1-year renewal).
     *   • Payment BEFORE 1 October of year Y (Jan 1 – Sep 30) → if existing active expiry is still in the future,
     *     extend by +$years from existing expiry; otherwise rolling +$years from payment date.
     *   • Early renewal whose existing expiry is already >= computed 31 Dec expiry stacks +$years full calendar years.
     * - NEW / FIRST-TIME MEMBERSHIPS ($isRenewal === false):
     *   • Standard rolling term from payment date (+$years year(s), e.g. 30 Sep 2026 → 30 Sep 2027).
     */
    public static function calculateValidityDates(
        ?Carbon $paymentDate = null,
        ?MembershipPlan $plan = null,
        ?Carbon $existingExpiry = null,
        int $years = 1,
        bool $isRenewal = false
    ): array {
        $payDate = ($paymentDate ? $paymentDate->copy() : now())->startOfDay();
        $years   = max(1, $years);

        $billingFreq  = strtolower((string) ($plan->billing_frequency ?? ''));
        $durationType = strtolower((string) ($plan->duration_type ?? ''));
        $planSlug     = strtolower((string) ($plan->slug ?? ''));
        $isLifetime   = ($billingFreq === 'lifetime' || $durationType === 'lifetime' || str_contains($planSlug, 'life'));

        if ($isLifetime) {
            return [
                'starts_at'       => $payDate,
                'expires_at'      => null,
                'cert_start_date' => $payDate,
                'is_lifetime'     => true,
                'period_label'    => 'Lifetime (Permanent Standing)',
                'membership_year' => 'Lifetime',
            ];
        }

        if ($isRenewal) {
            // October 1 cutoff rule applies ONLY to Renewals:
            // Renewal payment on or after 1 October of year Y -> valid until 31 December of year (Y + years)
            if ($payDate->month >= 10) {
                $certStartYear = $payDate->year + 1;
                $expiryYear    = $payDate->year + $years;
                $certStart     = Carbon::create($certStartYear, 1, 1)->startOfDay();
                $expiresAt     = Carbon::create($expiryYear, 12, 31)->endOfDay();

                if ($existingExpiry && $existingExpiry->gte($expiresAt->copy()->startOfDay())) {
                    $nextStartYear = $existingExpiry->copy()->addDay()->year;
                    $certStart     = Carbon::create($nextStartYear, 1, 1)->startOfDay();
                    $expiresAt     = Carbon::create($nextStartYear + $years - 1, 12, 31)->endOfDay();
                }
            } elseif ($existingExpiry && $existingExpiry->gt($payDate)) {
                $certStart = $existingExpiry->copy()->addDay()->startOfDay();
                $expiresAt = $existingExpiry->copy()->addYears($years)->endOfDay();
            } else {
                $certStart = $payDate->copy();
                $expiresAt = $payDate->copy()->addYears($years)->endOfDay();
            }
        } else {
            // Brand-new membership: full rolling term from payment date (+$years year(s))
            $certStart = $payDate->copy();
            $expiresAt = $payDate->copy()->addYears($years)->endOfDay();
        }

        $yearWord = $years === 1 ? 'one year' : "{$years} years";
        $periodLabel = sprintf(
            '%s to %s (%s)',
            $certStart->format('d/m/y'),
            $expiresAt->format('d/m/y'),
            $yearWord
        );
        $yearLabel = ($certStart->year === $expiresAt->year)
            ? (string) $expiresAt->year
            : ($certStart->year . '–' . $expiresAt->year);

        return [
            'starts_at'       => $payDate,
            'expires_at'      => $expiresAt,
            'cert_start_date' => $certStart,
            'is_lifetime'     => false,
            'period_label'    => $periodLabel,
            'membership_year' => $yearLabel,
        ];
    }

    /**
     * Format uppercase certificate category heading matching Rashmi's official certificate style.
     */
    public static function certificateCategoryHeading(?string $planName): string
    {
        $low = strtolower(trim((string) $planName));
        if (str_contains($low, 'student')) {
            return 'INDIVIDUAL STUDENT MEMBER';
        }
        if (str_contains($low, 'life')) {
            return 'INDIVIDUAL LIFE MEMBER';
        }
        if (str_contains($low, 'school')) {
            return 'SCHOOL MEMBER';
        }
        if (str_contains($low, 'affiliate')) {
            return 'AFFILIATE MEMBER';
        }
        if (str_contains($low, 'individual')) {
            return 'INDIVIDUAL MEMBER';
        }
        return strtoupper(trim((string) $planName)) ?: 'IASSW MEMBER';
    }
}
