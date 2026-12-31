@extends('backend.layouts.master')
@section('title', $cfg['label'])

@section('content')
@php
  $cols = collect($cfg['fields'])->filter(fn($d) => in_array($d[1], ['text','select','date_text']))->take(3);
@endphp

<!-- Page Header & Action Bar -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted"><i class="fa fa-gauge-high me-1"></i>Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">{{ $cfg['label'] }}</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--blue mb-0" style="width: 38px; height: 38px; font-size: 16px;">
        <i class="{{ $cfg['icon'] }}"></i>
      </span>
      <span>{{ $cfg['label'] }}</span>
    </h3>
  </div>

  <div class="d-flex align-items-center gap-2">
    @if($type === 'episode')
      <a href="{{ route('admin.podcast-categories.index') }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 shadow-sm">
        <i class="fa fa-tags"></i>
        <span>Podcast Categories</span>
      </a>
      <a href="{{ url('/podcasts') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 shadow-sm">
        <i class="fa fa-arrow-up-right-from-square"></i>
        <span>View Live Podcasts</span>
      </a>
    @elseif($type === 'sig')
      <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 shadow-sm" data-bs-toggle="collapse" data-bs-target="#sigSettingsCollapse" aria-expanded="false">
        <i class="fa fa-sliders"></i>
        <span>Overview &amp; Visibility Settings</span>
      </button>
      <a href="{{ route('sigs') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 shadow-sm">
        <i class="fa fa-arrow-up-right-from-square"></i>
        <span>View Live SIGs</span>
      </a>
      <a href="{{ route('about.sigs') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 shadow-sm">
        <i class="fa fa-arrow-up-right-from-square"></i>
        <span>About SIGs</span>
      </a>
    @elseif($type === 'benefit')
      <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 shadow-sm" data-bs-toggle="collapse" data-bs-target="#whyJoinSettingsCollapse" aria-expanded="false">
        <i class="fa fa-sliders"></i>
        <span>Page &amp; Section Settings</span>
      </button>
      <a href="{{ route('members.why-join') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 shadow-sm">
        <i class="fa fa-arrow-up-right-from-square"></i>
        <span>View Live Page</span>
      </a>
    @endif
    <a href="{{ route('admin.content.create', $type) }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
      <i class="fa fa-plus-circle"></i>
      <span>Add New{{ $type === 'sig' ? ' SIG' : ($type === 'benefit' ? ' Benefit' : '') }}</span>
    </a>
  </div>
</div>

