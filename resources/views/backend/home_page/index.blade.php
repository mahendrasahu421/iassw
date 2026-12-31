@extends('backend.layouts.master')
@section('title', 'Home Page Manager')

@section('content')
@php
  $activeSlidesCount = $slides->where('is_active', true)->count();
  $totalImagesCount = $slides->where('media_type', 'image')->sum(fn ($s) => count($s->all_image_paths));
  $videoSlidesCount = $slides->where('media_type', 'video')->count();
@endphp

<style>
  .hp-kpi {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    height: 100%;
  }
  .hp-kpi-ico {
    width: 44px;
    height: 44px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .hp-kpi-val {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
  }
  .hp-kpi-lbl {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    margin-top: 2px;
  }

  /* Segmented Tab Bar */
  .hp-tabs {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 6px;
    background: #eef2f7;
    padding: 5px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
  }
  .hp-tab-btn {
    border: 0;
    background: transparent;
    color: #475569;
    font-size: 13.5px;
    font-weight: 700;
    padding: 9px 18px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.16s ease;
    cursor: pointer;
  }
  .hp-tab-btn:hover {
    color: #0c4c81;
  }
  .hp-tab-btn.active {
    background: #ffffff;
    color: #0c4c81;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
  }

  /* Visual Slide Card */
  .hp-slide-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .hp-slide-card:hover {
    border-color: #93c5fd;
    box-shadow: 0 10px 24px rgba(12, 76, 129, 0.08);
  }
  .hp-slide-card.is-hidden {
    opacity: 0.72;
    background: #f8fafc;
  }
  .hp-slide-preview {
    position: relative;
    width: 100%;
    height: 195px;
    background: linear-gradient(135deg, #061a47 0%, #0c4c81 100%);
    overflow: hidden;
  }
  .hp-slide-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .hp-slide-preview-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(6, 26, 71, 0.25) 0%, rgba(6, 26, 71, 0.82) 100%);
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .hp-mini-strip {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-top: 10px;
  }
  .hp-mini-strip img {
    width: 48px;
    height: 30px;
    object-fit: cover;
    border-radius: 5px;
    border: 1px solid #cbd5e1;
  }
  .hp-section-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
  }
  .hp-pillar-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
    height: 100%;
  }
  .hp-pillar-num {
    width: 26px;
    height: 26px;
    border-radius: 7px;
    background: #0c4c81;
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .hp-upload-drop {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 16px;
    background: #f8fafc;
    transition: border-color 0.15s ease, background 0.15s ease;
  }
  .hp-upload-drop:hover {
    border-color: #0c4c81;
    background: #f0f9ff;
  }
</style>

<!-- Header Bar -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">Home Page Manager</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
      <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width:38px;height:38px;font-size:17px;">
        <i class="fa fa-home"></i>
      </span>
      <span>Dynamic Home Page Manager</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Manage Hero Banner images (multi-image slider), Hero Videos (MP4 / YouTube), and Home Page sections.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-secondary fw-semibold px-3" style="border-radius: 9px;">
      <i class="fa fa-arrow-up-right-from-square me-1"></i> View Live Home
    </a>
    <button type="button" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;" data-bs-toggle="modal" data-bs-target="#addSlideModal">
      <i class="fa fa-plus-circle me-1"></i> Add Hero Slide
    </button>
  </div>
</div>

<!-- Alerts -->
@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i><strong>{{ session('ok') }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if($errors->any())
  <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-left: 4px solid #ef4444 !important; border-radius: 10px;">
    <div class="fw-bold mb-1"><i class="fa fa-triangle-exclamation me-1"></i>Please fix the following errors:</div>
    <ul class="mb-0 small">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<!-- Summary KPI Strip -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="hp-kpi">
      <div class="hp-kpi-ico bg-primary-subtle text-primary"><i class="fa fa-layer-group"></i></div>
      <div>
        <div class="hp-kpi-val">{{ $slides->count() }}</div>
        <div class="hp-kpi-lbl">Total Hero Slides</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="hp-kpi">
      <div class="hp-kpi-ico bg-success-subtle text-success"><i class="fa fa-circle-check"></i></div>
      <div>
        <div class="hp-kpi-val">{{ $activeSlidesCount }}</div>
        <div class="hp-kpi-lbl">Active on Home Page</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="hp-kpi">
      <div class="hp-kpi-ico bg-info-subtle text-info"><i class="fa fa-images"></i></div>
      <div>
        <div class="hp-kpi-val">{{ $totalImagesCount }}</div>
        <div class="hp-kpi-lbl">Hero Banner Images</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="hp-kpi">
      <div class="hp-kpi-ico bg-danger-subtle text-danger"><i class="fa fa-video"></i></div>
      <div>
        <div class="hp-kpi-val">{{ $videoSlidesCount }}</div>
        <div class="hp-kpi-lbl">Hero Video Slides</div>
      </div>
    </div>
  </div>
</div>

<!-- Segmented Navigation Tabs -->
<div class="mb-4">
  <div class="hp-tabs" role="tablist">
    <button type="button" class="hp-tab-btn active" data-hp-tab="tab-hero">
      <i class="fa fa-photo-film"></i>
      <span>Hero Banner Slides</span>
      <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $slides->count() }}</span>
    </button>
    <button type="button" class="hp-tab-btn" data-hp-tab="tab-about">
      <i class="fa fa-building-columns"></i>
      <span>About &amp; 4 Core Pillars</span>
    </button>
    <button type="button" class="hp-tab-btn" data-hp-tab="tab-headings">
      <i class="fa fa-heading"></i>
      <span>News, Events &amp; Resources</span>
    </button>
  </div>
