{{-- ============ SECTION 2: WHO WE ARE (FIGMA DESIGN) ============ --}}
<section class="sec sec--who-we-are" id="who" style="background: #ffffff; padding: 70px 0 80px;">
    <div class="wrap">
        <div class="who-we-are-grid">
            
            {{-- Left Content Column --}}
            <div class="who-we-are-content">
                {{-- Pill Badge --}}
                <span class="who-pill-gold">
                    Global Association
                </span>

                {{-- Main Headline --}}
                <h2 class="who-we-are-title">
                    Promoting Excellence in Social Work<br>Education, Research &amp; Scholarship
                </h2>

                {{-- Paragraph 1 (Official Antoinette Opening Paragraph) --}}
                <p class="who-we-are-desc">
                    Founded in 1928, the International Association of Schools of Social Work (IASSW) is a global organisation of schools of social work and educators that promotes excellence in social work education, research and scholarship, and fosters collaboration across regions.
                </p>

                {{-- Paragraph 2 --}}
                <p class="who-we-are-desc" style="margin-bottom: 28px;">
                    Having represented the interests of social work education and the values of the profession globally for almost 100 years, IASSW connects schools of social work and educators across all five regions—Africa, Asia-Pacific, Europe, Latin America, and North America and the Caribbean—to advance quality education, human rights, and international collaboration.
                </p>

                {{-- Stat Highlights --}}
                <div class="who-stats-row">
                    {{-- Stat 1: Almost 100 Years --}}
                    <div class="who-stat-item who-stat-item--blue">
                        <div class="who-stat-num">Since 1928</div>
                        <div class="who-stat-label">ALMOST 100 YEARS OF LEADERSHIP</div>
                    </div>

                    {{-- Stat 2: 5 Regions --}}
                    <div class="who-stat-item who-stat-item--gold">
                        <div class="who-stat-num">5 Regions</div>
                        <div class="who-stat-label">GLOBAL ACADEMIC NETWORK</div>
                    </div>
                </div>
            </div>

            {{-- Right Media Card Column --}}
            <div class="who-we-are-card">
                <img src="{{ asset('images/who-globe-optimized.png') }}" 
                     alt="International Collaboration - World Social Work Conference" 
                     loading="lazy" />
                
                {{-- Bottom Gradient Caption --}}
                <div class="who-we-are-caption">
                    <h4>International Collaboration</h4>
                    <p>Educators convening at the World Social Work Conference</p>
                </div>
            </div>

        </div>
    </div>
</section>
