<div class="sh {{ is_string($c ?? null) ? $c : '' }}">
    <div>
        @if(isset($pill) && is_string($pill))
            <span class="pill">{{ $pill }}</span>
        @endif
        <h2>{{ is_string($h ?? null) ? $h : '' }}</h2>
        @if(isset($p) && is_string($p))
            <p>{{ $p }}</p>
        @endif
    </div>
    @if(isset($all) && is_array($all))
        <a class="vall" href="{{ $all[1] ?? '#' }}">{{ $all[0] }} &rarr;</a>
    @endif
</div>
