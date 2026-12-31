<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Membership;
use App\Models\MembershipApplication;
use App\Models\MembershipInvoice;
use App\Models\MembershipPayment;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MembershipApplicationController extends Controller
{
    /**
     * Apply shared search & filter constraints to a MembershipApplication query.
     */
    private function applyFilters($query, Request $request, ?string $globalSearch = null)
    {
        $rawSearch = $globalSearch;
        if ($rawSearch === null) {
            $reqSearch = $request->input('search', '');
            $rawSearch = is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch;
        }
        $search = trim((string) $rawSearch);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('applicant_name', 'like', "%{$search}%")
                    ->orWhere('applicant_email', 'like', "%{$search}%")
                    ->orWhere('organization_name', 'like', "%{$search}%")
                    ->orWhereHas('country', fn($cq) => $cq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('membershipPlan', fn($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($planId = $request->input('plan_id')) {
            $query->where('membership_plan_id', (int) $planId);
        }

        if ($countryId = $request->input('country_id')) {
            $query->where('country_id', (int) $countryId);
        }

        if ($stateId = $request->input('state_id')) {
            $query->where('state_id', (int) $stateId);
        }

        if ($cityId = $request->input('city_id')) {
            $query->where('city_id', (int) $cityId);
        }

        if ($paymentStatus = $request->input('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        return $query;
    }

    /**
     * Display the membership applications dashboard (DataTables loads rows via server-side AJAX).
     */
    public function index(Request $request)
    {
        $plans = MembershipPlan::orderBy('name', 'asc')->get();
        $countries = Country::orderBy('name', 'asc')->get(['id', 'name', 'iso2', 'flag_emoji']);
        $states = $request->filled('country_id')
            ? \App\Models\State::where('country_id', (int) $request->input('country_id'))->orderBy('name', 'asc')->get(['id', 'name', 'state_code'])
            : collect();
        $cities = $request->filled('state_id')
            ? \App\Models\City::where('state_id', (int) $request->input('state_id'))->orderBy('name', 'asc')->get(['id', 'name'])
            : collect();

        $counts = [
            'total' => MembershipApplication::count(),
            'pending_payment' => MembershipApplication::where('status', 'pending_payment')->count(),
            'under_review' => MembershipApplication::where('status', 'under_review')->count(),
            'approved' => MembershipApplication::where('status', 'approved')->count(),
            'rejected' => MembershipApplication::where('status', 'rejected')->count(),
        ];

        return view('backend.applications.index', compact(
            'plans',
            'countries',
            'states',
            'cities',
            'counts'
        ));
    }

    /**
     * Server-Side DataTables AJAX Endpoint for Membership Applications.
     */
    public function datatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $dtSearch = $request->input('search.value');
        $recordsTotal = MembershipApplication::count();

        $baseQuery = MembershipApplication::with([
            'country.economicCategory',
            'stateRecord',
            'cityRecord',
            'membershipPlan',
        ]);

        $filteredQuery = $this->applyFilters($baseQuery, $request, is_string($dtSearch) ? $dtSearch : null);
        $recordsFiltered = (clone $filteredQuery)->count();

        // Column sorting map matching DataTables column order
        $sortableColumns = [
            0 => 'application_number',
            1 => 'first_name',
            2 => 'country_id',
            3 => 'membership_plan_id',
            4 => 'applied_total_amount',
            5 => 'payment_status',
            6 => 'status',
            7 => 'created_at',
        ];

        $orderColIdx = (int) $request->input('order.0.column', 7);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderColumn = $sortableColumns[$orderColIdx] ?? 'created_at';

        $rows = $filteredQuery
            ->orderBy($orderColumn, $orderDir)
            ->orderBy('id', 'desc')
            ->skip($start)
            ->take($length)
            ->get();

        $statusStyles = [
            'draft' => ['bg' => '#f1f5f9', 'color' => '#475569'],
            'pending_payment' => ['bg' => '#fef3c7', 'color' => '#92400e'],
            'under_review' => ['bg' => '#dbeafe', 'color' => '#1d4ed8'],
            'approved' => ['bg' => '#dcfce7', 'color' => '#166534'],
            'rejected' => ['bg' => '#fee2e2', 'color' => '#991b1b'],
            'info_requested' => ['bg' => '#e0f2fe', 'color' => '#0369a1'],
        ];

        $data = $rows->map(function ($app) use ($statusStyles) {
            $showUrl = route('admin.applications.show', $app->id);
            $fullName = e(trim(($app->first_name ?? '') . ' ' . ($app->last_name ?? '')) ?: ($app->applicant_name ?? 'Applicant'));
            $email = e($app->applicant_email ?? '');
            $org = $app->organization_name ? '<div class="app-sub-meta"><i class="fa fa-university me-1"></i>' . e($app->organization_name) . '</div>' : '';

            $flag = e($app->country->flag_emoji ?? '');
            $countryName = e($app->country->name ?? 'Global');
            $subLoc = collect([$app->cityRecord->name ?? $app->city ?? null, $app->stateRecord->name ?? $app->state ?? null])
                ->filter()
                ->implode(', ');
            $cat = $app->country->economicCategory ?? null;
            $tierBadge = $cat
                ? '<span class="app-tier-pill" style="background:' . e($cat->badge_color ?? '#3b82f6') . ';">' . e($cat->code) . '</span>'
                : '';

            $planName = e($app->membershipPlan->name ?? 'Membership Plan');
            $planDuration = e(ucfirst($app->membershipPlan->duration_type ?? 'yearly'));

            $payStatus = (string) ($app->payment_status ?? 'pending');
            if ($payStatus === 'paid') {
                $payHtml = '<span class="app-pill" style="background:#dcfce7;color:#166534;"><i class="fa fa-check-circle me-1"></i>Paid</span>';
            } elseif ($payStatus === 'pending') {
                $payHtml = '<span class="app-pill" style="background:#fef3c7;color:#92400e;"><i class="fa fa-clock me-1"></i>Pending</span>';
            } else {
                $payHtml = '<span class="app-pill" style="background:#fee2e2;color:#991b1b;">' . e(ucfirst($payStatus)) . '</span>';
            }

            $stKey = (string) ($app->status ?? 'draft');
            $isApproved = ($stKey === 'approved');
            $stStyle = $statusStyles[$stKey] ?? $statusStyles['draft'];
            $stLabel = $isApproved ? 'Active' : e(ucwords(str_replace('_', ' ', $stKey)));
            $statusHtml = '<span class="app-pill" style="background:' . $stStyle['bg'] . ';color:' . $stStyle['color'] . ';">' . $stLabel . '</span>';

            $actionBtn = $isApproved
                ? '<a href="' . e($showUrl) . '" class="btn btn-sm btn-outline-success fw-semibold px-3" style="white-space:nowrap;">View &rarr;</a>'
                : '<a href="' . e($showUrl) . '" class="btn btn-sm btn-outline-primary fw-semibold px-3" style="white-space:nowrap;">Review &rarr;</a>';

            return [
                'application_number' => '<a href="' . e($showUrl) . '" class="app-code-link" style="white-space:nowrap;">' . e($app->application_number) . '</a>',
                'applicant' => '<div class="fw-semibold text-dark">' . $fullName . '</div><div class="app-sub-meta">' . $email . '</div>' . $org,
                'location' => '<div class="fw-semibold text-dark">' . ($flag ? $flag . ' ' : '') . $countryName . '</div>' . ($subLoc ? '<div class="app-sub-meta">' . e($subLoc) . '</div>' : ''),
                'plan' => '<div class="fw-semibold text-dark">' . $planName . '</div><div class="app-sub-meta">' . $planDuration . '</div>',
                'price' => '<div class="fw-bold text-dark">$' . number_format((float) $app->applied_total_amount, 2) . '</div><div class="app-sub-meta">' . e($app->currency ?: 'USD') . '</div>',
                'payment_status' => $payHtml,
                'status' => $statusHtml,
                'created_at' => '<div class="fw-semibold text-dark" style="white-space:nowrap;">' . ($app->created_at ? $app->created_at->format('Y-m-d') : '—') . '</div><div class="app-sub-meta">' . ($app->created_at ? $app->created_at->format('h:i A') : '') . '</div>',
                'actions' => $actionBtn,
            ];
        })->values();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Display the specified membership application details.
     */
    public function show($id)
    {
        $application = MembershipApplication::with([
            'country.economicCategory',
            'membershipPlan',
            'user',
            'formSubmissions.formVersion.membershipForm',
            'formSubmissions.values.field',
            'documents',
            'payments.gateway',
            'invoices',
            'statusHistories.user',
            'membership',
        ])->findOrFail($id);

        return view('backend.applications.show', compact('application'));
    }

    public function downloadTransferReceipt(int $id, int $paymentId): StreamedResponse
    {
        $payment = MembershipPayment::where('membership_application_id', $id)
            ->where('gateway_name', 'bank_transfer')->findOrFail($paymentId);
        $path = $payment->payment_method_details['transfer_proof']['receipt_path'] ?? null;
        $disk = Storage::disk('local');
        abort_unless($path && $disk->exists($path), 404);

        return $disk->download($path, 'transfer-receipt-'.$payment->id.'.'.pathinfo($path, PATHINFO_EXTENSION));
    }

    /**
     * Approve Application and Activate Official Membership.
     */
    public function approve(Request $request, $id)
    {
        $application = MembershipApplication::with(['membershipPlan', 'country'])->findOrFail($id);

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $membership = app(\App\Services\Payments\PaymentManager::class)->activatePaidApplication(
            $application,
            $request->notes ?: 'Application approved by administrator.',
            auth()->id()
        );

        return redirect()->back()->with('success', "Application approved and welcome email sent. Active Membership Number: {$membership->membership_number}");
    }

    /**
     * Reject Application with Reason.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $application = MembershipApplication::findOrFail($id);
        $application->transitionStatus('rejected', $request->rejection_reason, auth()->id());

        return redirect()->back()->with('success', 'Application marked as rejected.');
    }

    /**
     * Request Additional Documents or Information.
     */
    public function requestInfo(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'required|string|max:1000',
        ]);

        $application = MembershipApplication::findOrFail($id);
        $application->transitionStatus('info_requested', $request->remarks, auth()->id());

        return redirect()->back()->with('success', 'Additional information request sent to applicant.');
    }

    /**
     * Record Offline Bank Wire / Cash Payment.
     */
    public function recordPayment(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'transaction_id' => 'required|string|max:100',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $application = MembershipApplication::findOrFail($id);

        $payment = MembershipPayment::create([
            'membership_application_id' => $application->id,
            'user_id' => $application->user_id,
            'gateway_name' => 'bank_transfer',
            'transaction_id' => $request->transaction_id,
            'gateway_order_id' => $request->transaction_id,
            'amount' => $request->amount,
            'currency' => $application->applied_currency ?: 'USD',
            'status' => 'completed',
            'webhook_verified' => true,
            'paid_at' => $request->payment_date,
            'payment_method_details' => [
                'method' => 'bank_transfer_manual',
                'admin_id' => auth()->id(),
                'notes' => $request->notes,
            ],
        ]);

        $application->update(['payment_status' => 'paid']);

        // Generate Invoice
        MembershipInvoice::firstOrCreate(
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
                'total' => $request->amount,
                'currency' => $application->applied_currency ?: 'USD',
                'status' => 'paid',
                'invoice_date' => now()->toDateString(),
            ]
        );

        if ($application->status !== 'approved') {
            $application->transitionStatus(
                'under_review',
                'Payment manually recorded by admin (' . $request->transaction_id . '). Awaiting approval to activate membership.',
                auth()->id()
            );

            return redirect()->back()->with('success', 'Payment recorded and invoice issued. Status is now Under Review — click Approve to activate membership.');
        }

        $membership = app(\App\Services\Payments\PaymentManager::class)->activatePaidApplication(
            $application,
            'Payment manually recorded by admin (' . $request->transaction_id . ') for approved application.',
            auth()->id()
        );

        return redirect()->back()->with('success', "Payment recorded, invoice issued, and membership activated ({$membership->membership_number}).");
    }

    /**
     * Export applications to CSV (respecting active filters).
     */
    public function export(Request $request): StreamedResponse
    {
        $applications = $this->applyFilters(
            MembershipApplication::with(['country', 'stateRecord', 'cityRecord', 'membershipPlan'])->orderBy('id', 'desc'),
            $request
        )->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="membership_applications_' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream(function () use ($applications) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Application Number',
                'Full Name',
                'Email',
                'Phone',
                'Organization',
                'Country',
                'Plan',
                'Currency',
                'Total Amount',
                'Payment Status',
                'Application Status',
                'Submitted At',
            ]);

            foreach ($applications as $app) {
                fputcsv($handle, [
                    $app->application_number,
                    $app->first_name . ' ' . $app->last_name,
                    $app->email,
                    $app->phone,
                    $app->organization_name,
                    $app->country->name ?? '',
                    $app->membershipPlan->name ?? '',
                    $app->applied_currency,
                    $app->applied_total_amount,
                    $app->payment_status,
                    $app->status,
                    $app->created_at->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
