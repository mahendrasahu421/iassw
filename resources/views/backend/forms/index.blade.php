@extends('backend.layouts.master')
@section('title', 'Membership Form Builder & Schemas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Membership</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Form Builder</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--purple mb-0" style="width: 38px; height: 38px; font-size: 16px; background: #ede9fe; color: #7c3aed; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa fa-magic"></i></span>
      <span>Dynamic Application Form Builder</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Design tailored membership application forms with drag-and-drop 27 field types, conditional logic, and versioning.</p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 fw-semibold">
      <i class="fa fa-layer-group"></i>
      <span>Membership Plans</span>
    </a>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#createFormModal">
      <i class="fa fa-plus-circle"></i>
      <span>Create New Form</span>
    </button>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(session('error') || $errors->any())
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="border-radius: 10px;">
    <i class="fa fa-exclamation-triangle me-2"></i>
    {{ session('error') ?: $errors->first() }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Forms List (Linked by membership_plan_id) -->
<div class="row g-4">
  @forelse($forms as $form)
  @php
    $activeVer = $form->activeVersion ?: $form->latestVersion;
    $fieldCount = $activeVer ? $activeVer->fields->count() : 0;
    $linkedPlan = $form->plans->first();
    $linkedPlanId = $linkedPlan ? (int) $linkedPlan->id : '';
  @endphp
  <div class="col-lg-6 col-xl-4">
    <div class="card border-0 shadow-sm rounded-3 h-100 d-flex flex-column">
      <div class="card-body p-4 flex-grow-1">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div>
            @if($activeVer && $activeVer->status === 'published')
              <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 mb-2">
                <i class="fa fa-check-circle me-1"></i> v{{ $activeVer->version_number }} Published
              </span>
            @else
              <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 mb-2">
                <i class="fa fa-pen me-1"></i> Draft v{{ $activeVer->version_number ?? 1 }}
              </span>
            @endif
            <h4 class="fw-bold mb-1 text-dark fs-5">{{ $form->name }}</h4>
            <code class="small text-muted">{{ $form->code }}</code>
          </div>
          <div class="dropdown">
            <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
              <i class="fa fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
              <li>
                <a class="dropdown-item" href="{{ route('admin.forms.builder', $form->id) }}">
                  <i class="fa fa-magic text-purple me-2" style="color: #6f42c1;"></i> Open Form Builder
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#renameModal{{ $form->id }}">
                  <i class="fa fa-pen text-secondary me-2"></i> Edit Details &amp; Plan
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('admin.forms.destroy', $form->id) }}" method="POST" data-confirm="Delete form {{ $form->name }}?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="dropdown-item text-danger">
                    <i class="fa fa-trash me-2"></i> Delete Form
                  </button>
                </form>
              </li>
            </ul>
          </div>
        </div>

        <p class="text-muted small mb-3">{{ Str::limit($form->description, 100) }}</p>

        <div class="d-flex align-items-center gap-3 py-2 px-3 bg-light rounded-3 mb-3 text-muted small">
          <div><i class="fa fa-th-list text-primary me-1"></i> <b>{{ $fieldCount }}</b> Fields</div>
          <div>&bull;</div>
          <div><i class="fa fa-inbox text-success me-1"></i> <b>{{ $form->submissions_count }}</b> Applications</div>
          <div>&bull;</div>
          <div><i class="fa fa-code-branch text-secondary me-1"></i> <b>{{ $form->versions->count() }}</b> Versions</div>
        </div>

        <div>
          <label class="form-label small fw-semibold text-muted mb-1">Membership Plan:</label>
          <div class="d-flex flex-wrap gap-1">
            @forelse($form->plans as $p)
              <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">{{ $p->name }}</span>
            @empty
              <span class="badge bg-light text-muted border">No Plan Selected</span>
            @endforelse
          </div>
        </div>
      </div>

      <div class="card-footer bg-white border-top p-3 d-flex justify-content-end align-items-center">
        <a href="{{ route('admin.forms.builder', $form->id) }}" class="btn btn-sm btn-primary fw-semibold px-3 w-100">
          <i class="fa fa-tools me-1"></i> Edit Form Fields &rarr;
        </a>
      </div>
    </div>

    <!-- Edit Details & Plan Modal for this form -->
    <div class="modal fade" id="renameModal{{ $form->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form action="{{ route('admin.forms.update', $form->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-header">
              <h5 class="modal-title fw-bold">Edit Form Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label fw-semibold small">Select Membership Plan <span class="text-danger">*</span></label>
                <select name="membership_plan_id" class="form-select" required>
                  <option value="">-- Select Membership Plan --</option>
                  @foreach($plans as $plan)
                    <option value="{{ $plan->id }}" @selected($linkedPlanId === (int) $plan->id)>{{ $plan->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold small">Form Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ $form->name }}" required maxlength="150">
              </div>
              <div class="mb-0">
                <label class="form-label fw-semibold small">Description</label>
                <textarea name="description" class="form-control" rows="3" maxlength="500">{{ $form->description }}</textarea>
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
  </div>
  @empty
  <div class="col-12 text-center py-5">
    <i class="fa fa-magic fa-3x text-muted mb-3"></i>
    <h4>No Application Forms Created</h4>
    <p class="text-muted">Click Create New Form and select a Membership Plan to build its application form.</p>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createFormModal">
      <i class="fa fa-plus-circle me-1"></i> Create New Form
    </button>
  </div>
  @endforelse
</div>

<!-- Create New Form Modal (Select Membership Plan by ID) -->
<div class="modal fade" id="createFormModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.forms.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Create Application Form</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Select Membership Plan <span class="text-danger">*</span></label>
            <select name="membership_plan_id" id="createFormPlanId" class="form-select" required>
              <option value="">-- Select Membership Plan --</option>
              @foreach($plans as $plan)
                <option value="{{ $plan->id }}" data-plan-name="{{ $plan->name }}">{{ $plan->name }}</option>
              @endforeach
            </select>
            <div class="form-text small text-muted">Choose which Membership Plan this application form belongs to.</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Form Title <span class="text-danger">*</span></label>
            <input type="text" name="name" id="createFormName" class="form-control" placeholder="e.g. School Membership Application" required maxlength="150">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">System Code / Slug</label>
            <input type="text" name="code" class="form-control" placeholder="Leave blank to auto-generate" maxlength="100">
          </div>
          <div class="mb-0">
            <label class="form-label fw-semibold small">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Brief description of this application form..." maxlength="500"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Create &amp; Launch Builder &rarr;</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const planSel = document.getElementById('createFormPlanId');
    const nameInp = document.getElementById('createFormName');
    let manuallyEdited = false;

    if (nameInp) {
      nameInp.addEventListener('input', function () {
        manuallyEdited = this.value.trim().length > 0;
      });
    }
    if (planSel && nameInp) {
      planSel.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const planName = opt ? (opt.dataset.planName || '') : '';
        if (planName && !manuallyEdited) {
          nameInp.value = planName + ' Application';
        }
      });
    }
  });
</script>
@endsection
