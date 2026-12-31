<aside class="rd-checklist">
    <h3>{{ $requirements ? 'Eligibility & Proposal Checklist' : 'Open grant call' }}</h3>
    @if($requirements)
    <ul>
        @foreach(preg_split('/\R/u', trim($requirements), -1, PREG_SPLIT_NO_EMPTY) as $line)
            <li>{{ $line }}</li>
        @endforeach
    </ul>
    @endif
    @isset($grantCall)
        <a class="rd-button" href="{{ route('research-projects.directory', ['funded-projects', $grantCall['slug']]) }}">{{ $grantCall['cycle'] ?: $grantCall['title'] }} <span aria-hidden="true">→</span></a>
    @endisset
</aside>