@if($type === 'sig' && !empty($sigSettings))
<div class="collapse mb-4" id="sigSettingsCollapse">
  <div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
      <div>
        <h5 class="mb-0 fw-bold text-dark"><i class="fa fa-sliders text-primary me-2"></i>SIG Pages Overview &amp; Go-Live Visibility Settings</h5>
        <small class="text-muted">Edit introductory copy for <code>/sigs</code> and <code>/about/special-interest-groups</code>, or hide unlaunched themes before go-live.</small>
      </div>
    </div>
    <form method="POST" action="{{ route('admin.sig.settings.save') }}" class="card-body">
      @csrf
      <div class="alert alert-light border d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
          <div class="fw-bold text-dark small">Show "In Development" SIG Themes on Website &amp; Navigation</div>
          <div class="small text-muted">Turn OFF before go-live to automatically hide all unlaunched SIG themes from <code>/sigs</code> and the top <strong>SIGs</strong> dropdown menu.</div>
        </div>
        <div class="form-check form-switch m-0">
          <input class="form-check-input" type="checkbox" role="switch" id="sigShowDevSwitch" name="sig_show_developing" value="1" @checked(($sigSettings['sig_show_developing'] ?? '1') === '1') style="width: 2.6rem; height: 1.35rem; cursor: pointer;">
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold small">SIGs Directory Heading (<code>/sigs</code>)</label>
          <input type="text" name="sig_hub_heading" class="form-control" value="{{ $sigSettings['sig_hub_heading'] ?? '' }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">About Us SIG Section Heading (<code>/about/special-interest-groups</code>)</label>
          <input type="text" name="sig_about_heading" class="form-control" value="{{ $sigSettings['sig_about_heading'] ?? '' }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">SIGs Directory Intro — Paragraph 1</label>
          <textarea name="sig_hub_intro_1" rows="3" class="form-control" required>{{ $sigSettings['sig_hub_intro_1'] ?? '' }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">SIGs Directory Intro — Paragraph 2</label>
          <textarea name="sig_hub_intro_2" rows="3" class="form-control">{{ $sigSettings['sig_hub_intro_2'] ?? '' }}</textarea>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">About Us → Special Interest Groups Overview Content</label>
          <textarea name="sig_about_body" rows="5" class="form-control ckeditor" data-height="220">{{ $sigSettings['sig_about_body'] ?? '' }}</textarea>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">About Us Established SIGs List Intro Line</label>
          <input type="text" name="sig_about_list_intro" class="form-control" value="{{ $sigSettings['sig_about_list_intro'] ?? '' }}">
        </div>
      </div>

      <div class="mt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary fw-semibold px-4">
          <i class="fa fa-save me-1"></i> Save SIG Settings
        </button>
      </div>
    </form>
  </div>
</div>
@endif

@if($type === 'benefit' && !empty($whyJoinSettings))
<div class="collapse mb-4" id="whyJoinSettingsCollapse">
  <div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
      <div>
        <h5 class="mb-0 fw-bold text-dark"><i class="fa fa-sliders text-primary me-2"></i>Why Join IASSW? — Page &amp; Section Settings</h5>
        <small class="text-muted">Edit Hero Banner, Benefits Intro, Closing Callout, Calendar Year Cycle, and Secretariat Support shown on <code>/members/why-join</code>.</small>
      </div>
    </div>
    <form method="POST" action="{{ route('admin.benefit.settings.save') }}" class="card-body">
      @csrf

      <h6 class="fw-bold text-primary text-uppercase small mb-2">1. Hero Banner</h6>
      <div class="row g-3 mb-4 pb-3 border-bottom">
        <div class="col-md-5">
          <label class="form-label fw-semibold small">Hero Title</label>
          <input type="text" name="why_join_hero_title" class="form-control" value="{{ $whyJoinSettings['why_join_hero_title'] ?? '' }}" required>
        </div>
        <div class="col-md-7">
          <label class="form-label fw-semibold small">Hero Description</label>
          <textarea name="why_join_hero_desc" rows="2" class="form-control" required>{{ $whyJoinSettings['why_join_hero_desc'] ?? '' }}</textarea>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Button 1 Label</label>
          <input type="text" name="why_join_hero_btn1_label" class="form-control" value="{{ $whyJoinSettings['why_join_hero_btn1_label'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Button 1 URL</label>
          <input type="text" name="why_join_hero_btn1_url" class="form-control" value="{{ $whyJoinSettings['why_join_hero_btn1_url'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Button 2 Label</label>
          <input type="text" name="why_join_hero_btn2_label" class="form-control" value="{{ $whyJoinSettings['why_join_hero_btn2_label'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Button 2 URL</label>
          <input type="text" name="why_join_hero_btn2_url" class="form-control" value="{{ $whyJoinSettings['why_join_hero_btn2_url'] ?? '' }}">
        </div>
      </div>

      <h6 class="fw-bold text-primary text-uppercase small mb-2">2. Benefits Section Header &amp; Closing Callout</h6>
      <div class="row g-3 mb-4 pb-3 border-bottom">
        <div class="col-md-5">
          <label class="form-label fw-semibold small">Benefits Section Heading</label>
          <input type="text" name="why_join_sec_title" class="form-control" value="{{ $whyJoinSettings['why_join_sec_title'] ?? '' }}" required>
        </div>
        <div class="col-md-7">
          <label class="form-label fw-semibold small">Benefits Section Intro Paragraph</label>
          <textarea name="why_join_sec_subtitle" rows="3" class="form-control">{{ $whyJoinSettings['why_join_sec_subtitle'] ?? '' }}</textarea>
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold small">Closing Callout Banner Text</label>
          <textarea name="why_join_closing_text" rows="2" class="form-control">{{ $whyJoinSettings['why_join_closing_text'] ?? '' }}</textarea>
        </div>
        <div class="col-md-2">
          <label class="form-label fw-semibold small">Callout Button</label>
          <input type="text" name="why_join_closing_btn_label" class="form-control" value="{{ $whyJoinSettings['why_join_closing_btn_label'] ?? '' }}">
        </div>
        <div class="col-md-2">
          <label class="form-label fw-semibold small">Callout URL</label>
          <input type="text" name="why_join_closing_btn_url" class="form-control" value="{{ $whyJoinSettings['why_join_closing_btn_url'] ?? '' }}">
        </div>
      </div>

      <h6 class="fw-bold text-primary text-uppercase small mb-2">3. Membership Term &amp; Calendar Year Cycle</h6>
      <div class="row g-3 mb-4 pb-3 border-bottom">
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Section Title</label>
          <input type="text" name="why_join_term_title" class="form-control" value="{{ $whyJoinSettings['why_join_term_title'] ?? '' }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Section Description</label>
          <textarea name="why_join_term_desc" rows="2" class="form-control">{{ $whyJoinSettings['why_join_term_desc'] ?? '' }}</textarea>
        </div>
        <div class="col-md-2">
          <label class="form-label fw-semibold small">Button Label</label>
          <input type="text" name="why_join_term_btn_label" class="form-control" value="{{ $whyJoinSettings['why_join_term_btn_label'] ?? '' }}">
        </div>
        <div class="col-md-2">
          <label class="form-label fw-semibold small">Button URL</label>
          <input type="text" name="why_join_term_btn_url" class="form-control" value="{{ $whyJoinSettings['why_join_term_btn_url'] ?? '' }}">
        </div>
      </div>

      <h6 class="fw-bold text-primary text-uppercase small mb-2">4. Secretariat Support Block</h6>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Pill Badge</label>
          <input type="text" name="why_join_support_badge" class="form-control" value="{{ $whyJoinSettings['why_join_support_badge'] ?? '' }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Heading</label>
          <input type="text" name="why_join_support_title" class="form-control" value="{{ $whyJoinSettings['why_join_support_title'] ?? '' }}">
        </div>
        <div class="col-md-5">
          <label class="form-label fw-semibold small">Description</label>
          <textarea name="why_join_support_desc" rows="2" class="form-control">{{ $whyJoinSettings['why_join_support_desc'] ?? '' }}</textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Contact Officer Name</label>
          <input type="text" name="why_join_officer_name" class="form-control" value="{{ $whyJoinSettings['why_join_officer_name'] ?? '' }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Contact Officer Role</label>
          <input type="text" name="why_join_officer_role" class="form-control" value="{{ $whyJoinSettings['why_join_officer_role'] ?? '' }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Contact Email</label>
          <input type="email" name="why_join_officer_email" class="form-control" value="{{ $whyJoinSettings['why_join_officer_email'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Action Button 1 Label</label>
          <input type="text" name="why_join_action1_label" class="form-control" value="{{ $whyJoinSettings['why_join_action1_label'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Action Button 1 URL</label>
          <input type="text" name="why_join_action1_url" class="form-control" value="{{ $whyJoinSettings['why_join_action1_url'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Action Button 2 Label</label>
          <input type="text" name="why_join_action2_label" class="form-control" value="{{ $whyJoinSettings['why_join_action2_label'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Action Button 2 URL</label>
          <input type="text" name="why_join_action2_url" class="form-control" value="{{ $whyJoinSettings['why_join_action2_url'] ?? '' }}">
        </div>
      </div>

      <div class="mt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary fw-semibold px-4">
          <i class="fa fa-save me-1"></i> Save Page Settings
        </button>
      </div>
    </form>
  </div>
</div>
@endif

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-2.5 px-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important;">
    <i class="fa fa-circle-check fs-5 text-success"></i>
    <span class="fw-semibold">{{ session('ok') }}</span>
    <button type="button" class="btn-close ms-auto p-2" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Server-Side DataTables v2 Card -->
<div class="iassw-dt-card">
  <div class="table-responsive">
    <table id="cmsDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        @if($type === 'episode')
          <tr>
            <th>#ID</th>
            <th>Episode Details</th>
            <th>Topic</th>
            <th>Media / Source</th>
            <th>Access Level</th>
            <th>Featured</th>
            <th>Sort</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        @elseif($type === 'sig')
          <tr>
            <th>#ID</th>
            <th>Special Interest Group &amp; URL</th>
            <th>Launch Status</th>
            <th>Sort</th>
            <th>Visibility</th>
            <th>Actions</th>
          </tr>
        @elseif($type === 'region')
          <tr>
            <th>#ID</th>
            <th>Region &amp; Logo</th>
            <th>Regional President</th>
            <th>Website</th>
            <th>Sort</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        @else
          <tr>
            <th>#ID</th>
            @foreach($cols as $name => $d)
              <th>{{ $d[0] }}</th>
            @endforeach
            <th>Sort</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        @endif
      </thead>
      <tbody></tbody>
      <tfoot>
        @if($type === 'episode')
          <tr>
            <th>#ID</th>
            <th>Episode Details</th>
            <th>Topic</th>
            <th>Media / Source</th>
            <th>Access Level</th>
            <th>Featured</th>
            <th>Sort</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        @elseif($type === 'sig')
          <tr>
            <th>#ID</th>
            <th>Special Interest Group &amp; URL</th>
            <th>Launch Status</th>
            <th>Sort</th>
            <th>Visibility</th>
            <th>Actions</th>
          </tr>
        @elseif($type === 'region')
          <tr>
            <th>#ID</th>
            <th>Region &amp; Logo</th>
            <th>Regional President</th>
            <th>Website</th>
            <th>Sort</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        @else
          <tr>
            <th>#ID</th>
            @foreach($cols as $name => $d)
              <th>{{ $d[0] }}</th>
            @endforeach
            <th>Sort</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        @endif
      </tfoot>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  @if($type === 'episode')
    const dtColumns = [
      { data: 'id', name: 'id' },
      { data: 'details', name: 'details', orderable: false },
      { data: 'topic', name: 'topic', orderable: false },
      { data: 'media', name: 'media', orderable: false },
      { data: 'access', name: 'access', orderable: false },
      { data: 'featured', name: 'featured', orderable: false },
      { data: 'sort', name: 'sort' },
      { data: 'status', name: 'published' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ];
    const defaultOrder = [[6, 'asc']];
  @elseif($type === 'sig')
    const dtColumns = [
      { data: 'id', name: 'id' },
      { data: 'details', name: 'details', orderable: false },
      { data: 'launch', name: 'launch', orderable: false },
      { data: 'sort', name: 'sort' },
      { data: 'status', name: 'published' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ];
    const defaultOrder = [[3, 'asc']];
  @elseif($type === 'region')
    const dtColumns = [
      { data: 'id', name: 'id' },
      { data: 'region', name: 'region', orderable: false },
      { data: 'president', name: 'president', orderable: false },
      { data: 'website', name: 'website', orderable: false },
      { data: 'sort', name: 'sort' },
      { data: 'status', name: 'published' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ];
    const defaultOrder = [[4, 'asc']];
  @else
    const dtColumns = [
      { data: 'id', name: 'id' },
      @foreach($cols->values() as $idx => $d)
        { data: 'col_{{ $idx }}', name: 'col_{{ $idx }}', orderable: false },
      @endforeach
      { data: 'sort', name: 'sort' },
      { data: 'status', name: 'published' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ];
    const defaultOrder = [[{{ $cols->count() + 1 }}, 'asc']];
  @endif

  new DataTable('#cmsDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: defaultOrder,
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading entries...',
      emptyTable: 'No entries found.'
    }),
    ajax: {
      url: "{{ route('admin.content.data', $type) }}",
      type: 'GET'
    },
    columns: dtColumns
  });
});
</script>
@endpush
