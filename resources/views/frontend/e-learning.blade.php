@extends('layouts.master')
@section('title', 'E-Learning & Capacity Building – IASSW AIETS')

@section('content')
    @include('partials.hero', [
        'img' => 'about-hero.svg',
        'h1' => 'Global E-Learning &',
        'h1b' => 'Educator Modules',
        'p' => 'Open-access masterclasses, pedagogical guidelines, and digital certification courses designed for social work educators worldwide.',
        'btns' => [['Explore Modules', '#modules'], ['Webinar Archive', '#webinars']],
    ])

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Resources', 'url' => url('/resources')],
            ['label' => 'E-Learning'],
        ],
        'badge' => 'Global E-Learning',
        'badgeIcon' => '🎓',
    ])

    <!-- Stats -->
    <section class="wrap">
        <div class="pstats">
            <div><b>30+</b>Self-Paced Modules</div>
            <div><b>Free</b>Open Access for Members</div>
            <div><b>Certificate</b>Global Verification</div>
            <div><b>Multilingual</b>English, Spanish, French</div>
        </div>
    </section>

    <!-- Modules -->
    <section class="sec" id="modules">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Curriculum & Pedagogy',
                'h' => 'Featured Learning Modules',
                'p' => 'Developed by leading global scholars and IASSW taskforces to empower educators with 21st-century teaching methods.',
            ])

            <div class="g g3">
                <article class="card">
                    <div class="cb">
                        <span class="pill" style="font-size: 11px; margin-bottom: 12px;">Module 1</span>
                        <h3>Decolonial &amp; Indigenous Social Work</h3>
                        <p>Frameworks for de-centring Eurocentric models, integrating localised epistemology, and respecting indigenous communal care traditions.</p>
                        <div class="foot" style="margin: 20px -24px -20px; padding: 14px 24px;">
                            <span class="link">Start Module</span>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <div class="cb">
                        <span class="pill" style="font-size: 11px; margin-bottom: 12px;">Module 2</span>
                        <h3>Eco-Social Work &amp; Climate Adaptation</h3>
                        <p>Preparing frontline social work graduates for climate-induced displacement, disaster management, and community eco-resilience strategies.</p>
                        <div class="foot" style="margin: 20px -24px -20px; padding: 14px 24px;">
                            <span class="link">Start Module</span>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <div class="cb">
                        <span class="pill" style="font-size: 11px; margin-bottom: 12px;">Module 3</span>
                        <h3>Digital Transformation &amp; AI Ethics</h3>
                        <p>Critical evaluation of digital care platforms, algorithmic welfare distribution, surveillance risks, and hybrid virtual classrooms.</p>
                        <div class="foot" style="margin: 20px -24px -20px; padding: 14px 24px;">
                            <span class="link">Start Module</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Webinars -->
    <section class="sec sec--tint" id="webinars">
        <div class="wrap">
            <div class="split">
                <div>
                    <span class="pill">Interactive Learning</span>
                    <h2>Recorded Webinars &amp; Masterclasses</h2>
                    <p>All recorded sessions from IASSW Special Interest Groups and regional workshops are accessible on-demand to educators, doctoral researchers, and students.</p>
                    <p>Gain insights into curriculum harmonisation, field placement ethics, and cross-border research grant proposals.</p>
                    <div class="ctr" style="text-align: left; margin-top: 24px;">
                        <a class="cta cta-o" href="{{ url('/resources') }}">Browse Video Archives</a>
                    </div>
                </div>
                <div class="photo" style="--img:url('{{ asset('images/about-standards.svg') }}')">
                    <b>Worldwide Educational Mobility
                        <small>Bridging continents to ensure quality education reaches every social work department.</small>
                    </b>
                </div>
            </div>
        </div>
    </section>
@endsection
