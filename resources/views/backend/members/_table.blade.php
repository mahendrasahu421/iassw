<div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div class="d-flex flex-wrap align-items-center gap-3">
    {{-- <span class="fw-bold text-dark">
      <i class="fas fa-users text-success me-1"></i>
      Member Directory (Showing {{ $members->count() }} of {{ number_format($members->total()) }})
    </span> --}}

    <!-- Per Page Dropdown (10, 20, 50, 100) -->
    <div class="d-inline-flex align-items-center gap-1 small text-muted">
      <label for="memberPerPageSelect" class="form-label mb-0 text-secondary fw-semibold">Show</label>
      <select id="memberPerPageSelect" class="form-select form-select-sm" style="width: 78px; font-weight: 600;">
        <option value="10" @selected((int)($perPage ?? 20) === 10)>10</option>
        <option value="20" @selected((int)($perPage ?? 20) === 20)>20</option>
        <option value="50" @selected((int)($perPage ?? 20) === 50)>50</option>
        <option value="100" @selected((int)($perPage ?? 20) === 100)>100</option>
      </select>
      <span>entries</span>
    </div>
  </div>

  <span class="badge bg-light text-muted border">Page {{ $members->currentPage() }} of {{ max(1, $members->lastPage()) }}</span>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light text-muted small fw-bold text-uppercase">
      <tr>
        <th style="width: 80px;" class="text-center">ID</th>
        <th>Member Profile</th>
        <th>Email Address</th>
        <th style="width: 190px;">Location</th>
        <th style="width: 240px;">Subscription Plan</th>
        <th style="width: 130px;">Registered</th>
        <th style="width: 110px;" class="text-center">Status</th>
        <th style="width: 120px;" class="text-end pe-4">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($members as $m)
        @php
          $mPlanIds = $m->plan_ids;
        @endphp
        <tr>
          <!-- Member ID -->
          <td class="text-center">
            <span class="badge bg-light text-secondary border font-monospace" style="font-size: 11px;">#{{ $m->arm_member_id }}</span>
          </td>

          <!-- Name & Username -->
          <td>
            <div class="fw-bold text-dark mb-0" style="font-size: 14.5px;">
              {{ $m->arm_display_name ?: $m->arm_user_login }}
            </div>
            <div class="text-muted small" style="font-size: 11.5px;">
              User Login: <code>{{ $m->arm_user_login }}</code>
            </div>
          </td>

          <!-- Email -->
          <td>
            <a href="mailto:{{ $m->arm_user_email }}" class="text-decoration-none text-muted small hover-primary font-monospace">
              {{ $m->arm_user_email }}
            </a>
          </td>

          <!-- Location (Country / State / City) -->
          <td>
            @if($m->country)
              <div class="fw-semibold text-dark small">
                <span class="me-1">{{ $m->country->flag_emoji }}</span>{{ $m->country->name }}
              </div>
              @if($m->state || $m->city)
                <div class="text-muted" style="font-size: 11px;">
                  {{ collect([$m->city->name ?? null, $m->state->name ?? null])->filter()->implode(', ') }}
                </div>
              @endif
            @else
              <span class="text-muted small">—</span>
            @endif
          </td>

          <!-- Plans -->
          <td>
            @if(!empty($mPlanIds))
              <div class="d-flex flex-wrap gap-1">
                @foreach($mPlanIds as $pid)
                  @if(isset($plans[$pid]))
                    @php
                      $planObj = $plans[$pid];
                      $isSchool = str_contains(strtolower($planObj->arm_subscription_plan_name), 'school');
                      $isLife = str_contains(strtolower($planObj->arm_subscription_plan_name), 'life');
                      $bgStyle = $isSchool ? 'background: rgba(12, 76, 129, 0.1); color: #0c4c81;' : ($isLife ? 'background: rgba(245, 158, 11, 0.15); color: #b45309;' : 'background: rgba(16, 185, 129, 0.1); color: #065f46;');
                    @endphp
                    <span class="badge" style="{{ $bgStyle }} font-size: 11px; border-radius: 6px;">
                      {{ $planObj->arm_subscription_plan_name }}
                    </span>
                  @else
                    <span class="badge bg-light text-muted border" style="font-size: 10px;">Plan #{{ $pid }}</span>
                  @endif
                @endforeach
              </div>
            @else
              <span class="badge bg-light text-muted border font-weight-normal" style="font-size: 10.5px;">General Subscriber</span>
            @endif
          </td>

          <!-- Registration Date -->
          <td>
            <div class="fw-semibold text-dark small">{{ $m->formatted_date }}</div>
          </td>

          <!-- Status -->
          <td class="text-center">
            <span class="badge {{ $m->status_badge_class }} border px-2 py-1" style="font-size: 11.5px; border-radius: 6px;">
              {{ $m->status_label }}
            </span>
          </td>

          <!-- Actions -->
          <td class="text-end pe-4">
            <div class="btn-group btn-group-sm" role="group">
              @if(auth()->user()?->canEdit('members'))
              <a href="{{ route('admin.members.edit', $m->arm_member_id) }}" class="btn btn-outline-primary" title="Edit Member">
                <i class="fa fa-pen-to-square"></i>
              </a>
              @endif
              @if(auth()->user()?->canDelete('members'))
              <form action="{{ route('admin.members.destroy', $m->arm_member_id) }}" method="POST" class="d-inline" data-confirm="Are you sure you want to delete member &#39;{{ $m->arm_display_name }}&#39; (#{{ $m->arm_member_id }})?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger" title="Delete Member">
                  <i class="fa fa-trash-can"></i>
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" class="text-center py-5">
            <div class="text-muted mb-3 fs-1"><i class="fa fa-user-slash opacity-50"></i></div>
            <h5 class="fw-bold text-dark">No Members Found</h5>
            <p class="text-muted small mb-3">No members match your current search and filter criteria.</p>
            <a href="{{ route('admin.members.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-user-plus me-1"></i>Add New Member</a>
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="card-footer bg-white py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div class="text-muted small">
    @if($members->total() > 0)
      Showing {{ $members->firstItem() }} to {{ $members->lastItem() }} of {{ number_format($members->total()) }} entries
    @else
      Showing 0 to 0 of 0 entries
    @endif
  </div>
  @if($members->hasPages())
    <div class="members-ajax-pagination">
      {{ $members->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>
