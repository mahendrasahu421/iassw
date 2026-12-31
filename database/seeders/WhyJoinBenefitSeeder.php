<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ContentController;
use App\Models\Content;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class WhyJoinBenefitSeeder extends Seeder
{
    public function run(): void
    {
        // Seed page-level section settings (only if missing so admin edits are preserved)
        foreach (ContentController::whyJoinSettingsDefaults() as $key => $val) {
            if (Setting::get($key) === null) {
                Setting::set($key, $val, 'why_join');
            }
        }

        // Replace outdated placeholder benefit rows with the 9 official IASSW benefits
        Content::where('type', 'benefit')->delete();

        $benefits = [
            [
                'num'      => '1',
                'title'    => 'Connect Globally',
                'text'     => 'Join a worldwide network of social work educators, researchers, and leaders to exchange knowledge, build partnerships and advance social work education globally.',
                'bullets'  => '',
                'link'     => 'Worldwide Community',
                'link_url' => '/members',
                'icon'     => 'globe',
            ],
            [
                'num'      => '2',
                'title'    => 'Funding and Partnership Opportunities',
                'text'     => 'Apply for IASSW funding and participate in collaborative research projects and international exchanges.',
                'bullets'  => '',
                'link'     => 'Research & Projects',
                'link_url' => '/research-projects',
                'icon'     => 'funding',
            ],
            [
                'num'      => '3',
                'title'    => 'International Representation',
                'text'     => 'Participate, where eligible, in United Nations proceedings and advocacy delegations through IASSW’s ECOSOC consultative status. This creates an opportunity to connect your institution to international policy discussions on social justice, human rights, and sustainable development.',
                'bullets'  => '',
                'link'     => 'UN Consultative Status',
                'link_url' => '/about/representation',
                'icon'     => 'un',
            ],
            [
                'num'      => '4',
                'title'    => 'Special Interest Groups',
                'text'     => 'Connect with global expertise to advance research and advocacy, and help shape the future of social work education.',
                'bullets'  => '',
                'link'     => 'Explore SIGs',
                'link_url' => '/sigs',
                'icon'     => 'groups',
            ],
            [
                'num'      => '5',
                'title'    => 'Governance and Voice',
                'text'     => 'Participate in IASSW governance and leadership, and help shape the future of social work education, research and practice.',
                'bullets'  => '',
                'link'     => 'Governance & Leadership',
                'link_url' => '/about/governance',
                'icon'     => 'governance',
            ],
            [
                'num'      => '6',
                'title'    => 'Give Back to the Profession',
                'text'     => 'Share your knowledge, expertise, and experience. Contribute to global conversations on social work education and critical social issues, mentor and learn from colleagues, and help build the capacity of current and future generations of social work educators and professionals.',
                'bullets'  => '',
                'link'     => 'Contribute & Mentor',
                'link_url' => '/resources/contribute',
                'icon'     => 'heart',
            ],
            [
                'num'      => '7',
                'title'    => 'Honours and Excellence Awards',
                'text'     => 'Biennial awards recognise outstanding educators through the prestigious Katherine A. Kendall Award and the Eileen Younghusband Lecture Awards.',
                'bullets'  => '',
                'link'     => 'Honours & Awards',
                'link_url' => '/members/recognition',
                'icon'     => 'award',
            ],
            [
                'num'      => '8',
                'title'    => 'Discounts for Biennial World Conferences',
                'text'     => 'Members, including all staff of a member school, benefit from reduced registration fees for IASSW world conferences, making international participation more accessible to member institutions.',
                'bullets'  => '',
                'link'     => 'World Conferences',
                'link_url' => '/news-events/conferences',
                'icon'     => 'discount',
            ],
            [
                'num'      => '9',
                'title'    => 'Publications and Digital Access',
                'text'     => 'Members benefit from opportunities to contribute to publications, access international scholarship, and exchange knowledge globally through:',
                'bullets'  => implode("\n", [
                    "IASSW’s partnerships with leading academic journals and publishers, including its collaboration with SpringerBriefs, which provide opportunities to contribute in various editorial roles and as authors;",
                    "a free subscription to International Social Work, providing access to current international scholarship and research in social work; and",
                    "IASSW’s online magazine, Social Dialogue, which offers an inclusive platform for global knowledge exchange amongst educators, students, and researchers.",
                ]),
                'link'     => 'Journals & Publications',
                'link_url' => '/resources',
                'icon'     => 'book',
            ],
        ];

        foreach ($benefits as $index => $item) {
            Content::create([
                'type'         => 'benefit',
                'data'         => $item,
                'sort'         => $index + 1,
                'published'    => true,
                'published_at' => now(),
            ]);
        }
    }
}
