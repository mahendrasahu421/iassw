@extends('backend.layouts.master')
@section('title', ($isEdit ? 'Edit Post: #' . $post->ID : 'Add New Post') . ' – Unified Posts')

@section('content')
<!-- Top Sub-Navigation Bar (Posts -> All Posts | Add Post | Categories | Tags) -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
  <div>
    <h3 class="mb-1 fw-bold d-flex align-items-center gap-2">
      <span class="badge bg-primary p-2 rounded-3"><i class="fas fa-thumbtack"></i></span>
      <span>{{ $isEdit ? 'Edit Post #' . $post->ID : 'Add New Post' }}</span>
    </h3>
    <p class="text-muted small mb-0">
      Publish <strong>News, Resources, Announcements, Events &amp; Updates</strong> — select your <strong>Categories</strong> on the right and upload Images/PDFs directly inside the editor.
    </p>
  </div>

  @php
    $isEventMode = old('post_section_type', $selectedSection ?? '') === 'events-calendar';
  @endphp
  <div class="btn-group shadow-sm" role="group">
    <a href="{{ route('admin.news.index') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-list-ul me-1"></i> All Posts
    </a>
    <a href="{{ route('admin.news.create') }}" class="btn {{ !$isEdit && !$isEventMode ? 'btn-primary' : 'btn-white border bg-white text-dark' }} fw-semibold">
      <i class="fas fa-plus-circle me-1"></i> Add Post
    </a>
    <a href="{{ route('admin.news.create', ['section' => 'events-calendar']) }}" class="btn {{ !$isEdit && $isEventMode ? 'btn-primary' : 'btn-white border bg-white text-dark' }} fw-semibold">
      <i class="fas fa-calendar-plus {{ !$isEdit && $isEventMode ? '' : 'text-info' }} me-1"></i> Add Event
    </a>
    <a href="{{ route('admin.news.categories') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-folder-tree text-success me-1"></i> Categories
    </a>
    <a href="{{ route('admin.news.tags') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-tags text-warning me-1"></i> Tags
    </a>
  </div>
</div>

<!-- Errors Display -->
@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-3" role="alert" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important; border-radius: 10px;">
    <div class="d-flex align-items-center gap-2 fw-bold mb-1">
      <i class="fas fa-triangle-exclamation"></i>
      <span>Please fix the following errors:</span>
    </div>
    <ul class="mb-0 small ps-4">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Main Unified Post Form -->
