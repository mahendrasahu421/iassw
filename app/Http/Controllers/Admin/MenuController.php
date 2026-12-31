<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    /**
     * Display a listing of all navigation items and pages.
     */
    public function index(Request $request)
    {
        $location = $request->get('location', 'all');
        $search = $request->get('search');

        $query = NavigationItem::with(['parent', 'children'])
            ->orderBy('location', 'asc')
            ->orderByRaw('parent_id IS NOT NULL, parent_id ASC')
            ->orderBy('sort_order', 'asc');

        if ($location !== 'all') {
            $query->where('location', $location);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('url', 'like', "%{$search}%")
                  ->orWhere('page_title', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate(20)->withQueryString();

        $stats = [
            'total'      => NavigationItem::count(),
            'main'       => NavigationItem::where('location', 'main')->count(),
            'topbar'     => NavigationItem::where('location', 'topbar')->count(),
            'restricted' => NavigationItem::whereJsonDoesntContain('roles', 'public')->count(),
        ];

        return view('backend.menus.index', compact('items', 'location', 'search', 'stats'));
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for Navigation & Page Manager.
     */
    public function datatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $totalRecords = NavigationItem::count();
        $query = NavigationItem::with(['parent']);

        $location = (string) $request->input('location', 'all');
        if ($location !== '' && $location !== 'all') {
            $query->where('location', $location);
        }

        $reqSearch = $request->input('search', '');
        $search = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('url', 'like', "%{$search}%")
                  ->orWhere('page_title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 0);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $orderableCols = [
            0 => 'sort_order',
            1 => 'title',
            2 => 'location',
            3 => 'url',
            5 => 'is_active',
        ];
        if (isset($orderableCols[$orderColIdx])) {
            $query->orderBy($orderableCols[$orderColIdx], $orderDir)->orderBy('id', 'asc');
        } else {
            $query->orderBy('location', 'asc')->orderByRaw('parent_id IS NOT NULL, parent_id ASC')->orderBy('sort_order', 'asc');
        }

        $rows = $query->skip($start)->take($length)->get();
        $csrf = csrf_token();

        $data = $rows->map(function ($item) use ($csrf) {
            $indent = $item->parent_id ? '<span class="text-muted ms-2" style="font-size: 16px;">↳</span>' : '';
            $badge = $item->hero_badge ? ' <span class="badge bg-secondary-subtle text-secondary border px-1" style="font-size: 10px;">' . e($item->hero_badge) . '</span>' : '';
            $sub = $item->page_subtitle ? '<div class="text-muted small text-truncate" style="max-width: 280px;">' . e($item->page_subtitle) . '</div>' : '';

            $titleHtml = '<div class="d-flex align-items-center gap-2">' . $indent
                . '<div><div class="fw-bold text-dark d-flex align-items-center gap-1"><span>' . e($item->title) . '</span>' . $badge . '</div>' . $sub . '</div></div>';

            $hierHtml = '<div class="d-flex flex-column">'
                . '<span class="badge bg-info-subtle text-info border px-2 py-1 align-self-start mb-1 text-uppercase" style="font-size: 11px;">' . e($item->location) . '</span>'
                . ($item->parent
                    ? '<span class="small text-muted">Parent: <strong>' . e($item->parent->title) . '</strong></span>'
                    : '<span class="small text-muted text-success">● Top-Level Menu</span>')
                . '</div>';

            $roles = $item->roles ?? ['public'];
            $roleBadges = [];
            foreach ($roles as $r) {
                $bs = match ($r) {
                    'public'     => 'background:#e0f2fe; color:#0369a1; border-color:#bae6fd;',
                    'superadmin' => 'background:#fee2e2; color:#b91c1c; border-color:#fecaca;',
                    'admin'      => 'background:#fef3c7; color:#b45309; border-color:#fde68a;',
                    'editor'     => 'background:#e0e7ff; color:#4338ca; border-color:#c7d2fe;',
                    'member'     => 'background:#dcfce7; color:#15803d; border-color:#bbf7d0;',
                    'user'       => 'background:#f1f5f9; color:#475569; border-color:#e2e8f0;',
                    default      => 'background:#f3f4f6; color:#374151; border-color:#e5e7eb;',
                };
                $roleBadges[] = '<span class="badge border" style="' . $bs . ' font-size: 11px; padding: 3px 6px;">' . e(ucfirst($r)) . '</span>';
            }

            $statusHtml = '<form method="POST" action="' . e(route('admin.menus.toggle', $item->id)) . '" class="m-0">'
                . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                . '<button type="submit" class="btn btn-sm border-0 p-0" title="Click to toggle status">'
                . ($item->is_active ? '<span class="badge-status-published">Active</span>' : '<span class="badge-status-draft">Disabled</span>')
                . '</button></form>';

            $actionsHtml = '<div class="d-inline-flex gap-1">'
                . '<a href="' . e(url($item->url)) . '" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Standalone Page"><i class="fa fa-eye"></i></a>'
                . '<a href="' . e(route('admin.menus.edit', $item->id)) . '" class="btn btn-sm btn-outline-primary" title="Edit Page & Permissions"><i class="fa fa-pen-to-square me-1"></i>Edit</a>'
                . '<form method="POST" action="' . e(route('admin.menus.destroy', $item->id)) . '" class="d-inline" data-confirm="Delete this menu item (' . e($item->title) . ')?">'
                . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                . '<input type="hidden" name="_method" value="DELETE">'
                . '<button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-trash-can"></i></button>'
                . '</form></div>';

            return [
                'order' => '<span class="badge bg-light text-dark border px-2 py-1">' . $item->sort_order . '</span>',
                'title' => $titleHtml,
                'location' => $hierHtml,
                'url' => '<code class="text-primary small px-2 py-1 bg-light rounded border">' . e($item->url) . '</code>',
                'roles' => '<div class="d-flex flex-wrap gap-1" style="max-width: 240px;">' . implode('', $roleBadges) . '</div>',
                'status' => $statusHtml,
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
     * Show the form for creating a new navigation item / page.
     */
    public function create()
    {
        $parents = NavigationItem::whereNull('parent_id')->orderBy('sort_order', 'asc')->get();
        $roles = Role::ROLES;
        $menu = new NavigationItem([
            'location'   => 'main',
            'is_active'  => true,
            'roles'      => ['public'],
            'sort_order' => 10,
        ]);

        return view('backend.menus.form', compact('menu', 'parents', 'roles'));
    }

    /**
     * Store a newly created navigation item in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateMenu($request);

        // Ensure roles array has at least one role
        if (empty($data['roles'])) {
            $data['roles'] = ['public'];
        }

        // Auto-generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Clean up URL format
        if (!empty($data['url']) && !Str::startsWith($data['url'], ['/', 'http://', 'https://'])) {
            $data['url'] = '/' . $data['url'];
        }

        $data['is_active'] = $request->has('is_active');

        NavigationItem::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Navigation page "' . $data['title'] . '" created successfully!');
    }

    /**
     * Show the form for editing the specified navigation item.
     */
    public function edit(NavigationItem $menu)
    {
        // Don't allow an item to be its own parent
        $parents = NavigationItem::whereNull('parent_id')
            ->where('id', '!=', $menu->id)
            ->orderBy('sort_order', 'asc')
            ->get();
        $roles = Role::ROLES;

        return view('backend.menus.form', compact('menu', 'parents', 'roles'));
    }

    /**
     * Update the specified navigation item in storage.
     */
    public function update(Request $request, NavigationItem $menu)
    {
        $data = $this->validateMenu($request, $menu->id);

        if (empty($data['roles'])) {
            $data['roles'] = ['public'];
        }

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (!empty($data['url']) && !Str::startsWith($data['url'], ['/', 'http://', 'https://'])) {
            $data['url'] = '/' . $data['url'];
        }

        $data['is_active'] = $request->has('is_active');

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Navigation page "' . $menu->title . '" updated successfully!');
    }

    /**
     * Remove the specified navigation item from storage.
     */
    public function destroy(NavigationItem $menu)
    {
        $title = $menu->title;

        // If it has children, promote them to top level or preserve them
        $menu->children()->update(['parent_id' => null]);
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Navigation page "' . $title . '" deleted successfully.');
    }

    /**
     * Quick toggle active status.
     */
    public function toggleStatus(NavigationItem $menu)
    {
        $menu->update(['is_active' => !$menu->is_active]);

        $status = $menu->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', 'Menu "' . $menu->title . '" has been ' . $status . '.');
    }

    /**
     * Validate the menu request data.
     */
    protected function validateMenu(Request $request, $id = null): array
    {
        return $request->validate([
            'title'         => 'required|string|max:255',
            'url'           => 'required|string|max:255',
            'slug'          => 'nullable|string|max:255',
            'parent_id'     => 'nullable|exists:navigation_items,id',
            'location'      => 'required|in:main,topbar,footer',
            'sort_order'    => 'nullable|integer',
            'icon'          => 'nullable|string|max:50',
            'roles'         => 'nullable|array',
            'roles.*'       => 'string',
            'page_title'    => 'nullable|string|max:255',
            'page_subtitle' => 'nullable|string',
            'hero_badge'    => 'nullable|string|max:100',
            'page_content'  => 'nullable|string',
        ]);
    }
}
