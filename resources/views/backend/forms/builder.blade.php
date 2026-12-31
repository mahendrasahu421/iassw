@extends('backend.layouts.master')
@section('title', 'Form Builder: ' . $form->name)

@push('styles')
<style>
  /* Modern 3-Column Form Builder Studio */
  .form-builder-studio {
    height: calc(100vh - 122px);
    min-height: 620px;
    display: flex;
    flex-direction: column;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 2px 14px rgba(15, 23, 42, 0.05);
    overflow: hidden;
  }

  /* Studio Header */
  .builder-header {
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    z-index: 10;
  }
  .fb-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
  }
  .fb-back-btn {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.15s ease;
    flex-shrink: 0;
  }
  .fb-back-btn:hover {
    background: #e2e8f0;
    color: #0f172a;
  }
  .fb-title-text {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.25;
  }
  .fb-meta-sub {
    font-size: 11.5px;
    color: #64748b;
  }
  .fb-view-switcher {
    display: inline-flex;
    align-items: center;
    background: #f1f5f9;
    padding: 3px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    gap: 2px;
  }
  .fb-view-btn {
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .fb-view-btn.active {
    background: #ffffff;
    color: #0f172a;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
  }

  /* 3-Column Workspace */
  .builder-workspace {
    flex: 1;
    display: flex;
    min-height: 0;
    overflow: hidden;
    background: #f1f5f9;
  }

  /* Left Palette Sidebar (Compact 225px) */
  .palette-sidebar {
    width: 225px;
    flex-shrink: 0;
    background: #ffffff;
    border-right: 1px solid #e2e8f0;
    overflow-y: auto;
    padding: 12px;
  }
  .palette-sidebar::-webkit-scrollbar,
  .canvas-center::-webkit-scrollbar,
  .inspector-sidebar::-webkit-scrollbar {
    width: 6px;
  }
  .palette-sidebar::-webkit-scrollbar-thumb,
  .canvas-center::-webkit-scrollbar-thumb,
  .inspector-sidebar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 999px;
  }
  .fb-palette-group-title {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #94a3b8;
    margin: 12px 0 6px 4px;
  }
  .palette-group:first-child .fb-palette-group-title {
    margin-top: 2px;
  }
  .field-palette-item {
    padding: 7px 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    cursor: grab;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
    transition: all 0.15s ease;
    margin-bottom: 5px;
    user-select: none;
  }
  .field-palette-item:hover {
    background: #eff6ff;
    border-color: #3b82f6;
    color: #1d4ed8;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(59, 130, 246, 0.12);
  }
  .field-palette-item i.fb-p-icon {
    width: 18px;
    text-align: center;
    color: #0284c7;
    font-size: 12px;
  }
  .field-palette-item .fb-p-plus {
    margin-left: auto;
    font-size: 10px;
    color: #94a3b8;
  }
  .field-palette-item:hover .fb-p-plus {
    color: #0284c7;
  }

  /* Center Canvas (Maximum Breathing Room) */
  .canvas-center {
    flex: 1;
    min-width: 0;
    overflow-y: auto;
    padding: 20px 22px 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
    background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
    background-size: 18px 18px;
  }
  .canvas-container {
    width: 100%;
    max-width: 820px;
    min-height: 520px;
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
    padding: 24px 26px;
    transition: max-width 0.25s ease;
  }
  .canvas-container.mobile-preview {
    max-width: 410px !important;
    padding: 16px !important;
  }
  .canvas-container.mobile-preview .canvas-col {
    flex: 0 0 100% !important;
    max-width: 100% !important;
  }
  .canvas-header {
    padding-bottom: 16px;
    margin-bottom: 18px;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
  }
  .canvas-header h3 {
    font-size: 1.3rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 4px;
  }

  /* Canvas Field Card (Zero Overflow, Clean Top Micro-Bar) */
  .canvas-col {
    min-width: 0;
  }
  .canvas-field-card {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 13px 13px;
    background: #ffffff;
    position: relative;
    cursor: pointer;
    transition: all 0.15s ease;
    min-width: 0;
    overflow: hidden;
    height: 100%;
  }
  .canvas-field-card:hover {
    border-color: #93c5fd;
    box-shadow: 0 3px 10px rgba(37, 99, 235, 0.08);
  }
  .canvas-field-card.selected {
    border: 2px solid #0284c7 !important;
    background: #f8fbff !important;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
  }
  .canvas-field-card.is-divider-card {
    background: #f8fafc;
    border-style: dashed;
    border-color: #cbd5e1;
    padding: 10px 14px;
  }

  /* Top Micro-Toolbar inside each Field Card (No Floating Overlaps!) */
  .fb-card-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    margin-bottom: 7px;
    padding-bottom: 6px;
    border-bottom: 1px dashed #eef2f6;
  }
  .fb-card-meta {
    display: flex;
    align-items: center;
    gap: 5px;
    min-width: 0;
    flex-wrap: nowrap;
    overflow: hidden;
  }
  .drag-handle {
    cursor: grab;
    color: #94a3b8;
    padding: 2px 3px;
    font-size: 12px;
    flex-shrink: 0;
  }
  .drag-handle:hover {
    color: #0284c7;
  }
  .fb-type-chip {
    font-size: 9.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.02em;
    padding: 1px 5px;
    border-radius: 4px;
    background: #eff6ff;
    color: #1d4ed8;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .width-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 1px 5px;
    border-radius: 4px;
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .fb-cond-chip {
    font-size: 9.5px;
    font-weight: 700;
    padding: 1px 5px;
    border-radius: 4px;
    background: #fef3c7;
    color: #b45309;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .card-actions {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    opacity: 0.35;
    transition: opacity 0.15s ease;
    flex-shrink: 0;
  }
  .canvas-field-card:hover .card-actions,
  .canvas-field-card.selected .card-actions {
    opacity: 1;
  }
  .fb-mini-act {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    padding: 0;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .fb-mini-act.clone-btn { color: #0284c7; }
  .fb-mini-act.clone-btn:hover { background: #e0f2fe; border-color: #7dd3fc; }
  .fb-mini-act.delete-btn { color: #dc2626; }
  .fb-mini-act.delete-btn:hover { background: #fef2f2; border-color: #fca5a5; }

  /* Card Label & Preview Controls (Whole card clickable!) */
  .fb-field-label {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.35;
    margin-bottom: 4px;
    word-break: break-word;
  }
  .fb-field-help {
    font-size: 11.5px;
    color: #64748b;
    margin-bottom: 7px;
    line-height: 1.35;
  }
  .field-preview-widget {
    pointer-events: none;
    user-select: none;
  }
  .fb-preview-input,
  .fb-preview-select {
    width: 100%;
    height: 34px;
    padding: 0 10px;
    border-radius: 7px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #64748b;
    font-size: 12.5px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    overflow: hidden;
  }
  .fb-preview-input span,
  .fb-preview-select span {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .fb-preview-textarea {
    width: 100%;
    min-height: 54px;
    padding: 7px 10px;
    border-radius: 7px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #64748b;
    font-size: 12.5px;
  }
  .fb-divider-banner {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 4px 0 2px;
  }
  .fb-divider-banner span {
    font-size: 12.5px;
    font-weight: 800;
    color: #0284c7;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    white-space: nowrap;
  }
  .fb-divider-banner::after {
    content: "";
    flex: 1;
    height: 1.5px;
    background: linear-gradient(90deg, #bae6fd, transparent);
  }

  /* Right Inspector Sidebar (Clean 305px) */
  .inspector-sidebar {
    width: 305px;
    flex-shrink: 0;
    background: #ffffff;
    border-left: 1px solid #e2e8f0;
    overflow-y: auto;
    padding: 15px 16px;
  }
  .fb-insp-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-bottom: 12px;
    margin-bottom: 14px;
    border-bottom: 1px solid #e2e8f0;
  }
  .fb-insp-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    margin-bottom: 5px;
  }
  .inspector-sidebar .form-control-sm,
  .inspector-sidebar .form-select-sm {
    border-radius: 7px;
    border-color: #cbd5e1;
    font-size: 13px;
    padding: 6px 10px;
  }
  .inspector-sidebar .form-control-sm:focus,
  .inspector-sidebar .form-select-sm:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
  }

  /* Segmented Width Picker (Replaces native select — Zero caret artifact!) */
  .fb-width-segmented {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 4px;
    background: #f1f5f9;
    padding: 3px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
  }
  .fb-width-seg-btn {
    border: none;
    background: transparent;
    color: #475569;
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 0;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .fb-width-seg-btn.active {
    background: #0284c7;
    color: #ffffff;
    box-shadow: 0 1px 3px rgba(2, 132, 199, 0.3);
  }
  .fb-insp-section-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    padding: 11px 12px;
    margin-bottom: 12px;
  }

  .ghost-placeholder {
    background: #e0f2fe;
    border: 2px dashed #0284c7;
    border-radius: 10px;
    height: 76px;
  }

  /* Floating Toast */
  .fb-toast {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 2000;
    background: #0f172a;
    color: #ffffff;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.25);
    display: flex;
    align-items: center;
    gap: 8px;
    opacity: 0;
    transform: translateY(10px);
    pointer-events: none;
    transition: all 0.2s ease;
  }
  .fb-toast.show {
    opacity: 1;
    transform: translateY(0);
  }
</style>
@endpush

@section('content')
<div class="form-builder-studio">
  <!-- Top Navigation & Actions Bar -->
  <div class="builder-header">
    <div class="fb-header-left">
      <a href="{{ route('admin.forms.index') }}" class="fb-back-btn" title="Back to Forms">
        <i class="fa fa-arrow-left"></i>
      </a>
      <div class="min-w-0">
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <span class="fb-title-text">{{ $form->name }}</span>
          @if($version->status === 'published')
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 11px;">
              <i class="fa fa-check-circle me-1"></i> v{{ $version->version_number }} Live
            </span>
          @else
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1" style="font-size: 11px;">
              <i class="fa fa-pen me-1"></i> v{{ $version->version_number }} Draft
            </span>
          @endif
        </div>
        <div class="fb-meta-sub">Code: <code>{{ $form->code }}</code> &bull; <strong id="totalFieldsCount">{{ $fields->count() }}</strong> fields on canvas</div>
      </div>
    </div>

    <!-- Center Preview & Studio Focus Switcher -->
    <div class="d-flex align-items-center gap-2">
      <div class="fb-view-switcher" role="group">
        <button type="button" class="fb-view-btn active" id="btnViewDesktop" title="Desktop View">
          <i class="fa fa-desktop me-1"></i> Desktop
        </button>
        <button type="button" class="fb-view-btn" id="btnViewMobile" title="Mobile View">
          <i class="fa fa-mobile-alt me-1"></i> Mobile
        </button>
      </div>
      <button type="button" class="btn btn-sm btn-light border text-secondary" id="btnToggleFocusMode" title="Expand / Collapse Admin Sidebar">
        <i class="fa fa-expand-alt"></i>
      </button>
    </div>

    <!-- Save & Publish Buttons -->
    <div class="d-flex align-items-center gap-2">
      <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" id="btnLivePreviewModal">
        <i class="fa fa-eye me-1"></i> Preview
      </button>

      <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold" id="btnSaveDraft">
        <i class="fa fa-save me-1"></i> Save Draft
      </button>

      <button type="button" class="btn btn-sm btn-success fw-semibold shadow-sm px-3" id="btnPublish">
        <i class="fa fa-paper-plane me-1"></i> Publish Version
      </button>
    </div>
  </div>

  <!-- 3-Column Studio Workspace -->
  <div class="builder-workspace">
    <!-- 1. Left Sidebar: Field Palette -->
    <div class="palette-sidebar">
      <div class="mb-2">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-search"></i></span>
          <input type="text" id="paletteSearch" class="form-control border-start-0 ps-0" placeholder="Search fields...">
        </div>
      </div>

      <div id="paletteAccordion">
        @foreach($fieldTypes as $groupKey => $group)
        <div class="palette-group" data-group="{{ $groupKey }}">
          <div class="fb-palette-group-title">{{ $group['label'] }}</div>
          <div class="d-flex flex-column">
            @foreach($group['types'] as $typeKey => $type)
            <div class="field-palette-item" draggable="true" data-type="{{ $typeKey }}" data-name="{{ $type['name'] }}" data-icon="{{ $type['icon'] }}">
              <i class="{{ $type['icon'] }} fb-p-icon"></i>
              <span class="text-truncate">{{ $type['name'] }}</span>
              <i class="fa fa-plus fb-p-plus"></i>
            </div>
            @endforeach
          </div>
        </div>
        @endforeach
      </div>
    </div>

    <!-- 2. Center Column: Canvas Studio -->
    <div class="canvas-center" id="canvasScrollArea">
      <div class="canvas-container" id="formCanvas">
        <div class="canvas-header">
          <h3 id="previewFormTitle">{{ $form->name }}</h3>
          <p class="text-muted small mb-0">{{ $form->description ?: 'Please fill out all required details below.' }}</p>
        </div>

        <!-- Drop area row for fields -->
        <div class="row g-3" id="fieldsDropZone" style="min-height: 350px;">
          <!-- Field cards rendered via JavaScript -->
        </div>

        <div id="emptyCanvasNotice" class="text-center py-5 text-muted {{ $fields->count() > 0 ? 'd-none' : '' }}">
          <i class="fa fa-hand-pointer fa-3x text-muted mb-3 opacity-50"></i>
          <h5>Form Canvas is Empty</h5>
          <p class="small text-muted">Click or drag any element from the left sidebar to add fields here.</p>
        </div>
      </div>
    </div>

    <!-- 3. Right Column: Field Properties Inspector -->
    <div class="inspector-sidebar" id="inspectorSidebar">
      <div id="noSelectionNotice" class="text-center py-5 px-2 text-muted">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 54px; height: 54px; background: #f1f5f9; color: #64748b;">
          <i class="fa fa-sliders-h fs-5"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">No Field Selected</h6>
        <p class="small text-muted mb-0">Click any field card on the canvas to edit its label, width, options, validation, or conditional rules.</p>
      </div>

      <div id="inspectorContent" class="d-none">
        <div class="fb-insp-header">
          <div class="d-flex align-items-center gap-2 min-w-0">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 28px; height: 28px; background: #e0f2fe; color: #0284c7; flex-shrink: 0;">
              <i id="inspFieldIcon" class="fa fa-font" style="font-size: 12px;"></i>
            </span>
            <span class="fw-bold text-dark small text-truncate" id="inspFieldTypeName">TEXT</span>
          </div>
          <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10.5px;" id="inspFieldKeyBadge">key</span>
        </div>

        <form id="fieldInspectorForm" onsubmit="return false;">
          <!-- General Properties -->
          <div class="mb-3">
            <label class="fb-insp-label" for="propLabel">Field Label <span class="text-danger">*</span></label>
            <input type="text" id="propLabel" class="form-control form-control-sm" required>
          </div>

          <div class="mb-3">
            <label class="fb-insp-label" for="propFieldKey">Unique Field Key <span class="text-danger">*</span></label>
            <input type="text" id="propFieldKey" class="form-control form-control-sm font-monospace" required>
            <small class="text-muted" style="font-size: 11px;">Internal ID (e.g. <code>rep_full_name</code>)</small>
          </div>

          <!-- Width Segmented Buttons + Required Toggle -->
          <div class="fb-insp-section-card">
            <div class="mb-3">
              <label class="fb-insp-label">Field Width</label>
              <input type="hidden" id="propWidth" value="100%">
              <div class="fb-width-segmented" id="propWidthGroup">
                <button type="button" class="fb-width-seg-btn" data-width="25%">25%</button>
                <button type="button" class="fb-width-seg-btn" data-width="50%">50%</button>
                <button type="button" class="fb-width-seg-btn" data-width="75%">75%</button>
                <button type="button" class="fb-width-seg-btn" data-width="100%">100%</button>
              </div>
            </div>

            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
              <label class="small fw-semibold text-dark mb-0" for="propRequired">Required Field</label>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="propRequired">
              </div>
            </div>
          </div>

          <div class="mb-3" id="propPlaceholderGroup">
            <label class="fb-insp-label" for="propPlaceholder">Placeholder Text</label>
            <input type="text" id="propPlaceholder" class="form-control form-control-sm">
          </div>

          <div class="mb-3">
            <label class="fb-insp-label" for="propHelpText">Help Text / Subtitle</label>
            <textarea id="propHelpText" class="form-control form-control-sm" rows="2"></textarea>
          </div>

          <div class="mb-3" id="propDefaultGroup">
            <label class="fb-insp-label" for="propDefaultValue">Default Value</label>
            <input type="text" id="propDefaultValue" class="form-control form-control-sm">
          </div>

          <!-- Options Manager -->
          <div class="fb-insp-section-card d-none" id="propOptionsGroup">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <label class="fb-insp-label mb-0">Choices &amp; Options</label>
              <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px;" id="btnAddOptionBtn">
                <i class="fa fa-plus me-1"></i>Add
              </button>
            </div>
            <div id="optionsListContainer" class="d-flex flex-column gap-1"></div>
          </div>

          <!-- Compound Conditional Logic Accordion -->
          <div class="accordion mb-3" id="conditionalAccordion">
            <div class="accordion-item border rounded-3 overflow-hidden">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed py-2 px-3 small fw-bold text-dark bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCond">
                  <i class="fa fa-code-branch me-2 text-warning"></i> Conditional Visibility
                </button>
              </h2>
              <div id="collapseCond" class="accordion-collapse collapse" data-bs-parent="#conditionalAccordion">
                <div class="accordion-body p-3">
                  <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="enableConditional">
                    <label class="form-check-label small fw-semibold" for="enableConditional">Enable Conditional Logic</label>
                  </div>

                  <div id="conditionalConfigBody" class="d-none">
                    <div class="d-flex align-items-center gap-2 mb-2">
                      <span class="small text-muted">Show if</span>
                      <select id="condOperator" class="form-select form-select-sm" style="width: 100px;">
                        <option value="AND">ALL (AND)</option>
                        <option value="OR">ANY (OR)</option>
                      </select>
                      <span class="small text-muted">match:</span>
                    </div>

                    <div id="condRulesContainer" class="d-flex flex-column gap-2 mb-2"></div>

                    <button type="button" class="btn btn-sm btn-light border w-100" id="btnAddRuleBtn">
                      <i class="fa fa-plus me-1 text-primary"></i> Add Condition Rule
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Validation Rules -->
          <div class="fb-insp-section-card">
            <div class="row g-2 mb-2">
              <div class="col-6">
                <label class="fb-insp-label" for="propMin">Min Len / Val</label>
                <input type="number" id="propMin" class="form-control form-control-sm">
              </div>
              <div class="col-6">
                <label class="fb-insp-label" for="propMax">Max Len / Val</label>
                <input type="number" id="propMax" class="form-control form-control-sm">
              </div>
            </div>
            <div>
              <label class="fb-insp-label" for="propErrorMessage">Custom Error Message</label>
              <input type="text" id="propErrorMessage" class="form-control form-control-sm" placeholder="e.g. Please enter a valid value">
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Toast Feedback -->
<div id="fbToast" class="fb-toast">
  <i class="fa fa-check-circle text-success"></i>
  <span id="fbToastMsg">Saved!</span>
</div>

<!-- Live Preview Modal -->
<div class="modal fade" id="livePreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
          <i class="fa fa-eye text-primary"></i> Live Form Preview &amp; Conditional Simulator
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 bg-light">
        <div class="card border-0 shadow-sm rounded-3">
          <div class="card-body p-4">
            <form id="previewSimulationForm" class="row g-3"></form>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Preview</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const formMeta = {
  id: {{ $form->id }},
  versionId: {{ $version->id }},
  saveUrl: "{{ route('admin.forms.save-layout', ['form' => $form->id, 'version' => $version->id]) }}",
  publishUrl: "{{ route('admin.forms.publish', ['form' => $form->id, 'version' => $version->id]) }}",
  versionBaseUrl: "{{ url('/admin/forms/' . $form->id . '/version') }}",
  csrf: "{{ csrf_token() }}",
};

let formFields = {!! json_encode($fields->map(function($f) {
  return [
    'id' => $f->id,
    'field_key' => $f->field_key,
    'label' => $f->label,
    'field_type' => $f->field_type,
    'placeholder' => $f->placeholder,
    'help_text' => $f->help_text,
    'default_value' => $f->default_value,
    'is_required' => (bool) $f->is_required,
    'min_length' => $f->min_length,
    'max_length' => $f->max_length,
    'min_value' => $f->min_value,
    'max_value' => $f->max_value,
    'field_width' => $f->field_width ?: '100%',
    'sort_order' => $f->sort_order,
    'css_class' => $f->css_class,
    'custom_error_message' => $f->custom_error_message,
    'conditional_rules' => $f->conditional_rules,
    'options' => $f->options->map(fn($o) => ['label' => $o->option_label, 'value' => $o->option_value, 'is_default' => (bool)$o->is_default])->toArray(),
  ];
})) !!};

let selectedIndex = null;

function escHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function showToast(msg, isError = false) {
  const t = document.getElementById('fbToast');
  const m = document.getElementById('fbToastMsg');
  if (!t || !m) return;
  m.textContent = msg;
  const icon = t.querySelector('i');
  if (icon) {
    icon.className = isError ? 'fa fa-exclamation-circle text-danger' : 'fa fa-check-circle text-success';
  }
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3200);
}

document.addEventListener('DOMContentLoaded', function() {
  // Auto-collapse outer AdminLTE sidebar on desktop so the 3-column studio gets generous width
  if (window.innerWidth >= 1200) {
    document.body.classList.add('sidebar-collapse');
  }

  renderCanvas();
  initDragAndDrop();
  initPaletteClicks();
  initPaletteFilter();
  initInspectorListeners();
  initViewSwitcher();
  initActions();

  const focusBtn = document.getElementById('btnToggleFocusMode');
  if (focusBtn) {
    focusBtn.addEventListener('click', function() {
      document.body.classList.toggle('sidebar-collapse');
    });
  }
});

function renderCanvas() {
  const dropZone = document.getElementById('fieldsDropZone');
  dropZone.innerHTML = '';

  const emptyNotice = document.getElementById('emptyCanvasNotice');
  emptyNotice.classList.toggle('d-none', formFields.length > 0);
  document.getElementById('totalFieldsCount').textContent = formFields.length;

  formFields.forEach((field, index) => {
    const colWidthClass = getColClass(field.field_width);
    const col = document.createElement('div');
    col.className = `${colWidthClass} canvas-col`;
    col.dataset.index = index;

    const isSelected = selectedIndex === index;
    const isDivider = field.field_type === 'section_divider' || field.field_type === 'heading';
    const hasCond = field.conditional_rules && field.conditional_rules.conditions && field.conditional_rules.conditions.length > 0;
    const typePretty = String(field.field_type || 'text').replace(/_/g, ' ');

    if (isDivider) {
      col.innerHTML = `
        <div class="canvas-field-card is-divider-card ${isSelected ? 'selected' : ''}" data-index="${index}">
          <div class="fb-card-topbar">
            <div class="fb-card-meta">
              <span class="drag-handle" title="Drag to reorder"><i class="fa fa-grip-vertical"></i></span>
              <span class="fb-type-chip">${escHtml(typePretty)}</span>
              <span class="width-badge">${escHtml(field.field_width)}</span>
            </div>
            <div class="card-actions">
              <button type="button" class="fb-mini-act clone-btn" title="Duplicate"><i class="fa fa-copy"></i></button>
              <button type="button" class="fb-mini-act delete-btn" title="Delete"><i class="fa fa-trash"></i></button>
            </div>
          </div>
          <div class="fb-divider-banner"><span>${escHtml(field.label)}</span></div>
          ${field.help_text ? `<div class="fb-field-help mb-0 mt-1">${escHtml(field.help_text)}</div>` : ''}
        </div>
      `;
    } else {
      col.innerHTML = `
        <div class="canvas-field-card ${isSelected ? 'selected' : ''}" data-index="${index}">
          <div class="fb-card-topbar">
            <div class="fb-card-meta">
              <span class="drag-handle" title="Drag to reorder"><i class="fa fa-grip-vertical"></i></span>
              <span class="fb-type-chip">${escHtml(typePretty)}</span>
              <span class="width-badge">${escHtml(field.field_width)}</span>
              ${hasCond ? '<span class="fb-cond-chip" title="Has conditional logic"><i class="fa fa-code-branch"></i></span>' : ''}
            </div>
            <div class="card-actions">
              <button type="button" class="fb-mini-act clone-btn" title="Duplicate Field"><i class="fa fa-copy"></i></button>
              <button type="button" class="fb-mini-act delete-btn" title="Delete Field"><i class="fa fa-trash"></i></button>
            </div>
          </div>

          <div class="fb-field-label">
            ${escHtml(field.label)}
            ${field.is_required ? '<span class="text-danger ms-1">*</span>' : ''}
          </div>
          ${field.help_text ? `<div class="fb-field-help">${escHtml(field.help_text)}</div>` : ''}

          <div class="field-preview-widget mt-2">
            ${renderFieldInputPreview(field)}
          </div>
        </div>
      `;
    }

    dropZone.appendChild(col);
  });
}

function getColClass(width) {
  switch (width) {
    case '25%': return 'col-md-3 col-sm-6 col-12';
    case '50%': return 'col-md-6 col-12';
    case '75%': return 'col-md-9 col-12';
    default: return 'col-12';
  }
}

function renderFieldInputPreview(field) {
  const ph = escHtml(field.placeholder || ('Enter ' + field.label));
  switch (field.field_type) {
    case 'textarea':
      return `<div class="fb-preview-textarea">${ph}</div>`;
    case 'select': {
      const firstOpt = (field.options && field.options.length) ? escHtml(field.options[0].label) : 'Select an option';
      return `<div class="fb-preview-select"><span>${firstOpt}</span><i class="fa fa-chevron-down" style="font-size:10px;"></i></div>`;
    }
    case 'multi_select':
      return `<div class="fb-preview-select"><span>Select multiple options...</span><i class="fa fa-chevron-down" style="font-size:10px;"></i></div>`;
    case 'radio': {
      const radios = (field.options && field.options.length) ? field.options.slice(0, 4).map(o => `
        <div class="form-check form-check-inline mb-0">
          <input class="form-check-input" type="radio" disabled>
          <label class="form-check-label small">${escHtml(o.label)}</label>
        </div>`).join('') : '<span class="text-muted small">Radio options</span>';
      return `<div class="d-flex flex-wrap gap-2">${radios}</div>`;
    }
    case 'checkboxes': {
      const checks = (field.options && field.options.length) ? field.options.slice(0, 4).map(o => `
        <div class="form-check form-check-inline mb-0">
          <input class="form-check-input" type="checkbox" disabled>
          <label class="form-check-label small">${escHtml(o.label)}</label>
        </div>`).join('') : '<span class="text-muted small">Checkbox options</span>';
      return `<div class="d-flex flex-wrap gap-2">${checks}</div>`;
    }
    case 'yes_no':
      return `<div class="d-inline-flex gap-1"><span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">Yes</span><span class="badge bg-light text-secondary border px-3 py-1">No</span></div>`;
    case 'file_upload':
    case 'multi_file':
    case 'image_upload':
      return `<div class="p-2 border rounded text-center text-muted small bg-light" style="border-style:dashed !important;"><i class="fa fa-cloud-upload-alt me-1 text-primary"></i> Upload ${escHtml(field.label)}</div>`;
    case 'country':
      return `<div class="fb-preview-select"><span><i class="fa fa-globe-americas me-1 text-primary"></i> Select Country (with GDP &amp; Flag)</span><i class="fa fa-chevron-down" style="font-size:10px;"></i></div>`;
    case 'date':
      return `<div class="fb-preview-input"><span>YYYY-MM-DD</span><i class="fa fa-calendar" style="font-size:11px;"></i></div>`;
    case 'signature':
      return `<div class="p-2 border rounded text-center text-muted small bg-light font-monospace"><i class="fa fa-pen-nib me-1"></i> Digital Signature Pad</div>`;
    default:
      return `<div class="fb-preview-input"><span>${ph}</span></div>`;
  }
}

function initDragAndDrop() {
  const el = document.getElementById('fieldsDropZone');
  Sortable.create(el, {
    animation: 180,
    handle: '.drag-handle',
    ghostClass: 'ghost-placeholder',
    onEnd: function(evt) {
      const movedItem = formFields.splice(evt.oldIndex, 1)[0];
      formFields.splice(evt.newIndex, 0, movedItem);
      formFields.forEach((f, idx) => f.sort_order = idx + 1);
      if (selectedIndex === evt.oldIndex) {
        selectedIndex = evt.newIndex;
      }
      renderCanvas();
      if (selectedIndex !== null) {
        selectField(selectedIndex);
      }
    }
  });
}

function initPaletteClicks() {
  document.querySelectorAll('.field-palette-item').forEach(item => {
    item.addEventListener('click', function() {
      addNewField(this.dataset.type, this.dataset.name);
    });
  });
}

function addNewField(type, name) {
  const newIndex = formFields.length;
  const key = (type + '_' + Math.random().toString(36).substring(2, 7)).toLowerCase();

  const newField = {
    field_key: key,
    label: name,
    field_type: type,
    placeholder: '',
    help_text: '',
    default_value: '',
    is_required: false,
    min_length: null,
    max_length: null,
    min_value: null,
    max_value: null,
    field_width: (type === 'section_divider' || type === 'heading') ? '100%' : '50%',
    sort_order: newIndex + 1,
    css_class: '',
    custom_error_message: '',
    conditional_rules: null,
    options: ['select', 'multi_select', 'radio', 'checkboxes'].includes(type)
      ? [{ label: 'Option 1', value: 'Option 1' }, { label: 'Option 2', value: 'Option 2' }]
      : []
  };

  formFields.push(newField);
  renderCanvas();
  selectField(newIndex);

  const canvasScroll = document.getElementById('canvasScrollArea');
  canvasScroll.scrollTop = canvasScroll.scrollHeight;
}

document.addEventListener('click', async function(e) {
  const card = e.target.closest('.canvas-field-card');
  if (card) {
    const index = parseInt(card.dataset.index, 10);
    if (e.target.closest('.delete-btn')) {
      e.stopPropagation();
      if (await IasswDialogs.confirm('Delete this field from canvas?')) {
        formFields.splice(index, 1);
        selectedIndex = null;
        renderCanvas();
        hideInspector();
      }
      return;
    }
    if (e.target.closest('.clone-btn')) {
      e.stopPropagation();
      const clone = JSON.parse(JSON.stringify(formFields[index]));
      clone.field_key = clone.field_key + '_copy';
      clone.label = clone.label + ' (Copy)';
      formFields.splice(index + 1, 0, clone);
      renderCanvas();
      selectField(index + 1);
      return;
    }
    selectField(index);
  }
});

function setWidthSegmented(val) {
  const w = val || '100%';
  document.getElementById('propWidth').value = w;
  document.querySelectorAll('#propWidthGroup .fb-width-seg-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.width === w);
  });
}

function selectField(index) {
  if (!formFields[index]) return;
  selectedIndex = index;
  const f = formFields[index];

  document.querySelectorAll('.canvas-field-card').forEach((c, idx) => {
    c.classList.toggle('selected', idx === index);
  });

  document.getElementById('noSelectionNotice').classList.add('d-none');
  document.getElementById('inspectorContent').classList.remove('d-none');

  document.getElementById('inspFieldTypeName').textContent = String(f.field_type || 'text').replace(/_/g, ' ').toUpperCase();
  document.getElementById('inspFieldKeyBadge').textContent = f.field_key;

  document.getElementById('propLabel').value = f.label || '';
  document.getElementById('propFieldKey').value = f.field_key || '';
  setWidthSegmented(f.field_width || '100%');
  document.getElementById('propRequired').checked = !!f.is_required;
  document.getElementById('propPlaceholder').value = f.placeholder || '';
  document.getElementById('propHelpText').value = f.help_text || '';
  document.getElementById('propDefaultValue').value = f.default_value || '';
  document.getElementById('propMin').value = f.min_length || f.min_value || '';
  document.getElementById('propMax').value = f.max_length || f.max_value || '';
  document.getElementById('propErrorMessage').value = f.custom_error_message || '';

  const optGroup = document.getElementById('propOptionsGroup');
  if (['select', 'multi_select', 'radio', 'checkboxes'].includes(f.field_type)) {
    optGroup.classList.remove('d-none');
    renderOptionsList(f.options || []);
  } else {
    optGroup.classList.add('d-none');
  }

  renderConditionalLogic(f.conditional_rules);
}

function hideInspector() {
  document.getElementById('noSelectionNotice').classList.remove('d-none');
  document.getElementById('inspectorContent').classList.add('d-none');
  selectedIndex = null;
}

function initInspectorListeners() {
  const bind = (id, prop, isCheckbox = false) => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener(isCheckbox ? 'change' : 'input', function() {
      if (selectedIndex !== null && formFields[selectedIndex]) {
        formFields[selectedIndex][prop] = isCheckbox ? this.checked : this.value;
        if (prop === 'field_key') {
          document.getElementById('inspFieldKeyBadge').textContent = this.value;
        }
        renderCanvas();
      }
    });
  };

  bind('propLabel', 'label');
  bind('propFieldKey', 'field_key');
  bind('propRequired', 'is_required', true);
  bind('propPlaceholder', 'placeholder');
  bind('propHelpText', 'help_text');
  bind('propDefaultValue', 'default_value');
  bind('propMin', 'min_length');
  bind('propMax', 'max_length');
  bind('propErrorMessage', 'custom_error_message');

  document.querySelectorAll('#propWidthGroup .fb-width-seg-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const w = this.dataset.width;
      setWidthSegmented(w);
      if (selectedIndex !== null && formFields[selectedIndex]) {
        formFields[selectedIndex].field_width = w;
        renderCanvas();
      }
    });
  });
}

