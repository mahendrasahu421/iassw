<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permissions',
    ];

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['superadmin', 'admin']);
    }

    public function isEditor(): bool
    {
        return in_array($this->role, ['superadmin', 'admin', 'editor']);
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function isMember(): bool
    {
        return in_array($this->role, ['member', 'user']);
    }

    public function canAccessAdminPanel(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (is_array($this->permissions)) {
            foreach ($this->permissions as $p) {
                if (str_starts_with($p, 'manage_') || str_starts_with($p, 'menu_') || $p === '*') {
                    return true;
                }
            }
            return false;
        }

        return in_array($this->role, ['superadmin', 'admin', 'editor', 'client']);
    }

    /**
     * Check if user has permission for a specific submenu.
     */
    public function hasSubmenu(string $key): bool
    {
        // 1. Super Admin with no custom restrictions has all rights
        if ($this->isSuperAdmin() && !is_array($this->permissions)) {
            return true;
        }

        // 2. Custom permissions array
        if (is_array($this->permissions)) {
            if (in_array('*', $this->permissions) || in_array($key, $this->permissions)) {
                return true;
            }

            // Safety check: superadmin always retains roles & permissions
            if ($this->isSuperAdmin() && in_array($key, ['menu_roles', 'manage_roles', 'menu_users', 'manage_users'])) {
                return true;
            }

            // Direct aliases (e.g. if user has manage_users, they have menu_users)
            if ($key === 'menu_users' && (in_array('manage_users', $this->permissions) || in_array('manage_access', $this->permissions))) {
                return true;
            }
            if ($key === 'menu_roles' && (in_array('manage_roles', $this->permissions) || in_array('manage_access', $this->permissions))) {
                return true;
            }
            if ($key === 'menu_settings' && (in_array('manage_settings', $this->permissions) || in_array('manage_system', $this->permissions))) {
                return true;
            }
            if ($key === 'menu_deploy_runner' && (in_array('deploy_runner', $this->permissions) || in_array('manage_system', $this->permissions))) {
                return true;
            }

            // Check parent legacy key fallback ONLY when no granular child submenus for this group were explicitly selected
            $submenus = Role::getAllSubmenus();
            if (isset($submenus[$key]['parent_key']) && in_array($submenus[$key]['parent_key'], $this->permissions)) {
                $groupKey = $submenus[$key]['group'] ?? null;
                $groupSubKeys = $groupKey && isset(Role::MENU_TREE[$groupKey]['submenus'])
                    ? array_keys(Role::MENU_TREE[$groupKey]['submenus'])
                    : [];
                $hasExplicitGroupSubmenus = !empty(array_intersect($this->permissions, $groupSubKeys));
                if (!$hasExplicitGroupSubmenus) {
                    return true;
                }
            }

            return false;
        }

        // 3. Role default fallback
        $rolePerms = Role::getRolePermissions($this->role);
        if (in_array('*', $rolePerms) || in_array($key, $rolePerms)) {
            return true;
        }

        if ($key === 'menu_users' && in_array('manage_users', $rolePerms)) {
            return true;
        }
        if ($key === 'menu_roles' && in_array('manage_roles', $rolePerms)) {
            return true;
        }
        if ($key === 'menu_settings' && in_array('manage_settings', $rolePerms)) {
            return true;
        }
        if ($key === 'menu_deploy_runner' && in_array('deploy_runner', $rolePerms)) {
            return true;
        }

        return false;
    }

    /**
     * Check if a parent menu or menu section should be visible in the sidebar.
     * Returns true if user has permission for the parent key OR at least one child submenu.
     */
    public function hasMenu(string $groupKey): bool
    {
        if ($this->isSuperAdmin() && !is_array($this->permissions)) {
            return true;
        }

        $tree = Role::MENU_TREE;
        if (!isset($tree[$groupKey])) {
            return $this->hasPermission($groupKey);
        }

        $group = $tree[$groupKey];

        // 1. Custom permissions array
        if (is_array($this->permissions)) {
            if (in_array('*', $this->permissions) || in_array($group['key'], $this->permissions)) {
                return true;
            }

            // Check if user has access to at least one child submenu
            foreach ($group['submenus'] as $subKey => $subData) {
                if (in_array($subKey, $this->permissions)) {
                    return true;
                }
            }

            return false;
        }

        // 2. Role default fallback
        $rolePerms = Role::getRolePermissions($this->role);
        if (in_array('*', $rolePerms) || in_array($group['key'], $rolePerms)) {
            return true;
        }

        foreach ($group['submenus'] as $subKey => $subData) {
            if (in_array($subKey, $rolePerms)) {
                return true;
            }
        }

        return false;
    }

    public function hasPermission(string $permission): bool
    {
        // 1. If user has explicit custom permissions set, respect them strictly!
        // This allows Super Admin to customize any user's permitted menus and actions.
        if (is_array($this->permissions)) {
            // Safety check: superadmin always retains manage_roles and manage_users
            if ($this->isSuperAdmin() && in_array($permission, ['manage_roles', 'menu_roles', 'manage_users', 'menu_users'])) {
                return true;
            }

            if (in_array('*', $this->permissions) || in_array($permission, $this->permissions)) {
                return true;
            }

            // Map between legacy manage_* keys and granular menu_* submenus
            $aliases = [
                'manage_users'       => ['menu_users', 'manage_access'],
                'menu_users'         => ['manage_users', 'manage_access'],
                'manage_roles'       => ['menu_roles', 'manage_access'],
                'menu_roles'         => ['manage_roles', 'manage_access'],
                'manage_access'      => ['menu_users', 'menu_roles', 'manage_users', 'manage_roles'],
                'manage_settings'    => ['menu_settings', 'manage_system'],
                'menu_settings'      => ['manage_settings', 'manage_system'],
                'deploy_runner'      => ['menu_deploy_runner', 'manage_system'],
                'menu_deploy_runner' => ['deploy_runner', 'manage_system'],
                'manage_system'      => ['menu_settings', 'menu_deploy_runner', 'manage_settings', 'deploy_runner'],
                'manage_dashboard'   => ['menu_dashboard'],
                'menu_dashboard'     => ['manage_dashboard'],
                'manage_categories'  => ['menu_posts_categories', 'menu_posts_tags'],
                'manage_posts'       => ['menu_posts_all', 'menu_posts_create', 'menu_posts_categories', 'menu_posts_tags'],
                'manage_members'     => ['menu_applications', 'menu_members_all', 'menu_members_create', 'menu_members_bulk_import', 'menu_wire_proofs'],
                'manage_emails'      => ['menu_email_templates', 'menu_email_templates_create', 'menu_email_categories', 'menu_email_certificate_preview', 'menu_master_email_categories'],
                'manage_presidents'  => ['menu_presidents_all', 'menu_presidents_create'],
                'manage_menus'       => ['menu_menus_all', 'menu_menus_create'],
                'manage_cms'         => [
                    'menu_cms_history', 'menu_cms_governance', 'menu_cms_benefit',
                    'menu_cms_category', 'menu_cms_member_award', 'menu_cms_faq',
                    'menu_cms_region', 'menu_cms_sig', 'menu_cms_research_area',
                    'menu_cms_project', 'menu_cms_episode'
                ],
            ];

            if (isset($aliases[$permission])) {
                foreach ($aliases[$permission] as $alias) {
                    if (in_array($alias, $this->permissions, true)) {
                        return true;
                    }
                }
            }

            // If checking a submenu key
            if (str_starts_with($permission, 'menu_')) {
                return $this->hasSubmenu($permission);
            }

            // If checking a legacy manage_* key, check if any child submenu is directly granted
            foreach (Role::MENU_TREE as $group) {
                if ($group['key'] === $permission) {
                    foreach ($group['submenus'] as $subKey => $sub) {
                        if (in_array($subKey, $this->permissions, true)) {
                            return true;
                        }
                    }
                }
            }

            return false;
        }

        // 2. Unrestricted Super Admin (when no custom restrictions are set)
        if ($this->isSuperAdmin()) {
            return true;
        }

        // 3. Fallback to Role default permissions
        $rolePermissions = Role::getRolePermissions($this->role);

        if (in_array('*', $rolePermissions) || in_array($permission, $rolePermissions)) {
            return true;
        }

        $aliases = [
            'manage_users'       => ['menu_users', 'manage_access'],
            'menu_users'         => ['manage_users', 'manage_access'],
            'manage_roles'       => ['menu_roles', 'manage_access'],
            'menu_roles'         => ['manage_roles', 'manage_access'],
            'manage_access'      => ['menu_users', 'menu_roles', 'manage_users', 'manage_roles'],
            'manage_settings'    => ['menu_settings', 'manage_system'],
            'menu_settings'      => ['manage_settings', 'manage_system'],
            'deploy_runner'      => ['menu_deploy_runner', 'manage_system'],
            'menu_deploy_runner' => ['deploy_runner', 'manage_system'],
            'manage_system'      => ['menu_settings', 'menu_deploy_runner', 'manage_settings', 'deploy_runner'],
            'manage_dashboard'   => ['menu_dashboard'],
            'menu_dashboard'     => ['manage_dashboard'],
            'manage_categories'  => ['menu_posts_categories', 'menu_posts_tags'],
            'manage_posts'       => ['menu_posts_all', 'menu_posts_create', 'menu_posts_categories', 'menu_posts_tags'],
            'manage_members'     => ['menu_members_all', 'menu_members_create'],
            'manage_presidents'  => ['menu_presidents_all', 'menu_presidents_create'],
            'manage_menus'       => ['menu_menus_all', 'menu_menus_create'],
        ];

        if (isset($aliases[$permission])) {
            foreach ($aliases[$permission] as $alias) {
                if (in_array($alias, $rolePermissions, true)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function canAccess(string $module): bool
    {
        return $this->hasPermission("manage_{$module}");
    }

    /**
     * Check if user can view records (Super Admin can always view).
     */
    public function canView(?string $module = null): bool
    {
        if ($module && !$this->hasPermission("manage_{$module}")) {
            return false;
        }

        if (is_array($this->permissions)) {
            return in_array('*', $this->permissions) || in_array('can_view', $this->permissions);
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->hasPermission('can_view');
    }

    /**
     * Check if user can create or add new records (Super Admin can always create).
     */
    public function canCreate(?string $module = null): bool
    {
        if ($module && !$this->hasPermission("manage_{$module}")) {
            return false;
        }

        if (is_array($this->permissions)) {
            return in_array('*', $this->permissions) || in_array('can_create', $this->permissions);
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->hasPermission('can_create');
    }

    /**
     * Check if user can create or edit records (Super Admin can always edit).
     */
    public function canEdit(?string $module = null): bool
    {
        if ($module && !$this->hasPermission("manage_{$module}")) {
            return false;
        }

        if (is_array($this->permissions)) {
            return in_array('*', $this->permissions) || in_array('can_edit', $this->permissions);
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->hasPermission('can_edit');
    }

    /**
     * Check if user can delete records (Super Admin can always delete).
     */
    public function canDelete(?string $module = null): bool
    {
        if ($module && !$this->hasPermission("manage_{$module}")) {
            return false;
        }

        if (is_array($this->permissions)) {
            return in_array('*', $this->permissions) || in_array('can_delete', $this->permissions);
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->hasPermission('can_delete');
    }

    /**
     * Check if user can export data / CSV (Super Admin can always export).
     */
    public function canExport(?string $module = null): bool
    {
        if ($module && !$this->hasPermission("manage_{$module}")) {
            return false;
        }

        if (is_array($this->permissions)) {
            return in_array('*', $this->permissions) || in_array('can_export', $this->permissions);
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->hasPermission('can_export');
    }

    public function getAllPermissions(): array
    {
        if ($this->isSuperAdmin()) {
            return array_keys(Role::PERMISSIONS);
        }

        if (!empty($this->permissions) && is_array($this->permissions)) {
            return $this->permissions;
        }

        return Role::getRolePermissions($this->role);
    }

    public function hasRole(string|array $roles): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }

        return $this->role === $roles;
    }

    public function getRoleLabelAttribute(): string
    {
        return Role::allRoles()[$this->role] ?? ucfirst($this->role);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'permissions' => 'array',
        ];
    }
}
