<div class="rd-cover" style="--rd-colors: {{ $project['colors'] }}">
    @if(!empty($project['image']))
        <img class="rd-cover-image" src="{{ \App\Models\Content::img($project['image']) }}" alt="">
    @endif
    @if($project['cycle'])
        <span class="rd-cycle">{{ $project['cycle'] }}</span>
    @endif
    <span class="rd-status">{{ $project['status'] }}</span>
</div>