</div>

{{-- ================================================================
     TAB 1: HERO BANNER SLIDES (VISUAL CARDS)
     ================================================================ --}}
<div id="tab-hero" class="hp-tab-pane">
  @if($slides->isNotEmpty())
    <div class="row g-4 mb-4">
      @foreach($slides as $slide)
        @php
          $slideImgs = $slide->all_image_urls;
          $existingSlidePaths = $slide->all_image_paths;
        @endphp
        <div class="col-lg-6">
          <div class="hp-slide-card {{ $slide->is_active ? '' : 'is-hidden' }} h-100 d-flex flex-column">
            <!-- Visual Hero Preview -->
            <div class="hp-slide-preview">
              @if($slide->media_type === 'video')
                @if($slide->image_path)
                  <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}">
                @elseif($slide->youtube_id)
                  <img src="https://i.ytimg.com/vi/{{ $slide->youtube_id }}/hqdefault.jpg" alt="{{ $slide->title }}">
                @endif
              @else
                <img src="{{ $slideImgs[0] ?? $slide->image_url }}" alt="{{ $slide->title }}">
              @endif

              <div class="hp-slide-preview-overlay">
                <div class="d-flex justify-content-between align-items-start gap-2">
                  <div class="d-flex flex-wrap gap-1">
                    <span class="badge bg-dark bg-opacity-75 text-white px-2 py-1">Order #{{ $slide->sort_order }}</span>
                    @if($slide->media_type === 'video')
                      <span class="badge bg-danger px-2 py-1"><i class="fa fa-video me-1"></i>{{ $slide->youtube_id ? 'YouTube Video' : 'MP4 Video' }}</span>
                    @else
                      <span class="badge bg-primary px-2 py-1">
                        <i class="fa fa-images me-1"></i>{{ count($slideImgs) }} {{ count($slideImgs) === 1 ? 'Image' : 'Images' }}
                      </span>
                    @endif
                  </div>

                  <form method="POST" action="{{ route('admin.home-page.slides.toggle', $slide->id) }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $slide->is_active ? 'btn-success' : 'btn-secondary' }} rounded-pill px-3 fw-semibold" style="font-size: 11px;">
                      <i class="fa {{ $slide->is_active ? 'fa-eye' : 'fa-eye-slash' }} me-1"></i>{{ $slide->is_active ? 'Active' : 'Hidden' }}
                    </button>
                  </form>
                </div>

                <div>
                  @if($slide->badge_text)
                    <span class="badge bg-white bg-opacity-25 text-white mb-1" style="font-size: 10.5px;">{{ $slide->badge_text }}</span>
                  @endif
                  <div class="text-white fw-bold fs-5 lh-sm">
                    {{ $slide->title }}
                    @if($slide->title_highlight)
                      <span style="color: #fbbf24;"> {{ $slide->title_highlight }}</span>
                    @endif
                  </div>
                </div>
              </div>
            </div>

            <!-- Card Details & Controls -->
            <div class="p-3 flex-grow-1 d-flex flex-column">
              @if($slide->subtitle)
                <p class="text-muted small mb-2" style="line-height: 1.5;">{{ \Illuminate\Support\Str::limit($slide->subtitle, 150) }}</p>
              @endif

              @if($slide->media_type === 'image' && count($slideImgs) > 1)
                <div class="hp-mini-strip mb-2">
                  @foreach($slideImgs as $thumbUrl)
                    <img src="{{ $thumbUrl }}" alt="Slide thumbnail">
                  @endforeach
                </div>
              @endif

              <div class="d-flex flex-wrap gap-1 mb-3 mt-1">
                @if($slide->primary_btn_text)
                  <span class="badge bg-light text-dark border fw-semibold" style="font-size: 11.5px;">
                    <i class="fa fa-link text-primary me-1"></i>{{ $slide->primary_btn_text }} &rarr; <code>{{ $slide->primary_btn_url }}</code>
                  </span>
                @endif
                @if($slide->secondary_btn_text)
                  <span class="badge bg-light text-secondary border fw-normal" style="font-size: 11.5px;">
                    {{ $slide->secondary_btn_text }} &rarr; <code>{{ $slide->secondary_btn_url }}</code>
                  </span>
                @endif
              </div>

              <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-auto">
                <span class="small text-muted">
                  @if($slide->media_type === 'video')
                    <i class="fa fa-film me-1"></i>{{ \Illuminate\Support\Str::limit($slide->video_url, 36) }}
                  @else
                    <i class="fa fa-photo-film me-1"></i>Click Edit to add/remove multiple images
                  @endif
                </span>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" style="border-radius: 7px;" data-bs-toggle="modal" data-bs-target="#editSlideModal{{ $slide->id }}">
                    <i class="fa fa-pen-to-square me-1"></i> Edit Slide
                  </button>
                  <form method="POST" action="{{ route('admin.home-page.slides.destroy', $slide->id) }}" class="m-0" data-confirm="Delete this Hero Slide permanently?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 7px;" title="Delete Slide">
                      <i class="fa fa-trash-can"></i>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Edit Slide Modal -->
        <div class="modal fade" id="editSlideModal{{ $slide->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form method="POST" action="{{ route('admin.home-page.slides.update', $slide->id) }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
              @csrf
              @method('PUT')
              <div class="modal-header bg-light border-bottom flex-shrink-0">
                <h5 class="modal-title fw-bold"><i class="fa fa-pen-to-square text-primary me-2"></i>Edit Hero Slide #{{ $slide->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body p-4">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-semibold small text-uppercase text-muted">Media Type <span class="text-danger">*</span></label>
                    <select name="media_type" class="form-select js-slide-media-type" data-scope="edit{{ $slide->id }}">
                      <option value="image" @selected($slide->media_type === 'image')>Image Slide (Single or Multiple Images)</option>
                      <option value="video" @selected($slide->media_type === 'video')>Video Background (MP4 / YouTube)</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label fw-semibold small text-uppercase text-muted">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ $slide->sort_order }}">
                  </div>
                  <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                      <input type="hidden" name="is_active" value="0">
                      <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActive{{ $slide->id }}" @checked($slide->is_active)>
                      <label class="form-check-label fw-semibold" for="editActive{{ $slide->id }}">Active Live</label>
                    </div>
                  </div>

                  <!-- Current Images Preview & Remove Controls -->
                  @if(!empty($existingSlidePaths))
                    <div class="col-12">
                      <div class="p-3 bg-light border rounded-3">
                        <div class="fw-semibold small text-dark mb-2">
                          <i class="fa fa-images text-primary me-1"></i>Current Attached Images ({{ count($existingSlidePaths) }})
                          <span class="text-muted fw-normal">— Check any image to remove it</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                          @foreach($existingSlidePaths as $imgIdx => $rawPath)
                            <div class="border rounded-2 p-2 bg-white text-center shadow-sm" style="width: 128px;">
                              <img src="{{ \App\Models\HomeSlide::resolveAssetUrl($rawPath) }}" alt="Slide Image" class="rounded mb-1" style="width: 110px; height: 64px; object-fit: cover;">
                              <div class="form-check d-flex justify-content-center align-items-center gap-1 m-0">
                                <input class="form-check-input mt-0" type="checkbox" name="remove_images[]" value="{{ $rawPath }}" id="rmImg_{{ $slide->id }}_{{ $imgIdx }}">
                                <label class="form-check-label text-danger fw-semibold" for="rmImg_{{ $slide->id }}_{{ $imgIdx }}" style="font-size: 11px;">Remove</label>
                              </div>
                            </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  @endif

                  <!-- Multiple Image Upload -->
                  <div class="col-12">
                    <div class="hp-upload-drop row g-3">
                      <div class="col-md-7">
                        <label class="form-label fw-bold text-dark small mb-1">
                          <i class="fa fa-cloud-arrow-up text-primary me-1"></i>
                          <span class="js-img-lbl-edit{{ $slide->id }}">{{ $slide->media_type === 'video' ? 'Poster / Fallback Image (Optional)' : 'Upload Additional Image(s) — Select 1 or Multiple' }}</span>
                        </label>
                        <input type="file" name="images[]" multiple class="form-control js-multi-img-input" data-preview="editPreview_{{ $slide->id }}" accept=".jpg,.jpeg,.png,.webp,.gif,.svg,image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                        <div class="mt-2 d-flex flex-wrap align-items-center gap-1" style="font-size: 11px;">
                          <span class="badge bg-white text-dark border">JPG</span>
                          <span class="badge bg-white text-dark border">JPEG</span>
                          <span class="badge bg-white text-dark border">PNG</span>
                          <span class="badge bg-white text-dark border">WEBP</span>
                          <span class="badge bg-white text-dark border">GIF</span>
                          <span class="badge bg-primary-subtle text-primary border border-primary-subtle">SVG</span>
                          <span class="text-muted ms-1">&bull; Max 6 MB &bull; Hold <strong>Ctrl/Shift</strong> for multiple</span>
                        </div>
                        <div id="editPreview_{{ $slide->id }}" class="d-flex flex-wrap gap-2 mt-2"></div>
                      </div>
                      <div class="col-md-5">
                        <label class="form-label fw-semibold small text-dark mb-1">Or Add Image URL</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://example.com/banner.jpg">
                      </div>
                    </div>
                  </div>

                  <!-- Video Inputs -->
                  <div class="col-12 js-video-box-edit{{ $slide->id }} {{ $slide->media_type === 'video' ? '' : 'd-none' }}">
                    <div class="p-3 bg-danger-subtle bg-opacity-25 border border-danger-subtle rounded-3 row g-3">
                      <div class="col-md-6">
                        <label class="form-label fw-semibold small"><i class="fa fa-video text-danger me-1"></i>Upload Video File (MP4 / WEBM / MOV)</label>
                        <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/ogg,video/quicktime">
                        <small class="text-muted">Max 50 MB. Loops smoothly in hero background.</small>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label fw-semibold small">Or YouTube / Direct Video URL</label>
                        <input type="url" name="video_url" class="form-control" placeholder="https://youtube.com/watch?v=... or https://.../video.mp4" value="{{ str_starts_with((string)$slide->video_url, 'http') ? $slide->video_url : '' }}">
                      </div>
                    </div>
                  </div>

                  <div class="col-12"><hr class="my-1"></div>

                  <div class="col-md-4">
                    <label class="form-label fw-semibold small">Top Badge / Pill (Optional)</label>
                    <input type="text" name="badge_text" class="form-control" value="{{ $slide->badge_text }}" placeholder="e.g. Since 1928">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label fw-semibold small">Headline (Line 1) <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ $slide->title }}" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label fw-semibold small">Highlighted Accent (Line 2)</label>
                    <input type="text" name="title_highlight" class="form-control" value="{{ $slide->title_highlight }}">
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-semibold small">Subtitle / Description</label>
                    <textarea name="subtitle" class="form-control" rows="2">{{ $slide->subtitle }}</textarea>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label fw-semibold small">Primary Button Label</label>
                    <input type="text" name="primary_btn_text" class="form-control" value="{{ $slide->primary_btn_text }}">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label fw-semibold small">Primary Button URL</label>
                    <input type="text" name="primary_btn_url" class="form-control" value="{{ $slide->primary_btn_url }}">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label fw-semibold small">Secondary Button Label</label>
                    <input type="text" name="secondary_btn_text" class="form-control" value="{{ $slide->secondary_btn_text }}">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label fw-semibold small">Secondary Button URL</label>
                    <input type="text" name="secondary_btn_url" class="form-control" value="{{ $slide->secondary_btn_url }}">
                  </div>
                </div>
              </div>
              <div class="modal-footer bg-light border-top flex-shrink-0">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-floppy-disk me-1"></i> Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="hp-section-box text-center py-5 mb-4">
      <div class="mb-3 text-muted" style="font-size: 42px;"><i class="fa fa-photo-film"></i></div>
      <h5 class="fw-bold text-dark">No Hero Slides Yet</h5>
      <p class="text-muted small mb-3">Upload one or multiple images, or add a video background for your Home Page hero banner.</p>
      <button type="button" class="btn btn-primary fw-semibold px-4" data-bs-toggle="modal" data-bs-target="#addSlideModal">
        <i class="fa fa-plus me-1"></i> Add Your First Hero Slide
      </button>
    </div>
  @endif

  <!-- Quick Slider Playback Settings Bar -->
  <form method="POST" action="{{ route('admin.home-page.sections.update') }}" class="hp-section-box">
    @csrf
    {{-- Preserve other section fields when saving slider settings from Tab 1 --}}
    <input type="hidden" name="about_pill" value="{{ $settings['about_pill'] }}">
    <input type="hidden" name="about_heading" value="{{ $settings['about_heading'] }}">
    <input type="hidden" name="about_heading_accent" value="{{ $settings['about_heading_accent'] }}">
    <input type="hidden" name="about_description" value="{{ $settings['about_description'] }}">
    @foreach($settings['about_pillars'] as $idx => $pillar)
      <input type="hidden" name="pillars[{{ $idx }}][title]" value="{{ $pillar['title'] }}">
      <input type="hidden" name="pillars[{{ $idx }}][desc]" value="{{ $pillar['desc'] }}">
      <input type="hidden" name="pillars[{{ $idx }}][link_text]" value="{{ $pillar['link_text'] }}">
      <input type="hidden" name="pillars[{{ $idx }}][link_url]" value="{{ $pillar['link_url'] }}">
    @endforeach
    <input type="hidden" name="news_pill" value="{{ $settings['news_pill'] }}">
    <input type="hidden" name="news_heading" value="{{ $settings['news_heading'] }}">
    <input type="hidden" name="events_pill" value="{{ $settings['events_pill'] }}">
    <input type="hidden" name="events_heading" value="{{ $settings['events_heading'] }}">
    <input type="hidden" name="events_subtitle" value="{{ $settings['events_subtitle'] }}">
    <input type="hidden" name="resources_pill" value="{{ $settings['resources_pill'] }}">
    <input type="hidden" name="resources_heading" value="{{ $settings['resources_heading'] }}">
    <input type="hidden" name="resources_subtitle" value="{{ $settings['resources_subtitle'] }}">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex flex-wrap align-items-center gap-4">
        <div>
          <div class="fw-bold text-dark"><i class="fa fa-sliders text-primary me-1"></i>Hero Slider Playback</div>
          <div class="small text-muted">Applies automatically when 2+ hero images or slides are active.</div>
        </div>
        <div class="form-check form-switch m-0">
          <input type="hidden" name="slider_autoplay" value="0">
          <input class="form-check-input" type="checkbox" name="slider_autoplay" value="1" id="sliderAutoplayQuick" @checked($settings['slider_autoplay'])>
          <label class="form-check-label fw-semibold small" for="sliderAutoplayQuick">Auto-Play Slider</label>
        </div>
        <div class="d-flex align-items-center gap-2">
          <label class="small fw-semibold text-muted mb-0 text-nowrap" for="sliderIntervalQuick">Speed (ms):</label>
          <input type="number" id="sliderIntervalQuick" name="slider_interval" class="form-control form-control-sm" style="width: 110px;" min="2000" max="20000" step="500" value="{{ $settings['slider_interval'] }}">
        </div>
      </div>
      <button type="submit" class="btn btn-sm btn-outline-primary fw-semibold px-3" style="border-radius: 8px;">
        <i class="fa fa-save me-1"></i> Save Playback
      </button>
    </div>
  </form>
</div>

{{-- ================================================================
     TAB 2 & TAB 3: UNIFIED SECTIONS FORM
     ================================================================ --}}
<form method="POST" action="{{ route('admin.home-page.sections.update') }}" id="homeSectionsForm">
  @csrf
  <input type="hidden" name="slider_autoplay" value="{{ $settings['slider_autoplay'] ? '1' : '0' }}">
  <input type="hidden" name="slider_interval" value="{{ $settings['slider_interval'] }}">

  <!-- TAB 2: ABOUT & 4 CORE PILLARS -->
  <div id="tab-about" class="hp-tab-pane d-none">
    <div class="hp-section-box mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <div>
          <h5 class="fw-bold mb-0 text-dark"><i class="fa fa-building-columns text-primary me-2"></i>Who We Are / About Section</h5>
          <div class="small text-muted">Displayed immediately below the Hero Banner on the Home Page.</div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3" style="border-radius: 8px;">
          <i class="fa fa-floppy-disk me-1"></i> Save Changes
        </button>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Eyebrow Pill</label>
          <input type="text" name="about_pill" class="form-control" value="{{ $settings['about_pill'] }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Main Heading <span class="text-danger">*</span></label>
          <input type="text" name="about_heading" class="form-control" value="{{ $settings['about_heading'] }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Highlighted Accent</label>
          <input type="text" name="about_heading_accent" class="form-control" value="{{ $settings['about_heading_accent'] }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Intro Description <span class="text-danger">*</span></label>
          <textarea name="about_description" class="form-control" rows="3" required>{{ $settings['about_description'] }}</textarea>
        </div>
      </div>
    </div>

    <div class="hp-section-box">
      <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <div>
          <h5 class="fw-bold mb-0 text-dark"><i class="fa fa-grid-2 text-primary me-2"></i>Four Core Pillar Cards</h5>
          <div class="small text-muted">4-column feature cards highlighting IASSW's core mission areas.</div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3" style="border-radius: 8px;">
          <i class="fa fa-floppy-disk me-1"></i> Save Pillars
        </button>
      </div>

      <div class="row g-3">
        @foreach($settings['about_pillars'] as $idx => $pillar)
          <div class="col-md-6">
            <div class="hp-pillar-box">
              <div class="d-flex align-items-center gap-2 mb-3">
                <span class="hp-pillar-num">0{{ $idx + 1 }}</span>
                <span class="fw-bold text-dark">{{ $pillar['title'] }}</span>
              </div>
              <div class="mb-2">
                <label class="form-label small fw-semibold mb-1">Pillar Title</label>
                <input type="text" name="pillars[{{ $idx }}][title]" class="form-control form-control-sm" value="{{ $pillar['title'] }}" required>
              </div>
              <div class="mb-2">
                <label class="form-label small fw-semibold mb-1">Short Description</label>
                <textarea name="pillars[{{ $idx }}][desc]" class="form-control form-control-sm" rows="2" required>{{ $pillar['desc'] }}</textarea>
              </div>
              <div class="row g-2">
                <div class="col-6">
                  <label class="form-label small fw-semibold mb-1">Link Label</label>
                  <input type="text" name="pillars[{{ $idx }}][link_text]" class="form-control form-control-sm" value="{{ $pillar['link_text'] }}">
                </div>
                <div class="col-6">
                  <label class="form-label small fw-semibold mb-1">Link URL</label>
                  <input type="text" name="pillars[{{ $idx }}][link_url]" class="form-control form-control-sm" value="{{ $pillar['link_url'] }}">
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- TAB 3: NEWS, EVENTS & RESOURCES HEADINGS -->
  <div id="tab-headings" class="hp-tab-pane d-none">
    <div class="row g-4">
      <div class="col-12">
        <div class="hp-section-box">
          <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h5 class="fw-bold mb-0 text-dark"><i class="fa fa-newspaper text-primary me-2"></i>Latest News &amp; Announcements Section</h5>
            <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-secondary">Manage News Posts &rarr;</a>
          </div>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Eyebrow Pill</label>
              <input type="text" name="news_pill" class="form-control" value="{{ $settings['news_pill'] }}">
            </div>
            <div class="col-md-8">
              <label class="form-label fw-semibold small">Section Heading</label>
              <input type="text" name="news_heading" class="form-control" value="{{ $settings['news_heading'] }}">
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="hp-section-box">
          <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h5 class="fw-bold mb-0 text-dark"><i class="fa fa-calendar-check text-primary me-2"></i>Upcoming Events &amp; Calls Section</h5>
            <a href="{{ route('admin.content.index', 'event') }}" class="btn btn-sm btn-outline-secondary">Manage Events &rarr;</a>
          </div>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Eyebrow Pill</label>
              <input type="text" name="events_pill" class="form-control" value="{{ $settings['events_pill'] }}">
            </div>
            <div class="col-md-8">
              <label class="form-label fw-semibold small">Section Heading</label>
              <input type="text" name="events_heading" class="form-control" value="{{ $settings['events_heading'] }}">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Section Subtitle</label>
              <input type="text" name="events_subtitle" class="form-control" value="{{ $settings['events_subtitle'] }}">
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="hp-section-box">
          <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h5 class="fw-bold mb-0 text-dark"><i class="fa fa-book-open text-primary me-2"></i>Explore Knowledge &amp; Resources Section</h5>
            <a href="{{ url('/resources') }}" target="_blank" class="btn btn-sm btn-outline-secondary">View Resource Library &rarr;</a>
          </div>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Eyebrow Pill</label>
              <input type="text" name="resources_pill" class="form-control" value="{{ $settings['resources_pill'] }}">
            </div>
            <div class="col-md-8">
              <label class="form-label fw-semibold small">Section Heading</label>
              <input type="text" name="resources_heading" class="form-control" value="{{ $settings['resources_heading'] }}">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Section Subtitle</label>
              <input type="text" name="resources_subtitle" class="form-control" value="{{ $settings['resources_subtitle'] }}">
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary fw-semibold px-4 py-2 shadow-sm" style="border-radius: 9px;">
          <i class="fa fa-floppy-disk me-1"></i> Save Section Headings
        </button>
      </div>
    </div>
  </div>
</form>

<!-- Add New Hero Slide Modal -->
<div class="modal fade" id="addSlideModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <form method="POST" action="{{ route('admin.home-page.slides.store') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      @csrf
      <div class="modal-header bg-light border-bottom flex-shrink-0">
        <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Add Hero Banner Slide (Images or Video)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold small text-uppercase text-muted">Media Type <span class="text-danger">*</span></label>
            <select name="media_type" class="form-select js-slide-media-type" data-scope="new">
              <option value="image">Image Slide — Single or Multiple Images</option>
              <option value="video">Video Background — Upload MP4/WEBM or YouTube URL</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small text-uppercase text-muted">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ ($slides->max('sort_order') ?? 0) + 1 }}">
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <div class="form-check form-switch mb-2">
              <input type="hidden" name="is_active" value="0">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newSlideActive" checked>
              <label class="form-check-label fw-semibold" for="newSlideActive">Active Live</label>
            </div>
          </div>

          <!-- Image Mode Box -->
          <div class="col-12 js-img-box-new">
            <div class="hp-upload-drop row g-3">
              <div class="col-md-7">
                <label class="form-label fw-bold text-dark small mb-1"><i class="fa fa-cloud-arrow-up text-primary me-1"></i>Upload Image(s) — Select 1 or Multiple</label>
                <input type="file" name="images[]" multiple class="form-control js-multi-img-input" data-preview="newSlidePreview" accept=".jpg,.jpeg,.png,.webp,.gif,.svg,image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                <div class="mt-2 d-flex flex-wrap align-items-center gap-1" style="font-size: 11px;">
                  <span class="badge bg-white text-dark border">JPG</span>
                  <span class="badge bg-white text-dark border">JPEG</span>
                  <span class="badge bg-white text-dark border">PNG</span>
                  <span class="badge bg-white text-dark border">WEBP</span>
                  <span class="badge bg-white text-dark border">GIF</span>
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle">SVG</span>
                  <span class="text-muted ms-1">&bull; Max 6 MB &bull; Hold <strong>Ctrl/Shift</strong> for multiple</span>
                </div>
                <div id="newSlidePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
              </div>
              <div class="col-md-5">
                <label class="form-label fw-semibold small text-dark mb-1">Or External Image URL</label>
                <input type="url" name="image_url" class="form-control" placeholder="https://example.com/banner.jpg">
              </div>
            </div>
          </div>

          <!-- Video Mode Box -->
          <div class="col-12 js-video-box-new d-none">
            <div class="p-3 bg-danger-subtle bg-opacity-25 border border-danger-subtle rounded-3 row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold small"><i class="fa fa-video text-danger me-1"></i>Upload Video File (MP4 / WEBM / MOV)</label>
                <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/ogg,video/quicktime">
                <small class="text-muted">Max 50 MB. Loops smoothly in hero background.</small>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold small">Or YouTube / Direct Video URL</label>
                <input type="url" name="video_url" class="form-control" placeholder="https://youtube.com/watch?v=... or https://.../hero.mp4">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold small">Poster / Fallback Image (Optional)</label>
                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.svg,image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                <small class="text-muted">Shown instantly while video loads.</small>
              </div>
            </div>
          </div>

          <div class="col-12"><hr class="my-1"></div>

          <div class="col-md-4">
            <label class="form-label fw-semibold small">Top Badge / Pill (Optional)</label>
            <input type="text" name="badge_text" class="form-control" placeholder="e.g. Global Network Since 1928">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold small">Headline (Line 1) <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="Advancing Global" required>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold small">Highlighted Accent (Line 2)</label>
            <input type="text" name="title_highlight" class="form-control" value="Social Work Excellence">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold small">Subtitle / Description</label>
            <textarea name="subtitle" class="form-control" rows="2">Promoting excellence in social work education, research and scholarship in pursuit of a more just and equitable world.</textarea>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Primary Button Label</label>
            <input type="text" name="primary_btn_text" class="form-control" value="About IASSW">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Primary Button URL</label>
            <input type="text" name="primary_btn_url" class="form-control" value="/about">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Secondary Button Label</label>
            <input type="text" name="secondary_btn_text" class="form-control" value="Become a Member">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Secondary Button URL</label>
            <input type="text" name="secondary_btn_url" class="form-control" value="/members">
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top flex-shrink-0">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-plus me-1"></i> Save Hero Slide</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Segmented tabs switcher with localStorage persistence
  const tabBtns = document.querySelectorAll('.hp-tab-btn');
  const tabPanes = document.querySelectorAll('.hp-tab-pane');
  function activateTab(id) {
    tabBtns.forEach(b => b.classList.toggle('active', b.dataset.hpTab === id));
    tabPanes.forEach(p => p.classList.toggle('d-none', p.id !== id));
    try { localStorage.setItem('iassw_hp_active_tab', id); } catch (e) {}
  }
  tabBtns.forEach(btn => btn.addEventListener('click', () => activateTab(btn.dataset.hpTab)));
  try {
    const saved = localStorage.getItem('iassw_hp_active_tab');
    if (saved && document.getElementById(saved)) activateTab(saved);
  } catch (e) {}

  // Toggle Image vs Video boxes inside Add / Edit modals
  document.querySelectorAll('.js-slide-media-type').forEach(function (sel) {
    sel.addEventListener('change', function () {
      const scope = this.dataset.scope;
      const isVideo = this.value === 'video';
      const vBox = document.querySelector('.js-video-box-' + scope);
      const iBox = document.querySelector('.js-img-box-' + scope);
      const iLbl = document.querySelector('.js-img-lbl-' + scope);
      if (vBox) vBox.classList.toggle('d-none', !isVideo);
      if (iBox) iBox.classList.toggle('d-none', isVideo);
      if (iLbl) iLbl.textContent = isVideo
        ? 'Poster / Fallback Image (Optional)'
        : 'Upload Additional Image(s) — Select 1 or Multiple';
    });
  });

  // Live thumbnail previews when choosing multiple images
  document.querySelectorAll('.js-multi-img-input').forEach(function (input) {
    input.addEventListener('change', function () {
      const wrap = document.getElementById(this.dataset.preview);
      if (!wrap) return;
      wrap.innerHTML = '';
      Array.from(this.files || []).forEach(function (file) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.alt = file.name;
        img.style.width = '74px';
        img.style.height = '48px';
        img.style.objectFit = 'cover';
        img.style.borderRadius = '6px';
        img.style.border = '1px solid #93c5fd';
        wrap.appendChild(img);
      });
    });
  });
});
</script>
@endpush
@endsection
