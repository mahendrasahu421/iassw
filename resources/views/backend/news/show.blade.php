@extends('backend.layouts.master')
@section('title', 'Preview: ' . ($post->clean_title ?: 'Post #' . $post->ID))

@push('styles')
<style>
  .post-preview-body {
    font-size: 15.5px;
    line-height: 1.85;
    color: #1e293b;
  }
  .post-preview-body p {
    margin-bottom: 1.25rem;
  }
  .post-preview-body h1, .post-preview-body h2, .post-preview-body h3, .post-preview-body h4 {
    color: #0c4c81;
    font-weight: 700;
    margin-top: 1.75rem;
    margin-bottom: 0.85rem;
  }
  .post-preview-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 12px 0;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
  }
  .post-preview-body ul, .post-preview-body ol {
    margin-left: 20px;
    margin-bottom: 1.25rem;
  }
  .post-preview-body li {
    margin-bottom: 0.5rem;
  }
  .post-preview-body blockquote {
    border-left: 4px solid #0c4c81;
    background: #f8fafc;
    padding: 12px 18px;
    border-radius: 0 8px 8px 0;
    color: #475569;
    font-style: italic;
    margin: 1.5rem 0;
  }
  .post-preview-body table {
    width: 100%;
    margin-bottom: 1.5rem;
    border-collapse: collapse;
    font-size: 14px;
  }
  .post-preview-body table th, .post-preview-body table td {
    border: 1px solid #e2e8f0;
    padding: 8px 12px;
  }
  .post-preview-body table th {
    background: #f8fafc;
    font-weight: 600;
  }
</style>
@endpush

@section('content')
@php
  $postSlug = $post->post_name ?: $post->ID;
  $thumb = $post->thumbnail_url ?: asset('news-images/news-1.svg');
  $docUrl = $post->document_url;
  $extUrl = $post->external_url;
  $formattedContent = $post->post_content;
  if (!empty($formattedContent) && !str_contains($formattedContent, '<p>') && !str_contains($formattedContent, '<br>')) {
      $formattedContent = nl2br(e($formattedContent));
  }
@endphp

