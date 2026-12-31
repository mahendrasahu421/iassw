<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\EconomicCategory;
use App\Models\EconomicCategoryCountry;
use App\Models\CountryEconomicData;
use App\Services\EconomicDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountryEconomicController extends Controller
{
    protected EconomicDataService $economicService;

    public function __construct(EconomicDataService $economicService)
    {
        $this->economicService = $economicService;
    }

    /**
     * Display list of countries with GDP data and economic tiers.
     */
    public function index(Request $request)
    {
        $query = Country::with(['economicCategory', 'latestEconomicData', 'categoryAssignment'])
            ->withCount(['states', 'cities', 'members'])
            ->orderBy('name', 'asc');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('iso2', 'like', "%{$search}%")
                    ->orWhere('iso3', 'like', "%{$search}%")
                    ->orWhere('currency_code', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category_id')) {
            $query->whereHas('categoryAssignment', function ($q) use ($category) {
                $q->where('economic_category_id', $category);
            });
        }

        $countries = $query->paginate(30)->withQueryString();
        $categories = EconomicCategory::orderBy('sort_order', 'asc')->get();

        // Summary Statistics
        $totalCountries = Country::count();
        $totalStates = \App\Models\State::count();
        $totalCities = \App\Models\City::count();
        $categoryCounts = EconomicCategoryCountry::select('economic_category_id', DB::raw('count(*) as count'))
            ->groupBy('economic_category_id')
            ->pluck('count', 'economic_category_id')
            ->toArray();

        return view('backend.countries.index', compact(
            'countries',
            'categories',
            'totalCountries',
            'totalStates',
            'totalCities',
            'categoryCounts'
        ));
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for Countries Master.
     */
    public function datatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $totalRecords = Country::count();

        $query = Country::with(['economicCategory', 'latestEconomicData', 'categoryAssignment'])
            ->withCount(['states', 'cities', 'members']);

        $reqSearch = $request->input('search', '');
        $search = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('iso2', 'like', "%{$search}%")
                    ->orWhere('iso3', 'like', "%{$search}%")
                    ->orWhere('currency_code', 'like', "%{$search}%")
                    ->orWhere('phone_code', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category_id')) {
            $query->whereHas('categoryAssignment', function ($q) use ($category) {
                $q->where('economic_category_id', (int) $category);
            });
        }

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 1);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $orderableCols = [
            0 => 'name',
            1 => 'name',
            2 => 'iso2',
            3 => 'states_count',
            4 => 'members_count',
            5 => 'currency_code',
            6 => 'name',
            7 => 'name',
        ];
        $orderBy = $orderableCols[$orderColIdx] ?? 'name';

        $rows = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $csrf = csrf_token();
        $data = $rows->map(function ($c) use ($csrf) {
            $eco = $c->latestEconomicData;
            $cat = $c->economicCategory;
            $dial = str_starts_with((string) $c->phone_code, '+') ? $c->phone_code : '+' . $c->phone_code;

            $statesUrl = route('admin.states.index', ['country_id' => $c->id]);
            $citiesUrl = route('admin.cities.index', ['country_id' => $c->id]);
            $membersUrl = route('admin.members.index', ['country_id' => $c->id]);

            $statesCitiesHtml = '<a href="' . e($statesUrl) . '" class="badge bg-info-subtle text-info border border-info-subtle text-decoration-none me-1">'
                . '<i class="fa fa-map me-1"></i>' . number_format($c->states_count ?? 0) . ' States</a>'
                . '<a href="' . e($citiesUrl) . '" class="badge bg-light text-dark border text-decoration-none">'
                . '<i class="fa fa-city me-1"></i>' . number_format($c->cities_count ?? 0) . ' Cities</a>';

            $membersHtml = ($c->members_count ?? 0) > 0
                ? '<a href="' . e($membersUrl) . '" class="badge bg-success-subtle text-success border border-success-subtle text-decoration-none fw-bold"><i class="fa fa-users me-1"></i>' . number_format($c->members_count) . '</a>'
                : '<span class="text-muted small">0</span>';

            $gdpHtml = ($eco && $eco->gdp_per_capita)
                ? '<div class="fw-semibold text-dark">$' . number_format($eco->gdp_per_capita) . '</div><small class="text-muted">Year ' . e($eco->year) . ' &bull; Open API</small>'
                : '<span class="text-muted small"><em>Not synced</em></span>';

            $tierHtml = $cat
                ? '<span class="badge" style="background-color: ' . e($cat->badge_color ?? '#3b82f6') . '; font-size: 12px; padding: 5px 9px;">' . e($cat->code) . '</span>'
                  . '<div class="small text-muted mt-1">' . e(\Illuminate\Support\Str::limit($cat->name, 20)) . '</div>'
                : '<span class="badge bg-secondary">Unassigned</span>';

            $statusHtml = $c->is_override
                ? '<span class="badge bg-warning text-dark"><i class="fa fa-user-edit me-1"></i> Admin Override</span>'
                  . ($c->override_notes ? '<div class="small text-muted" title="' . e($c->override_notes) . '">' . e(\Illuminate\Support\Str::limit($c->override_notes, 25)) . '</div>' : '')
                : '<span class="badge bg-success-subtle text-success"><i class="fa fa-robot me-1"></i> Automated (WB)</span>';

            $resetItem = '';
            if ($c->is_override) {
                $resetItem = '<li><form action="' . e(route('admin.countries.reset-override', $c->id)) . '" method="POST">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<button type="submit" class="dropdown-item text-danger"><i class="fa fa-undo me-2"></i> Restore Auto WB Tier</button>'
                    . '</form></li>';
            }

            $isoLower = strtolower(trim((string) $c->iso2));
            $flagUrl = (strlen($isoLower) === 2 && ctype_alpha($isoLower))
                ? "https://flagcdn.com/w40/{$isoLower}.png"
                : ($c->flag_url ?: '');
            $flagHtml = $flagUrl !== ''
                ? '<img src="' . e($flagUrl) . '" srcset="https://flagcdn.com/w80/' . e($isoLower) . '.png 2x" alt="' . e($c->iso2) . '" width="28" height="20" loading="lazy" style="width:28px;height:20px;object-fit:cover;border-radius:3px;border:1px solid #cbd5e1;box-shadow:0 1px 2px rgba(15,23,42,0.12);vertical-align:middle;" onerror="this.outerHTML=\'<span class=&quot;badge bg-light text-muted border&quot;>' . e($c->iso2 ?: '?') . '</span>\';">'
                : '<span class="badge bg-light text-muted border">' . e($c->iso2 ?: '?') . '</span>';

            $actionsHtml = '<div class="dropdown d-inline-block">'
                . '<button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">Manage</button>'
                . '<ul class="dropdown-menu dropdown-menu-end shadow-sm">'
                . '<li><button type="button" class="dropdown-item js-override-country-btn"'
                . ' data-action="' . e(route('admin.countries.update-category', $c->id)) . '"'
                . ' data-name="' . e($c->name) . '"'
                . ' data-flag="' . e($c->iso2 ?: '') . '"'
                . ' data-flag-url="' . e($flagUrl) . '"'
                . ' data-category-id="' . e($c->economic_category_id ?? '') . '"'
                . ' data-notes="' . e($c->override_notes ?? '') . '">'
                . '<i class="fa fa-edit text-primary me-2"></i> Override Category</button></li>'
                . $resetItem
                . '<li><hr class="dropdown-divider"></li>'
                . '<li><form action="' . e(route('admin.countries.sync-worldbank')) . '" method="POST">'
                . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                . '<input type="hidden" name="country_id" value="' . $c->id . '">'
                . '<button type="submit" class="dropdown-item"><i class="fa fa-sync text-success me-2"></i> Fetch WB GDP Data</button>'
                . '</form></li></ul></div>';

            return [
                'flag' => $flagHtml,
                'name' => '<div class="fw-bold text-dark">' . e($c->name) . '</div><small class="text-muted">Dial: ' . e($dial) . '</small>',
                'iso' => '<span class="badge bg-light text-dark border">' . e($c->iso2) . '</span> <span class="badge bg-light text-muted">' . e($c->iso3) . '</span>',
                'locations' => $statesCitiesHtml,
                'members' => $membersHtml,
                'currency' => '<span class="fw-semibold">' . e($c->currency_code) . '</span> <small class="text-muted">(' . e($c->currency_symbol) . ')</small>',
                'gdp' => $gdpHtml,
                'tier' => $tierHtml,
                'status' => $statusHtml,
                'actions' => $actionsHtml,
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
     * Update country economic category override.
     */
    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'economic_category_id' => 'required|exists:economic_categories,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $country = Country::findOrFail($id);

        EconomicCategoryCountry::updateOrCreate(
            ['country_id' => $country->id],
            [
                'economic_category_id' => $request->economic_category_id,
                'is_override' => true,
                'override_reason' => $request->notes ?? ('Manual category override applied by admin on ' . now()->toFormattedDateString()),
            ]
        );

        return redirect()->back()->with('success', "Economic category for {$country->name} updated successfully.");
    }

    /**
     * Reset manual category override back to auto-calculation.
     */
    public function resetOverride($id)
    {
        $country = Country::findOrFail($id);
        $assignment = EconomicCategoryCountry::where('country_id', $country->id)->first();
        if ($assignment) {
            $assignment->update([
                'is_override' => false,
                'override_reason' => null,
            ]);
        }

        return redirect()->back()->with('success', "Manual override removed. {$country->name} restored to automated classification.");
    }

    /**
     * Trigger World Bank Economic Data sync for one country or all.
     */
    public function syncWorldBank(Request $request)
    {
        $countryId = $request->input('country_id');

        if ($countryId) {
            $country = Country::findOrFail($countryId);
            $res = $this->economicService->syncCountry($country);
            return redirect()->back()->with('success', "Open Source GDP data synchronized successfully for {$country->name}.");
        }

        // Sync batch
        $count = $this->economicService->syncAllCountries(limit: 30);
        return redirect()->back()->with('success', "Synchronized economic indicators for {$count} countries from Open Source GDP API (World Bank Open Data CC-BY 4.0).");
    }

    /**
     * Manage Economic Categories & Thresholds.
     */
    public function categories()
    {
        $categories = EconomicCategory::withCount('countries')
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('backend.economic_categories.index', compact('categories'));
    }

    /**
     * Update Economic Category thresholds & multiplier.
     */
    public function updateCategoryDetails(Request $request, $id)
    {
        $category = EconomicCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'min_indicator_value' => 'nullable|numeric|min:0',
            'max_indicator_value' => 'nullable|numeric|min:0',
            'pricing_multiplier' => 'required|numeric|min:0.01|max:5.0',
            'description' => 'nullable|string|max:500',
        ]);

        $category->update($request->only([
            'name',
            'min_indicator_value',
            'max_indicator_value',
            'pricing_multiplier',
            'description',
        ]));

        return redirect()->back()->with('success', "Category '{$category->name}' configuration updated.");
    }
}
