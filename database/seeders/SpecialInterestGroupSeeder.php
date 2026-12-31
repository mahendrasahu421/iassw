<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\NavigationItem;
use Illuminate\Database\Seeder;

class SpecialInterestGroupSeeder extends Seeder
{
    public function run(): void
    {
        $sigs = [
            [
                'sort' => 1,
                'data' => [
                    'title'        => 'Indigenous Knowledge Systems and Decolonial Social Work',
                    'full_title'   => 'IASSW Special Interest Group on Indigenous Knowledge Systems and Decolonial Social Work',
                    'slug'         => 'indigenous-knowledge',
                    'status'       => 'Active',
                    'text'         => 'Brings together people who work in, or have an interest in, Indigenous knowledge systems and the decolonisation of social work across regions.',
                    'purpose'      => '<p>The SIG brings together people who work in, or have an interest in, Indigenous knowledge systems and the decolonisation of social work. It values Indigenous leadership and participation and promotes dialogue and collaboration across regions while recognising that Indigenous knowledge systems are contextually grounded.</p>',
                    'activities'   => '<p>The SIG’s activities will include:</p><ul>'
                        . '<li>storytelling and artefact-sharing webinars for members and other interested participants;</li>'
                        . '<li>regular contributions to the IASSW website about the work of the SIG and related topics;</li>'
                        . '<li>joint research proposals and cross-country collaboration;</li>'
                        . '<li>gathering and disseminating evidence on Indigenous pedagogies and epistemologies;</li>'
                        . '<li>developing protocols for pedagogical decolonisation and indigenisation through Indigenous processes such as baliano and yarning;</li>'
                        . '<li>preparing evidence-informed briefs on policy, ethics and Indigenous and decolonising practice for IASSW, member schools and policymakers;</li>'
                        . '<li>encouraging the establishment of institutional groups, networks and working groups on decolonisation within member schools;</li>'
                        . '<li>creating opportunities for dialogue and exchange across diverse regional and cultural contexts; and</li>'
                        . '<li>supporting early-career members through mentoring, collaborative learning and intergenerational opportunities to contribute to the indigenisation and decolonisation of the profession.</li>'
                        . '</ul>',
                    'membership'   => '<p>The SIG is open to anyone interested in Indigenous knowledge systems and decolonial social work, across regions, career stages and disciplines. Indigenous people, First Nations people and people from colonised backgrounds are particularly encouraged to participate.</p>'
                        . '<p>IASSW membership is not required to join the SIG. However, non-members are invited to join IASSW to participate in decision-making and leadership. Participants may bring an interpreter or use translation applications where required.</p>',
                    'leadership'   => '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Convenor</div>'
                        . '<h4>Dr Rugare Mugumbate</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Individual Member</span></div>'
                        . '<p class="sig-leader-affil">Director, Africa Social Work and Development Network<br>University of Wollongong, Australia, and University of Johannesburg, South Africa</p>'
                        . '<p>Dr Mugumbate is a Remba man from the Shona people of Africa, whose permanent home is in Mugumbate Village within the Hera Nation in Zimbabwe. He currently works at the University of Wollongong, located on the ancestral and Indigenous Country of the Dharawal people in Australia, and conducts research with the University of Johannesburg, South Africa.</p>'
                        . '</div>'
                        . '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Co-Convenor</div>'
                        . '<h4>Prof Carmita Álvarez Santana</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Institutional Member</span></div>'
                        . '<p class="sig-leader-affil">Eloy Alfaro Lay University of Manabí, Ecuador</p>'
                        . '<p>Prof Álvarez Santana is an Ecuadorian social worker, academic and tenured professor. She is President of the National Association of Academic Units of Social Work of Ecuador and the Latin American Association of Teaching and Research in Social Work. Her work focuses on curriculum development, inclusion, gender, territory, local development and citizen participation.</p>'
                        . '</div>',
                    'contact'      => '<div class="sig-contact-item">'
                        . '<strong>Convenor: Dr Rugare Mugumbate</strong><br>'
                        . 'Email: <a href="mailto:asw@africasocialwork.net">asw@africasocialwork.net</a> or <a href="mailto:rugare_mugumbate@uow.edu.au">rugare_mugumbate@uow.edu.au</a>'
                        . '</div>'
                        . '<div class="sig-contact-item">'
                        . '<strong>Co-Convenor: Prof Carmita Álvarez Santana</strong><br>'
                        . 'Email: <a href="mailto:carmita.alvarez@uleam.edu.ec">carmita.alvarez@uleam.edu.ec</a>'
                        . '</div>',
                    'pending_note' => '',
                    'image'        => '',
                ],
            ],
            [
                'sort' => 2,
                'data' => [
                    'title'        => 'Digital Social Work, Technology and Artificial Intelligence',
                    'full_title'   => 'IASSW Special Interest Group on Digital Social Work, Technology and Artificial Intelligence',
                    'slug'         => 'digital-transformation',
                    'status'       => 'Active',
                    'text'         => 'Brings together people committed to shaping the digital transformation of social work practice, education and policy through ethical research and interdisciplinary co-design.',
                    'purpose'      => '<p>The SIG brings together people committed to shaping, rather than merely reacting to, the digital transformation of social work practice, education and policy. It advances critically informed and ethically grounded research on the “digital question” as an emerging area of social justice.</p>'
                        . '<p>The SIG examines how data capitalism, algorithmic systems and artificial intelligence are reshaping service delivery, professional judgement and relationships between practitioners and the people they serve. Particular attention is given to digital vulnerability, bias, surveillance and exclusion, as well as opportunities for human rights-based innovation.</p>'
                        . '<p>Recognising that social work cannot remain on the sidelines of technological development, the SIG promotes collaboration with software developers, data scientists, AI researchers, designers and other technology specialists. It encourages the involvement of practitioners, service users and communities as co-creators from the earliest stages of technology design and development.</p>',
                    'activities'   => '<p>The SIG’s activities will include:</p><ul>'
                        . '<li>promoting digital literacy and AI competencies in social work curricula;</li>'
                        . '<li>advancing participatory approaches to technology design and development;</li>'
                        . '<li>supporting and mentoring early-career researchers;</li>'
                        . '<li>convening virtual seminars, workshops and cross-sector dialogues with technology partners;</li>'
                        . '<li>developing joint research proposals and cross-country initiatives;</li>'
                        . '<li>facilitating research, seminars, co-design initiatives and policy-related work; and</li>'
                        . '<li>producing practice guidelines and policy briefs that translate evidence into recommendations for IASSW member schools, professional bodies, technology developers and policymakers.</li>'
                        . '</ul>',
                    'membership'   => '<p>The SIG is open to anyone who is engaged with, or interested in, digital social work, technology and artificial intelligence, across all regions and career stages.</p>'
                        . '<p>It welcomes social work educators, researchers and practitioners, as well as technologists, data scientists, designers, service users and other professionals connected to social work, in recognition of the interdisciplinary and collaborative nature of the field.</p>'
                        . '<p>IASSW membership is not required to join the SIG. However, non-members are invited to join IASSW to participate in decision-making and leadership.</p>',
                    'leadership'   => '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Convenor</div>'
                        . '<h4>Chaime Marcuello-Servós</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Institutional Member</span></div>'
                        . '<p class="sig-leader-affil">Universidad de Zaragoza, Spain</p>'
                        . '</div>'
                        . '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Co-Convenor</div>'
                        . '<h4>Gloria Kirwan</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Individual Member</span></div>'
                        . '<p class="sig-leader-affil">Royal College of Surgeons in Ireland</p>'
                        . '</div>'
                        . '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Co-Convenor</div>'
                        . '<h4>Antonio López Peláez</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Institutional Member</span></div>'
                        . '<p class="sig-leader-affil">National University of Distance Education (UNED), Spain</p>'
                        . '</div>',
                    'contact'      => '<div class="sig-contact-item">'
                        . '<strong>Convenor: Chaime Marcuello-Servós</strong><br>'
                        . 'Email: <a href="mailto:chaime@unizar.es">chaime@unizar.es</a>'
                        . '</div>'
                        . '<div class="sig-contact-item">'
                        . '<strong>Co-Convenor: Gloria Kirwan</strong><br>'
                        . 'Email: <a href="mailto:gloriakirwan@rcsi.ie">gloriakirwan@rcsi.ie</a>'
                        . '</div>'
                        . '<div class="sig-contact-item">'
                        . '<strong>Co-Convenor: Antonio López Peláez</strong><br>'
                        . 'Email: <a href="mailto:alopez@der.uned.es">alopez@der.uned.es</a>'
                        . '</div>',
                    'pending_note' => '',
                    'image'        => '',
                ],
            ],
            [
                'sort' => 3,
                'data' => [
                    'title'        => 'Migration, Displacement and Human Mobility',
                    'full_title'   => 'IASSW Special Interest Group on Migration, Displacement and Human Mobility',
                    'slug'         => 'migration-displacement',
                    'status'       => 'Active',
                    'text'         => 'Provides an inclusive, international and collaborative space for dialogue, knowledge exchange and research on migration, refuge and displacement across the Global South and Global North.',
                    'purpose'      => '<p>The SIG provides an inclusive, international and collaborative space for dialogue, knowledge exchange, mutual learning and cooperation among social work educators, researchers, practitioners and others with relevant interests.</p>'
                        . '<p>It adopts a broad understanding of human mobility, encompassing migration, refuge and displacement, while recognising the interconnected social, political, economic, cultural and environmental conditions that shape these experiences. Particular attention is given to structural inequalities, human rights, social justice, participation and belonging, as well as the intersections of gender, ethnicity, generation and social class in shaping experiences of mobility, displacement and inclusion.</p>'
                        . '<p>The SIG also provides a platform for dialogue and exchange across diverse regional and contextual perspectives, bringing together voices from the Global South and Global North. It recognises the different historical, political, socioeconomic and cultural contexts in which human mobility occurs and the varied challenges, experiences and responses within social work education, research, policy and practice.</p>',
                    'activities'   => '<p>The SIG’s activities will include:</p><ul>'
                        . '<li>facilitating dialogue and knowledge exchange across regions and contexts;</li>'
                        . '<li>promoting reciprocal learning between the Global South and Global North;</li>'
                        . '<li>developing collaborative and cross-country research;</li>'
                        . '<li>convening seminars, webinars, conferences and policy dialogues;</li>'
                        . '<li>contributing to relevant publications and advocacy;</li>'
                        . '<li>encouraging community engagement;</li>'
                        . '<li>strengthening partnerships among social work educators, researchers, practitioners and other relevant stakeholders;</li>'
                        . '<li>promoting context-sensitive and inclusive approaches to migration, displacement and human mobility; and</li>'
                        . '<li>contributing to inclusive, equitable and sustainable futures for people and the planet.</li>'
                        . '</ul>',
                    'membership'   => '<p>The SIG is open to anyone with an interest in migration, displacement and human mobility. Participants are encouraged to contribute actively to its research, seminars, webinars, conferences, publications, advocacy, policy dialogue and community engagement.</p>'
                        . '<p>IASSW membership is not required to join the SIG. However, non-members are invited to join IASSW to participate in decision-making and leadership.</p>',
                    'leadership'   => '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Convenor</div>'
                        . '<h4>Dr Lina Pelekidou</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge sig-mem-badge--pending">IASSW membership category to be confirmed</span></div>'
                        . '<p class="sig-leader-affil">Hellenic Mediterranean University, Greece</p>'
                        . '</div>',
                    'contact'      => '<div class="sig-contact-item">'
                        . '<strong>Convenor: Dr Lina Pelekidou</strong><br>'
                        . 'Email: <a href="mailto:pelekidou@hmu.gr">pelekidou@hmu.gr</a>'
                        . '</div>',
                    'pending_note' => 'IASSW membership category for Convenor Dr Lina Pelekidou to be confirmed.',
                    'image'        => '',
                ],
            ],
            [
                'sort' => 4,
                'data' => [
                    'title'        => 'Ageing, Care and Intergenerational Solidarity',
                    'full_title'   => 'IASSW Special Interest Group on Ageing, Care and Intergenerational Solidarity',
                    'slug'         => 'ageing-care',
                    'status'       => 'Active',
                    'text'         => 'Advances comparative, interdisciplinary research, education and policy dialogue on population ageing, long-term care systems and intergenerational solidarity.',
                    'purpose'      => '<p>The SIG brings together people committed to advancing research, education and policy dialogue on population ageing, long-term care systems and intergenerational relations.</p>'
                        . '<p>It promotes rigorous, comparative and interdisciplinary research on how formal and informal care arrangements interact across different welfare systems. The SIG also explores how sociotechnical and digital innovation can support, rather than substitute, human care relationships.</p>'
                        . '<p>Particular attention is given to inclusion, citizen participation and gender perspectives in ageing, care and intergenerational solidarity, as well as the sustainability of long-term care systems.</p>',
                    'activities'   => '<p>The SIG’s activities will include:</p><ul>'
                        . '<li>promoting comparative and interdisciplinary research on ageing, care and intergenerational relations;</li>'
                        . '<li>exploring formal and informal care arrangements across different welfare systems;</li>'
                        . '<li>advancing research on inclusion, citizen participation and gender perspectives;</li>'
                        . '<li>examining the sustainability of long-term care systems;</li>'
                        . '<li>exploring how sociotechnical and digital innovation can support, rather than replace, human care relationships;</li>'
                        . '<li>supporting and mentoring early-career researchers;</li>'
                        . '<li>convening virtual seminars and periodic workshops;</li>'
                        . '<li>developing joint research proposals and fostering cross-country collaboration; and</li>'
                        . '<li>producing policy briefs that translate evidence into recommendations for IASSW member schools and policymakers.</li>'
                        . '</ul>',
                    'membership'   => '<p>The SIG is open to anyone with an interest in ageing, long-term care and intergenerational solidarity, across all regions, career stages and disciplinary backgrounds.</p>'
                        . '<p>It welcomes social work educators, researchers and practitioners, as well as other professionals connected to social work, in recognition of the interdisciplinary and collaborative nature of the field. Participants are invited to contribute to the SIG’s research, seminars and policy work.</p>'
                        . '<p>IASSW membership is not required to join the SIG. However, non-members are invited to join IASSW to participate in decision-making and leadership.</p>',
                    'leadership'   => '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Convenor</div>'
                        . '<h4>Prof Carmita Álvarez Santana</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Institutional Member</span></div>'
                        . '<p class="sig-leader-affil">Eloy Alfaro Lay University of Manabí, Ecuador</p>'
                        . '</div>'
                        . '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Co-Convenor</div>'
                        . '<h4>Prof Jorge Garcés-Ferrer</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Institutional Member</span></div>'
                        . '<p class="sig-leader-affil">Polibienestar Research Institute, University of Valencia, Spain</p>'
                        . '</div>'
                        . '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Co-Convenor</div>'
                        . '<h4>Prof Francisco Ródenas-Rigla</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Institutional Member</span></div>'
                        . '<p class="sig-leader-affil">Polibienestar Research Institute, University of Valencia, Spain</p>'
                        . '</div>',
                    'contact'      => '<div class="sig-contact-item">'
                        . '<strong>Convenor: Prof Carmita Álvarez Santana</strong><br>'
                        . 'Email: <a href="mailto:presidencia@alaeits.org">presidencia@alaeits.org</a> or <a href="mailto:carmita.alvarez@uleam.edu.ec">carmita.alvarez@uleam.edu.ec</a>'
                        . '</div>'
                        . '<div class="sig-contact-item">'
                        . '<strong>Co-Convenor: Prof Jorge Garcés-Ferrer</strong><br>'
                        . 'Email: <a href="mailto:jordi.garces@uv.es">jordi.garces@uv.es</a>'
                        . '</div>'
                        . '<div class="sig-contact-item">'
                        . '<strong>Co-Convenor: Prof Francisco Ródenas-Rigla</strong><br>'
                        . 'Email: <a href="mailto:francisco.rodenas@uv.es">francisco.rodenas@uv.es</a>'
                        . '</div>',
                    'pending_note' => '',
                    'image'        => '',
                ],
            ],
            [
                'sort' => 5,
                'data' => [
                    'title'        => 'Gender and Sexual Diversity',
                    'full_title'   => 'IASSW Special Interest Group on Gender and Sexual Diversity',
                    'slug'         => 'gender-diversity',
                    'status'       => 'Active',
                    'text'         => 'Promotes inclusive, participatory social work research and education on gender and sexual diversity and mentors emerging researchers internationally.',
                    'purpose'      => '<p>The SIG promotes social work research and education on gender and sexual diversity. Its scope includes, but is not limited to, transgender and intersex people; people who identify as lesbian, gay, bisexual or queer; and diverse cultural expressions of gender identities, sexualities and behaviours across the world.</p>'
                        . '<p>The SIG connects, supports and mentors new and emerging researchers in these areas, particularly in contexts where such research may be devalued or stigmatised or may adversely affect career pathways.</p>'
                        . '<p>It supports research that recognises people of diverse genders and sexualities as contributors to knowledge rather than only as objects of research. It also focuses on policies and social conditions that adversely affect them, including violence against gender-nonconforming people, the criminalisation of diversity and barriers to accessing health, mental health and social care.</p>'
                        . '<p>The SIG does not support research or teaching that problematises gender or sexual diversity or nonconformity.</p>',
                    'activities'   => '<p>The SIG’s activities will include:</p><ul>'
                        . '<li>promoting the inclusion of gender and sexual diversity in social work curricula internationally;</li>'
                        . '<li>supporting and mentoring new and emerging researchers;</li>'
                        . '<li>encouraging inclusive and participatory approaches to research;</li>'
                        . '<li>advancing research and teaching on policies and social conditions affecting people of diverse genders and sexualities;</li>'
                        . '<li>providing expert guidance to IASSW and other SIGs on gender and sexual diversity;</li>'
                        . '<li>promoting high standards of inclusion across IASSW’s governance, activities, policies, practices and meeting venues; and</li>'
                        . '<li>collaborating with related groups in international social work and social development associations.</li>'
                        . '</ul>',
                    'membership'   => '<p>The SIG is open to anyone with an interest in research, education or practice relating to gender and sexual diversity. Social work students and allies, including cisgender and heterosexual people engaged in relevant research and teaching, are welcome to participate.</p>'
                        . '<p>Members may request that their participation in the SIG remain private. All participants are expected to respect the privacy of others and recognise that disclosing one’s gender identity or sexual diversity may present serious risks in some parts of the world.</p>'
                        . '<p>IASSW membership is not required to join the SIG. However, non-members are invited to join IASSW to participate in decision-making and leadership.</p>',
                    'leadership'   => '<p>Co-leadership will emerge from the SIG’s membership. New and emerging researchers who are interested in leadership roles are particularly encouraged to participate. The Interim Convenor will support the establishment of the SIG before stepping back from the role. Convenors and Co-Convenors must be IASSW members.</p>'
                        . '<div class="sig-leader-card">'
                        . '<div class="sig-leader-role">Interim Convenor</div>'
                        . '<h4>Prof Mark Henrickson</h4>'
                        . '<div class="sig-leader-meta"><span class="sig-mem-badge">IASSW Life Member</span></div>'
                        . '<p class="sig-leader-affil">Aotearoa New Zealand</p>'
                        . '</div>',
                    'contact'      => '<div class="sig-contact-item">'
                        . '<strong>Interim Convenor: Prof Mark Henrickson</strong><br>'
                        . 'Email: <a href="mailto:markcuc@hotmail.com">markcuc@hotmail.com</a><br>'
                        . 'Phone, WhatsApp or WeChat: <a href="tel:+64212830460">+64 21 283 0460</a>'
                        . '</div>',
                    'pending_note' => '',
                    'image'        => '',
                ],
            ],
            [
                'sort' => 6,
                'data' => [
                    'title'        => 'Climate Justice and Eco-Social Transformation',
                    'full_title'   => 'IASSW Special Interest Group on Climate Justice and Eco-Social Transformation',
                    'slug'         => 'climate-justice',
                    'status'       => 'Active',
                    'text'         => 'To provide a global platform for advancing social work responses to climate change, environmental degradation, ecological sustainability and ecological justice.',
                    'purpose'      => '<p>To provide a global platform for advancing social work responses to climate change, environmental degradation, ecological sustainability and ecological justice. The SIG seeks to strengthen international collaboration in research, teaching, policy development, advocacy and practice innovations that contribute to sustainable and equitable societies.</p>',
                    'activities'   => '<p>Promote collaborative research, educational initiatives, publications, advocacy, policy dialogue and community engagement in areas including:</p><ul><li>Environmental and ecological justice and human rights</li>'
                        . '<li>Eco-social and environmental social work</li>'
                        . '<li>Climate change, disaster risk reduction and community resilience</li>'
                        . '<li>Climate-induced migration and displacement</li>'
                        . '<li>Just energy transition and social sustainability</li>'
                        . '<li>Sustainable livelihoods and poverty reduction</li>'
                        . '<li>Indigenous environmental knowledge and practices</li>'
                        . '<li>Environmental governance and social policy</li>'
                        . '<li>Social work education for sustainable futures</li></ul>',
                    'membership'   => '<p>Open to scholars, educators, practitioners, community leaders, policymakers and others across countries and disciplinary backgrounds with an interest in climate and environmental justice, sustainability and eco-social transformation in relation to social work education, research, practice and policy.</p>',
                    'leadership'   => '<ul><li>Dr Komalsingh Rambaree (Convenor), University of Gävle, Sweden.</li>'
                        . '<li>Dr Carmita Álvarez Santana (Convenor), President of ALAEITS, Universidad Laica Eloy Alfaro de Manabí (ULEAM), Ecuador.</li></ul>',
                    'contact'      => '<p>Dr Komalsingh Rambaree<br>Email: <a href="mailto:Komal.Singh.Rambaree@hig.se">Komal.Singh.Rambaree@hig.se</a></p><p>Dr Carmita Álvarez Santana<br>Email: <a href="mailto:presidencia@alaeits.org">presidencia@alaeits.org</a> or <a href="mailto:carmita.alvarez@uleam.edu.ec">carmita.alvarez@uleam.edu.ec</a></p>',
                    'pending_note' => '',
                    'image'        => '',
                ],
            ],
            // Three remaining SIG themes are in development.
            [
                'sort' => 7,
                'data' => [
                    'title'        => 'Mental Health and Self-Care in Academia',
                    'full_title'   => 'IASSW Special Interest Group on Mental Health and Self-Care in Academia',
                    'slug'         => 'mental-health',
                    'status'       => 'In Development',
                    'text'         => 'Explore educator and student wellbeing, mental health support and sustainable academic practices across social work institutions.',
                    'purpose'      => '',
                    'activities'   => '',
                    'membership'   => '',
                    'leadership'   => '',
                    'contact'      => '',
                    'pending_note' => 'Invitation and SIG page content currently being finalised.',
                    'image'        => '',
                ],
            ],
            [
                'sort' => 8,
                'data' => [
                    'title'        => 'Gender Equality, Women and Girls',
                    'full_title'   => 'IASSW Special Interest Group on Gender Equality, Women and Girls',
                    'slug'         => 'gender-equality',
                    'status'       => 'In Development',
                    'text'         => "Explore gender equality, women's and girls' rights, inclusion and social justice.",
                    'purpose'      => '',
                    'activities'   => '',
                    'membership'   => '',
                    'leadership'   => '',
                    'contact'      => '',
                    'pending_note' => 'Invitation and SIG page content currently being finalised.',
                    'image'        => '',
                ],
            ],
            [
                'sort' => 9,
                'data' => [
                    'title'        => 'Social Innovation and Transformation in Social Work Practice, Education, and Welfare Governance',
                    'full_title'   => 'IASSW Special Interest Group on Social Innovation and Transformation in Social Work Practice, Education, and Welfare Governance',
                    'slug'         => 'social-innovation',
                    'status'       => 'In Development',
                    'text'         => 'Explore innovative approaches and transformative ideas in social work practice, education and welfare governance.',
                    'purpose'      => '',
                    'activities'   => '',
                    'membership'   => '',
                    'leadership'   => '',
                    'contact'      => '',
                    'pending_note' => 'Invitation and SIG page content currently being finalised.',
                    'image'        => '',
                ],
            ],
        ];

        // Replace existing 'sig' records cleanly (matching by slug if already present, otherwise fresh insert)
        $existing = Content::where('type', 'sig')->get();
        $keptIds = [];

        foreach ($sigs as $item) {
            $slug = $item['data']['slug'];
            $titleLower = strtolower($item['data']['title']);

            $match = $existing->first(function ($c) use ($slug, $titleLower) {
                $d = is_array($c->data) ? $c->data : [];
                $cSlug = strtolower((string) ($d['slug'] ?? ''));
                $cTitle = strtolower((string) ($d['title'] ?? ''));
                return ($cSlug !== '' && $cSlug === $slug)
                    || $cTitle === $titleLower
                    || ($slug === 'digital-transformation' && str_contains($cTitle, 'digital'))
                    || ($slug === 'indigenous-knowledge' && str_contains($cTitle, 'indigenous'))
                    || ($slug === 'climate-justice' && str_contains($cTitle, 'climate'))
                    || ($slug === 'gender-equality' && str_contains($cTitle, 'women and girls'))
                    || ($slug === 'gender-diversity' && str_contains($cTitle, 'sexual diversity'))
                    || ($slug === 'social-innovation' && str_contains($cTitle, 'social innovation'));
            });

            if ($match) {
                // Preserve any admin-uploaded image if one exists
                $oldImg = is_array($match->data) ? ($match->data['image'] ?? '') : '';
                if ($oldImg !== '' && !str_starts_with($oldImg, 'sig-')) {
                    $item['data']['image'] = $oldImg;
                }
                $match->update([
                    'data'      => $item['data'],
                    'sort'      => $item['sort'],
                    'published' => true,
                ]);
                $keptIds[] = $match->id;
            } else {
                $created = Content::create([
                    'type'      => 'sig',
                    'data'      => $item['data'],
                    'sort'      => $item['sort'],
                    'published' => true,
                ]);
                $keptIds[] = $created->id;
            }
        }

        // Remove any stale duplicate SIG rows not in our canonical 9 list
        if (!empty($keptIds)) {
            Content::where('type', 'sig')->whereNotIn('id', $keptIds)->delete();
        }

        // Sync Navigation Items:
        // 1. Ensure "Special Interest Groups" exists under "About Us" (/about/special-interest-groups)
        $aboutParent = NavigationItem::where('location', 'main')
            ->whereNull('parent_id')
            ->where(function ($q) {
                $q->where('url', '/about')->orWhere('title', 'About Us');
            })
            ->first();

        if ($aboutParent) {
            $existsAboutSig = NavigationItem::where('parent_id', $aboutParent->id)
                ->where('url', '/about/special-interest-groups')
                ->first();
            if (!$existsAboutSig) {
                NavigationItem::create([
                    'title'      => 'Special Interest Groups',
                    'slug'       => 'about-special-interest-groups',
                    'url'        => '/about/special-interest-groups',
                    'location'   => 'main',
                    'parent_id'  => $aboutParent->id,
                    'sort_order' => 6,
                    'is_active'  => true,
                ]);
            }
        }

        // 2. Update the finalised SIG dropdown titles under main "SIGs" menu to match Antoinette's exact names
        $sigMenuUpdates = [
            '/sigs/indigenous-knowledge'   => 'Indigenous Knowledge Systems and Decolonial Social Work',
            '/sigs/digital-transformation' => 'Digital Social Work, Technology and Artificial Intelligence',
            '/sigs/migration-displacement' => 'Migration, Displacement and Human Mobility',
            '/sigs/ageing-care'            => 'Ageing, Care and Intergenerational Solidarity',
            '/sigs/gender-diversity'       => 'Gender and Sexual Diversity',
            '/sigs/climate-justice'        => 'Climate Justice and Eco-Social Transformation',
        ];
        foreach ($sigMenuUpdates as $url => $officialTitle) {
            NavigationItem::where('url', $url)->update(['title' => $officialTitle]);
        }
    }
}
