@extends('backend.layouts.master')
@section('title', 'Plan Categories (IM Codes)')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Membership Plans</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Plan Categories</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 36px; height: 36px; background: #e0f2fe; color: #0284c7; font-size: 16px;">
        <i class="fas fa-tags"></i>
      </span>
      <span>Plan Categories &amp; GDP Subcategories</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Step 2: Manage GDP-tiered categories under each Membership Plan (e.g., <code>IMA - School Membership (LT5K)</code>, <code>IMB</code>, <code>IMC</code>, <code>IM1–IM9</code>, <code>IMS</code>).</p>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2">
    <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
      <i class="fas fa-layer-group me-1"></i> Back to Plans
    </a>
    <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
      <i class="fa fa-plus-circle me-1"></i> Add Plan Category
    </button>
  </div>
</div>

@if(session('success') || session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-2.5 px-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 8px;">
    <i class="fa fa-check-circle text-success"></i>
    <span class="fw-semibold small">{{ session('success') ?? session('ok') }}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filter by Membership Plan</span>
    </div>
  </div>
  <div class="iassw-filter-body">
    <div class="row g-3">
      <div class="col-md-5 col-lg-4">
        <label for="planGroupFilter" class="iassw-filter-label">Membership Plan</label>
        <select id="planGroupFilter" class="form-select">
          <option value="all" @selected((string) $selectedPlanId === 'all')>All Membership Plans ({{ $armPlans->count() }})</option>
          @foreach($plans as $plan)
            <option value="{{ $plan->id }}" @selected((string) $selectedPlanId === (string) $plan->id)>{{ $plan->name }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>

<div class="iassw-dt-card">
  <div class="table-responsive">
    <table id="planCategoriesDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>Code</th>
          <th>Category Name</th>
          <th>Membership Plan</th>
          <th>GDP Tier</th>
          <th>Fee (USD)</th>
          <th>Billing</th>
          <th>Members</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($armPlans as $p)
          @php
            $tierCode = $p->tier_code;
            $planCode = $p->plan_code;
            $linkedPlanName = $p->membershipPlan?->name ?? 'Unlinked';
            $linkedPlanId = $p->membership_plan_id ? (int) $p->membership_plan_id : '';
            $enrolled = $memberCounts[$p->arm_subscription_plan_id] ?? 0;

            $tierBadgeClass = match($tierCode) {
                'LT5K'   => 'bg-success-subtle text-success border border-success-subtle',
                'B5K10K' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                'GT10K'  => 'bg-primary-subtle text-primary border border-primary-subtle',
                default  => 'bg-light text-secondary border',
            };
          @endphp
          <tr data-plan-id="{{ $linkedPlanId }}">
            <td>
              <span class="badge bg-dark font-monospace">{{ $planCode }}</span>
            </td>
            <td>
              <div class="fw-semibold text-dark">{{ $p->arm_subscription_plan_name }}</div>
              @if($p->arm_subscription_plan_description)
                <small class="text-muted">{{ \Illuminate\Support\Str::limit($p->arm_subscription_plan_description, 70) }}</small>
              @endif
            </td>
            <td>
              @if($p->membershipPlan)
                <span class="small fw-semibold text-primary">{{ $linkedPlanName }}</span>
              @else
                <span class="badge bg-light text-muted border">Unlinked</span>
              @endif
            </td>
            <td>
              <span class="badge {{ $tierBadgeClass }}">{{ $tierCode === 'FLAT' ? 'Standard' : $tierCode }}</span>
            </td>
            <td>
              <span class="fw-bold text-dark">${{ number_format($p->arm_subscription_plan_amount, 2) }}</span>
            </td>
            <td class="small text-muted">
              @if($p->arm_subscription_plan_type === 'paid_infinite')
                Lifetime
              @elseif($p->arm_subscription_plan_type === 'free')
                Free
              @else
                Annual
              @endif
            </td>
            <td>
              <a href="{{ route('admin.members.index', ['plan' => $p->arm_subscription_plan_id]) }}"
                 class="badge bg-light text-primary border text-decoration-none">
                {{ number_format($enrolled) }}
              </a>
            </td>
            <td>
              @if($p->arm_subscription_plan_status == 1)
                <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
              @else
                <span class="badge bg-secondary-subtle text-secondary border">Inactive</span>
              @endif
            </td>
            <td class="text-nowrap">
              <button type="button" class="btn btn-sm btn-light border text-primary"
                      onclick="openEditCatModal({{ $p->arm_subscription_plan_id }}, '{{ $linkedPlanId }}', '{{ addslashes($p->arm_subscription_plan_name) }}', {{ $p->arm_subscription_plan_amount }}, {{ $p->arm_subscription_plan_status }}, '{{ addslashes(str_replace(["\r", "\n"], ' ', $p->arm_subscription_plan_description ?? '')) }}')"
                      title="Edit Category">
                <i class="fa fa-edit"></i>
              </button>
              <button type="button" class="btn btn-sm btn-light border text-danger ms-1"
                      onclick="confirmDeleteCat({{ $p->arm_subscription_plan_id }}, '{{ addslashes($p->arm_subscription_plan_name) }}')"
                      title="Delete Category">
                <i class="fa fa-trash"></i>
              </button>
            </td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th>Code</th>
          <th>Category Name</th>
          <th>Membership Plan</th>
          <th>GDP Tier</th>
          <th>Fee (USD)</th>
          <th>Billing</th>
          <th>Members</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<!-- Modal: Add Plan Category -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="{{ route('admin.membership-plans.arm.store') }}" class="modal-content">
      @csrf
      <div class="modal-header bg-primary text-white py-2.5">
        <h5 class="modal-title fw-bold" id="createCategoryModalLabel"><i class="fa fa-plus-circle me-2"></i>Add Plan Category</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div class="mb-3">
          <label class="form-label fw-bold small text-dark">Select Membership Plan <span class="text-danger">*</span></label>
          <select name="membership_plan_id" id="newCatParentPlan" class="form-select" required>
            <option value="">-- Select Membership Plan --</option>
            @foreach($plans as $plan)
              <option value="{{ $plan->id }}" @selected((string) $selectedPlanId === (string) $plan->id)>{{ $plan->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold small text-dark">Category Code &amp; Name <span class="text-danger">*</span></label>
          <input type="text" name="arm_subscription_plan_name" id="newCatName" class="form-control" placeholder="e.g. IMA - School Membership (LT5K)" required>
          <div class="form-text small text-muted">Format: <code>CODE - Plan Name (LT5K / B5K10K / GT10K)</code></div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-md-6">
            <label class="form-label fw-bold small text-dark">Billing Type <span class="text-danger">*</span></label>
            <select name="arm_subscription_plan_type" class="form-select" required>
              <option value="paid_finite" selected>Annual (1 Year)</option>
              <option value="paid_infinite">Lifetime</option>
              <option value="free">Free</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold small text-dark">Status <span class="text-danger">*</span></label>
            <select name="arm_subscription_plan_status" class="form-select" required>
              <option value="1" selected>Active</option>
              <option value="0">Inactive</option>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold small text-dark">Fee Amount (USD $) <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" step="0.01" min="0" name="arm_subscription_plan_amount" class="form-control fw-bold" placeholder="0.00" required>
          </div>
        </div>

        <div class="mb-2">
          <label class="form-label fw-bold small text-dark">Description / Notes</label>
          <textarea name="arm_subscription_plan_description" rows="2" class="form-control" placeholder="Optional description..."></textarea>
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Create Category</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit Plan Category -->
<div class="modal fade" id="editCatModal" tabindex="-1" aria-labelledby="editCatModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="editCatForm" method="POST" action="" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header bg-primary text-white py-2.5">
        <h5 class="modal-title fw-bold" id="editCatModalLabel"><i class="fa fa-edit me-2"></i>Edit Plan Category</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div class="mb-3">
          <label class="form-label fw-bold small text-dark">Select Membership Plan <span class="text-danger">*</span></label>
          <select name="membership_plan_id" id="modalCatPlanId" class="form-select" required>
            <option value="">-- Select Membership Plan --</option>
            @foreach($plans as $plan)
              <option value="{{ $plan->id }}">{{ $plan->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold small text-dark">Category Code &amp; Name <span class="text-danger">*</span></label>
          <input type="text" name="arm_subscription_plan_name" id="modalCatName" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold small text-dark">Fee Amount (USD $)</label>
          <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" step="0.01" min="0" name="arm_subscription_plan_amount" id="modalCatAmount" class="form-control fw-bold" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold small text-dark">Status</label>
          <select name="arm_subscription_plan_status" id="modalCatStatus" class="form-select">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label fw-bold small text-dark">Description / Note</label>
          <textarea name="arm_subscription_plan_description" id="modalCatDesc" rows="2" class="form-control"></textarea>
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Delete Plan Category -->
<div class="modal fade" id="deleteCatModal" tabindex="-1" aria-labelledby="deleteCatModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <form id="deleteCatForm" method="POST" action="" class="modal-content">
      @csrf
      @method('DELETE')
      <div class="modal-header bg-danger text-white py-2">
        <h6 class="modal-title fw-bold" id="deleteCatModalLabel">Delete Category</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3 text-center">
        <p class="mb-2 small">Are you sure you want to remove this category?</p>
        <p class="fw-bold text-danger mb-0 small" id="deleteCatNameText"></p>
      </div>
      <div class="modal-footer bg-light py-2 justify-content-center">
        <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger btn-sm px-3">Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openEditCatModal(id, planId, name, amount, status, desc) {
    document.getElementById('editCatForm').action = "{{ url('/admin/membership-plans/subscription-tiers') }}/" + id;
    document.getElementById('modalCatPlanId').value = planId || '';
    document.getElementById('modalCatName').value = name;
    document.getElementById('modalCatAmount').value = amount;
    document.getElementById('modalCatStatus').value = status;
    document.getElementById('modalCatDesc').value = desc || '';

    var modal = new bootstrap.Modal(document.getElementById('editCatModal'));
    modal.show();
  }

  function confirmDeleteCat(id, name) {
    document.getElementById('deleteCatForm').action = "{{ url('/admin/membership-plans/subscription-tiers') }}/" + id;
    document.getElementById('deleteCatNameText').textContent = name;

    var modal = new bootstrap.Modal(document.getElementById('deleteCatModal'));
    modal.show();
  }

  document.addEventListener('DOMContentLoaded', function () {
    const groupFilter = document.getElementById('planGroupFilter');

    // Filter rows strictly by membership_plan_id (ID relationship)
    DataTable.ext.search.push(function (settings, data, dataIndex) {
      if (settings.nTable.id !== 'planCategoriesDataTable') return true;
      const val = groupFilter ? groupFilter.value : 'all';
      if (!val || val === 'all') return true;
      const rowNode = settings.aoData[dataIndex]?.nTr;
      return rowNode && String(rowNode.dataset.planId || '') === String(val);
    });

    const catTable = new DataTable('#planCategoriesDataTable', {
      pageLength: 10,
      lengthMenu: [10, 25, 50, 100],
      pagingType: 'full_numbers',
      order: [[0, 'asc']],
      columnDefs: [{ orderable: false, targets: -1 }],
      language: window.iasswDtLanguage
    });

    if (groupFilter) {
      groupFilter.addEventListener('change', function () {
        catTable.draw();
      });
      if (groupFilter.value && groupFilter.value !== 'all') {
        catTable.draw();
      }
    }
  });
</script>
@endsection
