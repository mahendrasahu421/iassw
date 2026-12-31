@extends('backend.layouts.master')
@section('title', 'Categories – Posts Manager')

@section('content')
<!-- Top Sub-Navigation Bar (Posts -> All Posts | Add Post | Categories | Tags) -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <h3 class="mb-1 fw-bold d-flex align-items-center gap-2">
      <span class="badge bg-primary p-2 rounded-3"><i class="fas fa-folder-tree"></i></span>
      <span>Categories</span>
    </h3>
    <p class="text-muted small mb-0">
      Organize your News, Resources, Announcements, Events, and Updates into structured categories.
    </p>
  </div>

  <div class="btn-group shadow-sm" role="group">
    <a href="{{ route('admin.news.index') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-list-ul me-1"></i> All Posts
    </a>
    <a href="{{ route('admin.news.create') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-plus-circle text-primary me-1"></i> Add Post
    </a>
    <a href="{{ route('admin.news.categories') }}" class="btn btn-primary fw-semibold">
      <i class="fas fa-folder-tree me-1"></i> Categories
    </a>
    <a href="{{ route('admin.news.tags') }}" class="btn btn-white border bg-white text-dark fw-semibold">
      <i class="fas fa-tags text-warning me-1"></i> Tags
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
  <!-- LEFT COLUMN: Add / Edit Category Form (4 cols) -->
  <div class="col-lg-4">
    <div class="card card-primary card-outline shadow-sm">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-bold text-dark">
          <i class="fas {{ $editingCategory ? 'fa-pen-to-square text-warning' : 'fa-plus-circle text-primary' }} me-1"></i>
          {{ $editingCategory ? 'Edit Category: ' . $editingCategory->name : 'Add New Category' }}
        </span>
        @if(!empty($preselectedParent) && !$editingCategory)
          <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 10.5px;">
            + Sub-Category
          </span>
        @endif
      </div>
      <div class="card-body p-4">
        <form method="POST"
              action="{{ $editingCategory ? route('admin.news.categories.update', $editingCategory->term_id) : route('admin.news.categories.store') }}">
          @csrf
          @if($editingCategory)
            @method('PUT')
          @endif

          <div class="mb-3">
            <label class="form-label fw-bold text-dark small">Name <span class="text-danger">*</span></label>
            <input type="text"
                   name="name"
                   id="categoryNameInput"
                   class="form-control"
                   placeholder="e.g. Global Standards, Annual Reports"
                   value="{{ old('name', $editingCategory->name ?? '') }}"
                   {{ !empty($preselectedParent) ? 'autofocus' : '' }}
                   required>
            <div class="form-text text-muted" style="font-size: 11px;">
              The name is how it appears on your site.
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold text-dark small">Slug</label>
            <input type="text"
                   name="slug"
                   class="form-control"
                   placeholder="auto-generated-from-name"
                   value="{{ old('slug', $editingCategory->slug ?? '') }}">
            <div class="form-text text-muted" style="font-size: 11px;">
              The "slug" is the URL-friendly version of the name.
            </div>
          </div>

          @php
            $currentParentId = (int) old('parent', $editingCategory->parent ?? ($preselectedParent ?? 0));
            $forbiddenParentIds = $editingCategory
                ? array_merge([$editingCategory->term_id], $editingCategory->descendant_ids ?? [])
                : [];
          @endphp

          <div class="mb-3">
            <label class="form-label fw-bold text-dark small">
              <i class="fas fa-sitemap text-primary me-1"></i> Parent Category (Multi-Level)
            </label>
            <select name="parent" class="form-select">
              <option value="0">— None (Top-Level Main Category) —</option>
              @foreach(($allCategoriesTree ?? $categories) as $parentOpt)
                @if(!in_array($parentOpt->term_id, $forbiddenParentIds, true))
                  <option value="{{ $parentOpt->term_id }}" @selected($currentParentId === (int) $parentOpt->term_id)>
                    {{ $parentOpt->tree_label ?? $parentOpt->name }} (Level {{ ($parentOpt->depth ?? 0) + 1 }})
                  </option>
                @endif
              @endforeach
            </select>
            <div class="form-text text-muted" style="font-size: 11px;">
              Categories can have a multi-level hierarchy (e.g. <strong>Resources › Global Documents › Standards</strong>). Select any parent category to create a sub-category under it.
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-bold text-dark small">Description</label>
            <textarea name="description"
                      rows="3"
                      class="form-control"
                      placeholder="Optional description of what posts belong in this category...">{{ old('description', $editingCategory->description ?? '') }}</textarea>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary fw-bold">
              {{ $editingCategory ? 'Update Category' : 'Add New Category' }}
            </button>
            @if($editingCategory || !empty($preselectedParent))
              <a href="{{ route('admin.news.categories') }}" class="btn btn-light border text-muted btn-sm">
                Cancel / Reset to Top-Level
              </a>
            @endif
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- RIGHT COLUMN: Categories Table (8 cols) -->
  <div class="col-lg-8">
    <div class="iassw-dt-card">
      <div class="table-responsive">
        <table class="display stripe hover w-100 iassw-dt js-iassw-dt" data-no-sort-last="1">
          <thead>
            <tr>
              <th>Category Hierarchy (Name)</th>
              <th>Description</th>
              <th>Slug</th>
              <th>Posts</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach(($allCategoriesTree ?? $categories) as $cat)
              @php
                $depth = (int) ($cat->depth ?? 0);
                $indentPx = $depth * 22;
              @endphp
              <tr>
                <td>
                  <div style="padding-left: {{ $indentPx }}px;" class="d-flex flex-column">
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                      @if($depth > 0)
                        <span class="text-primary fw-bold me-1" style="font-family: monospace;">{{ str_repeat('— ', $depth) }}</span>
                      @else
                        <i class="fas fa-folder text-warning me-1" style="font-size: 13px;"></i>
                      @endif
                      <a href="{{ route('admin.news.categories', ['edit' => $cat->term_id]) }}" class="fw-bold text-dark text-decoration-none">
                        {{ $cat->name }}
                      </a>
                      @if($depth === 0)
                        <span class="badge bg-light text-secondary border" style="font-size: 9.5px;">Level 1</span>
                      @else
                        <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 9.5px;">
                          Sub L{{ $depth + 1 }}
                        </span>
                      @endif
                      @if(($cat->children_count ?? 0) > 0)
                        <span class="badge bg-primary-subtle text-primary" style="font-size: 9.5px;" title="Direct Sub-Categories">
                          {{ $cat->children_count }} sub
                        </span>
                      @endif
                    </div>
                    @if($depth > 0 && !empty($cat->breadcrumb))
                      <div class="text-muted mt-1" style="font-size: 11px;">
                        <i class="fas fa-level-up-alt fa-rotate-90 me-1 text-secondary"></i>
                        {{ $cat->breadcrumb }}
                      </div>
                    @endif
                  </div>
                </td>
                <td class="text-muted small">
                  {{ \Illuminate\Support\Str::limit(strip_tags($cat->description), 70) ?: '—' }}
                </td>
                <td>
                  <code class="small text-secondary">{{ $cat->slug }}</code>
                </td>
                <td>
                  <a href="{{ route('admin.news.index', ['category' => $cat->slug]) }}" class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none px-2 py-1">
                    {{ $cat->count }}
                  </a>
                </td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <a href="{{ route('admin.news.categories', ['parent_id' => $cat->term_id]) }}"
                       class="btn btn-outline-success fw-semibold"
                       title="Add Sub-Category inside '{{ $cat->name }}'">
                      <i class="fas fa-plus"></i> Sub
                    </a>
                    <a href="{{ route('admin.news.index', ['category' => $cat->slug]) }}" class="btn btn-outline-secondary" title="View Posts in Category">
                      <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('admin.news.categories', ['edit' => $cat->term_id]) }}" class="btn btn-outline-primary" title="Edit Category">
                      <i class="fas fa-pen"></i>
                    </a>
                    <form method="POST" action="{{ route('admin.news.categories.destroy', $cat->term_id) }}" class="d-inline" data-confirm="Delete category {{ $cat->name }}?">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger" title="Delete Category">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <th>Category Hierarchy (Name)</th>
              <th>Description</th>
              <th>Slug</th>
              <th>Posts</th>
              <th>Actions</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
