<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\WpPost;
use App\Models\WpPostMeta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Core unified sections so the admin can publish everything from one place.
     */
    public static function getSectionOptions(): array
    {
        return [
            'news' => [
                'label' => 'News & Updates',
                'icon' => 'fa-newspaper',
                'badge_class' => 'bg-primary',
                'category_slug' => 'news',
                'cms_type' => 'news',
                'desc' => 'Appears on Home News Feed & /news-events',
            ],
            'announcements' => [
                'label' => 'Announcement',
                'icon' => 'fa-bullhorn',
                'badge_class' => 'bg-info',
                'category_slug' => 'announcements',
                'cms_type' => 'news',
                'desc' => 'Appears on Announcements (/news-events/announcements) & Home',
            ],
            'resource' => [
                'label' => 'Resource / Document (PDF, Video, Toolkit)',
                'icon' => 'fa-folder-open',
                'badge_class' => 'bg-success',
                'category_slug' => 'resources',
                'cms_type' => 'resource',
                'desc' => 'Appears on /resources repository, Resource Categories & Search',
            ],
            'presidents-update' => [
                'label' => "President's Update",
                'icon' => 'fa-file-signature',
                'badge_class' => 'bg-warning text-dark',
                'category_slug' => 'presidents-update',
                'cms_type' => 'president_update',
                'desc' => "Appears on /news-events/presidents-update & President's Updates",
            ],
            'events-calendar' => [
                'label' => 'Event / Webinar / Workshop',
                'icon' => 'fa-calendar-check',
                'badge_class' => 'bg-teal',
                'category_slug' => 'events-calendar',
                'cms_type' => 'event',
                'desc' => 'Appears on /news-events/events-calendar & Home Events',
            ],
            'in-the-news' => [
                'label' => 'IASSW in the News / Press',
                'icon' => 'fa-rss',
                'badge_class' => 'bg-secondary',
                'category_slug' => 'in-the-news',
                'cms_type' => 'press',
                'desc' => 'Appears on /news-events/in-the-news & Press Citations',
            ],
            'conferences' => [
                'label' => 'Conference / SWESD Gathering',
                'icon' => 'fa-globe',
                'badge_class' => 'bg-indigo',
                'category_slug' => 'conferences',
                'cms_type' => 'conference',
                'desc' => 'Appears on /news-events/conferences & World Conferences',
            ],
            'world-social-work-day' => [
                'label' => 'World Social Work Day (WSWD)',
                'icon' => 'fa-hands-helping',
                'badge_class' => 'bg-danger',
                'category_slug' => 'world-social-work-day',
                'cms_type' => 'wswd',
                'desc' => 'Appears on /news-events/world-social-work-day',
            ],
        ];
    }

    /**
     * Resource Sub-Categories for the /resources repository.
     */
    public static function getResourceCategories(): array
    {
        return [
            'global-documents' => 'IASSW Global Documents & Standards',
            'education' => 'Social Work Education & Training',
            'research' => 'Research & Scholarship',
            'publications' => 'Publications, Journals & Newsletters',
            'policy-advocacy' => 'Policy & Advocacy Statements',
            'webinars-multimedia' => 'Webinars & Multimedia',
            'joint-webinars' => 'IASSW & Power Us Joint Webinars',
            'un-days' => 'Webinars on UN Days',
            'other-resources' => 'Other Resources & Field Studies',
        ];
    }

    /**
     * Ensure core categories exist in iassw_terms & iassw_term_taxonomy.
     */
    protected function ensureCoreCategories(): void
    {
        $coreCategories = [
            'news' => ['name' => 'News and Updates', 'desc' => 'Official IASSW news, stories, and global updates.'],
            'announcements' => ['name' => 'Announcements', 'desc' => 'Important announcements, calls, and notices.'],
            'resources' => ['name' => 'Resources', 'desc' => 'Scholarly resources, PDFs, toolkits, and documents.'],
            'newsletter' => ['name' => 'Newsletter', 'desc' => 'Official IASSW periodic newsletters and bulletins.'],
            'presidents-update' => ['name' => "President's Update", 'desc' => 'Executive letters and quarterly updates from the IASSW President.'],
            'events-calendar' => ['name' => 'Events & Webinars', 'desc' => 'Upcoming webinars, workshops, colloquia, and calendar events.'],
            'in-the-news' => ['name' => 'IASSW in the News', 'desc' => 'Press releases, external media coverage, and citations.'],
            'conferences' => ['name' => 'Conferences & Gatherings', 'desc' => 'World Conferences (SWESD) and regional symposiums.'],
            'world-social-work-day' => ['name' => 'World Social Work Day', 'desc' => 'Annual World Social Work Day (WSWD) posters and statements.'],
            'education' => ['name' => 'Education & Training', 'desc' => 'Curriculum guides, educational standards, and training modules.'],
            'research' => ['name' => 'Research & Scholarship', 'desc' => 'Academic research projects, grants, and scholarly reports.'],
            'global-advocacy' => ['name' => 'Global Advocacy', 'desc' => 'UN consultative representation and international policy advocacy.'],
            'global-documents' => ['name' => 'IASSW Global Documents', 'desc' => 'Foundational definitions, ethical principles, and global standards.'],
            'publications' => ['name' => 'Publications', 'desc' => 'Social Dialogue magazine issues, monographs, and books.'],
        ];

        foreach ($coreCategories as $slug => $info) {
            $exists = DB::table('iassw_terms as t')
                ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
                ->where('tt.taxonomy', 'category')
                ->where('t.slug', $slug)
                ->exists();

            if (!$exists) {
                $termRow = DB::table('iassw_terms')->where('slug', $slug)->first();
                $termId = $termRow ? $termRow->term_id : DB::table('iassw_terms')->insertGetId([
                    'name' => $info['name'],
                    'slug' => $slug,
                    'term_group' => 0,
                ]);

                $ttExists = DB::table('iassw_term_taxonomy')
                    ->where('term_id', $termId)
                    ->where('taxonomy', 'category')
                    ->exists();

                if (!$ttExists) {
                    DB::table('iassw_term_taxonomy')->insert([
                        'term_id' => $termId,
                        'taxonomy' => 'category',
                        'description' => $info['desc'],
                        'parent' => 0,
                        'count' => 0,
                    ]);
                }
            }
        }
    }

    /**
     * Build a flattened, depth-annotated multi-level category tree (Parent -> Child -> Sub-Child -> ...).
     */
    protected function getHierarchicalCategories(string $search = ''): \Illuminate\Support\Collection
    {
        $rows = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'category')
            ->select('t.term_id', 't.name', 't.slug', 'tt.term_taxonomy_id', 'tt.description', 'tt.count', 'tt.parent')
            ->orderBy('t.name')
            ->get();

        $byId = [];
        foreach ($rows as $row) {
            $row->term_id = (int) $row->term_id;
            $row->parent = (int) $row->parent;
            $byId[$row->term_id] = $row;
        }

        $childrenMap = [];
        foreach ($byId as $id => $cat) {
            $parentId = ($cat->parent > 0 && isset($byId[$cat->parent]) && $cat->parent !== $id) ? $cat->parent : 0;
            $cat->normalized_parent = $parentId;
            $childrenMap[$parentId][] = $cat;
        }

        // Helper to collect all descendant term_ids for cycle prevention
        $collectDescendants = function (int $termId, array &$visited = []) use (&$collectDescendants, $childrenMap): array {
            $desc = [];
            if (isset($visited[$termId])) {
                return $desc;
            }
            $visited[$termId] = true;
            foreach ($childrenMap[$termId] ?? [] as $child) {
                $desc[] = $child->term_id;
                $desc = array_merge($desc, $collectDescendants($child->term_id, $visited));
            }
            return $desc;
        };

        $flattened = [];
        $visitedWalk = [];

        $walk = function (int $parentId, int $depth, array $ancestors) use (&$walk, &$flattened, &$visitedWalk, $childrenMap, $byId, $collectDescendants) {
            foreach ($childrenMap[$parentId] ?? [] as $cat) {
                if (isset($visitedWalk[$cat->term_id])) {
                    continue;
                }
                $visitedWalk[$cat->term_id] = true;

                $cat->depth = $depth;
                $cat->indent_prefix = $depth > 0 ? str_repeat('— ', $depth) : '';
                $cat->tree_label = $cat->indent_prefix . $cat->name;
                $cat->parent_name = ($cat->normalized_parent > 0 && isset($byId[$cat->normalized_parent]))
                    ? $byId[$cat->normalized_parent]->name
                    : null;
                $currentPath = array_merge($ancestors, [$cat->name]);
                $cat->breadcrumb = implode(' › ', $currentPath);
                $cat->children_count = isset($childrenMap[$cat->term_id]) ? count($childrenMap[$cat->term_id]) : 0;
                $v = [];
                $cat->descendant_ids = $collectDescendants($cat->term_id, $v);

                $flattened[] = $cat;

                if (!empty($childrenMap[$cat->term_id])) {
                    $walk($cat->term_id, $depth + 1, $currentPath);
                }
            }
        };

        $walk(0, 0, []);

        // Include any remaining nodes in case of an existing cycle in DB
        foreach ($byId as $id => $cat) {
            if (!isset($visitedWalk[$id])) {
                $cat->depth = 0;
                $cat->indent_prefix = '';
                $cat->tree_label = $cat->name;
                $cat->parent_name = null;
                $cat->breadcrumb = $cat->name;
                $cat->children_count = 0;
                $cat->descendant_ids = [];
                $flattened[] = $cat;
            }
        }

        $collection = collect($flattened);

        if ($search !== '') {
            $qLower = mb_strtolower($search);
            $collection = $collection->filter(function ($c) use ($qLower) {
                return str_contains(mb_strtolower($c->name), $qLower)
                    || str_contains(mb_strtolower($c->slug), $qLower)
                    || str_contains(mb_strtolower((string) $c->description), $qLower)
                    || str_contains(mb_strtolower((string) $c->breadcrumb), $qLower);
            })->values();
        }

        return $collection;
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for Unified Posts Hub.
     */
    public function datatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $selectedSection = (string) $request->input('section', 'all');
        $selectedCategory = (string) $request->input('category', '');
        $selectedTag = (string) $request->input('tag', '');
        $selectedStatus = (string) $request->input('status', 'all');
        $selectedAccess = (string) $request->input('access', 'all');

        $basePostTypes = ['post', 'articles', 'announcements'];
        $totalRecords = Cache::remember('posts_total_count_clean_v5', 120, fn() => WpPost::whereIn('post_type', $basePostTypes)->whereIn('post_status', ['publish', 'draft', 'pending', 'future'])->count());

        $query = WpPost::query();

        if ($selectedSection === 'resource') {
            $query->where(function ($w) {
                $w->whereIn('post_type', ['resource', 'resources'])
                  ->orWhere(fn($sub) => $sub->filterTopic('resource'))
                  ->orWhereExists(function ($sub) {
                      $sub->select(DB::raw(1))
                          ->from('iassw_postmeta')
                          ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                          ->where('meta_key', '_post_section_type')
                          ->where('meta_value', 'resource');
                  });
            });
        } else {
            $query->whereIn('post_type', $basePostTypes);
            if ($selectedSection !== '' && $selectedSection !== 'all') {
                if ($selectedSection === 'members') {
                    $query->where(function ($w) {
                        $w->whereExists(function ($sub) {
                            $sub->select(DB::raw(1))
                                ->from('iassw_postmeta')
                                ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                                ->where('meta_key', '_access_level')
                                ->where('meta_value', 'members');
                        })->orWhere(fn($sub) => $sub->filterCategory('members-zone'));
                    });
                } else {
                    $query->where(function ($w) use ($selectedSection) {
                        $w->filterTopic($selectedSection)
                          ->orWhereExists(function ($sub) use ($selectedSection) {
                              $sub->select(DB::raw(1))
                                  ->from('iassw_postmeta')
                                  ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                                  ->where('meta_key', '_post_section_type')
                                  ->where('meta_value', $selectedSection);
                          });
                    });
                }
            }
        }

        $reqSearch = $request->input('search', '');
        $s = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        if ($s !== '') {
            $query->where(function ($w) use ($s) {
                if (is_numeric($s)) {
                    $w->where('ID', (int) $s)->orWhere('post_title', 'like', '%' . $s . '%');
                } else {
                    $w->where('post_title', 'like', '%' . $s . '%')->orWhere('post_content', 'like', '%' . $s . '%');
                }
            });
        }

        if ($selectedStatus !== '' && $selectedStatus !== 'all') {
            $query->where('post_status', $selectedStatus);
        } else {
            $query->whereIn('post_status', ['publish', 'draft', 'pending', 'future']);
        }

        if ($selectedCategory !== '' && $selectedCategory !== 'all') {
            $query->filterCategory($selectedCategory);
        }
        if ($selectedTag !== '' && $selectedTag !== 'all') {
            $query->filterTag($selectedTag);
        }

        if ($selectedAccess === 'members') {
            $query->where(function ($w) {
                $w->whereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('iassw_postmeta')
                        ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                        ->where('meta_key', '_access_level')
                        ->where('meta_value', 'members');
                })->orWhere(fn($sub) => $sub->filterCategory('members-zone'));
            });
        } elseif ($selectedAccess === 'public') {
            $query->where(function ($w) {
                $w->whereNotExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('iassw_postmeta')
                        ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                        ->where('meta_key', '_access_level')
                        ->where('meta_value', 'members');
                })->whereNotIn('iassw_posts.ID', function ($sub) {
                    $sub->select('tr.object_id')
                        ->from('iassw_term_relationships as tr')
                        ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
                        ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
                        ->where('t.slug', 'members-zone');
                });
            });
        }

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 4);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderableCols = [
            1 => 'post_title',
            4 => 'post_date',
            5 => 'post_status',
        ];
        $orderBy = $orderableCols[$orderColIdx] ?? 'post_date';

        $rows = $query->with('meta')
            ->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        // Batch preload terms & thumbnails for current page only
        $postIds = $rows->pluck('ID')->toArray();
        $termsByPost = collect();
        $thumbGuids = [];
        if (!empty($postIds)) {
            $termsByPost = DB::table('iassw_term_relationships as tr')
                ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
                ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
                ->whereIn('tr.object_id', $postIds)
                ->select('tr.object_id', 't.name', 'tt.taxonomy')
                ->get()
                ->groupBy('object_id');

            $thumbIds = [];
            foreach ($rows as $p) {
                $tid = $p->getMeta('_thumbnail_id');
                if ($tid) $thumbIds[] = (int) $tid;
            }
            if (!empty($thumbIds)) {
                $thumbGuids = DB::table('iassw_posts')->whereIn('ID', array_unique($thumbIds))->pluck('guid', 'ID')->toArray();
            }
        }

        $sectionOptions = self::getSectionOptions();
        $canEdit = auth()->user()?->canEdit('posts');
        $canDelete = auth()->user()?->canDelete('posts');
        $csrf = csrf_token();
        $fallbackImg = asset('news-images/news-1.svg');

        $data = $rows->map(function ($post) use ($termsByPost, $thumbGuids, $sectionOptions, $canEdit, $canDelete, $csrf, $fallbackImg) {
            $postTerms = $termsByPost[$post->ID] ?? collect();
            $postCats = $postTerms->whereIn('taxonomy', ['category', 'resource_category'])->pluck('name')->toArray();
            $postTags = $postTerms->where('taxonomy', 'post_tag')->pluck('name')->toArray();

            $directThumb = $post->getMeta('_thumbnail_url');
            $tid = (int) $post->getMeta('_thumbnail_id');
            $thumb = $directThumb ?: ($thumbGuids[$tid] ?? ($post->thumbnail_url ?: $fallbackImg));

            $secKey = $post->post_section;
            $secInfo = $sectionOptions[$secKey] ?? $sectionOptions['news'];
            $postSlug = $post->post_name ?: $post->ID;

            $secStyle = match ($secKey) {
                'resource' => 'background:#e0f2fe;color:#0369a1;border-color:#bae6fd;',
                'announcements' => 'background:#e0f7fa;color:#0e7490;border-color:#a5f3fc;',
                'presidents-update' => 'background:#ede9fe;color:#6d28d9;border-color:#ddd6fe;',
                'events-calendar' => 'background:#fef3c7;color:#b45309;border-color:#fde68a;',
                'world-social-work-day' => 'background:#fee2e2;color:#b91c1c;border-color:#fecaca;',
                'conferences' => 'background:#fce7f3;color:#be185d;border-color:#fbcfe8;',
                default => 'background:#dbeafe;color:#1d4ed8;border-color:#bfdbfe;',
            };

            $imgHtml = '<div class="news-thumb-box">'
                . '<img src="' . e($thumb) . '" alt="" onerror="this.onerror=null;this.src=\'' . e($fallbackImg) . '\';"></div>';

            $accessBadge = $post->is_members_only
                ? '<span class="news-chip" style="background:#fef3c7;color:#92400e;border-color:#fde68a;"><i class="fas fa-lock me-1"></i>Members Only</span>'
                : '<span class="news-chip" style="background:#ecfdf5;color:#047857;border-color:#a7f3d0;"><i class="fas fa-lock-open me-1"></i>Free</span>';

            $extraBadges = '';
            if ($post->document_url) {
                $extraBadges .= '<a href="' . e($post->document_url) . '" target="_blank" class="news-chip text-decoration-none" style="background:#fef2f2;color:#b91c1c;border-color:#fecaca;"><i class="fas fa-file-pdf me-1"></i>PDF</a>';
            }
            if ($post->external_url) {
                $extraBadges .= '<a href="' . e($post->external_url) . '" target="_blank" class="news-chip text-decoration-none" style="background:#f0f9ff;color:#0369a1;border-color:#bae6fd;"><i class="fas fa-video me-1"></i>Link</a>';
            }

            $cleanExcerpt = trim((string) preg_replace('/(\d)([A-Z])/', '$1 $2', (string) $post->clean_excerpt));

            $titleHtml = '<div class="news-meta-row">'
                . '<span class="news-id-tag">#' . $post->ID . '</span>'
                . '<span class="news-chip" style="' . $secStyle . '"><i class="fas ' . e($secInfo['icon']) . ' me-1"></i>' . e($secInfo['label']) . '</span>'
                . $accessBadge . $extraBadges . '</div>'
                . '<a href="' . e(route('admin.news.edit', $postSlug)) . '" class="news-title-link">' . e($post->clean_title ?: '(No Title)') . '</a>'
                . ($cleanExcerpt !== '' ? '<div class="news-excerpt">' . e($cleanExcerpt) . '</div>' : '');

            $catHtml = '<span class="text-muted small">—</span>';
            if (!empty($postCats)) {
                $parts = array_map(fn($c) => '<span class="news-cat-pill">' . e($c) . '</span>', array_slice($postCats, 0, 2));
                if (count($postCats) > 2) {
                    $moreTitle = e(implode(', ', array_slice($postCats, 2)));
                    $parts[] = '<span class="news-cat-more" title="' . $moreTitle . '">+' . (count($postCats) - 2) . '</span>';
                }
                $catHtml = '<div class="d-flex flex-wrap gap-1">' . implode('', $parts) . '</div>';
            }

            $tagHtml = '<span class="text-muted small">—</span>';
            if (!empty($postTags)) {
                $parts = array_map(fn($t) => '<span class="news-tag-pill">#' . e($t) . '</span>', array_slice($postTags, 0, 2));
                if (count($postTags) > 2) {
                    $parts[] = '<span class="news-cat-more">+' . (count($postTags) - 2) . '</span>';
                }
                $tagHtml = '<div class="d-flex flex-wrap gap-1">' . implode('', $parts) . '</div>';
            }

            $dateHtml = '<div class="news-date-cell">'
                . '<div class="fw-semibold text-dark">' . ($post->post_date ? e($post->post_date->format('d/m/y')) : '—') . '</div>'
                . '<div class="text-muted" style="font-size:11.5px;">' . ($post->post_date ? e($post->post_date->format('h:i A')) : '') . '</div>'
                . '</div>';

            $isPub = $post->post_status === 'publish';
            if ($canEdit) {
                $nextLbl = $isPub ? 'Draft' : 'Published';
                $pillCls = $isPub ? 'news-status-btn news-status-pub' : 'news-status-btn news-status-draft';
                $dot = $isPub ? '<span class="news-dot-pub"></span>Published' : '<span class="news-dot-draft"></span>Draft';
                $statusHtml = '<form action="' . e(route('admin.news.toggle-status', $postSlug)) . '" method="POST" class="d-inline" data-confirm="Change status of Post #' . $post->ID . ' to ' . $nextLbl . '?">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<button type="submit" class="' . $pillCls . '" title="Click to switch to ' . $nextLbl . '">' . $dot . '<i class="fas fa-rotate ms-1 opacity-50" style="font-size:9px;"></i></button></form>';
            } else {
                $pillCls = $isPub ? 'news-status-btn news-status-pub' : 'news-status-btn news-status-draft';
                $dot = $isPub ? '<span class="news-dot-pub"></span>Published' : '<span class="news-dot-draft"></span>Draft';
                $statusHtml = '<span class="' . $pillCls . '">' . $dot . '</span>';
            }

            $actionsHtml = '<div class="news-actions-wrap">'
                . '<a href="' . e(route('admin.news.show', $postSlug)) . '" class="news-act-btn news-act-view" target="_blank" title="Preview Post"><i class="fa fa-eye"></i></a>';
            if ($canEdit) {
                $actionsHtml .= '<a href="' . e(route('admin.news.edit', $postSlug)) . '" class="news-act-btn news-act-edit" title="Edit Post"><i class="fa fa-pen-to-square"></i></a>';
            }
            if ($canDelete) {
                $actionsHtml .= '<form action="' . e(route('admin.news.destroy', $postSlug)) . '" method="POST" class="d-inline" data-confirm="Delete Post #' . $post->ID . ' from all sections?">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<input type="hidden" name="_method" value="DELETE">'
                    . '<button type="submit" class="news-act-btn news-act-del" title="Delete Post"><i class="fa fa-trash-can"></i></button></form>';
            }
            $actionsHtml .= '</div>';

            return [
                'image' => $imgHtml,
                'title' => $titleHtml,
                'categories' => $catHtml,
                'tags' => $tagHtml,
                'date' => $dateHtml,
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
     * Display a paginated listing of all unified posts (News, Resources, Newsletters, Events, etc.).
     */
    public function index(Request $request)
    {
        $selectedSection = $request->input('section', 'all');
        $selectedCategory = $request->input('category', '');
        $selectedTag = $request->input('tag', '');
        $selectedStatus = $request->input('status', 'all');
        $selectedAccess = $request->input('access', 'all');

        $query = WpPost::query();

        // 0. Strict Post Type Isolation:
        // Only real posts (blog, news, press releases, scholarly articles, announcements).
        // Pages (History, Governance, Secretariat, etc.) and Presidents are managed in their own dedicated modules.
        $basePostTypes = ['post', 'articles', 'announcements'];
        if ($selectedSection === 'resource') {
            $query->where(function ($w) {
                $w->whereIn('post_type', ['resource', 'resources'])
                  ->orWhere(function ($sub) {
                      $sub->filterTopic('resource');
                  })
                  ->orWhereExists(function ($sub) {
                      $sub->select(DB::raw(1))
                          ->from('iassw_postmeta')
                          ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                          ->where('meta_key', '_post_section_type')
                          ->where('meta_value', 'resource');
                  });
            });
        } else {
            $query->whereIn('post_type', $basePostTypes);

            // 2. Section filter (Supports Topic Scope, Category Taxonomies, and Custom Meta)
            if (!empty($selectedSection) && $selectedSection !== 'all') {
                if ($selectedSection === 'members') {
                    $query->where(function ($w) {
                        $w->whereExists(function ($sub) {
                            $sub->select(DB::raw(1))
                                ->from('iassw_postmeta')
                                ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                                ->where('meta_key', '_access_level')
                                ->where('meta_value', 'members');
                        })->orWhere(function ($sub) {
                            $sub->filterCategory('members-zone');
                        });
                    });
                } else {
                    $query->where(function ($w) use ($selectedSection) {
                        $w->filterTopic($selectedSection)
                          ->orWhereExists(function ($sub) use ($selectedSection) {
                              $sub->select(DB::raw(1))
                                  ->from('iassw_postmeta')
                                  ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                                  ->where('meta_key', '_post_section_type')
                                  ->where('meta_value', $selectedSection);
                          });
                    });
                }
            }
        }

        // 1. Search filter
        if ($s = trim($request->input('q', ''))) {
            $query->where(function ($w) use ($s) {
                if (is_numeric($s)) {
                    $w->where('ID', (int) $s)
                      ->orWhere('post_title', 'like', '%' . $s . '%');
                } else {
                    $w->where('post_title', 'like', '%' . $s . '%')
                      ->orWhere('post_content', 'like', '%' . $s . '%');
                }
            });
        }

        // 3. Status filter
        if ($selectedStatus !== 'all') {
            $query->where('post_status', $selectedStatus);
        } else {
            $query->whereIn('post_status', ['publish', 'draft', 'pending', 'future']);
        }

        // 4. Category filter
        if (!empty($selectedCategory) && $selectedCategory !== 'all') {
            $query->filterCategory($selectedCategory);
        }

        // 5. Tag filter
        if (!empty($selectedTag) && $selectedTag !== 'all') {
            $query->filterTag($selectedTag);
        }

        // 6. Access Level filter (public vs members)
        if ($selectedAccess === 'members') {
            $query->where(function ($w) {
                $w->whereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('iassw_postmeta')
                        ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                        ->where('meta_key', '_access_level')
                        ->where('meta_value', 'members');
                })->orWhere(function ($sub) {
                    $sub->filterCategory('members-zone');
                });
            });
        } elseif ($selectedAccess === 'public') {
            $query->where(function ($w) {
                $w->whereNotExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('iassw_postmeta')
                        ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                        ->where('meta_key', '_access_level')
                        ->where('meta_value', 'members');
                })->whereNotIn('iassw_posts.ID', function ($sub) {
                    $sub->select('tr.object_id')
                        ->from('iassw_term_relationships as tr')
                        ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
                        ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
                        ->where('t.slug', 'members-zone');
                });
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $posts = $query->with('meta')->orderByDesc('post_date')->paginate($perPage)->withQueryString();

        // High-Performance Batch Preloader for the Paginated Posts
        $postIds = $posts->pluck('ID')->toArray();
        if (!empty($postIds)) {
            // Batch load terms (categories & tags) in 1 query
            $termsByPost = DB::table('iassw_term_relationships as tr')
                ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
                ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
                ->whereIn('tr.object_id', $postIds)
                ->select('tr.object_id', 't.name', 'tt.taxonomy')
                ->get()
                ->groupBy('object_id');

            // Batch load thumbnail guids in 1 query
            $thumbIds = [];
            foreach ($posts as $p) {
                $tid = $p->getMeta('_thumbnail_id');
                if ($tid) {
                    $thumbIds[] = (int) $tid;
                }
            }
            $thumbGuids = !empty($thumbIds)
                ? DB::table('iassw_posts')->whereIn('ID', array_unique($thumbIds))->pluck('guid', 'ID')->toArray()
                : [];

            foreach ($posts as $post) {
                $postTerms = $termsByPost[$post->ID] ?? collect();
                $post->preloaded_categories = $postTerms->whereIn('taxonomy', ['category', 'resource_category'])->pluck('name')->toArray();
                $post->preloaded_tags = $postTerms->where('taxonomy', 'post_tag')->pluck('name')->toArray();

                $directThumb = $post->getMeta('_thumbnail_url');
                if ($directThumb) {
                    $post->preloaded_thumb = $directThumb;
                } else {
                    $tid = (int) $post->getMeta('_thumbnail_id');
                    $post->preloaded_thumb = $thumbGuids[$tid] ?? null;
                }
            }
        }

        $sectionOptions = self::getSectionOptions();

        // Return AJAX partial view for fast seamless table reload & pagination
        if ($request->ajax()) {
            return view('backend.news._table', compact(
                'posts',
                'sectionOptions',
                'perPage'
            ));
        }

        // Fast Counts (Direct index point lookups strictly restricted to Posts)
        $totalCount = Cache::remember('posts_total_count_clean_v5', 120, fn() => WpPost::whereIn('post_type', $basePostTypes)->whereIn('post_status', ['publish', 'draft', 'pending', 'future'])->count());
        $publishedCount = Cache::remember('posts_published_count_clean_v5', 120, fn() => WpPost::whereIn('post_type', $basePostTypes)->where('post_status', 'publish')->count());
        $draftCount = Cache::remember('posts_draft_count_clean_v5', 120, fn() => WpPost::whereIn('post_type', $basePostTypes)->where('post_status', 'draft')->count());
        $resourcesCount = Cache::remember('posts_resources_count_clean_v5', 120, fn() => WpPost::where(function ($w) {
            $w->whereIn('post_type', ['resource', 'resources'])
              ->orWhere(function ($sub) {
                  $sub->filterTopic('resource');
              });
        })->count());
        $membersOnlyCount = Cache::remember('posts_membersonly_count_clean_v5', 120, fn() => WpPost::whereIn('post_type', $basePostTypes)->where(function ($w) {
            $w->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('iassw_postmeta')
                    ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                    ->where('meta_key', '_access_level')
                    ->where('meta_value', 'members');
            })->orWhere(function ($sub) {
                $sub->filterCategory('members-zone');
            });
        })->count());

        // Dynamic Counts for each Section in the Dropdown
        $sectionCounts = Cache::remember('posts_section_counts_v5', 120, function () use ($basePostTypes) {
            $secs = ['news', 'announcements', 'presidents-update', 'events-calendar', 'in-the-news', 'conferences', 'world-social-work-day'];
            $counts = [];
            foreach ($secs as $sec) {
                $counts[$sec] = WpPost::whereIn('post_type', $basePostTypes)->where(function ($w) use ($sec) {
                    $w->filterTopic($sec)
                      ->orWhereExists(function ($sub) use ($sec) {
                          $sub->select(DB::raw(1))
                              ->from('iassw_postmeta')
                              ->whereColumn('iassw_postmeta.post_id', 'iassw_posts.ID')
                              ->where('meta_key', '_post_section_type')
                              ->where('meta_value', $sec);
                      });
                })->count();
            }
            $counts['resource'] = WpPost::where(function ($w) {
                $w->whereIn('post_type', ['resource', 'resources'])
                  ->orWhere(function ($sub) {
                      $sub->filterTopic('resource');
                  });
            })->count();
            return $counts;
        });

        $categories = Cache::remember('admin_hierarchical_categories', 300, fn() => $this->getHierarchicalCategories());
        $tags = Cache::remember('admin_news_tags', 300, function () {
            return DB::table('iassw_terms as t')
                ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
                ->where('tt.taxonomy', 'post_tag')
                ->select('t.term_id', 't.name', 't.slug', 'tt.count')
                ->orderByDesc('tt.count')
                ->orderBy('t.name')
                ->get();
        });

        $sectionOptions = self::getSectionOptions();

        return view('backend.news.index', compact(
            'posts',
            'totalCount',
            'publishedCount',
            'draftCount',
            'resourcesCount',
            'membersOnlyCount',
            'sectionCounts',
            'categories',
            'tags',
            'selectedSection',
            'selectedCategory',
            'selectedTag',
            'selectedStatus',
            'selectedAccess',
            'sectionOptions',
            'perPage'
        ));
    }

    /**
     * Export all posts as CSV (guarded by canExport permission).
     */
    public function export()
    {
        if (!auth()->user()->canExport('posts')) {
            abort(403, 'Permission Denied: You do not have permission to export posts.');
        }

        $filename = 'posts_export_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Post ID', 'Title', 'Section', 'Status', 'Members Only', 'Date', 'Attached Document', 'External Link']);

            WpPost::whereIn('post_type', ['post', 'articles', 'announcements'])->orderBy('ID', 'desc')->chunk(200, function ($posts) use ($handle) {
                foreach ($posts as $p) {
                    fputcsv($handle, [
                        $p->ID,
                        $p->clean_title,
                        $p->post_section,
                        $p->post_status,
                        $p->is_members_only ? 'Yes' : 'No',
                        $p->post_date,
                        $p->document_url,
                        $p->external_url,
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show the unified form for creating a new post (News, Resource, Newsletter, Event, etc.).
     */
    public function create(Request $request)
    {
        if (!auth()->user()->canCreate('posts')) {
            abort(403, 'Permission Denied: You do not have permission to create posts.');
        }

        $this->ensureCoreCategories();

        $defaultSection = $request->query('section', 'news');

        $post = new WpPost([
            'post_status' => 'publish',
            'post_date' => Carbon::now('Asia/Kolkata'),
            'post_type' => $defaultSection === 'resource' ? 'resource' : 'post',
        ]);

        $categories = $this->getHierarchicalCategories();

        $tags = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'post_tag')
            ->select('t.term_id', 't.name', 't.slug', 'tt.term_taxonomy_id', 'tt.count')
            ->orderByDesc('tt.count')
            ->orderBy('t.name')
            ->get();

        // Pre-select the matching category in the Categories box if ?section= was passed
        $selectedCategories = [];
        $sectionOptions = self::getSectionOptions();
        $targetCatSlug = $sectionOptions[$defaultSection]['category_slug'] ?? 'news';
        $defaultCat = $categories->firstWhere('slug', $targetCatSlug);
        if ($defaultCat) {
            $selectedCategories[] = (int) $defaultCat->term_taxonomy_id;
        }

        $selectedTags = [];
        $resourceCategories = self::getResourceCategories();

        return view('backend.news.form', [
            'post' => $post,
            'isEdit' => false,
            'categories' => $categories,
            'tags' => $tags,
            'selectedCategories' => $selectedCategories,
            'selectedTags' => $selectedTags,
            'selectedSection' => $defaultSection,
            'sectionOptions' => $sectionOptions,
            'resourceCategories' => $resourceCategories,
        ]);
    }

    /**
     * Store a newly created unified post in storage and sync across modules.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->canCreate('posts')) {
            abort(403, 'Permission Denied: You do not have permission to create posts.');
        }
        $this->ensureCoreCategories();

        $request->validate([
            'title' => 'required|string|max:500',
            'slug' => 'nullable|string|max:200',
            'status' => 'nullable|in:publish,draft',
            'action_status' => 'nullable|in:publish,draft',
            'post_section_type' => 'nullable|string|max:60',
            'resource_category' => 'nullable|string|max:60',
            'post_date' => 'nullable|date',
            'excerpt' => 'nullable|string|max:3000',
            'content' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'integer',
            'new_category' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'integer',
            'new_tags' => 'nullable|string|max:500',
            'seo_title' => 'nullable|string|max:300',
            'seo_description' => 'nullable|string|max:1000',
            'seo_keywords' => 'nullable|string|max:500',
            'seo_canonical_url' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'image_url' => 'nullable|url|max:1000',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip|max:25600',
            'document_url' => 'nullable|string|max:1000',
            'external_url' => 'nullable|string|max:1000',
            'event_type' => 'nullable|string|max:60',
            'event_date' => 'nullable|date',
            'event_time' => 'nullable|string|max:100',
            'event_mode' => 'nullable|string|max:200',
            'event_note' => 'nullable|string|max:120',
            'event_url' => 'nullable|url|max:1000',
        ]);

        // Resolve Categories first so we can auto-detect the target section from the selected categories
        $selectedCategories = $this->resolveCategoriesForPost($request);
        $sectionType = $this->detectSectionTypeFromCategories($selectedCategories, $request->input('post_section_type'));

        $slug = Str::slug($request->input('slug') ?: $request->input('title'));

        // Parse Publish Date & Time in IST (Asia/Kolkata)
        $date = $request->filled('post_date')
            ? Carbon::parse($request->input('post_date'), 'Asia/Kolkata')
            : Carbon::now('Asia/Kolkata');
        $dateGmt = $date->copy()->setTimezone('GMT');

        $contentHtml = (string) $request->input('content', '');

        // Handle Document Upload (if provided or embedded in editor content)
        $docUrl = null;
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('documents'), $filename);
            $docUrl = asset('documents/' . $filename);
        } elseif ($request->filled('document_url')) {
            $docUrl = trim($request->input('document_url'));
        } elseif (preg_match('/(?:href|src)=["\']([^"\']+\.(?:pdf|doc|docx|ppt|pptx|xls|xlsx))["\']/i', $contentHtml, $m)) {
            $docUrl = $m[1];
        }

        $extUrl = $request->filled('external_url') ? trim($request->input('external_url')) : null;

        // Append document/video link to post_content if not already present
        $contentHtml = $this->enrichContentWithAttachments($contentHtml, $docUrl, $extUrl, $request->input('title'));

        $excerpt = $request->input('excerpt');
        if (empty($excerpt) && !empty($contentHtml)) {
            $excerpt = Str::limit(strip_tags($contentHtml), 170);
        }

        // Determine post_type ('resource' if section is resource so /resources queries pick it up natively, else 'post')
        $wpPostType = ($sectionType === 'resource') ? 'resource' : 'post';
        $nowIst = Carbon::now('Asia/Kolkata');

        $targetStatus = $request->input('action_status') ?: $request->input('status', 'publish');
        if (!in_array($targetStatus, ['publish', 'draft'], true)) {
            $targetStatus = 'publish';
        }

        $post = WpPost::create([
            'post_author' => auth()->id() ?? 1,
            'post_date' => $date,
            'post_date_gmt' => $dateGmt,
            'post_content' => $contentHtml,
            'post_title' => $request->input('title'),
            'post_excerpt' => (string) $excerpt,
            'post_status' => $targetStatus,
            'comment_status' => 'closed',
            'ping_status' => 'closed',
            'post_password' => '',
            'post_name' => $slug ?: 'post-temp',
            'to_ping' => '',
            'pinged' => '',
            'post_modified' => $nowIst,
            'post_modified_gmt' => $nowIst->copy()->setTimezone('GMT'),
            'post_content_filtered' => '',
            'post_parent' => 0,
            'guid' => '',
            'menu_order' => 0,
            'post_type' => $wpPostType,
            'post_mime_type' => '',
            'comment_count' => 0,
        ]);

        if (empty($slug)) {
            $slug = 'post-' . $post->ID;
        }

        $post->update([
            'post_name' => $slug,
            'guid' => $wpPostType === 'resource' ? url('/resources/' . $post->ID) : url('/news/' . $post->ID),
        ]);

        // Save Unified Post Meta
        $accessLevel = $request->input('access_level', 'public');
        $post->setMeta('_access_level', $accessLevel);
        $post->setMeta('_post_section_type', $sectionType);
        if ($request->filled('resource_category')) {
            $post->setMeta('_resource_category', $request->input('resource_category'));
        }

        // Save Event-specific metadata when updating an Event post
        if ($sectionType === 'events-calendar' || $request->filled('event_date') || $request->filled('event_mode')) {
            $post->setMeta('_event_type', trim((string) $request->input('event_type', 'Webinar')) ?: 'Webinar');
            $post->setMeta('_event_date', trim((string) $request->input('event_date', '')));
            $post->setMeta('_event_time', trim((string) $request->input('event_time', '')));
            $post->setMeta('_event_mode', trim((string) $request->input('event_mode', '')));
            $post->setMeta('_event_note', trim((string) $request->input('event_note', 'Registration Open')) ?: 'Registration Open');
            $post->setMeta('_event_url', trim((string) $request->input('event_url', '')));
        }
        if ($docUrl) {
            $post->setMeta('_document_file_url', $docUrl);
        }
        if ($extUrl) {
            $post->setMeta('_external_url', $extUrl);
        }

        // Save Event-specific metadata when creating/editing an Event post
        if ($sectionType === 'events-calendar' || $request->filled('event_date') || $request->filled('event_mode')) {
            $post->setMeta('_event_type', trim((string) $request->input('event_type', 'Webinar')) ?: 'Webinar');
            $post->setMeta('_event_date', trim((string) $request->input('event_date', '')));
            $post->setMeta('_event_time', trim((string) $request->input('event_time', '')));
            $post->setMeta('_event_mode', trim((string) $request->input('event_mode', '')));
            $post->setMeta('_event_note', trim((string) $request->input('event_note', 'Registration Open')) ?: 'Registration Open');
            $post->setMeta('_event_url', trim((string) $request->input('event_url', '')));
        }

        // Save SEO Meta Fields
        $seoTitle = trim($request->input('seo_title', ''));
        $seoDesc = trim($request->input('seo_description', ''));
        $seoKeywords = trim($request->input('seo_keywords', ''));
        $seoCanonical = trim($request->input('seo_canonical_url', ''));

        if (!empty($seoTitle)) {
            $post->setMeta('_yoast_wpseo_title', $seoTitle);
            $post->setMeta('_seopress_titles_title', $seoTitle);
            $post->setMeta('_seo_title', $seoTitle);
        } else {
            $post->setMeta('_seo_title', $post->clean_title . ' – IASSW AIETS');
        }

        if (!empty($seoDesc)) {
            $post->setMeta('_yoast_wpseo_metadesc', $seoDesc);
            $post->setMeta('_seopress_titles_desc', $seoDesc);
            $post->setMeta('_seo_description', $seoDesc);
        } elseif (!empty($post->clean_excerpt)) {
            $post->setMeta('_seo_description', $post->clean_excerpt);
        }

        if (!empty($seoKeywords)) {
            $post->setMeta('_yoast_wpseo_focuskw', $seoKeywords);
            $post->setMeta('_seopress_analysis_target_kw', $seoKeywords);
            $post->setMeta('_seo_keywords', $seoKeywords);
        }

        if (!empty($seoCanonical)) {
            $post->setMeta('_seopress_robots_canonical', $seoCanonical);
            $post->setMeta('_seo_canonical_url', $seoCanonical);
        }

        // Featured Image
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('news-images', 'public');
            $post->setMeta('_thumbnail_url', asset('storage/' . $path));
        } elseif ($request->filled('image_url')) {
            $post->setMeta('_thumbnail_url', trim($request->input('image_url')));
        }

        // Categories Handling
        $post->syncCategories($selectedCategories);

        // Tags Handling
        $post->syncTags($request->input('tags', []), $request->input('new_tags'));

        // Sync with CMS `contents` table so all frontend modules stay 100% in sync
        $this->syncPostToCmsTable($post, $sectionType, $docUrl, $extUrl);

        // Clear caches
        Cache::forget('posts_published_count_clean_v5');
        Cache::forget('posts_draft_count_clean_v5');
        Cache::forget('posts_total_count_clean_v5');
        Cache::forget('posts_resources_count_clean_v5');
        Cache::forget('posts_membersonly_count_clean_v5');
        Cache::forget('iassw_news_active_categories_v1');
        Cache::forget('iassw_news_db_categories');
        Cache::forget('iassw_news_category_counts');
        Cache::forget('iassw_news_all_counts');
        Cache::forget('iassw_news_events_list');

        $sectionLabel = self::getSectionOptions()[$sectionType]['label'] ?? 'Post';
        $statusMsg = ($targetStatus === 'draft') ? 'saved as Draft (Private)' : 'published Live';

        return redirect()->route('admin.news.index')
            ->with('ok', "{$sectionLabel} #{$post->ID} (\"{$post->post_title}\") was {$statusMsg} and synced!");
    }

    /**
     * Find post by slug or ID across all valid post types.
     */
    protected function findPostBySlugOrId($key): WpPost
    {
        return WpPost::whereIn('post_type', ['post', 'resource', 'resources', 'articles', 'announcements'])
            ->with('meta')
            ->where(function ($q) use ($key) {
                $q->where('post_name', $key);
                if (is_numeric($key)) {
                    $q->orWhere('ID', (int) $key);
                }
            })
            ->firstOrFail();
    }

    /**
     * Display the specified post preview directly inside the Admin Panel.
     */
    public function show($id)
    {
        if (!auth()->user()->canView('posts')) {
            abort(403, 'Permission Denied: You do not have permission to view posts.');
        }

        $post = $this->findPostBySlugOrId($id);

        $sectionOptions = self::getSectionOptions();
        $sectionKey = $post->post_section;
        $sectionInfo = $sectionOptions[$sectionKey] ?? ($sectionOptions['news'] ?? [
            'label' => 'News & Updates',
            'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
            'icon' => 'fa-newspaper',
        ]);

        $categories = $post->categories_list;
        $tags = $post->tags_list;

        // AJAX / JSON request for instant preview modal in admin
        if (request()->ajax() || request()->wantsJson() || request()->has('modal')) {
            $formattedContent = $post->post_content;
            if (!empty($formattedContent) && !str_contains($formattedContent, '<p>') && !str_contains($formattedContent, '<br>')) {
                $formattedContent = nl2br(e($formattedContent));
            }

            return response()->json([
                'success' => true,
                'id' => $post->ID,
                'title' => $post->clean_title ?: '(No Title)',
                'slug' => $post->post_name ?: $post->ID,
                'status' => $post->post_status,
                'post_type' => $post->post_type,
                'date' => $post->formatted_date ?: ($post->post_date ? $post->post_date->format('d/m/y') : '—'),
                'author' => $post->author?->display_name ?: ($post->author?->user_login ?: 'IASSW Admin'),
                'section' => [
                    'key' => $sectionKey,
                    'label' => $sectionInfo['label'] ?? 'News & Updates',
                    'icon' => $sectionInfo['icon'] ?? 'fa-newspaper',
                    'badge_class' => $sectionInfo['badge_class'] ?? 'bg-primary-subtle text-primary border border-primary-subtle',
                ],
                'access_level' => $post->access_level ?: 'public',
                'is_members_only' => (bool) $post->is_members_only,
                'thumbnail_url' => $post->thumbnail_url,
                'document_url' => $post->document_url,
                'external_url' => $post->external_url,
                'excerpt' => $post->clean_excerpt,
                'content' => $formattedContent,
                'categories' => $categories,
                'tags' => $tags,
                'edit_url' => route('admin.news.edit', $post->post_name ?: $post->ID),
                'show_url' => route('admin.news.show', $post->post_name ?: $post->ID),
                'live_url' => $post->frontend_url,
            ]);
        }

        return view('backend.news.show', compact('post', 'sectionKey', 'sectionInfo', 'sectionOptions', 'categories', 'tags'));
    }

    /**
     * Show the form for editing the specified post.
     */
    public function edit($id)
    {
        if (!auth()->user()->canEdit('posts')) {
            abort(403, 'Permission Denied: You do not have permission to edit posts.');
        }
        $this->ensureCoreCategories();

        $post = $this->findPostBySlugOrId($id);

        $categories = $this->getHierarchicalCategories();

        $tags = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'post_tag')
            ->select('t.term_id', 't.name', 't.slug', 'tt.term_taxonomy_id', 'tt.count')
            ->orderByDesc('tt.count')
            ->orderBy('t.name')
            ->get();

        $selectedCategories = $post->categories_taxonomy_ids;
        $selectedTags = $post->tags_taxonomy_ids;
        $selectedSection = $post->post_section;
        $sectionOptions = self::getSectionOptions();
        $resourceCategories = self::getResourceCategories();

        return view('backend.news.form', [
            'post' => $post,
            'isEdit' => true,
            'categories' => $categories,
            'tags' => $tags,
            'selectedCategories' => $selectedCategories,
            'selectedTags' => $selectedTags,
            'selectedSection' => $selectedSection,
            'sectionOptions' => $sectionOptions,
            'resourceCategories' => $resourceCategories,
        ]);
    }

    /**
     * Update the specified post in storage and sync across modules.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->canEdit('posts')) {
            abort(403, 'Permission Denied: You do not have permission to edit posts.');
        }
        $this->ensureCoreCategories();

        $post = $this->findPostBySlugOrId($id);

        $request->validate([
            'title' => 'required|string|max:500',
            'slug' => 'nullable|string|max:200',
            'status' => 'nullable|in:publish,draft',
            'action_status' => 'nullable|in:publish,draft',
            'post_section_type' => 'nullable|string|max:60',
            'resource_category' => 'nullable|string|max:60',
            'post_date' => 'nullable|date',
            'excerpt' => 'nullable|string|max:3000',
            'content' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'integer',
            'new_category' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'integer',
            'new_tags' => 'nullable|string|max:500',
            'seo_title' => 'nullable|string|max:300',
            'seo_description' => 'nullable|string|max:1000',
            'seo_keywords' => 'nullable|string|max:500',
            'seo_canonical_url' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'image_url' => 'nullable|url|max:1000',
            'remove_image' => 'nullable|boolean',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip|max:25600',
            'document_url' => 'nullable|string|max:1000',
            'external_url' => 'nullable|string|max:1000',
            'event_type' => 'nullable|string|max:60',
            'event_date' => 'nullable|date',
            'event_time' => 'nullable|string|max:100',
            'event_mode' => 'nullable|string|max:200',
            'event_note' => 'nullable|string|max:120',
            'event_url' => 'nullable|url|max:1000',
        ]);

        $selectedCategories = $this->resolveCategoriesForPost($request);
        $sectionType = $this->detectSectionTypeFromCategories($selectedCategories, $request->input('post_section_type', $post->post_section));

        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        if (empty($slug)) {
            $slug = 'post-' . $post->ID;
        }

        $date = $request->filled('post_date')
            ? Carbon::parse($request->input('post_date'), 'Asia/Kolkata')
            : ($post->post_date ?: Carbon::now('Asia/Kolkata'));
        $dateGmt = $date ? $date->copy()->setTimezone('GMT') : Carbon::now('GMT');

        $contentHtml = (string) $request->input('content', '');

        // Handle Document Upload (or detect PDF/Doc embedded in editor content)
        $docUrl = $post->document_url;
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('documents'), $filename);
            $docUrl = asset('documents/' . $filename);
            $post->setMeta('_document_file_url', $docUrl);
        } elseif ($request->filled('document_url')) {
            $docUrl = trim($request->input('document_url'));
            $post->setMeta('_document_file_url', $docUrl);
        } elseif (preg_match('/(?:href|src)=["\']([^"\']+\.(?:pdf|doc|docx|ppt|pptx|xls|xlsx))["\']/i', $contentHtml, $m)) {
            $docUrl = $m[1];
            $post->setMeta('_document_file_url', $docUrl);
        }

        $extUrl = $request->filled('external_url') ? trim($request->input('external_url')) : $post->external_url;
        if ($request->has('external_url')) {
            $post->setMeta('_external_url', (string) $request->input('external_url', ''));
        }

        $contentHtml = $this->enrichContentWithAttachments($contentHtml, $docUrl, $extUrl, $request->input('title'));

        $excerpt = $request->input('excerpt');
        if (empty($excerpt) && !empty($contentHtml)) {
            $excerpt = Str::limit(strip_tags($contentHtml), 170);
        }

        $wpPostType = ($sectionType === 'resource') ? 'resource' : 'post';
        $nowIst = Carbon::now('Asia/Kolkata');

        $targetStatus = $request->input('action_status') ?: $request->input('status', $post->post_status);
        if (!in_array($targetStatus, ['publish', 'draft'], true)) {
            $targetStatus = 'publish';
        }

        // Update post table
        $post->update([
            'post_title' => $request->input('title'),
            'post_name' => $slug,
            'post_content' => $contentHtml,
            'post_excerpt' => (string) $excerpt,
            'post_status' => $targetStatus,
            'post_type' => $wpPostType,
            'post_date' => $date,
            'post_date_gmt' => $dateGmt,
            'post_modified' => $nowIst,
            'post_modified_gmt' => $nowIst->copy()->setTimezone('GMT'),
            'guid' => $wpPostType === 'resource' ? url('/resources/' . $post->ID) : url('/news/' . $post->ID),
        ]);

        $accessLevel = $request->input('access_level', $post->access_level);
        $post->setMeta('_access_level', $accessLevel);
        $post->setMeta('_post_section_type', $sectionType);
        if ($request->filled('resource_category')) {
            $post->setMeta('_resource_category', $request->input('resource_category'));
        }

        // Save Event-specific metadata when updating an Event post
        if ($sectionType === 'events-calendar' || $request->filled('event_date') || $request->filled('event_mode')) {
            $post->setMeta('_event_type', trim((string) $request->input('event_type', 'Webinar')) ?: 'Webinar');
            $post->setMeta('_event_date', trim((string) $request->input('event_date', '')));
            $post->setMeta('_event_time', trim((string) $request->input('event_time', '')));
            $post->setMeta('_event_mode', trim((string) $request->input('event_mode', '')));
            $post->setMeta('_event_note', trim((string) $request->input('event_note', 'Registration Open')) ?: 'Registration Open');
            $post->setMeta('_event_url', trim((string) $request->input('event_url', '')));
        }

        // Save SEO Meta Fields
        $seoTitle = trim($request->input('seo_title', ''));
        $seoDesc = trim($request->input('seo_description', ''));
        $seoKeywords = trim($request->input('seo_keywords', ''));
        $seoCanonical = trim($request->input('seo_canonical_url', ''));

        if (!empty($seoTitle)) {
            $post->setMeta('_yoast_wpseo_title', $seoTitle);
            $post->setMeta('_seopress_titles_title', $seoTitle);
            $post->setMeta('_seo_title', $seoTitle);
        } else {
            $post->setMeta('_seo_title', $post->clean_title . ' – IASSW AIETS');
        }

        if (!empty($seoDesc)) {
            $post->setMeta('_yoast_wpseo_metadesc', $seoDesc);
            $post->setMeta('_seopress_titles_desc', $seoDesc);
            $post->setMeta('_seo_description', $seoDesc);
        } elseif (!empty($post->clean_excerpt)) {
            $post->setMeta('_seo_description', $post->clean_excerpt);
        }

        if (!empty($seoKeywords)) {
            $post->setMeta('_yoast_wpseo_focuskw', $seoKeywords);
            $post->setMeta('_seopress_analysis_target_kw', $seoKeywords);
            $post->setMeta('_seo_keywords', $seoKeywords);
        }

        if (!empty($seoCanonical)) {
            $post->setMeta('_seopress_robots_canonical', $seoCanonical);
            $post->setMeta('_seo_canonical_url', $seoCanonical);
        }

        // Featured Image Handling
        if ($request->boolean('remove_image')) {
            WpPostMeta::where('post_id', $post->ID)
                ->whereIn('meta_key', ['_thumbnail_url', '_thumbnail_id'])
                ->delete();
        } elseif ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('news-images', 'public');
            $post->setMeta('_thumbnail_url', asset('storage/' . $path));
        } elseif ($request->filled('image_url')) {
            $post->setMeta('_thumbnail_url', trim($request->input('image_url')));
        }

        // Categories Handling
        $post->syncCategories($selectedCategories);

        // Tags Handling
        $post->syncTags($request->input('tags', []), $request->input('new_tags'));

        // Sync with CMS `contents` table
        $this->syncPostToCmsTable($post, $sectionType, $docUrl, $extUrl);

        // Clear cached counts
        Cache::forget('posts_published_count_clean_v5');
        Cache::forget('posts_draft_count_clean_v5');
        Cache::forget('posts_total_count_clean_v5');
        Cache::forget('posts_resources_count_clean_v5');
        Cache::forget('posts_membersonly_count_clean_v5');
        Cache::forget('iassw_news_active_categories_v1');
        Cache::forget('iassw_news_db_categories');
        Cache::forget('iassw_news_category_counts');
        Cache::forget('iassw_news_all_counts');
        Cache::forget('iassw_news_events_list');

        $statusMsg = ($targetStatus === 'draft') ? 'saved as Draft (Hidden from public site)' : 'updated & Published Live';

        return redirect()->route('admin.news.index')
            ->with('ok', "Post #{$post->ID} (\"{$post->post_title}\") was {$statusMsg} and synced successfully!");
    }

    /**
     * Quick 1-click toggle post status between published and draft from admin lists.
     */
    public function toggleStatus($id)
    {
        if (!auth()->user()->canEdit('posts')) {
            abort(403, 'Permission Denied: You do not have permission to edit posts.');
        }

        $post = $this->findPostBySlugOrId($id);
        $newStatus = ($post->post_status === 'publish') ? 'draft' : 'publish';

        $nowIst = Carbon::now('Asia/Kolkata');
        $post->update([
            'post_status' => $newStatus,
            'post_modified' => $nowIst,
            'post_modified_gmt' => $nowIst->copy()->setTimezone('GMT'),
        ]);

        // Sync with CMS table
        $sectionType = $post->post_section;
        $this->syncPostToCmsTable($post, $sectionType, $post->document_url, $post->external_url);

        // Clear cached counts
        Cache::forget('posts_published_count_clean_v5');
        Cache::forget('posts_draft_count_clean_v5');
        Cache::forget('posts_total_count_clean_v5');
        Cache::forget('posts_resources_count_clean_v5');
        Cache::forget('posts_membersonly_count_clean_v5');
        Cache::forget('iassw_news_active_categories_v1');
        Cache::forget('iassw_news_db_categories');
        Cache::forget('iassw_news_category_counts');
        Cache::forget('iassw_news_all_counts');
        Cache::forget('iassw_news_events_list');

        $actionText = ($newStatus === 'draft') ? 'switched to Draft (Hidden from public site)' : 'Published Live';

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'message' => "Post #{$post->ID} {$actionText}!",
            ]);
        }

        return back()->with('ok', "Post #{$post->ID} (\"{$post->clean_title}\") {$actionText}!");
    }

    /**
     * Remove the specified post and its synced CMS record from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user()->canDelete('posts')) {
            abort(403, 'Permission Denied: You do not have permission to delete posts.');
        }

        $post = $this->findPostBySlugOrId($id);
        $title = $post->post_title;

        // Delete synced Content record if any
        $syncedCmsId = $post->getMeta('_synced_content_id');
        if ($syncedCmsId) {
            Content::where('id', $syncedCmsId)->delete();
        }

        // Cleanup relationships & decrement counts
        $post->syncCategories([]);
        $post->syncTags([]);

        // Cleanup meta
        WpPostMeta::where('post_id', $post->ID)->delete();

        // Delete post
        $post->delete();

        return redirect()->route('admin.news.index')
            ->with('ok', "Post #{$id} (\"{$title}\") was deleted from all sections.");
    }

    /* =========================================================================
     * CATEGORIES MANAGEMENT (Posts -> Categories)
     * ========================================================================= */

    public function categories(Request $request)
    {
        $this->ensureCoreCategories();

        $q = trim($request->input('q', ''));
        $editId = $request->input('edit');
        $preselectedParent = (int) $request->input('parent_id', 0);

        $allCategoriesTree = $this->getHierarchicalCategories();
        $filteredCollection = $this->getHierarchicalCategories($q);

        $perPage = 25;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $currentItems = $filteredCollection->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $categories = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $filteredCollection->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $editingCategory = null;
        if ($editId) {
            $editingCategory = $allCategoriesTree->firstWhere('term_id', (int) $editId);
        }

        return view('backend.news.categories', compact(
            'categories',
            'allCategoriesTree',
            'editingCategory',
            'preselectedParent',
            'q'
        ));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150',
            'parent' => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $name = trim($request->input('name'));
        $slug = Str::slug($request->input('slug') ?: $name);
        $parentId = max(0, (int) $request->input('parent', 0));

        if ($parentId > 0) {
            $parentExists = DB::table('iassw_term_taxonomy')
                ->where('term_id', $parentId)
                ->where('taxonomy', 'category')
                ->exists();
            if (!$parentExists) {
                $parentId = 0;
            }
        }

        $existing = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'category')
            ->where('t.slug', $slug)
            ->first();

        if ($existing) {
            return redirect()->route('admin.news.categories')
                ->with('ok', "Category \"{$name}\" already exists.");
        }

        $termRow = DB::table('iassw_terms')->where('slug', $slug)->first();
        $termId = $termRow ? $termRow->term_id : DB::table('iassw_terms')->insertGetId([
            'name' => $name,
            'slug' => $slug,
            'term_group' => 0,
        ]);

        DB::table('iassw_term_taxonomy')->insert([
            'term_id' => $termId,
            'taxonomy' => 'category',
            'description' => (string) $request->input('description', ''),
            'parent' => $parentId,
            'count' => 0,
        ]);

        Cache::forget('iassw_news_active_categories_v1');
        Cache::forget('iassw_news_db_categories');
        Cache::forget('iassw_news_category_counts');
        Cache::forget('iassw_news_all_counts');

        return redirect()->route('admin.news.categories')
            ->with('ok', "Category \"{$name}\" created successfully!");
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150',
            'parent' => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $termId = (int) $id;
        $name = trim($request->input('name'));
        $slug = Str::slug($request->input('slug') ?: $name);
        $parentId = max(0, (int) $request->input('parent', 0));

        // Prevent self-parenting or circular parent-child loops
        if ($parentId > 0) {
            $tree = $this->getHierarchicalCategories();
            $currentNode = $tree->firstWhere('term_id', $termId);
            $forbiddenIds = array_merge([$termId], $currentNode->descendant_ids ?? []);
            if (in_array($parentId, $forbiddenIds, true)) {
                $parentId = (int) ($currentNode->parent ?? 0);
            }
        }

        DB::table('iassw_terms')->where('term_id', $termId)->update([
            'name' => $name,
            'slug' => $slug,
        ]);

        DB::table('iassw_term_taxonomy')
            ->where('term_id', $termId)
            ->where('taxonomy', 'category')
            ->update([
                'parent' => $parentId,
                'description' => (string) $request->input('description', ''),
            ]);

        Cache::forget('iassw_news_active_categories_v1');
        Cache::forget('iassw_news_db_categories');
        Cache::forget('iassw_news_category_counts');
        Cache::forget('iassw_news_all_counts');

        return redirect()->route('admin.news.categories')
            ->with('ok', "Category \"{$name}\" updated successfully!");
    }

    public function destroyCategory($id)
    {
        $termId = (int) $id;
        $tt = DB::table('iassw_term_taxonomy')
            ->where('term_id', $termId)
            ->where('taxonomy', 'category')
            ->first();

        if ($tt) {
            // Reassign any direct sub-categories to this category's parent so they are not orphaned
            DB::table('iassw_term_taxonomy')
                ->where('taxonomy', 'category')
                ->where('parent', $termId)
                ->update(['parent' => (int) $tt->parent]);

            DB::table('iassw_term_relationships')->where('term_taxonomy_id', $tt->term_taxonomy_id)->delete();
            DB::table('iassw_term_taxonomy')->where('term_taxonomy_id', $tt->term_taxonomy_id)->delete();
        }

        $otherTax = DB::table('iassw_term_taxonomy')->where('term_id', $termId)->exists();
        if (!$otherTax) {
            DB::table('iassw_terms')->where('term_id', $termId)->delete();
        }

        Cache::forget('iassw_news_active_categories_v1');
        Cache::forget('iassw_news_db_categories');
        Cache::forget('iassw_news_category_counts');
        Cache::forget('iassw_news_all_counts');

        return redirect()->route('admin.news.categories')
            ->with('ok', 'Category deleted successfully.');
    }

    /* =========================================================================
     * TAGS MANAGEMENT (Posts -> Tags)
     * ========================================================================= */

    public function tags(Request $request)
    {
        $q = trim($request->input('q', ''));
        $editId = $request->input('edit');

        $query = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'post_tag')
            ->select('t.term_id', 't.name', 't.slug', 'tt.term_taxonomy_id', 'tt.description', 'tt.count');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('t.name', 'like', "%{$q}%")
                  ->orWhere('t.slug', 'like', "%{$q}%")
                  ->orWhere('tt.description', 'like', "%{$q}%");
            });
        }

        $tags = $query->orderByDesc('tt.count')->orderBy('t.name')->paginate(25)->withQueryString();

        $editingTag = null;
        if ($editId) {
            $editingTag = DB::table('iassw_terms as t')
                ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
                ->where('tt.taxonomy', 'post_tag')
                ->where('t.term_id', (int) $editId)
                ->select('t.term_id', 't.name', 't.slug', 'tt.description')
                ->first();
        }

        return view('backend.news.tags', compact('tags', 'editingTag', 'q'));
    }

    /**
     * Server-side DataTables v2 AJAX endpoint for Tags Manager.
     */
    public function tagsDatatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 1 || $length > 500) {
            $length = 10;
        }

        $base = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'post_tag');

        $totalRecords = (clone $base)->count();

        $query = (clone $base)->select('t.term_id', 't.name', 't.slug', 'tt.term_taxonomy_id', 'tt.description', 'tt.count');

        $reqSearch = $request->input('search', '');
        $s = trim((string) (is_array($reqSearch) ? ($reqSearch['value'] ?? '') : $reqSearch));
        if ($s !== '') {
            $query->where(function ($w) use ($s) {
                $w->where('t.name', 'like', "%{$s}%")
                  ->orWhere('t.slug', 'like', "%{$s}%")
                  ->orWhere('tt.description', 'like', "%{$s}%");
            });
        }

        $filteredRecords = (clone $query)->count();

        $orderColIdx = (int) $request->input('order.0.column', 3);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderableCols = [
            0 => 't.name',
            1 => 'tt.description',
            2 => 't.slug',
            3 => 'tt.count',
        ];
        $orderBy = $orderableCols[$orderColIdx] ?? 'tt.count';

        $rows = $query->orderBy($orderBy, $orderDir)->orderBy('t.name', 'asc')
            ->skip($start)
            ->take($length)
            ->get();

        $csrf = csrf_token();
        $data = $rows->map(function ($tag) use ($csrf) {
            $editUrl = route('admin.news.tags', ['edit' => $tag->term_id]);
            $postsUrl = route('admin.news.index', ['tag' => $tag->slug]);
            $delUrl = route('admin.news.tags.destroy', $tag->term_id);

            return [
                'name' => '<a href="' . e($editUrl) . '" class="fw-bold text-dark text-decoration-none">#' . e($tag->name) . '</a>',
                'description' => '<span class="text-muted small">' . e(Str::limit(strip_tags((string) $tag->description), 80) ?: '—') . '</span>',
                'slug' => '<code class="small text-secondary">' . e($tag->slug) . '</code>',
                'count' => '<a href="' . e($postsUrl) . '" class="badge bg-warning-subtle text-dark border border-warning-subtle text-decoration-none px-2 py-1">' . (int) $tag->count . '</a>',
                'actions' => '<div class="btn-group btn-group-sm">'
                    . '<a href="' . e($postsUrl) . '" class="btn btn-outline-secondary" title="View Posts"><i class="fas fa-eye"></i></a>'
                    . '<a href="' . e($editUrl) . '" class="btn btn-outline-primary" title="Edit Tag"><i class="fas fa-pen"></i></a>'
                    . '<form method="POST" action="' . e($delUrl) . '" class="d-inline" data-confirm="Delete tag #' . e($tag->name) . '?">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<input type="hidden" name="_method" value="DELETE">'
                    . '<button type="submit" class="btn btn-outline-danger" title="Delete Tag"><i class="fas fa-trash"></i></button></form></div>',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    public function storeTag(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:1000',
        ]);

        $name = trim($request->input('name'));
        $slug = Str::slug($request->input('slug') ?: $name);

        $existing = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'post_tag')
            ->where('t.slug', $slug)
            ->first();

        if ($existing) {
            return redirect()->route('admin.news.tags')
                ->with('ok', "Tag \"{$name}\" already exists.");
        }

        $termRow = DB::table('iassw_terms')->where('slug', $slug)->first();
        $termId = $termRow ? $termRow->term_id : DB::table('iassw_terms')->insertGetId([
            'name' => $name,
            'slug' => $slug,
            'term_group' => 0,
        ]);

        DB::table('iassw_term_taxonomy')->insert([
            'term_id' => $termId,
            'taxonomy' => 'post_tag',
            'description' => (string) $request->input('description', ''),
            'parent' => 0,
            'count' => 0,
        ]);

        return redirect()->route('admin.news.tags')
            ->with('ok', "Tag \"{$name}\" created successfully!");
    }

    public function updateTag(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:1000',
        ]);

        $name = trim($request->input('name'));
        $slug = Str::slug($request->input('slug') ?: $name);

        DB::table('iassw_terms')->where('term_id', (int) $id)->update([
            'name' => $name,
            'slug' => $slug,
        ]);

        DB::table('iassw_term_taxonomy')
            ->where('term_id', (int) $id)
            ->where('taxonomy', 'post_tag')
            ->update([
                'description' => (string) $request->input('description', ''),
            ]);

        return redirect()->route('admin.news.tags')
            ->with('ok', "Tag \"{$name}\" updated successfully!");
    }

    public function destroyTag($id)
    {
        $tt = DB::table('iassw_term_taxonomy')
            ->where('term_id', (int) $id)
            ->where('taxonomy', 'post_tag')
            ->first();

        if ($tt) {
            DB::table('iassw_term_relationships')->where('term_taxonomy_id', $tt->term_taxonomy_id)->delete();
            DB::table('iassw_term_taxonomy')->where('term_taxonomy_id', $tt->term_taxonomy_id)->delete();
        }

        $otherTax = DB::table('iassw_term_taxonomy')->where('term_id', (int) $id)->exists();
        if (!$otherTax) {
            DB::table('iassw_terms')->where('term_id', (int) $id)->delete();
        }

        return redirect()->route('admin.news.tags')
            ->with('ok', 'Tag deleted successfully.');
    }

    /**
     * Handle direct Image / PDF / Document uploads from the Rich Text Editor (CKEditor & Add Media button).
     */
    public function uploadEditorMedia(Request $request)
    {
        $file = $request->file('upload') ?: $request->file('media_file');
        if (!$file || !$file->isValid()) {
            return response()->json([
                'uploaded' => 0,
                'error' => ['message' => 'No valid file uploaded.'],
            ], 422);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        $allowedImages = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        $allowedDocs = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip'];

        if (!in_array($ext, array_merge($allowedImages, $allowedDocs), true)) {
            return response()->json([
                'uploaded' => 0,
                'error' => ['message' => 'Unsupported file type. Allowed: Images, PDF, DOC, PPT, XLS, ZIP.'],
            ], 422);
        }

        $origBase = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'media';
        $filename = time() . '-' . $origBase . '.' . $ext;
        $isImage = in_array($ext, $allowedImages, true);

        if ($isImage) {
            $path = $file->storeAs('news-images', $filename, 'public');
            $url = asset('storage/' . $path);
        } else {
            if (!is_dir(public_path('documents'))) {
                mkdir(public_path('documents'), 0755, true);
            }
            $file->move(public_path('documents'), $filename);
            $url = asset('documents/' . $filename);
        }

        // Support CKEditor 4 classic dialog callback if CKEditorFuncNum is present
        if ($request->filled('CKEditorFuncNum')) {
            $funcNum = (int) $request->input('CKEditorFuncNum');
            $safeUrl = addslashes($url);
            return response(
                "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction({$funcNum}, '{$safeUrl}', '');</script>",
                200,
                ['Content-Type' => 'text/html; charset=utf-8']
            );
        }

        return response()->json([
            'uploaded' => 1,
            'fileName' => $file->getClientOriginalName(),
            'url' => $url,
            'is_image' => $isImage,
            'ext' => strtoupper($ext),
        ]);
    }

    /* =========================================================================
     * INTERNAL HELPERS FOR UNIFIED SYNC
     * ========================================================================= */

    /**
     * Resolve category term_taxonomy_ids from request + new_category.
     */
    protected function resolveCategoriesForPost(Request $request, ?string $sectionType = null): array
    {
        $selectedCategories = $request->input('categories', []);

        // 1. Optional new category creation (with optional parent category for multi-level hierarchy)
        if ($request->filled('new_category')) {
            $newCatName = trim($request->input('new_category'));
            $newCatSlug = Str::slug($newCatName);
            $newCatParent = max(0, (int) $request->input('new_category_parent', 0));

            $existing = DB::table('iassw_terms as t')
                ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
                ->where('tt.taxonomy', 'category')
                ->where('t.slug', $newCatSlug)
                ->select('tt.term_taxonomy_id')
                ->first();

            if ($existing) {
                $selectedCategories[] = (int) $existing->term_taxonomy_id;
            } else {
                $termRow = DB::table('iassw_terms')->where('slug', $newCatSlug)->first();
                $newTermId = $termRow ? $termRow->term_id : DB::table('iassw_terms')->insertGetId([
                    'name' => $newCatName,
                    'slug' => $newCatSlug,
                    'term_group' => 0,
                ]);

                $newTtId = DB::table('iassw_term_taxonomy')->insertGetId([
                    'term_id' => $newTermId,
                    'taxonomy' => 'category',
                    'description' => '',
                    'parent' => $newCatParent,
                    'count' => 0,
                ]);

                $selectedCategories[] = (int) $newTtId;
            }
        }

        // 2. If no category was selected at all, default to 'news' ('News and Updates')
        if (empty($selectedCategories)) {
            $defaultCatTtId = DB::table('iassw_terms as t')
                ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
                ->where('tt.taxonomy', 'category')
                ->where('t.slug', 'news')
                ->value('tt.term_taxonomy_id');
            if ($defaultCatTtId) {
                $selectedCategories[] = (int) $defaultCatTtId;
            }
        }

        // 3. Sync with Members Zone category when access_level is 'members' or 'public'
        $membersZoneTtId = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'category')
            ->where('t.slug', 'members-zone')
            ->value('tt.term_taxonomy_id');

        if ($membersZoneTtId) {
            if ($request->input('access_level') === 'members') {
                $selectedCategories[] = (int) $membersZoneTtId;
            } elseif ($request->input('access_level') === 'public') {
                $selectedCategories = array_diff($selectedCategories, [(int) $membersZoneTtId]);
            }
        }

        return array_values(array_unique(array_filter(array_map('intval', $selectedCategories))));
    }

    /**
     * Automatically detect the target section ('news', 'resource', 'newsletter', etc.) from selected categories.
     */
    protected function detectSectionTypeFromCategories(array $termTaxonomyIds, ?string $fallbackSection = null): string
    {
        if (empty($termTaxonomyIds)) {
            return $fallbackSection ?: 'news';
        }

        $tree = $this->getHierarchicalCategories();
        $byTermId = $tree->keyBy('term_id');
        $selectedNodes = $tree->whereIn('term_taxonomy_id', $termTaxonomyIds);

        $slugsWithAncestors = [];
        foreach ($selectedNodes as $node) {
            $slugsWithAncestors[] = $node->slug;
            $curr = $node;
            $guard = 0;
            while (!empty($curr->parent) && isset($byTermId[$curr->parent]) && $guard < 10) {
                $curr = $byTermId[$curr->parent];
                $slugsWithAncestors[] = $curr->slug;
                $guard++;
            }
        }

        $slugs = array_unique($slugsWithAncestors);

        if (array_intersect($slugs, ['resources', 'global-documents', 'publications', 'education', 'research'])) {
            return 'resource';
        }
        if (array_intersect($slugs, ['newsletter', 'iassw-un-ny-newsletters'])) {
            return 'news';
        }
        if (in_array('presidents-update', $slugs, true)) {
            return 'presidents-update';
        }
        if (array_intersect($slugs, ['events-calendar', 'workshops'])) {
            return 'events-calendar';
        }
        if (array_intersect($slugs, ['conferences', 'iswed2021'])) {
            return 'conferences';
        }
        if (array_intersect($slugs, ['world-social-work-day', 'wswd-2021', 'wswd2023', 'wdwd2022'])) {
            return 'world-social-work-day';
        }
        if (in_array('in-the-news', $slugs, true)) {
            return 'in-the-news';
        }
        if (in_array('announcements', $slugs, true)) {
            return 'announcements';
        }

        return $fallbackSection ?: 'news';
    }

    /**
     * Enrich post_content with uploaded document link or YouTube/external URL so frontend templates render them.
     */
    protected function enrichContentWithAttachments(string $html, ?string $docUrl, ?string $extUrl, string $title): string
    {
        // Clean accidental mid-sentence hard line breaks commonly pasted from PDFs
        if ($html !== '' && stripos($html, '<br') !== false) {
            // Rejoin hyphenated wraps like "high-<br />quality" or "CASWE-<br />ACFTS"
            $html = preg_replace('/([A-Za-z])-\s*<br\s*\/?>\s*([A-Za-z])/u', '$1-$2', $html);
            // Rejoin mid-sentence PDF line wraps (non-terminal char followed by <br> and lowercase/punctuation continuation)
            $html = preg_replace('/([^.!?:;>\n])\s*<br\s*\/?>\s*([a-z(,&])/u', '$1 $2', $html);
            // Remove trailing <br> + &nbsp; at the end of paragraphs
            $html = preg_replace('/(?:<br\s*\/?>|\s|&nbsp;|\xC2\xA0)+<\/p>/iu', '</p>', $html);
        }

        if (!empty($docUrl) && !str_contains($html, $docUrl)) {
            $safeTitle = e($title ?: 'Download Official Document');
            $html .= "\n" . '<p class="iassw-attached-doc"><a href="' . e($docUrl) . '" target="_blank" rel="noopener">📄 ' . $safeTitle . ' (Download Document)</a></p>';
        }

        if (!empty($extUrl) && !str_contains($html, $extUrl)) {
            if (preg_match('/(?:youtube\.com\/(?:embed\/|watch\?v=)|youtu\.be\/)([a-zA-Z0-9_\-]{11})/i', $extUrl, $m)) {
                $videoId = $m[1];
                if (!str_contains($html, $videoId)) {
                    $html = '<div class="iassw-video-embed"><iframe width="560" height="315" src="https://www.youtube.com/embed/' . $videoId . '" frameborder="0" allowfullscreen></iframe></div>' . "\n" . $html;
                }
            } else {
                $html .= "\n" . '<p class="iassw-external-link"><a href="' . e($extUrl) . '" target="_blank" rel="noopener">🔗 Access External Resource / Link</a></p>';
            }
        }

        return $html;
    }

    /**
     * Automatically sync the post to the `contents` table (`App\Models\Content`) so legacy & CMS sections stay in sync.
     */
    protected function syncPostToCmsTable(WpPost $post, string $sectionType, ?string $docUrl, ?string $extUrl): void
    {
        $sectionOptions = self::getSectionOptions();
        $cmsType = $sectionOptions[$sectionType]['cms_type'] ?? 'news';
        $isPublished = ($post->post_status === 'publish');
        $dateFormatted = $post->post_date ? $post->post_date->format('d/m/y') : now()->format('d/m/y');
        $yearStr = $post->post_date ? $post->post_date->format('Y') : now()->format('Y');

        $payload = [];
        switch ($cmsType) {
            case 'resource':
                $resCats = self::getResourceCategories();
                $resCatSlug = $post->resource_category;
                $resCatLabel = $resCats[$resCatSlug] ?? 'Research Report';
                $payload = [
                    'type' => $resCatLabel,
                    'title' => $post->clean_title,
                    'meta' => $yearStr . ' • Global • ' . ($docUrl ? 'PDF Document' : 'Resource'),
                    'text' => $post->clean_excerpt,
                    'url' => $docUrl ?: ($extUrl ?: url('/resources/' . $post->ID)),
                ];
                break;

            case 'president_update':
                $payload = [
                    'tag' => $sectionType === 'newsletter' ? 'Official Newsletter' : 'From the Office of the President',
                    'edition_tag' => 'Latest Edition',
                    'title' => $post->clean_title,
                    'date' => $dateFormatted,
                    'author' => 'Prof. Antoinette Lombard',
                    'text' => $post->clean_excerpt,
                    'excerpt' => $post->clean_excerpt,
                    'pdf_url' => $docUrl ?: '',
                    'link_text' => 'Read Full Message →',
                    'url' => url('/news/' . ($post->post_name ?: $post->ID)),
                    'is_latest' => $isPublished,
                ];
                break;

            case 'event':
                $post->loadMissing('meta');
                $evType = trim((string) ($post->getMeta('_event_type') ?: 'Webinar'));
                $evDateRaw = trim((string) $post->getMeta('_event_date', ''));
                $evCarbon = null;
                if ($evDateRaw !== '') {
                    try {
                        $evCarbon = Carbon::parse($evDateRaw);
                    } catch (\Throwable $e) {
                        $evCarbon = null;
                    }
                }
                if (!$evCarbon) {
                    $evCarbon = $post->post_date ? Carbon::parse($post->post_date) : now();
                }
                $evTime = trim((string) $post->getMeta('_event_time', ''));
                $evMode = trim((string) ($post->getMeta('_event_mode') ?: 'Global / Virtual'));
                $evNote = trim((string) ($post->getMeta('_event_note') ?: 'Registration Open'));
                $evUrl = trim((string) ($post->getMeta('_event_url') ?: ($extUrl ?: url('/news/' . ($post->post_name ?: $post->ID)))));

                $payload = [
                    'type' => $evType,
                    'title' => $post->clean_title,
                    'month' => strtoupper($evCarbon->format('M')),
                    'day' => $evCarbon->format('d'),
                    'year' => $evCarbon->format('Y'),
                    'time' => $evTime,
                    'mode' => $evMode,
                    'date' => $evCarbon->format('d/m/y'),
                    'location' => $evMode,
                    'text' => $post->clean_excerpt,
                    'note' => $evNote,
                    'status' => $evNote,
                    'url' => $evUrl,
                    'image' => $post->thumbnail_url ?: '',
                ];
                break;

            case 'press':
                $payload = [
                    'tag' => 'Press & Media',
                    'date' => $dateFormatted,
                    'title' => $post->clean_title,
                    'text' => $post->clean_excerpt,
                    'link_text' => 'Read Full Article →',
                    'url' => $extUrl ?: url('/news/' . $post->ID),
                ];
                break;

            case 'conference':
                $payload = [
                    'badge' => 'Global Gathering • ' . $yearStr,
                    'title' => $post->clean_title,
                    'meta' => '📅 ' . $dateFormatted . ' | 📍 Global',
                    'theme' => $post->clean_excerpt,
                    'text' => Str::limit(strip_tags((string) $post->post_content), 260),
                    'btn1_text' => 'View Conference Details',
                    'btn1_url' => $extUrl ?: url('/news/' . $post->ID),
                    'btn2_text' => 'Download Brochure',
                    'btn2_url' => $docUrl ?: url('/news/' . $post->ID),
                ];
                break;

            default:
                $payload = [
                    'tag' => $post->primary_category,
                    'tag_color' => 'blue',
                    'date' => $dateFormatted,
                    'title' => $post->clean_title,
                    'excerpt' => $post->clean_excerpt,
                    'featured' => false,
                    'image' => $post->thumbnail_url ?: 'images/news-1.svg',
                ];
                break;
        }

        $syncedId = $post->getMeta('_synced_content_id');
        $cmsRecord = $syncedId ? Content::find($syncedId) : null;

        $payload['access_level'] = $post->access_level;
        $payload['is_members_only'] = $post->is_members_only;
        $payload['wp_post_id'] = $post->ID;

        if ($cmsType === 'president_update' && $isPublished) {
            Content::where('type', 'president_update')
                ->when($cmsRecord, fn($q) => $q->where('id', '!=', $cmsRecord->id))
                ->get()
                ->each(function (Content $old) {
                    $d = is_array($old->data) ? $old->data : [];
                    if (!empty($d['is_latest'])) {
                        $d['is_latest'] = false;
                        $old->update(['data' => $d, 'sort' => max(1, (int) $old->sort)]);
                    }
                });
        }

        if ($cmsRecord) {
            $cmsRecord->update([
                'type' => $cmsType,
                'sort' => ($cmsType === 'president_update' && $isPublished) ? 0 : $cmsRecord->sort,
                'data' => $payload,
                'published' => $isPublished,
                'published_at' => $post->post_date ?? now(),
            ]);
        } else {
            $newCms = Content::create([
                'type' => $cmsType,
                'sort' => ($cmsType === 'president_update' && $isPublished) ? 0 : 1,
                'data' => $payload,
                'published' => $isPublished,
                'published_at' => $post->post_date ?? now(),
            ]);
            $post->setMeta('_synced_content_id', (string) $newCms->id);
        }
    }
}
