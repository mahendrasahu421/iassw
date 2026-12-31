<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class BoardMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            // ================= EXECUTIVE OFFICERS =================
            [
                'sort' => 1,
                'data' => [
                    'name'        => 'Prof. Antoinette Lombard',
                    'photo'       => 'president.svg',
                    'role'        => 'President (2024–2028)',
                    'affiliation' => 'University of Pretoria, South Africa',
                    'bio'         => 'Prof. Antoinette Lombard serves as President of IASSW (2024–2028), providing global executive leadership, championing decolonial social work education, and directing international partnerships across all regions.',
                    'section'     => 'Executive Officers',
                ],
            ],
            [
                'sort' => 2,
                'data' => [
                    'name'        => 'Prof. Golam M. Mathbor',
                    'photo'       => 'president-1.svg',
                    'role'        => 'Vice-President (2024–2028)',
                    'affiliation' => 'Monmouth University, USA',
                    'bio'         => 'Prof. Golam M. Mathbor coordinates international educational exchanges, disaster risk reduction networks, and collaborative academic initiatives across North America and global partner schools.',
                    'section'     => 'Executive Officers',
                ],
            ],
            [
                'sort' => 3,
                'data' => [
                    'name'        => 'Dr. Janestic Mwende-Twikirize',
                    'photo'       => 'president-2.svg',
                    'role'        => 'Secretary (2024–2028)',
                    'affiliation' => 'Makerere University, Uganda',
                    'bio'         => 'Dr. Janestic Mwende-Twikirize oversees organizational governance, constitutional adherence, executive records, statutory reporting, and General Assembly coordination across the federation.',
                    'section'     => 'Executive Officers',
                ],
            ],
            [
                'sort' => 4,
                'data' => [
                    'name'        => 'Prof. Azlinda Azman',
                    'photo'       => 'president-3.svg',
                    'role'        => 'Treasurer (2024–2028)',
                    'affiliation' => 'Universiti Sains Malaysia, Malaysia',
                    'bio'         => 'Prof. Azlinda Azman directs association financial stewardship, membership accounts, international research grants, and statutory audit compliance for IASSW.',
                    'section'     => 'Executive Officers',
                ],
            ],
            [
                'sort' => 5,
                'data' => [
                    'name'        => 'Prof. Annamaria Campanini',
                    'photo'       => 'president-1.svg',
                    'role'        => 'Immediate Past President',
                    'affiliation' => 'University of Milano-Bicocca, Italy',
                    'bio'         => 'Prof. Annamaria Campanini advises executive leadership on global social work education standards, digital learning transformation, and United Nations consultations.',
                    'section'     => 'Executive Officers',
                ],
            ],

            // ================= REGIONAL REPRESENTATIVES =================
            [
                'sort' => 6,
                'data' => [
                    'name'        => 'Kgomotso Jongman',
                    'photo'       => 'president-2.svg',
                    'role'        => 'Vice-President, Africa (ASSWA)',
                    'affiliation' => 'Association for the Schools of Social Work in Africa (ASSWA)',
                    'bio'         => 'Kgomotso Jongman advances pan-African curriculum standards, indigenous knowledge systems, and south-south academic networks across African member institutions.',
                    'section'     => 'Regional Representatives',
                ],
            ],
            [
                'sort' => 7,
                'data' => [
                    'name'        => 'Dr. David Rose',
                    'photo'       => 'regions/dr-david-rose.png',
                    'role'        => 'Vice-President, Asia-Pacific (APASWE)',
                    'affiliation' => 'Asian and Pacific Association for Social Work Education (APASWE)',
                    'bio'         => 'Dr. David Rose leads regional cooperation across the Asian and Pacific Association for Social Work Education, advancing social justice standards and supporting academic leadership.',
                    'section'     => 'Regional Representatives',
                ],
            ],
            [
                'sort' => 8,
                'data' => [
                    'name'        => 'EASSW President',
                    'photo'       => 'president-3.svg',
                    'role'        => 'Vice-President, Europe (EASSW)',
                    'affiliation' => 'European Association of Schools of Social Work (EASSW)',
                    'bio'         => 'Represents European member schools on the IASSW Board, guiding European qualification frameworks, academic exchange, and joint research symposiums.',
                    'section'     => 'Regional Representatives',
                ],
            ],
            [
                'sort' => 9,
                'data' => [
                    'name'        => 'Prof. Carmita Alvarez Santana',
                    'photo'       => 'president-2.svg',
                    'role'        => 'Vice-President, Latin America (ALAEITS)',
                    'affiliation' => 'Universidad Técnica de Manabí, Ecuador',
                    'bio'         => 'Prof. Carmita Alvarez Santana strengthens critical social pedagogy, human rights protection, and regional academic collaboration across Latin America and the Caribbean.',
                    'section'     => 'Regional Representatives',
                ],
            ],
            [
                'sort' => 10,
                'data' => [
                    'name'        => 'NACASSW President',
                    'photo'       => 'president-1.svg',
                    'role'        => 'Vice-President, North America & Caribbean (NACASSW)',
                    'affiliation' => 'North American and Caribbean Association of Schools of Social Work (NACASSW)',
                    'bio'         => 'Promotes institutional accreditation alignment, antiracist pedagogy, and scholarly exchange across the USA, Canada, and the Caribbean.',
                    'section'     => 'Regional Representatives',
                ],
            ],

            // ================= MEMBERS-AT-LARGE =================
            [
                'sort' => 11,
                'data' => [
                    'name'        => 'Dr. Alex Altshuler',
                    'photo'       => 'president-3.svg',
                    'role'        => 'Member-at-Large of the Board of Directors',
                    'affiliation' => 'University of Haifa, Israel',
                    'bio'         => 'Dr. Alex Altshuler serves as Member-at-Large on the IASSW Board, focusing on resilience, sustainability, disaster risk reduction, and UN Sustainable Development Goals.',
                    'section'     => 'Members-at-Large',
                ],
            ],
            [
                'sort' => 12,
                'data' => [
                    'name'        => 'Prof. P.K. Shajahan',
                    'photo'       => 'president-1.svg',
                    'role'        => 'Member-at-Large & Former Treasurer',
                    'affiliation' => 'Tata Institute of Social Sciences (TISS), India',
                    'bio'         => 'Prof. P.K. Shajahan contributes global leadership in capacity development, international research grant stewardship, and community-engaged social work education.',
                    'section'     => 'Members-at-Large',
                ],
            ],
        ];

        $existing = Content::where('type', 'board_member')->get();
        $byName = [];
        foreach ($existing as $row) {
            $n = strtolower(trim((string) ($row->data['name'] ?? '')));
            if ($n !== '') {
                $byName[$n] = $row;
            }
        }

        foreach ($members as $item) {
            $nameKey = strtolower(trim($item['data']['name']));
            if (isset($byName[$nameKey])) {
                $byName[$nameKey]->update([
                    'data'      => $item['data'],
                    'sort'      => $item['sort'],
                    'published' => true,
                ]);
            } else {
                Content::create([
                    'type'         => 'board_member',
                    'data'         => $item['data'],
                    'sort'         => $item['sort'],
                    'published'    => true,
                    'published_at' => now(),
                    'source'       => 'seeder',
                ]);
            }
        }
    }
}
