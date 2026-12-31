<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArmMember;
use App\Models\ArmSubscriptionPlan;
use App\Models\Content;
use App\Models\Country;
use App\Models\MembershipApplication;
use App\Models\MembershipPlan;
use App\Models\MembershipWireProof;
use App\Models\WpPost;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    private const ARM_SUCCESS_STATUSES = ['success', 'completed', 'paid', '1'];
    private const PORTAL_SUCCESS_STATUSES = ['completed', 'paid', 'success'];

    public function index(Request $request)
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('manage_dashboard')) {
            if ($user->hasPermission('manage_posts')) {
                return redirect()->route('admin.news.index');
            }
            if ($user->hasPermission('manage_members')) {
                return redirect()->route('admin.members.index');
            }
            if ($user->hasPermission('manage_emails')) {
                return redirect()->route('admin.email-templates.index');
            }
            if ($user->hasPermission('manage_cms')) {
                return redirect()->route('admin.content.index', 'history');
            }
            if ($user->hasPermission('manage_menus')) {
                return redirect()->route('admin.menus.index');
            }
            if ($user->hasPermission('manage_roles')) {
                return redirect()->route('admin.roles.index');
            }
            if ($user->hasPermission('manage_users')) {
                return redirect()->route('admin.users.index');
            }
            if ($user->hasPermission('manage_settings')) {
                return redirect()->route('admin.settings.index');
            }
            if ($user->hasPermission('deploy_runner')) {
                return redirect()->route('admin.deploy.runner');
            }
            abort(403, 'Access Denied: You do not have permission to access the Admin Panel.');
        }

        $types = config('cms');
        $counts = Content::selectRaw('type, count(*) as count')->groupBy('type')->pluck('count', 'type')->toArray();
        $basePostTypes = ['post', 'articles', 'announcements'];
        $newsCount = WpPost::whereIn('post_type', $basePostTypes)->where('post_status', 'publish')->count();
        $totalNewsCount = WpPost::whereIn('post_type', $basePostTypes)->whereIn('post_status', ['publish', 'draft', 'pending', 'future'])->count();

        // Top KPI Metrics (Client-focused: Posts, Members, Revenue, Active Paid & Renewals)
        $totalMembersCount = ArmMember::count();
        $activeMembersCount = ArmMember::where('arm_primary_status', 1)->count();
        $paidMembersCount = ArmMember::paid()->count();
        $activePaidMembersCount = ArmMember::activePaid()->count();
        $lifetimeMembersCount = ArmMember::lifetime()->count();
        $expiringSoonCount = ArmMember::expiringWithinDays(30)->count();
        $expiredMembersCount = ArmMember::expired()->count();
        $countriesCovered = ArmMember::whereNotNull('country_id')->distinct('country_id')->count('country_id');

        $pendingAppsCount = MembershipApplication::whereIn('status', ['under_review', 'pending_payment'])->count();
        $pendingWireProofsCount = Schema::hasTable('membership_wire_proofs')
            ? MembershipWireProof::where('status', 'pending')->count()
            : 0;
        $pendingReviewsCount = $pendingAppsCount + $pendingWireProofsCount;

        // Lifetime & Current Year verified revenue (ARMember + Portal combined)
        $currentYear = (int) date('Y');
        $armRevTotals = DB::table('iassw_arm_payment_log')
            ->whereIn(DB::raw('LOWER(TRIM(arm_transaction_status))'), self::ARM_SUCCESS_STATUSES)
            ->selectRaw('COUNT(*) as txns, COALESCE(SUM(arm_amount), 0) as total')
            ->first();
        $portalRevTotals = DB::table('membership_payments')
            ->whereIn(DB::raw('LOWER(status)'), self::PORTAL_SUCCESS_STATUSES)
            ->selectRaw('COUNT(*) as txns, COALESCE(SUM(amount), 0) as total')
            ->first();

        $totalRevenueUsd = (float) ($armRevTotals->total ?? 0) + (float) ($portalRevTotals->total ?? 0);
        $paidTransactionsCount = (int) ($armRevTotals->txns ?? 0) + (int) ($portalRevTotals->txns ?? 0);

        $armYrRev = (float) DB::table('iassw_arm_payment_log')
            ->whereIn(DB::raw('LOWER(TRIM(arm_transaction_status))'), self::ARM_SUCCESS_STATUSES)
            ->whereRaw('YEAR(COALESCE(NULLIF(arm_payment_date, "1970-01-01 00:00:00"), arm_created_date)) = ?', [$currentYear])
            ->sum('arm_amount');
        $portalYrRev = (float) DB::table('membership_payments')
            ->whereIn(DB::raw('LOWER(status)'), self::PORTAL_SUCCESS_STATUSES)
            ->whereRaw('YEAR(COALESCE(paid_at, created_at)) = ?', [$currentYear])
            ->sum('amount');
        $currentYearRevenueUsd = $armYrRev + $portalYrRev;

        // Dynamic filter dropdown options from DB (zero static lists)
        $armYears = DB::table('iassw_arm_payment_log')
            ->whereIn(DB::raw('LOWER(TRIM(arm_transaction_status))'), self::ARM_SUCCESS_STATUSES)
            ->selectRaw('DISTINCT YEAR(COALESCE(NULLIF(arm_payment_date, "1970-01-01 00:00:00"), arm_created_date)) as yr')
            ->pluck('yr')
            ->filter(fn ($y) => (int) $y >= 2015)
            ->map(fn ($y) => (int) $y);
        $portalYears = DB::table('membership_payments')
            ->whereIn(DB::raw('LOWER(status)'), self::PORTAL_SUCCESS_STATUSES)
            ->selectRaw('DISTINCT YEAR(COALESCE(paid_at, created_at)) as yr')
            ->pluck('yr')
            ->filter(fn ($y) => (int) $y >= 2015)
            ->map(fn ($y) => (int) $y);
        $availableYears = $armYears->merge($portalYears)->push($currentYear)->unique()->sortDesc()->values()->all();

        $filterCountries = Country::withCount('members')
            ->having('members_count', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'iso2', 'flag_emoji']);

        $filterPlans = MembershipPlan::orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        // Initial analytics payload (default: current year monthly breakdown)
        $initialAnalytics = $this->buildAnalyticsData($request);

        // Real dynamic database records for dashboard activity preview
        $recentPosts = WpPost::whereIn('post_type', $basePostTypes)
            ->where('post_status', 'publish')
            ->orderByDesc('post_date')
            ->take(5)
            ->get();
        $recentMembers = ArmMember::with(['country', 'latestPlan'])
            ->orderByDesc('arm_member_id')
            ->take(5)
            ->get();
        $armPlansMap = ArmSubscriptionPlan::pluck('arm_subscription_plan_name', 'arm_subscription_plan_id')->toArray();

        return view('backend.dashboard', compact(
            'types',
            'counts',
            'newsCount',
            'totalNewsCount',
            'totalMembersCount',
            'activeMembersCount',
            'paidMembersCount',
            'activePaidMembersCount',
            'lifetimeMembersCount',
            'expiringSoonCount',
            'expiredMembersCount',
            'countriesCovered',
            'pendingAppsCount',
            'pendingWireProofsCount',
            'pendingReviewsCount',
            'totalRevenueUsd',
            'currentYearRevenueUsd',
            'paidTransactionsCount',
            'currentYear',
            'availableYears',
            'filterCountries',
            'filterPlans',
            'initialAnalytics',
            'recentPosts',
            'recentMembers',
            'armPlansMap'
        ));
    }

    /**
     * Live AJAX endpoint for filtered Dashboard Revenue & Membership Charts.
     */
    public function analytics(Request $request)
    {
        if (!auth()->user()?->hasPermission('manage_dashboard')) {
            abort(403, 'Permission Denied');
        }

        return response()->json($this->buildAnalyticsData($request));
    }

    /**
     * Build dynamic revenue, transaction volume, plan distribution, top countries, and standing analytics.
     */
    private function buildAnalyticsData(Request $request): array
    {
        $period = strtolower(trim((string) $request->input('period', 'this_year')));
        if (!in_array($period, ['this_year', 'all_years', 'last_12_months', 'last_30_days', 'year', 'custom'], true)) {
            $period = 'this_year';
        }

        $selectedYear = (int) $request->input('year', date('Y'));
        if ($selectedYear < 2015 || $selectedYear > ((int) date('Y') + 2)) {
            $selectedYear = (int) date('Y');
        }

        $countryId = $request->filled('country_id') && is_numeric($request->input('country_id'))
            ? (int) $request->input('country_id')
            : null;

        $membershipPlanId = $request->filled('membership_plan_id') && is_numeric($request->input('membership_plan_id'))
            ? (int) $request->input('membership_plan_id')
            : null;

        // Resolve matching ARMember plan IDs via DB foreign key relationship (membership_plan_id)
        $armPlanIdsForFilter = null;
        if ($membershipPlanId) {
            $armPlanIdsForFilter = ArmSubscriptionPlan::where('membership_plan_id', $membershipPlanId)
                ->pluck('arm_subscription_plan_id')
                ->all();
        }

        // Determine date boundaries and bucket granularity (daily / monthly / yearly)
        $startAt = null;
        $endAt = null;
        $granularity = 'monthly';
        $periodLabel = 'Year ' . date('Y') . ' (Monthly)';

        if ($period === 'this_year') {
            $y = (int) date('Y');
            $startAt = Carbon::create($y, 1, 1)->startOfDay();
            $endAt = Carbon::create($y, 12, 31)->endOfDay();
            $granularity = 'monthly';
            $periodLabel = "Year {$y} (Monthly)";
        } elseif ($period === 'year') {
            $startAt = Carbon::create($selectedYear, 1, 1)->startOfDay();
            $endAt = Carbon::create($selectedYear, 12, 31)->endOfDay();
            $granularity = 'monthly';
            $periodLabel = "Year {$selectedYear} (Monthly)";
        } elseif ($period === 'last_12_months') {
            $startAt = now()->subMonths(11)->startOfMonth();
            $endAt = now()->endOfDay();
            $granularity = 'monthly';
            $periodLabel = 'Last 12 Months';
        } elseif ($period === 'last_30_days') {
            $startAt = now()->subDays(29)->startOfDay();
            $endAt = now()->endOfDay();
            $granularity = 'daily';
            $periodLabel = 'Last 30 Days (Daily)';
        } elseif ($period === 'custom') {
            try {
                $startAt = $request->filled('date_from')
                    ? Carbon::parse($request->input('date_from'))->startOfDay()
                    : now()->startOfYear();
                $endAt = $request->filled('date_to')
                    ? Carbon::parse($request->input('date_to'))->endOfDay()
                    : now()->endOfDay();
                if ($endAt->lt($startAt)) {
                    [$startAt, $endAt] = [$endAt->copy()->startOfDay(), $startAt->copy()->endOfDay()];
                }
            } catch (\Throwable $e) {
                $startAt = now()->startOfYear();
                $endAt = now()->endOfDay();
            }
            $daysDiff = $startAt->diffInDays($endAt);
            $granularity = $daysDiff <= 45 ? 'daily' : ($daysDiff <= 730 ? 'monthly' : 'yearly');
            $periodLabel = $startAt->format('d/m/y') . ' – ' . $endAt->format('d/m/y');
        } else {
            // all_years
            $granularity = 'yearly';
            $periodLabel = 'All Years (Yearly Trend)';
        }

        // Preload DB plan lookup maps (by ID)
        $planMeta = MembershipPlan::pluck('name', 'id')->all();
        $armPlanRows = ArmSubscriptionPlan::with('membershipPlan')->get()->keyBy('arm_subscription_plan_id');

        // 1. Query ARMember successful payments with filters
        $armDateExpr = 'COALESCE(NULLIF(p.arm_payment_date, "1970-01-01 00:00:00"), p.arm_created_date)';
        $armQuery = DB::table('iassw_arm_payment_log as p')
            ->leftJoin('iassw_arm_members as m', 'm.arm_user_id', '=', 'p.arm_user_id')
            ->leftJoin('countries as c', 'c.id', '=', 'm.country_id')
            ->whereIn(DB::raw('LOWER(TRIM(p.arm_transaction_status))'), self::ARM_SUCCESS_STATUSES);

        if ($startAt && $endAt) {
            $armQuery->whereRaw("{$armDateExpr} BETWEEN ? AND ?", [$startAt->toDateTimeString(), $endAt->toDateTimeString()]);
        }
        if ($countryId) {
            $armQuery->where('m.country_id', $countryId);
        }
        if ($membershipPlanId !== null) {
            if (!empty($armPlanIdsForFilter)) {
                $armQuery->whereIn('p.arm_plan_id', $armPlanIdsForFilter);
            } else {
                $armQuery->whereRaw('1 = 0');
            }
        }

        $armPayments = $armQuery->selectRaw("
            p.arm_log_id,
            p.arm_amount as amount,
            p.arm_plan_id,
            {$armDateExpr} as paid_dt,
            m.country_id,
            c.name as country_name,
            c.flag_emoji as country_flag
        ")->get();

        // 2. Query Portal successful payments with filters
        $portalDateExpr = 'COALESCE(mp.paid_at, mp.created_at)';
        $portalQuery = DB::table('membership_payments as mp')
            ->join('membership_applications as ma', 'ma.id', '=', 'mp.membership_application_id')
            ->leftJoin('countries as c', 'c.id', '=', 'ma.country_id')
            ->whereIn(DB::raw('LOWER(mp.status)'), self::PORTAL_SUCCESS_STATUSES);

        if ($startAt && $endAt) {
            $portalQuery->whereRaw("{$portalDateExpr} BETWEEN ? AND ?", [$startAt->toDateTimeString(), $endAt->toDateTimeString()]);
        }
        if ($countryId) {
            $portalQuery->where('ma.country_id', $countryId);
        }
        if ($membershipPlanId !== null) {
            $portalQuery->where('ma.membership_plan_id', $membershipPlanId);
        }

        $portalPayments = $portalQuery->selectRaw("
            mp.id,
            mp.amount,
            ma.membership_plan_id,
            {$portalDateExpr} as paid_dt,
            ma.country_id,
            c.name as country_name,
            c.flag_emoji as country_flag
        ")->get();

        // 3. Build time-series buckets (Revenue USD & Paid Transaction Count)
        $bucketRevenue = [];
        $bucketCount = [];
        $bucketLabels = [];

        if ($granularity === 'daily' && $startAt && $endAt) {
            $cursor = $startAt->copy()->startOfDay();
            while ($cursor->lte($endAt)) {
                $k = $cursor->format('Y-m-d');
                $bucketLabels[$k] = $cursor->format('M d');
                $bucketRevenue[$k] = 0.0;
                $bucketCount[$k] = 0;
                $cursor->addDay();
            }
        } elseif ($granularity === 'monthly' && $startAt && $endAt) {
            $cursor = $startAt->copy()->startOfMonth();
            $endMonth = $endAt->copy()->startOfMonth();
            while ($cursor->lte($endMonth)) {
                $k = $cursor->format('Y-m');
                $bucketLabels[$k] = $cursor->format($startAt->year === $endAt->year ? 'M' : 'M Y');
                $bucketRevenue[$k] = 0.0;
                $bucketCount[$k] = 0;
                $cursor->addMonth();
            }
        }

        // Accumulators for Plan Breakdown & Top Countries
        $planRevenue = [];
        $planCount = [];
        $countryRevenue = [];
        $countryCount = [];
        $totalRev = 0.0;
        $totalTxns = 0;

        $ingest = function (?string $dtStr, float $amt, string $planName, ?string $cName) use (
            $granularity,
            &$bucketLabels,
            &$bucketRevenue,
            &$bucketCount,
            &$planRevenue,
            &$planCount,
            &$countryRevenue,
            &$countryCount,
            &$totalRev,
            &$totalTxns
        ) {
            $totalRev += $amt;
            $totalTxns++;

            if ($dtStr && $dtStr !== '1970-01-01 00:00:00') {
                try {
                    $dt = Carbon::parse($dtStr);
                    if ($dt->year >= 2015) {
                        $key = match ($granularity) {
                            'daily'  => $dt->format('Y-m-d'),
                            'yearly' => $dt->format('Y'),
                            default  => $dt->format('Y-m'),
                        };
                        if (!isset($bucketRevenue[$key])) {
                            $bucketRevenue[$key] = 0.0;
                            $bucketCount[$key] = 0;
                            $bucketLabels[$key] = $granularity === 'yearly'
                                ? $key
                                : ($granularity === 'daily' ? $dt->format('M d') : $dt->format('M Y'));
                        }
                        $bucketRevenue[$key] += $amt;
                        $bucketCount[$key] += 1;
                    }
                } catch (\Throwable $e) {
                    // skip unparseable date
                }
            }

            $planRevenue[$planName] = ($planRevenue[$planName] ?? 0.0) + $amt;
            $planCount[$planName] = ($planCount[$planName] ?? 0) + 1;

            if ($cName) {
                $countryRevenue[$cName] = ($countryRevenue[$cName] ?? 0.0) + $amt;
                $countryCount[$cName] = ($countryCount[$cName] ?? 0) + 1;
            }
        };

        foreach ($armPayments as $row) {
            $armPlan = $armPlanRows[$row->arm_plan_id] ?? null;
            $pName = $armPlan?->membershipPlan?->name
                ?? ($armPlan ? $armPlan->arm_subscription_plan_name : 'Other Membership');
            $ingest($row->paid_dt, (float) $row->amount, $pName, $row->country_name ?: null);
        }

        foreach ($portalPayments as $row) {
            $pName = $planMeta[$row->membership_plan_id] ?? 'Portal Membership';
            $ingest($row->paid_dt, (float) $row->amount, $pName, $row->country_name ?: null);
        }

        if ($granularity === 'yearly') {
            ksort($bucketRevenue);
            ksort($bucketCount);
            ksort($bucketLabels);
        }

        // Top 8 Countries (filtered)
        arsort($countryRevenue);
        $topCountries = array_slice($countryRevenue, 0, 8, true);
        $topCountryLabels = array_keys($topCountries);
        $topCountryRevs = array_map(fn ($v) => round($v, 2), array_values($topCountries));
        $topCountryCounts = array_map(fn ($c) => (int) ($countryCount[$c] ?? 0), $topCountryLabels);

        // Plan distribution (sorted by revenue DESC)
        arsort($planRevenue);
        $planLabels = array_keys($planRevenue);
        $planRevs = array_map(fn ($v) => round($v, 2), array_values($planRevenue));
        $planCounts = array_map(fn ($p) => (int) ($planCount[$p] ?? 0), $planLabels);

        // Filtered New Members & Membership Health Snapshot
        $memberBase = ArmMember::query();
        if ($countryId) {
            $memberBase->where('country_id', $countryId);
        }
        if ($membershipPlanId !== null) {
            if (!empty($armPlanIdsForFilter)) {
                $memberBase->whereIn('latest_plan_id', $armPlanIdsForFilter);
            } else {
                $memberBase->whereRaw('1 = 0');
            }
        }

        $newPaidInRangeQuery = (clone $memberBase)->where('is_paid', 1);
        if ($startAt && $endAt) {
            $newPaidInRangeQuery->whereRaw(
                'COALESCE(membership_started_at, last_payment_at, NULLIF(arm_user_registered, "1970-01-01 00:00:00")) BETWEEN ? AND ?',
                [$startAt->toDateTimeString(), $endAt->toDateTimeString()]
            );
        }
        $newPaidInRange = $newPaidInRangeQuery->count();

        $healthActiveAnnual = (clone $memberBase)->where('is_paid', 1)->where('is_lifetime', 0)
            ->where('membership_expires_at', '>', now()->addDays(30))->count();
        $healthLifetime = (clone $memberBase)->where('is_paid', 1)->where('is_lifetime', 1)->count();
        $healthExpiring30 = (clone $memberBase)->where('is_paid', 1)->where('is_lifetime', 0)
            ->whereBetween('membership_expires_at', [now(), now()->addDays(30)])->count();
        $healthExpired = (clone $memberBase)->where('is_paid', 1)->where('is_lifetime', 0)
            ->where('membership_expires_at', '<', now())->count();

        $avgPayment = $totalTxns > 0 ? round($totalRev / $totalTxns, 2) : 0.0;

        return [
            'period_label' => $periodLabel,
            'granularity'  => $granularity,
            'summary'      => [
                'revenue'       => round($totalRev, 2),
                'transactions'  => $totalTxns,
                'paid_members'  => $newPaidInRange,
                'avg_payment'   => $avgPayment,
            ],
            'trend' => [
                'labels'  => array_values($bucketLabels),
                'revenue' => array_map(fn ($v) => round($v, 2), array_values($bucketRevenue)),
                'count'   => array_values($bucketCount),
            ],
            'plans' => [
                'labels'  => $planLabels,
                'revenue' => $planRevs,
                'count'   => $planCounts,
            ],
            'countries' => [
                'labels'  => $topCountryLabels,
                'revenue' => $topCountryRevs,
                'count'   => $topCountryCounts,
            ],
            'health' => [
                'active_annual' => $healthActiveAnnual,
                'lifetime'      => $healthLifetime,
                'expiring_30d'  => $healthExpiring30,
                'expired'       => $healthExpired,
            ],
        ];
    }
}
