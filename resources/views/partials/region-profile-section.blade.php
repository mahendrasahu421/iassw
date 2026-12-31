{{-- Reusable Dynamic Regional Association & Leadership Profile Card --}}
@php
    $rpData = $regionRecord->data ?? [];
    $rpAbbr = trim((string) ($rpData['abbr'] ?? ''));
    $rpTitle = trim((string) ($rpData['title'] ?? ''));
    $rpSubtitle = trim((string) ($rpData['subtitle'] ?? ''));
    $rpTextRaw = (string) ($rpData['text'] ?? '');
    $rpTextClean = trim(html_entity_decode(strip_tags($rpTextRaw), ENT_QUOTES, 'UTF-8'));
    $rpLogo = !empty($rpData['logo']) ? \App\Models\Content::img($rpData['logo']) : null;
    $rpPresName = trim((string) ($rpData['president_name'] ?? ''));
    $rpPresAffil = trim((string) ($rpData['president_affiliation'] ?? ''));
    $rpPresBio = trim(html_entity_decode(strip_tags((string) ($rpData['president_bio'] ?? '')), ENT_QUOTES, 'UTF-8'));
    $rpPresPhoto = !empty($rpData['president_photo']) ? \App\Models\Content::img($rpData['president_photo']) : null;
    $rpWebsite = trim((string) ($rpData['website_url'] ?? ''));
    $rpPageUrl = !empty($rpData['page_url']) ? url($rpData['page_url']) : null;
    $rpNotes = trim((string) ($rpData['notes'] ?? ''));
    $rpBadge = trim((string) ($rpData['badge'] ?? ''));
    $rpEsTitle = trim((string) ($rpData['spanish_title'] ?? ''));
    $rpEsSub = trim((string) ($rpData['spanish_subtitle'] ?? ''));
    $rpEsText = trim(html_entity_decode(strip_tags((string) ($rpData['spanish_text'] ?? '')), ENT_QUOTES, 'UTF-8'));
    $rpEsPres = trim((string) ($rpData['spanish_president'] ?? ''));
    $rpCompact = !empty($compact);
@endphp

<div class="rprof-card {{ $rpCompact ? 'rprof-card--compact' : '' }}" id="profile-{{ strtolower($rpAbbr ?: $regionRecord->id) }}">
    <div class="rprof-top">
        <div class="rprof-brand">
            @if ($rpLogo)
                <div class="rprof-logo-box">
                    <img src="{{ $rpLogo }}" alt="{{ $rpAbbr ?: $rpTitle }} Logo" loading="lazy">
                </div>
            @endif
            <div class="rprof-headings">
                <div class="rprof-pills">
                    @if ($rpAbbr !== '')
                        <span class="rprof-pill rprof-pill--primary">{{ $rpAbbr }}</span>
                    @endif
                    @if ($rpBadge !== '')
                        <span class="rprof-pill rprof-pill--soft">{{ $rpBadge }}</span>
                    @endif
                </div>
                <h3 class="rprof-title">{{ $rpTitle }}</h3>
                @if ($rpSubtitle !== '')
                    <div class="rprof-subtitle">{{ $rpSubtitle }}</div>
                @endif
            </div>
        </div>

        @if ($rpPresName !== '' || $rpPresPhoto)
            <div class="rprof-president">
                @if ($rpPresPhoto)
                    <img src="{{ $rpPresPhoto }}" alt="{{ $rpPresName ?: $rpAbbr . ' President' }}" class="rprof-pres-photo" loading="lazy">
                @else
                    <div class="rprof-pres-placeholder" aria-hidden="true">
                        {{ strtoupper(substr($rpPresName ?: 'P', 0, 1)) }}
                    </div>
                @endif
                <div class="rprof-pres-info">
                    <span class="rprof-pres-role">Regional President</span>
                    @if ($rpPresName !== '')
                        <div class="rprof-pres-name">{{ $rpPresName }}</div>
                    @endif
                    @if ($rpPresAffil !== '')
                        <div class="rprof-pres-affil">{{ $rpPresAffil }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    @if ($rpTextClean !== '' && empty($hideIntro))
        <div class="rprof-body">
            <p class="rprof-text">{{ $rpTextClean }}</p>
            @if ($rpPresBio !== '')
                <p class="rprof-pres-bio">{{ $rpPresBio }}</p>
            @endif
        </div>
    @endif

    @if ($rpEsText !== '' || $rpEsTitle !== '')
        <details class="rprof-es" lang="es">
            <summary>Español &mdash; {{ $rpEsTitle ?: $rpAbbr }}</summary>
            <div class="rprof-es-body">
                @if ($rpEsSub !== '')
                    <div class="rprof-es-sub">{{ $rpEsSub }}</div>
                @endif
                @if ($rpEsText !== '')
                    <p>{{ $rpEsText }}</p>
                @endif
                @if ($rpEsPres !== '')
                    <p class="rprof-es-pres"><strong>Presidencia:</strong> {{ $rpEsPres }}</p>
                @endif
            </div>
        </details>
    @endif

    <div class="rprof-foot">
        <div class="rprof-meta-note">
            @if ($rpNotes !== '')
                <span>{{ $rpNotes }}</span>
            @endif
        </div>
        <div class="rprof-actions">
            @if ($rpWebsite !== '')
                <a href="{{ $rpWebsite }}" target="_blank" rel="noopener noreferrer" class="rprof-btn rprof-btn--outline">
                    <span>Visit Regional Website</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                </a>
            @else
                <span class="rprof-no-web">Regional website coming soon</span>
            @endif

            @if (!empty($showExploreLink) && $rpPageUrl)
                <a href="{{ $rpPageUrl }}" class="rprof-btn rprof-btn--primary">
                    <span>{{ $rpData['link'] ?? ('Explore ' . ($rpAbbr ?: 'Region')) }}</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            @endif
        </div>
    </div>
</div>