<!-- Breadcrumbs & Top Action Bar -->
<div class="row mb-3 align-items-center">
  <div class="col-md-6 mb-2 mb-md-0">
    <div class="d-flex align-items-center gap-2">
      <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Posts
      </a>
      <ol class="breadcrumb mb-0 py-1 bg-transparent small">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">Posts Manager</a></li>
        <li class="breadcrumb-item active text-truncate" style="max-width: 250px;">Preview #{{ $post->ID }}</li>
      </ol>
    </div>
  </div>
  <div class="col-md-6 text-md-end">
    <div class="d-inline-flex gap-2">
      @if(auth()->user()?->canEdit('posts'))
        <a href="{{ route('admin.news.edit', $postSlug) }}" class="btn btn-sm btn-primary fw-semibold">
          <i class="fas fa-pen-to-square me-1"></i> Edit Post
        </a>
      @endif
      <a href="{{ $post->frontend_url }}" target="_blank" class="btn btn-sm btn-outline-info fw-semibold" title="Preview live version on public website in a new tab">
        <i class="fas fa-globe me-1"></i> Live Site View <i class="fas fa-external-link-alt ms-1" style="font-size: 10px;"></i>
      </a>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- LEFT COLUMN: Article Preview (8 cols) -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
      
      <!-- Featured Image Banner -->
      @if($post->thumbnail_url)
        <div style="max-height: 400px; overflow: hidden; background: #0f172a; text-align: center;">
          <img src="{{ $post->thumbnail_url }}" 
               alt="{{ $post->clean_title }}" 
               class="img-fluid" 
               style="max-height: 400px; width: 100%; object-fit: cover;"
               onerror="this.style.display='none'">
        </div>
      @endif

      <div class="card-body p-4">
        <!-- Post Badges Row -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
          <span class="badge bg-light text-secondary border font-monospace" style="font-size: 11px;">#{{ $post->ID }}</span>
          <span class="badge {{ $sectionInfo['badge_class'] ?? 'bg-primary-subtle text-primary border' }}" style="font-size: 11px;">
            <i class="fas {{ $sectionInfo['icon'] ?? 'fa-newspaper' }} me-1"></i>{{ $sectionInfo['label'] ?? 'News & Updates' }}
          </span>
          @if($post->post_status === 'publish')
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 11px;">
              ● Published
            </span>
          @else
            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" style="font-size: 11px;">
              ○ Draft
            </span>
          @endif
          @if($post->is_members_only)
            <span class="badge bg-warning text-dark border border-warning" style="font-size: 11px;">
              <i class="fas fa-lock me-1"></i>Members Only
            </span>
          @else
            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 11px;">
              <i class="fas fa-lock-open me-1"></i>Public Access
            </span>
          @endif
        </div>

        <!-- Post Title -->
        <h2 class="fw-bold text-dark mb-3" style="font-size: 26px; line-height: 1.35;">
          {{ $post->clean_title ?: '(No Title)' }}
        </h2>

        <!-- Author, Date & Stats Meta Bar -->
        <div class="d-flex flex-wrap align-items-center gap-3 text-muted small pb-3 mb-4 border-bottom">
          <span><i class="far fa-calendar-alt text-primary me-1"></i> {{ $post->formatted_date }}</span>
          <span>&bull;</span>
          <span><i class="far fa-user text-primary me-1"></i> {{ $post->author?->display_name ?: ($post->author?->user_login ?: 'IASSW Admin') }}</span>
          @if($post->post_modified)
            <span>&bull;</span>
            <span><i class="far fa-clock text-primary me-1"></i> Modified: {{ $post->post_modified->format('d/m/y h:i A') }}</span>
          @endif
        </div>

        <!-- Excerpt Callout (if present) -->
        @if($post->clean_excerpt)
          <div class="alert alert-light border-start border-primary border-4 p-3 mb-4" style="background: #f8fafc;">
            <div class="fw-bold text-dark small mb-1">
              <i class="fas fa-quote-left text-primary me-1"></i> Excerpt / Summary:
            </div>
            <p class="mb-0 text-secondary" style="font-size: 14.5px; line-height: 1.6;">
              {{ $post->clean_excerpt }}
            </p>
          </div>
        @endif

        <!-- Attached Documents / External Media Cards -->
        @if($docUrl || $extUrl)
          <div class="p-3 mb-4 rounded border bg-light">
            <div class="fw-bold text-dark small mb-2"><i class="fas fa-paperclip text-primary me-1"></i> Attached Media &amp; Downloads:</div>
            <div class="d-flex flex-wrap gap-2">
              @if($docUrl)
                <a href="{{ $docUrl }}" target="_blank" class="btn btn-sm btn-outline-danger fw-semibold">
                  <i class="fas fa-file-pdf me-1"></i> Download / View Attached PDF
                </a>
              @endif
              @if($extUrl)
                <a href="{{ $extUrl }}" target="_blank" class="btn btn-sm btn-outline-info fw-semibold">
                  <i class="fas fa-video me-1"></i> Open External Media Link / Video
                </a>
              @endif
            </div>
          </div>
        @endif

        <!-- Full Formatted Article Body -->
        <div class="post-preview-body">
          @if(!empty(trim($formattedContent)))
            {!! $formattedContent !!}
          @else
            <div class="alert alert-secondary text-center py-4 my-3">
              <i class="fas fa-file-lines fa-2x mb-2 text-muted"></i>
              <p class="mb-0 text-muted fst-italic">This post does not contain any article content body yet.</p>
            </div>
          @endif
        </div>

      </div>

      <!-- Card Footer with Quick Navigation -->
      <div class="card-footer bg-light p-3 border-top d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-secondary">
          <i class="fas fa-arrow-left me-1"></i> Back to All Posts
        </a>
        <div class="d-flex gap-2">
          @if(auth()->user()?->canEdit('posts'))
            <a href="{{ route('admin.news.edit', $postSlug) }}" class="btn btn-sm btn-primary fw-semibold">
              <i class="fas fa-pen-to-square me-1"></i> Edit This Post
            </a>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT COLUMN: Post Info & Taxonomies (4 cols) -->
  <div class="col-lg-4">
    <!-- Meta Information Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
      <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold text-dark mb-0">
          <i class="fas fa-circle-info text-primary me-2"></i>Post Details
        </h6>
      </div>
      <div class="card-body p-3">
        <table class="table table-sm table-borderless mb-0" style="font-size: 13.5px;">
          <tbody>
            <tr>
              <th class="text-muted ps-0" style="width: 110px;">Post ID:</th>
              <td class="fw-bold font-monospace text-dark">#{{ $post->ID }}</td>
            </tr>
            <tr>
              <th class="text-muted ps-0">Post Type:</th>
              <td class="font-monospace text-secondary">{{ $post->post_type }}</td>
            </tr>
            <tr>
              <th class="text-muted ps-0">Section:</th>
              <td><span class="badge {{ $sectionInfo['badge_class'] ?? 'bg-primary' }}">{{ $sectionInfo['label'] }}</span></td>
            </tr>
            <tr>
              <th class="text-muted ps-0">Status:</th>
              <td>
                @if($post->post_status === 'publish')
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Published</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Draft</span>
                @endif
              </td>
            </tr>
            <tr>
              <th class="text-muted ps-0">Access:</th>
              <td>
                @if($post->is_members_only)
                  <span class="badge bg-warning text-dark border border-warning">🔒 Members Only</span>
                @else
                  <span class="badge bg-success-subtle text-success border border-success-subtle">🔓 Public</span>
                @endif
              </td>
            </tr>
            <tr>
              <th class="text-muted ps-0">Slug:</th>
              <td class="font-monospace text-break text-secondary small">{{ $post->post_name ?: '—' }}</td>
            </tr>
            <tr>
              <th class="text-muted ps-0">Published:</th>
              <td class="text-dark">{{ $post->post_date ? $post->post_date->format('d/m/y') : '—' }}</td>
            </tr>
            <tr>
              <th class="text-muted ps-0">Author:</th>
              <td class="text-dark">{{ $post->author?->display_name ?: ($post->author?->user_login ?: 'IASSW Admin') }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Categories Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
      <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold text-dark mb-0">
          <i class="fas fa-folder-tree text-primary me-2"></i>Categories
        </h6>
      </div>
      <div class="card-body p-3">
        @if(!empty($categories))
          <div class="d-flex flex-wrap gap-1">
            @foreach($categories as $c)
              @php
                $catName = is_object($c) ? ($c->name ?? '') : (is_array($c) ? ($c['name'] ?? '') : $c);
              @endphp
              <span class="badge py-2 px-2" style="background: rgba(12, 76, 129, 0.1); color: #0c4c81; font-weight: 600; font-size: 12px;">
                <i class="fas fa-folder me-1 text-primary"></i>{{ $catName }}
              </span>
            @endforeach
          </div>
        @else
          <p class="text-muted small mb-0 fst-italic">No categories assigned.</p>
        @endif
      </div>
    </div>

    <!-- Tags Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
      <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold text-dark mb-0">
          <i class="fas fa-tags text-primary me-2"></i>Tags
        </h6>
      </div>
      <div class="card-body p-3">
        @if(!empty($tags))
          <div class="d-flex flex-wrap gap-1">
            @foreach($tags as $t)
              @php
                $tagName = is_object($t) ? ($t->name ?? '') : (is_array($t) ? ($t['name'] ?? '') : $t);
              @endphp
              <span class="badge bg-light text-secondary border py-1 px-2" style="font-size: 11.5px;">
                #{{ $tagName }}
              </span>
            @endforeach
          </div>
        @else
          <p class="text-muted small mb-0 fst-italic">No tags assigned.</p>
        @endif
      </div>
    </div>

    <!-- Quick Action Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
      <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold text-dark mb-0">
          <i class="fas fa-bolt text-warning me-2"></i>Actions
        </h6>
      </div>
      <div class="card-body p-3 d-grid gap-2">
        @if(auth()->user()?->canEdit('posts'))
          <a href="{{ route('admin.news.edit', $postSlug) }}" class="btn btn-primary fw-semibold">
            <i class="fas fa-pen-to-square me-1"></i> Edit This Post
          </a>
        @endif
        <a href="{{ $post->frontend_url }}" target="_blank" class="btn btn-outline-info fw-semibold">
          <i class="fas fa-globe me-1"></i> Open on Live Website <i class="fas fa-external-link-alt ms-1" style="font-size: 10px;"></i>
        </a>
        @if(auth()->user()?->canDelete('posts'))
          <form action="{{ route('admin.news.destroy', $postSlug) }}" method="POST" data-confirm="Delete Post #{{ $post->ID }} permanently?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger w-100 fw-semibold mt-1">
              <i class="fas fa-trash-can me-1"></i> Delete Post
            </button>
          </form>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
