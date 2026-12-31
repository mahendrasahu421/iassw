@extends('frontend.projects.layout')

@section('project_content')
    <div class="rd-wrap">
        @if($directory === 'funded-projects')
            <section class="rd-intro">
                <div>
                    <p class="rd-kicker">International Small-Grants Program</p>
                    <h2>Catalyzing Cross-National Social Work Scholarship</h2>
                    <p class="rd-lead">IASSW brings educators, researchers and communities together across countries to advance social work education, curriculum innovation and human rights.</p>
                    <dl class="rd-stats">
                        <div><dt>2+ countries</dt><dd>Cross-national project teams</dd></div>
                        <div><dt>Peer-reviewed</dt><dd>International Projects &amp; Research Committees</dd></div>
                        <div><dt>Open outputs</dt><dd>Curriculum toolkits, briefs and publications</dd></div>
                    </dl>
                </div>
                @if($grantCall)
                    @include('frontend.projects.checklist', ['requirements' => $grantCall['checklist'] ?? ''])
                @endif
            </section>
        @elseif($directory === 'other-projects' && $highlights->isNotEmpty())
            <section class="rd-highlights" aria-label="Featured collaborations">
                @foreach($highlights as $slug => $highlight)
                    <div><p class="rd-kicker">{{ $highlight['scope'] }}</p><h2>{{ $highlight['title'] }}</h2><p>{{ $highlight['summary'] }}</p>
                        <a class="rd-text-link" href="{{ route('research-projects.directory', [$directory, $slug]) }}">View project details →</a></div>
                @endforeach
            </section>
        @endif
        <section id="directory" aria-labelledby="directory-title">
            <div class="rd-toolbar">
                <h2 id="directory-title">{{ $section['heading'] }}</h2>
                <nav class="rd-filters" aria-label="Filter projects">
                    @foreach($filters as $value => $label)
                        <a href="{{ route('research-projects.directory', ['directory' => $directory] + ($value === 'all' ? [] : ['filter' => $value])) }}#directory"
                           @if($filter === $value) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
            </div>
            <div class="rd-grid">
                @forelse($projects as $slug => $item)
                    <article class="rd-card">
                        @include('frontend.projects.cover', ['project' => $item])
                        <div class="rd-card-body">
                            <p class="rd-scope">{{ $item['scope'] }}</p>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['summary'] }}</p>
                        </div>
                        <a class="rd-card-link" href="{{ route('research-projects.directory', [$directory, $slug]) }}"
                           aria-label="View project details for {{ $item['title'] }}">View project details <span aria-hidden="true">→</span></a>
                    </article>
                @empty
                    <p class="rd-empty">No projects with this status. <a href="{{ route('research-projects.directory', $directory) }}#directory">View all projects</a></p>
                @endforelse
            </div>
        </section>
    </div>
    <section class="rd-band">
        <h2>Explore Research. Inspire Change.</h2>
        <p>Discover more collaborations across social work education and research.</p>
        <div>
            @foreach($sections as $key => $entry)
                @if($key !== $directory)
                    <a class="rd-button" href="{{ route('research-projects.directory', $key) }}">{{ $key === 'other-projects' ? 'Other Projects' : $entry['name'] }} →</a>
                @endif
            @endforeach
        </div>
    </section>
@endsection
