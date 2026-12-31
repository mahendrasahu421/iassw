<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of all users and their assigned roles.
     */
    public function index(Request $request)
    {
        $roleFilter = $request->get('role', 'all');
        $search = trim($request->get('search', ''));
        $perPage = (int) $request->get('per_page', 15);
        if (!in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $sort = $request->get('sort', 'created_at');
        $allowedSorts = ['id', 'name', 'email', 'role', 'created_at'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        $order = strtolower($request->get('order', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = User::query()->orderBy($sort, $order);

        if ($roleFilter !== 'all') {
            $query->where('role', $roleFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        $users = $query->paginate($perPage)->withQueryString();
        $roles = Role::ROLES;
        $permissions = Role::allPermissions();
        $rolePermissions = Role::ROLE_PERMISSIONS;

        $stats = [
            'total'       => User::count(),
            'superadmins' => User::where('role', 'superadmin')->count(),
            'admins'      => User::where('role', 'admin')->count(),
            'editors'     => User::where('role', 'editor')->count(),
            'clients'     => User::where('role', 'client')->count(),
            'members'     => User::where('role', 'member')->count(),
            'users'       => User::where('role', 'user')->count(),
        ];

        $viewData = compact('users', 'roles', 'permissions', 'rolePermissions', 'roleFilter', 'search', 'stats', 'perPage', 'sort', 'order');

        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('backend.users._table', $viewData)->render();
        }

        return view('backend.users.index', $viewData);
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for Users Management.
     */
    public function datatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $totalRecords = User::count();
        $query = User::query();

        $roleFilter = (string) $request->input('role', 'all');
        if ($roleFilter !== '' && $roleFilter !== 'all') {
            $query->where('role', $roleFilter);
        }

        $reqSearch = $request->input('search', '');
        $search = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
                if (is_numeric($search)) {
                    $q->orWhere('id', (int) $search);
                }
            });
        }

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 4);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderableCols = [
            0 => 'id',
            1 => 'name',
            2 => 'role',
            3 => 'role',
            4 => 'created_at',
        ];
        $orderBy = $orderableCols[$orderColIdx] ?? 'created_at';

        $rows = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $roles = Role::ROLES;
        $csrf = csrf_token();
        $canManageRoles = auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('manage_roles');
        $currentUserId = auth()->id();

        $data = $rows->map(function ($user) use ($roles, $csrf, $canManageRoles, $currentUserId) {
            $roleStyle = match ($user->role) {
                'superadmin' => 'background:#fee2e2; color:#b91c1c; border-color:#fecaca;',
                'admin'      => 'background:#fef3c7; color:#b45309; border-color:#fde68a;',
                'editor'     => 'background:#e0e7ff; color:#4338ca; border-color:#c7d2fe;',
                'client'     => 'background:#e0f2fe; color:#0369a1; border-color:#bae6fd;',
                'member'     => 'background:#dcfce7; color:#15803d; border-color:#bbf7d0;',
                'user'       => 'background:#f1f5f9; color:#475569; border-color:#e2e8f0;',
                default      => 'background:#f3f4f6; color:#374151; border-color:#e5e7eb;',
            };
            $roleIcon = match ($user->role) {
                'superadmin' => '👑',
                'admin'      => '🛡️',
                'editor'     => '✏️',
                'client'     => '👁️',
                'member'     => '🎓',
                'user'       => '👤',
                default      => '🔹',
            };

            $initial = strtoupper(substr((string) $user->name, 0, 1));
            $profileHtml = '<div class="d-flex align-items-center gap-2">'
                . '<div style="width:34px;height:34px;font-size:13px;background:#0c4c81;color:#fff;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0;">' . e($initial) . '</div>'
                . '<div><div class="fw-bold text-dark">' . e($user->name) . '</div><div class="text-muted small">' . e($user->email) . '</div></div>'
                . '</div>';

            $optionsHtml = '';
            foreach ($roles as $key => $lbl) {
                $sel = $user->role === $key ? ' selected' : '';
                $optionsHtml .= '<option value="' . e($key) . '"' . $sel . '>' . e($lbl) . '</option>';
            }

            $roleFormHtml = '<form method="POST" action="' . e(route('admin.users.updateRole', $user->id)) . '" class="m-0">'
                . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                . '<input type="hidden" name="_method" value="PATCH">'
                . '<select name="role" class="form-select form-select-sm" style="width: 165px;" onchange="this.form.submit()">' . $optionsHtml . '</select>'
                . '</form>';

            $actionsHtml = '<div class="btn-group btn-group-sm" role="group">';
            if ($canManageRoles) {
                $actionsHtml .= '<a href="' . e(route('admin.roles.edit', $user)) . '" class="btn btn-outline-warning text-dark" title="Manage Permissions & Menu Access"><i class="fas fa-sliders-h"></i></a>';
            }
            if ($currentUserId !== $user->id) {
                $actionsHtml .= '<form method="POST" action="' . e(route('admin.users.destroy', $user->id)) . '" class="d-inline" data-confirm="Remove user account for ' . e($user->name) . '?">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<input type="hidden" name="_method" value="DELETE">'
                    . '<button type="submit" class="btn btn-outline-danger" title="Delete User"><i class="fas fa-trash-can"></i></button>'
                    . '</form>';
            } else {
                $actionsHtml .= '<span class="badge bg-light text-muted border py-2 px-2">You</span>';
            }
            $actionsHtml .= '</div>';

            return [
                'id' => '<span class="text-muted fw-bold font-monospace">#' . $user->id . '</span>',
                'profile' => $profileHtml,
                'role' => '<span class="badge border px-2 py-1" style="' . $roleStyle . ' font-size: 12px;">' . $roleIcon . ' ' . e($user->role_label) . '</span>',
                'role_change' => $roleFormHtml,
                'created_at' => '<span class="text-muted small">' . ($user->created_at ? e($user->created_at->format('d/m/y')) : '—') . '</span>',
                'actions' => $actionsHtml,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    /**
     * Store a newly created user with designated role.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|string|email|max:255|unique:users,email',
            'role'        => ['required', Rule::in(array_keys(Role::ROLES))],
            'password'    => 'required|string|min:6',
            'permissions' => 'nullable|array',
        ]);

        $user = User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'role'        => $validated['role'],
            'password'    => Hash::make($validated['password']),
            'permissions' => is_array($request->input('permissions')) ? Role::expandPermissions($request->input('permissions')) : null,
        ]);

        return redirect()->route('admin.users.index')->with('success', "User '{$user->name}' created with role '{$user->role_label}'.");
    }

    /**
     * Update an existing user's role and details.
     */
    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(array_keys(Role::ROLES))],
        ]);

        // Guard against removing the last superadmin
        if ($user->role === 'superadmin' && $validated['role'] !== 'superadmin') {
            $superadminCount = User::where('role', 'superadmin')->count();
            if ($superadminCount <= 1) {
                return redirect()->back()->with('error', 'Cannot change the role of the only remaining Super Administrator.');
            }
        }

        $oldRole = $user->role_label;
        $user->role = $validated['role'];
        if ($request->has('reset_permissions')) {
            $user->permissions = null; // Revert to role default
        }
        $user->save();

        return redirect()->back()->with('success', "Role for '{$user->name}' updated from {$oldRole} to {$user->role_label}.");
    }

    /**
     * Update an existing user's granular permissions.
     */
    public function updatePermissions(Request $request, User $user)
    {
        $perms = $request->input('permissions', []);
        $user->permissions = is_array($perms) && count($perms) > 0 ? Role::expandPermissions(array_values($perms)) : null;
        $user->save();

        return redirect()->back()->with('success', "Granular permissions updated for '{$user->name}'.");
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'You cannot delete your own active account.');
        }

        if ($user->role === 'superadmin') {
            $superadminCount = User::where('role', 'superadmin')->count();
            if ($superadminCount <= 1) {
                return redirect()->back()->with('error', 'Cannot delete the only Super Administrator account.');
            }
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "User '{$userName}' removed successfully.");
    }
}
