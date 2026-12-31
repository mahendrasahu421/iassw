<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArmMember;
use App\Models\ArmPaymentLog;
use App\Models\ArmSubscriptionPlan;
use App\Models\City;
use App\Models\Country;
use App\Models\Membership;
use App\Models\MembershipApplication;
use App\Models\MembershipWireProof;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    /**
     * Resolve Daily / Monthly / Custom report date boundaries from request parameters.
     */
    private function resolveReportDateRange(Request $request): array
    {
        $reportType = strtolower(trim((string) $request->input('report_type', 'all')));
        if (!in_array($reportType, ['all', 'daily', 'monthly', 'custom'], true)) {
            $reportType = 'all';
        }

        $dateField = strtolower(trim((string) $request->input('date_field', 'activity')));
        if (!in_array($dateField, ['activity', 'registered', 'membership_start', 'expiry'], true)) {
            $dateField = 'activity';
        }

        $startAt = null;
        $endAt = null;
        $fileSuffix = date('Y-m-d_His');

        try {
            if ($reportType === 'daily') {
                $rawDate = trim((string) $request->input('report_date', date('Y-m-d')));
                if ($rawDate !== '') {
                    $dt = \Carbon\Carbon::parse($rawDate);
                    $startAt = $dt->copy()->startOfDay();
                    $endAt = $dt->copy()->endOfDay();
                    $fileSuffix = 'daily_' . $dt->format('Y-m-d');
                }
            } elseif ($reportType === 'monthly') {
                $rawMonth = trim((string) $request->input('report_month', date('Y-m')));
                if (preg_match('/^\d{4}-\d{2}$/', $rawMonth)) {
                    $dt = \Carbon\Carbon::createFromFormat('Y-m-d', $rawMonth . '-01');
                    $startAt = $dt->copy()->startOfMonth()->startOfDay();
                    $endAt = $dt->copy()->endOfMonth()->endOfDay();
                    $fileSuffix = 'monthly_' . $dt->format('Y-m');
                }
            } elseif ($reportType === 'custom') {
                $rawFrom = trim((string) $request->input('date_from', ''));
                $rawTo = trim((string) $request->input('date_to', ''));
                if ($rawFrom !== '') {
                    $startAt = \Carbon\Carbon::parse($rawFrom)->startOfDay();
                }
                if ($rawTo !== '') {
                    $endAt = \Carbon\Carbon::parse($rawTo)->endOfDay();
                }
                if ($startAt && $endAt && $startAt->gt($endAt)) {
                    [$startAt, $endAt] = [$endAt->copy()->startOfDay(), $startAt->copy()->endOfDay()];
                }
                if ($startAt && $endAt) {
                    $fileSuffix = 'custom_' . $startAt->format('Y-m-d') . '_to_' . $endAt->format('Y-m-d');
                } elseif ($startAt) {
                    $fileSuffix = 'from_' . $startAt->format('Y-m-d');
                } elseif ($endAt) {
                    $fileSuffix = 'until_' . $endAt->format('Y-m-d');
                }
            }
        } catch (\Throwable $e) {
            $startAt = null;
            $endAt = null;
        }

        return [
            'report_type' => $reportType,
            'date_field'  => $dateField,
            'start_at'    => $startAt,
            'end_at'      => $endAt,
            'file_suffix' => $fileSuffix,
        ];
    }

    private function applyMemberFilters($query, Request $request)
    {
        $reqSearch = $request->input('search', '');
        $dtSearch = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        $s = $dtSearch !== '' ? $dtSearch : trim((string) $request->input('q', ''));
        if ($s !== '') {
            $query->search($s);
        }

        $membershipFilter = $request->input('membership_filter', 'all');
        match ($membershipFilter) {
            'paid'         => $query->paid(),
            'active_paid'  => $query->activePaid(),
            'expiring_7d'  => $query->expiringWithinDays(7),
            'expiring_30d' => $query->expiringWithinDays(30),
            'expired'      => $query->expired(),
            'lifetime'     => $query->lifetime(),
            'unpaid'       => $query->unpaid(),
            default        => null,
        };

        $selectedPlan = $request->input('plan', 'all');
        if (!empty($selectedPlan) && $selectedPlan !== 'all') {
            if ($selectedPlan === 'no_plan') {
                $query->where('is_paid', false)->where(function ($w) {
                    $w->whereNull('arm_user_plan_ids')
                      ->orWhere('arm_user_plan_ids', '')
                      ->orWhere('arm_user_plan_ids', 'a:0:{}')
                      ->orWhere('arm_user_plan_ids', 'N;');
                });
            } else {
                $planId = (int) $selectedPlan;
                $query->where(function ($w) use ($planId) {
                    $w->where('latest_plan_id', $planId)
                      ->orWhere('arm_user_plan_ids', 'like', '%"' . $planId . '"%')
                      ->orWhere('arm_user_plan_ids', 'like', '%i:' . $planId . ';%')
                      ->orWhere('arm_user_plan_ids', (string) $planId);
                });
            }
        }

        $selectedStatus = $request->input('status', 'all');
        if (!empty($selectedStatus) && $selectedStatus !== 'all') {
            $query->where('arm_primary_status', (int) $selectedStatus);
        }

        $selectedCountryId = $request->input('country_id');
        if (!empty($selectedCountryId) && $selectedCountryId !== 'all') {
            if ($selectedCountryId === 'unassigned') {
                $query->whereNull('country_id');
            } else {
                $query->where('country_id', (int) $selectedCountryId);
            }
        }

        $selectedStateId = $request->input('state_id');
        if (!empty($selectedStateId) && $selectedStateId !== 'all') {
            $query->where('state_id', (int) $selectedStateId);
        }

        $selectedCityId = $request->input('city_id');
        if (!empty($selectedCityId) && $selectedCityId !== 'all') {
            $query->where('city_id', (int) $selectedCityId);
        }

        // Daily / Monthly / Custom Date Report Filter
        $range = $this->resolveReportDateRange($request);
        if ($range['start_at'] || $range['end_at']) {
            $colExpr = match ($range['date_field']) {
                'registered'       => "NULLIF(arm_user_registered, '1970-01-01 00:00:00')",
                'membership_start' => "COALESCE(membership_started_at, last_payment_at)",
                'expiry'           => "membership_expires_at",
                default            => "COALESCE(membership_started_at, last_payment_at, NULLIF(arm_user_registered, '1970-01-01 00:00:00'))",
            };

            if ($range['start_at'] && $range['end_at']) {
                $query->whereRaw("{$colExpr} BETWEEN ? AND ?", [
                    $range['start_at']->toDateTimeString(),
                    $range['end_at']->toDateTimeString(),
                ]);
            } elseif ($range['start_at']) {
                $query->whereRaw("{$colExpr} >= ?", [$range['start_at']->toDateTimeString()]);
            } elseif ($range['end_at']) {
                $query->whereRaw("{$colExpr} <= ?", [$range['end_at']->toDateTimeString()]);
            }
        }

        return $query;
    }

    /**
     * Display a paginated listing of members with search, plan, status & Country/State/City filters.
     */
    public function index(Request $request)
    {
        $selectedPlan = $request->input('plan', 'all');
        $selectedStatus = $request->input('status', 'all');
        $selectedMembershipFilter = $request->input('membership_filter', 'all');
        $selectedCountryId = $request->input('country_id', '');
        $selectedStateId = $request->input('state_id', '');
        $selectedCityId = $request->input('city_id', '');
        $selectedReportType = $request->input('report_type', 'all');
        $selectedReportDate = $request->input('report_date', date('Y-m-d'));
        $selectedReportMonth = $request->input('report_month', date('Y-m'));
        $selectedDateFrom = $request->input('date_from', date('Y-m-01'));
        $selectedDateTo = $request->input('date_to', date('Y-m-d'));
        $selectedDateField = $request->input('date_field', 'activity');

        $query = $this->applyMemberFilters(
            ArmMember::with(['country', 'state', 'city']),
            $request
        );

        $perPage = (int) $request->input('per_page', 20);
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }

        $members = $query->orderByDesc('arm_member_id')->paginate($perPage)->withQueryString();

        $plans = ArmSubscriptionPlan::with('membershipPlan')->where('arm_subscription_plan_is_delete', 0)
            ->get()
            ->keyBy('arm_subscription_plan_id');

        if ($request->ajax()) {
            return view('backend.members._table', compact(
                'members',
                'plans',
                'perPage'
            ));
        }

        $totalMembers = ArmMember::count();
        $paidMembers = ArmMember::paid()->count();
        $activePaidMembers = ArmMember::activePaid()->count();
        $expiringSoonMembers = ArmMember::expiringWithinDays(7)->count();
        $expiredMembers = ArmMember::expired()->count();
        $unpaidMembers = ArmMember::unpaid()->count();
        $lifetimeMembers = ArmMember::lifetime()->count();
        $activeMembers = $activePaidMembers;
        $pendingMembers = $expiredMembers;

        $countries = Country::withCount('members')->orderBy('name', 'asc')->get(['id', 'name', 'iso2', 'flag_emoji']);
        $topMemberCountries = Country::withCount('members')
            ->having('members_count', '>', 0)
            ->orderByDesc('members_count')
            ->limit(15)
            ->get(['id', 'name', 'iso2', 'flag_emoji']);
        $countriesCovered = ArmMember::whereNotNull('country_id')->distinct('country_id')->count('country_id');

        $states = ($selectedCountryId && is_numeric($selectedCountryId))
            ? State::where('country_id', (int) $selectedCountryId)->orderBy('name', 'asc')->get(['id', 'name', 'state_code'])
            : collect();
        $cities = ($selectedStateId && is_numeric($selectedStateId))
            ? City::where('state_id', (int) $selectedStateId)->orderBy('name', 'asc')->get(['id', 'name'])
            : collect();

        return view('backend.members.index', compact(
            'members',
            'plans',
            'totalMembers',
            'paidMembers',
            'activePaidMembers',
            'expiringSoonMembers',
            'expiredMembers',
            'unpaidMembers',
            'lifetimeMembers',
            'activeMembers',
            'pendingMembers',
            'selectedPlan',
            'selectedStatus',
            'selectedMembershipFilter',
            'selectedCountryId',
            'selectedStateId',
            'selectedCityId',
            'selectedReportType',
            'selectedReportDate',
            'selectedReportMonth',
            'selectedDateFrom',
            'selectedDateTo',
            'selectedDateField',
            'countries',
            'states',
            'cities',
            'topMemberCountries',
            'countriesCovered',
            'perPage'
        ));
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for Members Directory.
     */
    public function datatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $totalRecords = ArmMember::count();

        $query = $this->applyMemberFilters(
            ArmMember::with(['country', 'state', 'city']),
            $request
        );

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 0);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderableCols = [
            0 => 'arm_member_id',
            1 => 'arm_display_name',
            2 => 'arm_user_email',
            3 => 'country_id',
            4 => 'latest_plan_id',
            5 => 'membership_started_at',
            6 => 'membership_expires_at',
            7 => 'is_paid',
        ];
        $orderBy = $orderableCols[$orderColIdx] ?? 'arm_member_id';

        $rows = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $plans = ArmSubscriptionPlan::with('membershipPlan')->where('arm_subscription_plan_is_delete', 0)
            ->get()
            ->keyBy('arm_subscription_plan_id');

        $canEdit = auth()->user()?->canEdit('members');
        $canDelete = auth()->user()?->canDelete('members');
        $csrf = csrf_token();

        $data = $rows->map(function ($m) use ($plans, $canEdit, $canDelete, $csrf) {
            $locHtml = '<span class="text-muted small">—</span>';
            if ($m->country) {
                $sub = collect([$m->city->name ?? null, $m->state->name ?? null])->filter()->implode(', ');
                $locHtml = '<div class="fw-semibold text-dark small"><span class="me-1">' . e($m->country->flag_emoji) . '</span>' . e($m->country->name) . '</div>'
                    . ($sub !== '' ? '<div class="text-muted" style="font-size: 11px;">' . e($sub) . '</div>' : '');
            }

            $effPlanIds = $m->effective_plan_ids;
            $planHtml = '<span class="badge bg-light text-muted border font-weight-normal" style="font-size: 10.5px;">Free / Unpaid</span>';
            if (!empty($effPlanIds)) {
                $badges = [];
                foreach ($effPlanIds as $pid) {
                    if (isset($plans[$pid])) {
                        $planObj = $plans[$pid];
                        $lower = strtolower($planObj->arm_subscription_plan_name);
                        $bgStyle = str_contains($lower, 'school')
                            ? 'background: rgba(12, 76, 129, 0.1); color: #0c4c81;'
                            : (str_contains($lower, 'life')
                                ? 'background: rgba(245, 158, 11, 0.15); color: #b45309;'
                                : 'background: rgba(16, 185, 129, 0.1); color: #065f46;');
                        $badges[] = '<span class="badge" style="' . $bgStyle . ' font-size: 11px; border-radius: 6px;">' . e($planObj->arm_subscription_plan_name) . '</span>';
                    } else {
                        $badges[] = '<span class="badge bg-light text-muted border" style="font-size: 10px;">Plan #' . e($pid) . '</span>';
                    }
                }
                $amtMeta = ($m->is_paid && (float) $m->last_paid_amount > 0)
                    ? '<div class="text-muted mt-1" style="font-size: 11px;">Paid: <strong>$' . number_format((float) $m->last_paid_amount, 2) . '</strong></div>'
                    : '';
                $planHtml = '<div class="d-flex flex-wrap gap-1">' . implode('', $badges) . '</div>' . $amtMeta;
            } elseif ($m->is_paid) {
                $amtText = (float) $m->last_paid_amount > 0 ? ' ($' . number_format((float) $m->last_paid_amount, 2) . ')' : '';
                $planHtml = '<span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 11px; border-radius: 6px;">Paid Member' . e($amtText) . '</span>';
            }

            // Membership Taken (Start Date) HTML
            if (!$m->is_paid) {
                $startedHtml = '<span class="text-muted small">—</span>';
            } else {
                $startDt = $m->membership_started_at ?? $m->last_payment_at ?? $m->arm_user_registered;
                $startedHtml = $startDt
                    ? '<div class="fw-semibold text-dark small" style="white-space:nowrap;">' . e($startDt->format('d/m/y')) . '</div>'
                    : '<span class="text-muted small">—</span>';
            }

            // Membership Expiry (Finish Date only) HTML
            if (!$m->is_paid) {
                $expiryHtml = '<span class="text-muted small">—</span>';
            } elseif ($m->is_lifetime) {
                $expiryHtml = '<span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 11px;"><i class="fa fa-infinity me-1"></i>Lifetime</span>';
            } elseif ($m->membership_expires_at) {
                $expStr = e($m->membership_expires_at->format('d/m/y'));
                $days = $m->days_until_expiry;
                if ($days !== null && $days < 0) {
                    $expiryHtml = '<div class="fw-semibold text-danger small" style="white-space:nowrap;">' . $expStr . '</div>';
                } elseif ($days !== null && $days <= 7) {
                    $expiryHtml = '<div class="fw-bold text-warning-emphasis small" style="white-space:nowrap;">' . $expStr . '</div>';
                } else {
                    $expiryHtml = '<div class="fw-semibold text-dark small" style="white-space:nowrap;">' . $expStr . '</div>';
                }
            } else {
                $expiryHtml = '<span class="text-muted small">—</span>';
            }

            $showUrl = route('admin.members.show', $m->arm_member_id);

            $actions = '<div class="btn-group btn-group-sm" role="group">';
            $actions .= '<a href="' . e($showUrl) . '" class="btn btn-outline-info" title="View Member Details & History"><i class="fa fa-eye"></i></a>';
            if ($canEdit) {
                $actions .= '<a href="' . e(route('admin.members.edit', $m->arm_member_id)) . '" class="btn btn-outline-primary" title="Edit Member"><i class="fa fa-pen-to-square"></i></a>';
            }
            if ($canDelete) {
                $confirmName = e($m->arm_display_name ?: $m->arm_user_login);
                $actions .= '<form action="' . e(route('admin.members.destroy', $m->arm_member_id)) . '" method="POST" class="d-inline" data-confirm="Are you sure you want to delete member ' . $confirmName . ' (#' . $m->arm_member_id . ')?">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<input type="hidden" name="_method" value="DELETE">'
                    . '<button type="submit" class="btn btn-outline-danger" title="Delete Member"><i class="fa fa-trash-can"></i></button>'
                    . '</form>';
            }
            $actions .= '</div>';

            return [
                'show_url' => $showUrl,
                'id' => '<a href="' . e($showUrl) . '" class="badge bg-light text-primary border font-monospace text-decoration-none" style="font-size: 11px;">#' . $m->arm_member_id . '</a>',
                'profile' => '<a href="' . e($showUrl) . '" class="fw-bold text-dark text-decoration-none member-name-link" style="font-size: 14px;">' . e($m->arm_display_name ?: $m->arm_user_login) . '</a><div class="text-muted small" style="font-size: 11.5px;">User Login: <code>' . e($m->arm_user_login) . '</code> &bull; Joined ' . e($m->formatted_date) . '</div>',
                'email' => '<a href="mailto:' . e($m->arm_user_email) . '" class="text-decoration-none text-muted small font-monospace">' . e($m->arm_user_email) . '</a>',
                'location' => $locHtml,
                'plans' => $planHtml,
                'started' => $startedHtml,
                'expiry' => $expiryHtml,
                'status' => '<span class="badge ' . e($m->status_badge_class) . ' border px-2 py-1" style="font-size: 11.5px; border-radius: 6px;">' . e($m->status_label) . '</span>',
                'actions' => $actions,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    /**
     * Export members list as Excel-compatible CSV (respecting Daily/Monthly/Custom report & active filters).
     */
    public function export(Request $request)
    {
        if (!auth()->user()->canExport('members')) {
            abort(403, 'Permission Denied: You do not have permission to export members.');
        }

        $range = $this->resolveReportDateRange($request);
        $filename = 'iassw_members_' . $range['file_suffix'] . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $query = $this->applyMemberFilters(
            ArmMember::with(['country', 'state', 'city']),
            $request
        );

        $plansMap = ArmSubscriptionPlan::pluck('arm_subscription_plan_name', 'arm_subscription_plan_id')->toArray();

        // Preload Account / Institution Name fallbacks from portal memberships & applications keyed by lowercase email
        $orgByEmail = [];
        try {
            $appOrgs = DB::table('membership_applications')
                ->whereNotNull('organization_name')
                ->where('organization_name', '!=', '')
                ->orderBy('id', 'asc')
                ->get(['applicant_email', 'organization_name']);
            foreach ($appOrgs as $ao) {
                $em = strtolower(trim((string) $ao->applicant_email));
                if ($em !== '') {
                    $orgByEmail[$em] = trim((string) $ao->organization_name);
                }
            }

            $memOrgs = DB::table('memberships as ms')
                ->join('users as u', 'u.id', '=', 'ms.user_id')
                ->whereNotNull('ms.institution_name')
                ->where('ms.institution_name', '!=', '')
                ->orderBy('ms.id', 'asc')
                ->get(['u.email', 'ms.institution_name']);
            foreach ($memOrgs as $mo) {
                $em = strtolower(trim((string) $mo->email));
                if ($em !== '') {
                    $orgByEmail[$em] = trim((string) $mo->institution_name);
                }
            }
        } catch (\Throwable $e) {
            // Safe fallback if table structure differs
        }

        $callback = function () use ($query, $plansMap, $orgByEmail) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Member ID',
                'Membership Number',
                'Member Name',
                'Account / Institution Name',
                'User Login',
                'Email',
                'Country',
                'State',
                'City',
                'Paid Member',
                'Plan',
                'Last Paid (USD)',
                'Membership Taken',
                'Expiry Date',
                'Status',
                'Registered Date',
            ]);

            $query->orderByDesc('arm_member_id')->chunk(200, function ($members) use ($handle, $plansMap, $orgByEmail) {
                foreach ($members as $m) {
                    $planNames = collect($m->effective_plan_ids)
                        ->map(fn ($id) => $plansMap[$id] ?? ('Plan #' . $id))
                        ->implode(', ');
                    $startDt = $m->is_paid ? ($m->membership_started_at ?? $m->last_payment_at ?? $m->arm_user_registered) : null;
                    $startStr = $startDt ? $startDt->format('Y-m-d') : '';
                    $expiryStr = !$m->is_paid
                        ? ''
                        : ($m->is_lifetime ? 'Lifetime' : ($m->membership_expires_at ? $m->membership_expires_at->format('Y-m-d') : ''));

                    $emailKey = strtolower(trim((string) $m->arm_user_email));
                    $accountName = trim((string) ($m->institution_name ?? ''));
                    if ($accountName === '' && $emailKey !== '' && isset($orgByEmail[$emailKey])) {
                        $accountName = $orgByEmail[$emailKey];
                    }

                    fputcsv($handle, [
                        $m->arm_member_id,
                        $m->membership_number ?? '',
                        $m->arm_display_name,
                        $accountName !== '' ? $accountName : $m->arm_display_name,
                        $m->arm_user_login,
                        $m->arm_user_email,
                        $m->country->name ?? '',
                        $m->state->name ?? '',
                        $m->city->name ?? '',
                        $m->is_paid ? 'Yes' : 'No',
                        $planNames,
                        $m->last_paid_amount !== null ? number_format((float) $m->last_paid_amount, 2) : '',
                        $startStr,
                        $expiryStr,
                        $m->status_label,
                        $m->formatted_date,
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show the form for creating a new member.
     */
    public function create()
    {
        if (!auth()->user()->canCreate('members')) {
            abort(403, 'Permission Denied: You do not have permission to create members.');
        }

        $member = new ArmMember([
            'arm_primary_status' => 1,
            'arm_user_registered' => now(),
        ]);

        $plans = ArmSubscriptionPlan::with('membershipPlan')->where('arm_subscription_plan_is_delete', 0)
            ->orderBy('arm_subscription_plan_amount')
            ->get();

        $countries = Country::where('is_active', true)->orderBy('name', 'asc')->get(['id', 'name', 'iso2', 'flag_emoji']);
        $oldCountryId = old('country_id');
        $oldStateId = old('state_id');
        $states = $oldCountryId
            ? State::where('country_id', $oldCountryId)->orderBy('name', 'asc')->get(['id', 'name', 'state_code'])
            : collect();
        $cities = $oldStateId
            ? City::where('state_id', $oldStateId)->orderBy('name', 'asc')->get(['id', 'name'])
            : collect();

        return view('backend.members.form', [
            'member' => $member,
            'isEdit' => false,
            'plans' => $plans,
            'selectedPlanIds' => [],
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
        ]);
    }

    /**
     * Store a newly created member in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->canCreate('members')) {
            abort(403, 'Permission Denied: You do not have permission to create members.');
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'display_name'          => 'required|string|min:2|max:250',
            'user_login'            => ['required', 'string', 'min:3', 'max:100', 'regex:/^[a-zA-Z0-9._@-]+$/', 'unique:iassw_arm_members,arm_user_login'],
            'user_email'            => 'required|email:rfc|max:150|unique:iassw_arm_members,arm_user_email',
            'password'              => 'nullable|string|min:8|max:100',
            'status'                => 'required|in:1,2,3,4',
            'country_id'            => 'required|exists:countries,id',
            'state_id'              => 'nullable|exists:states,id',
            'city_id'               => 'nullable|exists:cities,id',
            'plans'                 => 'nullable|array',
            'plans.*'               => 'integer|exists:iassw_arm_subscription_plans,arm_subscription_plan_id',
            'is_paid'               => 'nullable|boolean',
            'is_lifetime'           => 'nullable|boolean',
            'membership_started_at' => 'nullable|date',
            'membership_expires_at' => 'nullable|date',
            'last_paid_amount'      => 'nullable|numeric|min:0|max:999999.99',
        ], [
            'display_name.required'       => 'Full Name / Institution Name is required.',
            'display_name.min'            => 'Full Name / Institution Name must be at least 2 characters.',
            'user_login.required'         => 'Username / Login ID is required.',
            'user_login.min'              => 'Username must be at least 3 characters.',
            'user_login.regex'            => 'Username may only contain letters, numbers, dots (.), underscores (_), hyphens (-), or @ with no spaces.',
            'user_login.unique'           => 'This username is already registered to another member.',
            'user_email.required'         => 'Email Address is required.',
            'user_email.email'            => 'Please enter a valid email address.',
            'user_email.unique'           => 'This email address is already registered to another member.',
            'password.min'                => 'Initial Password must be at least 8 characters (or leave blank for default).',
            'country_id.required'         => 'Please select a Country.',
            'country_id.exists'           => 'Selected Country is invalid.',
            'last_paid_amount.numeric'    => 'Last Paid Amount must be a valid number.',
            'last_paid_amount.min'        => 'Last Paid Amount cannot be negative.',
            'plans.*.exists'              => 'One or more selected subscription plans are invalid.',
        ]);

        $validator->after(function ($v) use ($request) {
            if ($request->filled('state_id') && $request->filled('country_id')) {
                $validState = State::where('id', $request->input('state_id'))
                    ->where('country_id', $request->input('country_id'))
                    ->exists();
                if (!$validState) {
                    $v->errors()->add('state_id', 'Selected State / Province does not belong to the chosen Country.');
                }
            }
            if ($request->filled('city_id') && $request->filled('state_id')) {
                $validCity = City::where('id', $request->input('city_id'))
                    ->where('state_id', $request->input('state_id'))
                    ->exists();
                if (!$validCity) {
                    $v->errors()->add('city_id', 'Selected City does not belong to the chosen State / Province.');
                }
            } elseif ($request->filled('city_id') && !$request->filled('state_id')) {
                $v->errors()->add('city_id', 'Please select a State / Province before selecting a City.');
            }

            if (!$request->boolean('is_lifetime') && $request->filled('membership_started_at') && $request->filled('membership_expires_at')) {
                try {
                    $s = \Carbon\Carbon::parse($request->input('membership_started_at'));
                    $e = \Carbon\Carbon::parse($request->input('membership_expires_at'));
                    if ($e->lt($s)) {
                        $v->errors()->add('membership_expires_at', 'Membership Expiry Date cannot be earlier than the Membership Taken Date.');
                    }
                } catch (\Throwable $ex) {
                    // date rule already reports invalid date
                }
            }

            if ($request->boolean('is_paid') && empty($request->input('plans', []))) {
                $v->errors()->add('plans', 'Please select at least one Subscription Plan when marking a member as Paid.');
            }
        });

        $validator->validate();

        $selectedPlans = array_map('intval', $request->input('plans', []));
        $serializedPlans = !empty($selectedPlans) ? serialize($selectedPlans) : '';
        $paidPlanIds = array_values(array_filter($selectedPlans, fn ($id) => $id > 1));
        $isPaid = $request->boolean('is_paid') || !empty($paidPlanIds);
        $isLifetime = $isPaid && ($request->boolean('is_lifetime') || !empty(array_intersect($paidPlanIds, [5, 6, 7])));
        $startedAt = $isPaid
            ? ($request->filled('membership_started_at') ? \Carbon\Carbon::parse($request->input('membership_started_at'))->startOfDay() : now())
            : null;
        $expiresAt = ($isPaid && !$isLifetime)
            ? ($request->filled('membership_expires_at')
                ? \Carbon\Carbon::parse($request->input('membership_expires_at'))->endOfDay()
                : \App\Services\MembershipNumberService::calculateValidityDates($startedAt, null, null, 1, false)['expires_at'])
            : null;

        $maxUserId = (int) DB::table('iassw_arm_members')->max('arm_user_id') + 1;

        $member = ArmMember::create([
            'arm_user_id' => $maxUserId,
            'arm_user_login' => trim($request->input('user_login')),
            'arm_user_pass' => bcrypt($request->input('password') ?: 'password123'),
            'arm_user_nicename' => Str::slug($request->input('display_name')),
            'arm_user_email' => trim($request->input('user_email')),
            'arm_user_url' => '',
            'arm_user_registered' => now(),
            'arm_user_activation_key' => '',
            'arm_user_status' => 0,
            'arm_display_name' => trim($request->input('display_name')),
            'arm_user_type' => 1,
            'arm_primary_status' => $isPaid && (int) $request->input('status', 1) === 3 ? 1 : (int) $request->input('status', 1),
            'arm_secondary_status' => 0,
            'arm_user_plan_ids' => $serializedPlans,
            'arm_user_suspended_plan_ids' => '',
            'country_id' => $request->input('country_id') ?: null,
            'state_id' => $request->input('state_id') ?: null,
            'city_id' => $request->input('city_id') ?: null,
            'is_paid' => $isPaid,
            'is_lifetime' => $isLifetime,
            'latest_plan_id' => $paidPlanIds[0] ?? null,
            'membership_started_at' => $startedAt,
            'membership_expires_at' => $expiresAt,
            'last_paid_amount' => $isPaid && $request->filled('last_paid_amount') ? (float) $request->input('last_paid_amount') : null,
            'last_payment_at' => $isPaid ? ($startedAt ?: now()) : null,
        ]);

        // Ensure paid member creation writes a transaction record into payment history
        if ($isPaid) {
            $paidAmt = $request->filled('last_paid_amount')
                ? (float) $request->input('last_paid_amount')
                : (float) (ArmSubscriptionPlan::where('arm_subscription_plan_id', $paidPlanIds[0] ?? 0)->value('arm_subscription_plan_amount') ?? 0);
            ArmPaymentLog::create([
                'arm_user_id'            => $member->arm_user_id,
                'arm_plan_id'            => (int) ($paidPlanIds[0] ?? 0),
                'arm_payment_gateway'    => 'admin_manual',
                'arm_payment_type'       => $isLifetime ? 'one_time' : 'subscription',
                'arm_token'              => 'ADM-' . $member->arm_member_id . '-' . date('YmdHis'),
                'arm_payer_email'        => $member->arm_user_email,
                'arm_transaction_id'     => 'ADM-' . $member->arm_member_id . '-' . date('YmdHis'),
                'arm_amount'             => $paidAmt,
                'arm_currency'           => 'USD',
                'arm_transaction_status' => 'success',
                'arm_payment_date'       => $startedAt ?: now(),
                'arm_created_date'       => now(),
                'arm_response_text'      => 'Recorded manually by Admin during member registration',
            ]);
        }

        return redirect()->route('admin.members.index')
            ->with('ok', "Member \"{$member->arm_display_name}\" (#{$member->arm_member_id}) was added successfully!");
    }

    /**
     * Show complete member details and full plan / payment history.
     */
    public function show($id, Request $request)
    {
        $member = ArmMember::with(['country.economicCategory', 'state', 'city', 'latestPlan'])->findOrFail($id);
        $plans = ArmSubscriptionPlan::all()->keyBy('arm_subscription_plan_id');

        $emailLower = trim(strtolower((string) ($member->arm_user_email ?? '')));
        $memNum = trim((string) ($member->membership_number ?? ''));

        // 0. Locate linked Portal Membership(s) by membership_number OR matching User email
        $matchedUser = $emailLower !== ''
            ? User::whereRaw('LOWER(email) = ?', [$emailLower])->first()
            : null;

        $linkedMemberships = collect();
        if ($memNum !== '' || $matchedUser) {
            $linkedMemberships = Membership::with(['membershipPlan', 'country', 'application'])
                ->where(function ($q) use ($memNum, $matchedUser) {
                    $hasCond = false;
                    if ($memNum !== '') {
                        $q->where('membership_number', $memNum);
                        $hasCond = true;
                    }
                    if ($matchedUser) {
                        if ($hasCond) {
                            $q->orWhere('user_id', $matchedUser->id);
                        } else {
                            $q->where('user_id', $matchedUser->id);
                        }
                    }
                })
                ->orderByDesc('id')
                ->get();
        }
        $linkedMembership = $linkedMemberships->first();
        $linkedAppIds = $linkedMemberships->pluck('membership_application_id')->filter()->unique()->values()->all();
        $linkedUserIds = $linkedMemberships->pluck('user_id')->filter()->unique()->values()->all();
        if ($matchedUser) {
            $linkedUserIds[] = $matchedUser->id;
            $linkedUserIds = array_values(array_unique($linkedUserIds));
        }

        // 1. Portal Membership Applications, Memberships, Payments & Invoices (matched by email, linked membership_number/app_id, or user_id)
        $applications = collect();
        if ($emailLower !== '' || !empty($linkedAppIds) || !empty($linkedUserIds)) {
            $applications = MembershipApplication::with([
                'membershipPlan',
                'country',
                'payments.gateway',
                'invoices',
                'membership',
                'statusHistories.user',
            ])
                ->where(function ($w) use ($emailLower, $linkedAppIds, $linkedUserIds) {
                    $hasCond = false;
                    if ($emailLower !== '') {
                        $w->whereRaw('LOWER(applicant_email) = ?', [$emailLower]);
                        $hasCond = true;
                    }
                    if (!empty($linkedAppIds)) {
                        $hasCond ? $w->orWhereIn('id', $linkedAppIds) : $w->whereIn('id', $linkedAppIds);
                        $hasCond = true;
                    }
                    if (!empty($linkedUserIds)) {
                        $hasCond ? $w->orWhereIn('user_id', $linkedUserIds) : $w->whereIn('user_id', $linkedUserIds);
                    }
                })
                ->orderByDesc('id')
                ->get();
        }

        // Collect all associated emails (member email + any linked portal application emails)
        $allEmails = collect([$emailLower])
            ->merge($applications->pluck('applicant_email')->map(fn ($e) => trim(strtolower((string) $e))))
            ->filter()
            ->unique()
            ->values()
            ->all();

        // 2. Legacy / ARMember payment & plan logs (match by arm_user_id or any linked email)
        $armPayments = collect();
        if ((!empty($member->arm_user_id) && (int) $member->arm_user_id > 0) || !empty($allEmails)) {
            $armPaymentsQuery = ArmPaymentLog::query();
            $armPaymentsQuery->where(function ($w) use ($member, $allEmails) {
                $hasCond = false;
                if (!empty($member->arm_user_id) && (int) $member->arm_user_id > 0) {
                    $w->where('arm_user_id', (int) $member->arm_user_id);
                    $hasCond = true;
                }
                if (!empty($allEmails)) {
                    if ($hasCond) {
                        $w->orWhereIn(DB::raw('LOWER(arm_payer_email)'), $allEmails);
                    } else {
                        $w->whereIn(DB::raw('LOWER(arm_payer_email)'), $allEmails);
                    }
                }
            });
            $armPayments = $armPaymentsQuery
                ->orderByDesc('arm_payment_date')
                ->orderByDesc('arm_log_id')
                ->get();
        }

        // 3. Bank / Wire Transfer Proofs submitted via Member Portal
        $wireProofs = collect();
        if (Schema::hasTable('membership_wire_proofs')) {
            $wireProofs = MembershipWireProof::with('plan')
                ->where(function ($w) use ($member, $allEmails, $linkedUserIds) {
                    $w->where('arm_member_id', $member->arm_member_id);
                    if (!empty($allEmails)) {
                        $w->orWhereIn(DB::raw('LOWER(member_email)'), $allEmails);
                    }
                    if (!empty($linkedUserIds)) {
                        $w->orWhereIn('user_id', $linkedUserIds);
                    }
                })
                ->orderByDesc('id')
                ->get();
        }

        // 4. Build unified chronological plan & payment history
        $planHistory = collect();
        $seenTxnRefs = [];

        foreach ($armPayments as $log) {
            $planObj = $plans[$log->arm_plan_id] ?? null;
            $rawDate = ($log->arm_payment_date && $log->arm_payment_date !== '1970-01-01 00:00:00')
                ? $log->arm_payment_date
                : $log->arm_created_date;
            $dt = ($rawDate && $rawDate !== '1970-01-01 00:00:00') ? \Carbon\Carbon::parse($rawDate) : null;
            $statusLower = strtolower(trim((string) $log->arm_transaction_status));
            $isSuccess = in_array($statusLower, ['success', 'completed', 'paid', '1'], true);
            $isCanceled = in_array($statusLower, ['canceled', 'cancelled', 'failed', 'refunded'], true);

            $extraNotes = null;
            if (!empty($log->arm_additional_info)) {
                $decoded = json_decode((string) $log->arm_additional_info, true);
                if (is_array($decoded)) {
                    $parts = array_filter([
                        !empty($decoded['institution']) ? 'Institution: ' . $decoded['institution'] : null,
                        !empty($decoded['department']) ? 'Dept: ' . $decoded['department'] : null,
                        !empty($decoded['po_reference']) ? 'PO: ' . $decoded['po_reference'] : null,
                        !empty($decoded['comments']) ? $decoded['comments'] : null,
                    ]);
                    if ($parts) {
                        $extraNotes = implode(' | ', $parts);
                    }
                }
            }

            $txnRef = trim((string) ($log->arm_transaction_id ?: $log->arm_token ?: ''));
            if ($txnRef !== '') {
                $seenTxnRefs[strtolower($txnRef)] = true;
            }

            $planHistory->push([
                'sort_ts'        => $dt ? $dt->timestamp : 0,
                'date_formatted' => $dt ? $dt->format('d/m/y h:i A') : '—',
                'source'         => 'ARMember',
                'plan_name'      => $planObj ? $planObj->arm_subscription_plan_name : ($log->arm_plan_id ? 'Plan #' . $log->arm_plan_id : 'Membership Payment'),
                'payment_type'   => ucwords(str_replace('_', ' ', (string) ($log->arm_payment_type ?: 'one_time'))),
                'gateway'        => ucwords(str_replace('_', ' ', (string) ($log->arm_payment_gateway ?: 'manual'))),
                'transaction_id' => $txnRef,
                'invoice_ref'    => !empty($log->arm_invoice_id) ? (string) $log->arm_invoice_id : null,
                'amount'         => (float) $log->arm_amount,
                'currency'       => strtoupper((string) ($log->arm_currency ?: 'USD')),
                'status_key'     => $isSuccess ? 'success' : ($isCanceled ? 'canceled' : 'pending'),
                'status_label'   => $isSuccess ? 'Paid / Success' : ($isCanceled ? ucfirst($statusLower) : ($statusLower === '0' || $statusLower === '' ? 'Pending' : ucfirst($statusLower))),
                'notes'          => $extraNotes ?: (!empty($log->arm_response_text) && $log->arm_response_text !== '-' ? $log->arm_response_text : null),
                'application_id' => null,
            ]);
        }

        foreach ($applications as $app) {
            foreach ($app->payments as $p) {
                $dt = $p->paid_at ?: $p->created_at;
                $st = strtolower((string) $p->status);
                $isSuccess = in_array($st, ['completed', 'paid', 'success'], true);
                $isFailed = in_array($st, ['failed', 'canceled', 'cancelled', 'refunded'], true);
                $inv = $app->invoices->firstWhere('membership_payment_id', $p->id) ?: $app->invoices->first();
                $txnRef = trim((string) ($p->transaction_id ?: $p->gateway_order_id ?: ''));
                if ($txnRef !== '') {
                    $seenTxnRefs[strtolower($txnRef)] = true;
                }

                $planHistory->push([
                    'sort_ts'        => $dt ? $dt->timestamp : 0,
                    'date_formatted' => $dt ? $dt->format('d/m/y h:i A') : '—',
                    'source'         => 'Portal',
                    'plan_name'      => $app->membershipPlan->name ?? 'Membership Plan',
                    'payment_type'   => ucfirst((string) ($app->membershipPlan->duration_type ?? 'annual')),
                    'gateway'        => ucwords(str_replace('_', ' ', (string) ($p->gateway_name ?: 'online'))),
                    'transaction_id' => $txnRef,
                    'invoice_ref'    => $inv ? $inv->invoice_number : $app->application_number,
                    'amount'         => (float) $p->amount,
                    'currency'       => strtoupper((string) ($p->currency ?: 'USD')),
                    'status_key'     => $isSuccess ? 'success' : ($isFailed ? 'canceled' : 'pending'),
                    'status_label'   => $isSuccess ? 'Paid / Active' : ucfirst($st ?: 'Pending'),
                    'notes'          => $app->organization_name ? 'Organization: ' . $app->organization_name : null,
                    'application_id' => $app->id,
                ]);
            }
        }

        foreach ($wireProofs as $wp) {
            $refKey = strtolower(trim((string) ($wp->transaction_reference ?? '')));
            if ($refKey !== '' && isset($seenTxnRefs[$refKey])) {
                continue;
            }
            $dt = $wp->transfer_date ? \Carbon\Carbon::parse($wp->transfer_date) : $wp->created_at;
            $st = strtolower((string) $wp->status);
            $isSuccess = $st === 'approved';
            $isFailed = $st === 'rejected';
            $planHistory->push([
                'sort_ts'        => $dt ? $dt->timestamp : 0,
                'date_formatted' => $dt ? $dt->format('d/m/y') : '—',
                'source'         => 'Wire Proof',
                'plan_name'      => $wp->plan->name ?? 'Membership Renewal',
                'payment_type'   => 'Bank / Wire Transfer',
                'gateway'        => $wp->bank_name ?: 'Bank Wire Transfer',
                'transaction_id' => (string) ($wp->transaction_reference ?? ''),
                'invoice_ref'    => $memNum ?: null,
                'amount'         => (float) $wp->amount,
                'currency'       => strtoupper((string) ($wp->currency ?: 'USD')),
                'status_key'     => $isSuccess ? 'success' : ($isFailed ? 'canceled' : 'pending'),
                'status_label'   => $isSuccess ? 'Verified & Paid' : ($isFailed ? 'Rejected' : 'Pending Verification'),
                'notes'          => $wp->admin_remarks ?: null,
                'application_id' => null,
            ]);
        }

        // 5. Fallback for legacy/imported/manually-marked paid members that carry payment fields on iassw_arm_members without separate ledger rows
        if ($member->is_paid && $planHistory->where('status_key', 'success')->isEmpty()) {
            $recDate = $member->last_payment_at ?? $member->membership_started_at ?? $member->arm_user_registered;
            $recDt = ($recDate && (string) $recDate !== '1970-01-01 00:00:00') ? \Carbon\Carbon::parse($recDate) : null;
            $firstPid = $member->latest_plan_id ?: ($member->effective_plan_ids[0] ?? null);
            $armPlanObj = ($firstPid && isset($plans[$firstPid])) ? $plans[$firstPid] : null;
            $recPlanName = $linkedMembership?->membershipPlan?->name
                ?? ($armPlanObj?->arm_subscription_plan_name ?? 'IASSW Membership');
            $recAmount = $member->last_paid_amount !== null
                ? (float) $member->last_paid_amount
                : (float) ($armPlanObj->arm_subscription_plan_amount ?? ($linkedMembership?->membershipPlan?->base_price ?? 0));

            $planHistory->push([
                'sort_ts'        => $recDt ? $recDt->timestamp : 0,
                'date_formatted' => $recDt ? $recDt->format('d/m/y') : '—',
                'source'         => 'Membership Record',
                'plan_name'      => $recPlanName,
                'payment_type'   => $member->is_lifetime ? 'Lifetime' : 'Annual Membership',
                'gateway'        => 'Recorded Membership Payment',
                'transaction_id' => $memNum ?: ('MEM-' . $member->arm_member_id),
                'invoice_ref'    => $memNum ?: null,
                'amount'         => $recAmount,
                'currency'       => 'USD',
                'status_key'     => 'success',
                'status_label'   => 'Paid / Recorded',
                'notes'          => $member->institution_name ? 'Institution: ' . $member->institution_name : 'Verified paid standing recorded on member account',
                'application_id' => $linkedMembership?->membership_application_id,
            ]);
        }

        $planHistory = $planHistory->sortByDesc('sort_ts')->values();

        $totalPaymentsCount = $planHistory->count();
        $successfulPaymentsCount = $planHistory->where('status_key', 'success')->count();
        $totalSpent = (float) $planHistory->where('status_key', 'success')->sum('amount');

        $portalMemberships = $applications->pluck('membership')->merge($linkedMemberships)->filter()->unique('id')->values();
        $portalInvoices = $applications->flatMap(fn ($a) => $a->invoices)->values();
        $auditHistories = $applications->flatMap(fn ($a) => $a->statusHistories)->sortByDesc('created_at')->values();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'member' => $member,
                'plans' => $plans,
                'payments' => $armPayments,
                'plan_history' => $planHistory,
                'applications' => $applications,
                'linked_membership' => $linkedMembership,
            ]);
        }

        return view('backend.members.show', compact(
            'member',
            'plans',
            'planHistory',
            'applications',
            'portalMemberships',
            'linkedMembership',
            'portalInvoices',
            'auditHistories',
            'totalPaymentsCount',
            'successfulPaymentsCount',
            'totalSpent'
        ));
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit($id)
    {
        if (!auth()->user()->canEdit('members')) {
            abort(403, 'Permission Denied: You do not have permission to edit members.');
        }

        $member = ArmMember::findOrFail($id);
        $plans = ArmSubscriptionPlan::with('membershipPlan')->where('arm_subscription_plan_is_delete', 0)
            ->orderBy('arm_subscription_plan_amount')
            ->get();

        $selectedPlanIds = $member->effective_plan_ids;
        $countries = Country::where('is_active', true)->orderBy('name', 'asc')->get(['id', 'name', 'iso2', 'flag_emoji']);
        $activeCountryId = old('country_id', $member->country_id);
        $activeStateId = old('state_id', $member->state_id);
        $states = $activeCountryId
            ? State::where('country_id', $activeCountryId)->orderBy('name', 'asc')->get(['id', 'name', 'state_code'])
            : collect();
        $cities = $activeStateId
            ? City::where('state_id', $activeStateId)->orderBy('name', 'asc')->get(['id', 'name'])
            : collect();

        return view('backend.members.form', [
            'member' => $member,
            'isEdit' => true,
            'plans' => $plans,
            'selectedPlanIds' => $selectedPlanIds,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
        ]);
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->canEdit('members')) {
            abort(403, 'Permission Denied: You do not have permission to edit members.');
        }

        $member = ArmMember::findOrFail($id);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'display_name'          => 'required|string|min:2|max:250',
            'user_email'            => 'required|email:rfc|max:150|unique:iassw_arm_members,arm_user_email,' . $member->arm_member_id . ',arm_member_id',
            'status'                => 'required|in:1,2,3,4',
            'country_id'            => 'nullable|exists:countries,id',
            'state_id'              => 'nullable|exists:states,id',
            'city_id'               => 'nullable|exists:cities,id',
            'plans'                 => 'nullable|array',
            'plans.*'               => 'integer|exists:iassw_arm_subscription_plans,arm_subscription_plan_id',
            'is_paid'               => 'nullable|boolean',
            'is_lifetime'           => 'nullable|boolean',
            'membership_started_at' => 'nullable|date',
            'membership_expires_at' => 'nullable|date',
            'last_paid_amount'      => 'nullable|numeric|min:0|max:999999.99',
        ], [
            'display_name.required'    => 'Full Name / Institution Name is required.',
            'display_name.min'         => 'Full Name / Institution Name must be at least 2 characters.',
            'user_email.required'      => 'Email Address is required.',
            'user_email.email'         => 'Please enter a valid email address.',
            'user_email.unique'        => 'This email address is already registered to another member.',
            'last_paid_amount.numeric' => 'Last Paid Amount must be a valid number.',
            'last_paid_amount.min'     => 'Last Paid Amount cannot be negative.',
            'plans.*.exists'           => 'One or more selected subscription plans are invalid.',
        ]);

        $validator->after(function ($v) use ($request) {
            if ($request->filled('state_id') && $request->filled('country_id')) {
                $validState = State::where('id', $request->input('state_id'))
                    ->where('country_id', $request->input('country_id'))
                    ->exists();
                if (!$validState) {
                    $v->errors()->add('state_id', 'Selected State / Province does not belong to the chosen Country.');
                }
            }
            if ($request->filled('city_id') && $request->filled('state_id')) {
                $validCity = City::where('id', $request->input('city_id'))
                    ->where('state_id', $request->input('state_id'))
                    ->exists();
                if (!$validCity) {
                    $v->errors()->add('city_id', 'Selected City does not belong to the chosen State / Province.');
                }
            }
            if (!$request->boolean('is_lifetime') && $request->filled('membership_started_at') && $request->filled('membership_expires_at')) {
                try {
                    $s = \Carbon\Carbon::parse($request->input('membership_started_at'));
                    $e = \Carbon\Carbon::parse($request->input('membership_expires_at'));
                    if ($e->lt($s)) {
                        $v->errors()->add('membership_expires_at', 'Membership Expiry Date cannot be earlier than the Membership Taken Date.');
                    }
                } catch (\Throwable $ex) {
                }
            }
        });

        $validator->validate();

        $selectedPlans = array_map('intval', $request->input('plans', []));
        $serializedPlans = !empty($selectedPlans) ? serialize($selectedPlans) : '';
        $paidPlanIds = array_values(array_filter($selectedPlans, fn ($id) => $id > 1));
        $isPaid = $request->boolean('is_paid') || !empty($paidPlanIds);
        $isLifetime = $isPaid && ($request->boolean('is_lifetime') || !empty(array_intersect($paidPlanIds, [5, 6, 7])));
        $startedAt = $isPaid
            ? ($request->filled('membership_started_at') ? \Carbon\Carbon::parse($request->input('membership_started_at'))->startOfDay() : $member->membership_started_at)
            : null;
        $expiresAt = ($isPaid && !$isLifetime)
            ? ($request->filled('membership_expires_at') ? \Carbon\Carbon::parse($request->input('membership_expires_at'))->endOfDay() : $member->membership_expires_at)
            : null;

        $wasPaid = (bool) $member->is_paid;
        $oldAmount = $member->last_paid_amount;

        $newDisplayName = trim($request->input('display_name'));
        $member->update([
            'arm_display_name' => $newDisplayName,
            'arm_user_email' => trim($request->input('user_email')),
            'arm_primary_status' => (int) $request->input('status', 1),
            'arm_user_plan_ids' => $serializedPlans,
            'country_id' => $request->input('country_id') ?: null,
            'state_id' => $request->input('state_id') ?: null,
            'city_id' => $request->input('city_id') ?: null,
            'is_paid' => $isPaid,
            'is_lifetime' => $isLifetime,
            'latest_plan_id' => $paidPlanIds[0] ?? $member->latest_plan_id,
            'membership_started_at' => $startedAt,
            'membership_expires_at' => $expiresAt,
            'last_paid_amount' => $request->filled('last_paid_amount') ? (float) $request->input('last_paid_amount') : $member->last_paid_amount,
            'last_payment_at' => (!$wasPaid && $isPaid) ? ($startedAt ?: now()) : $member->last_payment_at,
        ]);

        // Keep linked Portal Membership delegate_name synced when Admin updates member display name
        if (!empty($member->membership_number)) {
            Membership::where('membership_number', $member->membership_number)
                ->update(['delegate_name' => $newDisplayName]);
        }

        // Log manual payment into ledger when Admin newly marks a member paid or updates paid amount
        $newAmount = $request->filled('last_paid_amount') ? (float) $request->input('last_paid_amount') : null;
        if ($isPaid && ((!$wasPaid) || ($newAmount !== null && (float) $oldAmount !== $newAmount))) {
            ArmPaymentLog::create([
                'arm_user_id'            => $member->arm_user_id,
                'arm_plan_id'            => (int) ($paidPlanIds[0] ?? $member->latest_plan_id ?? 0),
                'arm_payment_gateway'    => 'admin_manual',
                'arm_payment_type'       => $isLifetime ? 'one_time' : 'subscription',
                'arm_token'              => 'ADM-' . $member->arm_member_id . '-' . date('YmdHis'),
                'arm_payer_email'        => $member->arm_user_email,
                'arm_transaction_id'     => 'ADM-' . $member->arm_member_id . '-' . date('YmdHis'),
                'arm_amount'             => $newAmount ?? (float) ($member->last_paid_amount ?? 0),
                'arm_currency'           => 'USD',
                'arm_transaction_status' => 'success',
                'arm_payment_date'       => $startedAt ?: now(),
                'arm_created_date'       => now(),
                'arm_response_text'      => 'Recorded manually by Admin on member update',
            ]);
        }

        return redirect()->route('admin.members.index')
            ->with('ok', "Member \"{$member->arm_display_name}\" (#{$member->arm_member_id}) updated successfully!");
    }

    /**
     * Remove the specified member from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user()->canDelete('members')) {
            abort(403, 'Permission Denied: You do not have permission to delete members.');
        }

        $member = ArmMember::findOrFail($id);
        $name = $member->arm_display_name;
        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('ok', "Member \"{$name}\" (#{$id}) was deleted successfully.");
    }
}
