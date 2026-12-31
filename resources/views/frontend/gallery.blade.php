@extends('layouts.master')
@section('title', 'Media Gallery — Images & Videos – IASSW AIETS')

@section('content')
<style>
  .gal-hero { background: linear-gradient(115deg, #0b2247 0%, #0c4c81 60%, #0284c7 100%); color: #fff; padding: 66px 20px 60px; }
  .gal-hero-inner { max-width: 1180px; margin: 0 auto; }
  .gal-hero h1 { margin: 0 0 10px; font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 800; color: #fff; }
  .gal-hero p { margin: 0; font-size: 1rem; color: rgba(226, 232, 240, 0.92); max-width: 720px; line-height: 1.6; }
  .gal-wrap { max-width: 1180px; margin: 0 auto; padding: 38px 20px 68px; }
  .gal-type-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 22px; padding-bottom: 18px; border-bottom: 1px solid #e2e8f0; }
  .gal-type-tabs { display: inline-flex; flex-wrap: wrap; gap: 8px; background: #f1f5f9; padding: 6px; border-radius: 12px; }
  .gal-type-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 9px; font-size: 0.92rem; font-weight: 700; text-decoration: none; color: #334155; transition: all 0.16s; }
  .gal-type-tab:hover { color: #0c4c81; background: rgba(255,255,255,0.6); }
  .gal-type-tab.active { background: #0c4c81; color: #fff; box-shadow: 0 4px 12px rgba(12, 76, 129, 0.25); }
  .gal-type-tab.active--video { background: #dc2626; color: #fff; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25); }
  .gal-count-pill { font-size: 0.76rem; padding: 2px 8px; border-radius: 999px; background: rgba(15, 23, 42, 0.1); }
  .gal-type-tab.active .gal-count-pill, .gal-type-tab.active--video .gal-count-pill { background: rgba(255, 255, 255, 0.24); color: #fff; }
  .gal-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 26px; }
  .gal-tab { padding: 7px 15px; border-radius: 999px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-size: 0.85rem; font-weight: 700; text-decoration: none; transition: all 0.15s; }
  .gal-tab.active, .gal-tab:hover { background: #0c4c81; color: #fff; border-color: #0c4c81; }
  .gal-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(275px, 1fr)); gap: 22px; }
  .gal-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05); cursor: pointer; transition: transform 0.18s, box-shadow 0.18s; }
  .gal-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12); }
  .gal-thumb { height: 210px; background: #0f172a; overflow: hidden; position: relative; }
  .gal-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
  .gal-card:hover .gal-thumb img { transform: scale(1.04); }
  .gal-type-badge { position: absolute; top: 10px; left: 10px; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; padding: 4px 10px; border-radius: 999px; color: #fff; background: rgba(2, 132, 199, 0.92); }
  .gal-type-badge--video { background: rgba(220, 38, 38, 0.92); }
  .gal-card-body { padding: 15px 16px; }
  .gal-cat { display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #0284c7; background: #e0f2fe; padding: 3px 9px; border-radius: 999px; margin-bottom: 7px; }
  .gal-title { margin: 0 0 4px; font-size: 1rem; font-weight: 700; color: #0f172a; }
  .gal-caption { margin: 0; font-size: 0.84rem; color: #475569; line-height: 1.5; }
  .gal-yt-section { margin-top: 52px; padding-top: 38px; border-top: 1px solid #e2e8f0; }
  .gal-yt-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px; margin-bottom: 24px; }
  .gal-yt-btn { display: inline-flex; align-items: center; gap: 8px; background: #dc2626; color: #fff; font-weight: 700; font-size: 0.88rem; padding: 10px 18px; border-radius: 8px; text-decoration: none; }
  .gal-yt-play { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.25); }
  .gal-yt-play span { width: 54px; height: 54px; border-radius: 50%; background: rgba(220, 38, 38, 0.92); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; box-shadow: 0 8px 20px rgba(0,0,0,0.3); }
  .gal-lightbox { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.88); z-index: 9999; display: none; align-items: center; justify-content: center; padding: 24px; }
  .gal-lightbox.open { display: flex; }
  .gal-lb-box { max-width: 940px; width: 100%; background: #fff; border-radius: 14px; overflow: hidden; position: relative; }
  .gal-lb-close { position: absolute; top: 12px; right: 12px; width: 36px; height: 36px; border-radius: 50%; border: none; background: rgba(15, 23, 42, 0.78); color: #fff; font-size: 1.2rem; cursor: pointer; z-index: 2; }
</style>

<section class="site-hero gal-hero">
  <div class="gal-hero-inner site-hero__frame">
    <h1>Media Gallery</h1>
    <p>Explore Images and Videos from IASSW World Conferences (SWESD), regional social work assemblies, international workshops, and official broadcasts from the IASSW YouTube Channel.</p>
  </div>
</section>

@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Media Gallery'],
    ],
    'badge' => 'Images & Videos',
    'badgeIcon' => '🖼️',
])

<div class="gal-wrap">
  <!-- Primary Media Type Switcher: All / Images / Videos -->
  <div class="gal-type-bar">
    <div class="gal-type-tabs">
      <a href="{{ url('/gallery?type=all' . ($selectedCategory !== 'all' ? '&category=' . urlencode($selectedCategory) : '')) }}"
         class="gal-type-tab {{ $selectedType === 'all' ? 'active' : '' }}">
        All Media <span class="gal-count-pill">{{ $imagesCount + $videosCount }}</span>
      </a>
      <a href="{{ url('/gallery?type=image' . ($selectedCategory !== 'all' ? '&category=' . urlencode($selectedCategory) : '')) }}"
         class="gal-type-tab {{ $selectedType === 'image' ? 'active' : '' }}">
        &#128247; Images <span class="gal-count-pill">{{ $imagesCount }}</span>
      </a>
      <a href="{{ url('/gallery?type=video' . ($selectedCategory !== 'all' ? '&category=' . urlencode($selectedCategory) : '')) }}"
         class="gal-type-tab {{ $selectedType === 'video' ? 'active--video' : '' }}">
        &#9654; Videos <span class="gal-count-pill">{{ $videosCount }}</span>
      </a>
    </div>

    <a href="{{ $youtubeChannelUrl }}" target="_blank" rel="noopener" class="gal-yt-btn">
      &#9654; IASSW YouTube Channel
    </a>
  </div>

  <!-- Category Filter Tabs (Dynamic from Gallery Categories Master) -->
  <div class="gal-tabs">
    <a href="{{ url('/gallery?type=' . $selectedType) }}" class="gal-tab {{ $selectedCategory === 'all' ? 'active' : '' }}">All Categories</a>
    @foreach($categories as $cat)
      <a href="{{ url('/gallery?type=' . $selectedType . '&category=' . urlencode($cat)) }}" class="gal-tab {{ $selectedCategory === $cat ? 'active' : '' }}">{{ $cat }}</a>
    @endforeach
  </div>

  <!-- Uploaded Images & Videos Grid -->
  @if($items->isNotEmpty())
    <div class="gal-grid">
      @foreach($items as $item)
        @if($item->is_video)
          <div class="gal-card" onclick="openVideoModal('{{ e($item->video_play_url) }}', '{{ e(addslashes($item->title)) }}', '{{ e(addslashes($item->caption ?? '')) }}', {{ $item->is_embed_video ? 'true' : 'false' }})">
            <div class="gal-thumb">
              <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
              <span class="gal-type-badge gal-type-badge--video">Video</span>
              <div class="gal-yt-play"><span>&#9654;</span></div>
            </div>
            <div class="gal-card-body">
              <span class="gal-cat">{{ $item->category }}</span>
              <h3 class="gal-title">{{ $item->title }}</h3>
              @if($item->caption)
                <p class="gal-caption">{{ \Illuminate\Support\Str::limit($item->caption, 95) }}</p>
              @endif
              @if($item->event_date)
                <div style="font-size:0.76rem;color:#64748b;margin-top:6px;">{{ $item->event_date->format('d/m/y') }}</div>
              @endif
            </div>
          </div>
        @else
          <div class="gal-card" onclick="openPhotoLightbox('{{ e($item->image_url) }}', '{{ e(addslashes($item->title)) }}', '{{ e(addslashes($item->caption ?? '')) }}')">
            <div class="gal-thumb">
              <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
              <span class="gal-type-badge">Image</span>
            </div>
            <div class="gal-card-body">
              <span class="gal-cat">{{ $item->category }}</span>
              <h3 class="gal-title">{{ $item->title }}</h3>
              @if($item->caption)
                <p class="gal-caption">{{ \Illuminate\Support\Str::limit($item->caption, 95) }}</p>
              @endif
              @if($item->event_date)
                <div style="font-size:0.76rem;color:#64748b;margin-top:6px;">{{ $item->event_date->format('d/m/y') }}</div>
              @endif
            </div>
          </div>
        @endif
      @endforeach
    </div>

    @if($items->hasPages())
      {{ $items->links('partials.pagination') }}
    @endif
  @elseif($selectedType === 'image' || ($selectedType === 'all' && empty($youtubeVideos)))
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:48px 24px;text-align:center;color:#64748b;">
      <h3 style="margin:0 0 8px;color:#0f172a;">
        {{ $selectedType === 'image' ? 'Images Coming Soon' : 'Media Gallery Coming Soon' }}
      </h3>
      <p style="margin:0;">Conference and event media uploaded by the IASSW Secretariat will appear here.</p>
    </div>
  @endif

  <!-- YouTube Channel Videos Section (Shown in All Media & Videos tabs) -->
  @if($selectedType !== 'image')
  <section class="gal-yt-section" style="{{ ($selectedType === 'video' && $items->isEmpty()) ? 'margin-top:8px;padding-top:0;border-top:none;' : '' }}">
    <div class="gal-yt-head">
      <div>
        <h2 style="margin:0 0 4px;font-size:1.6rem;font-weight:800;color:#0c4c81;">IASSW Official YouTube Videos</h2>
        <p style="margin:0;color:#475569;font-size:0.92rem;">Recorded global webinars, keynote lectures, and regional dialogues streamed from the official IASSW YouTube channel.</p>
      </div>
      <a href="{{ $youtubeChannelUrl }}" target="_blank" rel="noopener" class="gal-yt-btn">
        &#9654; Visit YouTube Channel
      </a>
    </div>

    @if(!empty($youtubeVideos))
      <div class="gal-grid">
        @foreach($youtubeVideos as $vid)
          <div class="gal-card" onclick="openVideoModal('{{ e($vid['embed_url']) }}', '{{ e(addslashes($vid['title'])) }}', '{{ e(addslashes($vid['description'] ?? '')) }}', true)">
            <div class="gal-thumb">
              <img src="{{ $vid['thumbnail'] }}" alt="{{ $vid['title'] }}" loading="lazy">
              <span class="gal-type-badge gal-type-badge--video">YouTube</span>
              <div class="gal-yt-play"><span>&#9654;</span></div>
            </div>
            <div class="gal-card-body">
              <span class="gal-cat" style="background:#fee2e2;color:#b91c1c;">YouTube Video</span>
              <h3 class="gal-title">{{ $vid['title'] }}</h3>
              @if(!empty($vid['description']))
                <p class="gal-caption">{{ $vid['description'] }}</p>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:34px 24px;text-align:center;">
        <p style="margin:0 0 14px;color:#475569;font-size:0.95rem;">
          @if(!empty($youtubeChannelId))
            Latest videos from YouTube Channel <code>{{ $youtubeChannelId }}</code> will load automatically.
          @else
            Configure your official <strong>YouTube Channel ID</strong> in Admin &rarr; Media Gallery to stream videos automatically here.
          @endif
        </p>
        <a href="{{ $youtubeChannelUrl }}" target="_blank" rel="noopener" class="gal-yt-btn">&#9654; Open IASSW on YouTube</a>
      </div>
    @endif
  </section>
  @endif
</div>

<!-- Lightbox / Video Player Modal -->
<div class="gal-lightbox" id="galLightbox" onclick="closeGalLightbox(event)">
  <div class="gal-lb-box" onclick="event.stopPropagation()">
    <button type="button" class="gal-lb-close" onclick="closeGalLightbox()">&times;</button>
    <div id="galLbMedia"></div>
    <div style="padding:16px 20px;">
      <h4 id="galLbTitle" style="margin:0 0 4px;font-weight:800;color:#0f172a;"></h4>
      <p id="galLbCaption" style="margin:0;font-size:0.88rem;color:#475569;"></p>
    </div>
  </div>
</div>

<script>
function openPhotoLightbox(src, title, caption) {
  document.getElementById('galLbMedia').innerHTML = '<img src="' + src + '" style="width:100%;max-height:72vh;object-fit:contain;background:#0f172a;display:block;">';
  document.getElementById('galLbTitle').textContent = title;
  document.getElementById('galLbCaption').textContent = caption || '';
  document.getElementById('galLightbox').classList.add('open');
}
function openVideoModal(playUrl, title, caption, isEmbed) {
  if (isEmbed) {
    const sep = playUrl.includes('?') ? '&' : '?';
    document.getElementById('galLbMedia').innerHTML = '<div style="position:relative;padding-bottom:56.25%;height:0;background:#000;"><iframe src="' + playUrl + sep + 'autoplay=1" style="position:absolute;inset:0;width:100%;height:100%;border:0;" allowfullscreen allow="autoplay; encrypted-media"></iframe></div>';
  } else {
    document.getElementById('galLbMedia').innerHTML = '<video src="' + playUrl + '" controls autoplay style="width:100%;max-height:72vh;background:#000;display:block;"></video>';
  }
  document.getElementById('galLbTitle').textContent = title;
  document.getElementById('galLbCaption').textContent = caption || '';
  document.getElementById('galLightbox').classList.add('open');
}
function closeGalLightbox() {
  document.getElementById('galLightbox').classList.remove('open');
  document.getElementById('galLbMedia').innerHTML = '';
}
document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeGalLightbox(); });
</script>
@endsection
