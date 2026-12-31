@extends('backend.layouts.master')
@section('title', 'All Posts – Unified Publishing Hub')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
  /* Clickable AdminLTE Info-Box KPI Cards */
  .news-kpi-card {
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    margin-bottom: 0;
  }
  .news-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
  }
  .news-kpi-card.active-kpi {
    box-shadow: 0 0 0 2px #0284c7, 0 4px 14px rgba(2, 132, 199, 0.14);
  }

  /* Uniform TomSelect Dropdowns (All 5 Filters Identical Height & Style) */
  .ts-wrapper.news-ts .ts-control {
    font-size: 0.855rem !important;
    min-height: 38px !important;
    height: 38px !important;
    padding: 0 2rem 0 0.75rem !important;
    border-radius: 8px !important;
    border: 1px solid #cbd5e1 !important;
    background-color: #ffffff !important;
    color: #0f172a !important;
    box-shadow: none !important;
    display: flex !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    overflow: hidden !important;
  }
  .ts-wrapper.news-ts.single .ts-control::after {
    right: 12px !important;
    border-color: #64748b transparent transparent transparent !important;
  }
  .ts-wrapper.news-ts .ts-control > .item {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .ts-wrapper.news-ts.focus .ts-control {
    border-color: #0284c7 !important;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12) !important;
  }
  .ts-dropdown {
    font-size: 0.85rem !important;
    border-radius: 8px !important;
    border: 1px solid #cbd5e1 !important;
    box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14) !important;
    z-index: 1060 !important;
  }
  .ts-dropdown .option {
    padding: 7px 11px !important;
  }
  .ts-dropdown .option.active {
    background-color: #0284c7 !important;
    color: #ffffff !important;
  }

  /* Crisp Table Row & Cell Polish */
  .news-thumb-box {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    overflow: hidden;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    flex-shrink: 0;
  }
  .news-thumb-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .news-meta-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px;
    margin-bottom: 4px;
  }
  .news-id-tag {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 10.5px;
    font-weight: 700;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 5px;
    padding: 1px 6px;
  }
  .news-chip {
    display: inline-flex;
    align-items: center;
    font-size: 10.5px;
    font-weight: 700;
    border: 1px solid transparent;
    border-radius: 999px;
    padding: 1.5px 8px;
    line-height: 1.4;
    white-space: nowrap;
  }
  .news-title-link {
    display: block;
    font-size: 0.91rem;
    font-weight: 700;
    color: #0f172a;
    text-decoration: none;
    line-height: 1.35;
    margin-bottom: 2px;
  }
  .news-title-link:hover {
    color: #0284c7;
  }
  .news-excerpt {
    font-size: 0.78rem;
    color: #64748b;
    max-width: 440px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .news-cat-pill {
    display: inline-block;
    background: #eff6ff;
    color: #1e40af;
    border: 1px solid #dbeafe;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 6px;
    white-space: nowrap;
  }
  .news-tag-pill {
    display: inline-block;
    background: #f8fafc;
    color: #475569;
    border: 1px solid #e2e8f0;
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 6px;
    white-space: nowrap;
  }
  .news-cat-more {
    display: inline-block;
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 6px;
  }
  .news-date-cell {
    white-space: nowrap;
    font-size: 0.84rem;
    line-height: 1.35;
  }
  .news-status-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
    font-size: 11.5px;
    font-weight: 700;
    border-radius: 999px;
    padding: 4px 11px;
    border: 1px solid transparent;
    transition: all 0.15s ease;
    cursor: pointer;
  }
  .news-status-pub {
    background: #ecfdf5;
    color: #047857;
    border-color: #a7f3d0;
  }
  .news-status-pub:hover {
    background: #d1fae5;
  }
  .news-status-draft {
    background: #f1f5f9;
    color: #475569;
    border-color: #cbd5e1;
  }
  .news-status-draft:hover {
    background: #e2e8f0;
  }
  .news-dot-pub {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
  }
  .news-dot-draft {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #94a3b8;
    display: inline-block;
  }
  .news-actions-wrap {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
  }
  .news-act-btn {
    width: 31px;
    height: 31px;
    border-radius: 7px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12.5px;
    text-decoration: none;
    transition: all 0.15s ease;
    cursor: pointer;
    padding: 0;
  }
  .news-act-view { color: #475569; }
  .news-act-view:hover { background: #f1f5f9; color: #0f172a; border-color: #cbd5e1; }
  .news-act-edit { color: #0284c7; }
  .news-act-edit:hover { background: #e0f2fe; color: #0369a1; border-color: #7dd3fc; }
  .news-act-del { color: #dc2626; }
  .news-act-del:hover { background: #fef2f2; color: #b91c1c; border-color: #fca5a5; }
</style>
@endpush

@section('content')
<!-- Page Header & Unified Actions -->
<div class="d-flex flex-wrap flex-xl-nowrap justify-content-between align-items-center mb-3 gap-3">
  <div class="min-w-0">
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Posts &amp; Publishing Hub</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span style="width: 38px; height: 38px; font-size: 16px; background: #e0f2fe; color: #0284c7; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
        <i class="fas fa-thumbtack"></i>
      </span>
      <span>Posts &amp; Publishing Hub</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Publish and manage News, Resources (PDFs/Videos), Announcements, Events &amp; Updates.</p>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
    <a href="{{ route('admin.news.categories') }}" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1 fw-semibold shadow-sm px-2.5 py-1.5">
      <i class="fas fa-folder-tree text-success"></i>
      <span>Categories</span>
      <span class="badge bg-success-subtle text-success rounded-pill">{{ count($categories) }}</span>
    </a>
    <a href="{{ route('admin.news.tags') }}" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1 fw-semibold shadow-sm px-2.5 py-1.5">
      <i class="fas fa-tags text-warning"></i>
      <span>Tags</span>
      <span class="badge bg-warning-subtle text-dark rounded-pill">{{ count($tags) }}</span>
    </a>
    @if(auth()->user()->canExport('posts'))
      <a href="{{ route('admin.news.export') }}" id="postsExportBtn" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 fw-semibold shadow-sm px-2.5 py-1.5">
        <i class="fas fa-file-excel"></i>
        <span>Export CSV</span>
      </a>
    @endif
    @if(auth()->user()->canCreate('posts'))
      <a href="{{ route('admin.news.create', ['section' => 'events-calendar']) }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 fw-semibold shadow-sm px-2.5 py-1.5" style="border-color:#0284c7;color:#0284c7;">
        <i class="fas fa-calendar-plus"></i>
        <span>Add Event</span>
      </a>
      <a href="{{ route('admin.news.create') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 fw-semibold shadow-sm px-3 py-1.5">
        <i class="fas fa-plus-circle"></i>
        <span>Add Post</span>
      </a>
    @endif
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4 d-flex align-items-center gap-3" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-circle-check fs-4 text-success"></i>
    <div class="flex-grow-1">
      <div class="fw-bold">Synced &amp; Updated</div>
      <div class="small">{{ session('ok') }}</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Interactive KPI Info-Box Cards (Click any card to filter DataTable via AJAX) -->
<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3">
    <div class="info-box news-kpi-card active-kpi" data-kpi-mode="all">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-thumbtack"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">All Synced Posts</span>
        <span class="info-box-number">{{ number_format($totalCount) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="info-box news-kpi-card" data-kpi-mode="published">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Published Live</span>
        <span class="info-box-number text-success">{{ number_format($publishedCount) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="info-box news-kpi-card" data-kpi-mode="resource">
      <span class="info-box-icon bg-teal elevation-1"><i class="fas fa-folder-open"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Resources &amp; PDFs</span>
        <span class="info-box-number">{{ number_format($resourcesCount) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="info-box news-kpi-card" data-kpi-mode="members">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-user-lock"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Members-Only Exclusive</span>
        <span class="info-box-number text-warning">{{ number_format($membersOnlyCount ?? 0) }}</span>
      </div>
    </div>
  </div>
</div>

<!-- Unified Filters Card (All 5 Filters Uniform TomSelect) -->
<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filters</span>
      <span id="postsActiveFiltersBadge" class="badge bg-primary-subtle text-primary rounded-pill d-none">0 active</span>
    </div>
    <button type="button" id="postsFilterResetBtn" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <i class="fa fa-rotate-left"></i>
      <span>Reset Filters</span>
    </button>
  </div>
  <div class="iassw-filter-body">
    <div class="row g-3">
      <div class="col-md-4 col-lg-3">
        <label class="iassw-filter-label" for="filterSectionSelect">Section</label>
        <select id="filterSectionSelect" class="form-select searchable-select">
          <option value="all">All Sections ({{ number_format($totalCount) }})</option>
          <option value="members" @selected(request('section') === 'members')>Members Only ({{ number_format($membersOnlyCount ?? 0) }})</option>
          @foreach($sectionOptions as $secKey => $secInfo)
            @php $secCount = $sectionCounts[$secKey] ?? 0; @endphp
            <option value="{{ $secKey }}" @selected($selectedSection === $secKey)>
              {{ $secInfo['label'] }} ({{ number_format($secCount) }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4 col-lg-3">
        <label class="iassw-filter-label" for="filterCategorySelect">Category</label>
        <select id="filterCategorySelect" class="form-select searchable-select">
          <option value="all">All Categories ({{ count($categories) }})</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>
              {{ $cat->tree_label ?? $cat->name }} ({{ $cat->count }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="filterTagSelect">Tag</label>
        <select id="filterTagSelect" class="form-select searchable-select">
          <option value="all">All Tags ({{ count($tags) }})</option>
          @foreach($tags as $t)
            <option value="{{ $t->slug }}" @selected(request('tag') === $t->slug)>
              #{{ $t->name }} ({{ $t->count }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6 col-lg-2">
        <label class="iassw-filter-label" for="filterAccessSelect">Access Level</label>
        <select id="filterAccessSelect" class="form-select searchable-select">
          <option value="all">All Access</option>
          <option value="public" @selected(request('access') === 'public')>Public (Free)</option>
          <option value="members" @selected(request('access') === 'members')>Members Only</option>
        </select>
      </div>
      <div class="col-md-6 col-lg-2">
        <label class="iassw-filter-label" for="filterStatusSelect">Status</label>
        <select id="filterStatusSelect" class="form-select searchable-select">
          <option value="all">All Statuses</option>
          <option value="publish" @selected(request('status') === 'publish')>Published</option>
          <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
      </div>
    </div>
  </div>
</div>

<!-- Server-Side DataTables v2 Card -->
<div class="iassw-dt-card">
  <div class="table-responsive">
    <table id="postsDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th style="width: 64px;">Image</th>
          <th>Post Title &amp; Section</th>
          <th style="width: 175px;">Categories</th>
          <th style="width: 110px;">Tags</th>
          <th style="width: 115px;">Date</th>
          <th style="width: 118px;">Status</th>
          <th style="width: 115px;">Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>Image</th>
          <th>Post Title &amp; Section</th>
          <th>Categories</th>
          <th>Tags</th>
          <th>Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const sectionEl = document.getElementById('filterSectionSelect');
  const categoryEl = document.getElementById('filterCategorySelect');
  const tagEl = document.getElementById('filterTagSelect');
  const accessEl = document.getElementById('filterAccessSelect');
  const statusEl = document.getElementById('filterStatusSelect');
  const activeBadge = document.getElementById('postsActiveFiltersBadge');

  const tsInstances = {};
  let isSilent = false;

  function getFilters() {
    return {
      section: sectionEl ? sectionEl.value : 'all',
      category: categoryEl ? categoryEl.value : 'all',
      tag: tagEl ? tagEl.value : 'all',
      access: accessEl ? accessEl.value : 'all',
      status: statusEl ? statusEl.value : 'all'
    };
  }

  function syncUiState() {
    const f = getFilters();
    const activeCount = Object.values(f).filter(v => v && v !== 'all').length;
    if (activeBadge) {
      activeBadge.textContent = `${activeCount} active`;
      activeBadge.classList.toggle('d-none', activeCount === 0);
    }

    let kpiMode = 'none';
    if (activeCount === 0) kpiMode = 'all';
    else if (f.status === 'publish' && f.section === 'all' && f.access === 'all' && f.category === 'all' && f.tag === 'all') kpiMode = 'published';
    else if (f.section === 'resource' && f.status === 'all' && f.access === 'all' && f.category === 'all' && f.tag === 'all') kpiMode = 'resource';
    else if ((f.access === 'members' || f.section === 'members') && f.status === 'all' && f.category === 'all' && f.tag === 'all') kpiMode = 'members';

    document.querySelectorAll('.news-kpi-card').forEach(card => {
      card.classList.toggle('active-kpi', card.dataset.kpiMode === kpiMode);
    });
  }

  const postsTable = new DataTable('#postsDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[4, 'desc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading posts...',
      emptyTable: 'No posts found matching your criteria.'
    }),
    ajax: {
      url: "{{ route('admin.news.data') }}",
      type: 'GET',
      data: function (d) {
        Object.assign(d, getFilters());
      }
    },
    columns: [
      { data: 'image', name: 'image', orderable: false, searchable: false },
      { data: 'title', name: 'post_title' },
      { data: 'categories', name: 'categories', orderable: false, searchable: false },
      { data: 'tags', name: 'tags', orderable: false, searchable: false },
      { data: 'date', name: 'post_date' },
      { data: 'status', name: 'post_status' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  document.querySelectorAll('select.searchable-select').forEach(function (selectEl) {
    try {
      const ts = new TomSelect(selectEl, {
        create: false,
        allowEmptyOption: true,
        maxOptions: 600,
        plugins: ['dropdown_input'],
        dropdownParent: 'body',
        onChange: function () {
          if (!isSilent) {
            syncUiState();
            postsTable.ajax.reload();
          }
        }
      });
      ts.wrapper.classList.add('news-ts');
      tsInstances[selectEl.id] = ts;
    } catch (e) {}
  });

  function setFilterValues(vals) {
    isSilent = true;
    Object.entries(vals).forEach(([id, val]) => {
      if (tsInstances[id]) tsInstances[id].setValue(val, true);
      else {
        const el = document.getElementById(id);
        if (el) el.value = val;
      }
    });
    isSilent = false;
    syncUiState();
    postsTable.ajax.reload();
  }

  document.querySelectorAll('.news-kpi-card').forEach(card => {
    card.addEventListener('click', function () {
      const mode = this.dataset.kpiMode;
      const base = {
        filterSectionSelect: 'all',
        filterCategorySelect: 'all',
        filterTagSelect: 'all',
        filterAccessSelect: 'all',
        filterStatusSelect: 'all'
      };
      if (mode === 'published') base.filterStatusSelect = 'publish';
      else if (mode === 'resource') base.filterSectionSelect = 'resource';
      else if (mode === 'members') base.filterAccessSelect = 'members';
      setFilterValues(base);
    });
  });

  const resetBtn = document.getElementById('postsFilterResetBtn');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      postsTable.search('');
      setFilterValues({
        filterSectionSelect: 'all',
        filterCategorySelect: 'all',
        filterTagSelect: 'all',
        filterAccessSelect: 'all',
        filterStatusSelect: 'all'
      });
    });
  }

  syncUiState();
});
</script>
@endpush
