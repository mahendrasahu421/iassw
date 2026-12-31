{{-- ============ SECTION 4: OUR PURPOSE & INTERNATIONAL ROLE (FIGMA DESIGN) ============ --}}
<section class="sec sec--purpose" id="purpose">
    <div class="wrap">
        {{-- Section Header --}}
        <div class="purpose-header">
            <span class="purpose-pill">Global Leadership</span>
            <h2 class="purpose-title">Our Purpose &amp; International Role</h2>
            <p class="purpose-subtitle">
                As a recognised consultative body with the United Nations, IASSW bridges academic rigour with international policy to address systemic inequalities.
            </p>
        </div>

        {{-- 3-Column Purpose Cards Grid --}}
        <div class="purpose-grid">
            
            {{-- Card 1: Global Standards --}}
            <div class="purpose-card">
                <div class="purpose-card__body">
                    <div class="purpose-icon-box purpose-icon-box--blue" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2a7 7 0 0 1 7 7c0 2.38-1.19 4.47-3 5.74V22l-4-2-4 2v-7.26A6.97 6.97 0 0 1 5 9a7 7 0 0 1 7-7z"/>
                        </svg>
                    </div>
                    <h3 class="purpose-card__title">Global Standards</h3>
                    <p class="purpose-card__desc">
                        Establishing international benchmarks and guidelines for social work curriculum, field training, and academic integrity across member institutions.
                    </p>
                </div>
                <div class="purpose-card__footer">
                    <a href="{{ url('/resources') }}" class="purpose-card__link">
                        Learn More &rarr;
                    </a>
                </div>
            </div>

            {{-- Card 2: International Advocacy --}}
            <div class="purpose-card">
                <div class="purpose-card__body">
                    <div class="purpose-icon-box purpose-icon-box--green" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                            <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                            <path d="M7 21h10"/>
                            <path d="M12 3v18"/>
                            <path d="M3 7h18"/>
                        </svg>
                    </div>
                    <h3 class="purpose-card__title">International Advocacy</h3>
                    <p class="purpose-card__desc">
                        Representing the profession in global forums like the UN Economic and Social Council (ECOSOC), advocating for social welfare, dignity, and human rights.
                    </p>
                </div>
                <div class="purpose-card__footer">
                    <a href="{{ url('/about/representation') }}" class="purpose-card__link">
                        Learn More &rarr;
                    </a>
                </div>
            </div>

            {{-- Card 3: Academic Collaboration --}}
            <div class="purpose-card">
                <div class="purpose-card__body">
                    <div class="purpose-icon-box purpose-icon-box--blue" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m11 17 2 2a1 1 0 0 0 1.4 0l4.3-4.3a1 1 0 0 0 0-1.4L16 11l-4 4-2-2-3 3"/>
                            <path d="M7 13 4.9 15.1a1 1 0 0 0 0 1.4l4.3 4.3c.4.4 1 .4 1.4 0L13 18"/>
                            <path d="m14 6 2.5 2.5a2.5 2.5 0 0 1 0 3.5L12 16"/>
                            <path d="M18 2 9.5 10.5"/>
                        </svg>
                    </div>
                    <h3 class="purpose-card__title">Academic Collaboration</h3>
                    <p class="purpose-card__desc">
                        Fostering cross-border research partnerships, faculty exchanges, and regional networks between educators in the Global North and Global South.
                    </p>
                </div>
                <div class="purpose-card__footer">
                    <a href="{{ url('/regions') }}" class="purpose-card__link">
                        Learn More &rarr;
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
