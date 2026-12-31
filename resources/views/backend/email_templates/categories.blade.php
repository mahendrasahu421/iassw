@extends('backend.layouts.master')
@section('title', 'Email Categories Master')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.email-templates.index') }}" class="text-decoration-none text-muted">Email Templates</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">Email Categories</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold"><i class="fas fa-folder-plus text-primary me-2"></i>Email Categories Master</h3>
    <p class="text-muted small mb-0 mt-1">Create and manage dynamic email &amp; certificate categories linked by database ID to your Email Templates.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.email-templates.index') }}" class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left me-1"></i> Back to Email Templates
    </a>
    <button type="button" class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
      <i class="fas fa-plus me-1"></i> Add Email Category
    </button>
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
    <i class="fas fa-check-circle me-2"></i>{{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
@if($errors->any())
  <div class="alert alert-danger border-0 shadow-sm">
    <ul class="mb-0 ps-3">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:70px;">ID</th>
          <th>Category Name &amp; Slug</th>
          <th>Description</th>
          <th class="text-center">Templates</th>
          <th class="text-center">Order</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $cat)
          <tr>
            <td class="font-monospace text-muted">#{{ $cat->id }}</td>
            <td>
              <span class="badge me-2" style="background:{{ $cat->badge_color ?: '#0c4c81' }};">&nbsp;</span>
              <strong class="text-dark">{{ $cat->name }}</strong>
              <div class="small text-muted font-monospace ms-4">{{ $cat->slug }}</div>
            </td>
            <td class="small text-muted">{{ $cat->description ?: '—' }}</td>
            <td class="text-center">
              <a href="{{ route('admin.email-templates.index', ['email_category_id' => $cat->id]) }}" class="badge bg-info-subtle text-info border border-info-subtle text-decoration-none">
                {{ $cat->email_templates_count }} template(s)
              </a>
            </td>
            <td class="text-center font-monospace">{{ $cat->sort_order }}</td>
            <td>
              <form method="POST" action="{{ route('admin.email-categories.toggle', $cat->id) }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm {{ $cat->is_active ? 'btn-success' : 'btn-outline-secondary' }} py-0 px-2">
                  {{ $cat->is_active ? 'Active' : 'Inactive' }}
                </button>
              </form>
            </td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-sm btn-outline-primary"
                      onclick="openEditCatModal({{ json_encode([
                        'id' => $cat->id,
                        'name' => $cat->name,
                        'slug' => $cat->slug,
                        'description' => $cat->description ?? '',
                        'badge_color' => $cat->badge_color ?: '#0c4c81',
                        'sort_order' => $cat->sort_order,
                        'is_active' => (bool) $cat->is_active,
                        'action' => route('admin.email-categories.update', $cat->id),
                      ]) }})">
                <i class="fas fa-edit"></i> Edit
              </button>
              <form method="POST" action="{{ route('admin.email-categories.destroy', $cat->id) }}" class="d-inline"
                    data-confirm="Delete category {{ $cat->name }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" {{ $cat->email_templates_count > 0 ? 'disabled title=Reassign linked templates first' : '' }}>
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">No email categories yet. Click <strong>Add Email Category</strong> to create one.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Create Category Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('admin.email-categories.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="fas fa-folder-plus text-primary me-2"></i>Add Email Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" required placeholder="e.g. Conference Notifications">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Slug <span class="text-muted small">(optional, auto-generated)</span></label>
          <input type="text" name="slug" class="form-control font-monospace" placeholder="conference_notifications">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" rows="2" class="form-control" placeholder="Short description of templates in this category"></textarea>
        </div>
        <div class="row g-3">
          <div class="col-md-5">
            <label class="form-label fw-semibold">Badge Colour</label>
            <input type="color" name="badge_color" value="#0c4c81" class="form-control form-control-color w-100">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Sort Order</label>
            <input type="number" name="sort_order" value="{{ ($categories->max('sort_order') ?? 0) + 1 }}" min="0" class="form-control">
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addCatActive" checked>
              <label class="form-check-label" for="addCatActive">Active</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold">Create Category</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Category Modal --}}
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" id="editCatForm" action="" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="fas fa-edit text-primary me-2"></i>Edit Email Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
          <input type="text" name="name" id="editCatName" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
          <input type="text" name="slug" id="editCatSlug" class="form-control font-monospace" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" id="editCatDesc" rows="2" class="form-control"></textarea>
        </div>
        <div class="row g-3">
          <div class="col-md-5">
            <label class="form-label fw-semibold">Badge Colour</label>
            <input type="color" name="badge_color" id="editCatColor" value="#0c4c81" class="form-control form-control-color w-100">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Sort Order</label>
            <input type="number" name="sort_order" id="editCatOrder" min="0" class="form-control">
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editCatActive">
              <label class="form-check-label" for="editCatActive">Active</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold">Save Changes</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  function openEditCatModal(cat) {
    document.getElementById('editCatForm').action = cat.action;
    document.getElementById('editCatName').value = cat.name;
    document.getElementById('editCatSlug').value = cat.slug;
    document.getElementById('editCatDesc').value = cat.description || '';
    document.getElementById('editCatColor').value = cat.badge_color || '#0c4c81';
    document.getElementById('editCatOrder').value = cat.sort_order ?? 0;
    document.getElementById('editCatActive').checked = !!cat.is_active;
    new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
  }
</script>
@endpush
@endsection
