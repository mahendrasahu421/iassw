@php
    $filterBaseUrl = $filterBaseUrl ?? url('/news-events');
    $filterAnchor = $filterAnchor ?? '#news';
    $selectedCat = strtolower(trim((string) ($selectedCategory ?? 'all')));
    $categories = collect($activeCategories ?? []);

    $primaryCats = $categories->take(4)->values();
    $moreCats = $categories->slice(4)->values();
    $isMoreSelected = $moreCats->contains(fn ($c) => strtolower((string) $c->slug) === $selectedCat);
    $buildCatUrl = function (string $slug) use ($filterBaseUrl, $filterAnchor) {
        $sep = str_contains($filterBaseUrl, '?') ? '&' : '?';
        return $filterBaseUrl . $sep . 'category=' . urlencode($slug) . $filterAnchor;
    };
@endphp

<div class="news-sec-filters-wrap">
    <div class="news-sec-filters">
        <a href="{{ $buildCatUrl('all') }}"
            class="news-sec-filter-btn {{ $selectedCat === '' || $selectedCat === 'all' ? 'active' : '' }}">
            All News
        </a>
        @foreach ($primaryCats as $cat)
            <a href="{{ $buildCatUrl($cat->slug) }}"
                class="news-sec-filter-btn {{ $selectedCat === strtolower($cat->slug) ? 'active' : '' }}">
                {{ $cat->name }}
            </a>
        @endforeach
        @if ($moreCats->isNotEmpty())
            <select class="news-sec-filter-select {{ $isMoreSelected ? 'active' : '' }}"
                aria-label="More news categories"
                onchange="if(this.value){ window.location.href = this.value; }">
                <option value="{{ $buildCatUrl('all') }}" {{ !$isMoreSelected ? 'selected' : '' }}>
                    More ({{ $moreCats->count() }})
                </option>
                @foreach ($moreCats as $cat)
                    <option value="{{ $buildCatUrl($cat->slug) }}"
                        {{ $selectedCat === strtolower($cat->slug) ? 'selected' : '' }}>
                        {{ $cat->name }} ({{ $cat->live_posts }})
                    </option>
                @endforeach
            </select>
        @endif
    </div>
</div>
