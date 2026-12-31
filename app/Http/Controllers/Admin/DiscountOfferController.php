<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipDiscount;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class DiscountOfferController extends Controller
{
    public function index(Request $request)
    {
        $offerType = $request->input('offer_type', 'all');
        $query = MembershipDiscount::with('plan')->orderByDesc('is_active')->orderByDesc('id');

        if ($offerType !== 'all' && array_key_exists($offerType, MembershipDiscount::OFFER_TYPES)) {
            $query->where('offer_type', $offerType);
        }

        $discounts = $query->get();
        $plans = MembershipPlan::orderBy('sort_order')->orderBy('name')->get(['id', 'name']);
        $offerTypes = MembershipDiscount::OFFER_TYPES;

        $stats = [
            'total'       => MembershipDiscount::count(),
            'active'      => MembershipDiscount::where('is_active', true)->count(),
            'redemptions' => (int) MembershipDiscount::sum('used_count'),
            'public'      => MembershipDiscount::where('is_active', true)->where('show_on_frontend', true)->count(),
        ];

        return view('backend.discounts.index', compact('discounts', 'plans', 'offerTypes', 'offerType', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePayload($request);
        $data['code'] = strtoupper(preg_replace('/\s+/', '', $data['code']));
        $data['is_active'] = $request->boolean('is_active', true);
        $data['show_on_frontend'] = $request->boolean('show_on_frontend', false);

        MembershipDiscount::create($data);

        return redirect()->route('admin.discounts.index')->with('ok', "Discount / Offer \"{$data['code']}\" created successfully.");
    }

    public function update(Request $request, $id)
    {
        $discount = MembershipDiscount::findOrFail($id);
        $data = $this->validatePayload($request, $discount->id);
        $data['code'] = strtoupper(preg_replace('/\s+/', '', $data['code']));
        $data['is_active'] = $request->boolean('is_active', true);
        $data['show_on_frontend'] = $request->boolean('show_on_frontend', false);

        $discount->update($data);

        return redirect()->route('admin.discounts.index')->with('ok', "Discount / Offer \"{$discount->code}\" updated successfully.");
    }

    public function toggle($id)
    {
        $discount = MembershipDiscount::findOrFail($id);
        $discount->update(['is_active' => !$discount->is_active]);

        return redirect()->route('admin.discounts.index')
            ->with('ok', "Offer \"{$discount->code}\" marked as " . ($discount->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function destroy($id)
    {
        $discount = MembershipDiscount::findOrFail($id);
        $code = $discount->code;
        $discount->delete();

        return redirect()->route('admin.discounts.index')->with('ok', "Offer \"{$code}\" deleted.");
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        $uniqueCode = 'unique:membership_discounts,code' . ($ignoreId ? ',' . $ignoreId : '');
        $rules = [
            'code'               => ['required', 'string', 'max:50', $uniqueCode],
            'title'              => 'required|string|max:150',
            'offer_type'         => 'required|in:' . implode(',', array_keys(MembershipDiscount::OFFER_TYPES)),
            'discount_type'      => 'required|in:percentage,fixed',
            'discount_value'     => 'required|numeric|min:0.01',
            'min_amount'         => 'nullable|numeric|min:0',
            'max_discount'       => 'nullable|numeric|min:0',
            'membership_plan_id' => 'nullable|exists:membership_plans,id',
            'min_group_size'     => 'nullable|integer|min:1',
            'starts_at'          => 'nullable|date',
            'expires_at'         => 'nullable|date|after_or_equal:starts_at',
            'max_uses'           => 'nullable|integer|min:1',
            'description'        => 'nullable|string|max:1000',
        ];

        $validated = $request->validate($rules);

        if ($validated['discount_type'] === 'percentage' && (float) $validated['discount_value'] > 100) {
            $validated['discount_value'] = 100;
        }

        return $validated;
    }
}
