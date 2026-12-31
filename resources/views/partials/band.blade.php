<section class="band" style="background-image: url('{{ asset('images/member-banner-map.png') }}');">
    <div class="band__inner">
        @if (!empty($small))
            <span class="band__badge">{{ $small }}</span>
        @endif
        <h2>{{ $h }}</h2>
        <p>{{ $p }}</p>
        <div class="btns">
            @foreach ($btns as $i => $b)
                <a class="{{ $i === 0 ? 'band-btn--cyan' : 'band-btn--gold' }}" href="{{ $b[1] ?? '#' }}">
                    {{ $b[0] }}
                </a>
            @endforeach
        </div>
    </div>
</section>
