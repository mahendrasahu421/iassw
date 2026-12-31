@extends('layouts.master')

@section('content')
    <section class="site-hero hero" style="--img:url('{{ asset('images/hero.svg') }}')">
        <div class="in site-hero__frame">
            <h1>Advancing Global <span>Social Work Excellence</span></h1>
            <p>Promoting excellence in social work education, research and scholarship in pursuit of a more just and
                equitable world.</p>
            <div class="btns site-hero__actions"><a class="cta cta-o" href="{{ url('/about') }}">About IASSW</a><a class="cta cta-w"
                    href="{{ url('/members') }}">Become a Membership</a></div>
        </div>
    </section>

    <section class="about-sec" id="about">
        <div class="wrap">
            <div class="about-wrap">
                <span class="pill">Who We Are &amp; What We Do</span>
                <h2>The Worldwide Association of <span>Social Work Education</span></h2>
                <p>Founded in 1928, the International Association of Schools of Social Work (IASSW) is the worldwide association of
                    schools of social work, tertiary-level educational programmes, and social work educators. We champion high
                    academic standards, foster international research, and empower educators worldwide to tackle complex societal
                    challenges.</p>
            </div>

            <div class="pillars">
                <a class="pillar" href="{{ url('/about') }}">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <path d="M2 9l10-5 10 5-10 5z" />
                            <path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5" />
                        </svg></div>
                    <h3>Education</h3>
                    <p>Global standards, curriculum development, and faculty exchanges for tertiary social work schools.</p>
                    <div class="foot"><span class="link">Explore Education</span></div>
                </a>
                <a class="pillar" href="{{ url('/about#statements') }}">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18" />
                        </svg></div>
                    <h3>Advocacy &amp; Policy</h3>
                    <p>UN consultative status representation, human rights advocacy, and joint international policy statements.
                    </p>
                    <div class="foot"><span class="link">Learn More</span></div>
                </a>
                <a class="pillar" href="{{ url('/research-projects') }}">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M21 21l-5-5" />
                        </svg></div>
                    <h3>Research</h3>
                    <p>Transnational scholarly partnerships, peer-reviewed journals, and collaborative grants.</p>
                    <div class="foot"><span class="link">View Research</span></div>
                </a>
                <a class="pillar" href="{{ url('/research-projects') }}">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 3v18M3 12h18" />
                            <circle cx="12" cy="12" r="3" />
                        </svg></div>
                    <h3>International Projects</h3>
                    <p>Joint conferences (SWESD), regional capacity building, and sustainable development initiatives.</p>
                    <div class="foot"><span class="link">Explore Projects</span></div>
                </a>
            </div>
        </div>
    </section>

    <section class="news">
        <div class="wrap">
            <div class="news-top">
                <div>
                    <span class="pill">Live Editorial Feed</span>
                    <h2>Latest News &amp; Announcements</h2>
                </div>
                <a class="vall" href="{{ url('/news-events#news') }}">View All News &rarr;</a>
            </div>
            <div class="news-grid">
                <!-- Left: Single Big Box -->
                <div class="news-left">
                    <a class="card feat feat--lg" href="{{ url('/news-events') }}">
                        <div class="img" style="background-image: url('{{ asset('images/news-1.svg') }}')" data-images="{{ asset('images/news-1.svg') }}">
                            <span class="tag tag--gold">FEATURED UPDATE</span>
                            <div class="feat-content">
                                <small>October 2, 2026 • Executive Board</small>
                                <h3>IASSW President’s Update – September/ October 2026</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Right: 4 Boxes (2x2 Grid) -->
                <div class="news-right">
                    <div class="news-subgrid">
                        <a class="card feat feat--sm" href="{{ url('/news-events') }}">
                            <div class="img" style="background-image: url('{{ asset('images/news-1.svg') }}')">
                                <span class="tag tag--blue">PODCAST / CONVERSATION</span>
                                <div class="feat-content">
                                    <small>October 2, 2026</small>
                                    <h4>Social Work Education in Palestine</h4>
                                </div>
                            </div>
                        </a>
                        <a class="card feat feat--sm" href="{{ url('/news-events') }}">
                            <div class="img" style="background-image: url('{{ asset('images/news-1.svg') }}')">
                                <span class="tag tag--blue">JOINT STATEMENT</span>
                                <div class="feat-content">
                                    <small>October 2, 2026</small>
                                    <h4>Beyond Measuring Inequality: A Joint Call for an Inclusive International Panel</h4>
                                </div>
                            </div>
                        </a>
                        <a class="card feat feat--sm" href="{{ url('/news-events') }}">
                            <div class="img" style="background-image: url('{{ asset('images/news-1.svg') }}')">
                                <span class="tag tag--blue">INTERNATIONAL EXCHANGE</span>
                                <div class="feat-content">
                                    <small>October 2, 2026</small>
                                    <h4>Specialised Session on Supporting Out-of-School Children</h4>
                                </div>
                            </div>
                        </a>
                        <a class="card feat feat--sm" href="{{ url('/news-events') }}">
                            <div class="img" style="background-image: url('{{ asset('images/news-1.svg') }}')">
                                <span class="tag tag--blue">PODCAST / CONVERSATION</span>
                                <div class="feat-content">
                                    <small>October 2, 2026</small>
                                    <h4>Specialised Session on Supporting Out-of-School Children</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="events">
        <div class="wrap">
            <div class="sec-head"><span class="pill">Calendar &amp; Seminars</span>
                <h2>Upcoming Events &amp; Calls</h2>
                <p>Participate in global conferences, webinars, faculty seminars, and academic calls for papers.</p>
            </div>
            <div class="filters fl" data-filter=".ev-grid" style="justify-content:center">
                <button class="on" data-f="all">All Event</button><button
                    data-f="Conference">Conferences</button><button data-f="Webinar">Webinars</button><button
                    data-f="Seminar">Seminars</button><button data-f="Call for Papers">Calls for Papers</button>
            </div>
            <div class="ev-grid">
                <article class="card ev" data-t="Webinar">
                    <div class="ph">
                        <img src="{{ asset('images/frame-1.svg') }}" alt="Global Social Work Ethics &amp; Practice Dialogue" loading="lazy">
                        <span class="tag" style="background:var(--blue)">Webinar</span>
                    </div>
                    <div class="b">
                        <h3>Global Social Work Ethics &amp; Practice Dialogue</h3>
                        <div class="meta">📅 November 18, 2026 • 14:00 UTC</div>
                        <div class="meta">📍 Zoom Platform (Virtual)</div>
                        <p>A moderated international roundtable discussing ethical dilemmas in disaster response and social
                            work education across diverse cultural contexts.</p>
                    </div>
                    <div class="foot"><span class="link" style="--x:0">Registration Open</span><a class="mini"
                            href="#">Registration Details</a></div>
                </article>
                <article class="card ev" data-t="Call for Papers">
                    <div class="ph">
                        <img src="{{ asset('images/frame-2.svg') }}" alt="Special Issue on Social Protection" loading="lazy">
                        <span class="tag" style="background:var(--gold)">Call for Papers</span>
                    </div>
                    <div class="b">
                        <h3>Special Issue on Social Protection &amp; Sustainable Development</h3>
                        <div class="meta">📅 Submission Deadline: Dec 15, 2026</div>
                        <div class="meta">📍 IASSW Partner Journals</div>
                        <p>Inviting academic manuscripts, empirical studies, and pedagogical innovations addressing
                            universal social protection schemes and community resilience.</p>
                    </div>
                    <div class="foot"><span class="link" style="--x:0">Open Submission</span><a class="mini"
                            href="#">View all guidelines</a></div>
                </article>
                <article class="card ev" data-t="Conference">
                    <div class="ph">
                        <img src="{{ asset('images/frame-3.svg') }}" alt="Asia-Pacific Regional Social Work Education Seminar" loading="lazy">
                        <span class="tag" style="background:var(--navy)">Conference</span>
                    </div>
                    <div class="b">
                        <h3>Asia-Pacific Regional Social Work Education Seminar</h3>
                        <div class="meta">📅 January 22–24, 2027</div>
                        <div class="meta">📍 Bangkok, Thailand &amp; Hybrid</div>
                        <p>Convening regional educators and UN ESCAP representatives to discuss curriculum harmonisation and
                            community-based welfare innovations.</p>
                    </div>
                    <div class="foot"><span class="link" style="--x:0">Early Bird Open</span><a class="mini"
                            href="#">Registration Details</a></div>
                </article>
            </div>
            <div class="ctr"><a class="cta cta-o" href="{{ url('/news-events#events') }}">View All Events</a></div>
        </div>
    </section>

    <section class="res">
        <div class="wrap">
            <div class="sec-head"><span class="pill">Calendar &amp; Seminars</span>
                <h2>Explore Knowledge &amp; Resources</h2>
                <p>Access peer-reviewed publications, global educational standards, ethical guidelines, and multimedia
                    webinars.</p>
            </div>
            <div class="res-grid">
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <path d="M2 9l10-5 10 5-10 5z" />
                            <path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5" />
                        </svg></div>
                    <h3>Social Work Education &amp; Training</h3>
                    <p>Curriculum frameworks, faculty development tools, and pedagogical best practices for tertiary
                        institutions.</p>
                    <div class="feat-note">📌 Featured: Global Social Work Statement of Ethical Principles</div>
                    <div class="foot"><a class="link" href="#">Explore Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <path d="M6 3h9l4 4v14H6z" />
                            <path d="M14 3v5h5M9 13h7M9 17h7" />
                        </svg></div>
                    <h3>IASSW Global Documents</h3>
                    <p>Official declarations, organisational bylaws, guidelines, and international statements on social work
                        education.</p>
                    <div class="feat-note">📌 Featured: Global Standards for Social Work Education and Training</div>
                    <div class="foot"><a class="link" href="#">Explore Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M21 21l-5-5" />
                        </svg></div>
                    <h3>Research &amp; Scholarship</h3>
                    <p>Transnational research publications, comparative studies, and academic grants documentation.</p>
                    <div class="feat-note">📌 Featured: International Journal of Social Work Education</div>
                    <div class="foot"><a class="link" href="#">Explore Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <path d="M4 4h7a3 3 0 013 3v13a2 2 0 00-2-2H4zM20 4h-6M20 4v14h-6" />
                        </svg></div>
                    <h3>Publications</h3>
                    <p>Books, newsletters, conference proceedings, and special edition reports published by IASSW members.
                    </p>
                    <div class="feat-note">📌 Featured: IASSW Quarterly Newsletters &amp; Monographs</div>
                    <div class="foot"><a class="link" href="#">Explore Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18" />
                        </svg></div>
                    <h3>Policy &amp; Advocacy</h3>
                    <p>Briefs submitted to the United Nations ECOSOC, human rights declarations, and social protection
                        papers.</p>
                    <div class="feat-note">📌 Featured: UN Consultative Status Position Papers</div>
                    <div class="foot"><a class="link" href="#">Explore Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="M10 9l5 3-5 3z" />
                        </svg></div>
                    <h3>Webinars &amp; Multimedia</h3>
                    <p>Recorded webinars, podcast episodes, and video tutorials on social work education and UN day
                        commemorations.</p>
                    <div class="feat-note">📌 Featured: IASSW &amp; Power Us Joint Webinars &amp; UN Days</div>
                    <div class="foot"><a class="link" href="#">Explore Resources</a></div>
                </article>
            </div>
            <div class="ctr"><a class="cta cta-o" href="{{ url('/resources') }}">Explore All Resources</a></div>
        </div>
    </section>
@endsection
