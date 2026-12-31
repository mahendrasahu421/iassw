@extends('backend.layouts.master')
@section('title', ($item->exists ? 'Edit ' : 'New ') . $cfg['label'])

@section('content')
@php $editing = $item->exists; @endphp

<!-- Page Header -->
<div class="mb-4">
  <nav aria-label="breadcrumb" class="mb-1">
    <ol class="breadcrumb mb-0 small">
      <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted"><i class="fa fa-gauge-high me-1"></i>Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.content.index', $type) }}" class="text-decoration-none text-muted">{{ $cfg['label'] }}</a></li>
      <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">{{ $editing ? 'Edit' : 'Create New' }}</li>
    </ol>
  </nav>
  <h3 class="fw-bold mb-0 d-flex align-items-center gap-2">
    <span class="stat-icon stat-icon--blue mb-0" style="width: 38px; height: 38px; font-size: 16px;">
      <i class="{{ $cfg['icon'] }}"></i>
    </span>
    <span>{{ $editing ? 'Edit ' : 'Create New ' }}{{ $cfg['label'] }}</span>
  </h3>
</div>

@if(isset($errors) && $errors->any())
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2.5 px-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;">
    <i class="fa fa-triangle-exclamation fs-5 text-danger"></i>
    <span>{{ $errors->first() }}</span>
    <button type="button" class="btn-close ms-auto p-2" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Form Card -->
