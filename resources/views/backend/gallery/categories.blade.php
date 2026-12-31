@extends('backend.layouts.master')
@section('title', 'Gallery Categories Master')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.gallery.index') }}" class="text-decoration-none text-muted">Gallery &amp; YouTube</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">Gallery Categories Master</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold"><i class="fa fa-folder-open text-primary me-2"></i>Gallery Categories Master</h3>
    <p class="text-muted small mb-0 mt-1">Manage dynamic categories used across the Admin Gallery form and public <code>/gallery</code> filter tabs.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary fw-semibold">
      <i class="fa fa-images me-1"></i> Back to Gallery
    </a>
    <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
      <i class="fa fa-plus me-1"></i> Add Category
    </button>
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
    <i class="fa fa-check-circle me-2"></i>{{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
    <i class="fa fa-exclamation-triangle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if($errors->any())
  <div class="alert alert-danger border-0 shadow-sm">
    <ul class="mb-0 small">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card border-0 shadow-sm rounded-3">
  <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
    <h5 class="card-title fw-bold mb-0">All Gallery Categories ({{ $categories->count() }})</h5>
    <span class="text-muted small">Sorted by Sort Order, then Name</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light small text-uppercase text-muted">
        <tr>
          <th class="ps-4" style="width:70px;">Order</th>
          <th>Category Name</th>
          <th>Slug</th>
          <th>Description</th>
          <th class="text-center">Photos</th>
          <th class="text-center">Status</th>
          <th class="text-end pe-4" style="width:160px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $cat)
          <tr>
            <td class="ps-4 fw-semibold text-muted">{{ $cat->sort_order }}</td>
            <td class="fw-bold text-dark">{{ $cat->name }}</td>
            <td><code class="small">{{ $cat->slug }}</code></td>
            <td class="small text-muted">{{ $cat->description ?: '—' }}</td>
            <td class="text-center">
              <a href="{{ route('admin.gallery.index', ['category' => $cat->name]) }}" class="badge bg-info-subtle text-info border border-info-subtle text-decoration-none px-2 py-1">
                {{ $cat->photos_count }} {{ $cat->photos_count === 1 ? 'photo' : 'photos' }}
              </a>
            </td>
            <td class="text-center">
              @if($cat->is_active)
                <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
              @else
                <span class="badge bg-secondary-subtle text-secondary border">Inactive</span>
              @endif
            </td>
            <td class="text-end pe-4">
              <button type="button"
                class="btn btn-sm btn-outline-primary me-1"
                data-bs-toggle="modal"
                data-bs-target="#editCategoryModal{{ $cat->id }}">
                <i class="fa fa-edit"></i> Edit
              </button>
              <form method="POST" action="{{ route('admin.gallery-categories.destroy', $cat->id) }}" class="d-inline" data-confirm="Delete category &quot;{{ $cat->name }}&quot;?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                  <i class="fa fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>

          <!-- Edit Modal -->
          <div class="modal fade" id="editCategoryModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <form method="POST" action="{{ route('admin.gallery-categories.update', $cat->id) }}">
                  @csrf
                  @method('PUT')
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Gallery Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                      <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required maxlength="100">
                      <small class="text-muted">Renaming automatically updates all photos assigned to this category.</small>
                    </div>
                    <div class="mb-3">
                      <label class="form-label fw-semibold">Description</label>
                      <textarea name="description" class="form-control" rows="2" maxlength="500">{{ $cat->description }}</textarea>
                    </div>
                    <div class="row g-3">
                      <div class="col-6">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ $cat->sort_order }}">
                      </div>
                      <div class="col-6 d-flex align-items-end pb-2">
                        <div class="form-check">
                          <input type="hidden" name="is_active" value="0">
                          <input type="checkbox" name="is_active" value="1" class="form-check-input" id="editActive{{ $cat->id }}" @checked($cat->is_active)>
                          <label class="form-check-label fw-semibold" for="editActive{{ $cat->id }}">Active</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Save Changes</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        @empty
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              No gallery categories found. Click <strong>Add Category</strong> to create one.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('admin.gallery-categories.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-1"></i> Add Gallery Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="e.g. World Social Work Day" required maxlength="100">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="2" maxlength="500" placeholder="Optional short description"></textarea>
          </div>
          <div class="row g-3">
            <div class="col-6">
              <label class="form-label fw-semibold">Sort Order</label>
              <input type="number" name="sort_order" class="form-control" value="{{ ($categories->max('sort_order') ?? 0) + 1 }}">
            </div>
            <div class="col-6 d-flex align-items-end pb-2">
              <div class="form-check">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="addActive" checked>
                <label class="form-check-label fw-semibold" for="addActive">Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Create Category</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