<form method="POST"
      action="{{ $isEdit ? route('admin.news.update', $post->post_name ?: $post->ID) : route('admin.news.store') }}"
      enctype="multipart/form-data"
      id="unifiedPostForm">
  @csrf
  @if($isEdit)
    @method('PUT')
  @endif
  <input type="hidden" name="post_section_type" id="postSectionTypeInput" value="{{ old('post_section_type', $selectedSection ?? 'news') }}">

  <!-- TOP FIXED / STICKY ACTION BAR -->
  <div class="card border-0 shadow-sm mb-4"
       style="position: sticky; top: 58px; z-index: 1020; border-radius: 10px; background: rgba(255, 255, 255, 0.97); backdrop-filter: blur(8px); border-bottom: 2px solid #e2e8f0 !important;">
    <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
          <i class="fas fa-pen-to-square me-1"></i> {{ $isEdit ? 'Editing Post #' . $post->ID : 'New Post Editor' }}
        </span>
        <span class="text-muted small d-none d-md-inline">
          Select categories on the right to auto-sync with News, Resources, Announcements, or Events.
        </span>
      </div>
      <div class="d-flex align-items-center gap-2">
        @if($isEdit)
          @php
            $postSlug = $post->post_name ?: $post->ID;
            $liveUrl = ($post->post_type === 'resource' || ($selectedSection ?? '') === 'resource')
                ? url('/resources/' . $postSlug)
                : url('/news/' . $postSlug);
          @endphp
          <a href="{{ route('admin.news.show', $postSlug) }}" target="_blank" class="btn btn-sm btn-outline-secondary fw-semibold">
            <i class="fas fa-eye me-1"></i> Preview in Admin
          </a>
        @endif
        <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-light border text-muted fw-semibold">
          Cancel
        </a>
        <button type="submit" name="action_status" value="draft" class="btn btn-sm btn-outline-secondary fw-semibold" title="Save this post as Draft (hidden from public website)">
          <i class="fas fa-file-pen me-1"></i> Save as Draft
        </button>
        <button type="submit" name="action_status" value="publish" class="btn btn-sm btn-primary fw-bold px-3 shadow-sm">
          <i class="fas fa-paper-plane me-1"></i>
          {{ $isEdit ? ($post->post_status === 'draft' ? 'Publish Post Now' : 'Update & Keep Published') : 'Publish & Sync Post' }}
        </button>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- LEFT COLUMN: Main Post Content & Editor (8 cols) -->
    <div class="col-lg-8">

      <!-- Title, Slug, Excerpt & Editor Card -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
          <span class="fw-bold text-dark"><i class="fas fa-pen-nib text-primary me-1"></i> Post Content &amp; Details</span>
          @if($isEdit)
            <span class="badge bg-light text-muted border font-monospace">Post ID: #{{ $post->ID }}</span>
          @endif
        </div>
        <div class="card-body p-4">
          <!-- Title -->
          <div class="mb-3">
            <label class="form-label fw-bold text-dark" for="postTitle">
              Post Title <span class="text-danger">*</span>
            </label>
            <input type="text"
                   name="title"
                   id="postTitle"
                   class="form-control form-control-lg @error('title') is-invalid @enderror"
                   placeholder="Enter title for News, Resource, Announcement, or Event..."
                   value="{{ old('title', $post->post_title) }}"
                   required
                   style="border-radius: 8px; font-weight: 600; font-size: 1.1rem;">
            @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Slug / Permalink -->
          <div class="mb-3">
            <label class="form-label fw-semibold text-secondary small" for="postSlug">
              URL Slug / Permalink
            </label>
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-light text-muted border-end-0" id="slugPrefixLabel">
                {{ ($selectedSection ?? 'news') === 'resource' ? '/resources/' : '/news/' }}
              </span>
              <input type="text"
                     name="slug"
                     id="postSlug"
                     class="form-control border-start-0"
                     placeholder="auto-generated-from-title"
                     value="{{ old('slug', $post->post_name) }}">
              <button class="btn btn-outline-secondary" type="button" id="btnGenerateSlug">
                <i class="fas fa-rotate me-1"></i> Sync Slug
              </button>
            </div>
          </div>

          <!-- Excerpt / Short Summary -->
          <div class="mb-3">
            <label class="form-label fw-bold text-dark" for="postExcerpt">
              Short Description / Summary (Excerpt)
            </label>
            <textarea name="excerpt"
                      id="postExcerpt"
                      rows="3"
                      class="form-control"
                      placeholder="Brief 1-2 sentence summary shown on News cards, Resource cards, and previews..."
                      style="border-radius: 8px;">{{ old('excerpt', $post->post_excerpt) }}</textarea>
          </div>

          <!-- Full Content / Body with Direct Image & PDF Upload in Editor -->
          <div class="mb-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
              <label class="form-label fw-bold text-dark mb-0" for="postContent">
                Full Post Content / Body
              </label>

              <!-- WordPress-Style "Add Media (Image / PDF / Doc)" Toolbar Button -->
              <div class="d-flex align-items-center gap-2">
                <input type="file"
                       id="editorMediaFileInput"
                       class="d-none"
                       accept="image/*,.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip"
                       onchange="uploadAndInsertIntoEditor(this)">
                <button type="button"
                        class="btn btn-sm btn-outline-primary fw-semibold"
                        onclick="document.getElementById('editorMediaFileInput').click()">
                  <i class="fas fa-file-arrow-up me-1"></i> Add Image / PDF / Doc into Editor
                </button>
                <span id="editorUploadStatus" class="small text-muted d-none">
                  <i class="fas fa-spinner fa-spin text-primary me-1"></i> Uploading...
                </span>
              </div>
            </div>

            <textarea name="content"
                      id="postContent"
                      rows="16"
                      class="form-control ckeditor"
                      data-height="460"
                      placeholder="Write full article, insert images, or upload PDF/Word documents directly inside the editor...">{{ old('content', $post->post_content) }}</textarea>
            <div class="form-text text-muted mt-1" style="font-size: 11.5px;">
              <i class="fas fa-circle-info text-primary me-1"></i>
              Click <strong>"Add Image / PDF / Doc into Editor"</strong> above (or use the Editor's Image/Link button) to upload images and PDF/DOC files directly inside the post content.
            </div>
          </div>
        </div>
      </div>

      <!-- Event Details Card (Auto-shown for Events & Webinars — syncs to Home Calendar & /news-events/events-calendar) -->
      @php
        $evTypeVal = old('event_type', $post->exists ? $post->getMeta('_event_type', 'Webinar') : 'Webinar');
        $evDateVal = old('event_date', $post->exists ? $post->getMeta('_event_date', '') : '');
        $evTimeVal = old('event_time', $post->exists ? $post->getMeta('_event_time', '') : '');
        $evModeVal = old('event_mode', $post->exists ? $post->getMeta('_event_mode', '') : '');
        $evNoteVal = old('event_note', $post->exists ? $post->getMeta('_event_note', 'Registration Open') : 'Registration Open');
        $evUrlVal  = old('event_url',  $post->exists ? $post->getMeta('_event_url', '') : '');
      @endphp
      <div class="card border-0 shadow-sm mb-4 {{ $isEventMode ? '' : 'd-none' }}" id="eventDetailsCard" style="border-radius: 10px; border-left: 4px solid #0284c7 !important;">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark"><i class="fas fa-calendar-check text-primary me-1"></i> Event Details (Calendar &amp; Seminars)</span>
            <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 11px;">Auto-syncs to Home &amp; Events Calendar</span>
          </div>
        </div>
        <div class="card-body p-3 p-md-4 row g-3">
          <div class="col-md-4">
            <label class="form-label fw-bold text-dark small mb-1" for="eventTypeInput">Event Type</label>
            <select name="event_type" id="eventTypeInput" class="form-select form-select-sm">
              @foreach(['Webinar', 'Conference', 'Seminar', 'Call for Papers'] as $et)
                <option value="{{ $et }}" @selected(strcasecmp((string) $evTypeVal, $et) === 0)>{{ $et }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-bold text-dark small mb-1" for="eventDateInput">Event Date</label>
            <input type="date" name="event_date" id="eventDateInput" class="form-control form-control-sm" value="{{ $evDateVal }}">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-bold text-dark small mb-1" for="eventTimeInput">Time / Timezone</label>
            <input type="text" name="event_time" id="eventTimeInput" class="form-control form-control-sm" placeholder="e.g. 14:00 UTC" value="{{ $evTimeVal }}">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold text-dark small mb-1" for="eventModeInput">Location / Mode</label>
            <input type="text" name="event_mode" id="eventModeInput" class="form-control form-control-sm" placeholder="e.g. Online via Zoom or Bangkok, Thailand & Hybrid" value="{{ $evModeVal }}">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold text-dark small mb-1" for="eventNoteInput">Status / CTA Label</label>
            <input type="text" name="event_note" id="eventNoteInput" class="form-control form-control-sm" placeholder="e.g. Registration Open, Early Bird Open" value="{{ $evNoteVal }}">
          </div>
          <div class="col-12">
            <label class="form-label fw-bold text-dark small mb-1" for="eventUrlInput">Registration / Event Link (Optional)</label>
            <input type="url" name="event_url" id="eventUrlInput" class="form-control form-control-sm" placeholder="https://... (Leave blank to link directly to this event post page)" value="{{ $evUrlVal }}">
          </div>
        </div>
      </div>

      <!-- SEO & Social Optimization Card -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark"><i class="fas fa-magnifying-glass-chart text-success me-1"></i> Search Engine Optimization (SEO) &amp; Social Meta</span>
            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 11px;">Google SERP Ready</span>
          </div>
          <button type="button" id="btnAutoGenerateSeo" class="btn btn-sm btn-outline-success fw-bold shadow-sm">
            <i class="fas fa-wand-magic-sparkles me-1"></i> ⚡ Auto-Generate SEO from Content
          </button>
        </div>
        <div class="card-body p-3 p-md-4">

          <!-- Google SERP Live Snippet Preview Box -->
          <div class="p-3 mb-4 rounded-3 border" style="background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="small text-uppercase fw-bold text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                <i class="fab fa-google text-primary me-1"></i> Google Search Snippet Preview
              </span>
              <span class="badge bg-light text-secondary border" id="serpScoreBadge" style="font-size: 10.5px;">
                Preview
              </span>
            </div>
            <div class="google-serp-box" style="font-family: Roboto, Arial, sans-serif;">
              <div class="d-flex align-items-center gap-2 mb-1">
                <div style="width: 22px; height: 22px; border-radius: 50%; background: #e8f0fe; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; color: #1a73e8;">
                  I
                </div>
                <div style="line-height: 1.2;">
                  <div style="font-size: 12px; color: #202124; font-weight: 500;">IASSW-AIETS</div>
                  <div class="text-truncate text-muted" style="font-size: 11px; max-width: 500px;" id="serpPreviewUrl">
                    {{ url('/news') }}/{{ $post->post_name ?: 'post-slug' }}
                  </div>
                </div>
              </div>
              <div id="serpPreviewTitle" style="font-size: 18px; color: #1a0dab; line-height: 1.3; font-weight: 500; text-decoration: underline; cursor: pointer; margin-bottom: 4px;">
                {{ old('seo_title', $post->seo_title) ?: ($post->clean_title ? $post->clean_title . ' – IASSW AIETS' : 'Post Title – IASSW AIETS') }}
              </div>
              <div id="serpPreviewDesc" style="font-size: 13px; color: #4d5156; line-height: 1.45; max-width: 620px;">
                {{ old('seo_description', $post->seo_description) ?: ($post->clean_excerpt ?: 'Write a clear meta description or click Auto-Generate to create an engaging summary that appears in Google search results...') }}
              </div>
            </div>
          </div>

          <!-- SEO Title -->
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label fw-bold text-dark small mb-0" for="seoTitleInput">
                SEO Meta Title
              </label>
              <div class="small">
                <span id="seoTitleCounter" class="fw-semibold text-muted" style="font-size: 11.5px;">0</span>
                <span class="text-muted" style="font-size: 11px;">/ 60 chars</span>
                <span id="seoTitleBadge" class="badge ms-1" style="font-size: 10px;"></span>
              </div>
            </div>
            <input type="text"
                   name="seo_title"
                   id="seoTitleInput"
                   class="form-control form-control-sm"
                   maxlength="200"
                   value="{{ old('seo_title', $post->getMeta('_yoast_wpseo_title') ?: ($post->getMeta('_seopress_titles_title') ?: $post->getMeta('_seo_title'))) }}"
                   placeholder="e.g. {{ $post->clean_title ? $post->clean_title . ' – IASSW AIETS' : 'Empowering Social Work Education Worldwide – IASSW AIETS' }}">
            
            <!-- Quick Title Suggestions -->
            <div class="d-flex align-items-center gap-1 flex-wrap mt-2">
              <span class="text-muted small" style="font-size: 11px;"><i class="fas fa-lightbulb text-warning me-1"></i>Suggestions:</span>
              <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 rounded-pill chip-suggest" data-target="seoTitleInput" data-pattern="{title} – IASSW AIETS" style="font-size: 11px;">
                + {Title} – IASSW AIETS
              </button>
              <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 rounded-pill chip-suggest" data-target="seoTitleInput" data-pattern="{title} | International Social Work" style="font-size: 11px;">
                + {Title} | International Social Work
              </button>
              <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 rounded-pill chip-suggest" data-target="seoTitleInput" data-pattern="{title} – Latest News &amp; Updates" style="font-size: 11px;">
                + {Title} – Latest News
              </button>
            </div>
          </div>

          <!-- SEO Description -->
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label fw-bold text-dark small mb-0" for="seoDescInput">
                SEO Meta Description
              </label>
              <div class="small">
                <span id="seoDescCounter" class="fw-semibold text-muted" style="font-size: 11.5px;">0</span>
                <span class="text-muted" style="font-size: 11px;">/ 160 chars</span>
                <span id="seoDescBadge" class="badge ms-1" style="font-size: 10px;"></span>
              </div>
            </div>
            <textarea name="seo_description"
                      id="seoDescInput"
                      rows="3"
                      class="form-control form-control-sm"
                      maxlength="320"
                      placeholder="Concise 120-160 character summary that entices search engine users to click...">{{ old('seo_description', $post->getMeta('_yoast_wpseo_metadesc') ?: ($post->getMeta('_seopress_titles_desc') ?: $post->getMeta('_seo_description'))) }}</textarea>

            <!-- Quick Description Suggestions -->
            <div class="d-flex align-items-center gap-1 flex-wrap mt-2">
              <span class="text-muted small" style="font-size: 11px;"><i class="fas fa-lightbulb text-warning me-1"></i>Quick Fill:</span>
              <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 rounded-pill" id="btnFillExcerptToSeo" style="font-size: 11px;">
                📋 Use Post Excerpt
              </button>
              <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 rounded-pill" id="btnFillContentLeadToSeo" style="font-size: 11px;">
                📄 Extract 1st Sentence of Content
              </button>
            </div>
          </div>

          <!-- Focus Keywords -->
          <div class="mb-3">
            <label class="form-label fw-bold text-dark small mb-1" for="seoKeywordsInput">
              Focus Keywords / Search Phrases
            </label>
            <input type="text"
                   name="seo_keywords"
                   id="seoKeywordsInput"
                   class="form-control form-control-sm"
                   value="{{ old('seo_keywords', $post->getMeta('_yoast_wpseo_focuskw') ?: ($post->getMeta('_seopress_analysis_target_kw') ?: $post->getMeta('_seo_keywords'))) }}"
                   placeholder="e.g. social work education, IASSW conference, global standards (comma separated)">
            <div class="d-flex align-items-center gap-1 flex-wrap mt-2" id="keywordSuggestionsContainer">
              <span class="text-muted small" style="font-size: 11px;"><i class="fas fa-tags text-primary me-1"></i>Suggested Tags:</span>
              <span class="text-muted fst-italic small" id="kwSuggestPlaceholder" style="font-size: 11px;">Type a title above to see suggested keywords...</span>
            </div>
          </div>

          <!-- Advanced: Canonical URL -->
          <div class="accordion accordion-flush border rounded-2" id="seoAdvancedAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header" id="flush-headingOne">
                <button class="accordion-button collapsed py-2 px-3 small fw-bold text-secondary bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne">
                  <i class="fas fa-gear me-1"></i> Advanced SEO Settings (Canonical URL)
                </button>
              </h2>
              <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#seoAdvancedAccordion">
                <div class="accordion-body p-3">
                  <label class="form-label fw-bold text-dark small mb-1" for="seoCanonicalInput">
                    Canonical URL Override
                  </label>
                  <input type="url"
                         name="seo_canonical_url"
                         id="seoCanonicalInput"
                         class="form-control form-control-sm"
                         value="{{ old('seo_canonical_url', $post->getMeta('_seopress_robots_canonical') ?: $post->getMeta('_seo_canonical_url')) }}"
                         placeholder="Leave blank to use default ({{ $post->frontend_url ?? url('/news') }})">
                  <div class="form-text text-muted" style="font-size: 11px;">
                    Use this only if this article was originally published elsewhere and you want Google to credit the primary source.
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN: Publish, Categories, Tags, Featured Image (4 cols) -->
    <div class="col-lg-4">

      <!-- 1. Publish Settings Card -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
          <span class="fw-bold text-dark"><i class="fas fa-paper-plane text-primary me-1"></i> Publish</span>
          <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 10.5px;">
            🇮🇳 IST Time
          </span>
        </div>
        <div class="card-body p-3">
          <!-- Status Selector (Published vs Draft) -->
          @php
            $currentStatus = old('status', $post->post_status ?? 'publish');
          @endphp
          <div class="mb-3">
            <label class="form-label fw-bold text-dark small d-flex justify-content-between align-items-center mb-1">
              <span>Post Status</span>
              <span class="badge {{ $currentStatus === 'publish' ? 'bg-success' : 'bg-secondary' }}" id="statusBadgePreview">
                {{ $currentStatus === 'publish' ? '🟢 Published (Live)' : '📝 Draft (Private)' }}
              </span>
            </label>
            <div class="d-flex gap-2">
              <label class="flex-fill p-2 border rounded-2 cursor-pointer {{ $currentStatus === 'publish' ? 'border-success bg-success-subtle' : 'bg-white' }}" style="cursor: pointer;" id="labelStatusPublish">
                <input type="radio"
                       name="status"
                       value="publish"
                       class="form-check-input me-1"
                       onchange="updateStatusPreview('publish')"
                       @checked($currentStatus === 'publish')>
                <span class="small fw-bold text-success">🟢 Published</span>
                <div class="text-muted" style="font-size: 10px;">Visible on public site</div>
              </label>

              <label class="flex-fill p-2 border rounded-2 cursor-pointer {{ $currentStatus === 'draft' ? 'border-secondary bg-light' : 'bg-white' }}" style="cursor: pointer;" id="labelStatusDraft">
                <input type="radio"
                       name="status"
                       value="draft"
                       class="form-check-input me-1"
                       onchange="updateStatusPreview('draft')"
                       @checked($currentStatus === 'draft')>
                <span class="small fw-bold text-secondary">📝 Draft</span>
                <div class="text-muted" style="font-size: 10px;">Hidden from public</div>
              </label>
            </div>
          </div>

          <!-- Access Control: Free vs Members Only -->
          @php
            $curAccess = old('access_level', $post->access_level ?? 'public');
          @endphp
          <div class="mb-3 p-2 border rounded-3" style="background: #f8fafc;">
            <label class="form-label fw-bold text-dark small mb-2 d-flex align-items-center justify-content-between">
              <span><i class="fas fa-user-lock text-warning me-1"></i> Who Can Access This?</span>
              <span class="badge {{ $curAccess === 'members' ? 'bg-warning text-dark' : 'bg-success' }}" id="accessBadgePreview">
                {{ $curAccess === 'members' ? '🔒 Members Only' : '🔓 Free / Public' }}
              </span>
            </label>

            <div class="d-flex flex-column gap-2">
              <label class="d-flex align-items-start gap-2 p-2 border rounded-2 bg-white cursor-pointer {{ $curAccess === 'public' ? 'border-success' : '' }}" style="cursor: pointer;">
                <input type="radio"
                       name="access_level"
                       value="public"
                       class="form-check-input mt-1"
                       onchange="updateAccessPreview(this.value)"
                       @checked($curAccess === 'public')>
                <div class="small">
                  <div class="fw-bold text-success"><i class="fas fa-lock-open me-1"></i>Free / Public (Everyone)</div>
                  <div class="text-muted" style="font-size: 10.5px;">Open to all visitors for reading &amp; downloading.</div>
                </div>
              </label>

              <label class="d-flex align-items-start gap-2 p-2 border rounded-2 bg-white cursor-pointer {{ $curAccess === 'members' ? 'border-warning' : '' }}" style="cursor: pointer;">
                <input type="radio"
                       name="access_level"
                       value="members"
                       class="form-check-input mt-1"
                       onchange="updateAccessPreview(this.value)"
                       @checked($curAccess === 'members')>
                <div class="small">
                  <div class="fw-bold text-dark"><i class="fas fa-lock text-warning me-1"></i>Members Only (Paid / Member Login)</div>
                  <div class="text-muted" style="font-size: 10.5px;">Only logged-in IASSW Members can read full content or download files.</div>
                </div>
              </label>
            </div>
          </div>

          <!-- Publication Date & Time (IST - Asia/Kolkata) -->
          <div class="mb-3">
            <label class="form-label fw-bold text-dark small d-flex justify-content-between align-items-center">
              <span>Publish Date &amp; Time</span>
              <span class="badge bg-light text-secondary border" style="font-size: 10px;">IST (UTC+5:30)</span>
            </label>
            @php
              $istDateObj = $post->post_date
                  ? \Carbon\Carbon::parse($post->post_date)->setTimezone('Asia/Kolkata')
                  : \Carbon\Carbon::now('Asia/Kolkata');
              $postDateVal = old('post_date', $istDateObj->format('Y-m-d\TH:i'));
            @endphp
            <input type="datetime-local"
                   name="post_date"
                   class="form-control form-control-sm"
                   value="{{ $postDateVal }}">
          </div>

          <!-- Submit & Draft Actions -->
          <div class="d-grid gap-2">
            <button type="submit" name="action_status" value="publish" class="btn btn-primary fw-bold shadow-sm py-2">
              <i class="fas fa-paper-plane me-1"></i>
              {{ $isEdit ? ($post->post_status === 'draft' ? 'Publish Live Now' : 'Update & Keep Published') : 'Publish Live' }}
            </button>
            <button type="submit" name="action_status" value="draft" class="btn btn-outline-secondary fw-semibold py-2" title="Save as draft without publishing to website">
              <i class="fas fa-file-pen me-1"></i>
              {{ $isEdit ? ($post->post_status === 'draft' ? 'Save Changes as Draft' : 'Switch & Save as Draft') : 'Save as Draft' }}
            </button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-light border text-muted">
              Cancel
            </a>
          </div>
        </div>
      </div>

      <!-- 2. Categories Card (WordPress Style Multi-Level) -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
          <span class="fw-bold text-dark"><i class="fas fa-folder-tree text-success me-1"></i> Categories</span>
          <a href="{{ route('admin.news.categories') }}" class="small text-decoration-none">Manage All →</a>
        </div>
        <div class="card-body p-3">
          <!-- Quick Category Filter -->
          <div class="mb-2">
            <input type="text"
                   id="catSearchInput"
                   class="form-control form-control-sm"
                   placeholder="Search categories..."
                   onkeyup="filterCategoryList(this.value)">
          </div>

          <!-- Scrollable Category Checkboxes (Multi-Level Hierarchy) -->
          <div class="border rounded p-2 bg-light" style="max-height: 240px; overflow-y: auto;" id="categoryCheckboxesContainer">
            @foreach($categories as $c)
              @php
                $isChecked = in_array($c->term_taxonomy_id, old('categories', $selectedCategories));
                $catDepth = (int) ($c->depth ?? 0);
              @endphp
              <div class="form-check mb-1 cat-item"
                   data-cat-name="{{ strtolower(($c->name ?? '') . ' ' . ($c->breadcrumb ?? '')) }}"
                   style="margin-left: {{ $catDepth * 16 }}px;">
                <input class="form-check-input js-post-cat-chk"
                       type="checkbox"
                       name="categories[]"
                       value="{{ $c->term_taxonomy_id }}"
                       id="cat_{{ $c->term_taxonomy_id }}"
                       data-cat-slug="{{ strtolower((string) ($c->slug ?? '')) }}"
                       @checked($isChecked)>
                <label class="form-check-label small d-flex justify-content-between align-items-center" for="cat_{{ $c->term_taxonomy_id }}">
                  <span class="{{ $isChecked ? 'fw-bold text-primary' : 'text-dark' }}">
                    @if($catDepth > 0)
                      <span class="text-muted me-1" style="font-family: monospace;">└─</span>
                    @endif
                    {{ $c->name }}
                  </span>
                  <span class="badge bg-white text-muted border" style="font-size: 10px;">{{ $c->count }}</span>
                </label>
              </div>
            @endforeach
          </div>

          <!-- Inline Add New Category (Multi-Level Capable) -->
          <div class="mt-2 pt-2 border-top">
            <label class="form-label fw-bold text-dark small mb-1" for="newCategoryInput">+ Add New Category</label>
            <input type="text"
                   name="new_category"
                   id="newCategoryInput"
                   class="form-control form-control-sm mb-2"
                   placeholder="Type new category name...">
            <select name="new_category_parent" class="form-select form-select-sm text-secondary" title="Parent Category (Optional)">
              <option value="0">— Parent Category (None / Top-Level) —</option>
              @foreach($categories as $pCat)
                <option value="{{ $pCat->term_id }}">
                  {{ $pCat->tree_label ?? $pCat->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

      <!-- 3. Tags Card (WordPress Style) -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
          <span class="fw-bold text-dark"><i class="fas fa-tags text-warning me-1"></i> Tags</span>
          <a href="{{ route('admin.news.tags') }}" class="small text-decoration-none">Manage All →</a>
        </div>
        <div class="card-body p-3">
          <!-- Add New Tags (Comma Separated) -->
          <div class="mb-2">
            <label class="form-label fw-bold text-dark small mb-1" for="newTagsInput">Add New Tags</label>
            <input type="text"
                   name="new_tags"
                   id="newTagsInput"
                   class="form-control form-control-sm"
                   placeholder="e.g. socialwork, webinar, un-geneva"
                   value="{{ old('new_tags') }}">
            <div class="form-text text-muted" style="font-size: 11px;">
              Separate multiple tags with commas.
            </div>
          </div>

          <!-- Select Existing Tags -->
          <div class="small fw-semibold text-secondary mb-1">Choose from existing tags:</div>
          <div class="border rounded p-2 bg-light" style="max-height: 150px; overflow-y: auto;">
            <div class="d-flex flex-wrap gap-1">
              @foreach($tags as $t)
                @php
                  $isTagChecked = in_array($t->term_taxonomy_id, old('tags', $selectedTags));
                @endphp
                <label class="badge border cursor-pointer d-inline-flex align-items-center gap-1 {{ $isTagChecked ? 'bg-primary text-white border-primary' : 'bg-white text-dark' }}"
                       style="cursor: pointer; font-weight: 500; font-size: 11px; padding: 4px 8px;">
                  <input type="checkbox"
                         name="tags[]"
                         value="{{ $t->term_taxonomy_id }}"
                         class="d-none"
                         onchange="this.parentElement.classList.toggle('bg-primary', this.checked); this.parentElement.classList.toggle('text-white', this.checked); this.parentElement.classList.toggle('bg-white', !this.checked); this.parentElement.classList.toggle('text-dark', !this.checked);"
                         @checked($isTagChecked)>
                  <span>#{{ $t->name }}</span>
                </label>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Featured Image Card -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 border-bottom">
          <span class="fw-bold text-dark"><i class="fas fa-image text-info me-1"></i> Featured Image</span>
        </div>
        <div class="card-body p-3">
          @php
            $currentThumb = $post->thumbnail_url;
          @endphp

          <div class="mb-2 text-center">
            <div id="imagePreviewContainer"
                 class="p-2 border rounded bg-light"
                 style="min-height: 130px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
              @if(!empty($currentThumb))
                <img src="{{ $currentThumb }}"
                     id="imgPreview"
                     alt="Featured Image Preview"
                     class="img-fluid rounded"
                     style="max-height: 150px; width: 100%; object-fit: cover;">
              @else
                <img src="{{ asset('news-images/news-1.svg') }}"
                     id="imgPreview"
                     alt="Placeholder Preview"
                     class="img-fluid rounded opacity-50"
                     style="max-height: 120px; width: auto; object-fit: contain;">
              @endif
            </div>
            <div class="small text-muted mt-1" id="imagePreviewCaption">
              {{ !empty($currentThumb) ? 'Current featured image' : 'Default cover image' }}
            </div>
          </div>

          <div class="mb-2">
            <label class="form-label fw-bold text-dark small mb-1" for="imageFileInput">Upload Image File</label>
            <input type="file"
                   name="image_file"
                   id="imageFileInput"
                   class="form-control form-control-sm"
                   accept="image/*"
                   onchange="previewUploadedImage(this)">
          </div>

          <div class="mb-2">
            <label class="form-label fw-semibold text-secondary small mb-1" for="imageUrlInput">Or Image URL</label>
            <input type="url"
                   name="image_url"
                   id="imageUrlInput"
                   class="form-control form-control-sm"
                   placeholder="https://example.com/photo.jpg"
                   value="{{ old('image_url') }}"
                   oninput="previewUrlImage(this.value)">
          </div>

          @if(!empty($currentThumb))
            <div class="form-check form-switch pt-2 border-top">
              <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="chkRemoveImage">
              <label class="form-check-label text-danger small fw-semibold" for="chkRemoveImage">
                Remove featured image
              </label>
            </div>
          @endif
        </div>
      </div>

    </div>
  </div>

  <!-- BOTTOM FIXED / STICKY ACTION BAR -->
  <div class="card border-0 shadow-sm mt-2 mb-3"
       style="position: sticky; bottom: 10px; z-index: 1020; border-radius: 10px; background: rgba(255, 255, 255, 0.97); backdrop-filter: blur(8px); border-top: 2px solid #e2e8f0 !important;">
    <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="small text-muted">
        <i class="fas fa-clock text-primary me-1"></i>
        Timezone: <strong>IST (Asia/Kolkata)</strong> • Images &amp; PDFs uploaded in editor are automatically synced.
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-light border text-muted fw-semibold">
          Cancel
        </a>
        <button type="submit" name="action_status" value="draft" class="btn btn-sm btn-outline-secondary fw-semibold" title="Save this post as Draft (hidden from public website)">
          <i class="fas fa-file-pen me-1"></i> Save as Draft
        </button>
        <button type="submit" name="action_status" value="publish" class="btn btn-primary fw-bold px-3 shadow-sm">
          <i class="fas fa-paper-plane me-1"></i>
          {{ $isEdit ? ($post->post_status === 'draft' ? 'Publish Live Now' : 'Update & Keep Published') : 'Publish Live' }}
        </button>
      </div>
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
  document.getElementById('btnGenerateSlug').addEventListener('click', function() {
    const titleVal = document.getElementById('postTitle').value;
    if (titleVal) {
      document.getElementById('postSlug').value = titleVal.toLowerCase()
        .replace(/[^\w\s-]/g, '')
        .trim()
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
    }
  });

  document.getElementById('postTitle').addEventListener('blur', function() {
    const slugInput = document.getElementById('postSlug');
    if (!slugInput.value && this.value) {
      slugInput.value = this.value.toLowerCase()
        .replace(/[^\w\s-]/g, '')
        .trim()
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
    }
  });

  function previewUploadedImage(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const preview = document.getElementById('imgPreview');
        preview.src = e.target.result;
        preview.classList.remove('opacity-50');
        preview.style.maxHeight = '150px';
        preview.style.objectFit = 'cover';
        document.getElementById('imagePreviewCaption').innerText = 'Selected: ' + input.files[0].name;
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  function previewUrlImage(url) {
    if (url && url.startsWith('http')) {
      const preview = document.getElementById('imgPreview');
      preview.src = url;
      preview.classList.remove('opacity-50');
      preview.style.maxHeight = '150px';
      preview.style.objectFit = 'cover';
      document.getElementById('imagePreviewCaption').innerText = 'Previewing external URL image';
    }
  }

  function filterCategoryList(query) {
    const q = query.toLowerCase().trim();
    document.querySelectorAll('.cat-item').forEach(el => {
      const name = el.getAttribute('data-cat-name') || '';
      el.style.display = (!q || name.includes(q)) ? '' : 'none';
    });
  }

  function updateAccessPreview(val) {
    const badge = document.getElementById('accessBadgePreview');
    if (!badge) return;
    if (val === 'members') {
      badge.className = 'badge bg-warning text-dark';
      badge.innerText = '🔒 Members Only';
    } else {
      badge.className = 'badge bg-success';
      badge.innerText = '🔓 Free / Public';
    }
  }

  function uploadAndInsertIntoEditor(fileInput) {
    if (!fileInput.files || !fileInput.files[0]) return;
    const file = fileInput.files[0];
    const statusEl = document.getElementById('editorUploadStatus');
    if (statusEl) statusEl.classList.remove('d-none');

    const formData = new FormData();
    formData.append('media_file', file);
    formData.append('_token', '{{ csrf_token() }}');

    fetch("{{ route('admin.news.editor-upload') }}", {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (statusEl) statusEl.classList.add('d-none');
      fileInput.value = '';

      if (data && data.uploaded && data.url) {
        let htmlToInsert = '';
        if (data.is_image) {
          htmlToInsert = '<p><img src="' + data.url + '" alt="' + (data.fileName || 'Image') + '" style="max-width:100%; height:auto; border-radius:8px; margin:8px 0;" /></p>';
        } else {
          const label = data.fileName || 'Download Document';
          htmlToInsert = '<p class="iassw-attached-doc"><a href="' + data.url + '" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:#f0f7ff;border:1px solid #bfdbfe;border-radius:6px;color:#0c4c81;font-weight:600;text-decoration:none;">📄 ' + label + ' (' + (data.ext || 'PDF') + ' — Download)</a></p>';
        }

        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['postContent']) {
          CKEDITOR.instances['postContent'].insertHtml(htmlToInsert);
        } else {
          const ta = document.getElementById('postContent');
          if (ta) ta.value += "\n" + htmlToInsert;
        }
      } else {
        IasswDialogs.notify((data && data.error && data.error.message) ? data.error.message : 'Upload failed.', 'error');
      }
    })
    .catch(() => {
      if (statusEl) statusEl.classList.add('d-none');
      fileInput.value = '';
      IasswDialogs.notify('Error uploading file to editor.', 'error');
    });
  }

  // Status Selector UI Preview
  function updateStatusPreview(status) {
    const badge = document.getElementById('statusBadgePreview');
    const labelPub = document.getElementById('labelStatusPublish');
    const labelDraft = document.getElementById('labelStatusDraft');
    if (status === 'publish') {
      if (badge) {
        badge.className = 'badge bg-success';
        badge.innerText = '🟢 Published (Live)';
      }
      if (labelPub) {
        labelPub.className = 'flex-fill p-2 border rounded-2 cursor-pointer border-success bg-success-subtle';
      }
      if (labelDraft) {
        labelDraft.className = 'flex-fill p-2 border rounded-2 cursor-pointer bg-white';
      }
    } else {
      if (badge) {
        badge.className = 'badge bg-secondary';
        badge.innerText = '📝 Draft (Private)';
      }
      if (labelPub) {
        labelPub.className = 'flex-fill p-2 border rounded-2 cursor-pointer bg-white';
      }
      if (labelDraft) {
        labelDraft.className = 'flex-fill p-2 border rounded-2 cursor-pointer border-secondary bg-light';
      }
    }
  }

  // SEO Live Preview & Character Counters
  const seoTitleInput = document.getElementById('seoTitleInput');
  const seoDescInput = document.getElementById('seoDescInput');
  const postTitleInput = document.getElementById('postTitle');
  const postSlugInput = document.getElementById('postSlug');
  const serpTitle = document.getElementById('serpPreviewTitle');
  const serpDesc = document.getElementById('serpPreviewDesc');
  const serpUrl = document.getElementById('serpPreviewUrl');
  const baseUrl = "{{ url('/news') }}/";

  function updateSeoTitle() {
    if (!seoTitleInput) return;
    const len = seoTitleInput.value.length;
    const counter = document.getElementById('seoTitleCounter');
    const badge = document.getElementById('seoTitleBadge');
    if (counter) counter.innerText = len;

    if (badge) {
      if (len === 0) {
        badge.className = 'badge bg-light text-muted border';
        badge.innerText = 'Empty';
      } else if (len >= 40 && len <= 60) {
        badge.className = 'badge bg-success';
        badge.innerText = 'Optimal (' + len + ')';
      } else if (len > 60) {
        badge.className = 'badge bg-warning text-dark';
        badge.innerText = 'Too long (' + len + ')';
      } else {
        badge.className = 'badge bg-info-subtle text-info';
        badge.innerText = 'Short (' + len + ')';
      }
    }

    if (serpTitle) {
      serpTitle.innerText = seoTitleInput.value.trim() 
        || (postTitleInput?.value.trim() ? postTitleInput.value.trim() + ' – IASSW AIETS' : 'Post Title – IASSW AIETS');
    }
  }

  function updateSeoDesc() {
    if (!seoDescInput) return;
    const len = seoDescInput.value.length;
    const counter = document.getElementById('seoDescCounter');
    const badge = document.getElementById('seoDescBadge');
    if (counter) counter.innerText = len;

    if (badge) {
      if (len === 0) {
        badge.className = 'badge bg-light text-muted border';
        badge.innerText = 'Empty';
      } else if (len >= 120 && len <= 160) {
        badge.className = 'badge bg-success';
        badge.innerText = 'Optimal (' + len + ')';
      } else if (len > 160) {
        badge.className = 'badge bg-warning text-dark';
        badge.innerText = 'Too long (' + len + ')';
      } else {
        badge.className = 'badge bg-info-subtle text-info';
        badge.innerText = 'Short (' + len + ')';
      }
    }

    if (serpDesc) {
      serpDesc.innerText = seoDescInput.value.trim() 
        || document.getElementById('postExcerpt')?.value.trim()
        || 'Write a clear meta description or click Auto-Generate to create an engaging summary that appears in Google search results...';
    }
  }

  function updateSerpUrl() {
    if (!serpUrl) return;
    const slug = postSlugInput?.value.trim() || 'post-slug';
    serpUrl.innerText = baseUrl + slug;
  }

  if (seoTitleInput) seoTitleInput.addEventListener('input', updateSeoTitle);
  if (seoDescInput) seoDescInput.addEventListener('input', updateSeoDesc);
  if (postTitleInput) {
    postTitleInput.addEventListener('input', function() {
      if (!seoTitleInput.value) {
        if (serpTitle) serpTitle.innerText = this.value ? this.value + ' – IASSW AIETS' : 'Post Title – IASSW AIETS';
      }
      refreshKeywordChips(this.value);
    });
  }
  if (postSlugInput) postSlugInput.addEventListener('input', updateSerpUrl);

  // Suggestion Chips Click
  document.querySelectorAll('.chip-suggest').forEach(chip => {
    chip.addEventListener('click', function() {
      const title = postTitleInput?.value.trim() || 'Post Title';
      const pattern = this.getAttribute('data-pattern') || '{title} – IASSW AIETS';
      const newVal = pattern.replace('{title}', title);
      seoTitleInput.value = newVal;
      updateSeoTitle();
    });
  });

  // Excerpt & Content Fill buttons
  document.getElementById('btnFillExcerptToSeo')?.addEventListener('click', function() {
    const excerpt = document.getElementById('postExcerpt')?.value.trim();
    if (excerpt) {
      seoDescInput.value = excerpt.substring(0, 160);
      updateSeoDesc();
    } else {
      IasswDialogs.notify('Post Excerpt is currently empty. Please write an excerpt or use "Extract 1st Sentence".', 'warning');
    }
  });

  document.getElementById('btnFillContentLeadToSeo')?.addEventListener('click', function() {
    let text = '';
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['postContent']) {
      const html = CKEDITOR.instances['postContent'].getData();
      const div = document.createElement('div');
      div.innerHTML = html;
      text = (div.textContent || div.innerText || '').trim();
    } else {
      text = (document.getElementById('postContent')?.value || '').replace(/<[^>]*>/g, '').trim();
    }
    if (text) {
      const match = text.match(/([^\.!\?]+[\.!\?])/);
      let sentence = match ? match[0].trim() : text;
      if (sentence.length > 160) {
        sentence = sentence.substring(0, 157).trim() + '...';
      }
      seoDescInput.value = sentence;
      updateSeoDesc();
    } else {
      IasswDialogs.notify('Content is empty. Please write some content first.', 'warning');
    }
  });

  // Dynamic Keyword Suggestions from Title
  function refreshKeywordChips(title) {
    const container = document.getElementById('keywordSuggestionsContainer');
    if (!container) return;
    const stopWords = ['a', 'an', 'and', 'are', 'as', 'at', 'be', 'by', 'for', 'from', 'has', 'he', 'in', 'is', 'it', 'its', 'of', 'on', 'that', 'the', 'to', 'was', 'were', 'will', 'with', 'about', 'this', 'their'];
    const words = title.toLowerCase().replace(/[^\w\s]/g, '').split(/\s+/).filter(w => w.length > 3 && !stopWords.includes(w));
    const unique = [...new Set(words)].slice(0, 8);

    const oldChips = container.querySelectorAll('.kw-chip');
    oldChips.forEach(c => c.remove());
    const placeholder = document.getElementById('kwSuggestPlaceholder');

    if (unique.length > 0) {
      if (placeholder) placeholder.style.display = 'none';
      unique.forEach(word => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-xs btn-outline-primary py-0 px-2 rounded-pill kw-chip';
        btn.style.fontSize = '11px';
        btn.innerText = '+ ' + word;
        btn.addEventListener('click', function() {
          const kwInput = document.getElementById('seoKeywordsInput');
          if (kwInput) {
            const current = kwInput.value.trim();
            if (!current) {
              kwInput.value = word;
            } else if (!current.toLowerCase().includes(word.toLowerCase())) {
              kwInput.value = current + ', ' + word;
            }
          }
          this.classList.replace('btn-outline-primary', 'btn-success');
          this.disabled = true;
        });
        container.appendChild(btn);
      });
    } else {
      if (placeholder) placeholder.style.display = '';
    }
  }

  // 1-Click Auto-Generate SEO from Content
  document.getElementById('btnAutoGenerateSeo')?.addEventListener('click', function() {
    const btn = this;
    const origHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Analyzing...';
    btn.disabled = true;

    setTimeout(() => {
      const title = postTitleInput?.value.trim() || '';
      let excerpt = document.getElementById('postExcerpt')?.value.trim() || '';

      // Clean content
      let text = '';
      if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['postContent']) {
        const html = CKEDITOR.instances['postContent'].getData();
        const div = document.createElement('div');
        div.innerHTML = html;
        text = (div.textContent || div.innerText || '').trim();
      } else {
        text = (document.getElementById('postContent')?.value || '').replace(/<[^>]*>/g, '').trim();
      }

      // Auto SEO Title
      if (title) {
        if (!seoTitleInput.value.trim()) {
          const autoTitle = title.length > 45 ? title : (title + ' – IASSW AIETS');
          seoTitleInput.value = autoTitle.substring(0, 65);
        }
      }

      // Auto SEO Description
      if (!seoDescInput.value.trim()) {
        if (excerpt) {
          seoDescInput.value = excerpt.length > 160 ? excerpt.substring(0, 157) + '...' : excerpt;
        } else if (text) {
          const match = text.match(/([^\.!\?]+[\.!\?])/);
          let lead = match ? match[0].trim() : text;
          if (lead.length > 160) {
            lead = lead.substring(0, 157).trim() + '...';
          }
          seoDescInput.value = lead;
        }
      }

      // Auto SEO Keywords
      const kwInput = document.getElementById('seoKeywordsInput');
      if (kwInput && !kwInput.value.trim() && title) {
        const stopWords = ['a', 'an', 'and', 'are', 'as', 'at', 'be', 'by', 'for', 'from', 'has', 'in', 'is', 'it', 'of', 'on', 'that', 'the', 'to', 'with'];
        const words = title.toLowerCase().replace(/[^\w\s]/g, '').split(/\s+/).filter(w => w.length > 3 && !stopWords.includes(w));
        const unique = [...new Set(words)].slice(0, 5);
        if (unique.length) {
          kwInput.value = unique.join(', ') + ', social work';
        }
      }

      updateSeoTitle();
      updateSeoDesc();
      updateSerpUrl();
      if (title) refreshKeywordChips(title);

      btn.className = 'btn btn-sm btn-success fw-bold shadow-sm';
      btn.innerHTML = '<i class="fas fa-check me-1"></i> Generated!';
      setTimeout(() => {
        btn.className = 'btn btn-sm btn-outline-success fw-bold shadow-sm';
        btn.innerHTML = origHtml;
        btn.disabled = false;
      }, 2000);
    }, 300);
  });

  // Auto-toggle Event Details card when Events & Webinars / Workshops category is checked
  function syncEventCardVisibility() {
    const card = document.getElementById('eventDetailsCard');
    const secInput = document.getElementById('postSectionTypeInput');
    if (!card) return;
    const eventSlugs = ['events-calendar', 'workshops', 'webinars'];
    const anyEventCatChecked = Array.from(document.querySelectorAll('.js-post-cat-chk:checked'))
      .some(chk => eventSlugs.includes(chk.dataset.catSlug || ''));
    const forceEventMode = (secInput && secInput.value === 'events-calendar');
    if (anyEventCatChecked || forceEventMode) {
      card.classList.remove('d-none');
      if (anyEventCatChecked && secInput && secInput.value !== 'events-calendar') {
        secInput.value = 'events-calendar';
      }
    } else {
      card.classList.add('d-none');
    }
  }

  document.querySelectorAll('.js-post-cat-chk').forEach(chk => {
    chk.addEventListener('change', function() {
      const eventSlugs = ['events-calendar', 'workshops', 'webinars'];
      const anyEventCatChecked = Array.from(document.querySelectorAll('.js-post-cat-chk:checked'))
        .some(c => eventSlugs.includes(c.dataset.catSlug || ''));
      const secInput = document.getElementById('postSectionTypeInput');
      if (secInput) {
        if (anyEventCatChecked) {
          secInput.value = 'events-calendar';
        } else if (secInput.value === 'events-calendar') {
          secInput.value = 'news';
        }
      }
      syncEventCardVisibility();
    });
  });

  // Initialize counters on page load
  document.addEventListener('DOMContentLoaded', function() {
    updateSeoTitle();
    updateSeoDesc();
    updateSerpUrl();
    syncEventCardVisibility();
    if (postTitleInput?.value) {
      refreshKeywordChips(postTitleInput.value);
    }
  });
</script>
@endpush
