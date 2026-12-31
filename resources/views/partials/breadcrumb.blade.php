
@php
    $bcItems = $items ?? [];
    $bcBadge = $badge ?? null;
    $bcBadgeIcon = $badgeIcon ?? null;
    $bcBadgeHtml = $badgeHtml ?? null;
@endphp

<div class="about-breadcrumbs-strip">
    <div class="container about-breadcrumbs-inner">
        <ul class="about-breadcrumbs-list" aria-label="Breadcrumb">
            <li>
                <a href="{{ url('/') }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Home
                </a>
            </li>
            @foreach($bcItems as $bcIndex => $bcItem)
                @php
                    $isLast = $bcIndex === count($bcItems) - 1;
                    $bcLabel = $bcItem['label'] ?? '';
                    $bcUrl = $bcItem['url'] ?? null;
                @endphp
                @if($bcLabel !== '')
                    <li class="about-breadcrumbs-separator" aria-hidden="true">/</li>
                    @if(!$isLast && !empty($bcUrl))
                        <li>
                            <a href="{{ $bcUrl }}">{{ $bcLabel }}</a>
                        </li>
                    @else
                        <li class="about-breadcrumbs-current" aria-current="page">{{ \Illuminate\Support\Str::limit($bcLabel, 70) }}</li>
                    @endif
                @endif
            @endforeach
        </ul>

        @if(!empty($bcBadgeHtml))
            {!! $bcBadgeHtml !!}
        @elseif(!empty($bcBadge))
            <span class="about-breadcrumbs-badge">
                @if(!empty($bcBadgeIcon))<span>{{ $bcBadgeIcon }}</span>@endif
                {{ $bcBadge }}
            </span>
        @endif
    </div>
</div>