function renderOptionsList(options) {
  const container = document.getElementById('optionsListContainer');
  container.innerHTML = '';

  options.forEach((opt, idx) => {
    const row = document.createElement('div');
    row.className = 'input-group input-group-sm mb-1';
    row.innerHTML = `
      <input type="text" class="form-control opt-label-input" value="${escHtml(opt.label || '')}" placeholder="Option Label" data-idx="${idx}">
      <button type="button" class="btn btn-light border text-danger opt-delete-btn" data-idx="${idx}"><i class="fa fa-times"></i></button>
    `;
    container.appendChild(row);
  });
}

document.getElementById('btnAddOptionBtn').addEventListener('click', function() {
  if (selectedIndex !== null && formFields[selectedIndex]) {
    formFields[selectedIndex].options = formFields[selectedIndex].options || [];
    const count = formFields[selectedIndex].options.length + 1;
    formFields[selectedIndex].options.push({ label: 'Option ' + count, value: 'Option ' + count });
    renderOptionsList(formFields[selectedIndex].options);
    renderCanvas();
  }
});

document.addEventListener('input', function(e) {
  if (e.target.classList.contains('opt-label-input')) {
    const idx = parseInt(e.target.dataset.idx, 10);
    if (selectedIndex !== null && formFields[selectedIndex] && formFields[selectedIndex].options[idx]) {
      formFields[selectedIndex].options[idx].label = e.target.value;
      formFields[selectedIndex].options[idx].value = e.target.value;
      renderCanvas();
    }
  }
});

