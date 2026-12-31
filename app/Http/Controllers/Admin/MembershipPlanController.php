<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArmMember;
use App\Models\ArmSubscriptionPlan;
use App\Models\Country;
use App\Models\EconomicCategory;
use App\Models\MembershipCategoryPrice;
use App\Models\MembershipCountryPrice;
use App\Models\MembershipPlan;
use App\Models\MembershipPlanFeature;
use App\Services\MembershipService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MembershipPlanController extends Controller
{
    /**
     * Display a listing of all Membership Plans (First Submenu).
     */
    public function index()
    {
        $plans = MembershipPlan::with(['features', 'categoryPrices.economicCategory', 'countryPrices.country', 'forms'])
            ->orderBy('sort_order', 'asc')
            ->get();

        $categories = EconomicCategory::orderBy('sort_order', 'asc')->get();

        return view('backend.membership_plans.index', compact(
            'plans',
            'categories'
        ));
    }

    /**
     * Display Plan Categories & IM Codes (Second Submenu).
     */
    public function categories(Request $request)
    {
        $plans = MembershipPlan::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $armPlans = ArmSubscriptionPlan::with('membershipPlan')
            ->where('arm_subscription_plan_is_delete', 0)
            ->orderBy('arm_subscription_plan_id', 'asc')
            ->get();

        // Count enrolled members per subscription category
        $memberCounts = [];
        $members = ArmMember::whereNotNull('arm_user_plan_ids')
            ->where('arm_user_plan_ids', '!=', '')
            ->get(['arm_user_plan_ids']);

        foreach ($members as $m) {
            foreach ($m->plan_ids as $pid) {
                $memberCounts[$pid] = ($memberCounts[$pid] ?? 0) + 1;
            }
        }

        $tiers = MembershipService::TIERS;
        $rawPlanParam = $request->query('plan_id', $request->query('plan', 'all'));
        $selectedPlanId = is_numeric($rawPlanParam) ? (int) $rawPlanParam : 'all';

        return view('backend.membership_plans.categories', compact(
            'plans',
            'armPlans',
            'memberCounts',
            'tiers',
            'selectedPlanId'
        ));
    }

    /**
     * Show form for creating a new membership plan.
     */
    public function create()
    {
        $categories = EconomicCategory::orderBy('sort_order', 'asc')->get();
        $serviceCategories = MembershipService::CATEGORIES;
        return view('backend.membership_plans.create', compact('categories', 'serviceCategories'));
    }

    /**
     * Store a newly created membership plan (or ARMember subscription tier if submitted from modal).
     */
    public function store(Request $request)
    {
        if ($request->has('arm_subscription_plan_name')) {
            return $this->storeArmPlan($request);
        }

        $request->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150|unique:membership_plans,slug',
            'tag' => 'nullable|string|max:60',
            'description' => 'nullable|string',
            'duration_type' => 'required|in:fixed,recurring,lifetime,monthly,yearly,annual',
            'duration_months' => 'nullable|integer|min:1',
            'base_price' => 'required|numeric|min:0',
            'base_currency' => 'required|string|size:3',
            'registration_fee' => 'nullable|numeric|min:0',
            'voting_rights' => 'nullable|string|max:255',
            'rules_text' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
            'category_prices' => 'nullable|array',
            'features' => 'nullable|array',
        ]);

        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        $count = 1;
        while (MembershipPlan::where('slug', $slug)->exists()) {
            $slug = Str::slug($request->name) . '-' . $count++;
        }

        $plan = MembershipPlan::create([
            'name' => $request->name,
            'slug' => $slug,
            'tag' => $request->tag ?: 'Institutional',
            'description' => $request->description,
            'duration_type' => $request->duration_type === 'yearly' ? 'annual' : $request->duration_type,
            'duration_months' => $request->duration_months ?? (in_array($request->duration_type, ['yearly', 'annual']) ? 12 : 1),
            'base_price' => $request->base_price,
            'base_currency' => strtoupper($request->base_currency),
            'registration_fee' => $request->registration_fee ?? 0.00,
            'voting_rights' => $request->voting_rights,
            'rules_text' => $request->rules_text,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->sort_order ?? ($request->display_order ?? 0),
        ]);

        // Features
        if (!empty($request->features)) {
            $sort = 1;
            foreach ($request->features as $featText) {
                if (trim((string) $featText)) {
                    MembershipPlanFeature::create([
                        'membership_plan_id' => $plan->id,
                        'title' => trim((string) $featText),
                        'sort_order' => $sort++,
                    ]);
                }
            }
        }

        // Category Prices
        if (!empty($request->category_prices)) {
            foreach ($request->category_prices as $catId => $priceData) {
                if (isset($priceData['price']) && $priceData['price'] !== '') {
                    MembershipCategoryPrice::updateOrCreate(
                        [
                            'membership_plan_id' => $plan->id,
                            'economic_category_id' => $catId,
                        ],
                        [
                            'price' => (float) $priceData['price'],
                            'registration_fee' => (float) ($priceData['registration_fee'] ?? 0),
                        ]
                    );
                }
            }
        }

        // Auto-create dedicated Application Form for this Membership Plan (1-to-1)
        $baseCode = Str::slug($plan->slug ?: $plan->name) . '-application';
        $formCode = $baseCode;
        $fc = 1;
        while (\App\Models\MembershipForm::where('code', $formCode)->exists()) {
            $formCode = $baseCode . '-' . $fc++;
        }

        $autoForm = \App\Models\MembershipForm::create([
            'name' => trim((string) $plan->name) . ' Application',
            'code' => $formCode,
            'description' => $plan->description
                ? Str::limit(strip_tags((string) $plan->description), 220)
                : 'Application form for ' . $plan->name . '.',
            'is_active' => true,
            'created_by' => auth()->id() ?? 1,
        ]);

        $autoVer = \App\Models\MembershipFormVersion::create([
            'membership_form_id' => $autoForm->id,
            'version_number' => 1,
            'status' => 'published',
            'published_at' => now(),
            'created_by' => auth()->id() ?? 1,
        ]);

        $starterFields = [
            ['field_key' => 'full_name', 'label' => 'Full Name', 'field_type' => 'text', 'is_required' => true, 'field_width' => '50%'],
            ['field_key' => 'email', 'label' => 'Email Address', 'field_type' => 'email', 'is_required' => true, 'field_width' => '50%'],
            ['field_key' => 'phone', 'label' => 'Phone Number', 'field_type' => 'phone', 'is_required' => false, 'field_width' => '50%'],
            ['field_key' => 'country', 'label' => 'Country', 'field_type' => 'country', 'is_required' => true, 'field_width' => '50%'],
            ['field_key' => 'organization_name', 'label' => 'Institution / Organization Name', 'field_type' => 'text', 'is_required' => false, 'field_width' => '100%'],
        ];
        foreach ($starterFields as $idx => $sf) {
            \App\Models\MembershipFormField::create(array_merge($sf, [
                'form_version_id' => $autoVer->id,
                'sort_order' => $idx + 1,
            ]));
        }
        $autoVer->compileSchema();

        \App\Models\MembershipPlanForm::create([
            'membership_plan_id' => $plan->id,
            'membership_form_id' => $autoForm->id,
            'country_id' => null,
            'is_mandatory' => true,
            'sort_order' => 1,
        ]);

        return redirect()->route('admin.membership-plans.index')->with('success', "Membership Plan '{$plan->name}' and its dedicated Application Form created successfully.");
    }

    /**
     * Show form for editing plan.
     */
    public function edit($id)
    {
        $plan = MembershipPlan::with(['features', 'categoryPrices', 'countryPrices.country', 'forms'])->findOrFail($id);
        $categories = EconomicCategory::orderBy('sort_order', 'asc')->get();

        $planGroup = $plan->name;
        $relatedArmPlans = $plan->subscriptionCategories()
            ->where('arm_subscription_plan_is_delete', 0)
            ->orderBy('arm_subscription_plan_id', 'asc')
            ->get();

        return view('backend.membership_plans.edit', compact('plan', 'categories', 'relatedArmPlans', 'planGroup'));
    }

    /**
     * Update specified membership plan (or ARMember subscription tier if submitted from modal).
     */
    public function update(Request $request, $id)
    {
        if ($request->has('arm_subscription_plan_name')) {
            return $this->updateArmPlan($request, $id);
        }

        $plan = MembershipPlan::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150',
            'slug' => "nullable|string|max:150|unique:membership_plans,slug,{$plan->id}",
            'tag' => 'nullable|string|max:60',
            'description' => 'nullable|string',
            'duration_type' => 'required|in:fixed,recurring,lifetime,monthly,yearly,annual',
            'duration_months' => 'nullable|integer|min:1',
            'base_price' => 'required|numeric|min:0',
            'base_currency' => 'required|string|size:3',
            'registration_fee' => 'nullable|numeric|min:0',
            'voting_rights' => 'nullable|string|max:255',
            'rules_text' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
            'category_prices' => 'nullable|array',
        ]);

        $plan->update([
            'name' => $request->name,
            'slug' => $request->slug ? Str::slug($request->slug) : $plan->slug,
            'tag' => $request->filled('tag') ? $request->tag : $plan->tag,
            'description' => $request->description,
            'duration_type' => $request->duration_type === 'yearly' ? 'annual' : $request->duration_type,
            'duration_months' => $request->duration_months ?? $plan->duration_months,
            'base_price' => $request->base_price,
            'base_currency' => strtoupper($request->base_currency),
            'registration_fee' => $request->registration_fee ?? 0.00,
            'voting_rights' => $request->filled('voting_rights') ? $request->voting_rights : $plan->voting_rights,
            'rules_text' => $request->filled('rules_text') ? $request->rules_text : $plan->rules_text,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->sort_order ?? ($request->display_order ?? $plan->sort_order),
        ]);

        // Keep any dedicated (1-to-1) assigned Membership Form's title synced with the renamed plan
        foreach ($plan->forms()->withCount('plans')->get() as $assignedForm) {
            if ((int) $assignedForm->plans_count === 1) {
                $assignedForm->update([
                    'name' => trim((string) $plan->name) . ' Application',
                ]);
            }
        }

        // Update Category Prices if submitted
        if (!empty($request->category_prices)) {
            foreach ($request->category_prices as $catId => $priceData) {
                if (isset($priceData['price']) && $priceData['price'] !== '') {
                    MembershipCategoryPrice::updateOrCreate(
                        [
                            'membership_plan_id' => $plan->id,
                            'economic_category_id' => $catId,
                        ],
                        [
                            'price' => (float) $priceData['price'],
                            'registration_fee' => (float) ($priceData['registration_fee'] ?? 0),
                        ]
                    );
                }
            }
        }

        // Update features
        if ($request->has('features')) {
            $plan->features()->delete();
            $sort = 1;
            foreach ($request->features as $featText) {
                if (trim((string) $featText)) {
                    MembershipPlanFeature::create([
                        'membership_plan_id' => $plan->id,
                        'title' => trim((string) $featText),
                        'sort_order' => $sort++,
                    ]);
                }
            }
        }

        return redirect()->route('admin.membership-plans.index')->with('success', "Membership Plan '{$plan->name}' updated successfully.");
    }

    /**
     * Store a newly created ARMember Subscription Plan Tier (e.g. IMA - School Membership (LT5K)).
     */
    public function storeArmPlan(Request $request)
    {
        if (!auth()->user()->canCreate('members')) {
            abort(403, 'Permission Denied: You do not have permission to create membership plans.');
        }

        $request->validate([
            'membership_plan_id'                => 'required|exists:membership_plans,id',
            'arm_subscription_plan_name'        => 'required|string|max:255',
            'arm_subscription_plan_amount'      => 'required|numeric|min:0',
            'arm_subscription_plan_type'        => 'required|in:free,paid_finite,paid_infinite',
            'arm_subscription_plan_status'      => 'required|in:0,1',
            'arm_subscription_plan_description' => 'nullable|string|max:1000',
        ]);

        $membershipPlanId = (int) $request->input('membership_plan_id');
        $name = trim($request->input('arm_subscription_plan_name'));
        $type = $request->input('arm_subscription_plan_type');
        $amount = (float) $request->input('arm_subscription_plan_amount');
        $status = (int) $request->input('arm_subscription_plan_status');
        $desc = trim((string) $request->input('arm_subscription_plan_description', ''));

        if ($type === 'paid_infinite') {
            $options = serialize([
                'access_type'  => 'lifetime',
                'payment_type' => 'one_time',
                'pricetext'    => $name,
            ]);
        } elseif ($type === 'free') {
            $options = serialize([
                'pricetext' => $name,
            ]);
        } else {
            $options = serialize([
                'access_type'  => 'finite',
                'payment_type' => 'one_time',
                'eom_type'     => 'day',
                'eom_val'      => '365',
                'pricetext'    => $name,
            ]);
        }

        $plan = ArmSubscriptionPlan::create([
            'membership_plan_id'                 => $membershipPlanId,
            'arm_subscription_plan_name'         => $name,
            'arm_subscription_plan_description'  => $desc,
            'arm_subscription_plan_type'         => $type,
            'arm_subscription_plan_options'      => $options,
            'arm_subscription_plan_amount'       => $amount,
            'arm_subscription_plan_status'       => $status,
            'arm_subscription_plan_role'         => 'armember',
            'arm_subscription_plan_post_id'      => 0,
            'arm_subscription_plan_gift_status'  => 0,
            'arm_subscription_plan_is_delete'    => 0,
            'arm_subscription_plan_created_date' => now()->toDateTimeString(),
        ]);

        return redirect()->route('admin.membership-categories.index')
            ->with('success', "New Category \"{$plan->arm_subscription_plan_name}\" was successfully created!");
    }

    /**
     * Update an ARMember Subscription Plan Tier (e.g. IMA - School Membership (LT5K)).
     */
    public function updateArmPlan(Request $request, $id)
    {
        if (!auth()->user()->canEdit('members')) {
            abort(403, 'Permission Denied: You do not have permission to edit membership plans.');
        }

        $plan = ArmSubscriptionPlan::findOrFail($id);

        $request->validate([
            'membership_plan_id'                => 'required|exists:membership_plans,id',
            'arm_subscription_plan_name'        => 'required|string|max:255',
            'arm_subscription_plan_amount'      => 'required|numeric|min:0',
            'arm_subscription_plan_status'      => 'required|in:0,1',
            'arm_subscription_plan_description' => 'nullable|string|max:1000',
        ]);

        $plan->update([
            'membership_plan_id'                => (int) $request->input('membership_plan_id'),
            'arm_subscription_plan_name'        => trim($request->input('arm_subscription_plan_name')),
            'arm_subscription_plan_amount'      => (float) $request->input('arm_subscription_plan_amount'),
            'arm_subscription_plan_status'      => (int) $request->input('arm_subscription_plan_status'),
            'arm_subscription_plan_description' => trim((string) $request->input('arm_subscription_plan_description', '')),
        ]);

        return redirect()->route('admin.membership-categories.index')
            ->with('success', "Category \"{$plan->arm_subscription_plan_name}\" was successfully updated!");
    }

    /**
     * Soft-delete an ARMember Subscription Plan Tier.
     */
    public function destroyArmPlan($id)
    {
        if (!auth()->user()->canDelete('members')) {
            abort(403, 'Permission Denied: You do not have permission to delete membership plans.');
        }

        $plan = ArmSubscriptionPlan::findOrFail($id);
        $planName = $plan->arm_subscription_plan_name;

        $plan->update([
            'arm_subscription_plan_is_delete' => 1,
            'arm_subscription_plan_status'    => 0,
        ]);

        return redirect()->route('admin.membership-categories.index')
            ->with('success', "Category \"{$planName}\" has been removed.");
    }

    /**
     * Pricing Matrix View (all plans across all economic categories).
     */
    public function pricingMatrix()
    {
        $plans = MembershipPlan::with(['categoryPrices'])->orderBy('sort_order', 'asc')->get();
        $categories = EconomicCategory::orderBy('sort_order', 'asc')->get();

        return view('backend.membership_plans.pricing_matrix', compact('plans', 'categories'));
    }

    /**
     * Batch save category pricing matrix.
     */
    public function savePricingMatrix(Request $request)
    {
        $matrix = $request->input('matrix', []);

        foreach ($matrix as $planId => $catList) {
            foreach ($catList as $catId => $row) {
                if (isset($row['price']) && $row['price'] !== '') {
                    MembershipCategoryPrice::updateOrCreate(
                        [
                            'membership_plan_id' => $planId,
                            'economic_category_id' => $catId,
                        ],
                        [
                            'price' => (float) $row['price'],
                            'registration_fee' => (float) ($row['registration_fee'] ?? 0),
                        ]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Economic Category Pricing Matrix saved successfully.');
    }

    /**
     * Country-specific Price Overrides for a plan.
     */
    public function countryOverrides($planId)
    {
        $plan = MembershipPlan::with(['countryPrices.country.economicCategory'])->findOrFail($planId);
        $countries = Country::orderBy('name', 'asc')->get();

        return view('backend.membership_plans.country_overrides', compact('plan', 'countries'));
    }

    /**
     * Store Country-specific Price Override.
     */
    public function storeCountryOverride(Request $request, $planId)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'price' => 'required|numeric|min:0',
            'registration_fee' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $plan = MembershipPlan::findOrFail($planId);

        MembershipCountryPrice::updateOrCreate(
            [
                'membership_plan_id' => $plan->id,
                'country_id' => $request->country_id,
            ],
            [
                'price' => $request->price,
                'registration_fee' => $request->registration_fee ?? 0.00,
                'is_enabled' => true,
            ]
        );

        return redirect()->back()->with('success', 'Country price override saved successfully.');
    }

    /**
     * Delete Country-specific Price Override.
     */
    public function deleteCountryOverride($planId, $overrideId)
    {
        $override = MembershipCountryPrice::where('membership_plan_id', $planId)
            ->where('id', $overrideId)
            ->firstOrFail();

        $override->delete();
        return redirect()->back()->with('success', 'Country price override removed.');
    }

    /**
     * Delete a membership plan.
     */
    public function destroy($id)
    {
        $plan = MembershipPlan::findOrFail($id);
        $plan->delete();

        return redirect()->route('admin.membership-plans.index')->with('success', "Plan '{$plan->name}' deleted.");
    }

    /**
     * Resolve the category_group name for a MembershipPlan.
     */
    private function resolvePlanCategoryGroup(MembershipPlan $plan): string
    {
        $slug = strtolower((string) $plan->slug . ' ' . $plan->name);
        if (str_contains($slug, 'school') || str_contains($slug, 'institution')) {
            return 'School / Institutional';
        }
        if (str_contains($slug, 'life')) {
            return 'Individual Life';
        }
        if (str_contains($slug, 'individual')) {
            return 'Individual Annual';
        }
        if (str_contains($slug, 'affiliate')) {
            return 'Affiliate';
        }
        if (str_contains($slug, 'student')) {
            return 'Student';
        }
        return 'Other';
    }
}
