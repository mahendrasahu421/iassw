@push('styles')
    <link rel="stylesheet" href="{{ asset('css/hero-slider.css') }}">
@endpush

<section class="site-hero hhero" id="{{ $heroId }}" data-hero-slider data-autoplay="{{ $autoplay ?? true ? '1' : '0' }}"
    data-interval="{{ $interval ?? 5500 }}">
    <div class="hhero-slides">
        @foreach ($heroFrames as $idx => $frame)
            <div class="hhero-slide {{ $idx === 0 ? 'is-active' : '' }}" data-slide-idx="{{ $idx }}">
                @if ($frame['media_type'] === 'video' && ($frame['video_source_url'] || $frame['youtube_id']))
                    @if ($frame['youtube_id'])
                        <div class="hhero-bg-img"
                            style="background-image: url('{{ $frame['image_url'] ?: 'https://i.ytimg.com/vi/' . $frame['youtube_id'] . '/maxresdefault.jpg' }}');">
                        </div>
                        <div class="hhero-bg-yt-wrap">
                            <iframe
                                src="https://www.youtube-nocookie.com/embed/{{ $frame['youtube_id'] }}?autoplay=1&mute=1&loop=1&playlist={{ $frame['youtube_id'] }}&controls=0&showinfo=0&rel=0&modestbranding=1&playsinline=1"
                                allow="autoplay; encrypted-media" title="{{ $frame['title'] }}"></iframe>
                        </div>
                    @else
                        <video class="hhero-bg-video js-hero-video" autoplay muted loop playsinline
                            @if ($frame['image_url']) poster="{{ $frame['image_url'] }}" @endif>
                            <source src="{{ $frame['video_source_url'] }}" type="video/mp4">
                        </video>
                        <div class="hhero-vctrl">
                            <button type="button" class="hhero-vbtn js-hero-mute" aria-label="Toggle Sound">🔇
                                Unmute</button>
                            <button type="button" class="hhero-vbtn js-hero-play" aria-label="Pause Video">⏸
                                Pause</button>
                        </div>
                    @endif
                @else
                    <div class="hhero-bg-img" style="background-image: url('{{ $frame['image_url'] }}');"></div>
                @endif

                <div class="hhero-overlay"></div>

                <div class="hhero-inner site-hero__frame">
                    @if (!empty($frame['badge_text']))
                        <div class="hhero-badge site-hero__badge">{{ $frame['badge_text'] }}</div>
                    @endif

                    <h1>
                        {{ $frame['title'] }}
                        @if (!empty($frame['title_highlight']))
                            <span>{{ $frame['title_highlight'] }}</span>
                        @endif
                    </h1>

                    @if (!empty($frame['subtitle']))
                        <p>{{ $frame['subtitle'] }}</p>
                    @endif

                    <div class="btns site-hero__actions">
                        @if (!empty($frame['primary_btn_text']))
                            <a class="cta cta-o"
                                href="{{ url($frame['primary_btn_url'] ?: '/about') }}">{{ $frame['primary_btn_text'] }}</a>
                        @endif
                        @if (!empty($frame['secondary_btn_text']))
                            <a class="cta cta-w"
                                href="{{ url($frame['secondary_btn_url'] ?: '/members') }}">{{ $frame['secondary_btn_text'] }}</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if (count($heroFrames) > 1)
        <button type="button" class="hhero-arrow hhero-arrow--prev" aria-label="Previous slide">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6" />
            </svg>
        </button>
        <button type="button" class="hhero-arrow hhero-arrow--next" aria-label="Next slide">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6" />
            </svg>
        </button>
        <div class="hhero-dots" role="tablist" aria-label="Hero slides">
            @foreach ($heroFrames as $idx => $frame)
                <button type="button" class="hhero-dot {{ $idx === 0 ? 'is-active' : '' }}"
                    data-go="{{ $idx }}" aria-label="Go to slide {{ $idx + 1 }}"></button>
            @endforeach
        </div>
    @endif
</section>

@push('scripts')
    <script src="{{ asset('js/hero-slider.js') }}"></script>
@endpush
