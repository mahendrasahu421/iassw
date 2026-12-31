@extends('frontend.region-detail')

@section('region_resources')
    {{-- Mission & Values Card --}}
    <article class="rd-card">
        <span class="rd-pill">Mission &amp; Values</span>
        <h2 class="rd-card-title">Advancing Social Work Education Across Africa</h2>
        <p class="rd-lead">
            Under the leadership of President <strong>{{ $region['president_name'] }}</strong>, ASSWA collaborates closely with IASSW and partner institutions to address continental developmental challenges, promote indigenous knowledges, and elevate the standard of social service delivery across African nations.
        </p>

        <div class="rd-subgrid-2">
            <div class="rd-mini-card">
                <div class="rd-mini-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                </div>
                <h3>Core Mission</h3>
                <p>Advance social work education, training, and collaborative research across all African member institutions.</p>
            </div>

            <div class="rd-mini-card">
                <div class="rd-mini-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2.5 5.5a2.5 2.5 0 0 0 5 0L5 7z"/><path d="M19 7l-2.5 5.5a2.5 2.5 0 0 0 5 0L19 7z"/><path d="M8 21h8"/></svg>
                </div>
                <h3>Values &amp; Rights</h3>
                <p>Rooted in human dignity, equity, social justice, decolonial scholarship, and community-led development.</p>
            </div>
        </div>
    </article>

    {{-- Official Statement Callout Card --}}
    <article class="rd-card rd-card--tint">
        <span class="rd-pill rd-pill--white">Official Statement</span>
        <h2 class="rd-card-title">Statement on Xenophobia and Treatment of Migrants in South Africa</h2>
        <div class="rd-statement-box">
            <p class="rd-lead" style="margin-bottom:0;">
                ASSWA issued a definitive statement addressing xenophobia and the treatment of migrants in South Africa, emphasising three core humanitarian and professional commitments:
            </p>
            <ul class="rd-statement-list">
                <li><strong>Affirming Dignity and Rights:</strong> Upholding the inherent dignity and fundamental human rights of all people regardless of nationality, legal status, or country of origin.</li>
                <li><strong>Addressing Socio-Economic Realities:</strong> Acknowledging real economic and social pressures within host communities without accepting them as justification for human rights violations or violence.</li>
                <li><strong>Call to Action:</strong> Calling proactively upon social work educators, governments, policymakers, and civil society organisations to promote anti-xenophobia education and address the root causes of migration collaboratively.</li>
            </ul>
        </div>
    </article>

    {{-- Join the Global Network CTA Card --}}
    <article class="rd-card" style="background:linear-gradient(120deg,#0c4c81 0%,#12366e 100%);color:#fff;border:none;">
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:18px;">
            <div style="max-width:520px;">
                <span class="rd-hero-pill rd-hero-pill--gold" style="margin-bottom:10px;">Institutional Outreach</span>
                <h2 class="rd-card-title" style="color:#fff;margin-bottom:8px;">Connect with the ASSWA Network</h2>
                <p style="margin:0;color:rgba(241,245,249,0.92);font-size:0.95rem;line-height:1.6;">
                    Link your institution or social work programme with ASSWA and IASSW to access international research grants, conferences, and curriculum resources.
                </p>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                <a href="mailto:asasweiexco@gmail.com" class="rd-btn rd-btn--gold">Contact ASASWEI</a>
                <a href="{{ route('members.join') }}" class="rd-btn rd-btn--glass">Explore Membership</a>
            </div>
        </div>
    </article>
@endsection