document.addEventListener('click', function(e) {
  if (e.target.closest('.opt-delete-btn')) {
    const idx = parseInt(e.target.closest('.opt-delete-btn').dataset.idx, 10);
    if (selectedIndex !== null && formFields[selectedIndex]) {
      formFields[selectedIndex].options.splice(idx, 1);
      renderOptionsList(formFields[selectedIndex].options);
      renderCanvas();
    }
  }
});

function renderConditionalLogic(rules) {
  const enableCheck = document.getElementById('enableConditional');
  const body = document.getElementById('conditionalConfigBody');
  const rulesContainer = document.getElementById('condRulesContainer');
  rulesContainer.innerHTML = '';

  if (rules && rules.conditions && rules.conditions.length > 0) {
    enableCheck.checked = true;
    body.classList.remove('d-none');
    document.getElementById('condOperator').value = rules.operator || 'AND';
    rules.conditions.forEach((c, idx) => addConditionRowUI(c, idx));
  } else {
    enableCheck.checked = false;
    body.classList.add('d-none');
  }
}

document.getElementById('enableConditional').addEventListener('change', function() {
  const body = document.getElementById('conditionalConfigBody');
  if (this.checked) {
    body.classList.remove('d-none');
    if (selectedIndex !== null && formFields[selectedIndex]) {
      formFields[selectedIndex].conditional_rules = {
        action: 'show',
        operator: 'AND',
        conditions: [{ field: '', operator: '==', value: '' }]
      };
      renderConditionalLogic(formFields[selectedIndex].conditional_rules);
      renderCanvas();
    }
  } else {
    body.classList.add('d-none');
    if (selectedIndex !== null && formFields[selectedIndex]) {
      formFields[selectedIndex].conditional_rules = null;
      renderCanvas();
    }
  }
});

