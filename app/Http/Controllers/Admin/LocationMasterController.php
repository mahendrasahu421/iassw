<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\EconomicCategory;
use App\Models\EconomicCategoryCountry;
use App\Models\State;
use Illuminate\Http\Request;

class LocationMasterController extends Controller
{
    // =========================================================================
    // JSON CASCADING APIS (Frontend + Admin)
    // =========================================================================

    public function apiCountries()
    {
        $countries = Country::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'iso2', 'iso3', 'phone_code', 'currency_code', 'currency_symbol', 'flag_emoji']);

        return response()->json([
            'success' => true,
            'countries' => $countries,
        ]);
    }

    public function apiStates(Request $request)
    {
        $countryId = $request->input('country_id');
        if (!$countryId && $request->filled('country_iso2')) {
            $countryId = Country::where('iso2', strtoupper($request->input('country_iso2')))->value('id');
        }

        if (!$countryId) {
            return response()->json(['success' => true, 'states' => []]);
        }

        $states = State::where('country_id', (int) $countryId)
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get(['id', 'country_id', 'name', 'state_code']);

        return response()->json([
            'success' => true,
            'states' => $states,
        ]);
    }

    public function apiCities(Request $request)
    {
        $stateId = $request->input('state_id');
        $countryId = $request->input('country_id');

        if (!$stateId && !$countryId) {
            return response()->json(['success' => true, 'cities' => []]);
        }

        $query = City::where('is_active', true)->orderBy('name', 'asc');
        if ($stateId) {
            $query->where('state_id', (int) $stateId);
        } elseif ($countryId) {
            $query->where('country_id', (int) $countryId)->limit(500);
        }

        if ($q = trim((string) $request->input('q', ''))) {
            $query->where('name', 'like', "%{$q}%");
        }

        return response()->json([
            'success' => true,
            'cities' => $query->get(['id', 'state_id', 'country_id', 'name']),
        ]);
    }

    // =========================================================================
    // COUNTRY MASTER CRUD
    // =========================================================================

    public function storeCountry(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'iso2' => 'required|string|size:2|unique:countries,iso2',
            'iso3' => 'nullable|string|max:3',
            'phone_code' => 'nullable|string|max:10',
            'currency_code' => 'nullable|string|max:3',
            'currency_symbol' => 'nullable|string|max:10',
            'flag_emoji' => 'nullable|string|max:20',
            'economic_category_id' => 'nullable|exists:economic_categories,id',
            'is_active' => 'nullable|boolean',
        ]);

        $country = Country::create([
            'name' => trim($data['name']),
            'iso2' => strtoupper(trim($data['iso2'])),
            'iso3' => !empty($data['iso3']) ? strtoupper(trim($data['iso3'])) : null,
            'phone_code' => $data['phone_code'] ?? null,
            'currency_code' => !empty($data['currency_code']) ? strtoupper(trim($data['currency_code'])) : 'USD',
            'currency_symbol' => $data['currency_symbol'] ?? '$',
            'flag_emoji' => $data['flag_emoji'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $catId = $data['economic_category_id'] ?? EconomicCategory::where('code', 'CAT_A')->value('id');
        if ($catId) {
            EconomicCategoryCountry::updateOrCreate(
                ['country_id' => $country->id],
                ['economic_category_id' => $catId, 'is_override' => false]
            );
        }

        return redirect()->back()->with('success', "Country '{$country->name}' added successfully.");
    }

    public function updateCountry(Request $request, Country $country)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'iso2' => 'required|string|size:2|unique:countries,iso2,' . $country->id,
            'iso3' => 'nullable|string|max:3',
            'phone_code' => 'nullable|string|max:10',
            'currency_code' => 'nullable|string|max:3',
            'currency_symbol' => 'nullable|string|max:10',
            'flag_emoji' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);

        $country->update([
            'name' => trim($data['name']),
            'iso2' => strtoupper(trim($data['iso2'])),
            'iso3' => !empty($data['iso3']) ? strtoupper(trim($data['iso3'])) : null,
            'phone_code' => $data['phone_code'] ?? null,
            'currency_code' => !empty($data['currency_code']) ? strtoupper(trim($data['currency_code'])) : 'USD',
            'currency_symbol' => $data['currency_symbol'] ?? '$',
            'flag_emoji' => $data['flag_emoji'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', "Country '{$country->name}' updated successfully.");
    }

    public function destroyCountry(Country $country)
    {
        $name = $country->name;
        $country->delete();
        return redirect()->back()->with('success', "Country '{$name}' deleted.");
    }

    // =========================================================================
    // STATES MASTER CRUD
    // =========================================================================

    public function statesIndex(Request $request)
    {
        $selectedCountryId = $request->input('country_id');
        $search = trim((string) $request->input('search', ''));

        $query = State::with('country')
            ->withCount('cities')
            ->orderBy('name', 'asc');

        if ($selectedCountryId) {
            $query->where('country_id', (int) $selectedCountryId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('state_code', 'like', "%{$search}%")
                    ->orWhereHas('country', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $states = $query->paginate(30)->withQueryString();
        $countries = Country::withCount('states')->orderBy('name', 'asc')->get();

        $stats = [
            'total_states' => State::count(),
            'total_countries' => Country::count(),
            'total_cities' => City::count(),
            'filtered_states' => $states->total(),
        ];

        return view('backend.locations.states', compact(
            'states',
            'countries',
            'selectedCountryId',
            'search',
            'stats'
        ));
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for States Master.
     */
    public function statesDatatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $totalRecords = State::count();
        $query = State::with('country')->withCount('cities');

        if ($countryId = $request->input('country_id')) {
            $query->where('country_id', (int) $countryId);
        }

        $reqSearch = $request->input('search', '');
        $search = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('state_code', 'like', "%{$search}%")
                    ->orWhereHas('country', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 1);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $orderableCols = [
            0 => 'id',
            1 => 'name',
            2 => 'state_code',
            3 => 'country_id',
            4 => 'cities_count',
            5 => 'is_active',
        ];
        $orderBy = $orderableCols[$orderColIdx] ?? 'name';

        $rows = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $csrf = csrf_token();
        $data = $rows->map(function ($st) use ($csrf) {
            $citiesUrl = route('admin.cities.index', ['country_id' => $st->country_id, 'state_id' => $st->id]);
            $statusBadge = $st->is_active
                ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>'
                : '<span class="badge bg-secondary-subtle text-secondary border">Inactive</span>';

            $actions = '<button type="button" class="btn btn-sm btn-outline-primary me-1 js-edit-state-btn"'
                . ' data-action="' . e(route('admin.states.update', $st->id)) . '"'
                . ' data-country-id="' . $st->country_id . '"'
                . ' data-name="' . e($st->name) . '"'
                . ' data-code="' . e($st->state_code ?? '') . '"'
                . ' data-active="' . ($st->is_active ? '1' : '0') . '" title="Edit State">'
                . '<i class="fa fa-edit"></i></button>'
                . '<form action="' . e(route('admin.states.destroy', $st->id)) . '" method="POST" class="d-inline" data-confirm="Delete state ' . e($st->name) . ' and its cities?">'
                . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                . '<input type="hidden" name="_method" value="DELETE">'
                . '<button type="submit" class="btn btn-sm btn-outline-danger" title="Delete State"><i class="fa fa-trash"></i></button>'
                . '</form>';

            return [
                'id' => '<span class="text-muted small font-monospace">#' . $st->id . '</span>',
                'name' => '<span class="fw-bold text-dark">' . e($st->name) . '</span>',
                'code' => '<span class="badge bg-light text-dark border">' . e($st->state_code ?: '—') . '</span>',
                'country' => '<span class="me-1">' . e($st->country->flag_emoji ?? '') . '</span><span class="fw-semibold">' . e($st->country->name ?? 'N/A') . '</span> <span class="badge bg-light text-muted border ms-1">' . e($st->country->iso2 ?? '') . '</span>',
                'cities' => '<a href="' . e($citiesUrl) . '" class="badge bg-info-subtle text-info border border-info-subtle text-decoration-none"><i class="fa fa-city me-1"></i>' . number_format($st->cities_count) . ' Cities &rarr;</a>',
                'status' => $statusBadge,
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

    public function storeState(Request $request)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:150',
            'state_code' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);

        $state = State::create([
            'country_id' => $data['country_id'],
            'name' => trim($data['name']),
            'state_code' => !empty($data['state_code']) ? strtoupper(trim($data['state_code'])) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', "State '{$state->name}' added successfully.");
    }

    public function updateState(Request $request, State $state)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:150',
            'state_code' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);

        $state->update([
            'country_id' => $data['country_id'],
            'name' => trim($data['name']),
            'state_code' => !empty($data['state_code']) ? strtoupper(trim($data['state_code'])) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', "State '{$state->name}' updated successfully.");
    }

    public function destroyState(State $state)
    {
        $name = $state->name;
        $state->delete();
        return redirect()->back()->with('success', "State '{$name}' deleted.");
    }

    // =========================================================================
    // CITIES MASTER CRUD
    // =========================================================================

    public function citiesIndex(Request $request)
    {
        $selectedCountryId = $request->input('country_id');
        $selectedStateId = $request->input('state_id');
        $search = trim((string) $request->input('search', ''));

        $query = City::with(['state', 'country'])
            ->orderBy('name', 'asc');

        if ($selectedCountryId) {
            $query->where('country_id', (int) $selectedCountryId);
        }

        if ($selectedStateId) {
            $query->where('state_id', (int) $selectedStateId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('state', fn($sq) => $sq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('country', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $cities = $query->paginate(30)->withQueryString();
        $countries = Country::orderBy('name', 'asc')->get(['id', 'name', 'iso2', 'flag_emoji']);
        $states = $selectedCountryId
            ? State::where('country_id', (int) $selectedCountryId)->orderBy('name', 'asc')->get(['id', 'name', 'state_code'])
            : collect();

        $stats = [
            'total_cities' => City::count(),
            'total_states' => State::count(),
            'total_countries' => Country::count(),
            'filtered_cities' => $cities->total(),
        ];

        return view('backend.locations.cities', compact(
            'cities',
            'countries',
            'states',
            'selectedCountryId',
            'selectedStateId',
            'search',
            'stats'
        ));
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for Cities Master (172K+ rows).
     */
    public function citiesDatatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $totalRecords = City::count();
        $query = City::with(['state', 'country']);

        if ($countryId = $request->input('country_id')) {
            $query->where('country_id', (int) $countryId);
        }

        if ($stateId = $request->input('state_id')) {
            $query->where('state_id', (int) $stateId);
        }

        $reqSearch = $request->input('search', '');
        $search = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('state', fn($sq) => $sq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('country', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $filteredRecords = ($countryId || $stateId || $search !== '')
            ? (clone $query)->count()
            : $totalRecords;

        $orderColIdx = (int) $request->input('order.0.column', 1);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $orderableCols = [
            0 => 'id',
            1 => 'name',
            2 => 'state_id',
            3 => 'country_id',
            4 => 'is_active',
        ];
        $orderBy = $orderableCols[$orderColIdx] ?? 'name';

        $rows = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $csrf = csrf_token();
        $data = $rows->map(function ($ct) use ($csrf) {
            $stateUrl = route('admin.cities.index', ['country_id' => $ct->country_id, 'state_id' => $ct->state_id]);
            $statusBadge = $ct->is_active
                ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>'
                : '<span class="badge bg-secondary-subtle text-secondary border">Inactive</span>';

            $actions = '<form action="' . e(route('admin.cities.destroy', $ct->id)) . '" method="POST" class="d-inline" data-confirm="Delete city ' . e($ct->name) . '?">'
                . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                . '<input type="hidden" name="_method" value="DELETE">'
                . '<button type="submit" class="btn btn-sm btn-outline-danger" title="Delete City"><i class="fa fa-trash"></i></button>'
                . '</form>';

            return [
                'id' => '<span class="text-muted small font-monospace">#' . $ct->id . '</span>',
                'name' => '<span class="fw-bold text-dark">' . e($ct->name) . '</span>',
                'state' => '<a href="' . e($stateUrl) . '" class="text-decoration-none text-dark">' . e($ct->state->name ?? 'N/A') . '</a>',
                'country' => '<span class="me-1">' . e($ct->country->flag_emoji ?? '') . '</span><span class="fw-semibold">' . e($ct->country->name ?? 'N/A') . '</span> <span class="badge bg-light text-muted border ms-1">' . e($ct->country->iso2 ?? '') . '</span>',
                'status' => $statusBadge,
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

    public function storeCity(Request $request)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'name' => 'required|string|max:150',
            'is_active' => 'nullable|boolean',
        ]);

        $city = City::create([
            'country_id' => $data['country_id'],
            'state_id' => $data['state_id'],
            'name' => trim($data['name']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', "City '{$city->name}' added successfully.");
    }

    public function updateCity(Request $request, City $city)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'name' => 'required|string|max:150',
            'is_active' => 'nullable|boolean',
        ]);

        $city->update([
            'country_id' => $data['country_id'],
            'state_id' => $data['state_id'],
            'name' => trim($data['name']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', "City '{$city->name}' updated successfully.");
    }

    public function destroyCity(City $city)
    {
        $name = $city->name;
        $city->delete();
        return redirect()->back()->with('success', "City '{$name}' deleted.");
    }
}
