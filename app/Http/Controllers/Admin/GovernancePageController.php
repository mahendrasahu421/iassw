<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GovernancePageController extends Controller
{
    public static function defaultSettings(): array
    {
        return [
            'meta_title'          => 'IASSW Governance – IASSW AIETS',
            'meta_description'    => 'Explore the democratic governance structure, Board of Directors, executive officers, bylaws, and statutory reports of IASSW AIETS.',
            'hero_image'          => 'images/Governance-about-us.svg',
            'hero_title'          => 'IASSW Governance',
            'hero_subtitle'       => 'Democratic, accountable, and transparent governance uniting schools of social work and regional associations worldwide.',
            'breadcrumb_badge'    => 'Constitutional Framework',
            'btn1_text'           => 'Board of Directors',
            'btn1_url'            => '#board-members',
            'btn2_text'           => 'Governance Diagram',
            'btn2_url'            => '#structure',
            'btn3_text'           => 'Statutory Documents',
            'btn3_url'            => '#documents',
            'structure_badge'     => 'Hierarchical Flow',
            'structure_heading'   => 'Governance Structure Diagram',
            'structure_subtitle'  => 'Interactive breakdown of how IASSW democratic governance operates from the General Assembly to day-to-day operations.',
            'board_pill'          => 'IASSW Governance',
            'board_heading'       => 'Governance Members and Staff',
            'board_subtitle'      => 'Executive officers, regional presidents, members-at-large, the immediate past president and staff.',
            'roles_badge'         => 'Governance Duties',
            'roles_heading'       => 'Roles and Responsibilities',
            'roles_subtitle'      => 'Clear categorisation of duties across IASSW executive and regional bodies.',
            'docs_badge'          => 'Statutory Records',
            'docs_heading'        => 'Official Governance Documents & Reports',
            'docs_subtitle'       => 'Access bylaws, constitutions, board reports, and annual summaries (2013–2025).',
        ];
    }

    public static function defaultStructures(): array
    {
        return [
            [
                'id'          => 'str_1',
                'title'       => 'General Assembly',
                'meta'        => 'Convened Biennially',
                'description' => 'Open to all member schools, individual members, and student reps. Supreme decision-making body approving the Constitution, strategic direction, and elections.',
                'icon_style'  => 'blue',
                'icon_type'   => 'assembly',
                'sort_order'  => 1,
                'is_active'   => true,
            ],
            [
                'id'          => 'str_2',
                'title'       => 'Board of Directors',
                'meta'        => 'Meets ~Twice Yearly',
                'description' => 'Comprises Association Officers, 5 Regional Presidents (Africa, Asia-Pacific, Europe, Latin America, North America), interest group reps, and 4 members-at-large.',
                'icon_style'  => 'mint',
                'icon_type'   => 'board',
                'sort_order'  => 2,
                'is_active'   => true,
            ],
            [
                'id'          => 'str_3',
                'title'       => 'Executive Committee',
                'meta'        => 'Officers & Regional Heads',
                'description' => 'Includes President, Secretary, Treasurer, regional presidents, and members-at-large managing administrative execution and urgent governance matters between board meetings.',
                'icon_style'  => 'blue',
                'icon_type'   => 'executive',
                'sort_order'  => 3,
                'is_active'   => true,
            ],
        ];
    }

    public static function defaultOfficers(): array
    {
        $members = [
            ['off_1', 'Prof Antoinette Lombard', 'President', 'Executive Officers', 'University of Pretoria, South Africa'],
            ['off_3', 'Prof Janestic Twikirize', 'Secretary', 'Executive Officers', ''],
            ['off_4', 'Prof Azlinda Azman', 'Treasurer', 'Executive Officers', ''],
            ['off_6', 'Dr Carmita Álvarez Santana', 'Latin America (ALAEITS)', 'Regional Presidents', 'Universidad Laica Eloy Alfaro de Manabí, Ecuador'],
            ['off_7', 'Christos Panagiotopoulos', 'Europe (EASSW)', 'Regional Presidents', ''],
            ['off_8', 'Dr Corlie Gilomee', 'Africa (ASSWA)', 'Regional Presidents', ''],
            ['off_2', 'Golam Mathbor', 'North America and the Caribbean (NACASWE)', 'Regional Presidents', ''],
            ['off_9', 'Mohd Haizzan', 'Asia-Pacific (APASWE)', 'Regional Presidents', ''],
            ['off_10', 'Prof Sabine Bährer-Kohler', 'Member-at-Large', 'Members-at-Large', 'Germany'],
            ['off_11', 'Prof Auschala Chalayonnavin', 'Member-at-Large', 'Members-at-Large', 'Thailand'],
            ['off_12', 'Prof Chaime Marcuello-Servós', 'Member-at-Large', 'Members-at-Large', 'Spain'],
            ['off_13', 'Prof Aamir Jamal', 'Member-at-Large', 'Members-at-Large', 'Canada'],
            ['off_5', 'Prof Annamaria Campanini', 'Immediate Past President', 'Immediate Past President', 'Italy'],
            ['off_14', 'Dr Rashmi Pandey', 'Staff', 'Staff', 'India'],
        ];

        $officers = [];
        foreach ($members as $index => [$id, $name, $role, $section, $institution]) {
            $officers[] = [
                'id' => $id,
                'name' => $name,
                'role' => $role,
                'section' => $section,
                'institution' => $institution,
                'image' => '',
                'bio' => '',
                'tag_color' => '#0c4c81',
                'contact_url' => '/about/secretariat',
                'sort_order' => $index + 1,
                'is_active' => true,
            ];
        }

        return $officers;
    }

    public static function defaultRoles(): array
    {
        return [
            [
                'id'         => 'rol_1',
                'title'      => 'Officers (President, Sec, Treas)',
                'icon_style' => 'blue',
                'icon_type'  => 'assembly',
                'items'      => [
                    'Provide overall strategic leadership and represent IASSW at the UN (ECOSOC).',
                    'Manage official correspondence, membership records, and statutory accounts.',
                    'Supervise secretariat operations and institutional partnerships.',
                ],
                'sort_order' => 1,
                'is_active'  => true,
            ],
            [
                'id'         => 'rol_2',
                'title'      => 'Regional Presidents',
                'icon_style' => 'mint',
                'icon_type'  => 'board',
                'items'      => [
                    'Represent ASSWA, APASWE, EASSW, ALAEITS, and NACASSW on the Board.',
                    'Coordinate regional conferences, faculty training, and resource centres.',
                    'Bridge local educational priorities with global IASSW standards.',
                ],
                'sort_order' => 2,
                'is_active'  => true,
            ],
            [
                'id'         => 'rol_3',
                'title'      => 'Members-at-Large & Committees',
                'icon_style' => 'blue',
                'icon_type'  => 'executive',
                'items'      => [
                    'Contribute specialised expertise in research, education, and human rights.',
                    "Drive task forces (Climate Justice, Women's Interest Group, Capacity Building).",
                    'Advise the Board on policy positions and global agenda initiatives.',
                ],
                'sort_order' => 3,
                'is_active'  => true,
            ],
        ];
    }

    public static function defaultDocuments(): array
    {
        return [
            [
                'id'         => 'doc_1',
                'title'      => 'IASSW Constitution & Bylaws',
                'meta'       => 'Approved 2016 (Seoul)',
                'file_path'  => '',
                'url'        => '/resources',
                'sort_order' => 1,
                'is_active'  => true,
            ],
            [
                'id'         => 'doc_2',
                'title'      => 'Annual Reports (2013–2025)',
                'meta'       => 'Downloadable PDFs',
                'file_path'  => '',
                'url'        => '/resources',
                'sort_order' => 2,
                'is_active'  => true,
            ],
            [
                'id'         => 'doc_3',
                'title'      => 'Board of Directors Reports',
                'meta'       => 'Biannual Meeting Records',
                'file_path'  => '',
                'url'        => '/resources',
                'sort_order' => 3,
                'is_active'  => true,
            ],
        ];
    }

    public static function resolveAssetUrl(?string $path, string $fallback = 'images/Governance-about-us.svg'): string
    {
        $p = trim((string) ($path ?? ''));
        if ($p === '') {
            return asset($fallback);
        }
        if (Str::startsWith($p, ['http://', 'https://'])) {
            return $p;
        }
        return asset(ltrim($p, '/'));
    }

    public static function resolveLinkUrl(?string $filePath, ?string $url): string
    {
        $fp = trim((string) ($filePath ?? ''));
        if ($fp !== '') {
            return asset(ltrim($fp, '/'));
        }
        $u = trim((string) ($url ?? ''));
        if ($u === '') {
            return url('/resources');
        }
        if (Str::startsWith($u, ['http://', 'https://', '#'])) {
            return $u;
        }
        return url($u);
    }

    private static function loadCollection(string $settingKey, array $defaults): array
    {
        $raw = Setting::get($settingKey);
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $items = $decoded;
            } else {
                $items = $defaults;
            }
        } elseif (is_array($raw)) {
            $items = $raw;
        } else {
            $items = $defaults;
        }

        usort($items, fn ($a, $b) => ((int) ($a['sort_order'] ?? 0)) <=> ((int) ($b['sort_order'] ?? 0)));
        return array_values($items);
    }

    public static function getPageData(): array
    {
        $defaults = self::defaultSettings();
        $saved = Setting::where('group', 'governance')->pluck('value', 'key')->toArray();

        $settings = [];
        foreach ($defaults as $k => $v) {
            $dbKey = 'gov_' . $k;
            $settings[$k] = array_key_exists($dbKey, $saved) && $saved[$dbKey] !== null && $saved[$dbKey] !== ''
                ? (string) $saved[$dbKey]
                : $v;
        }

        return [
            'settings'   => $settings,
            'structures' => self::loadCollection('gov_structures', self::defaultStructures()),
            'officers'   => self::loadCollection('gov_officers', self::defaultOfficers()),
            'roles'      => self::loadCollection('gov_roles', self::defaultRoles()),
            'documents'  => self::loadCollection('gov_documents', self::defaultDocuments()),
        ];
    }

    public function index()
    {
        $data = self::getPageData();
        return view('backend.governance_page.index', $data);
    }

    private function imageValidatorRule(): \Closure
    {
        return function (string $attribute, $value, \Closure $fail) {
            if (!$value instanceof \Illuminate\Http\UploadedFile) {
                return;
            }
            $ext = strtolower($value->getClientOriginalExtension());
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
            if (!in_array($ext, $allowed, true)) {
                $fail('Unsupported image format. Allowed: JPG, JPEG, PNG, WEBP, GIF, SVG.');
                return;
            }
            $mime = strtolower((string) $value->getMimeType());
            if ($ext === 'svg') {
                $svgMimes = ['image/svg+xml', 'image/svg', 'text/xml', 'application/xml', 'text/plain', 'text/html'];
                $content = @file_get_contents($value->getRealPath());
                if (!in_array($mime, $svgMimes, true) || $content === false || stripos($content, '<svg') === false) {
                    $fail('Invalid SVG image file.');
                    return;
                }
                if (preg_match('/<\s*script\b/i', $content)) {
                    $fail('SVG files containing scripts are not allowed.');
                    return;
                }
            } else {
                $rasterMimes = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($mime, $rasterMimes, true)) {
                    $fail('Invalid image file.');
                    return;
                }
            }
        };
    }

    private function storeUploadedImage(\Illuminate\Http\UploadedFile $file, string $subDir): string
    {
        $dir = 'governance/' . trim($subDir, '/');
        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'svg') {
            $path = $file->storeAs($dir, Str::random(32) . '.svg', 'public');
        } else {
            $path = $file->store($dir, 'public');
        }
        return 'storage/' . $path;
    }

    public function updateSettings(Request $request)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }

        $validated = $request->validate([
            'meta_title'         => 'nullable|string|max:200',
            'meta_description'   => 'nullable|string|max:500',
            'hero_title'         => 'required|string|max:200',
            'hero_subtitle'      => 'required|string|max:1000',
            'breadcrumb_badge'   => 'nullable|string|max:120',
            'btn1_text'          => 'nullable|string|max:80',
            'btn1_url'           => 'nullable|string|max:200',
            'btn2_text'          => 'nullable|string|max:80',
            'btn2_url'           => 'nullable|string|max:200',
            'btn3_text'          => 'nullable|string|max:80',
            'btn3_url'           => 'nullable|string|max:200',
            'structure_badge'    => 'nullable|string|max:120',
            'structure_heading'  => 'nullable|string|max:200',
            'structure_subtitle' => 'nullable|string|max:500',
            'board_pill'         => 'nullable|string|max:120',
            'board_heading'      => 'nullable|string|max:200',
            'board_subtitle'     => 'nullable|string|max:500',
            'roles_badge'        => 'nullable|string|max:120',
            'roles_heading'      => 'nullable|string|max:200',
            'roles_subtitle'     => 'nullable|string|max:500',
            'docs_badge'         => 'nullable|string|max:120',
            'docs_heading'       => 'nullable|string|max:200',
            'docs_subtitle'      => 'nullable|string|max:500',
            'hero_image_file'    => ['nullable', 'file', 'max:6144', $this->imageValidatorRule()],
        ]);

        if ($request->hasFile('hero_image_file')) {
            $oldHero = Setting::get('gov_hero_image', '');
            if (is_string($oldHero) && str_starts_with($oldHero, 'storage/')) {
                Storage::disk('public')->delete(substr($oldHero, 8));
            }
            $newHero = $this->storeUploadedImage($request->file('hero_image_file'), 'hero');
            Setting::updateOrCreate(
                ['key' => 'gov_hero_image'],
                ['group' => 'governance', 'type' => 'text', 'label' => 'Governance Hero Image', 'value' => $newHero]
            );
        }

        unset($validated['hero_image_file']);
        foreach ($validated as $k => $val) {
            Setting::updateOrCreate(
                ['key' => 'gov_' . $k],
                [
                    'group' => 'governance',
                    'type'  => 'text',
                    'label' => 'Governance ' . ucwords(str_replace('_', ' ', $k)),
                    'value' => trim((string) ($val ?? '')),
                ]
            );
        }

        Setting::clearCache();

        return redirect()->route('admin.governance-page.index', ['tab' => 'tab-settings'])
            ->with('ok', 'Governance page hero & section headings saved successfully.');
    }

    private function sectionConfig(string $section): array
    {
        return match ($section) {
            'structures' => ['key' => 'gov_structures', 'defaults' => self::defaultStructures(), 'tab' => 'tab-structure', 'prefix' => 'str_'],
            'officers'   => ['key' => 'gov_officers',   'defaults' => self::defaultOfficers(),   'tab' => 'tab-officers',  'prefix' => 'off_'],
            'roles'      => ['key' => 'gov_roles',      'defaults' => self::defaultRoles(),      'tab' => 'tab-roles',     'prefix' => 'rol_'],
            'documents'  => ['key' => 'gov_documents',  'defaults' => self::defaultDocuments(),  'tab' => 'tab-documents', 'prefix' => 'doc_'],
            default      => abort(404),
        };
    }

    private function persistCollection(string $key, array $items): void
    {
        usort($items, fn ($a, $b) => ((int) ($a['sort_order'] ?? 0)) <=> ((int) ($b['sort_order'] ?? 0)));
        Setting::updateOrCreate(
            ['key' => $key],
            [
                'group' => 'governance',
                'type'  => 'textarea',
                'label' => ucwords(str_replace('_', ' ', $key)),
                'value' => json_encode(array_values($items), JSON_UNESCAPED_UNICODE),
            ]
        );
        Setting::clearCache();
    }

    public function saveItem(Request $request, string $section)
    {
        $cfg = $this->sectionConfig($section);
        $itemId = trim((string) $request->input('item_id', ''));
        $isEdit = $itemId !== '';

        if ($isEdit && !auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }
        if (!$isEdit && !auth()->user()->canCreate('cms')) {
            abort(403, 'Permission Denied.');
        }

        $items = self::loadCollection($cfg['key'], $cfg['defaults']);
        $existingIdx = null;
        $existingItem = null;
        if ($isEdit) {
            foreach ($items as $idx => $it) {
                if (($it['id'] ?? '') === $itemId) {
                    $existingIdx = $idx;
                    $existingItem = $it;
                    break;
                }
            }
            if ($existingIdx === null) {
                return redirect()->route('admin.governance-page.index', ['tab' => $cfg['tab']])
                    ->withErrors(['item' => 'Record not found.']);
            }
        }

        $nextOrder = count($items) + 1;

        if ($section === 'structures') {
            $d = $request->validate([
                'title'       => 'required|string|max:160',
                'meta'        => 'nullable|string|max:120',
                'description' => 'required|string|max:1200',
                'icon_style'  => 'required|in:blue,mint',
                'icon_type'   => 'required|in:assembly,board,executive',
                'sort_order'  => 'nullable|integer|min:0',
            ]);
            $record = [
                'id'          => $isEdit ? $itemId : $cfg['prefix'] . Str::random(8),
                'title'       => trim($d['title']),
                'meta'        => trim((string) ($d['meta'] ?? '')),
                'description' => trim($d['description']),
                'icon_style'  => $d['icon_style'],
                'icon_type'   => $d['icon_type'],
                'sort_order'  => (int) ($d['sort_order'] ?? ($existingItem['sort_order'] ?? $nextOrder)),
                'is_active'   => $request->boolean('is_active', true),
            ];
        } elseif ($section === 'officers') {
            $d = $request->validate([
                'name'        => 'required|string|max:160',
                'role'        => 'required|string|max:160',
                'section'     => 'nullable|string|max:100',
                'institution' => 'nullable|string|max:220',
                'bio'         => 'nullable|string|max:1500',
                'tag_color'   => 'nullable|string|max:30',
                'contact_url' => 'nullable|string|max:255',
                'sort_order'  => 'nullable|integer|min:0',
                'photo_file'  => ['nullable', 'file', 'max:6144', $this->imageValidatorRule()],
            ]);
            $imagePath = $existingItem['image'] ?? 'images/president.svg';
            if ($request->hasFile('photo_file')) {
                if (str_starts_with($imagePath, 'storage/')) {
                    Storage::disk('public')->delete(substr($imagePath, 8));
                }
                $imagePath = $this->storeUploadedImage($request->file('photo_file'), 'officers');
            }
            $record = [
                'id'          => $isEdit ? $itemId : $cfg['prefix'] . Str::random(8),
                'name'        => trim($d['name']),
                'role'        => trim($d['role']),
                'section'     => trim((string) ($d['section'] ?: 'Executive Officers')),
                'institution' => trim((string) ($d['institution'] ?? '')),
                'bio'         => trim((string) ($d['bio'] ?? '')),
                'image'       => $imagePath,
                'tag_color'   => trim((string) ($d['tag_color'] ?: '#0c4c81')),
                'contact_url' => trim((string) ($d['contact_url'] ?: '/about/secretariat')),
                'sort_order'  => (int) ($d['sort_order'] ?? ($existingItem['sort_order'] ?? $nextOrder)),
                'is_active'   => $request->boolean('is_active', true),
            ];
        } elseif ($section === 'roles') {
            $d = $request->validate([
                'title'      => 'required|string|max:180',
                'icon_style' => 'required|in:blue,mint',
                'icon_type'  => 'required|in:assembly,board,executive',
                'bullets'    => 'required|string|max:3000',
                'sort_order' => 'nullable|integer|min:0',
            ]);
            $bullets = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $d['bullets']))));
            $record = [
                'id'         => $isEdit ? $itemId : $cfg['prefix'] . Str::random(8),
                'title'      => trim($d['title']),
                'icon_style' => $d['icon_style'],
                'icon_type'  => $d['icon_type'],
                'items'      => $bullets,
                'sort_order' => (int) ($d['sort_order'] ?? ($existingItem['sort_order'] ?? $nextOrder)),
                'is_active'  => $request->boolean('is_active', true),
            ];
        } else {
            // documents
            $d = $request->validate([
                'title'      => 'required|string|max:200',
                'meta'       => 'nullable|string|max:160',
                'url'        => 'nullable|string|max:255',
                'sort_order' => 'nullable|integer|min:0',
                'doc_file'   => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:20480',
            ]);
            $filePath = $existingItem['file_path'] ?? '';
            if ($request->boolean('remove_file') && $filePath !== '') {
                if (str_starts_with($filePath, 'storage/')) {
                    Storage::disk('public')->delete(substr($filePath, 8));
                }
                $filePath = '';
            }
            if ($request->hasFile('doc_file')) {
                if (str_starts_with($filePath, 'storage/')) {
                    Storage::disk('public')->delete(substr($filePath, 8));
                }
                $stored = $request->file('doc_file')->store('governance/docs', 'public');
                $filePath = 'storage/' . $stored;
            }
            $record = [
                'id'         => $isEdit ? $itemId : $cfg['prefix'] . Str::random(8),
                'title'      => trim($d['title']),
                'meta'       => trim((string) ($d['meta'] ?? '')),
                'file_path'  => $filePath,
                'url'        => trim((string) ($d['url'] ?: '/resources')),
                'sort_order' => (int) ($d['sort_order'] ?? ($existingItem['sort_order'] ?? $nextOrder)),
                'is_active'  => $request->boolean('is_active', true),
            ];
        }

        if ($isEdit) {
            $items[$existingIdx] = $record;
        } else {
            $items[] = $record;
        }

        $this->persistCollection($cfg['key'], $items);

        return redirect()->route('admin.governance-page.index', ['tab' => $cfg['tab']])
            ->with('ok', $isEdit ? 'Governance record updated successfully.' : 'Governance record added successfully.');
    }

    public function toggleItem(string $section, string $id)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }
        $cfg = $this->sectionConfig($section);
        $items = self::loadCollection($cfg['key'], $cfg['defaults']);
        foreach ($items as &$it) {
            if (($it['id'] ?? '') === $id) {
                $it['is_active'] = !((bool) ($it['is_active'] ?? true));
                break;
            }
        }
        unset($it);
        $this->persistCollection($cfg['key'], $items);

        return redirect()->route('admin.governance-page.index', ['tab' => $cfg['tab']])
            ->with('ok', 'Visibility status updated.');
    }

    public function deleteItem(string $section, string $id)
    {
        if (!auth()->user()->canDelete('cms')) {
            abort(403, 'Permission Denied.');
        }
        $cfg = $this->sectionConfig($section);
        $items = self::loadCollection($cfg['key'], $cfg['defaults']);
        $remaining = [];
        foreach ($items as $it) {
            if (($it['id'] ?? '') === $id) {
                foreach (['image', 'file_path'] as $fileKey) {
                    $fp = (string) ($it[$fileKey] ?? '');
                    if (str_starts_with($fp, 'storage/')) {
                        Storage::disk('public')->delete(substr($fp, 8));
                    }
                }
                continue;
            }
            $remaining[] = $it;
        }
        $this->persistCollection($cfg['key'], $remaining);

        return redirect()->route('admin.governance-page.index', ['tab' => $cfg['tab']])
            ->with('ok', 'Record deleted successfully.');
    }
}
