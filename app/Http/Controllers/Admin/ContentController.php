<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\PodcastCategory;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContentController extends Controller
{
    public static function sigSettingsDefaults(): array
    {
        return [
            'sig_show_developing'  => '1',
            'sig_hub_heading'      => 'Special Interest Groups',
            'sig_hub_intro_1'      => 'IASSW’s Special Interest Groups (SIGs) provide opportunities for people with shared thematic interests to connect, exchange knowledge and collaborate across regions and contexts.',
            'sig_hub_intro_2'      => 'This section provides information about each SIG’s purpose, membership and leadership, together with details on how to participate and contact its Convenor or Co-Convenors.',
            'sig_about_heading'    => 'Purpose, Scope & Guiding Principles',
            'sig_about_body'       => '<p>IASSW Special Interest Groups (SIGs) are member-driven, thematic platforms that bring together social work educators, researchers, practitioners, students and others with shared interests to promote dialogue, innovation, knowledge exchange and collaborative learning. They strengthen global–local engagement and enhance IASSW’s responsiveness to United Nations, global social work and social development agendas.</p>'
                . '<p>SIGs focus on priority and emerging areas relevant to social work education, research, policy and practice. They foster international networks and collaboration across diverse regional and contextual perspectives and create opportunities to contribute to IASSW events, publications and policy-relevant discussions.</p>'
                . '<p>Guided by IASSW’s vision, mission and core values, SIGs are committed to social justice and human rights, inclusion and diversity, sustainability, and respectful dialogue and collaboration. Each SIG is led by a Convenor or Co-Convenors who are IASSW members. Participation is voluntary and open to IASSW members and others with relevant interests and expertise.</p>',
            'sig_about_list_intro' => 'The following SIGs are currently being established, and invitations to participate have been issued:',
        ];
    }

    public static function getSigSettings(): array
    {
        $defaults = self::sigSettingsDefaults();
        $out = [];
        foreach ($defaults as $k => $def) {
            $val = Setting::get($k);
            $out[$k] = ($val !== null && $val !== '') ? $val : $def;
        }
        return $out;
    }

    public function saveSigSettings(Request $request)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied: You do not have permission to edit SIG settings.');
        }

        $request->validate([
            'sig_hub_heading'      => 'required|string|max:200',
            'sig_hub_intro_1'      => 'required|string|max:2000',
            'sig_hub_intro_2'      => 'nullable|string|max:2000',
            'sig_about_heading'    => 'required|string|max:200',
            'sig_about_body'       => 'required|string|max:15000',
            'sig_about_list_intro' => 'nullable|string|max:1000',
        ]);

        $pairs = [
            'sig_show_developing'  => $request->boolean('sig_show_developing') ? '1' : '0',
            'sig_hub_heading'      => trim((string) $request->input('sig_hub_heading')),
            'sig_hub_intro_1'      => trim((string) $request->input('sig_hub_intro_1')),
            'sig_hub_intro_2'      => trim((string) $request->input('sig_hub_intro_2', '')),
            'sig_about_heading'    => trim((string) $request->input('sig_about_heading')),
            'sig_about_body'       => (string) $request->input('sig_about_body'),
            'sig_about_list_intro' => trim((string) $request->input('sig_about_list_intro', '')),
        ];

        foreach ($pairs as $key => $val) {
            Setting::set($key, $val, 'sigs');
        }

        return redirect()->route('admin.content.index', 'sig')->with('ok', 'SIG page overview & visibility settings saved successfully.');
    }

    public static function whyJoinSettingsDefaults(): array
    {
        return [
            'why_join_hero_title'        => 'Why Join IASSW?',
            'why_join_hero_desc'         => 'IASSW membership connects schools of social work and educators to a global community shaping the future of social work education, research and practice and contributing to a more just and equitable world.',
            'why_join_hero_btn1_label'   => 'About IASSW',
            'why_join_hero_btn1_url'     => '/about',
            'why_join_hero_btn2_label'   => 'Explore Member Benefits',
            'why_join_hero_btn2_url'     => '#benefits',
            'why_join_sec_title'         => 'Opportunities & Benefits of IASSW Membership',
            'why_join_sec_subtitle'      => 'IASSW membership connects schools of social work and educators to a global community shaping the future of social work education, research and practice and contributing to a more just and equitable world. Through its partnerships and global platforms, IASSW offers its members a range of opportunities and benefits:',
            'why_join_closing_text'      => 'Membership is more than affiliation — it is an opportunity to connect across borders, contribute locally and help shape the future of social work education. Join IASSW and become part of a global community creating opportunities for schools, educators and students.',
            'why_join_closing_btn_label' => 'Join IASSW Today',
            'why_join_closing_btn_url'   => '/members/join',
            'why_join_term_title'        => 'Membership Term & Calendar Year Cycle',
            'why_join_term_desc'         => 'Membership runs on a calendar year (January–December) for all categories except Individual Life Membership. Ensure timely renewal to maintain unbroken access to journals and voting rights.',
            'why_join_term_btn_label'    => 'Join or Renew Now',
            'why_join_term_btn_url'      => '/members/join',
            'why_join_support_badge'     => 'Secretariat Support',
            'why_join_support_title'     => 'Have Questions About Membership?',
            'why_join_support_desc'      => 'Our secretariat team is ready to assist with school membership tiers, bulk payments, or multi-year renewals. Get in touch with our Secretary directly:',
            'why_join_officer_name'      => 'Dr. Janestic Mwende-Twikirize',
            'why_join_officer_role'      => 'IASSW Secretary',
            'why_join_officer_email'     => 'secretary25@iassw-aiets.org',
            'why_join_action1_label'     => 'View Membership Categories & Tiers',
            'why_join_action1_url'       => '/members/categories',
            'why_join_action2_label'     => 'Bulk & Multi-Year Payments',
            'why_join_action2_url'       => '/members/join',
        ];
    }

    public static function getWhyJoinSettings(): array
    {
        $defaults = self::whyJoinSettingsDefaults();
        $out = [];
        foreach ($defaults as $k => $def) {
            $val = Setting::get($k);
            $out[$k] = ($val !== null && $val !== '') ? $val : $def;
        }
        return $out;
    }

    public function saveWhyJoinSettings(Request $request)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied: You do not have permission to edit Why Join page settings.');
        }

        $rules = [];
        foreach (array_keys(self::whyJoinSettingsDefaults()) as $key) {
            $rules[$key] = str_ends_with($key, '_email') ? 'nullable|email|max:200' : 'nullable|string|max:5000';
        }
        $validated = $request->validate($rules);

        foreach ($validated as $key => $val) {
            Setting::set($key, trim((string) ($val ?? '')), 'why_join');
        }

        return redirect()->route('admin.content.index', 'benefit')->with('ok', 'Why Join IASSW page settings saved successfully.');
    }

    private function normalizeSigData(array $data, ?int $ignoreId = null): array
    {
        $title = trim((string) ($data['title'] ?? ''));
        if (empty($data['full_title']) && $title !== '') {
            $data['full_title'] = 'IASSW Special Interest Group on ' . $title;
        }
        $slug = Str::slug((string) ($data['slug'] ?? $title));
        if ($slug === '') {
            $slug = 'sig-' . time();
        }
        $baseSlug = $slug;
        $counter = 2;
        while (
            Content::where('type', 'sig')
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->where('data', 'like', '%"slug":"' . $slug . '"%')
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $data['slug'] = $slug;
        if (empty($data['status'])) {
            $data['status'] = 'Active';
        }
        return $data;
    }

    private function cfg(string $type, ?string $currentTopic = null): array
    {
        abort_unless(config()->has("cms.$type"), 404);

        $cfg = config("cms.$type");

        if ($type === 'episode' && isset($cfg['fields']['topic'])) {
            $cfg['fields']['topic'] = [
                'Topic / Category',
                'select',
                PodcastCategory::activeNames($currentTopic),
            ];
        }

        return $cfg;
    }

    public function index(Request $request, string $type)
    {
        $cfg = $this->cfg($type);
        $q = Content::where('type', $type);
        if ($s = $request->query('q')) {
            $q->where('data', 'like', '%' . $s . '%');
        }
        $items = $q->orderBy('sort')->orderByDesc('published_at')->orderBy('id')->paginate(25)->withQueryString();
        $sigSettings = $type === 'sig' ? self::getSigSettings() : [];
        $whyJoinSettings = $type === 'benefit' ? self::getWhyJoinSettings() : [];

        return view('backend.cms.index', compact('type', 'cfg', 'items', 'sigSettings', 'whyJoinSettings'));
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for all CMS Content modules.
     */
    public function datatable(Request $request, string $type)
    {
        $cfg = $this->cfg($type);
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $totalRecords = Content::where('type', $type)->count();
        $query = Content::where('type', $type);

        $reqSearch = $request->input('search', '');
        $search = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        if ($search !== '') {
            $query->where(function ($w) use ($search) {
                $w->where('data', 'like', '%' . $search . '%');
                if (is_numeric($search)) {
                    $w->orWhere('id', (int) $search);
                }
            });
        }

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 0);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $cols = collect($cfg['fields'])->filter(fn($d) => in_array($d[1], ['text', 'select', 'date_text']))->take(3);

        if ($type === 'episode') {
            $orderableCols = [0 => 'id', 6 => 'sort', 7 => 'published'];
        } elseif ($type === 'sig') {
            $orderableCols = [0 => 'id', 3 => 'sort', 4 => 'published'];
        } elseif ($type === 'region') {
            $orderableCols = [0 => 'id', 4 => 'sort', 5 => 'published'];
        } else {
            $colCount = $cols->count();
            $orderableCols = [
                0 => 'id',
                $colCount + 1 => 'sort',
                $colCount + 2 => 'published',
            ];
        }

        if (isset($orderableCols[$orderColIdx])) {
            $query->orderBy($orderableCols[$orderColIdx], $orderDir);
        } else {
            $query->orderBy('sort')->orderByDesc('published_at')->orderBy('id');
        }

        $rows = $query->skip($start)->take($length)->get();
        $csrf = csrf_token();

        $data = $rows->map(function ($it) use ($type, $cols, $csrf) {
            $statusHtml = $it->published
                ? '<span class="badge-status-published"><i class="fa fa-circle-check"></i> Published</span>'
                : '<span class="badge-status-hidden"><i class="fa fa-eye-slash"></i> Hidden</span>';

            $confirmText = $type === 'episode' ? 'Delete this episode permanently?' : 'Delete this item permanently?';
            $actionsHtml = '<div class="text-nowrap">'
                . '<a href="' . e(route('admin.content.edit', [$type, $it->id])) . '" class="btn btn-sm btn-outline-primary me-1" style="padding: 4px 10px; font-size: 12.5px;"><i class="fa fa-pen-to-square me-1"></i>Edit</a>'
                . '<form class="d-inline" method="POST" action="' . e(route('admin.content.destroy', [$type, $it->id])) . '" data-confirm="' . $confirmText . '">'
                . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                . '<input type="hidden" name="_method" value="DELETE">'
                . '<button class="btn btn-sm btn-outline-danger" style="padding: 4px 10px; font-size: 12.5px;" title="Delete"><i class="fa fa-trash-can"></i></button>'
                . '</form></div>';

            if ($type === 'episode') {
                $epData = $it->data ?? [];
                $mediaType = $epData['media_type'] ?? 'Audio';
                $access = $epData['access_level'] ?? 'Free (Public)';
                $isPaid = str_contains(strtolower($access), 'member');
                $img = !empty($epData['image']) ? Content::img($epData['image']) : null;

                $thumbHtml = $img
                    ? '<img src="' . e($img) . '" alt="" style="width:44px;height:44px;border-radius:6px;object-fit:cover;border:1px solid #e2e8f0;">'
                    : '<div class="d-flex align-items-center justify-content-center bg-light text-primary rounded" style="width:44px;height:44px;font-size:18px;border:1px solid #e2e8f0;"><i class="fa fa-microphone-alt"></i></div>';

                $metaParts = [];
                if (!empty($epData['host'])) $metaParts[] = '<span><i class="fa fa-user-tie me-1"></i>' . e($epData['host']) . '</span>';
                if (!empty($epData['date'])) $metaParts[] = '<span>&bull; ' . e($epData['date']) . '</span>';
                if (!empty($epData['duration'])) $metaParts[] = '<span class="badge bg-secondary-subtle text-secondary px-1.5"><i class="fa fa-clock me-1"></i>' . e($epData['duration']) . '</span>';

                $detailsHtml = '<div class="d-flex align-items-center gap-2">' . $thumbHtml
                    . '<div><div class="fw-bold text-dark" style="font-size:14px;">' . e($epData['title'] ?? 'Untitled Episode') . '</div>'
                    . '<div class="small text-muted d-flex align-items-center gap-2">' . implode(' ', $metaParts) . '</div></div></div>';

                if (strcasecmp($mediaType, 'youtube') === 0) {
                    $mediaBadge = '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="fab fa-youtube me-1"></i>YouTube</span>';
                } elseif (strcasecmp($mediaType, 'spotify') === 0) {
                    $mediaBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fab fa-spotify me-1"></i>Spotify</span>';
                } elseif (strcasecmp($mediaType, 'video') === 0) {
                    $mediaBadge = '<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1"><i class="fa fa-video me-1"></i>Video</span>';
                } else {
                    $mediaBadge = '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"><i class="fa fa-headphones me-1"></i>Audio</span>';
                }
                if (!empty($epData['media_url'])) {
                    $mediaBadge .= ' <a href="' . e($epData['media_url']) . '" target="_blank" class="small text-muted ms-1" title="Open Link"><i class="fa fa-arrow-up-right-from-square"></i></a>';
                }

                return [
                    'id' => '<span class="text-muted fw-semibold">#' . $it->id . '</span>',
                    'details' => $detailsHtml,
                    'topic' => '<span class="badge bg-light text-primary border px-2 py-1">' . e($epData['topic'] ?? 'General') . '</span>',
                    'media' => $mediaBadge,
                    'access' => $isPaid
                        ? '<span class="badge bg-warning-subtle text-dark border border-warning px-2 py-1"><i class="fa fa-lock text-warning me-1"></i>Members Only</span>'
                        : '<span class="badge bg-success-subtle text-success border border-success px-2 py-1"><i class="fa fa-globe me-1"></i>Free (Public)</span>',
                    'featured' => !empty($epData['featured'])
                        ? '<span class="badge bg-warning text-dark px-2 py-1"><i class="fa fa-star me-1"></i>Featured</span>'
                        : '<span class="text-muted">—</span>',
                    'sort' => '<span class="badge bg-light text-dark border px-2 py-1">' . $it->sort . '</span>',
                    'status' => $statusHtml,
                    'actions' => $actionsHtml,
                ];
            }

            if ($type === 'sig') {
                $sd = $it->data ?? [];
                $sigTitle = trim((string) ($sd['title'] ?? 'Untitled SIG'));
                $sigSlug = trim((string) ($sd['slug'] ?? Str::slug($sigTitle)));
                $sigUrl = url('/sigs/' . $sigSlug);
                $launchStatus = (string) ($sd['status'] ?? 'Active');
                $isActiveSig = str_contains(strtolower($launchStatus), 'active') || str_contains(strtolower($launchStatus), 'final');

                $launchBadge = $isActiveSig
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa fa-check-circle me-1"></i>Active (Finalised)</span>'
                    : '<span class="badge bg-secondary-subtle text-secondary border px-2 py-1"><i class="fa fa-clock me-1"></i>In Development</span>';
                if (!empty($sd['pending_note']) && $isActiveSig) {
                    $launchBadge .= '<div class="small text-warning-emphasis mt-1"><i class="fa fa-exclamation-circle me-1"></i>' . e(Str::limit((string) $sd['pending_note'], 48)) . '</div>';
                }

                $sigDetails = '<div class="fw-bold text-dark" style="font-size:14px;">' . e($sigTitle) . '</div>'
                    . '<div class="small text-muted font-monospace">/sigs/' . e($sigSlug) . '</div>';

                $sigActions = '<div class="text-nowrap">'
                    . '<a href="' . e($sigUrl) . '" target="_blank" class="btn btn-sm btn-outline-secondary me-1" style="padding: 4px 9px; font-size: 12.5px;" title="View Live SIG Page"><i class="fa fa-arrow-up-right-from-square"></i></a>'
                    . '<a href="' . e(route('admin.content.edit', [$type, $it->id])) . '" class="btn btn-sm btn-outline-primary me-1" style="padding: 4px 10px; font-size: 12.5px;"><i class="fa fa-pen-to-square me-1"></i>Edit</a>'
                    . '<form class="d-inline" method="POST" action="' . e(route('admin.content.destroy', [$type, $it->id])) . '" data-confirm="Delete this SIG permanently?">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<input type="hidden" name="_method" value="DELETE">'
                    . '<button class="btn btn-sm btn-outline-danger" style="padding: 4px 10px; font-size: 12.5px;" title="Delete"><i class="fa fa-trash-can"></i></button>'
                    . '</form></div>';

                return [
                    'id' => '<span class="text-muted fw-semibold">#' . $it->id . '</span>',
                    'details' => $sigDetails,
                    'launch' => $launchBadge,
                    'sort' => '<span class="badge bg-light text-dark border px-2 py-1">' . $it->sort . '</span>',
                    'status' => $statusHtml,
                    'actions' => $sigActions,
                ];
            }

            if ($type === 'region') {
                $rd = $it->data ?? [];
                $logoUrl = !empty($rd['logo']) ? Content::img($rd['logo']) : null;
                $presPhoto = !empty($rd['president_photo']) ? Content::img($rd['president_photo']) : null;
                $presName = trim((string) ($rd['president_name'] ?? ''));
                $presAffil = trim((string) ($rd['president_affiliation'] ?? ''));
                $regionTitle = trim((string) ($rd['title'] ?? 'Untitled Region'));
                $regionSub = trim((string) ($rd['subtitle'] ?? ''));
                $pageUrl = !empty($rd['page_url']) ? url($rd['page_url']) : null;
                $websiteUrl = trim((string) ($rd['website_url'] ?? ''));

                $logoHtml = $logoUrl
                    ? '<img src="' . e($logoUrl) . '" alt="" style="width:52px;height:40px;object-fit:contain;background:#fff;border:1px solid #e2e8f0;border-radius:6px;padding:2px;flex-shrink:0;">'
                    : '<div class="d-flex align-items-center justify-content-center bg-light text-primary rounded border" style="width:52px;height:40px;flex-shrink:0;"><i class="fa fa-globe"></i></div>';

                $regionHtml = '<div class="d-flex align-items-center gap-2">' . $logoHtml
                    . '<div><div class="fw-bold text-dark" style="font-size:14px;">' . e($regionTitle) . '</div>'
                    . '<div class="small text-muted">' . e(Str::limit($regionSub, 55)) . '</div></div></div>';

                if ($presName !== '' || $presPhoto) {
                    $pImg = $presPhoto
                        ? '<img src="' . e($presPhoto) . '" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover;object-position:top center;border:1px solid #cbd5e1;flex-shrink:0;">'
                        : '<div class="d-flex align-items-center justify-content-center bg-primary-subtle text-primary fw-bold rounded-circle" style="width:36px;height:36px;flex-shrink:0;">' . e(strtoupper(substr($presName ?: 'P', 0, 1))) . '</div>';
                    $presHtml = '<div class="d-flex align-items-center gap-2">' . $pImg
                        . '<div><div class="fw-semibold text-dark small">' . e($presName ?: '—') . '</div>'
                        . '<div class="text-muted" style="font-size:11.5px;">' . e(Str::limit($presAffil, 45)) . '</div></div></div>';
                } else {
                    $presHtml = '<span class="text-muted small">Not set</span>';
                }

                $webHtml = $websiteUrl !== ''
                    ? '<a href="' . e($websiteUrl) . '" target="_blank" rel="noopener noreferrer" class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none px-2 py-1"><i class="fa fa-arrow-up-right-from-square me-1"></i>Website</a>'
                    : '<span class="text-muted small">—</span>';

                $regActions = '<div class="text-nowrap">'
                    . ($pageUrl ? '<a href="' . e($pageUrl) . '" target="_blank" class="btn btn-sm btn-outline-secondary me-1" style="padding: 4px 9px; font-size: 12.5px;" title="View Region Page"><i class="fa fa-arrow-up-right-from-square"></i></a>' : '')
                    . '<a href="' . e(route('admin.content.edit', [$type, $it->id])) . '" class="btn btn-sm btn-outline-primary me-1" style="padding: 4px 10px; font-size: 12.5px;"><i class="fa fa-pen-to-square me-1"></i>Edit</a>'
                    . '<form class="d-inline" method="POST" action="' . e(route('admin.content.destroy', [$type, $it->id])) . '" data-confirm="Delete this region permanently?">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<input type="hidden" name="_method" value="DELETE">'
                    . '<button class="btn btn-sm btn-outline-danger" style="padding: 4px 10px; font-size: 12.5px;" title="Delete"><i class="fa fa-trash-can"></i></button>'
                    . '</form></div>';

                return [
                    'id' => '<span class="text-muted fw-semibold">#' . $it->id . '</span>',
                    'region' => $regionHtml,
                    'president' => $presHtml,
                    'website' => $webHtml,
                    'sort' => '<span class="badge bg-light text-dark border px-2 py-1">' . $it->sort . '</span>',
                    'status' => $statusHtml,
                    'actions' => $regActions,
                ];
            }

            $row = ['id' => '<span class="text-muted fw-semibold">#' . $it->id . '</span>'];
            $idx = 0;
            foreach ($cols as $name => $d) {
                $rawVal = (string) ($it->data[$name] ?? '—');
                $cleanVal = trim(html_entity_decode(strip_tags($rawVal), ENT_QUOTES, 'UTF-8'));
                $row['col_' . $idx] = '<span class="fw-medium text-dark">' . e(Str::limit($cleanVal !== '' ? $cleanVal : '—', 60)) . '</span>';
                $idx++;
            }
            $row['sort'] = '<span class="badge bg-light text-dark border px-2 py-1">' . $it->sort . '</span>';
            $row['status'] = $statusHtml;
            $row['actions'] = $actionsHtml;

            return $row;
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    public function create(string $type)
    {
        if (!auth()->user()->canCreate('cms')) {
            abort(403, 'Permission Denied: You do not have permission to create content.');
        }

        return view('backend.cms.form', ['type' => $type, 'cfg' => $this->cfg($type), 'item' => new Content(['sort' => 0, 'published' => true, 'data' => []])]);
    }

    public function store(Request $request, string $type)
    {
        if (!auth()->user()->canCreate('cms')) {
            abort(403, 'Permission Denied: You do not have permission to create content.');
        }

        $cfg = $this->cfg($type);
        $request->validate($this->rules($cfg));
        $collected = $this->collect($request, $cfg);
        if ($type === 'sig') {
            $collected = $this->normalizeSigData($collected);
        }
        Content::create([
            'type' => $type,
            'data' => $collected,
            'sort' => (int) $request->input('sort', 0),
            'published' => $request->boolean('published'),
            'published_at' => now(),
        ]);

        return redirect()->route('admin.content.index', $type)->with('ok', 'Saved.');
    }

    public function edit(string $type, $content)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied: You do not have permission to create or edit content.');
        }

        $item = is_numeric($content) ? Content::where('type', $type)->where('id', $content)->first() : null;
        if (!$item) {
            abort_if($type === 'research_project', 404);
            // Find mock item to populate edit form seamlessly for client preview
            $mockItems = \App\Services\AdminMockDataService::getMockCmsItems($type)->items();
            $target = collect($mockItems)->firstWhere('id', (int)$content) ?? ($mockItems[0] ?? null);
            $item = new Content([
                'id' => (int)$content,
                'type' => $type,
                'sort' => $target ? $target->sort : 1,
                'published' => true,
                'data' => $target ? $target->data : []
            ]);
            $item->id = (int)$content;
        }

        $currentTopic = $type === 'episode' ? ($item->data['topic'] ?? null) : null;
        $cfg = $this->cfg($type, $currentTopic);

        return view('backend.cms.form', ['type' => $type, 'cfg' => $cfg, 'item' => $item]);
    }

    public function update(Request $request, string $type, $content)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied: You do not have permission to edit content.');
        }

        $cfg = $this->cfg($type);
        $request->validate($this->rules($cfg));
        $item = is_numeric($content) ? Content::where('type', $type)->where('id', $content)->first() : null;
        abort_if($type === 'research_project' && !$item, 404);
        if ($item) {
            $collected = $this->collect($request, $cfg, $item->data ?? []);
            if ($type === 'sig') {
                $collected = $this->normalizeSigData($collected, $item->id);
            }
            $item->update([
                'data' => $collected,
                'sort' => (int) $request->input('sort', 0),
                'published' => $request->boolean('published'),
            ]);
        }

        return redirect()->route('admin.content.index', $type)->with('ok', 'Updated.');
    }

    public function destroy(string $type, $content)
    {
        if (!auth()->user()->canDelete('cms')) {
            abort(403, 'Permission Denied: You do not have permission to delete content.');
        }

        $item = is_numeric($content) ? Content::where('type', $type)->where('id', $content)->first() : null;
        if ($item) {
            $item->delete();
        }

        return back()->with('ok', 'Deleted.');
    }

    private function rules(array $cfg): array
    {
        $rules = ['sort' => 'nullable|integer|min:0'];
        $first = true;
        foreach ($cfg['fields'] as $name => $def) {
            if ($def[1] === 'image') {
                $rules[$name] = [
                    'nullable',
                    'file',
                    'max:4096',
                    function (string $attribute, $value, \Closure $fail) {
                        if (!$value instanceof \Illuminate\Http\UploadedFile) {
                            return;
                        }
                        $ext = strtolower($value->getClientOriginalExtension());
                        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
                        if (!in_array($ext, $allowedExts, true)) {
                            $fail('Unsupported image format. Allowed formats: JPG, JPEG, PNG, WEBP, GIF, SVG.');
                            return;
                        }

                        $mime = strtolower((string) $value->getMimeType());
                        if ($ext === 'svg') {
                            $svgMimes = ['image/svg+xml', 'image/svg', 'text/xml', 'application/xml', 'text/plain', 'text/html'];
                            $content = @file_get_contents($value->getRealPath());
                            if (!in_array($mime, $svgMimes, true) || $content === false || stripos($content, '<svg') === false) {
                                $fail('The uploaded file is not a valid SVG image.');
                                return;
                            }
                            if (preg_match('/<\s*script\b/i', $content)) {
                                $fail('SVG files containing embedded scripts are not allowed.');
                                return;
                            }
                        } else {
                            $rasterMimes = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp', 'image/gif'];
                            if (!in_array($mime, $rasterMimes, true)) {
                                $fail('Invalid image file. Allowed formats: JPG, JPEG, PNG, WEBP, GIF, SVG.');
                                return;
                            }
                        }
                    },
                ];
            } elseif ($def[1] === 'file') {
                $rules[$name] = 'nullable|file|max:102400';
            } elseif ($def[1] !== 'hidden' && $def[1] !== 'checkbox') {
                $rules[$name] = ($first ? 'required' : 'nullable') . '|string|max:20000';
                $first = false;
            }
        }

        return array_replace($rules, $cfg['rules'] ?? []);
    }

    private function collect(Request $r, array $cfg, array $data = []): array
    {
        foreach ($cfg['fields'] as $name => $def) {
            $kind = $def[1];
            if ($kind === 'hidden') {
                $data[$name] = $data[$name] ?? 'var(--blue)';
            } elseif ($kind === 'image') {
                if ($r->hasFile($name)) {
                    $file = $r->file($name);
                    $ext = strtolower($file->getClientOriginalExtension());
                    if ($ext === 'svg') {
                        $path = $file->storeAs('uploads', Str::random(40) . '.svg', 'public');
                    } else {
                        $path = $file->store('uploads', 'public');
                    }
                    $data[$name] = 'storage/' . $path;
                } elseif ($r->route('type') === 'research_project' && $r->boolean('remove_image')) {
                    $data[$name] = '';
                } else {
                    $data[$name] = $data[$name] ?? '';
                }
            } elseif ($kind === 'file') {
                if ($r->hasFile($name)) {
                    $path = $r->file($name)->store('documents', 'public');
                    $data[$name] = 'storage/' . $path;
                } else {
                    $data[$name] = $data[$name] ?? '';
                }
            } elseif ($kind === 'checkbox') {
                $data[$name] = $r->boolean($name) ? '1' : '';
            } else {
                $data[$name] = (string) $r->input($name, '');
            }
        }

        return $data;
    }

    /**
     * =========================================================
     * PODCAST CATEGORIES MASTER (CRUD)
     * =========================================================
     */
    public function podcastCategoriesIndex()
    {
        $categories = PodcastCategory::orderBy('sort_order')->orderBy('name')->get();

        $episodes = Content::where('type', 'episode')->get(['id', 'data']);
        $counts = [];
        foreach ($episodes as $ep) {
            $t = strtolower(trim((string) ($ep->data['topic'] ?? '')));
            if ($t !== '') {
                $counts[$t] = ($counts[$t] ?? 0) + 1;
            }
        }

        foreach ($categories as $cat) {
            $cat->episodes_count = (int) ($counts[strtolower($cat->name)] ?? 0);
        }

        return view('backend.cms.podcast_categories', compact('categories'));
    }

    public function storePodcastCategory(Request $request)
    {
        if (!auth()->user()->canCreate('cms')) {
            abort(403, 'Permission Denied.');
        }

        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:podcast_categories,name',
            'description' => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'nullable|boolean',
        ]);

        $name = trim($data['name']);
        $baseSlug = Str::slug($name) ?: 'category';
        $slug = $baseSlug;
        $i = 1;
        while (PodcastCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . (++$i);
        }

        PodcastCategory::create([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $data['description'] ?? null,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.podcast-categories.index')->with('ok', 'Podcast category created successfully.');
    }

    public function updatePodcastCategory(Request $request, $id)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }

        $category = PodcastCategory::findOrFail($id);
        $oldName = $category->name;

        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:podcast_categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'nullable|boolean',
        ]);

        $newName = trim($data['name']);
        $baseSlug = Str::slug($newName) ?: 'category';
        $slug = $baseSlug;
        $i = 1;
        while (PodcastCategory::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $baseSlug . '-' . (++$i);
        }

        $category->update([
            'name'        => $newName,
            'slug'        => $slug,
            'description' => $data['description'] ?? null,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
            'is_active'   => $request->boolean('is_active', true),
        ]);

        // Cascade rename to existing episodes
        if (strcasecmp($oldName, $newName) !== 0 || $oldName !== $newName) {
            $episodes = Content::where('type', 'episode')->get();
            foreach ($episodes as $ep) {
                $epData = $ep->data ?? [];
                if (strcasecmp(trim((string) ($epData['topic'] ?? '')), $oldName) === 0) {
                    $epData['topic'] = $newName;
                    $ep->update(['data' => $epData]);
                }
            }
        }

        return redirect()->route('admin.podcast-categories.index')->with('ok', 'Podcast category updated successfully.');
    }

    public function destroyPodcastCategory($id)
    {
        if (!auth()->user()->canDelete('cms')) {
            abort(403, 'Permission Denied.');
        }

        $category = PodcastCategory::findOrFail($id);

        $inUseCount = 0;
        foreach (Content::where('type', 'episode')->get(['data']) as $ep) {
            if (strcasecmp(trim((string) ($ep->data['topic'] ?? '')), $category->name) === 0) {
                $inUseCount++;
            }
        }

        if ($inUseCount > 0) {
            return redirect()->route('admin.podcast-categories.index')
                ->with('error', "Cannot delete \"{$category->name}\" because {$inUseCount} episode(s) are assigned to it. Please reassign those episodes first.");
        }

        $category->delete();

        return redirect()->route('admin.podcast-categories.index')->with('ok', 'Podcast category deleted.');
    }
}
