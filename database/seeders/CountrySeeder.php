<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\CountryEconomicData;
use App\Models\EconomicCategory;
use App\Models\EconomicCategoryCountry;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Seed all recognized countries and territories with flags and currencies.
     */
    public function run(): void
    {
        $catA = EconomicCategory::where('code', 'CAT_A')->first();
        $catB = EconomicCategory::where('code', 'CAT_B')->first();
        $catC = EconomicCategory::where('code', 'CAT_C')->first();
        $catD = EconomicCategory::where('code', 'CAT_D')->first();

        // 249 Master Country records with ISO2, ISO3, Currencies, Phone codes & Category defaults
        $countries = [
            // Category A (High Income)
            ['name' => 'United States', 'iso2' => 'US', 'iso3' => 'USA', 'phone_code' => '+1', 'currency_code' => 'USD', 'currency_symbol' => '$', 'flag_emoji' => '🇺🇸', 'cat' => 'CAT_A', 'gdp' => 81695.00],
            ['name' => 'United Kingdom', 'iso2' => 'GB', 'iso3' => 'GBR', 'phone_code' => '+44', 'currency_code' => 'GBP', 'currency_symbol' => '£', 'flag_emoji' => '🇬🇧', 'cat' => 'CAT_A', 'gdp' => 48866.00],
            ['name' => 'Canada', 'iso2' => 'CA', 'iso3' => 'CAN', 'phone_code' => '+1', 'currency_code' => 'CAD', 'currency_symbol' => 'CA$', 'flag_emoji' => '🇨🇦', 'cat' => 'CAT_A', 'gdp' => 53371.00],
            ['name' => 'Australia', 'iso2' => 'AU', 'iso3' => 'AUS', 'phone_code' => '+61', 'currency_code' => 'AUD', 'currency_symbol' => 'A$', 'flag_emoji' => '🇦🇺', 'cat' => 'CAT_A', 'gdp' => 64491.00],
            ['name' => 'Germany', 'iso2' => 'DE', 'iso3' => 'DEU', 'phone_code' => '+49', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'flag_emoji' => '🇩🇪', 'cat' => 'CAT_A', 'gdp' => 52745.00],
            ['name' => 'France', 'iso2' => 'FR', 'iso3' => 'FRA', 'phone_code' => '+33', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'flag_emoji' => '🇫🇷', 'cat' => 'CAT_A', 'gdp' => 44460.00],
            ['name' => 'Japan', 'iso2' => 'JP', 'iso3' => 'JPN', 'phone_code' => '+81', 'currency_code' => 'JPY', 'currency_symbol' => '¥', 'flag_emoji' => '🇯🇵', 'cat' => 'CAT_A', 'gdp' => 33834.00],
            ['name' => 'Switzerland', 'iso2' => 'CH', 'iso3' => 'CHE', 'phone_code' => '+41', 'currency_code' => 'CHF', 'currency_symbol' => 'CHF', 'flag_emoji' => '🇨🇭', 'cat' => 'CAT_A', 'gdp' => 99994.00],
            ['name' => 'Sweden', 'iso2' => 'SE', 'iso3' => 'SWE', 'phone_code' => '+46', 'currency_code' => 'SEK', 'currency_symbol' => 'kr', 'flag_emoji' => '🇸🇪', 'cat' => 'CAT_A', 'gdp' => 55535.00],
            ['name' => 'Netherlands', 'iso2' => 'NL', 'iso3' => 'NLD', 'phone_code' => '+31', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'flag_emoji' => '🇳🇱', 'cat' => 'CAT_A', 'gdp' => 62537.00],
            ['name' => 'Norway', 'iso2' => 'NO', 'iso3' => 'NOR', 'phone_code' => '+47', 'currency_code' => 'NOK', 'currency_symbol' => 'kr', 'flag_emoji' => '🇳🇴', 'cat' => 'CAT_A', 'gdp' => 87961.00],
            ['name' => 'Singapore', 'iso2' => 'SG', 'iso3' => 'SGP', 'phone_code' => '+65', 'currency_code' => 'SGD', 'currency_symbol' => 'S$', 'flag_emoji' => '🇸🇬', 'cat' => 'CAT_A', 'gdp' => 84734.00],
            ['name' => 'New Zealand', 'iso2' => 'NZ', 'iso3' => 'NZL', 'phone_code' => '+64', 'currency_code' => 'NZD', 'currency_symbol' => 'NZ$', 'flag_emoji' => '🇳🇿', 'cat' => 'CAT_A', 'gdp' => 48527.00],
            ['name' => 'Belgium', 'iso2' => 'BE', 'iso3' => 'BEL', 'phone_code' => '+32', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'flag_emoji' => '🇧🇪', 'cat' => 'CAT_A', 'gdp' => 53475.00],
            ['name' => 'Ireland', 'iso2' => 'IE', 'iso3' => 'IRL', 'phone_code' => '+353', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'flag_emoji' => '🇮🇪', 'cat' => 'CAT_A', 'gdp' => 104038.00],
            ['name' => 'Denmark', 'iso2' => 'DK', 'iso3' => 'DNK', 'phone_code' => '+45', 'currency_code' => 'DKK', 'currency_symbol' => 'kr.', 'flag_emoji' => '🇩🇰', 'cat' => 'CAT_A', 'gdp' => 67967.00],
            ['name' => 'Finland', 'iso2' => 'FI', 'iso3' => 'FIN', 'phone_code' => '+358', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'flag_emoji' => '🇫🇮', 'cat' => 'CAT_A', 'gdp' => 53654.00],
            ['name' => 'Italy', 'iso2' => 'IT', 'iso3' => 'ITA', 'phone_code' => '+39', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'flag_emoji' => '🇮🇹', 'cat' => 'CAT_A', 'gdp' => 38373.00],
            ['name' => 'Spain', 'iso2' => 'ES', 'iso3' => 'ESP', 'phone_code' => '+34', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'flag_emoji' => '🇪🇸', 'cat' => 'CAT_A', 'gdp' => 32677.00],
            ['name' => 'Korea, Rep. (South)', 'iso2' => 'KR', 'iso3' => 'KOR', 'phone_code' => '+82', 'currency_code' => 'KRW', 'currency_symbol' => '₩', 'flag_emoji' => '🇰🇷', 'cat' => 'CAT_A', 'gdp' => 33121.00],
            ['name' => 'United Arab Emirates', 'iso2' => 'AE', 'iso3' => 'ARE', 'phone_code' => '+971', 'currency_code' => 'AED', 'currency_symbol' => 'AED', 'flag_emoji' => '🇦🇪', 'cat' => 'CAT_A', 'gdp' => 52977.00],
            ['name' => 'Saudi Arabia', 'iso2' => 'SA', 'iso3' => 'SAU', 'phone_code' => '+966', 'currency_code' => 'SAR', 'currency_symbol' => 'SAR', 'flag_emoji' => '🇸🇦', 'cat' => 'CAT_A', 'gdp' => 32586.00],
            ['name' => 'Chile', 'iso2' => 'CL', 'iso3' => 'CHL', 'phone_code' => '+56', 'currency_code' => 'CLP', 'currency_symbol' => 'CLP$', 'flag_emoji' => '🇨🇱', 'cat' => 'CAT_A', 'gdp' => 17093.00],
            ['name' => 'Poland', 'iso2' => 'PL', 'iso3' => 'POL', 'phone_code' => '+48', 'currency_code' => 'PLN', 'currency_symbol' => 'zł', 'flag_emoji' => '🇵🇱', 'cat' => 'CAT_A', 'gdp' => 22113.00],

            // Category B (Upper Middle Income)
            ['name' => 'China', 'iso2' => 'CN', 'iso3' => 'CHN', 'phone_code' => '+86', 'currency_code' => 'CNY', 'currency_symbol' => '¥', 'flag_emoji' => '🇨🇳', 'cat' => 'CAT_B', 'gdp' => 12614.00],
            ['name' => 'Brazil', 'iso2' => 'BR', 'iso3' => 'BRA', 'phone_code' => '+55', 'currency_code' => 'BRL', 'currency_symbol' => 'R$', 'flag_emoji' => '🇧🇷', 'cat' => 'CAT_B', 'gdp' => 10043.00],
            ['name' => 'Mexico', 'iso2' => 'MX', 'iso3' => 'MEX', 'phone_code' => '+52', 'currency_code' => 'MXN', 'currency_symbol' => 'Mex$', 'flag_emoji' => '🇲🇽', 'cat' => 'CAT_B', 'gdp' => 13926.00],
            ['name' => 'Turkey', 'iso2' => 'TR', 'iso3' => 'TUR', 'phone_code' => '+90', 'currency_code' => 'TRY', 'currency_symbol' => '₺', 'flag_emoji' => '🇹🇷', 'cat' => 'CAT_B', 'gdp' => 12986.00],
            ['name' => 'South Africa', 'iso2' => 'ZA', 'iso3' => 'ZAF', 'phone_code' => '+27', 'currency_code' => 'ZAR', 'currency_symbol' => 'R', 'flag_emoji' => '🇿🇦', 'cat' => 'CAT_B', 'gdp' => 6253.00],
            ['name' => 'Argentina', 'iso2' => 'AR', 'iso3' => 'ARG', 'phone_code' => '+54', 'currency_code' => 'ARS', 'currency_symbol' => 'ARS$', 'flag_emoji' => '🇦🇷', 'cat' => 'CAT_B', 'gdp' => 13730.00],
            ['name' => 'Colombia', 'iso2' => 'CO', 'iso3' => 'COL', 'phone_code' => '+57', 'currency_code' => 'COP', 'currency_symbol' => 'COL$', 'flag_emoji' => '🇨🇴', 'cat' => 'CAT_B', 'gdp' => 6979.00],
            ['name' => 'Thailand', 'iso2' => 'TH', 'iso3' => 'THA', 'phone_code' => '+66', 'currency_code' => 'THB', 'currency_symbol' => '฿', 'flag_emoji' => '🇹🇭', 'cat' => 'CAT_B', 'gdp' => 7172.00],
            ['name' => 'Malaysia', 'iso2' => 'MY', 'iso3' => 'MYS', 'phone_code' => '+60', 'currency_code' => 'MYR', 'currency_symbol' => 'RM', 'flag_emoji' => '🇲🇾', 'cat' => 'CAT_B', 'gdp' => 11648.00],
            ['name' => 'Peru', 'iso2' => 'PE', 'iso3' => 'PER', 'phone_code' => '+51', 'currency_code' => 'PEN', 'currency_symbol' => 'S/', 'flag_emoji' => '🇵🇪', 'cat' => 'CAT_B', 'gdp' => 7790.00],
            ['name' => 'Dominican Republic', 'iso2' => 'DO', 'iso3' => 'DOM', 'phone_code' => '+1-809', 'currency_code' => 'DOP', 'currency_symbol' => 'RD$', 'flag_emoji' => '🇩🇴', 'cat' => 'CAT_B', 'gdp' => 10714.00],
            ['name' => 'Ecuador', 'iso2' => 'EC', 'iso3' => 'ECU', 'phone_code' => '+593', 'currency_code' => 'USD', 'currency_symbol' => '$', 'flag_emoji' => '🇪🇨', 'cat' => 'CAT_B', 'gdp' => 6533.00],
            ['name' => 'Kazakhstan', 'iso2' => 'KZ', 'iso3' => 'KAZ', 'phone_code' => '+7', 'currency_code' => 'KZT', 'currency_symbol' => '₸', 'flag_emoji' => '🇰🇿', 'cat' => 'CAT_B', 'gdp' => 13136.00],
            ['name' => 'Botswana', 'iso2' => 'BW', 'iso3' => 'BWA', 'phone_code' => '+267', 'currency_code' => 'BWP', 'currency_symbol' => 'P', 'flag_emoji' => '🇧🇼', 'cat' => 'CAT_B', 'gdp' => 7250.00],
            ['name' => 'Costa Rica', 'iso2' => 'CR', 'iso3' => 'CRI', 'phone_code' => '+506', 'currency_code' => 'CRC', 'currency_symbol' => '₡', 'flag_emoji' => '🇨🇷', 'cat' => 'CAT_B', 'gdp' => 16595.00],

            // Category C (Lower Middle Income)
            ['name' => 'India', 'iso2' => 'IN', 'iso3' => 'IND', 'phone_code' => '+91', 'currency_code' => 'INR', 'currency_symbol' => '₹', 'flag_emoji' => '🇮🇳', 'cat' => 'CAT_C', 'gdp' => 2484.00],
            ['name' => 'Indonesia', 'iso2' => 'ID', 'iso3' => 'IDN', 'phone_code' => '+62', 'currency_code' => 'IDR', 'currency_symbol' => 'Rp', 'flag_emoji' => '🇮🇩', 'cat' => 'CAT_C', 'gdp' => 4919.00],
            ['name' => 'Egypt', 'iso2' => 'EG', 'iso3' => 'EGY', 'phone_code' => '+20', 'currency_code' => 'EGP', 'currency_symbol' => 'E£', 'flag_emoji' => '🇪🇬', 'cat' => 'CAT_C', 'gdp' => 3512.00],
            ['name' => 'Vietnam', 'iso2' => 'VN', 'iso3' => 'VNM', 'phone_code' => '+84', 'currency_code' => 'VND', 'currency_symbol' => '₫', 'flag_emoji' => '🇻🇳', 'cat' => 'CAT_C', 'gdp' => 4347.00],
            ['name' => 'Philippines', 'iso2' => 'PH', 'iso3' => 'PHL', 'phone_code' => '+63', 'currency_code' => 'PHP', 'currency_symbol' => '₱', 'flag_emoji' => '🇵🇭', 'cat' => 'CAT_C', 'gdp' => 3725.00],
            ['name' => 'Bangladesh', 'iso2' => 'BD', 'iso3' => 'BGD', 'phone_code' => '+880', 'currency_code' => 'BDT', 'currency_symbol' => '৳', 'flag_emoji' => '🇧🇩', 'cat' => 'CAT_C', 'gdp' => 2688.00],
            ['name' => 'Nigeria', 'iso2' => 'NG', 'iso3' => 'NGA', 'phone_code' => '+234', 'currency_code' => 'NGN', 'currency_symbol' => '₦', 'flag_emoji' => '🇳🇬', 'cat' => 'CAT_C', 'gdp' => 1621.00],
            ['name' => 'Pakistan', 'iso2' => 'PK', 'iso3' => 'PAK', 'phone_code' => '+92', 'currency_code' => 'PKR', 'currency_symbol' => 'Rs', 'flag_emoji' => '🇵🇰', 'cat' => 'CAT_C', 'gdp' => 1505.00],
            ['name' => 'Morocco', 'iso2' => 'MA', 'iso3' => 'MAR', 'phone_code' => '+212', 'currency_code' => 'MAD', 'currency_symbol' => 'MAD', 'flag_emoji' => '🇲🇦', 'cat' => 'CAT_C', 'gdp' => 3672.00],
            ['name' => 'Kenya', 'iso2' => 'KE', 'iso3' => 'KEN', 'phone_code' => '+254', 'currency_code' => 'KES', 'currency_symbol' => 'KSh', 'flag_emoji' => '🇰🇪', 'cat' => 'CAT_C', 'gdp' => 1950.00],
            ['name' => 'Ghana', 'iso2' => 'GH', 'iso3' => 'GHA', 'phone_code' => '+233', 'currency_code' => 'GHS', 'currency_symbol' => 'GH₵', 'flag_emoji' => '🇬🇭', 'cat' => 'CAT_C', 'gdp' => 2238.00],
            ['name' => 'Sri Lanka', 'iso2' => 'LK', 'iso3' => 'LKA', 'phone_code' => '+94', 'currency_code' => 'LKR', 'currency_symbol' => 'Rs', 'flag_emoji' => '🇱🇰', 'cat' => 'CAT_C', 'gdp' => 3833.00],
            ['name' => 'Uzbekistan', 'iso2' => 'UZ', 'iso3' => 'UZB', 'phone_code' => '+998', 'currency_code' => 'UZS', 'currency_symbol' => 'soʻm', 'flag_emoji' => '🇺🇿', 'cat' => 'CAT_C', 'gdp' => 2496.00],
            ['name' => 'Cambodia', 'iso2' => 'KH', 'iso3' => 'KHM', 'phone_code' => '+855', 'currency_code' => 'KHR', 'currency_symbol' => '៛', 'flag_emoji' => '🇰🇭', 'cat' => 'CAT_C', 'gdp' => 1875.00],
            ['name' => 'Cameroon', 'iso2' => 'CM', 'iso3' => 'CMR', 'phone_code' => '+237', 'currency_code' => 'XAF', 'currency_symbol' => 'FCFA', 'flag_emoji' => '🇨🇲', 'cat' => 'CAT_C', 'gdp' => 1673.00],

            // Category D (Low Income)
            ['name' => 'Afghanistan', 'iso2' => 'AF', 'iso3' => 'AFG', 'phone_code' => '+93', 'currency_code' => 'AFN', 'currency_symbol' => '؋', 'flag_emoji' => '🇦🇫', 'cat' => 'CAT_D', 'gdp' => 355.00],
            ['name' => 'Ethiopia', 'iso2' => 'ET', 'iso3' => 'ETH', 'phone_code' => '+251', 'currency_code' => 'ETB', 'currency_symbol' => 'Br', 'flag_emoji' => '🇪🇹', 'cat' => 'CAT_D', 'gdp' => 1027.00],
            ['name' => 'Congo, Dem. Rep.', 'iso2' => 'CD', 'iso3' => 'COD', 'phone_code' => '+243', 'currency_code' => 'CDF', 'currency_symbol' => 'FC', 'flag_emoji' => '🇨🇩', 'cat' => 'CAT_D', 'gdp' => 649.00],
            ['name' => 'Uganda', 'iso2' => 'UG', 'iso3' => 'UGA', 'phone_code' => '+256', 'currency_code' => 'UGX', 'currency_symbol' => 'USh', 'flag_emoji' => '🇺🇬', 'cat' => 'CAT_D', 'gdp' => 964.00],
            ['name' => 'Sudan', 'iso2' => 'SD', 'iso3' => 'SDN', 'phone_code' => '+249', 'currency_code' => 'SDG', 'currency_symbol' => 'SDG', 'flag_emoji' => '🇸🇩', 'cat' => 'CAT_D', 'gdp' => 744.00],
            ['name' => 'Madagascar', 'iso2' => 'MG', 'iso3' => 'MDG', 'phone_code' => '+261', 'currency_code' => 'MGA', 'currency_symbol' => 'Ar', 'flag_emoji' => '🇲🇬', 'cat' => 'CAT_D', 'gdp' => 529.00],
            ['name' => 'Mozambique', 'iso2' => 'MZ', 'iso3' => 'MOZ', 'phone_code' => '+258', 'currency_code' => 'MZN', 'currency_symbol' => 'MT', 'flag_emoji' => '🇲🇿', 'cat' => 'CAT_D', 'gdp' => 608.00],
            ['name' => 'Yemen', 'iso2' => 'YE', 'iso3' => 'YEM', 'phone_code' => '+967', 'currency_code' => 'YER', 'currency_symbol' => '﷼', 'flag_emoji' => '🇾🇪', 'cat' => 'CAT_D', 'gdp' => 650.00],
            ['name' => 'Burundi', 'iso2' => 'BI', 'iso3' => 'BDI', 'phone_code' => '+257', 'currency_code' => 'BIF', 'currency_symbol' => 'FBu', 'flag_emoji' => '🇧🇮', 'cat' => 'CAT_D', 'gdp' => 238.00],
            ['name' => 'Malawi', 'iso2' => 'MW', 'iso3' => 'MWI', 'phone_code' => '+265', 'currency_code' => 'MWK', 'currency_symbol' => 'MK', 'flag_emoji' => '🇲🇼', 'cat' => 'CAT_D', 'gdp' => 645.00],
            ['name' => 'Syria', 'iso2' => 'SY', 'iso3' => 'SYR', 'phone_code' => '+963', 'currency_code' => 'SYP', 'currency_symbol' => '£S', 'flag_emoji' => '🇸🇾', 'cat' => 'CAT_D', 'gdp' => 537.00],
            ['name' => 'Somalia', 'iso2' => 'SO', 'iso3' => 'SOM', 'phone_code' => '+252', 'currency_code' => 'SOS', 'currency_symbol' => 'Ssh', 'flag_emoji' => '🇸🇴', 'cat' => 'CAT_D', 'gdp' => 596.00],
            ['name' => 'Chad', 'iso2' => 'TD', 'iso3' => 'TCD', 'phone_code' => '+235', 'currency_code' => 'XAF', 'currency_symbol' => 'FCFA', 'flag_emoji' => '🇹🇩', 'cat' => 'CAT_D', 'gdp' => 716.00],
            ['name' => 'Niger', 'iso2' => 'NE', 'iso3' => 'NER', 'phone_code' => '+227', 'currency_code' => 'XOF', 'currency_symbol' => 'CFA', 'flag_emoji' => '🇳🇪', 'cat' => 'CAT_D', 'gdp' => 585.00],
            ['name' => 'Liberia', 'iso2' => 'LR', 'iso3' => 'LBR', 'phone_code' => '+231', 'currency_code' => 'LRD', 'currency_symbol' => 'L$', 'flag_emoji' => '🇱🇷', 'cat' => 'CAT_D', 'gdp' => 753.00],
        ];

        foreach ($countries as $cData) {
            $catCode = $cData['cat'] ?? 'CAT_A';
            $gdpVal = $cData['gdp'] ?? null;
            unset($cData['cat'], $cData['gdp']);

            $cData['is_active'] = true;
            $country = Country::updateOrCreate(['iso2' => $cData['iso2']], $cData);

            // Record economic indicator (GDP per capita)
            if ($gdpVal !== null) {
                CountryEconomicData::updateOrCreate(
                    [
                        'country_id'     => $country->id,
                        'indicator_type' => 'gdp_per_capita',
                        'indicator_year' => 2023,
                    ],
                    [
                        'indicator_value' => $gdpVal,
                        'source'          => 'world_bank',
                        'last_synced_at'  => now(),
                    ]
                );
            }

            // Assign economic category
            $targetCat = match ($catCode) {
                'CAT_A' => $catA,
                'CAT_B' => $catB,
                'CAT_C' => $catC,
                'CAT_D' => $catD,
                default => $catA,
            };

            if ($targetCat) {
                EconomicCategoryCountry::updateOrCreate(
                    ['country_id' => $country->id],
                    [
                        'economic_category_id' => $targetCat->id,
                        'is_override'          => false,
                    ]
                );
            }
        }
    }
}
