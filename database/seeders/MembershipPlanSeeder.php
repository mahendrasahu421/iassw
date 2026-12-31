<?php

namespace Database\Seeders;

use App\Models\EconomicCategory;
use App\Models\MembershipCategoryPrice;
use App\Models\MembershipPlan;
use App\Models\MembershipPlanFeature;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    /**
     * Seed initial membership plans with category pricing and features.
     */
    public function run(): void
    {
        $catA = EconomicCategory::where('code', 'CAT_A')->first();
        $catB = EconomicCategory::where('code', 'CAT_B')->first();
        $catC = EconomicCategory::where('code', 'CAT_C')->first();
        $catD = EconomicCategory::where('code', 'CAT_D')->first();

        $plans = [
            [
                'slug'              => 'school-membership',
                'name'              => 'School / Institutional Membership',
                'tag'               => 'Institutional',
                'description'       => 'For accredited universities, tertiary schools, departments, and colleges delivering professional social work qualifications (diplomas, bachelors, masters, or doctorates).',
                'icon'              => 'fa fa-university',
                'image'             => 'school-membership.png',
                'color'             => '#0c4c81',
                'billing_frequency' => 'annual',
                'duration_days'     => 365,
                'base_currency'     => 'USD',
                'base_price'        => 345.00,
                'registration_fee'  => 0.00,
                'is_free'           => false,
                'is_featured'       => true,
                'is_active'         => true,
                'sort_order'        => 1,
                'voting_rights'     => '1 Institutional General Assembly Delegate Vote',
                'rules_text'        => 'Requires departmental accreditation verification and 1 primary faculty contact.',
                'features'          => [
                    'Official Institutional Membership Certificate & Global Accreditation Recognition',
                    'Institutional Voting Rights in IASSW General Assemblies and Executive Board Elections',
                    'Eligibility to apply for IASSW Small Grants & International Project Funds (up to $10,000 USD)',
                    'Discounted World Conference (SWESD) and regional congress registration for affiliated faculty',
                    'Listing in the official IASSW International Directory of Social Work Schools',
                    'Participation in global curriculum standards consultations and UN advocacy bodies',
                ],
                'prices' => [
                    'CAT_A' => 345.00,
                    'CAT_B' => 115.00,
                    'CAT_C' => 60.00,
                    'CAT_D' => 30.00,
                ],
            ],
            [
                'slug'              => 'individual-membership',
                'name'              => 'Individual Annual Membership',
                'tag'               => 'Educator / Practitioner',
                'description'       => 'For individual social work educators, researchers, deans, academic field instructors, and allied professionals engaged in tertiary social work education worldwide.',
                'icon'              => 'fa fa-user-graduate',
                'image'             => 'individual-membership.png',
                'color'             => '#0284c7',
                'billing_frequency' => 'annual',
                'duration_days'     => 365,
                'base_currency'     => 'USD',
                'base_price'        => 50.00,
                'registration_fee'  => 0.00,
                'is_free'           => false,
                'is_featured'       => true,
                'is_active'         => true,
                'sort_order'        => 2,
                'voting_rights'     => '1 Individual Voting Ballot in All Assemblies & Elections',
                'rules_text'        => 'Open to active educators, researchers, and professional social workers. Renews annually.',
                'features'          => [
                    'Annual voting rights in all general assemblies, resolutions and board elections',
                    'Exclusive access to IASSW digital library, member directory, and archival webinars',
                    'Participation in 10 International Special Interest Groups (SIGs)',
                    'Eligibility for prestigious IASSW honours and international academic awards',
                    'Significant discount on IASSW world congress and regional conference tickets',
                ],
                'prices' => [
                    'CAT_A' => 50.00,
                    'CAT_B' => 35.00,
                    'CAT_C' => 20.00,
                    'CAT_D' => 10.00,
                ],
            ],
            [
                'slug'              => 'life-membership',
                'name'              => 'Individual Life Membership',
                'tag'               => 'Lifetime Fellowship',
                'description'       => 'For distinguished educators and scholars seeking enduring lifetime involvement, sustained governance eligibility, and lifelong access to all publications with zero future annual dues.',
                'icon'              => 'fa fa-gem',
                'image'             => 'life-membership.png',
                'color'             => '#8b5cf6',
                'billing_frequency' => 'lifetime',
                'duration_days'     => 0, // Lifetime
                'base_currency'     => 'USD',
                'base_price'        => 1000.00,
                'registration_fee'  => 0.00,
                'is_free'           => false,
                'is_featured'       => false,
                'is_active'         => true,
                'sort_order'        => 3,
                'voting_rights'     => 'Permanent Lifetime Voting Ballot',
                'rules_text'        => 'One-time investment. Non-transferable. Valid for the lifetime of the member.',
                'features'          => [
                    'Permanent Lifetime Membership with zero future annual dues or renewal fees',
                    'Permanent voting ballot in all general assemblies and leadership elections',
                    'Special listing in the IASSW Honor Roll of Life Members',
                    'Lifetime access to all scholarly publications, resources, and conferences discounts',
                    'Distinctive Life Member Certificate of Honor',
                ],
                'prices' => [
                    'CAT_A' => 1000.00,
                    'CAT_B' => 500.00,
                    'CAT_C' => 250.00,
                    'CAT_D' => 125.00,
                ],
            ],
            [
                'slug'              => 'affiliate-membership',
                'name'              => 'Affiliate Organization Membership',
                'tag'               => 'Organization / NGO',
                'description'       => 'For non-governmental organisations, social development institutes, field practicum agencies, and foundations sharing IASSW’s commitment to social development.',
                'icon'              => 'fa fa-hands-helping',
                'image'             => 'affiliate-membership.png',
                'color'             => '#059669',
                'billing_frequency' => 'annual',
                'duration_days'     => 365,
                'base_currency'     => 'USD',
                'base_price'        => 345.00,
                'registration_fee'  => 0.00,
                'is_free'           => false,
                'is_featured'       => false,
                'is_active'         => true,
                'sort_order'        => 4,
                'voting_rights'     => 'Consultative / Non-voting Status',
                'rules_text'        => 'For civil society organizations, research institutes, and professional bodies.',
                'features'          => [
                    'Official recognition as an IASSW Global Partner & Affiliate Body',
                    'Co-sponsorship of regional events, webinars, and educational seminars',
                    'Joint advocacy collaborations at the United Nations (ECOSOC & UNGSW)',
                    'Member rates for organizational representatives at conferences',
                ],
                'prices' => [
                    'CAT_A' => 345.00,
                    'CAT_B' => 115.00,
                    'CAT_C' => 60.00,
                    'CAT_D' => 30.00,
                ],
            ],
            [
                'slug'              => 'student-membership',
                'name'              => 'Student Membership',
                'tag'               => 'Emerging Scholar',
                'description'       => 'For undergraduate, graduate, and doctoral students currently enrolled in verified degree-granting social work education programmes worldwide.',
                'icon'              => 'fa fa-graduation-cap',
                'image'             => 'student-membership.png',
                'color'             => '#d97706',
                'billing_frequency' => 'annual',
                'duration_days'     => 365,
                'base_currency'     => 'USD',
                'base_price'        => 20.00,
                'registration_fee'  => 0.00,
                'is_free'           => false,
                'is_featured'       => false,
                'is_active'         => true,
                'sort_order'        => 5,
                'voting_rights'     => 'Student Affiliate Access (Non-voting)',
                'rules_text'        => 'Proof of current enrollment or student ID required during application.',
                'features'          => [
                    'Specially discounted international student rate',
                    'Access to international student networks, research webinars, and seminars',
                    'Discounted student pass to IASSW World Conferences and Student Congress',
                    'Full access to the IASSW electronic library and journal archives',
                ],
                'prices' => [
                    'CAT_A' => 20.00,
                    'CAT_B' => 20.00,
                    'CAT_C' => 20.00,
                    'CAT_D' => 10.00,
                ],
            ],
        ];

        foreach ($plans as $pData) {
            $features = $pData['features'] ?? [];
            $prices = $pData['prices'] ?? [];
            unset($pData['features'], $pData['prices']);

            $plan = MembershipPlan::updateOrCreate(['slug' => $pData['slug']], $pData);

            // Re-seed features
            $plan->features()->delete();
            foreach ($features as $idx => $featTitle) {
                MembershipPlanFeature::create([
                    'membership_plan_id' => $plan->id,
                    'title'              => $featTitle,
                    'sort_order'         => $idx + 1,
                ]);
            }

            // Seed Category Prices
            foreach ($prices as $catCode => $priceVal) {
                $catModel = match ($catCode) {
                    'CAT_A' => $catA,
                    'CAT_B' => $catB,
                    'CAT_C' => $catC,
                    'CAT_D' => $catD,
                    default => null,
                };

                if ($catModel) {
                    MembershipCategoryPrice::updateOrCreate(
                        [
                            'membership_plan_id'   => $plan->id,
                            'economic_category_id' => $catModel->id,
                        ],
                        [
                            'price'            => $priceVal,
                            'registration_fee' => 0.00,
                        ]
                    );
                }
            }
        }
    }
}