function addConditionRowUI(cond, idx) {
  const container = document.getElementById('condRulesContainer');
  const row = document.createElement('div');
  row.className = 'border rounded-2 p-2 bg-light condition-row';
  row.dataset.idx = idx;

  let otherFieldsOpts = '<option value="">-- Target Field --</option>';
  formFields.forEach(f => {
    if (selectedIndex === null || f.field_key !== formFields[selectedIndex].field_key) {
      otherFieldsOpts += `<option value="${escHtml(f.field_key)}" ${cond.field === f.field_key ? 'selected' : ''}>${escHtml(f.label)} (${escHtml(f.field_key)})</option>`;
    }
  });

  row.innerHTML = `
    <div class="d-flex align-items-center gap-1 mb-1">
      <select class="form-select form-select-sm cond-field-select">${otherFieldsOpts}</select>
      <select class="form-select form-select-sm cond-operator-select" style="width: 82px;">
        <option value="==" ${cond.operator === '==' ? 'selected' : ''}>Equals</option>
        <option value="!=" ${cond.operator === '!=' ? 'selected' : ''}>Not Eq</option>
        <option value=">" ${cond.operator === '>' ? 'selected' : ''}>&gt;</option>
        <option value="<" ${cond.operator === '<' ? 'selected' : ''}>&lt;</option>
        <option value="contains" ${cond.operator === 'contains' ? 'selected' : ''}>Contains</option>
      </select>
      <button type="button" class="btn btn-sm btn-light border text-danger py-0 px-1 remove-cond-btn"><i class="fa fa-times"></i></button>
    </div>
    <input type="text" class="form-control form-control-sm cond-val-input" value="${escHtml(cond.value || '')}" placeholder="Value to match">
  `;
  container.appendChild(row);
}

