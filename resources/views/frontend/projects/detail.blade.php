@extends('frontend.projects.layout')

@section('project_content')
    <div class="rd-wrap rd-detail">
        <article>
            @include('frontend.projects.cover')
            <h2>Project overview</h2>
            <p class="rd-lead" style="white-space: pre-line">{{ ($project['overview'] ?? '') ?: $project['summary'] }}</p>
            @if(!empty($project['checklist']))
                @include('frontend.projects.checklist', ['requirements' => $project['checklist']])
            @endif
        </article>
        <aside class="rd-facts">
            <h2>Project details</h2>
            <dl>
                <dt>Status</dt><dd>{{ $project['status'] }}</dd>
                @if($project['cycle'])
                    <dt>Cycle / grant</dt><dd>{{ $project['cycle'] }}</dd>
                @endif
                <dt>Countries / scope</dt><dd>{{ $project['scope'] }}</dd>
                <dt>Collection</dt><dd>{{ $project['category'] === 'funded' ? 'IASSW Funded Projects' : 'Other Projects & Global Collaborations' }}</dd>
            </dl>
            <a class="rd-button" href="{{ route('research-projects.directory', $directory) }}#directory">← Back to projects</a>
        </aside>
    </div>
@endsection
