<!-- Top Controls: Per Page & Result Count -->
<div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div class="d-flex align-items-center gap-2">
    <label class="small text-muted mb-0 fw-semibold">Show</label>
    <select id="userPerPageSelect" class="form-select form-select-sm" style="width: 80px; font-size: 12.5px;">
      <option value="10" @selected(($perPage ?? 15) == 10)>10</option>
      <option value="15" @selected(($perPage ?? 15) == 15)>15</option>
      <option value="25" @selected(($perPage ?? 15) == 25)>25</option>
      <option value="50" @selected(($perPage ?? 15) == 50)>50</option>
      <option value="100" @selected(($perPage ?? 15) == 100)>100</option>
    </select>
    <label class="small text-muted mb-0 fw-semibold">entries</label>
  </div>

  <div class="d-flex align-items-center gap-2">
    @if(!empty($search))
      <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 11.5px;">
        <i class="fas fa-magnifying-glass me-1"></i> Search: "{{ $search }}"
      </span>
    @endif
    @if(!empty($roleFilter) && $roleFilter !== 'all')
      <span class="badge bg-warning-subtle text-dark border border-warning-subtle" style="font-size: 11.5px;">
        <i class="fas fa-filter me-1"></i> Role: {{ $roles[$roleFilter] ?? $roleFilter }}
      </span>
    @endif
    <span class="text-muted small" style="font-size: 12px;">
      Showing <strong>{{ $users->firstItem() ?? 0 }}</strong> to <strong>{{ $users->lastItem() ?? 0 }}</strong> of <strong>{{ number_format($users->total()) }}</strong> entries
    </span>
  </div>
</div>

