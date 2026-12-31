<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RolePermissionController extends Controller
{
    /**
     * Display the Roles & Permissions Master Management screen.
     */
    public function index(Request $request)
    {
        // Enforce superadmin or manage_roles check
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('manage_roles')) {
            abort(403, 'Access Denied: Only Super Administrators can manage Roles & Permissions.');
        }

        $search = $request->get('search');
        $roleFilter = $request->get('role', 'all');

        $query = User::query()->orderBy('created_at', 'desc');

        // Optional filter
        if ($roleFilter !== 'all') {
            $query->where('role', $roleFilter);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();

        $roles = Role::ROLES;
        $menuTree = Role::MENU_TREE;
        $actionPermissions = Role::ACTION_PERMISSIONS;

        $stats = [
            'total'       => User::count(),
            'superadmins' => User::where('role', 'superadmin')->count(),
            'admins'      => User::where('role', 'admin')->count(),
            'editors'     => User::where('role', 'editor')->count(),
            'clients'     => User::where('role', 'client')->count(),
            'custom'      => User::whereNotNull('permissions')->count(),
        ];

        return view('backend.roles.index', compact(
            'users',
            'roles',
            'menuTree',
            'actionPermissions',
            'roleFilter',
            'search',
            'stats'
        ));
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for Roles & Permissions Control Center.
     */
    public function datatable(Request $request)
    {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('manage_roles')) {
            abort(403);
        }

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
            });
        }

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 0);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderableCols = [
            0 => 'name',
            1 => 'role',
        ];
        $orderBy = $orderableCols[$orderColIdx] ?? 'created_at';

        $rows = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $menuTree = Role::MENU_TREE;
        $csrf = csrf_token();
        $currentId = auth()->id();

        $actionDefs = [
            'can_view'   => ['label' => 'View',   'class' => 'bg-secondary'],
            'can_create' => ['label' => 'Create', 'class' => 'bg-success'],
            'can_edit'   => ['label' => 'Edit',   'class' => 'bg-primary'],
            'can_delete' => ['label' => 'Delete', 'class' => 'bg-danger'],
            'can_export' => ['label' => 'Export', 'class' => 'bg-info text-dark'],
        ];

        $data = $rows->map(function ($u) use ($menuTree, $csrf, $currentId, $actionDefs) {
            $isSuper = $u->isSuperAdmin();
            $hasCustom = is_array($u->permissions);
            $userPerms = is_array($u->permissions) ? $u->permissions : Role::getRolePermissions($u->role);

            $roleBadgeClass = match ($u->role) {
                'superadmin' => 'bg-warning text-dark border-warning fw-bold',
                'admin'      => 'bg-primary text-white',
                'editor'     => 'bg-success text-white',
                'client'     => 'bg-secondary text-white',
                'member'     => 'bg-info text-white',
                default      => 'bg-light text-dark border',
            };

            $youBadge = $currentId === $u->id ? ' <span class="badge bg-light text-primary border" style="font-size: 9.5px;">You</span>' : '';
            $staffHtml = '<div class="d-flex align-items-center gap-2">'
                . '<div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center shadow-sm" style="width:36px;height:36px;font-size:14px;flex-shrink:0;background:' . ($isSuper ? '#f59e0b' : '#3b82f6') . ';">' . e(strtoupper(substr((string) $u->name, 0, 1))) . '</div>'
                . '<div><div class="fw-bold text-dark d-flex align-items-center gap-1"><span>' . e($u->name) . '</span>' . $youBadge . '</div><div class="text-muted small">' . e($u->email) . '</div></div></div>';

            $roleHtml = '<span class="badge ' . $roleBadgeClass . ' px-2 py-1" style="font-size: 11px;">'
                . ($isSuper ? '<i class="fas fa-crown me-1"></i>' : '') . e($u->role_label) . '</span>';

            if ($isSuper && !$hasCustom) {
                $menusHtml = '<span class="badge bg-warning text-dark border border-warning fw-bold px-2 py-1" style="font-size: 11px;"><i class="fas fa-check-double me-1"></i>ALL MENUS GRANTED</span>';
            } else {
                $visible = [];
                foreach ($menuTree as $gKey => $group) {
                    if ($u->hasMenu($gKey)) {
                        $visible[] = '<span class="badge bg-light text-dark border px-2 py-1" style="font-size: 11px;"><i class="fas fa-check text-success me-1"></i>' . e($group['label']) . '</span>';
                    }
                }
                $menusHtml = empty($visible)
                    ? '<span class="badge bg-light text-muted border px-2 py-1" style="font-size: 11px;">No Menus Permitted</span>'
                    : '<div class="d-flex flex-wrap gap-1">' . implode('', $visible) . '</div>';
            }

            $actBadges = [];
            foreach ($actionDefs as $actKey => $actMeta) {
                $hasAct = in_array('*', $userPerms, true) || in_array($actKey, $userPerms, true);
                if ($hasAct) {
                    $actBadges[] = '<span class="badge ' . $actMeta['class'] . '" style="font-size: 10px;">' . $actMeta['label'] . '</span>';
                } else {
                    $actBadges[] = '<span class="badge bg-light text-muted border" style="font-size: 10px; opacity: 0.5;"><s>' . $actMeta['label'] . '</s></span>';
                }
            }

            $modeHtml = $hasCustom
                ? '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-bold" style="font-size: 10.5px;"><i class="fas fa-sliders-h me-1"></i> Custom</span>'
                : '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold" style="font-size: 10.5px;"><i class="fas fa-check me-1"></i> Role Default</span>';

            $actionsHtml = '<div class="d-inline-flex align-items-center gap-1">'
                . '<a href="' . e(route('admin.roles.edit', $u)) . '" class="btn btn-sm btn-outline-warning text-dark fw-bold d-inline-flex align-items-center gap-1 shadow-sm"><i class="fas fa-user-gear"></i><span>Manage</span></a>';
            if ($hasCustom) {
                $actionsHtml .= '<form action="' . e(route('admin.roles.reset', $u)) . '" method="POST" class="d-inline" data-confirm="Reset ' . e($u->name) . ' to default permissions?">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<button type="submit" class="btn btn-sm btn-outline-secondary" title="Reset to role defaults"><i class="fas fa-rotate-left"></i></button>'
                    . '</form>';
            }
            $actionsHtml .= '</div>';

            return [
                'staff' => $staffHtml,
                'role' => $roleHtml,
                'menus' => $menusHtml,
                'rights' => '<div class="d-inline-flex gap-1">' . implode('', $actBadges) . '</div>',
                'mode' => $modeHtml,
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
     * Dedicated page to create a new user with custom menu and submenu permissions.
     */
    public function create()
    {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('manage_roles')) {
            abort(403, 'Access Denied: Only Super Administrators can create accounts here.');
        }

        $roles = Role::ROLES;
        $menuTree = Role::MENU_TREE;
        $actionPermissions = Role::ACTION_PERMISSIONS;

        return view('backend.roles.create', compact('roles', 'menuTree', 'actionPermissions'));
    }

    /**
     * Store a newly created user with designated role and customized permissions.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('manage_roles')) {
            abort(403, 'Access Denied: Only Super Administrators can create accounts here.');
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|string|email|max:255|unique:users,email',
            'password'    => 'required|string|min:6',
            'role'        => ['required', Rule::in(array_keys(Role::ROLES))],
            'permissions' => 'nullable|array',
        ]);

        $submittedPerms = $request->input('permissions', []);
        $cleanPerms = null;
        if (is_array($submittedPerms) && count($submittedPerms) > 0) {
            $validKeys = array_keys(Role::allPermissions());
            $filtered = array_values(array_intersect($submittedPerms, $validKeys));
            $cleanPerms = count($filtered) > 0 ? Role::expandPermissions($filtered) : null;
        }

        $user = User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'password'    => bcrypt($validated['password']),
            'role'        => $validated['role'],
            'permissions' => $cleanPerms,
        ]);

        return redirect()->route('admin.roles.index')->with('success', "New staff account '{$user->name}' ({$user->role_label}) created successfully with dedicated menu & submenu permissions!");
    }

    /**
     * Dedicated page to edit a user's role, menu & submenu permissions, and actions.
     */
    public function edit(User $user)
    {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('manage_roles')) {
            abort(403, 'Access Denied: Only Super Administrators can modify user permissions.');
        }

        $roles = Role::ROLES;
        $menuTree = Role::MENU_TREE;
        $actionPermissions = Role::ACTION_PERMISSIONS;
        $userPerms = is_array($user->permissions) ? $user->permissions : Role::getRolePermissions($user->role);
        $isCustom = is_array($user->permissions);

        return view('backend.roles.edit', compact('user', 'roles', 'menuTree', 'actionPermissions', 'userPerms', 'isCustom'));
    }

    /**
     * Update permissions and role for a specific user.
     */
    public function update(Request $request, User $user)
    {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('manage_roles')) {
            abort(403, 'Access Denied: Only Super Administrators can modify user permissions.');
        }

        // Guard against demoting the last superadmin
        if ($user->role === 'superadmin' && $request->input('role') && $request->input('role') !== 'superadmin') {
            $superadminCount = User::where('role', 'superadmin')->count();
            if ($superadminCount <= 1) {
                return redirect()->back()->with('error', 'Action Blocked: Cannot change the role of the only remaining Super Administrator.');
            }
        }

        // Update Role if provided
        if ($request->filled('role')) {
            $request->validate([
                'role' => ['required', Rule::in(array_keys(Role::ROLES))],
            ]);
            $user->role = $request->input('role');
        }

        // If reset to defaults requested
        if ($request->boolean('reset_defaults')) {
            $user->permissions = null;
            $user->save();
            return redirect()->route('admin.roles.index')->with('success', "Permissions for '{$user->name}' have been reset to role defaults ({$user->role_label}).");
        }

        // Process Permissions array
        $submittedPerms = $request->input('permissions', []);
        if (!is_array($submittedPerms)) {
            $submittedPerms = [];
        }

        // Filter valid permissions only
        $validPermKeys = array_keys(Role::allPermissions());
        $cleanPerms = array_values(array_intersect($submittedPerms, $validPermKeys));

        $user->permissions = count($cleanPerms) > 0 ? Role::expandPermissions($cleanPerms) : [];
        $user->save();

        return redirect()->route('admin.roles.index')->with('success', "Permissions and menu access updated successfully for user '{$user->name}' ({$user->role_label})!");
    }

    /**
     * Reset a user's permissions back to their role's default settings.
     */
    public function reset(User $user)
    {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('manage_roles')) {
            abort(403, 'Access Denied: Only Super Administrators can reset permissions.');
        }

        $user->permissions = null;
        $user->save();

        return redirect()->back()->with('success', "Custom permissions cleared. '{$user->name}' is now using default permissions for '{$user->role_label}'.");
    }
}
