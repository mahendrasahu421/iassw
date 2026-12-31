<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ArmSubscriptionPlan;
use App\Models\Country;
use App\Models\Membership;
use App\Models\MembershipApplication;
use App\Models\MembershipDocument;
use App\Models\MembershipForm;
use App\Models\MembershipFormVersion;
use App\Models\MembershipFormField;
use App\Models\MembershipFormSubmission;
use App\Models\MembershipInvoice;
use App\Models\MembershipPayment;
use App\Models\MembershipPlan;
use App\Models\MembershipSubmissionValue;
use App\Models\PaymentGateway;
use App\Models\User;
use App\Services\EconomicDataService;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MembershipRegistrationController extends Controller
{
    protected EconomicDataService $economicService;
    protected PaymentManager $paymentManager;

    public function __construct(EconomicDataService $economicService, PaymentManager $paymentManager)
    {
        $this->economicService = $economicService;
        $this->paymentManager = $paymentManager;
    }

    /**
     * Step 1 Page: Show all Membership Plans (without prices).
     * If ?plan= is passed, redirect directly to that plan's dedicated Step 2 page.
     */
    public function index(Request $request)
    {
        $data = $this->buildFlowViewData($request, null, 1);

        if (!empty($data['preselectedPlan'])) {
            $redirectParams = [
                'planSlug' => $data['preselectedPlan']->slug,
            ];
            if ($data['actionMode'] !== 'join') {
                $redirectParams['action'] = $data['actionMode'];
            }
            if (!empty($data['hasExplicitCountry']) && !empty($data['selectedCountry']?->iso2)) {
                $redirectParams['country'] = $data['selectedCountry']->iso2;
            }
            return redirect()->route('members.join.plan', $redirectParams);
        }

        return view('frontend.membership_flow', $data);
    }

    /**
     * Step 2 Page: Dedicated page for selected Plan's Categories, Prices & Country Dropdown.
     */
    public function showPlan(Request $request, string $planSlug)
    {
        $data = $this->buildFlowViewData($request, $planSlug, 2);
        if (empty($data['selectedPlan'])) {
            return redirect()->route('members.join');
        }

        return view('frontend.membership_flow', $data);
    }

    /**
     * Step 3 Page: Dedicated page for matched Subcategory & Dynamic Application Form.
     */
    public function applyPlan(Request $request, string $planSlug)
    {
        $data = $this->buildFlowViewData($request, $planSlug, 3);
        if (empty($data['selectedPlan'])) {
            return redirect()->route('members.join');
        }

        return view('frontend.membership_flow', $data);
    }

    /**
     * Shared helper to build data for Step 1, Step 2, and Step 3 dedicated pages.
     */
    private function buildFlowViewData(Request $request, ?string $planSlug = null, int $pageStep = 1): array
    {
        $countries = Country::with(['economicCategory', 'latestEconomicData'])
            ->orderBy('name', 'asc')
            ->get();

        $plans = MembershipPlan::with(['features', 'categoryPrices.economicCategory', 'countryPrices'])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $actionMode = strtolower(trim((string) $request->input('action', $request->input('mode', 'join'))));
        $memberPrefill = $this->resolveMemberPrefill();

        // Selected country from query, saved member profile (when logged in/renewing), session, or default to US
        $hasExplicitCountry = $request->filled('country');
        $prefillIso = !empty($memberPrefill['country_iso2']) ? $memberPrefill['country_iso2'] : null;
        if (!$hasExplicitCountry && $prefillIso && ($actionMode === 'renew' || $pageStep >= 2)) {
            $selectedIso = $prefillIso;
            $hasExplicitCountry = true;
        } else {
            $selectedIso = $request->input('country', $prefillIso ?? session('membership_country', 'US'));
        }
        $selectedCountry = $countries->firstWhere('iso2', strtoupper((string) $selectedIso)) ?? $countries->first();

        // Store selected country in session
        if ($selectedCountry) {
            session(['membership_country' => $selectedCountry->iso2]);
        }

        // Calculate dynamic prices for all plans for the selected country
        $plansWithPricing = $plans->map(function ($plan) use ($selectedCountry) {
            $pricing = $plan->getPriceForCountry($selectedCountry);
            $plan->resolved_price = $pricing['price'];
            $plan->resolved_reg_fee = $pricing['registration_fee'];
            $plan->resolved_total = $pricing['total'];
            $plan->resolved_currency = $pricing['currency'];
            $plan->resolved_source_label = $pricing['source_label'];
            return $plan;
        });

        // Resolve plan from route slug OR query (?plan= / ?category=) OR saved member plan in renew mode
        $planQuery = strtolower(trim((string) ($planSlug ?? $request->input('plan') ?? $request->input('category') ?? '')));
        if ($planQuery === '' && $actionMode === 'renew' && !empty($memberPrefill['plan_id'])) {
            $planQuery = (string) $memberPrefill['plan_id'];
        }
        $selectedPlan = null;
        if ($planQuery !== '') {
            $selectedPlan = $plansWithPricing->first(function ($p) use ($planQuery) {
                return (string) $p->id === $planQuery
                    || strtolower((string) $p->slug) === $planQuery
                    || str_contains(strtolower((string) $p->slug), $planQuery)
                    || str_contains(strtolower((string) $p->name), $planQuery);
            });
        }
        $preselectedPlan = $selectedPlan;
        $preselectedPlanId = $selectedPlan?->id;

        $selectedEcoRows = $selectedCountry
            ? $selectedCountry->economicData()->orderByDesc('indicator_year')->orderByDesc('id')->get()->unique('indicator_type')->keyBy('indicator_type')
            : collect();

        $gateways = $this->paymentManager->getAvailableGateways($selectedCountry);

        // Map each parent plan to its official IM* subcategories via membership_plan_id FK
        $armPlans = ArmSubscriptionPlan::where('arm_subscription_plan_is_delete', 0)
            ->where('arm_subscription_plan_status', 1)
            ->orderBy('arm_subscription_plan_id', 'asc')
            ->get();

        $armPlansByPlanId = $armPlans->whereNotNull('membership_plan_id')->groupBy('membership_plan_id');

        $planSubcategoriesMap = [];
        foreach ($plansWithPricing as $p) {
            $subs = $armPlansByPlanId->get($p->id, collect())->map(function ($ap) {
                return [
                    'id'         => $ap->arm_subscription_plan_id,
                    'code'       => $ap->plan_code,
                    'name'       => $ap->arm_subscription_plan_name,
                    'tier_code'  => $ap->tier_code,
                    'tier_label' => $ap->tier_label,
                    'amount'     => (float) $ap->arm_subscription_plan_amount,
                ];
            })->values()->all();

            $planSubcategoriesMap[$p->id] = $subs;
        }

        $initGdp = isset($selectedEcoRows['gdp_per_capita']) ? (float) $selectedEcoRows['gdp_per_capita']->indicator_value : null;
        $initialTierCode = $this->resolveGdpTierCode($initGdp, $selectedCountry->economicCategory->code ?? 'CAT_A');

        return compact(
            'countries',
            'selectedCountry',
            'plansWithPricing',
            'gateways',
            'preselectedPlanId',
            'preselectedPlan',
            'selectedPlan',
            'pageStep',
            'actionMode',
            'selectedEcoRows',
            'planSubcategoriesMap',
            'initialTierCode',
            'hasExplicitCountry',
            'memberPrefill'
        );
    }

    /**
     * Collect saved profile & latest application submission values for a logged-in member
     * so renewal/repeat applications arrive pre-filled (excluding passwords).
     */
    private function resolveMemberPrefill(): array
    {
        $user = Auth::user();
        if (!$user) {
            return ['has_prefill' => false];
        }

        $emailLower = trim(strtolower((string) $user->email));

        $membership = Membership::with(['membershipPlan', 'country', 'application.country', 'application.stateRecord', 'application.cityRecord', 'application.submission.values', 'application.documents'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->first();

        $latestApp = MembershipApplication::with(['membershipPlan', 'country', 'stateRecord', 'cityRecord', 'submission.values', 'documents'])
            ->where(function ($w) use ($user, $emailLower) {
                $w->where('user_id', $user->id);
                if ($emailLower !== '') {
                    $w->orWhereRaw('LOWER(applicant_email) = ?', [$emailLower]);
                }
            })
            ->orderByDesc('id')
            ->first();

        $armMember = $emailLower !== ''
            ? \App\Models\ArmMember::with(['country', 'state', 'city', 'latestPlan'])->whereRaw('LOWER(arm_user_email) = ?', [$emailLower])->first()
            : null;

        // Parse name fallback
        $rawFullName = trim((string) ($latestApp->applicant_name ?? $armMember->arm_display_name ?? $user->name ?? ''));
        $nameParts = $rawFullName !== '' ? preg_split('/\s+/', $rawFullName, 2) : [];
        $firstName = trim((string) ($latestApp->first_name ?? ($nameParts[0] ?? '')));
        $lastName = trim((string) ($latestApp->last_name ?? ($nameParts[1] ?? '')));
        if ($rawFullName === '' && ($firstName !== '' || $lastName !== '')) {
            $rawFullName = trim($firstName . ' ' . $lastName);
        }

        $country = $membership?->country ?? $latestApp?->country ?? $armMember?->country;
        $planId = $membership?->membership_plan_id ?? $latestApp?->membership_plan_id;

        // Map ARMember plan name to MembershipPlan ID if no portal plan ID exists
        if (!$planId && $armMember && $armMember->latestPlan) {
            $armPlanName = strtolower((string) $armMember->latestPlan->arm_subscription_plan_name);
            $matchedPlan = MembershipPlan::where('is_active', true)->get()->first(function ($p) use ($armPlanName) {
                $slug = strtolower((string) $p->slug);
                if (str_contains($armPlanName, 'school') && str_contains($slug, 'school')) return true;
                if (str_contains($armPlanName, 'life') && str_contains($slug, 'life')) return true;
                if (str_contains($armPlanName, 'student') && str_contains($slug, 'student')) return true;
                if (str_contains($armPlanName, 'affiliate') && str_contains($slug, 'affiliate')) return true;
                if (str_contains($armPlanName, 'individual') && str_contains($slug, 'individual') && !str_contains($slug, 'life')) return true;
                return false;
            });
            $planId = $matchedPlan?->id;
        }

        $submissionValues = [];
        $submissionLabels = [];
        $existingFiles = [];
        $existingFilesByLabel = [];

        $sourceSubmission = $latestApp?->submission ?? $membership?->application?->submission;
        $sourceDocs = $latestApp?->documents ?? $membership?->application?->documents ?? collect();
        $docsByKey = $sourceDocs->keyBy('field_key');

        if ($sourceSubmission && $sourceSubmission->values) {
            foreach ($sourceSubmission->values as $sv) {
                $fKey = (string) $sv->field_key;
                $fType = strtolower((string) $sv->field_type);
                $fLabelNorm = strtolower(trim(preg_replace('/\s+/', ' ', (string) $sv->field_label)));
                $rawVal = (string) ($sv->field_value ?? '');

                // Never expose stored password values to the frontend
                if ($fType === 'password' || str_contains(strtolower($fKey), 'password') || str_contains($fLabelNorm, 'password')) {
                    continue;
                }

                if (in_array($fType, ['file_upload', 'multi_file', 'image_upload'], true)) {
                    if ($rawVal !== '') {
                        $doc = $docsByKey->get($fKey);
                        $fileEntry = [
                            'path' => $rawVal,
                            'name' => $doc?->original_name ?: basename($rawVal),
                            'url'  => Storage::disk('public')->url($rawVal),
                        ];
                        $existingFiles[$fKey] = $fileEntry;
                        if ($fLabelNorm !== '') {
                            $existingFilesByLabel[$fLabelNorm] = $fileEntry;
                        }
                    }
                    continue;
                }

                // Decode JSON arrays (checkboxes / multi_select) cleanly
                $decoded = json_decode($rawVal, true);
                $valOut = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : $rawVal;

                $submissionValues[$fKey] = $valOut;
                if ($fLabelNorm !== '') {
                    $submissionLabels[$fLabelNorm] = $valOut;
                }
            }
        }

        // Also enrich core fields from submission values/labels if top-level columns were empty
        $subAddress = $latestApp?->address ?: '';
        if ($subAddress === '') {
            foreach (array_merge($submissionValues, $submissionLabels) as $k => $v) {
                $kl = strtolower((string) $k);
                if (str_contains($kl, 'email')) {
                    continue;
                }
                if (is_string($v) && $v !== '' && (str_contains($kl, 'address') || str_contains($kl, 'adress') || str_contains($kl, 'mailing') || str_contains($kl, 'maliing'))) {
                    $subAddress = $v;
                    break;
                }
            }
        }

        $subUsername = $armMember?->arm_user_login ?: '';
        if ($subUsername === '') {
            foreach (array_merge($submissionValues, $submissionLabels) as $k => $v) {
                $kl = strtolower((string) $k);
                if (is_string($v) && $v !== '' && (str_contains($kl, 'user_name') || str_contains($kl, 'user name') || str_contains($kl, 'username'))) {
                    $subUsername = $v;
                    break;
                }
            }
        }

        $subDisplayName = $armMember?->arm_display_name ?: $rawFullName;
        foreach ($submissionValues as $k => $v) {
            if (is_string($v) && $v !== '' && str_contains(strtolower($k), 'display_name')) {
                $subDisplayName = $v;
                break;
            }
        }

        return [
            'has_prefill' => true,
            'is_logged_in' => true,
            'plan_id' => $planId,
            'country_id' => $country?->id,
            'country_iso2' => $country?->iso2,
            'country_name' => $country?->name ?? '',
            'state_id' => $latestApp?->state_id ?? $armMember?->state_id,
            'state_name' => $latestApp?->stateRecord?->name ?? $latestApp?->state ?? $armMember?->state?->name ?? '',
            'city_id' => $latestApp?->city_id ?? $armMember?->city_id,
            'city_name' => $latestApp?->cityRecord?->name ?? $latestApp?->city ?? $armMember?->city?->name ?? '',
            'first_name' => $firstName,
            'last_name' => $lastName,
            'full_name' => $rawFullName,
            'display_name' => $subDisplayName,
            'username' => $subUsername,
            'email' => (string) ($latestApp?->applicant_email ?: $user->email ?: ''),
            'phone' => (string) ($latestApp?->applicant_phone ?: ''),
            'organization_name' => (string) ($latestApp?->organization_name ?: $membership?->institution_name ?: $armMember?->institution_name ?: ''),
            'address' => (string) $subAddress,
            'postal_code' => (string) ($latestApp?->postal_code ?: ''),
            'submission_values' => $submissionValues,
            'submission_labels' => $submissionLabels,
            'existing_files' => $existingFiles,
            'existing_files_by_label' => $existingFilesByLabel,
        ];
    }

    /**
     * AJAX Endpoint: Get country economic data & recalculated plan prices.
     */
    public function getCountryData(Request $request)
    {
        $countryId = $request->input('country_id');
        $iso2 = $request->input('iso2');

        $country = $countryId
            ? Country::with(['economicCategory', 'latestEconomicData'])->find($countryId)
            : Country::with(['economicCategory', 'latestEconomicData'])->where('iso2', strtoupper($iso2))->first();

        if (!$country) {
            return response()->json(['success' => false, 'error' => 'Country not found'], 404);
        }

        session(['membership_country' => $country->iso2]);

        // Get latest economic indicators
        $ecoData = $country->latestEconomicData;
        $ecoRows = $country->economicData()->orderByDesc('indicator_year')->orderByDesc('id')->get()->unique('indicator_type')->keyBy('indicator_type');

        $plans = MembershipPlan::with(['features'])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $pricingList = [];
        foreach ($plans as $plan) {
            $pricing = $plan->getPriceForCountry($country);
            $pricingList[$plan->id] = [
                'plan_id' => $plan->id,
                'name' => $plan->name,
                'base_price' => (float) $plan->base_price,
                'price' => (float) $pricing['price'],
                'registration_fee' => (float) $pricing['registration_fee'],
                'total' => (float) $pricing['total'],
                'currency' => $pricing['currency'],
                'source' => $pricing['source'],
                'source_label' => $pricing['source_label'],
            ];
        }

        $gdpPerCapita = isset($ecoRows['gdp_per_capita']) ? (float) $ecoRows['gdp_per_capita']->indicator_value : ($ecoData ? (float) $ecoData->gdp_per_capita : null);
        $totalGdp = isset($ecoRows['total_gdp']) ? (float) $ecoRows['total_gdp']->indicator_value : null;
        $ppp = isset($ecoRows['ppp']) ? (float) $ecoRows['ppp']->indicator_value : null;
        $dataYear = $ecoRows['gdp_per_capita']->indicator_year ?? ($ecoData ? $ecoData->year : null);
        $gdpTierCode = $this->resolveGdpTierCode($gdpPerCapita, $country->economicCategory->code ?? 'CAT_A');

        return response()->json([
            'success' => true,
            'country' => [
                'id' => $country->id,
                'name' => $country->name,
                'iso2' => $country->iso2,
                'iso3' => $country->iso3,
                'flag_emoji' => $country->flag_emoji,
                'currency_code' => $country->currency_code,
                'currency_symbol' => $country->currency_symbol,
                'gdp_tier_code' => $gdpTierCode,
                'economic_category' => [
                    'id' => $country->economicCategory->id ?? null,
                    'code' => $country->economicCategory->code ?? 'CAT_A',
                    'name' => $country->economicCategory->name ?? 'Standard Category',
                    'multiplier' => (float) ($country->economicCategory->price_multiplier ?? 1.0),
                    'badge_color' => $country->economicCategory->badge_color ?? '#0284c7',
                    'badge_bg' => $country->economicCategory->badge_bg ?? '#e0f2fe',
                ],
                'gdp_per_capita' => $gdpPerCapita,
                'total_gdp' => $totalGdp,
                'ppp' => $ppp,
                'data_year' => $dataYear,
            ],
            'pricing' => $pricingList,
        ]);
    }

    /**
     * AJAX Endpoint: Get dynamic form schema assigned to a plan.
     */
    public function getPlanForm(Request $request, $planId)
    {
        $countryId = $request->input('country_id');
        $plan = MembershipPlan::findOrFail($planId);

        // Find assigned form
        $planFormQuery = $plan->planForms()->orderBy('sort_order', 'asc');
        if ($countryId) {
            $planForm = (clone $planFormQuery)->where('country_id', $countryId)->first()
                ?: $planFormQuery->whereNull('country_id')->first();
        } else {
            $planForm = $planFormQuery->whereNull('country_id')->first();
        }

        if (!$planForm || !$planForm->membershipForm) {
            // Fallback: pick any active form
            $form = MembershipForm::where('is_active', true)->first();
        } else {
            $form = $planForm->membershipForm;
        }

        if (!$form) {
            return response()->json(['success' => false, 'error' => 'No active application form found.'], 404);
        }

        $version = $form->publishedVersion()->first()
            ?: $form->versions()->where('status', 'draft')->has('fields')->orderByDesc('version_number')->first()
            ?: $form->versions()->has('fields')->orderByDesc('version_number')->first()
            ?: $form->latestVersion()->first();

        if (!$version) {
            return response()->json(['success' => false, 'error' => 'Form has no published schema.'], 404);
        }

        $schema = is_array($version->schema_json) ? $version->schema_json : (json_decode((string) $version->schema_json, true) ?: []);
        if (empty($schema) && $version->fields()->exists()) {
            $schema = $version->compileSchema();
        }

        return response()->json([
            'success' => true,
            'form' => [
                'id' => $form->id,
                'name' => $form->name,
                'code' => $form->code,
                'version_id' => $version->id,
                'version_number' => $version->version_number,
                'schema' => $schema,
            ]
        ]);
    }

    /**
     * Submit Membership Application (Dynamic Form Handling & Server Validation).
     */
    public function submitApplication(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:membership_plans,id',
            'country_id' => 'required|exists:countries,id',
            'form_version_id' => 'required|exists:membership_form_versions,id',
        ]);

        $version = MembershipFormVersion::with('fields.options')->findOrFail($request->form_version_id);
        $dynamicData = $request->input('form_data', []);

        // Auto-extract core applicant details from Form Builder fields when hardcoded fallback section is hidden
        $firstName = trim((string) $request->input('first_name', ''));
        $lastName = trim((string) $request->input('last_name', ''));
        $fullName = '';
        $email = trim((string) $request->input('email', ''));
        $phone = trim((string) $request->input('phone', ''));
        $orgName = trim((string) $request->input('organization_name', ''));
        $password = (string) $request->input('password', '');
        $dynState = '';
        $dynCity = '';

        foreach ($version->fields as $field) {
            $rawVal = $dynamicData[$field->field_key] ?? null;
            $val = is_array($rawVal) ? implode(', ', $rawVal) : trim((string) $rawVal);
            if ($val === '') {
                continue;
            }
            $k = strtolower((string) $field->field_key);
            $lbl = strtolower((string) $field->label);
            $t = strtolower((string) $field->field_type);

            if ($email === '' && ($t === 'email' || str_contains($k, 'email') || str_contains($lbl, 'email'))) {
                $email = $val;
            } elseif ($password === '' && ($t === 'password' || str_contains($k, 'password') || str_contains($lbl, 'password'))) {
                $password = $val;
            } elseif ($phone === '' && ($t === 'phone' || str_contains($k, 'phone') || str_contains($lbl, 'phone') || str_contains($lbl, 'contact number'))) {
                $phone = $val;
            } elseif ($firstName === '' && (str_contains($k, 'first_name') || str_contains($lbl, 'first name'))) {
                $firstName = $val;
            } elseif ($lastName === '' && (str_contains($k, 'last_name') || str_contains($lbl, 'last name'))) {
                $lastName = $val;
            } elseif ($orgName === '' && (str_contains($k, 'org') || str_contains($k, 'institution') || str_contains($k, 'school') || str_contains($lbl, 'school') || str_contains($lbl, 'institution') || str_contains($lbl, 'university') || str_contains($lbl, 'organization'))) {
                $orgName = $val;
            } elseif ($fullName === '' && (str_contains($k, 'full_name') || str_contains($k, 'name') || str_contains($lbl, 'full name') || str_contains($lbl, 'account name'))) {
                $fullName = $val;
            } elseif ($dynState === '' && ($t === 'state' || str_contains($k, 'state') || str_contains($lbl, 'state'))) {
                $dynState = $val;
            } elseif ($dynCity === '' && ($t === 'city' || str_contains($k, 'city') || str_contains($lbl, 'city'))) {
                $dynCity = $val;
            }
        }

        if ($firstName === '' && $fullName !== '') {
            $parts = preg_split('/\s+/', $fullName, 2);
            $firstName = $parts[0] ?? $fullName;
            if ($lastName === '' && isset($parts[1])) {
                $lastName = $parts[1];
            }
        }
        if ($firstName === '' && $orgName !== '') {
            $firstName = $orgName;
        }
        if ($firstName === '' && Auth::check()) {
            $firstName = (string) Auth::user()->name;
        }
        if ($email === '' && Auth::check()) {
            $email = (string) Auth::user()->email;
        }

        $request->merge([
            'first_name' => $firstName ?: 'Applicant',
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone ?: null,
            'organization_name' => $orgName ?: null,
            'password' => $password !== '' ? $password : null,
        ]);

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:50',
            'organization_name' => 'nullable|string|max:200',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
            'password' => 'nullable|string|min:8',
        ]);

        $country = Country::findOrFail($request->country_id);
        $stateModel = $request->filled('state_id') ? \App\Models\State::find($request->state_id) : null;
        $cityModel = $request->filled('city_id') ? \App\Models\City::find($request->city_id) : null;
        $plan = MembershipPlan::findOrFail($request->plan_id);

        // Calculate locked pricing on server
        $pricing = $plan->getPriceForCountry($country);

        DB::beginTransaction();
        try {
            // Find or create User
            $user = Auth::user();
            if (!$user) {
                $user = User::where('email', $request->email)->first();
                if (!$user) {
                    $user = User::create([
                        'name' => trim($request->first_name . ' ' . $request->last_name),
                        'email' => $request->email,
                        'password' => Hash::make($request->password ?: Str::random(12)),
                        'role' => 'member',
                    ]);
                }
            }

            // Create Application Record
            $application = MembershipApplication::create([
                'application_number' => MembershipApplication::generateNumber(),
                'user_id' => $user->id,
                'membership_plan_id' => $plan->id,
                'country_id' => $country->id,
                'state_id' => $stateModel?->id,
                'city_id' => $cityModel?->id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'applicant_name' => trim($request->first_name . ' ' . $request->last_name),
                'applicant_email' => $request->email,
                'applicant_phone' => $request->phone,
                'organization_name' => $request->organization_name,
                'address' => $request->input('address', ''),
                'state' => $stateModel?->name ?? ($dynState !== '' ? $dynState : $request->input('state', '')),
                'city' => $cityModel?->name ?? ($dynCity !== '' ? $dynCity : $request->input('city', '')),
                'postal_code' => $request->input('postal_code', ''),
                'currency' => $pricing['currency'],
                'applied_base_price' => $pricing['price'],
                'applied_reg_fee' => $pricing['registration_fee'],
                'applied_total_amount' => $pricing['total'],
                'pricing_breakdown' => $pricing,
                'status' => 'pending_payment',
                'payment_status' => $pricing['total'] <= 0 ? 'paid' : 'pending',
            ]);

            // Create Form Submission Record
            $submission = MembershipFormSubmission::create([
                'membership_application_id' => $application->id,
                'membership_form_id' => $version->membership_form_id,
                'form_version_id' => $version->id,
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'submitted_at' => now(),
            ]);

            // Save Form Field Values & handle File Uploads
            $dynamicData = $request->input('form_data', []);
            $files = $request->allFiles()['form_files'] ?? [];
            $existingFormFiles = $request->input('existing_form_files', []);

            // Pre-index file paths already owned by this authenticated user so renewals can safely reuse prior uploads
            $ownedPriorPaths = [];
            if (Auth::check()) {
                $authUser = Auth::user();
                $authEmailLower = trim(strtolower((string) $authUser->email));
                $priorAppIds = MembershipApplication::where('id', '!=', $application->id)
                    ->where(function ($w) use ($authUser, $authEmailLower) {
                        $w->where('user_id', $authUser->id);
                        if ($authEmailLower !== '') {
                            $w->orWhereRaw('LOWER(applicant_email) = ?', [$authEmailLower]);
                        }
                    })
                    ->pluck('id');

                if ($priorAppIds->isNotEmpty()) {
                    $priorDocs = MembershipDocument::whereIn('membership_application_id', $priorAppIds)->get();
                    foreach ($priorDocs as $pd) {
                        if (!empty($pd->file_path)) {
                            $ownedPriorPaths[$pd->file_path] = $pd;
                        }
                    }
                    $priorSubIds = MembershipFormSubmission::whereIn('membership_application_id', $priorAppIds)->pluck('id');
                    if ($priorSubIds->isNotEmpty()) {
                        $priorFileVals = MembershipSubmissionValue::whereIn('form_submission_id', $priorSubIds)
                            ->whereIn('field_type', ['file_upload', 'multi_file', 'image_upload'])
                            ->get();
                        foreach ($priorFileVals as $pfv) {
                            if (!empty($pfv->field_value) && !isset($ownedPriorPaths[$pfv->field_value])) {
                                $ownedPriorPaths[$pfv->field_value] = null;
                            }
                        }
                    }
                }
            }

            foreach ($version->fields as $field) {
                $val = null;
                $fileOriginalName = null;
                $filePath = null;

                if (in_array($field->field_type, ['file_upload', 'multi_file', 'image_upload'])) {
                    if (isset($files[$field->field_key])) {
                        $uploadedFile = $files[$field->field_key];
                        $allowedMimes = $field->field_type === 'image_upload'
                            ? ['jpg', 'jpeg', 'png', 'webp']
                            : ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp'];
                        $validator = \Illuminate\Support\Facades\Validator::make(
                            ['file' => $uploadedFile],
                            ['file' => 'required|file|mimes:' . implode(',', $allowedMimes) . '|max:5120']
                        );
                        if ($validator->fails()) {
                            DB::rollBack();
                            return response()->json([
                                'success' => false,
                                'error' => 'Invalid file for "' . ($field->label ?: $field->field_key) . '". Allowed types: ' . strtoupper(implode(', ', $allowedMimes)) . ' (max 5 MB).',
                            ], 422);
                        }
                        $path = $uploadedFile->store('membership_documents/' . $application->application_number, 'public');
                        $filePath = $path;
                        $fileOriginalName = $uploadedFile->getClientOriginalName();
                        $val = $path;

                        // Create MembershipDocument record
                        MembershipDocument::create([
                            'membership_application_id' => $application->id,
                            'field_key' => $field->field_key,
                            'document_title' => $field->label ?: $field->field_key,
                            'original_name' => $fileOriginalName,
                            'file_path' => $path,
                            'file_size' => $uploadedFile->getSize(),
                            'mime_type' => $uploadedFile->getMimeType(),
                        ]);
                    } elseif (!empty($existingFormFiles[$field->field_key]) && is_string($existingFormFiles[$field->field_key])) {
                        $candidatePath = trim($existingFormFiles[$field->field_key]);
                        if (array_key_exists($candidatePath, $ownedPriorPaths)) {
                            $priorDoc = $ownedPriorPaths[$candidatePath];
                            $filePath = $candidatePath;
                            $fileOriginalName = $priorDoc?->original_name ?: basename($candidatePath);
                            $val = $candidatePath;

                            MembershipDocument::create([
                                'membership_application_id' => $application->id,
                                'field_key' => $field->field_key,
                                'document_title' => $field->label ?: $field->field_key,
                                'original_name' => $fileOriginalName,
                                'file_path' => $candidatePath,
                                'file_size' => $priorDoc?->file_size ?? 0,
                                'mime_type' => $priorDoc?->mime_type ?? 'application/octet-stream',
                            ]);
                        }
                    }
                } else {
                    $val = $dynamicData[$field->field_key] ?? null;
                    if (is_array($val)) {
                        $val = json_encode($val);
                    }
                }

                if ($val !== null) {
                    MembershipSubmissionValue::create([
                        'form_submission_id' => $submission->id,
                        'field_key' => $field->field_key,
                        'field_label' => $field->label ?: $field->field_key,
                        'field_type' => $field->field_type ?: 'text',
                        'field_value' => is_string($val) ? $val : json_encode($val),
                        'file_path' => $filePath,
                    ]);
                }
            }

            // If free plan, transition directly to under_review or approved
            if ($pricing['total'] <= 0) {
                $application->transitionStatus('under_review', 'Free membership application submitted.', $user->id);
            }

            DB::commit();

            // Bind checkout access to the submitting session (prevents IDOR guessing of app_no)
            $allowedApps = (array) $request->session()->get('allowed_checkout_apps', []);
            if (!in_array($application->application_number, $allowedApps, true)) {
                $allowedApps[] = $application->application_number;
                $request->session()->put('allowed_checkout_apps', array_slice($allowedApps, -20));
            }

            return response()->json([
                'success' => true,
                'application_id' => $application->id,
                'application_number' => $application->application_number,
                'total_amount' => $application->applied_total_amount,
                'currency' => $application->applied_currency,
                'is_free' => $application->applied_total_amount <= 0,
                'redirect_url' => route('membership.checkout.review', ['app_no' => $application->application_number]),
                'success_url' => route('membership.checkout.success', ['app_no' => $application->application_number]),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Application submission failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'We could not process your application at this time. Please review your details and try again.',
            ], 500);
        }
    }

    /**
     * Authorize access to a checkout application (owner user, admin staff, or submitting session).
     */
    protected function authorizeCheckoutAccess(MembershipApplication $application, ?Request $request = null): void
    {
        $user = Auth::user();
        if ($user) {
            if (method_exists($user, 'canAccessAdminPanel') && $user->canAccessAdminPanel()) {
                return;
            }
            if ($application->user_id && (int) $application->user_id === (int) $user->id) {
                return;
            }
        }

        $allowedApps = (array) session('allowed_checkout_apps', []);
        if (in_array($application->application_number, $allowedApps, true)) {
            return;
        }

        // Allow gateway return callbacks when matching a real pending payment order ID
        if ($request) {
            $gwOrderId = trim((string) ($request->query('session_id') ?: $request->input('razorpay_order_id') ?: ''));
            if ($gwOrderId !== '' && $application->payments()->where('gateway_order_id', $gwOrderId)->exists()) {
                return;
            }
        }

        abort(403, 'You do not have permission to access this membership checkout.');
    }

    /**
     * Checkout Review & Payment Gateway Selection Page.
     */
    public function reviewCheckout(Request $request, $appNo)
    {
        $application = MembershipApplication::with([
            'membershipPlan',
            'country.economicCategory',
            'formSubmissions.values.field',
            'documents'
        ])->where('application_number', $appNo)->firstOrFail();

        $this->authorizeCheckoutAccess($application, $request);

        if ($application->payment_status === 'paid') {
            return redirect()->route('membership.checkout.success', $appNo);
        }

        $gateways = $this->paymentManager->getAvailableGateways($application->country, $application->applied_currency);

        $publicOffers = \Illuminate\Support\Facades\Schema::hasTable('membership_discounts')
            ? \App\Models\MembershipDiscount::where('is_active', true)
                ->where('show_on_frontend', true)
                ->where(function ($q) use ($application) {
                    $q->whereNull('membership_plan_id')
                      ->orWhere('membership_plan_id', $application->membership_plan_id);
                })
                ->orderByDesc('discount_value')
                ->get()
                ->filter(fn($d) => $d->is_currently_valid)
                ->values()
            : collect();

        return view('frontend.membership_checkout', compact('application', 'gateways', 'publicOffers'));
    }

    /**
     * Apply a Discount / Promo Code to a pending Membership Application on Checkout.
     */
    public function applyDiscount(Request $request, $appNo)
    {
        $request->validate(['discount_code' => 'required|string|max:50']);

        $application = MembershipApplication::where('application_number', $appNo)->firstOrFail();
        $this->authorizeCheckoutAccess($application, $request);
        if ($application->payment_status === 'paid') {
            return redirect()->route('membership.checkout.review', $appNo)
                ->with('error', 'This application is already paid and cannot be modified.');
        }

        $code = strtoupper(trim((string) $request->input('discount_code')));
        $discount = \App\Models\MembershipDiscount::with('plan')->where('code', $code)->first();

        if (!$discount) {
            return redirect()->route('membership.checkout.review', $appNo)
                ->with('error', "Discount code \"{$code}\" was not found.");
        }

        $subtotal = (float) ($application->applied_base_price ?? $application->applied_plan_price ?? 0)
            + (float) ($application->applied_reg_fee ?? $application->applied_registration_fee ?? 0);

        $check = $discount->validateFor($application->membership_plan_id, $subtotal);
        if (!$check['valid']) {
            return redirect()->route('membership.checkout.review', $appNo)
                ->with('error', $check['error']);
        }

        $discAmt = $discount->calculateDiscount($subtotal);
        $newTotal = max(0, round($subtotal - $discAmt, 2));

        $application->update([
            'discount_id'          => $discount->id,
            'discount_code'        => $discount->code,
            'discount_amount'      => $discAmt,
            'applied_total_amount' => $newTotal,
        ]);

        return redirect()->route('membership.checkout.review', $appNo)
            ->with('success', "Offer \"{$discount->code}\" applied! You saved \$" . number_format($discAmt, 2) . ' ' . ($application->currency ?: 'USD') . '.');
    }

    /**
     * Remove an applied Discount / Promo Code from a pending Checkout Application.
     */
    public function removeDiscount(Request $request, $appNo)
    {
        $application = MembershipApplication::where('application_number', $appNo)->firstOrFail();
        $this->authorizeCheckoutAccess($application, $request);
        if ($application->payment_status === 'paid') {
            return redirect()->route('membership.checkout.review', $appNo);
        }

        $subtotal = (float) ($application->applied_base_price ?? $application->applied_plan_price ?? 0)
            + (float) ($application->applied_reg_fee ?? $application->applied_registration_fee ?? 0);

        $application->update([
            'discount_id'          => null,
            'discount_code'        => null,
            'discount_amount'      => 0,
            'applied_total_amount' => round($subtotal, 2),
        ]);

        return redirect()->route('membership.checkout.review', $appNo)
            ->with('success', 'Discount code removed.');
    }

    /**
     * Initiate Payment with selected gateway.
     */
    public function initiatePayment(Request $request, $appNo)
    {
        $request->validate([
            'gateway' => 'required|string',
        ]);

        $application = MembershipApplication::where('application_number', $appNo)->firstOrFail();
        $this->authorizeCheckoutAccess($application, $request);
        $gatewayModel = PaymentGateway::where('name', $request->gateway)->where('is_active', true)->firstOrFail();

        $driver = $this->paymentManager->driver($gatewayModel);
        $details = [];
        if (in_array($gatewayModel->name, ['bank_transfer', 'offline'], true)) {
            $details = $request->validate([
                'transaction_id' => 'required|string|max:100',
                'bank_name' => 'required|string|max:200',
                'account_holder_name' => 'required|string|max:200',
                'notes' => 'nullable|string|max:1000',
                'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
        }
        $result = $driver->initialize($application, $details);

        return response()->json($result);
    }

    /**
     * Checkout Return / Success Handler.
     */
    public function checkoutSuccess(Request $request, $appNo)
    {
        $application = MembershipApplication::with(['membershipPlan', 'country', 'payments', 'invoices'])
            ->where('application_number', $appNo)
            ->firstOrFail();

        $this->authorizeCheckoutAccess($application, $request);

        $payments = $application->payments();
        $sessionId = trim((string) $request->query('session_id', ''));
        if ($sessionId !== '') {
            $payments->where('gateway_name', 'stripe');
            if (rawurldecode($sessionId) !== '{CHECKOUT_SESSION_ID}') {
                $payments->where('gateway_order_id', $sessionId);
            }
        } elseif ($request->filled('razorpay_order_id')) {
            $payments->where('gateway_name', 'razorpay')->where('gateway_order_id', $request->input('razorpay_order_id'));
        }
        $payment = $payments->latest('id')->first();
        if ($payment && $application->payment_status !== 'paid') {
            // If Stripe returned an unexpanded placeholder or empty session_id, verify against stored gateway_order_id
            if ($payment->gateway_name === 'stripe') {
                $incomingSid = trim((string) $request->input('session_id', ''));
                if (($incomingSid === '' || $incomingSid === '{CHECKOUT_SESSION_ID}' || $incomingSid === '%7BCHECKOUT_SESSION_ID%7D') && !empty($payment->gateway_order_id)) {
                    $request->merge(['session_id' => $payment->gateway_order_id]);
                }
            }

            if ($payment->status === 'completed') {
                $this->paymentManager->completePayment($payment);
            } elseif ($payment->gateway_name !== 'bank_transfer') {
                $driver = $this->paymentManager->driver($payment->gateway_name);
                $verifyRes = $driver->verify($request);

                if ($verifyRes['success'] ?? false) {
                    $this->paymentManager->completePayment($payment);
                }
            }
            $application->refresh();
        }

        $invoice = $application->invoices()->first();

        $pendingWire = $payment?->gateway_name === 'bank_transfer'
            && $payment->status === 'pending' && $application->payment_status !== 'paid';

        if (!$pendingWire && $application->payment_status !== 'paid') {
            return redirect()->route('membership.checkout.review', $appNo)
                ->with('error', 'Payment confirmation is still pending. If you have already paid, check again before making another payment.');
        }

        return view('frontend.membership_success', compact('application', 'invoice', 'pendingWire'));
    }

    /**
     * Stream the Official 2-Page IASSW Membership Invoice PDF directly from the checkout success page
     * (protected by checkout access: owner, admin, or submitting session).
     */
    public function downloadCheckoutInvoicePdf(Request $request, $appNo)
    {
        $application = MembershipApplication::with(['membershipPlan', 'country', 'invoices', 'membership'])
            ->where('application_number', $appNo)
            ->firstOrFail();

        $this->authorizeCheckoutAccess($application, $request);

        $invoice = $application->invoices()->orderByDesc('id')->firstOrFail();
        $issueDate = $invoice->invoice_date
            ? \Carbon\Carbon::parse($invoice->invoice_date)
            : ($invoice->created_at ? \Carbon\Carbon::parse($invoice->created_at) : now());
        $dueDate = $invoice->due_date
            ? \Carbon\Carbon::parse($invoice->due_date)
            : $issueDate->copy()->endOfYear();
        $invYear = ($issueDate->month >= 10) ? ($issueDate->year + 1) : $issueDate->year;

        $memberName = trim((string) ($invoice->billing_name ?: trim($application->first_name . ' ' . $application->last_name)));
        $memNo = trim((string) ($application->membership?->membership_number ?? ('IASSW-' . $application->application_number)));

        $invoiceData = [
            'member_name'         => $memberName !== '' ? $memberName : 'IASSW Member',
            'institution_name'    => trim((string) ($invoice->billing_organization ?: ($application->organization_name ?? ''))),
            'country_name'        => $invoice->billing_country ?: ($application->country?->name ?? 'International'),
            'membership_number'   => $memNo,
            'invoice_number'      => (string) $invoice->invoice_number,
            'invoice_date'        => $issueDate->format('d/m/y'),
            'due_date'            => $dueDate->format('d/m/y'),
            'invoice_amount'      => (string) ((float) ($invoice->total ?? $application->applied_total_amount ?? 0)),
            'plan_name'           => $application->membershipPlan?->name ?? 'IASSW Membership',
            'membership_year'     => (string) $invYear,
            'invoice_period_line' => "January 1 to December 31, {$invYear}",
            'login_url'           => url('/member/login'),
            'login_email'         => $application->email,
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

    /**
     * Checkout Cancel Handler.
     */
    public function checkoutCancel($appNo)
    {
        $application = MembershipApplication::where('application_number', $appNo)->firstOrFail();
        return redirect()->route('membership.checkout.review', ['app_no' => $appNo])
            ->with('warning', 'Payment was cancelled. You can retry with a different payment method.');
    }

    /**
     * Webhook Endpoint for Gateways.
     */
    public function webhook(Request $request, $gatewayName)
    {
        try {
            $gatewayModel = PaymentGateway::where('name', $gatewayName)->firstOrFail();
            $driver = $this->paymentManager->driver($gatewayModel);
            $res = $driver->handleWebhook($request);

            return response()->json($res, $res['status'] ?? 200);
        } catch (\Exception $e) {
            Log::error("Webhook error for {$gatewayName}: " . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Member Portal / Dashboard for viewing active plan, fee, start/expiry dates, renewal (online + wire proof),
     * next-year proforma invoice, joining letter/certificate, and complete payment & renewal history.
     */
    public function memberPortal(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('member.login', ['redirect' => '/members/portal'])
                ->with('info', 'Please sign in to access your Member Portal.');
        }

        $emailLower = trim(strtolower((string) $user->email));

        $applications = MembershipApplication::with(['membershipPlan', 'country', 'membership', 'payments', 'invoices', 'documents'])
            ->where(function ($w) use ($user, $emailLower) {
                $w->where('user_id', $user->id);
                if ($emailLower !== '') {
                    $w->orWhereRaw('LOWER(applicant_email) = ?', [$emailLower]);
                }
            })
            ->orderBy('id', 'desc')
            ->get();

        $activeMembership = Membership::with(['membershipPlan', 'country.economicCategory', 'application.economicCategory'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->first();

        $armMember = $emailLower !== ''
            ? \App\Models\ArmMember::with(['country.economicCategory', 'latestPlan'])->whereRaw('LOWER(arm_user_email) = ?', [$emailLower])->first()
            : null;

        // Resolve unified active membership summary (from Portal Membership or ARMember)
        $armPlansMap = \App\Models\ArmSubscriptionPlan::pluck('arm_subscription_plan_name', 'arm_subscription_plan_id')->toArray();
        $planName = null;
        $membershipFee = null;
        $currency = 'USD';
        $startDate = null;
        $expiryDate = null;
        $isLifetime = false;
        $membershipNumber = null;
        $isActiveStanding = false;
        $countryName = null;
        $countryFlag = '🌐';
        $renewPlanId = null;
        $economicCategory = null;

        if ($activeMembership) {
            $planName = $activeMembership->membershipPlan->name ?? 'IASSW Membership';
            $membershipFee = (float) ($activeMembership->application->applied_total_amount ?? $activeMembership->membershipPlan->base_price ?? 0);
            $currency = $activeMembership->application->currency ?? 'USD';
            $startDate = $activeMembership->starts_at ? \Carbon\Carbon::parse($activeMembership->starts_at) : null;
            $expiryDate = $activeMembership->expires_at ? \Carbon\Carbon::parse($activeMembership->expires_at) : null;
            $isLifetime = (bool) $activeMembership->is_lifetime;
            $membershipNumber = $activeMembership->membership_number;
            $isActiveStanding = $activeMembership->status === 'active' && ($isLifetime || !$expiryDate || $expiryDate->gte(now()->startOfDay()));
            $countryName = $activeMembership->country->name ?? null;
            $countryFlag = $activeMembership->country->flag_emoji ?? '🌐';
            $renewPlanId = $activeMembership->membership_plan_id;
            $economicCategory = $activeMembership->application?->economicCategory
                ?? $activeMembership->country?->economicCategory;
        } elseif ($armMember && $armMember->is_paid) {
            $pid = $armMember->latest_plan_id ?: ($armMember->effective_plan_ids[0] ?? null);
            $planName = ($pid && isset($armPlansMap[$pid])) ? $armPlansMap[$pid] : 'IASSW Paid Membership';
            $membershipFee = (float) ($armMember->last_paid_amount ?? 0);
            $startDate = $armMember->membership_started_at ?? $armMember->last_payment_at ?? $armMember->arm_user_registered;
            $expiryDate = $armMember->membership_expires_at;
            $isLifetime = (bool) $armMember->is_lifetime;
            $membershipNumber = $armMember->membership_number ?: ('IASSW-' . str_pad((string) $armMember->arm_member_id, 5, '0', STR_PAD_LEFT));
            $isActiveStanding = $isLifetime || ($expiryDate && $expiryDate->gte(now()->startOfDay()));
            $countryName = $armMember->country->name ?? null;
            $countryFlag = $armMember->country->flag_emoji ?? '🌐';
            $economicCategory = $armMember->country?->economicCategory;
            $armPlanLower = strtolower((string) $planName);
            $matchedArmPlan = MembershipPlan::where('is_active', true)->get()->first(function ($p) use ($armPlanLower) {
                $slug = strtolower((string) $p->slug);
                if (str_contains($armPlanLower, 'school') && str_contains($slug, 'school')) return true;
                if (str_contains($armPlanLower, 'life') && str_contains($slug, 'life')) return true;
                if (str_contains($armPlanLower, 'student') && str_contains($slug, 'student')) return true;
                if (str_contains($armPlanLower, 'affiliate') && str_contains($slug, 'affiliate')) return true;
                if (str_contains($armPlanLower, 'individual') && str_contains($slug, 'individual') && !str_contains($slug, 'life')) return true;
                return false;
            });
            $renewPlanId = $matchedArmPlan?->id;
        }

        // Derive clean English account type, economic tier label, term progress & days remaining
        $planLower = strtolower((string) $planName);
        if ($planName === null) {
            $accountTypeLabel = 'Standard Member Account';
        } elseif (str_contains($planLower, 'school') || str_contains($planLower, 'institution') || str_contains($planLower, 'university')) {
            $accountTypeLabel = 'Institutional Account';
        } elseif (str_contains($planLower, 'regional') || str_contains($planLower, 'national') || str_contains($planLower, 'association')) {
            $accountTypeLabel = 'Association Account';
        } elseif (str_contains($planLower, 'affiliate') || str_contains($planLower, 'organization')) {
            $accountTypeLabel = 'Affiliate Organization Account';
        } elseif (str_contains($planLower, 'life') || str_contains($planLower, 'individual') || str_contains($planLower, 'retired') || str_contains($planLower, 'student')) {
            $accountTypeLabel = 'Individual Account';
        } else {
            $accountTypeLabel = 'IASSW Member Account';
        }

        if ($isLifetime) {
            $tierLabel = 'One-Time Lifetime Membership Tier';
        } elseif ($economicCategory) {
            $tierSuffix = str_contains($accountTypeLabel, 'Institutional') ? 'Institutional Tier' : 'Membership Tier';
            $tierLabel = $economicCategory->name . ' · ' . $tierSuffix;
        } else {
            $tierLabel = $planName ? 'Standard Annual Membership Tier' : 'Select a plan to view dues';
        }

        $daysRemaining = null;
        $termProgress = 0;
        if ($isLifetime) {
            $termProgress = 100;
        } elseif ($expiryDate) {
            $today = now()->startOfDay();
            $expDay = $expiryDate->copy()->startOfDay();
            $daysRemaining = (int) $today->diffInDays($expDay, false);
            if ($daysRemaining <= 0) {
                $termProgress = 100;
            } elseif ($startDate && $expDay->gt($startDate->copy()->startOfDay())) {
                $totalSpan = max(1, (int) $startDate->copy()->startOfDay()->diffInDays($expDay));
                $elapsed = max(0, (int) $startDate->copy()->startOfDay()->diffInDays($today, false));
                $termProgress = (int) min(100, max(5, round(($elapsed / $totalSpan) * 100)));
            } else {
                $termProgress = (int) min(100, max(5, round(((365 - min(365, $daysRemaining)) / 365) * 100)));
            }
        }

        $renewalYear = $expiryDate ? ($expiryDate->year + 1) : (now()->year + 1);

        // Unified Payment & Renewal History (Portal Payments + ARMember Payment Logs)
        $paymentHistory = collect();
        foreach ($applications as $app) {
            foreach ($app->payments as $p) {
                $dt = $p->paid_at ?: $p->created_at;
                $inv = $app->invoices->firstWhere('membership_payment_id', $p->id) ?: $app->invoices->first();
                $paymentHistory->push([
                    'ts' => $dt ? $dt->timestamp : 0,
                    'date' => $dt ? $dt->format('d/m/y') : '—',
                    'plan' => $app->membershipPlan->name ?? 'Membership',
                    'method' => ucwords(str_replace('_', ' ', (string) ($p->gateway_name ?: 'Online'))),
                    'ref' => $inv->invoice_number ?? $p->transaction_id ?? $app->application_number,
                    'amount' => (float) $p->amount,
                    'currency' => strtoupper((string) ($p->currency ?: 'USD')),
                    'status' => strtolower((string) $p->status) === 'completed' ? 'Paid' : ucfirst((string) $p->status),
                    'is_paid' => strtolower((string) $p->status) === 'completed',
                ]);
            }
        }
        if ($armMember) {
            $armLogs = \App\Models\ArmPaymentLog::where('arm_user_id', $armMember->arm_user_id)
                ->when($emailLower !== '', fn ($q) => $q->orWhereRaw('LOWER(arm_payer_email) = ?', [$emailLower]))
                ->orderByDesc('arm_payment_date')
                ->get();
            foreach ($armLogs as $log) {
                $rawDt = ($log->arm_payment_date && $log->arm_payment_date !== '1970-01-01 00:00:00') ? $log->arm_payment_date : $log->arm_created_date;
                $dt = ($rawDt && $rawDt !== '1970-01-01 00:00:00') ? \Carbon\Carbon::parse($rawDt) : null;
                $st = strtolower((string) $log->arm_transaction_status);
                $ok = in_array($st, ['success', 'completed', 'paid', '1'], true);
                $paymentHistory->push([
                    'ts' => $dt ? $dt->timestamp : 0,
                    'date' => $dt ? $dt->format('d/m/y') : '—',
                    'plan' => $armPlansMap[$log->arm_plan_id] ?? 'IASSW Membership',
                    'method' => ucwords(str_replace('_', ' ', (string) ($log->arm_payment_gateway ?: 'Online'))),
                    'ref' => $log->arm_transaction_id ?: ($log->arm_invoice_id ? 'INV-' . $log->arm_invoice_id : '—'),
                    'amount' => (float) $log->arm_amount,
                    'currency' => strtoupper((string) ($log->arm_currency ?: 'USD')),
                    'status' => $ok ? 'Paid' : ucfirst($st ?: 'Pending'),
                    'is_paid' => $ok,
                ]);
            }
        }
        $paymentHistory = $paymentHistory->sortByDesc('ts')->values();

        // Member's uploaded Bank/Wire Transfer Proofs
        $wireProofs = \App\Models\MembershipWireProof::with('plan')
            ->where(function ($w) use ($user, $emailLower) {
                $w->where('user_id', $user->id);
                if ($emailLower !== '') {
                    $w->orWhereRaw('LOWER(member_email) = ?', [$emailLower]);
                }
            })
            ->orderByDesc('id')
            ->get();

        $availablePlans = MembershipPlan::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'base_price', 'billing_frequency']);

        $memberSummary = [
            'has_membership' => ($planName !== null),
            'is_active' => $isActiveStanding,
            'plan_name' => $planName,
            'account_type' => $accountTypeLabel,
            'tier_label' => $tierLabel,
            'billing_cycle_label' => $isLifetime ? 'Lifetime (No Renewal)' : 'Calendar Year (Jan–Dec)',
            'fee' => $membershipFee,
            'currency' => $currency,
            'start_date' => $startDate,
            'expiry_date' => $expiryDate,
            'is_lifetime' => $isLifetime,
            'days_remaining' => $daysRemaining,
            'term_progress' => $termProgress,
            'renewal_year' => $renewalYear,
            'proforma_number' => 'IASSWS-' . $renewalYear . '-' . ($armMember?->arm_member_id ?: $user->id),
            'membership_number' => $membershipNumber,
            'country_name' => $countryName,
            'country_flag' => $countryFlag,
            'renew_plan_id' => $renewPlanId,
        ];

        // Latest 7 website publications for the Updates Board
        $latestUpdates = \App\Models\WpPost::where('post_status', 'publish')
            ->whereIn('post_type', ['post', 'resource', 'resources', 'articles', 'events'])
            ->where('post_title', '!=', '')
            ->orderByDesc('post_date')
            ->limit(7)
            ->get(['ID', 'post_title', 'post_name', 'post_type', 'post_date', 'post_excerpt', 'post_content'])
            ->map(function ($p) {
                $isRes = in_array($p->post_type, ['resource', 'resources'], true);
                $slug = $p->post_name ?: (string) $p->ID;
                $url = $isRes ? url('/resources/' . $slug) : url('/news/' . $slug);
                $title = html_entity_decode(strip_tags((string) $p->post_title), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $badge = match ($p->post_type) {
                    'resource', 'resources' => 'Publications',
                    'events' => 'Conference',
                    'articles' => 'Publications',
                    default => stripos($title, 'president') !== false
                        ? "President's Update"
                        : (stripos($title, 'conference') !== false ? 'Conference' : 'News & Advocacy'),
                };
                $tone = match ($badge) {
                    'Conference', "President's Update" => 'amber',
                    'Publications' => 'purple',
                    default => 'blue',
                };
                $rawBody = trim((string) ($p->post_excerpt ?: $p->post_content ?: ''));
                $cleanBody = preg_replace('/\[[^\]]*\]/', ' ', $rawBody);
                $cleanBody = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $cleanBody), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                $excerpt = $cleanBody !== '' ? Str::limit($cleanBody, 125) : 'Read the latest publication and member update on IASSW-AIETS.';

                return [
                    'title'   => $title,
                    'excerpt' => $excerpt,
                    'url'     => $url,
                    'badge'   => $badge,
                    'tone'    => $tone,
                    'date'    => $p->post_date ? \Carbon\Carbon::parse($p->post_date)->format('d/m/y') : '',
                ];
            });

        $profileInfo = [
            'name'         => $user->name,
            'email'        => $user->email,
            'phone'        => $activeMembership->application->phone ?? ($applications->first()->phone ?? ''),
            'organization' => $activeMembership->institution_name ?? ($armMember->institution_name ?? ($applications->first()->organization_name ?? '')),
            'country'      => $countryName ?: 'International',
            'member_since' => $startDate ? $startDate->format('d/m/y') : ($user->created_at ? $user->created_at->format('d/m/y') : '—'),
        ];

        $directoryStats = [
            'total_members' => \App\Models\ArmMember::count(),
            'countries_count' => \App\Models\ArmMember::whereNotNull('country_id')->distinct('country_id')->count('country_id'),
            'top_countries' => Country::withCount('members')
                ->having('members_count', '>', 0)
                ->orderByDesc('members_count')
                ->limit(8)
                ->get(['id', 'name', 'iso2', 'flag_emoji']),
        ];

        return view('frontend.member_portal', compact(
            'user',
            'applications',
            'activeMembership',
            'armMember',
            'memberSummary',
            'paymentHistory',
            'wireProofs',
            'availablePlans',
            'latestUpdates',
            'profileInfo',
            'directoryStats'
        ));
    }

    /**
     * Update member profile name / organization from Member Portal modal.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('member.login');
        }

        $validated = $request->validate([
            'name'         => 'required|string|max:150',
            'organization' => 'nullable|string|max:250',
        ]);

        $user->update(['name' => trim($validated['name'])]);

        $emailLower = trim(strtolower((string) $user->email));
        if ($emailLower !== '') {
            $arm = \App\Models\ArmMember::whereRaw('LOWER(arm_user_email) = ?', [$emailLower])->first();
            if ($arm) {
                $arm->update([
                    'arm_display_name' => trim($validated['name']),
                    'institution_name' => $validated['organization'] !== null ? trim((string) $validated['organization']) : $arm->institution_name,
                ]);
            }
        }

        $activeMem = Membership::where('user_id', $user->id)->orderByDesc('id')->first();
        if ($activeMem) {
            $activeMem->update([
                'delegate_name'    => trim($validated['name']),
                'institution_name' => $validated['organization'] !== null ? trim((string) $validated['organization']) : $activeMem->institution_name,
            ]);
        }

        return redirect()->route('members.portal')->with('success', 'Your profile has been updated successfully.');
    }

    /**
     * Change member password from Member Portal modal.
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('member.login');
        }

        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->input('current_password'), (string) $user->password)) {
            return redirect()->route('members.portal')
                ->with('error', 'Current password is incorrect. Please try again.')
                ->with('open_modal', 'passwordModal');
        }

        $user->update([
            'password' => Hash::make($request->input('new_password')),
        ]);

        return redirect()->route('members.portal')->with('success', 'Your password has been changed successfully.');
    }

    /**
     * Member uploads Bank / Wire Transfer payment details and transfer proof from their portal.
     */
    public function submitWireProof(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('member.login');
        }

        $validated = $request->validate([
            'membership_plan_id'    => 'nullable|exists:membership_plans,id',
            'amount'                => 'required|numeric|min:1',
            'currency'              => 'nullable|string|max:10',
            'bank_name'             => 'required|string|max:200',
            'transaction_reference' => 'required|string|max:150',
            'transfer_date'         => 'required|date',
            'proof_file'            => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'notes'                 => 'nullable|string|max:1000',
        ]);

        // Store sensitive wire transfer proofs on private local disk (served via auth-protected route)
        $path = $request->file('proof_file')->store('wire_proofs/' . date('Y-m'), 'local');
        $emailLower = trim(strtolower((string) $user->email));
        $armMember = $emailLower !== ''
            ? \App\Models\ArmMember::whereRaw('LOWER(arm_user_email) = ?', [$emailLower])->first()
            : null;

        \App\Models\MembershipWireProof::create([
            'user_id'               => $user->id,
            'arm_member_id'         => $armMember->arm_member_id ?? null,
            'membership_plan_id'    => $validated['membership_plan_id'] ?? null,
            'member_name'           => $user->name,
            'member_email'          => $user->email,
            'amount'                => $validated['amount'],
            'currency'              => strtoupper($validated['currency'] ?? 'USD'),
            'bank_name'             => $validated['bank_name'],
            'transaction_reference' => $validated['transaction_reference'],
            'transfer_date'         => $validated['transfer_date'],
            'proof_file_path'       => $path,
            'notes'                 => $validated['notes'] ?? null,
            'status'                => 'pending',
        ]);

        return redirect()->route('members.portal')
            ->with('success', 'Your bank/wire transfer proof has been uploaded successfully. Once verified, your membership will be renewed automatically and confirmation emailed.');
    }

    /**
     * Serve an uploaded Bank / Wire Transfer proof strictly to its owning member or authorized admin.
     * Supports both new private ('local') files and legacy 'public' disk files.
     */
    public function viewWireProof(int $id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('member.login');
        }

        $proof = \App\Models\MembershipWireProof::findOrFail($id);
        $emailLower = trim(strtolower((string) $user->email));
        $isAdmin = method_exists($user, 'canAccessAdminPanel') && $user->canAccessAdminPanel();
        $isOwner = ((int) $proof->user_id === (int) $user->id)
            || ($emailLower !== '' && trim(strtolower((string) $proof->member_email)) === $emailLower);

        abort_unless($isAdmin || $isOwner, 403, 'You do not have permission to view this payment proof.');

        $rel = ltrim((string) $proof->proof_file_path, '/');
        abort_if($rel === '' || str_contains($rel, '..'), 404);

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($rel)) {
            $abs = \Illuminate\Support\Facades\Storage::disk('local')->path($rel);
        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($rel)) {
            $abs = \Illuminate\Support\Facades\Storage::disk('public')->path($rel);
        } else {
            abort(404, 'Proof file not found.');
        }

        $mime = @mime_content_type($abs) ?: 'application/octet-stream';
        return response()->file($abs, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($abs) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Printable Official Joining Letter & Membership Certificate.
     */
    public function downloadCertificate(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('member.login');
        }

        $emailLower = trim(strtolower((string) $user->email));
        $activeMembership = Membership::with(['membershipPlan', 'country', 'application'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->first();
        $armMember = $emailLower !== ''
            ? \App\Models\ArmMember::with(['country', 'latestPlan'])->whereRaw('LOWER(arm_user_email) = ?', [$emailLower])->first()
            : null;

        if (!$activeMembership && !($armMember && $armMember->is_paid)) {
            return redirect()->route('members.portal')->with('error', 'No active paid membership found to issue a certificate.');
        }

        $planModel = $activeMembership?->membershipPlan;
        $planName = $planModel->name ?? ($armMember->latestPlan->arm_subscription_plan_name ?? 'IASSW Membership');
        $isLifetime = ($activeMembership && $activeMembership->is_lifetime) || ($armMember && $armMember->is_lifetime);
        $countryModel = $activeMembership?->country ?? $armMember?->country;

        // Auto-assign automated IASSW number if missing on legacy record
        $memNum = trim((string) ($activeMembership->membership_number ?? ($armMember->membership_number ?? '')));
        if ($memNum === '') {
            $memNum = \App\Services\MembershipNumberService::generate($planModel, $countryModel, $planName);
            if ($activeMembership) {
                $activeMembership->update(['membership_number' => $memNum]);
            } elseif ($armMember) {
                $armMember->update(['membership_number' => $memNum]);
            }
        }

        $rawStart = $activeMembership && $activeMembership->starts_at
            ? \Carbon\Carbon::parse($activeMembership->starts_at)
            : ($armMember && $armMember->membership_started_at ? $armMember->membership_started_at->copy() : now());
        $rawEnd = $isLifetime
            ? null
            : ($activeMembership && $activeMembership->expires_at
                ? \Carbon\Carbon::parse($activeMembership->expires_at)
                : ($armMember && $armMember->membership_expires_at ? $armMember->membership_expires_at->copy() : now()->endOfYear()));

        // Determine official certificate period text (e.g. "1 January 2027 to 31 December 2027 (one year)")
        if ($isLifetime) {
            $periodLabel = 'Lifetime (Permanent Standing)';
            $memYear = 'Lifetime';
            $certStartLabel = $rawStart->format('d/m/y');
            $certEndLabel = 'Lifetime (Permanent Standing)';
        } else {
            if ($rawEnd && $rawEnd->month === 12 && $rawEnd->day === 31) {
                $certStart = ($rawStart->month >= 10 && $rawEnd->year > $rawStart->year)
                    ? \Carbon\Carbon::create($rawStart->year + 1, 1, 1)
                    : \Carbon\Carbon::create($rawEnd->year, 1, 1);
                $yearsDiff = max(1, ($rawEnd->year - $certStart->year) + 1);
            } else {
                $certStart = $rawStart->copy();
                $yearsDiff = $rawEnd ? max(1, (int) round($certStart->diffInDays($rawEnd) / 365)) : 1;
            }
            $yearWord = $yearsDiff === 1 ? 'one year' : "{$yearsDiff} years";
            $periodLabel = sprintf('%s to %s (%s)', $certStart->format('d/m/y'), $rawEnd->format('d/m/y'), $yearWord);
            $memYear = ($certStart->year === $rawEnd->year) ? (string) $rawEnd->year : ($certStart->year . '–' . $rawEnd->year);
            $certStartLabel = $certStart->format('d/m/y');
            $certEndLabel = $rawEnd->format('d/m/y');
        }

        $memberName = $activeMembership->delegate_name ?: ($armMember->arm_display_name ?? $user->name);
        $amountNum = $activeMembership?->application?->applied_total_amount
            ?? $armMember?->last_paid_amount
            ?? $planModel?->base_price
            ?? 0;
        $amountStr = rtrim(rtrim(number_format((float) $amountNum, 2, '.', ''), '0'), '.');
        $currency = $activeMembership?->application?->currency ?? ($planModel->base_currency ?? 'USD');

        $catHeading = \App\Services\MembershipNumberService::certificateCategoryHeading($planName);
        $catArticle = preg_match('/^[AEIOU]/i', $catHeading) ? 'is an' : 'is a';
        $tplVars = [
            'member_name'       => $memberName,
            'membership_number' => $memNum,
            'plan_name'         => $planName,
            'category_heading'  => $catHeading,
            'category_article'  => $catArticle,
            'institution_name'  => $activeMembership->institution_name ?? ($armMember->institution_name ?? ''),
            'country_name'      => $countryModel->name ?? 'International',
            'amount_paid'       => $amountStr,
            'currency'          => $currency,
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

        // Render Certificate & Confirmation Letter dynamically from EmailTemplate CMS
        $certTpl = \App\Models\EmailTemplate::resolveFor('membership_certificate', $planModel?->id);
        $certBodyHtml = $certTpl ? $certTpl->render($tplVars)['body'] : null;

        $tpl = \App\Models\EmailTemplate::resolveFor('membership_welcome', $planModel?->id);
        $letterHtml = $tpl ? $tpl->render($tplVars)['body'] : null;

        $docMode = strtolower(trim((string) $request->query('doc', 'both')));
        if (!in_array($docMode, ['cert', 'letter', 'both'], true)) {
            $docMode = 'both';
        }

        $certData = [
            'member_name'       => $memberName,
            'institution_name'  => $activeMembership->institution_name ?? ($armMember->institution_name ?? null),
            'membership_number' => $memNum,
            'plan_name'         => $planName,
            'category_heading'  => $catHeading,
            'country_name'      => $countryModel->name ?? 'International',
            'starts_at'         => $certStartLabel,
            'expires_at'        => $certEndLabel,
            'period_label'      => $periodLabel,
            'membership_year'   => $memYear,
            'amount_paid'       => $amountStr,
            'currency'          => $currency,
            'issued_on'         => $rawStart->format('d/m/y'),
            'is_lifetime'       => $isLifetime,
            'cert_body_html'    => $certBodyHtml,
            'letter_html'       => $letterHtml,
            'default_mode'      => $docMode,
        ];

        return view('frontend.member_certificate', compact('certData'));
    }

    /**
     * Stream the Official 2-Page IASSW Membership Invoice PDF (same template as Email Template #8)
     * for the member's next-year renewal.
     */
    public function nextYearInvoice(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('member.login');
        }

        $emailLower = trim(strtolower((string) $user->email));
        $activeMembership = Membership::with(['membershipPlan', 'country', 'application'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->first();
        $armMember = $emailLower !== ''
            ? \App\Models\ArmMember::with(['country', 'latestPlan'])->whereRaw('LOWER(arm_user_email) = ?', [$emailLower])->first()
            : null;

        if (!$activeMembership && !($armMember && $armMember->is_paid)) {
            return redirect()->route('members.portal')->with('error', 'No active paid membership found to generate next-year invoice.');
        }

        $currentExpiry = $activeMembership && $activeMembership->expires_at
            ? \Carbon\Carbon::parse($activeMembership->expires_at)
            : ($armMember && $armMember->membership_expires_at ? $armMember->membership_expires_at->copy() : now()->endOfYear());
        $nextYear = $currentExpiry->copy()->addDay()->year;

        $memberName = trim((string) ($activeMembership->delegate_name ?? ($armMember->arm_display_name ?? $user->name)));
        $institutionName = trim((string) ($activeMembership->institution_name ?? ($armMember->institution_name ?? '')));
        $countryName = $activeMembership->country->name ?? ($armMember->country->name ?? 'International');
        $memNo = trim((string) ($activeMembership->membership_number ?? ($armMember->membership_number ?? '')));
        if ($memNo === '') {
            $memNo = $armMember
                ? ('IASSW-' . str_pad((string) $armMember->arm_member_id, 5, '0', STR_PAD_LEFT))
                : ('IASSW-' . str_pad((string) $user->id, 5, '0', STR_PAD_LEFT));
        }
        $planName = $activeMembership->membershipPlan->name
            ?? ($armMember->latestPlan->arm_subscription_plan_name ?? 'IASSW Annual Membership');
        $amountNum = (float) ($activeMembership->application->applied_total_amount
            ?? $armMember->last_paid_amount
            ?? $activeMembership->membershipPlan->base_price
            ?? 50);

        $invoiceData = [
            'member_name'         => $memberName !== '' ? $memberName : $user->name,
            'institution_name'    => $institutionName,
            'country_name'        => $countryName,
            'membership_number'   => $memNo,
            'invoice_number'      => 'IASSWS-' . $nextYear . '-' . ($armMember?->arm_member_id ?: $user->id),
            'invoice_date'        => now()->format('d/m/y'),
            'due_date'            => $currentExpiry->format('d/m/y'),
            'invoice_amount'      => (string) $amountNum,
            'plan_name'           => $planName,
            'membership_year'     => (string) $nextYear,
            'invoice_period_line' => "January 1 to December 31, {$nextYear}",
            'login_url'           => url('/member/login'),
            'login_email'         => $user->email,
            'temp_password'       => 'Use your portal password (or Reset Password on login page)',
            'help_url'            => url('/members/faq'),
        ];

        $pdfBytes = \App\Services\InvoicePdfService::generate($invoiceData);
        $filename = \App\Services\InvoicePdfService::filename($invoiceData);
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return response($pdfBytes, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $filename . '"',
        ]);
    }

    /**
     * Stream the Official 2-Page IASSW Membership Invoice PDF for a specific historical invoice
     * owned by the authenticated member.
     */
    public function downloadInvoicePdf(Request $request, int $invoiceId)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('member.login');
        }

        $invoice = MembershipInvoice::with(['application.membershipPlan', 'application.country', 'payment'])
            ->findOrFail($invoiceId);

        $emailLower = trim(strtolower((string) $user->email));
        $ownsInvoice = ((int) $invoice->user_id === (int) $user->id)
            || ($invoice->application && (int) $invoice->application->user_id === (int) $user->id)
            || ($emailLower !== '' && trim(strtolower((string) $invoice->billing_email)) === $emailLower);

        abort_unless($ownsInvoice, 403, 'You do not have permission to view this invoice.');

        $app = $invoice->application;
        $activeMembership = $app
            ? Membership::where('membership_application_id', $app->id)->first()
            : Membership::where('user_id', $user->id)->orderByDesc('id')->first();

        $issueDate = $invoice->invoice_date
            ? \Carbon\Carbon::parse($invoice->invoice_date)
            : ($invoice->created_at ? \Carbon\Carbon::parse($invoice->created_at) : now());
        $dueDate = $invoice->due_date
            ? \Carbon\Carbon::parse($invoice->due_date)
            : $issueDate->copy()->endOfYear();
        $invYear = ($issueDate->month >= 10) ? ($issueDate->year + 1) : $issueDate->year;

        $memberName = trim((string) ($invoice->billing_name ?: ($activeMembership?->delegate_name ?: $user->name)));
        $institutionName = trim((string) ($invoice->billing_organization ?: ($activeMembership?->institution_name ?: '')));
        $countryName = $invoice->billing_country
            ?: ($app?->country?->name ?? 'International');
        $memNo = trim((string) ($activeMembership?->membership_number ?? ('IASSW-' . str_pad((string) $user->id, 5, '0', STR_PAD_LEFT))));
        $planName = $app?->membershipPlan?->name ?? 'IASSW Membership';
        $amountNum = (float) ($invoice->total ?? $invoice->subtotal ?? 0);

        $invoiceData = [
            'member_name'         => $memberName !== '' ? $memberName : $user->name,
            'institution_name'    => $institutionName,
            'country_name'        => $countryName,
            'membership_number'   => $memNo,
            'invoice_number'      => (string) $invoice->invoice_number,
            'invoice_date'        => $issueDate->format('d/m/y'),
            'due_date'            => $dueDate->format('d/m/y'),
            'invoice_amount'      => (string) $amountNum,
            'plan_name'           => $planName,
            'membership_year'     => (string) $invYear,
            'invoice_period_line' => "January 1 to December 31, {$invYear}",
            'login_url'           => url('/member/login'),
            'login_email'         => $user->email,
            'temp_password'       => 'Use your portal password (or Reset Password on login page)',
            'help_url'            => url('/members/faq'),
        ];

        $pdfBytes = \App\Services\InvoicePdfService::generate($invoiceData);
        $filename = \App\Services\InvoicePdfService::filename($invoiceData);
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return response($pdfBytes, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $filename . '"',
        ]);
    }

    /**
     * Resolve IM* GDP Tier code (LT5K, B5K10K, GT10K) from GDP per capita or category code.
     */
    private function resolveGdpTierCode(?float $gdpPerCapita, string $catCode): string
    {
        if ($gdpPerCapita !== null && $gdpPerCapita > 0) {
            if ($gdpPerCapita < 5000) {
                return 'LT5K';
            }
            if ($gdpPerCapita <= 10000) {
                return 'B5K10K';
            }
            return 'GT10K';
        }

        return match (strtoupper($catCode)) {
            'CAT_C', 'CAT_D' => 'LT5K',
            'CAT_B' => 'B5K10K',
            default => 'GT10K',
        };
    }
}
