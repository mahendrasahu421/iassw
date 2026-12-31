@extends('layouts.master')
@section('title', 'Partnerships – IASSW AIETS')

@section('content')
    @include('partials.hero', [
        'img' => 'partnerships/partnerships-main.svg',
        'h1' => 'Global Collaborations &',
        'h1b' => 'Partnerships',
        'p' => 'Building international solidarity and alliances to advance social work education, human rights, and social justice across the globe.',
        'btns' => [['Our Partners', '#partners'], ['UN Consultative Status', '#un']],
    ])

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us', 'url' => url('/about')],
            ['label' => 'Partnerships'],
        ],
        'badge' => 'Global Alliances',
        'badgeIcon' => '🤝',
    ])

    <!-- Stats -->
    <section class="wrap">
        <div class="pstats">
            <div><b>50+</b>Years of Global Alliances</div>
            <div><b>UN ECOSOC</b>Special Consultative Status</div>
            <div><b>5 Continents</b>Active Global Networks</div>
            <div><b>100+</b>Partner Organisations</div>
        </div>
    </section>

    <!-- Our Global Partners (ICSW, IFSW) -->
    <section class="sec" id="partners">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Key Alliances',
                'h' => 'Our Global Partners (ICSW, IFSW)',
                'p' => 'IASSW works hand-in-hand with leading international organisations representing social work education, practitioners, and community development.',
            ])

            <div class="g g3">
                <article class="card">
                    <div class="cb">
                        <span class="pill" style="font-size: 11px; margin-bottom: 12px;">Global Tripartite</span>
                        <h3>ICSW – International Council on Social Welfare</h3>
                        <p>Collaborating on social development policies, poverty reduction strategies, and global symposiums to address socio-economic inequality and social protection worldwide.</p>
                        <div class="foot" style="margin: 20px -24px -20px; padding: 14px 24px;">
                            <a class="link" href="https://www.icsw.org" target="_blank">Visit ICSW</a>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <div class="cb">
                        <span class="pill" style="font-size: 11px; margin-bottom: 12px;">Global Tripartite</span>
                        <h3>IFSW – International Federation of Social Workers</h3>
                        <p>Our longstanding partner in representing the global social work profession, establishing joint ethical declarations, and organising the World Social Work Day (WSWD) and SWESD World Conferences.</p>
                        <div class="foot" style="margin: 20px -24px -20px; padding: 14px 24px;">
                            <a class="link" href="https://www.ifsw.org" target="_blank">Visit IFSW</a>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <div class="cb">
                        <span class="pill" style="font-size: 11px; margin-bottom: 12px;">Academic Consortium</span>
                        <h3>Regional Associations (ASSWA, APASWE, EASSW, ALAEITS, NACASSW)</h3>
                        <p>Five autonomous continental bodies driving local curricular innovation, student mobility, regional congresses, and disaster response initiatives.</p>
                        <div class="foot" style="margin: 20px -24px -20px; padding: 14px 24px;">
                            <a class="link" href="{{ url('/regions') }}">Explore Regions</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- UN Representation -->
    <section class="sec sec--tint" id="un">
        <div class="wrap">
            <div class="split">
                <div>
                    <span class="pill">United Nations Consultative Status</span>
                    <h2>IASSW at the United Nations</h2>
                    <p>IASSW holds Special Consultative Status with the United Nations Economic and Social Council (ECOSOC) since 1947, as well as official representation with UNICEF and UNESCO.</p>
                    <p>Our teams in New York, Geneva, Vienna, Nairobi, and Bangkok participate actively in UN Commissions on Social Development, the Status of Women, and Human Rights, ensuring social work expertise shapes international agendas.</p>
                    <div class="chips" style="margin-top: 20px;">
                        <span class="chip">ECOSOC Consultative Status</span>
                        <span class="chip">UNICEF Child Protection</span>
                        <span class="chip">UNESCO Higher Education</span>
                        <span class="chip">SDG 2030 Champions</span>
                    </div>
                </div>
                <div class="photo" style="--img:url('{{ asset('images/about-standards.svg') }}')">
                    <b>United Nations Advocacy
                        <small>Advancing social justice, gender equality, and sustainable development goals worldwide.</small>
                    </b>
                </div>
            </div>
        </div>
    </section>

    <!-- Global Partnerships -->
    <section class="sec" id="global">
        <div class="wrap">
            @include('partials.head', [
                'c' => 'ctr',
                'pill' => 'Global Engagement',
                'h' => 'Partner With IASSW',
                'p' => 'We invite academic institutions, research foundations, and international agencies to collaborate with us on conferences, publications, and joint capacity-building projects.',
            ])

            <div class="ctr" style="margin-top: 24px;">
                <a class="cta cta-o" href="{{ url('/contact') }}">Inquire About Partnerships</a>
                <a class="cta cta-w" href="{{ url('/members#join') }}" style="border: 1px solid var(--line); margin-left: 12px;">Become an Institutional Member</a>
            </div>
        </div>
    </section>
@endsection