document.getElementById('btnAddRuleBtn').addEventListener('click', function() {
  if (selectedIndex !== null && formFields[selectedIndex] && formFields[selectedIndex].conditional_rules) {
    formFields[selectedIndex].conditional_rules.conditions.push({ field: '', operator: '==', value: '' });
    renderConditionalLogic(formFields[selectedIndex].conditional_rules);
  }
});

document.addEventListener('change', function(e) {
  if (e.target.classList.contains('cond-field-select') || e.target.classList.contains('cond-operator-select') || e.target.classList.contains('cond-val-input') || e.target.id === 'condOperator') {
    syncConditionalRulesFromUI();
  }
});
document.addEventListener('input', function(e) {
  if (e.target.classList.contains('cond-val-input')) {
    syncConditionalRulesFromUI();
  }
});
document.addEventListener('click', function(e) {
  if (e.target.closest('.remove-cond-btn')) {
    const row = e.target.closest('.condition-row');
    const idx = parseInt(row.dataset.idx, 10);
    if (selectedIndex !== null && formFields[selectedIndex] && formFields[selectedIndex].conditional_rules) {
      formFields[selectedIndex].conditional_rules.conditions.splice(idx, 1);
      renderConditionalLogic(formFields[selectedIndex].conditional_rules);
      renderCanvas();
    }
  }
});

