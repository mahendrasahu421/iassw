@extends('frontend.region-detail')

@section('region_resources')
    {{-- Regional Membership & Stats Card --}}
    <article class="rd-card">
        <span class="rd-pill">Regional Membership</span>
        <h2 class="rd-card-title">Scale &amp; Reach Across Asia-Pacific</h2>
        <p class="rd-lead">
            Operating in close partnership with the International Association of Schools of Social Work (IASSW), <strong>APASWE</strong> serves as the regional representative body facilitating cross-national collaboration among schools of social work, educators, researchers, and field practitioners.
        </p>

        <div class="rd-subgrid-2">
            <div class="rd-mini-card" style="background:linear-gradient(135deg,#e0f2fe 0%,#f0f9ff 100%);border-color:#bae6fd;">
                <div class="rd-stat-num">~283</div>
                <h3>Member Schools</h3>
                <p>Accredited universities and tertiary social work education institutions across the Asia-Pacific Rim.</p>
            </div>

            <div class="rd-mini-card" style="background:linear-gradient(135deg,#fef9c3 0%,#fffbeb 100%);border-color:#fde68a;">
                <div class="rd-stat-num" style="color:#a16207;">~20</div>
                <h3>Countries &amp; Regions</h3>
                <p>Diverse cultural, linguistic, and socio-economic contexts united by shared professional standards.</p>
            </div>
        </div>
    </article>

    {{-- Regional Objectives & Priorities Card --}}
    <article class="rd-card rd-card--tint">
        <span class="rd-pill rd-pill--white">Strategic Priorities</span>
        <h2 class="rd-card-title">Regional Objectives &amp; Priorities</h2>

        <div class="rd-subgrid-2">
            <div class="rd-mini-card" style="background:#ffffff;">
                <div class="rd-mini-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <h3>Curriculum Development</h3>
                <p>Enhancing social work curricula to address regional challenges such as poverty, urbanisation, climate resilience, and disaster response.</p>
            </div>

            <div class="rd-mini-card" style="background:#ffffff;">
                <div class="rd-mini-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Faculty &amp; Student Exchange</h3>
                <p>Promoting academic mobility, joint research seminars, capacity-building workshops, and knowledge sharing among regional institutions.</p>
            </div>
        </div>
    </article>
@endsection