<!-- Table -->
<div class="table-responsive">
  <table class="table admin-table align-middle mb-0" id="usersDataTable">
    <thead class="bg-light">
      <tr>
        @php
          $curSort = $sort ?? 'created_at';
          $curOrder = $order ?? 'desc';
          $nextOrder = ($curOrder === 'asc') ? 'desc' : 'asc';
        @endphp
        <th style="width: 80px;">
          <a href="#" class="user-sort-link text-decoration-none text-dark d-flex align-items-center gap-1" data-sort="id" data-order="{{ $curSort === 'id' ? $nextOrder : 'asc' }}">
            <span>#ID</span>
            <span class="text-muted" style="font-size: 11px;">
              @if($curSort === 'id')
                {!! $curOrder === 'asc' ? '▲' : '▼' !!}
              @else
                ⇅
              @endif
            </span>
          </a>
        </th>
        <th>
          <a href="#" class="user-sort-link text-decoration-none text-dark d-flex align-items-center gap-1" data-sort="name" data-order="{{ $curSort === 'name' ? $nextOrder : 'asc' }}">
            <span>User Profile</span>
            <span class="text-muted" style="font-size: 11px;">
              @if($curSort === 'name')
                {!! $curOrder === 'asc' ? '▲' : '▼' !!}
              @else
                ⇅
              @endif
            </span>
          </a>
        </th>
        <th>
          <a href="#" class="user-sort-link text-decoration-none text-dark d-flex align-items-center gap-1" data-sort="role" data-order="{{ $curSort === 'role' ? $nextOrder : 'asc' }}">
            <span>Current Role</span>
            <span class="text-muted" style="font-size: 11px;">
              @if($curSort === 'role')
                {!! $curOrder === 'asc' ? '▲' : '▼' !!}
              @else
                ⇅
              @endif
            </span>
          </a>
        </th>
        <th>Role Change Action</th>
        <th>
          <a href="#" class="user-sort-link text-decoration-none text-dark d-flex align-items-center gap-1" data-sort="created_at" data-order="{{ $curSort === 'created_at' ? $nextOrder : 'desc' }}">
            <span>Joined Date</span>
            <span class="text-muted" style="font-size: 11px;">
              @if($curSort === 'created_at')
                {!! $curOrder === 'asc' ? '▲' : '▼' !!}
              @else
                ⇅
              @endif
            </span>
          </a>
        </th>
        <th class="text-end pe-3" style="width: 120px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $user)
        @php
          $roleStyle = match($user->role) {
            'superadmin' => 'background:#fee2e2; color:#b91c1c; border-color:#fecaca;',
            'admin'      => 'background:#fef3c7; color:#b45309; border-color:#fde68a;',
            'editor'     => 'background:#e0e7ff; color:#4338ca; border-color:#c7d2fe;',
            'client'     => 'background:#e0f2fe; color:#0369a1; border-color:#bae6fd;',
            'member'     => 'background:#dcfce7; color:#15803d; border-color:#bbf7d0;',
            'user'       => 'background:#f1f5f9; color:#475569; border-color:#e2e8f0;',
            default      => 'background:#f3f4f6; color:#374151; border-color:#e5e7eb;',
          };
          $roleIcon = match($user->role) {
            'superadmin' => '👑',
            'admin'      => '🛡️',
            'editor'     => '✏️',
            'client'     => '👁️',
            'member'     => '🎓',
            'user'       => '👤',
            default      => '🔹',
          };
        @endphp
        <tr>
          <td class="text-muted fw-bold font-monospace">#{{ $user->id }}</td>
          <td>
            <div class="d-flex align-items-center gap-3">
              <div class="avatar-circle" style="width: 38px; height: 38px; font-size: 14px; background: #0c4c81; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
              </div>
              <div>
                <div class="fw-bold text-dark">{{ $user->name }}</div>
                <div class="text-muted small">{{ $user->email }}</div>
              </div>
            </div>
          </td>
          <td>
            <span class="badge border px-2 py-1" style="{{ $roleStyle }} font-size: 12px;">
              {{ $roleIcon }} {{ $user->role_label }}
            </span>
          </td>
          <td>
            <form method="POST" action="{{ route('admin.users.updateRole', $user->id) }}" class="d-flex align-items-center gap-2 m-0">
              @csrf
              @method('PATCH')
              <select name="role" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
                @foreach($roles as $key => $lbl)
                  <option value="{{ $key }}" {{ $user->role === $key ? 'selected' : '' }}>
                    {{ $lbl }}
                  </option>
                @endforeach
              </select>
            </form>
          </td>
          <td class="text-muted small">
            {{ $user->created_at ? $user->created_at->format('d/m/y') : '—' }}
          </td>
          <td class="text-end pe-3">
            <div class="btn-group btn-group-sm" role="group">
              @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('manage_roles'))
                <a href="{{ route('admin.roles.edit', $user) }}" class="btn btn-outline-warning text-dark" title="Manage Permissions & Menu Access">
                  <i class="fas fa-sliders-h"></i>
                </a>
              @endif
              @if(auth()->id() !== $user->id)
                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline" data-confirm="Remove user account for {{ $user->name }}?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger" title="Delete User">
                    <i class="fas fa-trash-can"></i>
                  </button>
                </form>
              @else
                <span class="badge bg-light text-muted border py-2 px-2">You</span>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center py-5 text-muted">
            <div class="fs-1 mb-2">👥</div>
            <div class="fw-bold">No users match the criteria.</div>
            <div class="small mt-1">Try clearing filters or search keyword.</div>
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- Bottom Pagination Bar -->
@if($users->hasPages())
  <div class="p-3 bg-white border-top d-flex flex-wrap justify-content-between align-items-center gap-2 users-ajax-pagination">
    <div class="text-muted small">
      Showing <strong>{{ $users->firstItem() ?? 0 }}</strong> to <strong>{{ $users->lastItem() ?? 0 }}</strong> of <strong>{{ number_format($users->total()) }}</strong> entries
    </div>
    <div>
      {{ $users->links('pagination::bootstrap-5') }}
    </div>
  </div>
@endif