function syncConditionalRulesFromUI() {
  if (selectedIndex === null || !formFields[selectedIndex] || !formFields[selectedIndex].conditional_rules) return;
  const operator = document.getElementById('condOperator').value;
  const conditions = [];

  document.querySelectorAll('.condition-row').forEach(row => {
    const field = row.querySelector('.cond-field-select').value;
    const op = row.querySelector('.cond-operator-select').value;
    const val = row.querySelector('.cond-val-input').value;
    if (field) conditions.push({ field, operator: op, value: val });
  });

  formFields[selectedIndex].conditional_rules.operator = operator;
  formFields[selectedIndex].conditional_rules.conditions = conditions;
}

function initViewSwitcher() {
  const btnD = document.getElementById('btnViewDesktop');
  const btnM = document.getElementById('btnViewMobile');
  const canvas = document.getElementById('formCanvas');

  btnD.addEventListener('click', () => {
    btnD.classList.add('active');
    btnM.classList.remove('active');
    canvas.classList.remove('mobile-preview');
  });

  btnM.addEventListener('click', () => {
    btnM.classList.add('active');
    btnD.classList.remove('active');
    canvas.classList.add('mobile-preview');
  });
}

function initPaletteFilter() {
  document.getElementById('paletteSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.palette-group').forEach(group => {
      let visibleInGroup = 0;
      group.querySelectorAll('.field-palette-item').forEach(item => {
        const match = item.dataset.name.toLowerCase().includes(q);
        item.style.display = match ? 'flex' : 'none';
        if (match) visibleInGroup++;
      });
      group.style.display = visibleInGroup > 0 ? '' : 'none';
    });
  });
}