<form method="POST" enctype="multipart/form-data" class="card card-primary card-outline overflow-hidden"
      action="{{ $editing ? route('admin.content.update', [$type, $item->id]) : route('admin.content.store', $type) }}">
  @csrf
  @if($editing) @method('PUT') @endif

  <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
    <span class="fw-bold text-dark"><i class="fa fa-pen-ruler text-primary me-2"></i>Item Details &amp; Meta</span>
    <span class="badge bg-light text-muted border">ID: {{ $editing ? '#' . $item->id : 'New' }}</span>
  </div>

  <div class="card-body p-4 row g-4">
    @foreach($cfg['fields'] as $name => $d)
      @php $val = old($name, $item->data[$name] ?? ''); @endphp
      @continue($d[1] === 'hidden')
      <div class="{{ in_array($d[1], ['textarea', 'plain_textarea']) ? 'col-12' : 'col-md-6' }}">
        <label class="form-label fw-bold text-dark" style="font-size: 13.5px;">{{ $d[0] }}</label>
        
        @if($d[1] === 'textarea')
          <textarea name="{{ $name }}" rows="5" class="form-control ckeditor" data-height="280" style="border-radius: 8px;">{{ $val }}</textarea>
        @elseif($d[1] === 'plain_textarea')
          <textarea name="{{ $name }}" rows="4" aria-label="{{ $d[0] }}" class="form-control">{{ $val }}</textarea>
        @elseif($d[1] === 'color')
          <input type="color" name="{{ $name }}" value="{{ $val ?: $d[2] }}" aria-label="{{ $d[0] }}" class="form-control form-control-color">
        @elseif($d[1] === 'select')
          <select name="{{ $name }}" class="form-select" style="border-radius: 8px;" @if($type === 'episode' && $name === 'topic') required @endif>
            @if($type === 'episode' && $name === 'topic')
              <option value="">-- Select Topic / Category --</option>
            @endif
            @foreach($d[2] as $o)
              <option value="{{ $o }}" @selected(strcasecmp((string) $val, (string) $o) === 0)>{{ $o }}</option>
            @endforeach
          </select>
        @elseif($d[1] === 'checkbox')
          <div class="form-check form-switch pt-2">
            <input class="form-check-input" type="checkbox" name="{{ $name }}" value="1" id="chk_{{ $name }}" @checked($val)>
            <label class="form-check-label text-muted small" for="chk_{{ $name }}">Enable this feature</label>
          </div>
        @elseif($d[1] === 'image')
          <div class="p-3 border rounded-3 bg-light">
            @if($val)
              <div class="mb-3 d-flex align-items-center gap-3">
                <img src="{{ \App\Models\Content::img($val) }}" id="preview_{{ $name }}" style="height: 76px; width: 104px; object-fit: contain; background: #fff; border-radius: 8px; border: 1px solid #cbd5e1; padding: 3px;" alt="Preview">
                <div>
                  <span class="text-dark fw-semibold small d-block"><i class="fa fa-image text-primary me-1"></i>Current attached image</span>
                  <span class="text-muted" style="font-size: 11.5px;">{{ basename($val) }}</span>
                </div>
              </div>
            @else
              <div class="mb-3 d-none align-items-center gap-3" id="preview_wrap_{{ $name }}">
                <img src="" id="preview_{{ $name }}" style="height: 76px; width: 104px; object-fit: contain; background: #fff; border-radius: 8px; border: 1px solid #cbd5e1; padding: 3px;" alt="Selected Preview">
                <span class="text-success fw-semibold small"><i class="fa fa-check-circle me-1"></i>Selected image preview</span>
              </div>
            @endif
            <input type="file"
                   name="{{ $name }}"
                   class="form-control js-cms-img-input"
                   data-preview="preview_{{ $name }}"
                   data-wrap="preview_wrap_{{ $name }}"
                   accept=".jpg,.jpeg,.png,.webp,.gif,.svg,image/jpeg,image/png,image/webp,image/gif,image/svg+xml"
                   style="border-radius: 8px;">
            @if($type === 'research_project' && $val)
              <label class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove current cover</label>
            @endif
            <div class="mt-2 d-flex flex-wrap align-items-center gap-1" style="font-size: 12px;">
              <span class="text-muted me-1"><i class="fa fa-circle-info text-primary me-1"></i>Supported formats:</span>
              <span class="badge bg-white text-dark border fw-semibold">JPG</span>
              <span class="badge bg-white text-dark border fw-semibold">JPEG</span>
              <span class="badge bg-white text-dark border fw-semibold">PNG</span>
              <span class="badge bg-white text-dark border fw-semibold">WEBP</span>
              <span class="badge bg-white text-dark border fw-semibold">GIF</span>
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">SVG</span>
              <span class="text-muted ms-1">&bull; Max size: <strong>4 MB</strong></span>
            </div>
          </div>
        @elseif($d[1] === 'file')
          <div class="p-3 border rounded-3 bg-light">
            @if($val)
              <div class="mb-2 d-flex align-items-center gap-2">
                <i class="fa fa-paperclip text-primary"></i>
                <a href="{{ \App\Models\Content::file($val) }}" target="_blank" class="small fw-semibold text-truncate" style="max-width: 320px;">
                  Current Attached File ({{ basename($val) }})
                </a>
              </div>
            @endif
            <input type="file" name="{{ $name }}" class="form-control" style="border-radius: 8px;">
          </div>
        @else
          <input type="text" name="{{ $name }}" value="{{ $val }}" class="form-control" style="border-radius: 8px;">
        @endif

        @if($type === 'episode' && $name === 'topic')
          <small class="text-muted d-block mt-1">
            <i class="fa fa-tags text-primary me-1"></i>
            Choose a podcast category from the list. Need a new category?
            <a href="{{ route('admin.podcast-categories.index') }}" class="fw-semibold text-decoration-none">Manage Podcast Categories &rarr;</a>
          </small>
        @elseif($type === 'episode' && $name === 'media_url')
          <small class="text-muted d-block mt-1">
            <i class="fa fa-info-circle text-info me-1"></i>
            <strong>YouTube</strong>: <code>https://youtube.com/watch?v=...</code> | 
            <strong>Spotify</strong>: <code>https://open.spotify.com/episode/...</code> | 
            <strong>Audio/Video</strong>: direct stream URL.
          </small>
        @elseif($type === 'episode' && $name === 'access_level')
          <small class="text-muted d-block mt-1">
            <i class="fa fa-shield-halved text-warning me-1"></i>
            <strong>Free</strong>: open to public visitors. <strong>Members Only</strong>: locked for active paid members.
          </small>
        @endif
      </div>
    @endforeach

    <div class="col-12"><hr class="my-2 text-muted opacity-25"></div>

    <!-- Publishing Controls -->
    <div class="col-md-6">
      <label class="form-label fw-bold text-dark" style="font-size: 13.5px;"><i class="fa fa-arrow-up-9-1 text-muted me-1"></i>Display Order (Priority)</label>
      <input type="number" min="0" name="sort" value="{{ old('sort', $item->sort) }}" class="form-control" style="border-radius: 8px; max-width: 200px;">
      <small class="text-muted">Smaller numbers will be displayed first on the website.</small>
    </div>

    <div class="col-md-6 d-flex align-items-center">
      <div class="p-3 bg-light border rounded-3 w-100 d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold text-dark" style="font-size: 14px;"><i class="fa fa-globe text-primary me-1"></i>Publishing Visibility</div>
          <small class="text-muted">When active, this item is immediately live on the website.</small>
        </div>
        <div class="form-check form-switch fs-5 m-0">
          <input type="hidden" name="published" value="0">
          <input class="form-check-input" type="checkbox" name="published" value="1" id="pub" @checked(old('published', $item->published ?? true))>
        </div>
      </div>
    </div>
  </div>

  <div class="card-footer bg-light p-3 border-top d-flex gap-2 justify-content-end">
    <a class="btn btn-outline-secondary px-4" href="{{ route('admin.content.index', $type) }}" style="border-radius: 8px;">Cancel</a>
    <button type="submit" class="btn btn-primary px-4 shadow-sm d-inline-flex align-items-center gap-2">
      <i class="fa fa-floppy-disk"></i>
      <span>{{ $editing ? 'Save Changes' : 'Publish Item' }}</span>
    </button>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.js-cms-img-input').forEach(function (input) {
    input.addEventListener('change', function () {
      var file = this.files && this.files[0];
      if (!file) return;
      var img = document.getElementById(this.dataset.preview);
      var wrap = document.getElementById(this.dataset.wrap);
      if (img) {
        img.src = URL.createObjectURL(file);
      }
      if (wrap) {
        wrap.classList.remove('d-none');
        wrap.classList.add('d-flex');
      }
    });
  });
});
</script>
@endsection
