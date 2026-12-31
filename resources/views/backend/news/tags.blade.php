@extends('backend.layouts.master')
@section('title', 'Tags – Posts Manager')

@section('content')
<!-- Top Sub-Navigation Bar (Posts -> All Posts | Add Post | Categories | Tags) -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <h3 class="mb-1 fw-bold d-flex align-items-center gap-2">
      <span class="badge bg-primary p-2 rounded-3"><i class="fas fa-tags"></i></span>
      <span>Tags</span>
    </h3>
    <p class="text-muted small mb-0">
      Add and manage topical tags across News, Resources, and Events for fast search &amp; filtering.
    </p>
  </div>

  <div class="btn-group shadow-sm" role="group">
    <a href="{{ route('admin.news.index') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-list-ul me-1"></i> All Posts
    </a>
    <a href="{{ route('admin.news.create') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-plus-circle text-primary me-1"></i> Add Post
    </a>
    <a href="{{ route('admin.news.categories') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-folder-tree text-success me-1"></i> Categories
    </a>
    <a href="{{ route('admin.news.tags') }}" class="btn btn-primary fw-semibold">
      <i class="fas fa-tags me-1"></i> Tags
    </a>
  </div>
</div>

<!-- Alerts -->
@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4 d-flex align-items-center gap-3" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 8px;">
    <i class="fa fa-circle-check fs-4 text-success"></i>
    <div class="flex-grow-1 small fw-semibold">{{ session('ok') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(isset($errors) && $errors->any())
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert">
    <ul class="mb-0 small">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="row g-4">
  <!-- LEFT COLUMN: Add / Edit Tag Form (4 cols) -->
  <div class="col-lg-4">
    <div class="card card-primary card-outline shadow-sm">
      <div class="card-header bg-white py-3">
        <span class="fw-bold text-dark">
          <i class="fas {{ $editingTag ? 'fa-pen-to-square text-warning' : 'fa-plus-circle text-primary' }} me-1"></i>
          {{ $editingTag ? 'Edit Tag: #' . $editingTag->name : 'Add New Tag' }}
        </span>
      </div>
      <div class="card-body p-4">
        <form method="POST"
              action="{{ $editingTag ? route('admin.news.tags.update', $editingTag->term_id) : route('admin.news.tags.store') }}">
          @csrf
          @if($editingTag)
            @method('PUT')
          @endif

          <div class="mb-3">
            <label class="form-label fw-bold text-dark small">Name <span class="text-danger">*</span></label>
            <input type="text"
                   name="name"
                   class="form-control"
                   placeholder="e.g. socialwork, webinar, wswd2026"
                   value="{{ old('name', $editingTag->name ?? '') }}"
                   required>
            <div class="form-text text-muted" style="font-size: 11px;">
              The name is how the tag appears on your site.
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold text-dark small">Slug</label>
            <input type="text"
                   name="slug"
                   class="form-control"
                   placeholder="auto-generated-from-name"
                   value="{{ old('slug', $editingTag->slug ?? '') }}">
          </div>

          <div class="mb-4">
            <label class="form-label fw-bold text-dark small">Description</label>
            <textarea name="description"
                      rows="4"
                      class="form-control"
                      placeholder="Optional tag description...">{{ old('description', $editingTag->description ?? '') }}</textarea>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary fw-bold">
              {{ $editingTag ? 'Update Tag' : 'Add New Tag' }}
            </button>
            @if($editingTag)
              <a href="{{ route('admin.news.tags') }}" class="btn btn-light border text-muted btn-sm">
                Cancel Editing
              </a>
            @endif
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- RIGHT COLUMN: Server-Side DataTables v2 Tags Table (8 cols) -->
  <div class="col-lg-8">
    <div class="iassw-dt-card">
      <div class="table-responsive">
        <table id="tagsDataTable" class="display stripe hover w-100 iassw-dt">
          <thead>
            <tr>
              <th>Tag Name</th>
              <th>Description</th>
              <th>Slug</th>
              <th>Count</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
          <tfoot>
            <tr>
              <th>Tag Name</th>
              <th>Description</th>
              <th>Slug</th>
              <th>Count</th>
              <th>Actions</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  new DataTable('#tagsDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[3, 'desc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading tags...',
      emptyTable: 'No tags found.'
    }),
    ajax: {
      url: "{{ route('admin.news.tags.data') }}",
      type: 'GET'
    },
    columns: [
      { data: 'name', name: 't.name' },
      { data: 'description', name: 'tt.description' },
      { data: 'slug', name: 't.slug' },
      { data: 'count', name: 'tt.count' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });
});
</script>
@endpush