function initActions() {
  document.getElementById('btnSaveDraft').addEventListener('click', () => saveFormLayout(false));
  document.getElementById('btnPublish').addEventListener('click', async function() {
    if (await IasswDialogs.confirm('Publish this form version? It will freeze the schema snapshot and make it live for applicants.')) {
      saveFormLayout(true);
    }
  });
  document.getElementById('btnLivePreviewModal').addEventListener('click', openLivePreviewModal);
}

function saveFormLayout(andPublish = false) {
  const saveBtn = document.getElementById('btnSaveDraft');
  const origText = saveBtn.innerHTML;
  saveBtn.disabled = true;
  saveBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Saving...';

  fetch(formMeta.saveUrl, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': formMeta.csrf,
      'Accept': 'application/json'
    },
    body: JSON.stringify({ fields: formFields })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      if (data.version_id) {
        formMeta.versionId = data.version_id;
        formMeta.saveUrl = `${formMeta.versionBaseUrl}/${data.version_id}/layout`;
        formMeta.publishUrl = `${formMeta.versionBaseUrl}/${data.version_id}/publish`;
      }
      if (andPublish) {
        publishFormVersion(data.version_id || formMeta.versionId);
      } else {
        showToast('Form draft saved successfully!');
        saveBtn.disabled = false;
        saveBtn.innerHTML = origText;
      }
    } else {
      showToast('Error saving form: ' + (data.error || 'Unknown error'), true);
      saveBtn.disabled = false;
      saveBtn.innerHTML = origText;
    }
  })
  .catch(err => {
    showToast('Server communication error: ' + err.message, true);
    saveBtn.disabled = false;
    saveBtn.innerHTML = origText;
  });
}

