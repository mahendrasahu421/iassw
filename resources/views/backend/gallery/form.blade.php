@extends('backend.layouts.master')
@section('title', $isEdit ? 'Edit Media Item' : 'Add Media Item')

@section('content')
@php
  $currentType = old('media_type', $item->media_type ?: 'image');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.gallery.index') }}" class="text-decoration-none text-muted">Media Gallery</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">{{ $isEdit ? 'Edit Media' : 'Add Media' }}</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold">{{ $isEdit ? 'Edit Media Gallery Item' : 'Add New Media (Image / Video)' }}</h3>
  </div>
  <a href="{{ route('admin.gallery.index') }}" class="btn btn-light border">&larr; Back to Media Gallery</a>
</div>

@if($errors->any())
  <div class="alert alert-danger"><ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="card border-0 shadow-sm rounded-3" style="max-width: 820px;">
  <div class="card-body p-4">
    <form method="POST" action="{{ $isEdit ? route('admin.gallery.update', $item->id) : route('admin.gallery.store') }}" enctype="multipart/form-data">
      @csrf
      @if($isEdit) @method('PUT') @endif

      <!-- Media Type Toggle -->
      <div class="mb-4">
        <label class="form-label fw-semibold d-block">Media Type <span class="text-danger">*</span></label>
        <div class="btn-group" role="group">
          <input type="radio" class="btn-check" name="media_type" id="mediaTypeImage" value="image" @checked($currentType === 'image')>
          <label class="btn btn-outline-primary px-4 fw-semibold" for="mediaTypeImage">
            <i class="fa fa-image me-1"></i> Image / Photo
          </label>

          <input type="radio" class="btn-check" name="media_type" id="mediaTypeVideo" value="video" @checked($currentType === 'video')>
          <label class="btn btn-outline-danger px-4 fw-semibold" for="mediaTypeVideo">
            <i class="fa fa-video me-1"></i> Video (YouTube / Vimeo / MP4)
          </label>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $item->title) }}" required placeholder="e.g. SWESD 2026 Opening Ceremony">
        </div>
        <div class="col-md-4">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-semibold mb-0">Category <span class="text-danger">*</span></label>
            <a href="{{ route('admin.gallery-categories.index') }}" class="small text-decoration-none fw-semibold">+ Manage Master</a>
          </div>
          <select name="category" class="form-select" required>
            @foreach($categories as $cat)
              <option value="{{ $cat }}" @selected(old('category', $item->category) === $cat)>{{ $cat }}</option>
            @endforeach
          </select>
        </div>

        <!-- VIDEO FIELDS (Shown when media_type = video) -->
        <div class="col-12" id="videoFieldsWrap" style="display: {{ $currentType === 'video' ? 'block' : 'none' }};">
          <div class="p-3 rounded-3 border bg-light">
            <h6 class="fw-bold text-danger mb-3"><i class="fa fa-video me-1"></i> Video Source</h6>
            <div class="row g-3">
              <div class="col-md-7">
                <label class="form-label fw-semibold small">YouTube / Vimeo / Direct MP4 URL</label>
                <input type="url" name="video_url" class="form-control" value="{{ old('video_url', str_starts_with((string) $item->video_url, 'http') ? $item->video_url : '') }}" placeholder="https://www.youtube.com/watch?v=... or https://vimeo.com/...">
                <small class="text-muted">For YouTube videos, the HD thumbnail is fetched automatically if you don't upload a custom cover.</small>
              </div>
              <div class="col-md-5">
                <label class="form-label fw-semibold small">Or Upload MP4 / WebM Video (Max 50MB)</label>
                <input type="file" name="video_file" accept="video/mp4,video/webm,video/ogg" class="form-control">
                @if($isEdit && $item->video_url && !str_starts_with($item->video_url, 'http'))
                  <small class="text-success d-block mt-1"><i class="fa fa-check-circle"></i> Uploaded video attached</small>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- IMAGE / THUMBNAIL FIELDS -->
        <div class="col-md-6">
          <label class="form-label fw-semibold" id="imageUploadLabel">
            {{ $currentType === 'video' ? 'Custom Cover Thumbnail (Optional)' : 'Upload Image' . ($isEdit ? ' (optional to replace)' : '') }}
          </label>
          <input type="file" name="image" accept="image/*" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold" id="imageUrlLabel">
            {{ $currentType === 'video' ? 'Or Custom Cover Image URL (Optional)' : 'Or Direct Image URL' }}
          </label>
          <input type="url" name="image_url" class="form-control" value="{{ old('image_url', str_starts_with((string) $item->image_path, 'http') ? $item->image_path : '') }}" placeholder="https://...">
        </div>

        @if($isEdit && ($item->image_path || $item->youtube_id))
          <div class="col-12">
            <img src="{{ $item->image_url }}" alt="" style="max-height:140px;border-radius:8px;border:1px solid #e2e8f0;">
          </div>
        @endif

        <div class="col-12">
          <label class="form-label fw-semibold">Caption / Description</label>
          <textarea name="caption" rows="3" class="form-control">{{ old('caption', $item->caption) }}</textarea>
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold">Event Date</label>
          <input type="date" name="event_date" class="form-control" value="{{ old('event_date', $item->event_date ? $item->event_date->format('Y-m-d') : '') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Sort Order</label>
          <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
        </div>
        <div class="col-md-4 d-flex align-items-end pb-2">
          <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked(old('is_active', $item->is_active ?? true))>
            <label class="form-check-label fw-semibold" for="isActive">Visible on Public Media Gallery</label>
          </div>
        </div>

        <div class="col-12 pt-2">
          <button type="submit" class="btn btn-primary fw-semibold px-4">{{ $isEdit ? 'Update Media Item' : 'Save Media Item' }}</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const rImg = document.getElementById('mediaTypeImage');
  const rVid = document.getElementById('mediaTypeVideo');
  const vidWrap = document.getElementById('videoFieldsWrap');
  const imgLbl = document.getElementById('imageUploadLabel');
  const urlLbl = document.getElementById('imageUrlLabel');

  function syncMediaFields() {
    const isVideo = rVid.checked;
    vidWrap.style.display = isVideo ? 'block' : 'none';
    imgLbl.textContent = isVideo ? 'Custom Cover Thumbnail (Optional)' : 'Upload Image{{ $isEdit ? " (optional to replace)" : "" }}';
    urlLbl.textContent = isVideo ? 'Or Custom Cover Image URL (Optional)' : 'Or Direct Image URL';
  }

  rImg.addEventListener('change', syncMediaFields);
  rVid.addEventListener('change', syncMediaFields);
});
</script>
@endsection
