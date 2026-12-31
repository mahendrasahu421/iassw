@php
    $heroImgUrl = $imgUrl ?? asset('images/' . ($img ?? 'about-hero.svg'));
@endphp
<section class="site-hero phero {{ $cls ?? '' }}" style="--img:url('{{ $heroImgUrl }}')">
    <div class="in site-hero__frame">
        <h1>{{ $h1 ?? '' }}@isset($h1b)
            <em>{{ $h1b }}</em>
        @endisset
    </h1>
    <p>{{ $p }}</p>
    <div class="btns site-hero__actions">
        @foreach ($btns as $i => $b)
            <a class="cta {{ $i ? 'cta-w' : 'cta-o' }}" href="{{ $b[1] }}">{{ $b[0] }}</a>
        @endforeach
    </div>
</div>
</section>
