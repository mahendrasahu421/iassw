<?php

namespace Database\Seeders;

use App\Models\EconomicCategory;
use Illuminate\Database\Seeder;

class EconomicCategorySeeder extends Seeder
{
    /**
     * Seed the 4 official economic classifications.
     */
    public function run(): void
    {
        $categories = [
            [
                'code'             => 'CAT_A',
                'name'             => 'Category A – High Income',
                'description'      => 'Economies with gross domestic product (GDP) per capita exceeding $13,845 USD based on World Bank analytical classification.',
                'min_gdp'          => 13845.00,
                'max_gdp'          => null,
                'indicator'        => 'gdp_per_capita',
                'price_multiplier' => 1.00,
                'badge_color'      => '#0284c7', // Primary Sky Blue
                'badge_bg'         => '#e0f2fe',
                'is_active'        => true,
                'sort_order'       => 1,
            ],
            [
                'code'             => 'CAT_B',
                'name'             => 'Category B – Upper Middle Income',
                'description'      => 'Economies with GDP per capita between $4,466 and $13,845 USD.',
                'min_gdp'          => 4466.00,
                'max_gdp'          => 13845.00,
                'indicator'        => 'gdp_per_capita',
                'price_multiplier' => 0.70, // 30% reduction
                'badge_color'      => '#d97706', // Amber
                'badge_bg'         => '#fef3c7',
                'is_active'        => true,
                'sort_order'       => 2,
            ],
            [
                'code'             => 'CAT_C',
                'name'             => 'Category C – Lower Middle Income',
                'description'      => 'Economies with GDP per capita between $1,146 and $4,465 USD.',
                'min_gdp'          => 1146.00,
                'max_gdp'          => 4465.00,
                'indicator'        => 'gdp_per_capita',
                'price_multiplier' => 0.45, // 55% reduction
                'badge_color'      => '#16a34a', // Emerald Green
                'badge_bg'         => '#dcfce7',
                'is_active'        => true,
                'sort_order'       => 3,
            ],
            [
                'code'             => 'CAT_D',
                'name'             => 'Category D – Low Income',
                'description'      => 'Economies with GDP per capita under $1,146 USD.',
                'min_gdp'          => 0.00,
                'max_gdp'          => 1145.00,
                'indicator'        => 'gdp_per_capita',
                'price_multiplier' => 0.25, // 75% reduction
                'badge_color'      => '#dc2626', // Red / Rose
                'badge_bg'         => '#fee2e2',
                'is_active'        => true,
                'sort_order'       => 4,
            ],
        ];

        foreach ($categories as $cat) {
            EconomicCategory::updateOrCreate(['code' => $cat['code']], $cat);
        }
    }
}