function publishFormVersion(targetVersionId = null) {
  const pubUrl = targetVersionId
    ? `${formMeta.versionBaseUrl}/${targetVersionId}/publish`
    : formMeta.publishUrl;

  fetch(pubUrl, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': formMeta.csrf,
      'Accept': 'application/json'
    }
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      showToast('Form version published successfully!');
      setTimeout(() => {
        window.location.href = "{{ route('admin.forms.builder', ['form' => $form->id]) }}";
      }, 900);
    } else {
      showToast('Error publishing: ' + data.error, true);
    }
  });
}

function openLivePreviewModal() {
  const modalForm = document.getElementById('previewSimulationForm');
  modalForm.innerHTML = '';

  formFields.forEach(f => {
    const colClass = getColClass(f.field_width);
    const wrap = document.createElement('div');
    wrap.className = `${colClass} preview-field-wrapper`;
    wrap.dataset.fieldKey = f.field_key;
    wrap.dataset.conditional = f.conditional_rules ? JSON.stringify(f.conditional_rules) : '';

    let inputHtml = '';
    const ph = escHtml(f.placeholder || '');

    if (f.field_type === 'textarea') {
      inputHtml = `<textarea name="${escHtml(f.field_key)}" class="form-control" rows="2" placeholder="${ph}"></textarea>`;
    } else if (f.field_type === 'select') {
      let opts = '<option value="">-- Select --</option>' + (f.options || []).map(o => `<option value="${escHtml(o.value)}">${escHtml(o.label)}</option>`).join('');
      inputHtml = `<select name="${escHtml(f.field_key)}" class="form-select">${opts}</select>`;
    } else if (f.field_type === 'yes_no') {
      inputHtml = `
        <div class="d-flex gap-3">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="${escHtml(f.field_key)}" id="${escHtml(f.field_key)}_yes" value="yes">
            <label class="form-check-label" for="${escHtml(f.field_key)}_yes">Yes</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="${escHtml(f.field_key)}" id="${escHtml(f.field_key)}_no" value="no" checked>
            <label class="form-check-label" for="${escHtml(f.field_key)}_no">No</label>
          </div>
        </div>`;
    } else if (f.field_type === 'section_divider') {
      inputHtml = `<h5 class="fw-bold text-primary border-bottom pb-2 mt-3 mb-0">${escHtml(f.label)}</h5>`;
    } else {
      inputHtml = `<input type="${f.field_type === 'number' ? 'number' : 'text'}" name="${escHtml(f.field_key)}" class="form-control" placeholder="${ph}">`;
    }

    if (f.field_type === 'section_divider') {
      wrap.innerHTML = inputHtml;
    } else {
      wrap.innerHTML = `
        <label class="form-label fw-semibold text-dark mb-1">
          ${escHtml(f.label)} ${f.is_required ? '<span class="text-danger">*</span>' : ''}
        </label>
        ${inputHtml}
        ${f.help_text ? `<div class="form-text small">${escHtml(f.help_text)}</div>` : ''}
      `;
    }

    modalForm.appendChild(wrap);
  });

  evaluatePreviewConditionals();
  modalForm.addEventListener('input', evaluatePreviewConditionals);
  modalForm.addEventListener('change', evaluatePreviewConditionals);

  new bootstrap.Modal(document.getElementById('livePreviewModal')).show();
}

function evaluatePreviewConditionals() {
  const form = document.getElementById('previewSimulationForm');
  const formData = new FormData(form);
  const values = {};
  formData.forEach((val, key) => values[key] = val);

  document.querySelectorAll('.preview-field-wrapper').forEach(wrapper => {
    const rawCond = wrapper.dataset.conditional;
    if (!rawCond) return;
    try {
      const condData = JSON.parse(rawCond);
      if (!condData || !condData.conditions || condData.conditions.length === 0) return;
      const operator = condData.operator || 'AND';
      const results = condData.conditions.map(c => {
        const actualVal = (values[c.field] || '').toLowerCase().trim();
        const targetVal = (c.value || '').toLowerCase().trim();
        switch (c.operator) {
          case '==': return actualVal === targetVal;
          case '!=': return actualVal !== targetVal;
          case '>': return parseFloat(actualVal) > parseFloat(targetVal);
          case '<': return parseFloat(actualVal) < parseFloat(targetVal);
          case 'contains': return actualVal.includes(targetVal);
          default: return actualVal === targetVal;
        }
      });
      const shouldShow = operator === 'AND' ? results.every(Boolean) : results.some(Boolean);
      wrapper.classList.toggle('d-none', !shouldShow);
    } catch (e) {}
  });
}
</script>
@endpush
