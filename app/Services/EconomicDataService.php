<?php

namespace App\Services;

use App\Models\Country;
use App\Models\CountryEconomicData;
use App\Models\EconomicCategory;
use App\Models\EconomicCategoryCountry;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EconomicDataService
{
    /**
     * World Bank API Indicators.
     */
    public const INDICATOR_GDP_PER_CAPITA = 'NY.GDP.PCAP.CD';
    public const INDICATOR_TOTAL_GDP      = 'NY.GDP.MKTP.CD';
    public const INDICATOR_PPP            = 'NY.GDP.PCAP.PP.CD';

    /**
     * Cache TTL in seconds (30 days).
     */
    public const CACHE_TTL = 86400 * 30;

    /**
     * Get comprehensive country details with economic metrics and active category.
     */
    public function getCountryMetrics(string $iso2): ?array
    {
        $country = Country::where('iso2', strtoupper($iso2))->first();
        if (!$country) {
            return null;
        }

        return Cache::remember("country_metrics_{$country->iso2}", self::CACHE_TTL, function () use ($country) {
            // Check latest cached DB indicators
            $gdpPerCapita = $this->getLatestIndicator($country, 'gdp_per_capita');
            $totalGdp = $this->getLatestIndicator($country, 'total_gdp');
            $ppp = $this->getLatestIndicator($country, 'ppp');

            // If no data exists in DB, attempt live fetch from World Bank API
            if (!$gdpPerCapita) {
                $this->syncCountryFromWorldBank($country);
                $gdpPerCapita = $this->getLatestIndicator($country, 'gdp_per_capita');
                $totalGdp = $this->getLatestIndicator($country, 'total_gdp');
                $ppp = $this->getLatestIndicator($country, 'ppp');
            }

            // Resolve economic category (honors manual override)
            $category = $this->resolveCategory($country, $gdpPerCapita['value'] ?? null);

            return [
                'id'                 => $country->id,
                'name'               => $country->name,
                'iso2'               => $country->iso2,
                'iso3'               => $country->iso3,
                'phone_code'         => $country->phone_code,
                'currency_code'      => $country->currency_code,
                'currency_symbol'    => $country->currency_symbol,
                'flag_emoji'         => $country->flag_emoji,
                'flag_url'           => $country->flag_url,
                'gdp_per_capita'     => $gdpPerCapita['value'] ?? null,
                'gdp_per_capita_yr'  => $gdpPerCapita['year'] ?? null,
                'gdp_per_capita_fmt' => isset($gdpPerCapita['value']) ? ('$' . number_format($gdpPerCapita['value'], 0) . ' USD') : 'N/A',
                'total_gdp'          => $totalGdp['value'] ?? null,
                'total_gdp_fmt'      => isset($totalGdp['value']) ? ('$' . number_format($totalGdp['value'] / 1e9, 2) . ' Billion USD') : 'N/A',
                'ppp'                => $ppp['value'] ?? null,
                'ppp_fmt'            => isset($ppp['value']) ? ('$' . number_format($ppp['value'], 0) . ' Int$') : 'N/A',
                'economic_category'  => $category ? [
                    'id'               => $category->id,
                    'code'             => $category->code,
                    'name'             => $category->name,
                    'badge_color'      => $category->badge_color,
                    'badge_bg'         => $category->badge_bg,
                    'price_multiplier' => (float) $category->price_multiplier,
                    'is_override'      => (bool) ($country->categoryAssignment->is_override ?? false),
                ] : null,
            ];
        });
    }

    /**
     * Get the latest recorded indicator from DB for a country.
     */
    protected function getLatestIndicator(Country $country, string $indicatorType): ?array
    {
        $rec = CountryEconomicData::where('country_id', $country->id)
            ->where('indicator_type', $indicatorType)
            ->orderBy('indicator_year', 'desc')
            ->first();

        if ($rec && $rec->indicator_value !== null) {
            return [
                'value' => (float) $rec->indicator_value,
                'year'  => $rec->indicator_year,
            ];
        }

        return null;
    }

    /**
     * Resolve and synchronize Economic Category for a country.
     */
    public function resolveCategory(Country $country, ?float $indicatorValue = null): ?EconomicCategory
    {
        $assignment = EconomicCategoryCountry::where('country_id', $country->id)->first();

        // If admin manually assigned and set override, respect it!
        if ($assignment && $assignment->is_override) {
            return $assignment->economicCategory;
        }

        // If no indicator value passed, read from latest DB record
        if ($indicatorValue === null) {
            $latest = $country->latestGdpPerCapita;
            $indicatorValue = $latest ? (float) $latest->indicator_value : null;
        }

        // If still no indicator value, fallback to Cat A or default
        if ($indicatorValue === null) {
            return $assignment ? $assignment->economicCategory : EconomicCategory::where('code', 'CAT_A')->first();
        }

        // Find matching category based on thresholds
        $matched = EconomicCategory::where('is_active', true)
            ->where(function ($q) use ($indicatorValue) {
                $q->where(function ($sub) use ($indicatorValue) {
                    $sub->whereNotNull('min_gdp')->whereNotNull('max_gdp')
                        ->where('min_gdp', '<=', $indicatorValue)
                        ->where('max_gdp', '>=', $indicatorValue);
                })->orWhere(function ($sub) use ($indicatorValue) {
                    $sub->whereNotNull('min_gdp')->whereNull('max_gdp')
                        ->where('min_gdp', '<=', $indicatorValue);
                })->orWhere(function ($sub) use ($indicatorValue) {
                    $sub->whereNull('min_gdp')->whereNotNull('max_gdp')
                        ->where('max_gdp', '>=', $indicatorValue);
                });
            })
            ->first();

        if ($matched) {
            EconomicCategoryCountry::updateOrCreate(
                ['country_id' => $country->id],
                [
                    'economic_category_id' => $matched->id,
                    'is_override'          => false,
                ]
            );
            return $matched;
        }

        return $assignment ? $assignment->economicCategory : null;
    }

    /**
     * Fetch indicator from Open Source / Open Access Economic APIs (World Bank Open Data & Open Datasets).
     * Open Data License: Creative Commons Attribution 4.0 (CC-BY 4.0) - No API Key Required.
     */
    public function syncCountryFromOpenApi(Country $country): bool
    {
        $code = strtoupper($country->iso3 ?: $country->iso2);
        $indicators = [
            'gdp_per_capita' => self::INDICATOR_GDP_PER_CAPITA,
            'total_gdp'      => self::INDICATOR_TOTAL_GDP,
            'ppp'            => self::INDICATOR_PPP,
        ];

        $syncedAny = false;
        $latestGdpCapita = null;

        foreach ($indicators as $typeKey => $apiCode) {
            try {
                // Primary: Official World Bank Open Data API (CC-BY 4.0 Open Access)
                $url = "https://api.worldbank.org/v2/country/{$code}/indicator/{$apiCode}?format=json&per_page=10";
                
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) IASSW-Open-Data-Client/2.0',
                    'Accept'     => 'application/json',
                ])
                ->retry(2, 300)
                ->timeout(10)
                ->get($url);

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data[1]) && is_array($data[1])) {
                        foreach ($data[1] as $entry) {
                            if (!empty($entry['value']) && is_numeric($entry['value'])) {
                                $val = (float) $entry['value'];
                                $year = (int) $entry['date'];

                                CountryEconomicData::updateOrCreate(
                                    [
                                        'country_id'     => $country->id,
                                        'indicator_type' => $typeKey,
                                        'indicator_year' => $year,
                                    ],
                                    [
                                        'indicator_value' => $val,
                                        'source'          => 'world_bank_open_api',
                                        'raw_payload'     => $entry,
                                        'last_synced_at'  => now(),
                                    ]
                                );
                                
                                if ($typeKey === 'gdp_per_capita' && $latestGdpCapita === null) {
                                    $latestGdpCapita = $val;
                                }

                                $syncedAny = true;
                                break; // Take most recent non-null year
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Open Source GDP API sync notice for {$country->name} ({$country->iso2} / {$typeKey}): " . $e->getMessage());
            }
        }

        // Re-calculate / assign economic category if new GDP data arrived
        if ($syncedAny) {
            $this->resolveCategory($country, $latestGdpCapita);
        }

        // Clear country cache
        Cache::forget("country_metrics_{$country->iso2}");

        return $syncedAny;
    }

    /**
     * Backward-compatible alias for syncCountryFromOpenApi.
     */
    public function syncCountryFromWorldBank(Country $country): bool
    {
        return $this->syncCountryFromOpenApi($country);
    }

    /**
     * Single country sync wrapper.
     */
    public function syncCountry(Country $country): bool
    {
        return $this->syncCountryFromOpenApi($country);
    }

    /**
     * Batch synchronize countries using Open Source API.
     */
    public function syncAllCountries(int $limit = 50): int
    {
        $countries = Country::where('is_active', true)->limit($limit)->get();
        $count = 0;

        foreach ($countries as $country) {
            if ($this->syncCountryFromOpenApi($country)) {
                $count++;
            }
            // Polite delay for open-source public API endpoint
            usleep(150000); // 150ms
        }

        return $count;
    }

    /**
     * Clear all cached economic data.
     */
    public function clearCache(?string $iso2 = null): void
    {
        if ($iso2) {
            Cache::forget("country_metrics_" . strtoupper($iso2));
        } else {
            foreach (Country::pluck('iso2') as $code) {
                Cache::forget("country_metrics_" . strtoupper($code));
            }
        }
    }
}
