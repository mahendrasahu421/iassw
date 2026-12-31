@extends('backend.layouts.master')
@section('title', 'Media Gallery — Images & Videos')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">Media Gallery</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold"><i class="fa fa-photo-video text-primary me-2"></i>Media Gallery (Images &amp; Videos)</h3>
    <p class="text-muted small mb-0 mt-1">Manage Images, Videos, and the official IASSW YouTube Channel feed shown on <code>/gallery</code>.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.gallery-categories.index') }}" class="btn btn-outline-primary fw-semibold">
      <i class="fa fa-folder-open me-1"></i> Categories Master
    </a>
    <a href="{{ url('/gallery') }}" target="_blank" class="btn btn-outline-secondary fw-semibold">
      <i class="fa fa-external-link-alt me-1"></i> View Public Gallery
    </a>
    <a href="{{ route('admin.gallery.create', ['type' => 'image']) }}" class="btn btn-primary fw-semibold">
      <i class="fa fa-image me-1"></i> Add Image
    </a>
    <a href="{{ route('admin.gallery.create', ['type' => 'video']) }}" class="btn btn-danger fw-semibold">
      <i class="fa fa-video me-1"></i> Add Video
    </a>
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
    <i class="fa fa-check-circle me-2"></i>{{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<!-- Media Type Switcher: All / Images / Videos -->
<div class="card border-0 shadow-sm rounded-3 mb-4">
  <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="btn-group" role="group">
      <a href="{{ route('admin.gallery.index', ['type' => 'all', 'category' => $category]) }}"
         class="btn {{ $type === 'all' ? 'btn-dark fw-semibold' : 'btn-outline-secondary' }}">
        <i class="fa fa-th-large me-1"></i> All Media <span class="badge bg-light text-dark ms-1">{{ $counts['all'] }}</span>
      </a>
      <a href="{{ route('admin.gallery.index', ['type' => 'image', 'category' => $category]) }}"
         class="btn {{ $type === 'image' ? 'btn-primary fw-semibold' : 'btn-outline-secondary' }}">
        <i class="fa fa-image me-1"></i> Images <span class="badge bg-light text-dark ms-1">{{ $counts['images'] }}</span>
      </a>
      <a href="{{ route('admin.gallery.index', ['type' => 'video', 'category' => $category]) }}"
         class="btn {{ $type === 'video' ? 'btn-danger fw-semibold' : 'btn-outline-secondary' }}">
        <i class="fa fa-video me-1"></i> Videos <span class="badge bg-light text-dark ms-1">{{ $counts['videos'] }}</span>
      </a>
    </div>

    <div class="d-flex flex-wrap gap-1 align-items-center">
      <span class="small text-muted fw-semibold me-1">Category:</span>
      <a href="{{ route('admin.gallery.index', ['type' => $type]) }}"
         class="btn btn-sm {{ $category === 'all' ? 'btn-primary' : 'btn-light border' }}">All</a>
      @foreach($categories as $cat)
        <a href="{{ route('admin.gallery.index', ['type' => $type, 'category' => $cat]) }}"
           class="btn btn-sm {{ $category === $cat ? 'btn-primary' : 'btn-light border' }}">{{ $cat }}</a>
      @endforeach
    </div>
  </div>
</div>

@if($type !== 'image')
<!-- Official YouTube Channel ID & URL Configuration Card (Top of All Media & Videos) -->
<div class="card border-0 shadow-sm rounded-3 mb-4" style="border-left: 4px solid #dc2626 !important;">
  <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
    <h5 class="card-title fw-bold mb-0"><i class="fab fa-youtube text-danger me-2"></i>Official YouTube Channel Integration (Channel ID &amp; URL)</h5>
    <span class="badge {{ $youtubeChannelId ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border' }}">
      {{ $youtubeChannelId ? 'Connected: ' . $youtubeChannelId : 'Channel ID Not Set Yet' }}
    </span>
  </div>
  <div class="card-body p-4">
    <form method="POST" action="{{ route('admin.gallery.youtube') }}" class="row g-3 align-items-end">
      @csrf
      <input type="hidden" name="return_type" value="{{ $type }}">
      <div class="col-md-5">
        <label class="form-label fw-semibold small">YouTube Channel ID</label>
        <input type="text" name="youtube_channel_id" value="{{ old('youtube_channel_id', $youtubeChannelId) }}" class="form-control font-monospace" placeholder="e.g. UCxxxxxxxxxxxxxxxxxxxxxx">
        <small class="text-muted">Auto-pulls latest videos from your official YouTube channel into the Videos section on <code>/gallery</code>.</small>
      </div>
      <div class="col-md-5">
        <label class="form-label fw-semibold small">YouTube Channel URL</label>
        <input type="url" name="youtube_channel_url" value="{{ old('youtube_channel_url', $youtubeChannelUrl) }}" class="form-control" placeholder="https://www.youtube.com/@iassw">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-danger fw-semibold w-100">
          <i class="fa fa-save me-1"></i> Save YouTube
        </button>
      </div>
    </form>
  </div>
</div>
@endif

<!-- Media Grid -->
<div class="row g-3 mb-4">
  @forelse($items as $item)
    <div class="col-sm-6 col-md-4 col-lg-3">
      <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden">
        <div style="height: 175px; background: #0f172a; overflow: hidden; position: relative;">
          <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="width:100%;height:100%;object-fit:cover;opacity:{{ $item->is_video ? '0.86' : '1' }};">
          @if($item->is_video)
            <span class="badge bg-danger position-absolute top-0 start-0 m-2">
              <i class="fa fa-play me-1"></i> Video
            </span>
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;">
              <span style="width:44px;height:44px;border-radius:50%;background:rgba(220,38,38,0.92);color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(0,0,0,0.35);">
                <i class="fa fa-play"></i>
              </span>
            </div>
          @else
            <span class="badge bg-primary position-absolute top-0 start-0 m-2">
              <i class="fa fa-image me-1"></i> Image
            </span>
          @endif

          @if(!$item->is_active)
            <span class="badge bg-secondary position-absolute top-0 end-0 m-2">Hidden</span>
          @endif
        </div>
        <div class="card-body p-3">
          <span class="badge bg-primary-subtle text-primary mb-1" style="font-size: 10.5px;">{{ $item->category }}</span>
          <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $item->title }}">{{ $item->title }}</h6>
          @if($item->event_date)
            <div class="text-muted small mb-2">{{ $item->event_date->format('d/m/y') }}</div>
          @endif
          <div class="d-flex gap-2 mt-2">
            <a href="{{ route('admin.gallery.edit', $item->id) }}" class="btn btn-sm btn-outline-primary flex-grow-1">Edit</a>
            <form method="POST" action="{{ route('admin.gallery.destroy', $item->id) }}" data-confirm="Delete this media item?">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
            </form>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card border-0 shadow-sm p-5 text-center text-muted">
        <i class="fa fa-photo-video fa-3x opacity-25 mb-3"></i>
        <h5 class="fw-bold text-dark">
          @if($type === 'video') No Videos Added Yet
          @elseif($type === 'image') No Images Added Yet
          @else No Media Items Yet @endif
        </h5>
        <p class="small mb-3">Add conference photographs, seminar recordings, or YouTube/Vimeo videos to showcase on the public Media Gallery.</p>
        <div class="d-flex justify-content-center gap-2">
          <a href="{{ route('admin.gallery.create', ['type' => 'image']) }}" class="btn btn-primary fw-semibold">
            <i class="fa fa-image me-1"></i> + Add Image
          </a>
          <a href="{{ route('admin.gallery.create', ['type' => 'video']) }}" class="btn btn-danger fw-semibold">
            <i class="fa fa-video me-1"></i> + Add Video
          </a>
        </div>
      </div>
    </div>
  @endforelse
</div>

@if($items->hasPages())
  <div class="mb-4">{{ $items->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
