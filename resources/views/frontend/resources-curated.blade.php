@extends('layouts.master')
@section('title', 'Browse Curated Collections – IASSW AIETS')

@section('content')

    <!-- ================= HERO BANNER ================= -->
    <section class="site-hero phero res-hero" style="--img:url('{{ asset('images/iassw-resources/resources-browse.svg') }}'); background: var(--img) center / cover no-repeat, #0c4c81;">
        <div class="wrap site-hero__frame">
            <div class="res-hero__inner site-hero__copy">
                <span class="res-badge-pill site-hero__badge">
                    Curated Portals &amp; Series
                </span>
                <h1 class="res-hero__title">
                    Browse Curated <span class="res-hero__title-accent">Collections</span>
                </h1>
                <p class="res-hero__desc">
                    Hand-picked collections of verified official documents, human rights policy briefs, global curriculum benchmarks, and high-impact international webinars.
                </p>
                <div class="res-hero__actions site-hero__actions">
                    <a href="#featured-collections" class="btn-res-gold">EXPLORE COLLECTIONS</a>
                    <a href="{{ url('/resources/search') }}" class="btn-res-white">SEARCH ENTIRE LIBRARY</a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Resources', 'url' => url('/resources')],
            ['label' => 'Curated Collections'],
        ],
        'badge' => 'Curated Collections',
        'badgeIcon' => '🗂️',
    ])

    <!-- ================= CURATED HIGH-IMPACT COLLECTION (SCREENSHOT 2) ================= -->
    <section class="res-curated-section" id="featured-collections" style="padding: 70px 0 85px;">
        <div class="wrap">
            <div class="res-sec-head">
                <span class="res-badge-pill">Curated Collection</span>
                <h2 class="res-sec-title">Explore Our Special Interest Groups</h2>
                <p class="res-sec-desc">
                    Verified official documents, global educational guidelines, and high-impact webinars from IASSW.
                </p>
            </div>

            <div class="res-cards-grid">
                <!-- Card 1: Global Standards -->
                <article class="res-card-item">
                    <div class="res-card-item__media">
                        <img src="{{ asset('images/resource-curated-1.png') }}" alt="Global Standards for Social Work Education and Training">
                        <span class="res-card-item__media-badge">PDF Document</span>
                    </div>
                    <div class="res-card-item__body">
                        <span class="res-card-item__cat">Global Standards</span>
                        <h3 class="res-card-item__title">Global Standards for Social Work Education and Training</h3>
                        <p class="res-card-item__desc">
                            Defines international benchmarks for curriculum design, faculty excellence, and field practicum quality.
                        </p>
                    </div>
                    <div class="res-card-item__footer">
                        <a href="{{ url('/resources/search?q=Global+Standards') }}" class="res-card-action-link">
                            Read More &rarr;
                        </a>
                    </div>
                </article>

                <!-- Card 2: Ethical Framework -->
                <article class="res-card-item">
                    <div class="res-card-item__media">
                        <img src="{{ asset('images/resource-curated-2.png') }}" alt="Global Social Work Statement of Ethical Principles">
                        <span class="res-card-item__media-badge" style="background: #0284c7;">Ethics Statement</span>
                    </div>
                    <div class="res-card-item__body">
                        <span class="res-card-item__cat">Ethical Framework</span>
                        <h3 class="res-card-item__title">Global Social Work Statement of Ethical Principles</h3>
                        <p class="res-card-item__desc">
                            Outlines core ethical commitments to human rights, social justice, and professional integrity across global contexts.
                        </p>
                    </div>
                    <div class="res-card-item__footer">
                        <a href="{{ url('/resources/search?q=Ethics') }}" class="res-card-action-link">
                            View Resource &rarr;
                        </a>
                    </div>
                </article>

                <!-- Card 3: Collaborative Webinars -->
                <article class="res-card-item">
                    <div class="res-card-item__media">
                        <img src="{{ asset('images/resource-curated-3.png') }}" alt="IASSW & Power Us Joint Webinars 2023">
                        <span class="res-card-item__media-badge">Video Series</span>
                    </div>
                    <div class="res-card-item__body">
                        <span class="res-card-item__cat">Collaborative Webinars</span>
                        <h3 class="res-card-item__title">IASSW &amp; Power Us Joint Webinars 2023</h3>
                        <p class="res-card-item__desc">
                            Recorded sessions exploring user involvement, experiential knowledge, and inclusion in social work education.
                        </p>
                    </div>
                    <div class="res-card-item__footer">
                        <a href="{{ url('/iassw-power-us-jointr-webinars-2023') }}" class="res-card-action-link">
                            Watch Webinar &rarr;
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ================= THEMATIC PORTALS ================= -->
    <section class="res-categories-section">
        <div class="wrap">
            <div class="res-sec-head">
                <span class="res-badge-pill">Thematic Portals</span>
                <h2 class="res-sec-title">Specialised Video &amp; Document Portals</h2>
                <p class="res-sec-desc">
                    Explore curated multimedia and archival series developed with our international regional associations.
                </p>
            </div>

            <div class="res-category-grid">
                <!-- Portal 1 -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box">
                        🎥
                    </div>
                    <h3 class="res-cat-card__title">IASSW &amp; Power Us Joint Webinars 2023</h3>
                    <p class="res-cat-card__desc">
                        10 dedicated webinar recordings on user participation, critical gap-mending in social care, and experiential knowledge pedagogy.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">10 Sessions Available</span>
                        <a href="{{ url('/iassw-power-us-jointr-webinars-2023') }}" class="res-cat-card__link">
                            Open Series &rarr;
                        </a>
                    </div>
                </div>

                <!-- Portal 2 -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box" style="background: #0284c7;">
                        🌐
                    </div>
                    <h3 class="res-cat-card__title">Webinars on United Nations Days</h3>
                    <p class="res-cat-card__desc">
                        9 official UN commemorative sessions covering World Refugee Day, World Day of Social Justice, and UN Peacekeeper observances.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">9 Sessions Available</span>
                        <a href="{{ url('/webinars-on-un-days') }}" class="res-cat-card__link">
                            Open Series &rarr;
                        </a>
                    </div>
                </div>

                <!-- Portal 3 -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box" style="background: #e59b12;">
                        📂
                    </div>
                    <h3 class="res-cat-card__title">Other Resources &amp; Field Studies</h3>
                    <p class="res-cat-card__desc">
                        Special proceedings, SWESD opening video addresses, research on disempowered populations, and international archive materials.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">Field Archives</span>
                        <a href="{{ url('/other-resources') }}" class="res-cat-card__link">
                            Open Archive &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= CALL TO ACTION BAND ================= -->
    <section class="res-cta-band">
        <div class="wrap">
            <span class="res-cta-pill">Worldwide Academic Solidarity</span>
            <h2 class="res-cta-title">LOOKING FOR A SPECIFIC DOCUMENT OR PUBLICATION?</h2>
            <p class="res-cta-desc">
                Browse our complete knowledge library or contact our Secretariat for institutional reproduction permissions and repository citations.
            </p>
            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ url('/resources/search') }}" class="btn-res-cta">SEARCH FULL LIBRARY</a>
                <a href="{{ url('/contact') }}" class="btn-res-white" style="box-shadow: 0 4px 14px rgba(0,0,0,0.25);">CONTACT SECRETARIAT</a>
            </div>
        </div>
    </section>

@endsection
