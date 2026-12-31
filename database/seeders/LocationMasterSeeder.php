<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use App\Models\EconomicCategory;
use App\Models\EconomicCategoryCountry;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationMasterSeeder extends Seeder
{
    public function run(): void
    {
        DB::disableQueryLog();
        @ini_set('memory_limit', '512M');

        $dataDir = database_path('data');
        $countriesFile = $dataDir . '/locations_countries.json';
        $statesFile = $dataDir . '/locations_states.json';
        $citiesGzFile = $dataDir . '/locations_cities.json.gz';

        if (!file_exists($countriesFile) || !file_exists($statesFile) || !file_exists($citiesGzFile)) {
            $this->command?->error('Location dataset JSON files not found in database/data.');
            return;
        }

        // 1. Seed / Upsert all 250 Countries (preserving existing IDs & GDP/Category assignments)
        $countriesData = json_decode(file_get_contents($countriesFile), true) ?: [];
        $defaultCat = EconomicCategory::where('code', 'CAT_A')->first() ?? EconomicCategory::first();

        $existingIsoMap = Country::pluck('id', 'iso2')->mapWithKeys(fn($id, $iso) => [strtoupper($iso) => $id])->all();
        $assignedCountryIds = array_flip(EconomicCategoryCountry::pluck('country_id')->all());

        $now = now()->toDateTimeString();
        $newCountries = [];
        foreach ($countriesData as $c) {
            $iso2 = strtoupper(trim($c['iso2'] ?? ''));
            if (!$iso2 || empty($c['name'])) {
                continue;
            }
            if (isset($existingIsoMap[$iso2])) {
                // Fill missing fields without overwriting customized names or economic data
                Country::where('id', $existingIsoMap[$iso2])->update([
                    'iso3' => $c['iso3'] ?? DB::raw('iso3'),
                    'num_code' => $c['num_code'] ?? DB::raw('num_code'),
                    'phone_code' => $c['phone_code'] ?? DB::raw('phone_code'),
                    'flag_emoji' => $c['flag_emoji'] ?? DB::raw('flag_emoji'),
                ]);
            } else {
                $newCountries[] = [
                    'name' => $c['name'],
                    'iso2' => $iso2,
                    'iso3' => $c['iso3'] ?? null,
                    'num_code' => $c['num_code'] ?? null,
                    'phone_code' => $c['phone_code'] ?? null,
                    'currency_code' => $c['currency_code'] ?? 'USD',
                    'currency_symbol' => $c['currency_symbol'] ?? '$',
                    'flag_emoji' => $c['flag_emoji'] ?? null,
                    'is_active' => true,
                    'sort_order' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (!empty($newCountries)) {
            foreach (array_chunk($newCountries, 100) as $chunk) {
                DB::table('countries')->insertOrIgnore($chunk);
            }
        }

        $countryIsoToId = Country::pluck('id', 'iso2')->mapWithKeys(fn($id, $iso) => [strtoupper($iso) => $id])->all();

        // Assign default economic category to any country missing an assignment
        if ($defaultCat) {
            $catAssignments = [];
            foreach ($countryIsoToId as $iso => $cid) {
                if (!isset($assignedCountryIds[$cid])) {
                    $catAssignments[] = [
                        'economic_category_id' => $defaultCat->id,
                        'country_id' => $cid,
                        'is_override' => false,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
            if (!empty($catAssignments)) {
                foreach (array_chunk($catAssignments, 200) as $chunk) {
                    DB::table('economic_category_countries')->insertOrIgnore($chunk);
                }
            }
        }

        $this->command?->info('Countries ready: ' . count($countryIsoToId));

        // 2. Seed all States
        $statesData = json_decode(file_get_contents($statesFile), true) ?: [];
        $extStateToDbId = [];

        if (State::count() === 0) {
            $stateBatch = [];
            foreach ($statesData as $s) {
                $cid = $countryIsoToId[strtoupper($s['country_iso2'] ?? '')] ?? null;
                if (!$cid) {
                    continue;
                }
                $stateBatch[] = [
                    'country_id' => $cid,
                    'name' => $s['name'],
                    'state_code' => $s['state_code'] ?? null,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if (count($stateBatch) >= 500) {
                    DB::table('states')->insert($stateBatch);
                    $stateBatch = [];
                }
            }
            if (!empty($stateBatch)) {
                DB::table('states')->insert($stateBatch);
            }
        }

        // Build map of (country_id|lower(name)) -> db state id
        $stateLookup = [];
        foreach (DB::table('states')->select('id', 'country_id', 'name')->cursor() as $row) {
            $stateLookup[$row->country_id . '|' . mb_strtolower($row->name)] = $row->id;
        }
        foreach ($statesData as $s) {
            $cid = $countryIsoToId[strtoupper($s['country_iso2'] ?? '')] ?? null;
            if (!$cid) {
                continue;
            }
            $key = $cid . '|' . mb_strtolower($s['name']);
            if (isset($stateLookup[$key])) {
                $extStateToDbId[$s['ext_id']] = $stateLookup[$key];
            }
        }

        $this->command?->info('States ready: ' . State::count());

        // 3. Seed all Cities (only if empty)
        if (City::count() === 0) {
            $rawGz = file_get_contents($citiesGzFile);
            $citiesData = json_decode(gzdecode($rawGz), true) ?: [];
            unset($rawGz);

            $cityBatch = [];
            foreach ($citiesData as $ct) {
                // [$extStateId, $iso2, $cityName]
                $dbStateId = $extStateToDbId[$ct[0]] ?? null;
                $dbCountryId = $countryIsoToId[strtoupper($ct[1])] ?? null;
                if (!$dbStateId || !$dbCountryId) {
                    continue;
                }
                $cityBatch[] = [
                    'state_id' => $dbStateId,
                    'country_id' => $dbCountryId,
                    'name' => $ct[2],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if (count($cityBatch) >= 2000) {
                    DB::table('cities')->insert($cityBatch);
                    $cityBatch = [];
                }
            }
            if (!empty($cityBatch)) {
                DB::table('cities')->insert($cityBatch);
            }
            unset($citiesData);
        }

        $this->command?->info('Cities ready: ' . City::count());

        // 4. Backfill existing ArmMember locations from iassw_usermeta
        $this->backfillMemberLocations($countryIsoToId);
    }

    public function backfillMemberLocations(array $countryIsoToId): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('iassw_usermeta') || !\Illuminate\Support\Facades\Schema::hasColumn('iassw_arm_members', 'country_id')) {
            return;
        }

        // Build rich name/alias -> country_id lookup
        $nameMap = [];
        foreach (Country::all(['id', 'name', 'iso2', 'iso3']) as $c) {
            $nameMap[mb_strtolower(trim($c->name))] = $c->id;
            $nameMap[mb_strtolower(trim($c->iso2))] = $c->id;
            if ($c->iso3) {
                $nameMap[mb_strtolower(trim($c->iso3))] = $c->id;
            }
        }

        $aliases = [
            'united states of america (usa)' => 'US',
            'united states of america' => 'US',
            'usa' => 'US',
            'u.s.a.' => 'US',
            'u.s.' => 'US',
            'united kingdom (uk)' => 'GB',
            'uk' => 'GB',
            'u.k.' => 'GB',
            'england' => 'GB',
            'scotland' => 'GB',
            'wales' => 'GB',
            'northern ireland' => 'GB',
            'korea, rep. (south)' => 'KR',
            'south korea' => 'KR',
            'republic of korea' => 'KR',
            'korea, republic of' => 'KR',
            'russia' => 'RU',
            'russian federation' => 'RU',
            'iran, islamic republic of' => 'IR',
            'tanzania, united republic of' => 'TZ',
            'viet nam' => 'VN',
            'czech republic' => 'CZ',
            'czechia' => 'CZ',
            'taiwan, province of china' => 'TW',
            'hong kong sar' => 'HK',
            'hong kong, china' => 'HK',
            'palestine, state of' => 'PS',
            'palestinian territory' => 'PS',
            'ivory coast' => 'CI',
            "cote d'ivoire" => 'CI',
            'syrian arab republic' => 'SY',
            'bolivia, plurinational state of' => 'BO',
            'venezuela, bolivarian republic of' => 'VE',
            'moldova, republic of' => 'MD',
            'macedonia' => 'MK',
            'north macedonia' => 'MK',
            'swaziland' => 'SZ',
            'eswatini' => 'SZ',
            'burma' => 'MM',
            'myanmar (burma)' => 'MM',
            'trinidad & tobago' => 'TT',
            'bosnia & herzegovina' => 'BA',
            'republic of south africa' => 'ZA',
            'peoples republic of china' => 'CN',
            "people's republic of china" => 'CN',
            'holland' => 'NL',
            'the netherlands' => 'NL',
            'deutschland' => 'DE',
            'turkiye' => 'TR',
            'türkiye' => 'TR',
        ];
        foreach ($aliases as $alias => $iso) {
            if (isset($countryIsoToId[$iso])) {
                $nameMap[$alias] = $countryIsoToId[$iso];
            }
        }

        // Load usermeta country/state/city keyed by user_id
        $metaRows = DB::table('iassw_usermeta')
            ->whereIn('meta_key', ['country', 'billing_country', 'billing_state', 'billing_city'])
            ->whereNotNull('meta_value')
            ->where('meta_value', '!=', '')
            ->get(['user_id', 'meta_key', 'meta_value']);

        $byUser = [];
        foreach ($metaRows as $r) {
            $byUser[$r->user_id][$r->meta_key] = trim((string) $r->meta_value);
        }

        $statesByCountry = [];
        foreach (DB::table('states')->select('id', 'country_id', 'name', 'state_code')->cursor() as $st) {
            $statesByCountry[$st->country_id][mb_strtolower($st->name)] = $st->id;
            if ($st->state_code) {
                $statesByCountry[$st->country_id][mb_strtolower($st->state_code)] = $st->id;
            }
        }

        $members = DB::table('iassw_arm_members')
            ->whereNull('country_id')
            ->get(['arm_member_id', 'arm_user_id']);

        $updated = 0;
        foreach ($members as $m) {
            $meta = $byUser[$m->arm_user_id] ?? null;
            if (!$meta) {
                continue;
            }
            $rawCountry = $meta['country'] ?? ($meta['billing_country'] ?? '');
            $countryId = $this->resolveCountryId($rawCountry, $nameMap);
            if (!$countryId && !empty($meta['billing_country'])) {
                $countryId = $this->resolveCountryId($meta['billing_country'], $nameMap);
            }
            if (!$countryId) {
                continue;
            }

            $stateId = null;
            $cityId = null;
            if (!empty($meta['billing_state'])) {
                $stKey = mb_strtolower(trim($meta['billing_state']));
                $stateId = $statesByCountry[$countryId][$stKey] ?? null;
            }
            if (!empty($meta['billing_city'])) {
                $cityQuery = DB::table('cities')->where('country_id', $countryId)->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($meta['billing_city']))]);
                if ($stateId) {
                    $cityQuery->where('state_id', $stateId);
                }
                $cityRow = $cityQuery->first(['id', 'state_id']);
                if ($cityRow) {
                    $cityId = $cityRow->id;
                    if (!$stateId) {
                        $stateId = $cityRow->state_id;
                    }
                }
            }

            DB::table('iassw_arm_members')
                ->where('arm_member_id', $m->arm_member_id)
                ->update([
                    'country_id' => $countryId,
                    'state_id' => $stateId,
                    'city_id' => $cityId,
                ]);
            $updated++;
        }

        $this->command?->info("Backfilled member locations: {$updated} members matched.");
    }

    private function resolveCountryId(string $raw, array $nameMap): ?int
    {
        $clean = mb_strtolower(trim($raw));
        if ($clean === '' || is_numeric($clean)) {
            return null;
        }
        if (isset($nameMap[$clean])) {
            return $nameMap[$clean];
        }
        // Strip parenthetical suffix like "United Kingdom (UK)" -> "united kingdom"
        $stripped = trim(preg_replace('/\s*\([^)]*\)\s*/', ' ', $clean));
        if ($stripped !== '' && isset($nameMap[$stripped])) {
            return $nameMap[$stripped];
        }
        return null;
    }
}
