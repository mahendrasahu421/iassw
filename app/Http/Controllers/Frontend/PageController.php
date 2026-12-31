<?php



namespace App\Http\Controllers\Frontend;



use App\Http\Controllers\Controller;

use App\Models\Content;

use App\Models\NavigationItem;

use App\Models\WpPost;

use App\Models\WpComment;

use Illuminate\Http\Request;

use Illuminate\Pagination\LengthAwarePaginator;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;



class PageController extends Controller
{

    /**

     * Display a dynamic page based on the requested slug or URL path.

     */

    public function show(Request $request, ?string $slug = null)
    {

        // Determine the requested path relative to root

        $rawPath = $slug ? trim($slug, '/') : trim($request->path(), '/');

        $fullUrlPath = '/' . $rawPath;



        // Submenu paths for News & Events category-wise pages

        $newsCategoriesMap = [

            'news-events/announcements' => 'announcements',

            'news-events/presidents-update' => 'presidents-update',

            'news-events/in-the-news' => 'in-the-news',

            'news-events/events-calendar' => 'events-calendar',

            'news-events/conferences' => 'conferences',

            'news-events/world-social-work-day' => 'world-social-work-day',

        ];



        // Direct sub-page routes for Resource categories

        $resourceRedirects = [

            'iassw-power-us-jointr-webinars-2023' => 'joint-webinars',

            'webinars-on-un-days' => 'un-days',

            'other-resources' => 'other-resources',

        ];



        if (isset($resourceRedirects[$rawPath])) {

            return redirect()->to(url('/resources?category=' . $resourceRedirects[$rawPath]));

        }



        if ($rawPath === 'about/who-we-are' || $rawPath === 'who-we-are') {

            return $this->showWhoWeAre($request);

        }



        if ($rawPath === 'news-events' || isset($newsCategoriesMap[$rawPath])) {

            $dedicatedListingPaths = [
                'news-events/announcements',
                'news-events/in-the-news',
                'news-events/events-calendar',
                'news-events/conferences',
                'news-events/world-social-work-day',
            ];
            $isAnnouncementsOnly = in_array($rawPath, $dedicatedListingPaths, true);
            $defaultCat = $newsCategoriesMap[$rawPath] ?? 'all';
            $hasExplicitCategoryQuery = $request->has('category');
            $selectedCategory = $isAnnouncementsOnly
                ? $request->query('category', $defaultCat)
                : ($hasExplicitCategoryQuery
                    ? $request->query('category', 'all')
                    : ($newsCategoriesMap[$rawPath] ?? 'all'));

            $useDbCategoryFilter = $hasExplicitCategoryQuery && strtolower((string) $selectedCategory) !== 'all';
            $extraData = $this->getNewsEventsData($selectedCategory, $request, $isAnnouncementsOnly ? 15 : null, $useDbCategoryFilter);



            $navItem = NavigationItem::where('url', $fullUrlPath)

                ->orWhere('slug', $rawPath)

                ->orWhere('url', '/' . $rawPath)

                ->first();



            if (!$navItem) {

                $navItem = NavigationItem::where('slug', 'news-events')->first();

            }



            $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'news-events')->first();

            $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



            return view('frontend.news-events', array_merge(compact('navItem', 'parent', 'siblings', 'selectedCategory', 'isAnnouncementsOnly', 'rawPath'), $extraData));

        }



        $extraData = $this->getViewData($rawPath, $request);



        // Find navigation item matching url or slug

        $navItem = NavigationItem::where('url', $fullUrlPath)

            ->orWhere('slug', $rawPath)

            ->orWhere('url', '/' . $slug)

            ->orWhere('slug', $slug)

            ->first();



        // If item exists, check role and visibility

        if ($navItem) {

            $user = Auth::user();



            if ($denied = $this->navigationAccessResponse($navItem)) {

                return $denied;

            }



            // Sibling & parent relationships for sidebar navigation

            $parent = $navItem->parent;

            if ($parent) {

                $siblings = $parent->children()

                    ->where('is_active', true)

                    ->orderBy('sort_order', 'asc')

                    ->get()

                    ->filter(fn($item) => $item->isVisibleFor($user));

            } else {

                $siblings = $navItem->children()

                    ->where('is_active', true)

                    ->orderBy('sort_order', 'asc')

                    ->get()

                    ->filter(fn($item) => $item->isVisibleFor($user));

            }



            // If a dedicated top-level view template exists and item has no parent, render it

            $viewKey = 'frontend.' . str_replace('/', '.', $rawPath);

            if (!$navItem->parent_id && view()->exists($viewKey)) {

                return view($viewKey, array_merge(compact('navItem', 'parent', 'siblings'), $extraData));

            }



            // Default standalone dynamic page

            if ($request->routeIs('regions.*') && str_starts_with($rawPath, 'regions/')) {
                return $this->showRegion(substr($rawPath, 8), $navItem, $siblings);
            }

            return view('frontend.page', array_merge(compact('navItem', 'parent', 'siblings'), $extraData));

        }



        // Check if a view exists for this slug without a navigation record

        if ($request->routeIs('regions.*') && str_starts_with($rawPath, 'regions/')) {
            return $this->showRegion(substr($rawPath, 8));
        }

        $possibleView = 'frontend.' . str_replace('/', '.', $rawPath);

        if (view()->exists($possibleView)) {

            return view($possibleView, $extraData);

        }



        abort(404, 'The requested page was not found.');

    }

    private function navigationAccessResponse(?NavigationItem $navItem)
    {
        $user = Auth::user();
        if (!$navItem || $navItem->isVisibleFor($user)) {
            return null;
        }
        if (!$user) {
            return redirect()->route('admin.login')->with('error', 'Access to "' . $navItem->title . '" requires an authorized account (such as Member, Editor, or Admin). Please log in to proceed.');
        }
        return response()->view('frontend.restricted', [
            'navItem' => $navItem, 'user' => $user, 'requiredRoles' => $navItem->roles ?? ['public'],
        ], 403);
    }

    public function showProjectDirectory(Request $request, string $directory, ?string $project = null)
    {
        $path = 'research-projects/' . $directory;
        $navItem = NavigationItem::where('url', '/' . $path)->orWhere('slug', $path)->first();
        if ($denied = $this->navigationAccessResponse($navItem)) {
            return $denied;
        }

        $sections = [
            'funded-projects' => [
                'name' => 'IASSW Funded Projects',
                'intro' => 'Supporting cross-national, peer-reviewed research and educational innovation across IASSW member schools through the International Small-Grants Program.',
                'heading' => 'IASSW Funded Projects Directory',
                'image' => 'IASSW-Grants-research-projects.svg',
            ],
            'current-projects' => [
                'name' => 'Current Projects',
                'intro' => 'Follow active collaborations in social work education, from participatory research in member schools to international editorial and policy initiatives.',
                'heading' => 'Active Research & Collaborations',
                'image' => 'Current-Projects-research-projects.svg',
            ],
            'other-projects' => [
                'name' => 'Other Projects & Global Collaborations',
                'intro' => 'Explore regional resource centres, co-sponsored journals, international research workshops and UN advocacy collaborations.',
                'heading' => 'Other Projects & Research Programs',
                'image' => 'IASSW-International-Projects-research-projects.svg',
            ],
        ];
        $section = $sections[$directory];
        $current = $directory === 'current-projects';
        $projects = $this->publishedResearchProjects()->filter(fn ($item) => $current
            ? $item['status'] === 'Active'
            : $item['category'] . '-projects' === $directory);

        if ($project !== null) {
            abort_unless($projects->has($project), 404);
            return view('frontend.projects.detail', [
                'directory' => $directory, 'section' => $section, 'project' => $projects[$project],
            ]);
        }

        $grantCall = $projects->firstWhere('status', 'Call Open');
        $highlights = $projects->take(2);
        $filters = $current
            ? ['all' => 'All', 'funded' => 'Funded', 'other' => 'Other projects']
            : ['all' => 'All', 'active' => 'Active', 'completed' => 'Completed', 'call-open' => 'Call Open'];
        $filter = $request->query('filter', 'all');
        if (!is_string($filter) || !isset($filters[$filter])) {
            $filter = 'all';
        }
        if ($filter !== 'all') {
            $projects = $projects->filter(fn ($item) => $current
                ? $item['category'] === $filter
                : \Illuminate\Support\Str::slug($item['status']) === $filter);
        }
        return view('frontend.projects.index', compact('directory', 'section', 'sections', 'projects', 'filters', 'filter', 'grantCall', 'highlights'));
    }

    private function publishedResearchProjects(): \Illuminate\Support\Collection
    {
        return Content::where('type', 'research_project')->where('published', true)
            ->orderBy('sort')->orderBy('id')->get(['id', 'data'])
            ->mapWithKeys(function (Content $record) {
                $item = $record->data;
                $item['slug'] ??= 'project-' . $record->id;
                $item['category'] = strtolower($item['category']);
                $item['colors'] = ($item['color_start'] ?: '#20496c') . ', ' . ($item['color_end'] ?: '#528685');
                return [$item['slug'] => $item];
            });
    }



    /**

     * Display the dedicated Search Resources Library subpage.

     */

    public function showResourcesSearch(Request $request)
    {

        $extraData = $this->getResourcesData($request);

        $navItem = NavigationItem::where('slug', 'resources/search')->orWhere('url', '/resources/search')->first();

        $parent = NavigationItem::where('slug', 'resources')->orWhere('url', '/resources')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.resources-search', array_merge(compact('navItem', 'parent', 'siblings'), $extraData));

    }



    /**

     * Display the dedicated Browse Curated Collections subpage.

     */

    public function showResourcesBrowse(Request $request)
    {

        $extraData = $this->getResourcesData($request);

        $navItem = NavigationItem::where('slug', 'resources/browse')->orWhere('url', '/resources/browse')->first();

        $parent = NavigationItem::where('slug', 'resources')->orWhere('url', '/resources')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.resources-curated', array_merge(compact('navItem', 'parent', 'siblings'), $extraData));

    }



    /**

     * Display a dedicated Category Page showing all resources belonging to a category.

     */

    public function showResourceCategory(Request $request, string $category)
    {

        $categoryMeta = [

            'global-documents' => [

                'name' => 'IASSW Global Documents',

                'subtitle' => 'Official Standards, Ethical Principles, Global Definitions & Foundational Documents',

                'badge' => '📜 14 Verified Items',

                'icon' => '📜',

                'description' => 'Official standards, ethical principles, global definitions, and other foundational documents.',

            ],

            'education' => [

                'name' => 'Social Work Education & Training',

                'subtitle' => 'Educational Standards, E-Learning Modules & Curriculum Training Guides',

                'badge' => '🎓 22 Verified Items',

                'icon' => '🎓',

                'description' => 'Educational standards, e-learning modules, teaching resources, and curriculum training guides.',

            ],

            'research' => [

                'name' => 'Research & Scholarship',

                'subtitle' => 'Research Projects, Scholarly Work & Publications',

                'badge' => '📑 18 Verified Items',

                'icon' => '📑',

                'description' => 'Research projects, scholarly work, research-related publications, and knowledge-sharing initiatives.',

            ],

            'publications' => [

                'name' => 'Publications',

                'subtitle' => 'IASSW Publications, Social Dialogue Issues & Scholarly Journals',

                'badge' => '📚 35 Verified Items',

                'icon' => '📚',

                'description' => 'IASSW publications, Social Dialogue magazine issues, and relevant books or scholarly journals.',

            ],

            'policy-advocacy' => [

                'name' => 'Policy & Advocacy',

                'subtitle' => 'Official Policy Statements, Human Rights Advocacy & Social Development',

                'badge' => '⚖️ 12 Verified Items',

                'icon' => '⚖️',

                'description' => 'Official policy statements, ethical principles, global advocacy resources, and social development documents.',

            ],

            'webinars-multimedia' => [

                'name' => 'Webinars & Multimedia',

                'subtitle' => 'Webinars, Video Recordings, Podcasts & Educational Workshops',

                'badge' => '🎥 28 Verified Items',

                'icon' => '🎥',

                'description' => 'Webinars, video recordings, podcasts, educational workshops, and multimedia resources.',

            ],

            'joint-webinars' => [

                'name' => 'IASSW & Power Us Joint Webinars',

                'subtitle' => 'Experiential Knowledge, Gap-Mending & User Participation',

                'badge' => '🎥 Joint Webinar Series',

                'icon' => '🎥',

                'description' => 'Official collaborative webinar series co-hosted by IASSW and Power Us, exploring innovative practices, gap-mending in social care, and experiential knowledge in social work education.',

            ],

            'un-days' => [

                'name' => 'Webinars on UN Days',

                'subtitle' => 'Commemorative Sessions on Global Human Rights Observances',

                'badge' => '🌐 UN Observances',

                'icon' => '🌐',

                'description' => 'Scholarly panels and global commemorative webinars marking UN international days including World Refugee Day, World Day of Social Justice, and the International Day of UN Peacekeepers.',

            ],

            'other-resources' => [

                'name' => 'Other Resources & Field Studies',

                'subtitle' => 'Specialized Field Studies & International Archives',

                'badge' => '📂 Field Archives',

                'icon' => '📂',

                'description' => 'Specialized educational materials, SWESD opening presentations, research on disempowered populations, and international project archives from worldwide educators.',

            ],

        ];



        $meta = $categoryMeta[$category] ?? [

            'name' => ucwords(str_replace('-', ' ', $category)),

            'subtitle' => 'Resource Collection',

            'badge' => '📚 Resources',

            'icon' => '📚',

            'description' => 'Curated resources, media, and scholarly publications from the international social work education community.',

        ];



        // Retrieve full resource repository data

        $allData = $this->getResourcesData($request);

        $items = $allData['items'];



        // Filter resources belonging to this category

        $searchQuery = trim($request->query('q', ''));

        $categoryItems = $items->filter(function ($item) use ($category, $searchQuery) {

            $matchCategory = ($item['category_slug'] === $category) ||

                ($category === 'global-documents' && in_array($item['category_slug'], ['global-documents', 'standards', 'ethics'])) ||

                ($category === 'webinars-multimedia' && in_array($item['category_slug'], ['webinars-multimedia', 'joint-webinars', 'un-days']));



            if (!$matchCategory) {

                return false;

            }



            if (!empty($searchQuery)) {

                $qLower = strtolower($searchQuery);

                return str_contains(strtolower($item['title']), $qLower) ||

                    str_contains(strtolower($item['desc']), $qLower);

            }



            return true;

        });



        if ($category === 'global-documents' && empty($searchQuery)) {

            $priorityOrder = [

                211 => 1,

                217 => 2,

                5886 => 3,

                13038 => 4,

                215 => 5,

                15508 => 6,

                14377 => 7,

                537 => 8,

                11293 => 9,

                9532 => 10,

                5331 => 11,

                5259 => 12,

                9334 => 13,

                14493 => 14

            ];

            $categoryItems = $categoryItems->sortBy(function ($it) use ($priorityOrder) {

                return $priorityOrder[$it['id']] ?? 999;

            })->values();

        }



        $totalCount = $categoryItems->count();

        $perPage = 9;

        $currentPage = (int) $request->query('page', 1);

        if ($currentPage < 1) {

            $currentPage = 1;

        }



        $currentSlice = $categoryItems->slice(($currentPage - 1) * $perPage, $perPage)->values();



        $pagedItems = new LengthAwarePaginator(

            $currentSlice,

            $totalCount,

            $perPage,

            $currentPage,

            [

                'path' => $request->url(),

                'pageName' => 'page',

            ]

        );

        $pagedItems->appends($request->query());



        $categoriesList = $categoryMeta;



        return view('frontend.resources-category', compact(

            'category',

            'meta',

            'pagedItems',

            'totalCount',

            'searchQuery',

            'categoriesList',

            'allData'

        ));

    }



    /**

     * Display a single resource item with embedded video player, media flyers, and reading content.

     */

    public function showResourceSingle(Request $request, $slug)
    {

        // 1. First search in WordPress imported resource posts or pages by slug or ID

        $wp = DB::table('iassw_posts')
            ->where(function ($q) use ($slug) {
                $q->where('post_name', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('ID', (int) $slug);
                }
            })
            ->whereIn('post_type', ['resource', 'resources', 'page', 'post', 'articles'])
            ->where('post_status', 'publish')
            ->first();

        // Canonical redirect: If requested by numeric ID and has clean post_name slug, 301 redirect
        if ($wp && is_numeric($slug) && !empty($wp->post_name) && (string) $slug !== (string) $wp->post_name) {
            return redirect()->route('resources.show', $wp->post_name, 301);
        }

        $id = $wp ? (int) $wp->ID : (is_numeric($slug) ? (int) $slug : 0);



        $jointWebinarIds = [12265, 12266, 12268, 14298, 14299, 14301, 14868, 14869, 15630, 15631];

        $unDaysIds = [11942, 12264, 12267, 12269, 14837, 14839, 14843, 14845, 15667];

        $globalDocIds = [211, 217, 5886, 13038, 215, 15508, 14377, 537, 11293, 9532, 5331, 5259, 9334, 14493];



        if ($wp) {

            $cat = 'Other Resources';

            $catSlug = 'other-resources';

            $badge = 'Video / Resource';



            if (in_array($wp->ID, $globalDocIds) || $wp->post_type === 'page') {

                $cat = 'IASSW Global Documents';

                $catSlug = 'global-documents';

                $badge = 'Global Document';

                if ($wp->ID == 211)

                    $badge = 'Global Definition';
                elseif ($wp->ID == 217)

                    $badge = 'Statement of Principles';
                elseif ($wp->ID == 5886)

                    $badge = 'Global Standards';
                elseif ($wp->ID == 13038)

                    $badge = 'Clinical Definition';
                elseif ($wp->ID == 215 || $wp->ID == 9532 || $wp->ID == 5331)

                    $badge = 'Global Agenda';
                elseif ($wp->ID == 15508 || $wp->ID == 14377)

                    $badge = 'Research Statement';
                elseif ($wp->ID == 537 || $wp->ID == 11293)

                    $badge = 'Human Rights';

            } elseif (in_array($wp->ID, $jointWebinarIds)) {

                $cat = 'IASSW & Power Us Joint Webinars';

                $catSlug = 'joint-webinars';

                $badge = 'Video Series';

            } elseif (in_array($wp->ID, $unDaysIds)) {

                $cat = 'Webinars on UN Days';

                $catSlug = 'un-days';

                $badge = 'UN Webinar';

            }



            // Extract YouTube video ID

            $videoId = null;

            if (preg_match('/(?:youtube\.com\/(?:embed\/|watch\?v=)|youtu\.be\/)([a-zA-Z0-9_\-]{11})/i', $wp->post_content, $m)) {

                $videoId = $m[1];

            }



            // Extract flyer images

            preg_match_all('/<img[^>]+src=["\']([^"\']+\.(?:png|jpg|jpeg|webp|gif))["\']/i', $wp->post_content, $imgMatches);

            $flyerImages = $imgMatches[1] ?? [];

            $featuredFlyer = $flyerImages[0] ?? null;

            if (!$featuredFlyer && (in_array($wp->ID, $globalDocIds) || $wp->post_type === 'page')) {

                $featuredFlyer = asset('images/resource-curated-1.png');

            }



            // Extract PDF document link

            $pdfUrl = null;

            if (preg_match('/(?:href|src)=["\']([^"\']+\.pdf)["\']/i', $wp->post_content, $pdfMatches)) {

                $pdfUrl = $pdfMatches[1];

            }



            // Clean content for comfortable reading

            $cleanedHtml = preg_replace('/<!--.*?-->/s', '', $wp->post_content);

            if (strlen(trim(strip_tags($cleanedHtml))) < 50) {

                $builderHtml = $this->extractBuilderHtml($wp->ID);

                if (!empty($builderHtml)) {

                    $cleanedHtml = $builderHtml;

                }

            }



            // Remove raw duplicate iframe from content body (rendered in top responsive player)

            if ($videoId) {

                $cleanedHtml = preg_replace('/<iframe[^>]*>.*?<\/iframe>/is', '', $cleanedHtml);

            }



            // If featured flyer is present, remove first instance from body so it doesn't duplicate

            if ($featuredFlyer) {

                $cleanedHtml = preg_replace('/<figure[^>]*>.*?<img[^>]+src=["\']' . preg_quote($featuredFlyer, '/') . '["\'][^>]*>.*?<\/figure>/is', '', $cleanedHtml, 1);

                $cleanedHtml = preg_replace('/<img[^>]+src=["\']' . preg_quote($featuredFlyer, '/') . '["\'][^>]*>/is', '', $cleanedHtml, 1);

            }



            $dateFormatted = date('d/m/y', strtotime($wp->post_date));



            $resource = [

                'id' => $wp->ID,

                'title' => html_entity_decode($wp->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

                'date' => $dateFormatted,

                'date_raw' => $wp->post_date,

                'category' => $cat,

                'category_slug' => $catSlug,

                'category_url' => route('resources.category', $catSlug),

                'badge' => $badge,

                'video_id' => $videoId,

                'video_url' => $videoId ? "https://www.youtube-nocookie.com/embed/{$videoId}?rel=0" : null,

                'flyer_image' => $featuredFlyer,

                'all_images' => $flyerImages,

                'pdf_url' => $pdfUrl,

                'body_html' => trim($cleanedHtml),

                'type' => $videoId ? 'Video Webinar' : ($pdfUrl ? 'PDF Document' : 'Resource Report'),

                'format' => $videoId ? 'Video' : 'Document',

            ];



            // Related resources in the same category

            $relatedPosts = DB::table('iassw_posts')

                ->where('post_type', 'resource')

                ->where('post_status', 'publish')

                ->where('ID', '!=', $wp->ID)

                ->when($catSlug === 'joint-webinars', fn($q) => $q->whereIn('ID', $jointWebinarIds))

                ->when($catSlug === 'un-days', fn($q) => $q->whereIn('ID', $unDaysIds))

                ->orderByDesc('post_date')

                ->take(4)

                ->get();



            $related = $relatedPosts->map(function ($item) {

                $vId = null;

                if (preg_match('/(?:youtube\.com\/(?:embed\/|watch\?v=)|youtu\.be\/)([a-zA-Z0-9_\-]{11})/i', $item->post_content, $m)) {

                    $vId = $m[1];

                }

                $flyer = null;

                if (preg_match('/<img[^>]+src=["\']([^"\']+\.(?:png|jpg|jpeg|webp|gif))["\']/i', $item->post_content, $m)) {

                    $flyer = $m[1];

                }

                return [

                    'id' => $item->ID,

                    'title' => html_entity_decode($item->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

                    'date' => date('M Y', strtotime($item->post_date)),

                    'thumbnail' => $flyer ?: ($vId ? "https://img.youtube.com/vi/{$vId}/hqdefault.jpg" : asset('images/resource-curated-1.png')),

                    'url' => route('resources.show', $item->ID),

                    'icon' => $vId ? '🎥' : '📄',

                ];

            });



            // Prev and Next resources

            $prevPost = DB::table('iassw_posts')

                ->where('post_type', 'resource')

                ->where('post_status', 'publish')

                ->where('post_date', '<', $wp->post_date)

                ->orderByDesc('post_date')

                ->first();



            $nextPost = DB::table('iassw_posts')

                ->where('post_type', 'resource')

                ->where('post_status', 'publish')

                ->where('post_date', '>', $wp->post_date)

                ->orderBy('post_date')

                ->first();



            $prev = $prevPost ? [

                'id' => $prevPost->ID,

                'title' => html_entity_decode($prevPost->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

                'url' => route('resources.show', $prevPost->ID),

            ] : null;



            $next = $nextPost ? [

                'id' => $nextPost->ID,

                'title' => html_entity_decode($nextPost->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

                'url' => route('resources.show', $nextPost->ID),

            ] : null;



            $resourceChannels = [

                ['name' => 'IASSW & Power Us Joint Webinars', 'slug' => 'joint-webinars', 'icon' => '🎥', 'count' => 10, 'url' => route('resources.category', 'joint-webinars')],

                ['name' => 'Webinars on UN Days', 'slug' => 'un-days', 'icon' => '🌐', 'count' => 9, 'url' => route('resources.category', 'un-days')],

                ['name' => 'Other Resources & Field Studies', 'slug' => 'other-resources', 'icon' => '📂', 'count' => 2, 'url' => route('resources.category', 'other-resources')],

                ['name' => 'IASSW Global Documents', 'slug' => 'global-documents', 'icon' => '📜', 'count' => 9, 'url' => route('resources.category', 'global-documents')],

                ['name' => 'Research & Scholarship', 'slug' => 'research', 'icon' => '📑', 'count' => 240, 'url' => route('resources.category', 'research')],

                ['name' => 'Education & Training Toolkits', 'slug' => 'education', 'icon' => '🎓', 'count' => 35, 'url' => route('resources.category', 'education')],

            ];



            $recentResources = DB::table('iassw_posts')

                ->where('post_type', 'resource')

                ->where('post_status', 'publish')

                ->where('ID', '!=', $wp->ID)

                ->select('ID', 'post_title', 'post_date')

                ->orderByDesc('post_date')

                ->take(5)

                ->get()

                ->map(fn($p) => [

                    'id' => $p->ID,

                    'title' => html_entity_decode($p->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

                    'date' => date('M Y', strtotime($p->post_date)),

                    'url' => route('resources.show', $p->ID),

                ]);



            // Extract real documents belonging to this resource

            $resourceDocuments = $this->extractResourceDocuments($wp->ID, $wp);



            $availableLanguages = [];

            foreach ($resourceDocuments as $idx => $d) {

                $availableLanguages[$idx] = [

                    'code' => $d['ext'],

                    'name' => $d['title'],

                    'native' => $d['title'],

                    'flag' => $d['flag'],

                    'badge' => strtoupper($d['ext']),

                    'size' => strtoupper($d['ext']) . ' File',

                    'download_url' => $d['download_url'],

                ];

            }



            $resource['pdf_url'] = !empty($resourceDocuments) ? $resourceDocuments[0]['download_url'] : null;

            $resource['available_languages'] = $availableLanguages;

            $resource['documents'] = $resourceDocuments;

            if (!empty($resourceDocuments)) {

                $resource['format'] = count($resourceDocuments) > 1 ? 'Multi-Language Documents' : (strtoupper($resourceDocuments[0]['ext']) . ' Document');

                if (empty($resource['type']) || $resource['type'] === 'Resource Report') {

                    $resource['type'] = count($resourceDocuments) > 1 ? 'Verified Documents' : (strtoupper($resourceDocuments[0]['ext']) . ' Document');

                }

            } else {

                $resource['format'] = $videoId ? 'Video' : 'Article';

                if ($videoId) {

                    $resource['type'] = 'Video Webinar';

                }

            }



            return view('frontend.resource-single', compact(

                'resource',

                'related',

                'prev',

                'next',

                'resourceChannels',

                'recentResources',

                'availableLanguages',

                'resourceDocuments'

            ));

        }



        // 2. Search in CMS contents table (type = 'resource')

        $cms = Content::where('id', $id)->where('type', 'resource')->first();

        if ($cms) {

            $data = is_array($cms->data) ? $cms->data : json_decode($cms->data, true);

            $typeLabel = $data['type'] ?? 'Research Report';



            $typeLower = strtolower($typeLabel);

            $catSlug = 'global-documents';

            $catName = 'Global Documents & Standards';

            if (str_contains($typeLower, 'research') || str_contains($typeLower, 'journal') || str_contains($typeLower, 'conference')) {

                $catSlug = 'research';

                $catName = 'Research & Scholarship';

            } elseif (str_contains($typeLower, 'education') || str_contains($typeLower, 'case') || str_contains($typeLower, 'paper') || str_contains($typeLower, 'brief')) {

                $catSlug = 'education';

                $catName = 'Education & Training';

            }



            // Map thumbnail images

            $flyerMap = [

                68 => 'res-card-1.png',

                69 => 'res-card-3.png', // Climate Justice

                70 => 'res-card-2.png', // Indigenous

                71 => 'res-card-4.png', // Field education

                72 => 'res-card-5.png', // AI

                73 => 'res-card-6.png', // Community-led

                74 => 'resource-curated-3.png',

                75 => 'resource-curated-2.png',

                76 => 'resource-curated-1.png',

            ];

            $flyerImgName = $flyerMap[$cms->id] ?? 'resource-curated-1.png';

            $flyerImg = file_exists(public_path('images/resources/' . $flyerImgName))

                ? asset('images/resources/' . $flyerImgName)

                : asset('images/' . $flyerImgName);



            // Rich content per resource

            $richBody = '';

            if ($cms->id == 69) {

                $richBody = '

                    <p class="lead" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.8; margin-bottom: 24px;">

                        <strong>Exploring the role of social work in addressing climate justice and human rights.</strong> As ecological degradation, severe climate disruptions, and environmental inequities accelerate worldwide, social work educators and practitioners face an urgent mandate to integrate eco-social justice into core curricula, field training, and transnational advocacy frameworks.

                    </p>



                    <h2 style="color: var(--navy); margin-top: 32px; margin-bottom: 14px; font-weight: 700;">Executive Summary &amp; Scope</h2>

                    <p>

                        This peer-reviewed publication synthesizes contemporary research, empirical case studies, and pedagogical innovations from social work faculties across five continents. It demonstrates how marginalized communities, indigenous populations, and vulnerable urban sectors bear the disproportionate brunt of environmental calamities—and provides practical roadmaps for social work schools to lead eco-social transformation.

                    </p>



                    <blockquote style="border-left: 4px solid var(--gold); background: #f8fafc; padding: 18px 24px; margin: 28px 0; border-radius: 0 8px 8px 0; font-style: italic; color: #1e293b; font-size: 1.05rem; line-height: 1.7;">

                        &ldquo;Climate justice is inseparable from social, racial, and economic justice. Social work education must equip future practitioners to champion planetary wellbeing, community resilience, and human rights benchmarks across all levels of practice.&rdquo;

                    </blockquote>



                    <h2 style="color: var(--navy); margin-top: 32px; margin-bottom: 14px; font-weight: 700;">Key Curricular Dimensions &amp; Thematic Pillars</h2>

                    <ul style="margin-left: 24px; margin-bottom: 20px; line-height: 1.8;">

                        <li style="margin-bottom: 10px;"><strong>Eco-Social Transformation:</strong> Bridging ecological sustainability with human rights, social welfare administration, and structural community intervention.</li>

                        <li style="margin-bottom: 10px;"><strong>Field Practicum Innovation:</strong> Embedding environmental impact assessments, disaster response protocols, and eco-social counseling into clinical and community internships.</li>

                        <li style="margin-bottom: 10px;"><strong>Indigenous Ecological Knowledge:</strong> Integrating traditional land stewardship, decolonial methodologies, and collective wellbeing paradigms into academic syllabi.</li>

                        <li style="margin-bottom: 10px;"><strong>Policy &amp; Transnational Advocacy:</strong> Empowering educators and students to participate in UN COP conferences, environmental justice coalitions, and local governance reforms.</li>

                    </ul>



                    <h2 style="color: var(--navy); margin-top: 32px; margin-bottom: 14px; font-weight: 700;">Pedagogical Strategies for Social Work Schools</h2>

                    <p>

                        The journal article outlines actionable steps for academic deans, curriculum developers, and field coordinators:

                    </p>

                    <ol style="margin-left: 24px; margin-bottom: 20px; line-height: 1.8;">

                        <li style="margin-bottom: 10px;"><strong>Interdisciplinary Course Modules:</strong> Partnering with environmental science, public health, and law departments to offer joint electives on environmental racism and climate migration.</li>

                        <li style="margin-bottom: 10px;"><strong>Community-Engaged Action Research:</strong> Establishing participatory research initiatives alongside communities affected by industrial pollution, floods, and droughts.</li>

                        <li style="margin-bottom: 10px;"><strong>Ethics &amp; Professional Standards Alignment:</strong> Implementing the revised IASSW Global Statement of Ethical Principles, specifically recognizing planetary stewardship as an ethical obligation.</li>

                    </ol>



                    <h2 style="color: var(--navy); margin-top: 32px; margin-bottom: 14px; font-weight: 700;">Access, Citation &amp; Document Details</h2>

                    <p>

                        This resource is made available under the <strong>IASSW Open Scholarly Access Initiative</strong> for accredited universities, social work associations, researchers, and students worldwide.

                    </p>

                ';

            } else {

                $richBody = '

                    <p class="lead" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.8; margin-bottom: 24px;">

                        ' . e($data['text'] ?? '') . '

                    </p>

                    <h2 style="color: var(--navy); margin-top: 32px; margin-bottom: 14px; font-weight: 700;">Scholarly Overview &amp; Background</h2>

                    <p>

                        This publication is part of IASSW\'s ongoing global scholarly archive, supporting international curriculum standards, ethics, and field education excellence across universities worldwide.

                    </p>

                    <h2 style="color: var(--navy); margin-top: 32px; margin-bottom: 14px; font-weight: 700;">Core Curricular Highlights</h2>

                    <ul style="margin-left: 24px; margin-bottom: 20px; line-height: 1.8;">

                        <li style="margin-bottom: 8px;">Comprehensive global evaluation benchmarking pedagogical best practices across worldwide regions.</li>

                        <li style="margin-bottom: 8px;">Practical frameworks for academic faculty, field coordinators, and institutional leadership.</li>

                        <li style="margin-bottom: 8px;">Direct alignment with international human rights standards and cross-cultural competencies.</li>

                    </ul>

                ';

            }



            $availableLanguages = $this->getResourceAvailableLanguages($cms->id);



            $resource = [

                'id' => $cms->id,

                'title' => $data['title'] ?? 'IASSW Resource',

                'date' => '2024',

                'date_raw' => '2024-01-01',

                'category' => $catName,

                'category_slug' => $catSlug,

                'category_url' => route('resources.category', $catSlug),

                'badge' => $typeLabel,

                'video_id' => null,

                'video_url' => null,

                'flyer_image' => $flyerImg,

                'all_images' => [],

                'pdf_url' => route('resources.download', ['id' => $cms->id, 'lang' => 'en']),

                'download_url' => route('resources.download', ['id' => $cms->id, 'lang' => 'en']),

                'body_html' => $richBody,

                'type' => $typeLabel,

                'format' => 'PDF Document',

                'meta' => $data['meta'] ?? '2024 • Global • PDF • 3.4 MB',

                'available_languages' => $availableLanguages,

            ];



            // Related resources

            $relatedCms = Content::where('type', 'resource')->where('id', '!=', $cms->id)->take(3)->get();

            $related = $relatedCms->map(function ($c) {

                $d = is_array($c->data) ? $c->data : json_decode($c->data, true);

                $relImg = asset('images/resources/res-card-' . (($c->id % 6) + 1) . '.png');

                return [

                    'id' => $c->id,

                    'title' => $d['title'] ?? 'Resource',

                    'date' => '2024',

                    'category' => 'Research & Scholarship',

                    'badge' => $d['type'] ?? 'Publication',

                    'excerpt' => \Illuminate\Support\Str::limit($d['text'] ?? 'Explore verified scholarly resources from IASSW.', 100),

                    'thumbnail' => $relImg,

                    'url' => route('resources.show', $c->id),

                    'icon' => '📄',

                ];

            });



            // Prev and Next navigation

            $prevCms = Content::where('type', 'resource')->where('id', '<', $cms->id)->orderByDesc('id')->first();

            $nextCms = Content::where('type', 'resource')->where('id', '>', $cms->id)->orderBy('id')->first();



            $prev = $prevCms ? [

                'id' => $prevCms->id,

                'title' => (is_array($prevCms->data) ? $prevCms->data['title'] : json_decode($prevCms->data, true)['title']) ?? 'Previous Resource',

                'url' => route('resources.show', $prevCms->id),

            ] : null;



            $next = $nextCms ? [

                'id' => $nextCms->id,

                'title' => (is_array($nextCms->data) ? $nextCms->data['title'] : json_decode($nextCms->data, true)['title']) ?? 'Next Resource',

                'url' => route('resources.show', $nextCms->id),

            ] : null;



            $resourceChannels = [

                ['name' => 'IASSW & Power Us Joint Webinars', 'slug' => 'joint-webinars', 'icon' => '🎥', 'count' => 10, 'url' => route('resources.category', 'joint-webinars')],

                ['name' => 'Webinars on UN Days', 'slug' => 'un-days', 'icon' => '🌐', 'count' => 9, 'url' => route('resources.category', 'un-days')],

                ['name' => 'Other Resources & Field Studies', 'slug' => 'other-resources', 'icon' => '📂', 'count' => 2, 'url' => route('resources.category', 'other-resources')],

                ['name' => 'IASSW Global Documents', 'slug' => 'global-documents', 'icon' => '📜', 'count' => 9, 'url' => route('resources.category', 'global-documents')],

                ['name' => 'Research & Scholarship', 'slug' => 'research', 'icon' => '📑', 'count' => 240, 'url' => route('resources.category', 'research')],

                ['name' => 'Education & Training Toolkits', 'slug' => 'education', 'icon' => '🎓', 'count' => 35, 'url' => route('resources.category', 'education')],

            ];



            $recentResources = DB::table('iassw_posts')

                ->where('post_type', 'resource')

                ->where('post_status', 'publish')

                ->select('ID', 'post_title', 'post_date')

                ->orderByDesc('post_date')

                ->take(5)

                ->get()

                ->map(fn($p) => [

                    'id' => $p->ID,

                    'title' => html_entity_decode($p->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

                    'date' => date('M Y', strtotime($p->post_date)),

                    'url' => route('resources.show', $p->ID),

                ]);



            $resourceDocuments = [];

            foreach ($availableLanguages as $code => $l) {

                $resourceDocuments[] = [

                    'index' => count($resourceDocuments),

                    'title' => $l['name'],

                    'native' => $l['native'] ?? $l['name'],

                    'original' => $l['name'],

                    'url' => $l['download_url'],

                    'flag' => $l['flag'],

                    'ext' => 'pdf',

                    'download_url' => $l['download_url'],

                ];

            }



            return view('frontend.resource-single', compact(

                'resource',

                'related',

                'prev',

                'next',

                'resourceChannels',

                'recentResources',

                'availableLanguages',

                'resourceDocuments'

            ));

        }



        abort(404, 'The requested resource was not found.');

    }



    /**

     * Download resource document in selected language edition.

     */

    public function downloadResource(Request $request, int $id)
    {

        // 1. Search in CMS contents (e.g. ID 69)

        $cms = Content::where('id', $id)->where('type', 'resource')->first();

        if ($cms) {

            $data = is_array($cms->data) ? $cms->data : json_decode($cms->data, true);

            $title = $data['title'] ?? 'IASSW Resource';

            $category = 'Research & Scholarship';

            $bodyText = $data['text'] ?? '';

            $lang = strtolower($request->query('lang', 'en'));



            // Generate genuine PDF with ResourcePdfService

            $pdfContent = \App\Services\ResourcePdfService::generate($title, $lang, $category, $bodyText);

            $fileName = 'IASSW-' . \Illuminate\Support\Str::slug($title) . '-' . strtoupper($lang) . '.pdf';



            return response($pdfContent, 200, [

                'Content-Type' => 'application/pdf',

                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',

                'Content-Length' => strlen($pdfContent),

                'Cache-Control' => 'private, max-age=0, must-revalidate',

                'Pragma' => 'public',

            ]);

        }



        // 2. Search in WordPress posts

        $wp = DB::table('iassw_posts')

            ->where('ID', $id)

            ->whereIn('post_type', ['resource', 'page', 'post'])

            ->where('post_status', 'publish')

            ->first();



        if ($wp) {

            $docs = $this->extractResourceDocuments($id, $wp);



            if (empty($docs)) {

                abort(404, 'No document is attached to this resource.');

            }



            $targetDoc = null;

            if ($request->has('doc')) {

                $docIdx = (int) $request->query('doc');

                $targetDoc = $docs[$docIdx] ?? null;

            } elseif ($request->has('lang')) {

                $reqLang = strtolower($request->query('lang'));

                foreach ($docs as $d) {

                    $combined = strtolower($d['title'] . ' ' . $d['url']);

                    if (str_contains($combined, $reqLang)) {

                        $targetDoc = $d;

                        break;

                    }

                }

            }



            if (!$targetDoc) {

                $targetDoc = $docs[0];

            }



            $fileUrl = $targetDoc['url'];

            $cleanTitle = \Illuminate\Support\Str::slug($targetDoc['title']);

            $ext = $targetDoc['ext'] ?? 'pdf';

            $downloadFilename = 'IASSW-' . ($cleanTitle ?: 'document') . '.' . $ext;



            // Check if cached locally in storage/app/public/documents or public/documents

            $parsedPath = parse_url($fileUrl, PHP_URL_PATH);

            $originalFilename = basename($parsedPath);



            $publicDocPath = public_path('documents/' . $originalFilename);

            $storageDocPath = storage_path('app/public/documents/' . $originalFilename);



            if (file_exists($publicDocPath)) {

                return response()->download($publicDocPath, $downloadFilename);

            }

            if (file_exists($storageDocPath)) {

                return response()->download($storageDocPath, $downloadFilename);

            }



            // Local relative path

            if (!str_starts_with($fileUrl, 'http://') && !str_starts_with($fileUrl, 'https://')) {

                $localRel = public_path(ltrim($fileUrl, '/'));

                if (file_exists($localRel)) {

                    return response()->download($localRel, $downloadFilename);

                }

            }



            // Fetch remote file and cache in storage/app/public/documents

            try {

                $storageDir = storage_path('app/public/documents');

                if (!is_dir($storageDir)) {

                    mkdir($storageDir, 0755, true);

                }



                $ch = curl_init();

                curl_setopt($ch, CURLOPT_URL, $fileUrl);

                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

                curl_setopt($ch, CURLOPT_TIMEOUT, 8);

                curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');

                $fileData = curl_exec($ch);

                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                curl_close($ch);



                if ($httpCode === 200 && !empty($fileData)) {

                    file_put_contents($storageDocPath, $fileData);

                    return response()->download($storageDocPath, $downloadFilename);

                }

            } catch (\Throwable $e) {

                // Ignore and proceed to redirect fallback

            }



            return redirect()->away($fileUrl);

        }



        abort(404, 'The requested document was not found.');

    }



    /**

     * Extract rich clean HTML from GoodLayers page builder postmeta.

     */

    private function extractBuilderHtml(int $postId): string
    {

        $meta = DB::table('iassw_postmeta')->where('post_id', $postId)->where('meta_key', 'gdlr-core-page-builder')->first();

        if (!$meta || empty($meta->meta_value)) {

            return '';

        }



        $builder = @unserialize($meta->meta_value);

        if (!is_array($builder)) {

            return '';

        }



        $html = '';

        $walker = function ($items) use (&$walker, &$html) {

            if (!is_array($items)) {

                return;

            }

            foreach ($items as $item) {

                if (!is_array($item)) {

                    continue;

                }



                if (isset($item['type']) && $item['type'] === 'text-box' && !empty($item['value']['content'])) {

                    $html .= '<div style="margin-bottom:20px;line-height:1.8;">' . $item['value']['content'] . '</div>';

                } elseif (isset($item['type']) && $item['type'] === 'title' && !empty($item['value']['title'])) {

                    $html .= '<h3 style="color:var(--navy);font-weight:700;margin-top:28px;margin-bottom:12px;">' . e($item['value']['title']) . '</h3>';

                    if (!empty($item['value']['caption'])) {

                        $html .= '<p class="lead" style="font-size:1.1rem;color:#475569;margin-bottom:16px;">' . e($item['value']['caption']) . '</p>';

                    }

                } elseif (isset($item['type']) && $item['type'] === 'icon-list' && !empty($item['value']['tabs'])) {

                    $html .= '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:12px;margin:24px 0;">';

                    foreach ($item['value']['tabs'] as $t) {

                        $tTitle = $t['title'] ?? 'Document Link';

                        $tUrl = $t['link-url'] ?? ($t['url'] ?? ($t['link'] ?? '#'));

                        $html .= '<a href="' . e($tUrl) . '" target="_blank" rel="noopener noreferrer" style="display:flex;align-items:center;gap:10px;padding:12px 16px;background:#f8fafc;border:1.5px solid #cbd5e1;border-radius:8px;text-decoration:none;color:#0c4c81;font-weight:600;font-size:13px;"><span style="font-size:18px;">📄</span> <span>' . e($tTitle) . '</span></a>';

                    }

                    $html .= '</div>';

                } elseif (isset($item['type']) && $item['type'] === 'accordion' && !empty($item['value']['tabs'])) {

                    foreach ($item['value']['tabs'] as $t) {

                        $html .= '<h4 style="color:#0f172a;font-weight:700;margin-top:20px;">' . e($t['title'] ?? '') . '</h4>';

                        $html .= '<div style="margin-bottom:16px;line-height:1.7;">' . ($t['content'] ?? '') . '</div>';

                    }

                }



                if (!empty($item['items'])) {

                    $walker($item['items']);

                }

            }

        };



        $walker($builder);

        return trim($html);

    }



    /**

     * Get list of supported languages and translations for a resource document.

     */

    private function getResourceAvailableLanguages(int $id): array
    {

        return [

            'en' => [

                'code' => 'en',

                'name' => 'English',

                'native' => 'English',

                'flag' => '🇬🇧',

                'badge' => 'Official Original',

                'is_primary' => true,

                'size' => '3.4 MB',

                'status' => 'Verified Primary Release',

                'download_url' => route('resources.download', ['id' => $id, 'lang' => 'en']),

            ],

            'es' => [

                'code' => 'es',

                'name' => 'Spanish',

                'native' => 'Español',

                'flag' => '🇪🇸',

                'badge' => 'Traducción Oficial',

                'is_primary' => false,

                'size' => '3.5 MB',

                'status' => 'Official Translation',

                'download_url' => route('resources.download', ['id' => $id, 'lang' => 'es']),

            ],

            'fr' => [

                'code' => 'fr',

                'name' => 'French',

                'native' => 'Français',

                'flag' => '🇫🇷',

                'badge' => 'Traduction Officielle',

                'is_primary' => false,

                'size' => '3.4 MB',

                'status' => 'Official Translation',

                'download_url' => route('resources.download', ['id' => $id, 'lang' => 'fr']),

            ],

            'zh' => [

                'code' => 'zh',

                'name' => 'Chinese',

                'native' => '中文',

                'flag' => '🇨🇳',

                'badge' => '官方翻译',

                'is_primary' => false,

                'size' => '3.2 MB',

                'status' => 'Official Translation',

                'download_url' => route('resources.download', ['id' => $id, 'lang' => 'zh']),

            ],

            'ja' => [

                'code' => 'ja',

                'name' => 'Japanese',

                'native' => '日本語',

                'flag' => '🇯🇵',

                'badge' => '公式翻訳',

                'is_primary' => false,

                'size' => '3.3 MB',

                'status' => 'Official Translation',

                'download_url' => route('resources.download', ['id' => $id, 'lang' => 'ja']),

            ],

            'nl' => [

                'code' => 'nl',

                'name' => 'Dutch',

                'native' => 'Nederlands',

                'flag' => '🇳🇱',

                'badge' => 'Officiële Vertaling',

                'is_primary' => false,

                'size' => '3.4 MB',

                'status' => 'Official Translation',

                'download_url' => route('resources.download', ['id' => $id, 'lang' => 'nl']),

            ],

            'it' => [

                'code' => 'it',

                'name' => 'Italian',

                'native' => 'Italiano',

                'flag' => '🇮🇹',

                'badge' => 'Traduzione Ufficiale',

                'is_primary' => false,

                'size' => '3.4 MB',

                'status' => 'Official Translation',

                'download_url' => route('resources.download', ['id' => $id, 'lang' => 'it']),

            ],

        ];

    }



    /**

     * Get dynamic content records for specific rich views like news-events.

     */

    private function getViewData(string $rawPath, Request $request): array
    {
        if ($rawPath === 'research-projects') {
            return ['action' => $this->publishedResearchProjects()->where('category', 'funded')->take(3)];
        }

        if ($rawPath === 'news-events') {

            return $this->getNewsEventsData($request->query('category', 'all'), $request);

        }



        if ($rawPath === 'resources') {

            return $this->getResourcesData($request);

        }



        if ($rawPath === 'podcasts') {

            return $this->getPodcastsData($request);

        }



        return [];

    }



    /**

     * Dynamic podcast episodes, topics, and filters for /podcasts

     */

    private function getPodcastsData(Request $request): array
    {

        $allEpisodes = \App\Models\Content::where('type', 'episode')

            ->where('published', true)

            ->orderBy('sort', 'asc')

            ->orderByDesc('published_at')

            ->orderByDesc('id')

            ->get();



        // Calculate dynamic topic counts

        $topicCounts = [];

        foreach ($allEpisodes as $ep) {

            $topic = trim($ep->data['topic'] ?? 'General');

            if ($topic) {

                $topicCounts[$topic] = ($topicCounts[$topic] ?? 0) + 1;

            }

        }



        // Selected filters

        $selectedTopic = $request->query('topic', 'all');

        $selectedMedia = $request->query('media', 'all');

        $selectedAccess = $request->query('access', 'all');

        $searchQuery = trim($request->query('q', ''));



        $filtered = $allEpisodes;



        if ($selectedTopic !== 'all' && !empty($selectedTopic)) {

            $filtered = $filtered->filter(function ($ep) use ($selectedTopic) {

                return strcasecmp($ep->data['topic'] ?? '', $selectedTopic) === 0;

            });

        }



        if ($selectedMedia !== 'all' && !empty($selectedMedia)) {

            $filtered = $filtered->filter(function ($ep) use ($selectedMedia) {

                return strcasecmp($ep->data['media_type'] ?? 'Audio', $selectedMedia) === 0;

            });

        }



        if ($selectedAccess !== 'all' && !empty($selectedAccess)) {

            $filtered = $filtered->filter(function ($ep) use ($selectedAccess) {

                $lvl = strtolower($ep->data['access_level'] ?? 'free');

                if ($selectedAccess === 'members') {

                    return str_contains($lvl, 'member');

                }

                return !str_contains($lvl, 'member');

            });

        }



        if (!empty($searchQuery)) {

            $qLower = strtolower($searchQuery);

            $filtered = $filtered->filter(function ($ep) use ($qLower) {

                $title = strtolower($ep->data['title'] ?? '');

                $text = strtolower($ep->data['text'] ?? '');

                $host = strtolower($ep->data['host'] ?? '');

                $topic = strtolower($ep->data['topic'] ?? '');

                return str_contains($title, $qLower) || str_contains($text, $qLower) || str_contains($host, $qLower) || str_contains($topic, $qLower);

            });

        }



        return [

            'episodes' => $filtered->values(),

            'totalEpisodes' => $allEpisodes->count(),

            'topicCounts' => $topicCounts,

            'selectedTopic' => $selectedTopic,

            'selectedMedia' => $selectedMedia,

            'selectedAccess' => $selectedAccess,

            'searchQuery' => $searchQuery,

        ];

    }



    /**

     * Get dynamic resources, category counts, and search results for /resources page.

     */

    private function getResourcesData(Request $request): array
    {

        $searchQuery = trim($request->query('q', ''));

        $selectedCategory = trim($request->query('category', 'all'));



        // 1. Fetch WP Resources (post_type = 'resource') ordered by recency

        // 0. Include 14 Verified IASSW Global Documents

        $globalDocIds = [211, 217, 5886, 13038, 215, 15508, 14377, 537, 11293, 9532, 5331, 5259, 9334, 14493];

        $globalDocPosts = DB::table('iassw_posts')

            ->whereIn('ID', $globalDocIds)

            ->where('post_status', 'publish')

            ->get();



        $docMetaMap = [

            211 => ['badge' => 'Global Definition', 'desc' => 'Official definition of social work approved by the IASSW General Assembly and IFSW General Meeting, recognizing principles of social justice, human rights, and respect for diversities.'],

            217 => ['badge' => 'Statement of Principles', 'desc' => 'The IASSW Global Social Work Statement of Ethical Principles adopted unanimously, outlining core ethical commitments to human rights, social justice, and professional integrity.'],

            5886 => ['badge' => 'Global Standards', 'desc' => 'International benchmarks for curriculum design, faculty excellence, and field practicum quality adopted jointly by IASSW and IFSW.'],

            13038 => ['badge' => 'Clinical Definition', 'desc' => 'IASSW foundational definition and practice standards on clinical social work across educational institutions worldwide.'],

            215 => ['badge' => 'Global Agenda', 'desc' => 'Joint commitment to the Global Agenda for Social Work and Social Development co-sponsored with IFSW and ICSW.'],

            15508 => ['badge' => 'Research Statement', 'desc' => 'IASSW Statement on Social Work Research outlining principles, methodologies, and priorities for research in social work education.'],

            14377 => ['badge' => 'Research Policy', 'desc' => 'IASSW official policy statement on ethical, decolonial, and transformative social work research.'],

            537 => ['badge' => 'Advocacy Statement', 'desc' => 'Advocacy statement on human rights, civic participation, and social justice in global social work policy.'],

            11293 => ['badge' => 'Concept Note', 'desc' => 'Concept note on integrating international human rights frameworks into social work education.'],

            9532 => ['badge' => 'Global Agenda 2030', 'desc' => 'Global Agenda 2020-2030 strategic framework for inclusive social transformation and collective wellbeing.'],

            5331 => ['badge' => 'Global Agenda 2020', 'desc' => 'Global Agenda 2010-2020 ten-year collective report, evaluation, and global impact synthesis.'],

            5259 => [
                'badge' => 'Global Consultation',
                'title' => 'Global Representation & United Nations Partnerships',
                'desc' => 'Global consultation findings and stakeholder reports shaping the 2020-2030 Global Agenda framework.',
            ],

            9334 => [
                'badge' => 'Theme 2 Report',
                'title' => 'Global Representation & United Nations Partnerships',
                'desc' => 'Global Agenda 2020-2030 Theme 2: Co-building inclusive social transformation across global institutions.',
            ],

            14493 => ['badge' => 'Theme 4 Report', 'desc' => 'Launch of Global Agenda Theme 4: Buen Vivir - Shared future for transformative change and indigenous knowledge.'],

        ];



        $wpResources = DB::table('iassw_posts')

            ->where('post_type', 'resource')

            ->where('post_status', 'publish')

            ->select('ID', 'post_title', 'post_content', 'post_name', 'post_date')

            ->orderByDesc('post_date')

            ->get();



        $jointWebinarIds = [12265, 12266, 12268, 14298, 14299, 14301, 14868, 14869, 15630, 15631];

        $unDaysIds = [11942, 12264, 12267, 12269, 14837, 14839, 14843, 14845, 15667];

        $otherIds = [12270, 14442];



        $items = collect();



        foreach ($wpResources as $wp) {

            $cat = 'Other Resources';

            $catSlug = 'other-resources';

            $badge = 'Video / Resource';

            $icon = '🎥';

            $actionLabel = 'WATCH WEBINAR';



            if (in_array($wp->ID, $jointWebinarIds)) {

                $cat = 'Joint Webinars 2023';

                $catSlug = 'joint-webinars';

                $badge = 'Video Series';

                $icon = '🎥';

                $actionLabel = 'WATCH WEBINAR';

            } elseif (in_array($wp->ID, $unDaysIds)) {

                $cat = 'Webinars on UN Days';

                $catSlug = 'un-days';

                $badge = 'UN Webinar';

                $icon = '🌐';

                $actionLabel = 'WATCH SESSION';

            } elseif (in_array($wp->ID, $otherIds)) {

                $cat = 'Other Resources';

                $catSlug = 'other-resources';

                $badge = 'Resource Material';

                $icon = '📄';

                $actionLabel = 'VIEW RESOURCE';

            }



            // Extract YouTube video ID

            $videoId = null;

            if (preg_match('/(?:youtube\.com\/(?:embed\/|watch\?v=)|youtu\.be\/)([a-zA-Z0-9_\-]{11})/i', $wp->post_content, $m)) {

                $videoId = $m[1];

            }



            // Extract Flyer image

            $flyerImg = null;

            if (preg_match('/<img[^>]+src=["\']([^"\']+\.(?:png|jpg|jpeg|webp|gif))["\']/i', $wp->post_content, $m)) {

                $flyerImg = $m[1];

            }



            $hasVideo = !empty($videoId) || str_contains($wp->post_content, '<iframe');

            $hasImage = !empty($flyerImg) || str_contains($wp->post_content, '<img');

            $hasPdf = str_contains($wp->post_content, '.pdf');



            $thumb = $flyerImg ?: ($videoId ? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg" : asset('images/resource-curated-1.png'));



            $cleanContent = trim(strip_tags(preg_replace('/<!--.*?-->/s', '', $wp->post_content)));

            if (empty($cleanContent)) {

                $cleanContent = 'Official IASSW recorded session and scholarly resource exploring global social work education, human rights, and innovative practice.';

            }



            $dateStr = date('M Y', strtotime($wp->post_date));

            $isNew = strtotime($wp->post_date) >= strtotime('2024-01-01');



            $items->push([

                'id' => $wp->ID,

                'source' => 'wp',

                'title' => html_entity_decode($wp->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

                'slug' => $wp->post_name,

                'category' => $cat,

                'category_slug' => $catSlug,

                'badge' => $badge,

                'icon' => $icon,

                'action_label' => $actionLabel,

                'meta' => $dateStr . ' • Global • ' . ($hasVideo ? 'Video' : 'Document'),

                'desc' => \Illuminate\Support\Str::limit($cleanContent, 160),

                'url' => route('resources.show', $wp->ID),

                'thumbnail' => $thumb,

                'video_id' => $videoId,

                'flyer_img' => $flyerImg,

                'has_video' => $hasVideo,

                'has_image' => $hasImage,

                'has_pdf' => $hasPdf,

                'is_new' => $isNew,

                'post_date' => $wp->post_date,

            ]);

        }



        // 2. Add CMS Resources from contents table

        $cmsResources = Content::where('type', 'resource')->where('published', true)->orderBy('sort')->get();

        foreach ($cmsResources as $cms) {

            $data = is_array($cms->data) ? $cms->data : json_decode($cms->data, true);

            $typeLabel = $data['type'] ?? 'Research Report';

            $icon = str_contains(strtolower($typeLabel), 'video') || str_contains(strtolower($typeLabel), 'webinar') ? '🎥' : '📄';

            $action = $icon === '🎥' ? 'WATCH VIDEO' : 'DOWNLOAD PDF';



            $typeLower = strtolower($typeLabel);

            $catSlug = 'global-documents';

            $catName = 'Global Documents';

            if (str_contains($typeLower, 'research') || str_contains($typeLower, 'journal') || str_contains($typeLower, 'conference')) {

                $catSlug = 'research';

                $catName = 'Research & Scholarship';

            } elseif (str_contains($typeLower, 'education') || str_contains($typeLower, 'case') || str_contains($typeLower, 'paper')) {

                $catSlug = 'education';

                $catName = 'Education & Training';

            }



            $items->push([

                'id' => $cms->id,

                'source' => 'cms',

                'title' => $data['title'] ?? 'IASSW Resource',

                'slug' => \Illuminate\Support\Str::slug($data['title'] ?? 'resource'),

                'category' => $catName,

                'category_slug' => $catSlug,

                'badge' => $typeLabel,

                'icon' => $icon,

                'action_label' => $action,

                'meta' => $data['meta'] ?? '2024 • Global • PDF • 3.4 MB',

                'desc' => $data['text'] ?? 'A comprehensive review and scholarly document supporting global social work education development.',

                'url' => route('resources.show', $cms->id),

                'thumbnail' => asset('images/resource-curated-1.png'),

                'video_id' => null,

                'flyer_img' => null,

                'has_video' => $icon === '🎥',

                'has_image' => false,

                'has_pdf' => true,

                'is_new' => true,

                'post_date' => '2024-01-01 00:00:00',

            ]);

        }



        // Add 14 Verified IASSW Global Documents to collection

        foreach ($globalDocPosts as $gd) {

            $metaInfo = $docMetaMap[$gd->ID] ?? [

                'badge' => 'Global Document',

                'desc' => 'Official IASSW foundational document, international standard, or board resolution.'

            ];



            $items->push([

                'id' => $gd->ID,

                'source' => 'global_doc',

                'title' => html_entity_decode($gd->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

                'slug' => $gd->post_name,

                'category' => 'IASSW Global Documents',

                'category_slug' => 'global-documents',

                'badge' => $metaInfo['badge'],

                'icon' => '📜',

                'action_label' => 'READ & DOWNLOAD',

                'meta' => date('M Y', strtotime($gd->post_date)) . ' • Global Standards • PDF',

                'desc' => $metaInfo['desc'],

                'url' => route('resources.show', $gd->ID),

                'thumbnail' => asset('images/resource-curated-1.png'),

                'video_id' => null,

                'flyer_img' => null,

                'has_video' => false,

                'has_image' => true,

                'has_pdf' => true,

                'is_new' => false,

                'post_date' => $gd->post_date,

            ]);

        }



        // Sort items strictly by recency (newest 2024 items first)

        $items = $items->sortByDesc('post_date')->values();



        // 3. Category Counts for Filter Tabs

        $categoryCounts = [

            'all' => $items->count(),

            'joint-webinars' => $items->where('category_slug', 'joint-webinars')->count(),

            'un-days' => $items->where('category_slug', 'un-days')->count(),

            'other-resources' => $items->where('category_slug', 'other-resources')->count(),

            'global-documents' => $items->whereIn('category_slug', ['global-documents', 'research', 'education'])->count(),

            'research' => $items->where('category_slug', 'research')->count(),

            'education' => $items->where('category_slug', 'education')->count(),

        ];



        // 4. Filter by Search Query

        if (!empty($searchQuery)) {

            $qLower = strtolower($searchQuery);

            $items = $items->filter(function ($item) use ($qLower) {

                return str_contains(strtolower($item['title']), $qLower) ||

                    str_contains(strtolower($item['desc']), $qLower) ||

                    str_contains(strtolower($item['category']), $qLower) ||

                    str_contains(strtolower($item['badge']), $qLower);

            });

        }



        // 5. Filter by Selected Category

        if ($selectedCategory !== 'all') {

            $items = $items->filter(function ($item) use ($selectedCategory) {

                if ($selectedCategory === 'global-documents') {

                    return in_array($item['category_slug'], ['global-documents', 'research', 'education']);

                }

                return $item['category_slug'] === $selectedCategory;

            });

        }



        $totalFiltered = $items->count();



        // 6. Paginate items (5 per page as requested: show only latest 5 records)

        $perPage = 5;

        $currentPage = (int) $request->query('page', 1);

        if ($currentPage < 1) {

            $currentPage = 1;

        }



        $currentSlice = $items->slice(($currentPage - 1) * $perPage, $perPage)->values();



        $pagedItems = new LengthAwarePaginator(

            $currentSlice,

            $totalFiltered,

            $perPage,

            $currentPage,

            [

                'path' => $request->url(),

                'pageName' => 'page',

                'fragment' => 'all-resources',

            ]

        );

        $pagedItems->appends($request->query());



        // 7. Dynamic Curated Collection & Special Interest Groups (SIGs)

        $curatedItems = collect();



        // A. Load SIGs from contents table

        $sigContents = Content::where('type', 'sig')->where('published', true)->orderBy('sort')->get();

        if ($sigContents->isEmpty()) {

            $sigContents = Content::where('type', 'sig')->orderBy('id')->get();

        }



        $sigIndex = 1;

        foreach ($sigContents as $sig) {

            $d = is_array($sig->data) ? $sig->data : json_decode($sig->data, true);

            $title = $d['title'] ?? 'Special Interest Group';

            $desc = $d['text'] ?? '';

            $titleLower = strtolower($title);



            $tag = 'sigs';

            $badge = 'SIG Community';

            $badgeColor = '#0284c7';



            if (str_contains($titleLower, 'indigenous')) {

                $tag = 'indigenous';

                $badge = 'Indigenous Focus';

                $badgeColor = '#d97706';

            } elseif (str_contains($titleLower, 'digital')) {

                $tag = 'digital';

                $badge = 'Digital & AI';

                $badgeColor = '#0284c7';

            } elseif (str_contains($titleLower, 'climate')) {

                $tag = 'climate';

                $badge = 'Climate Justice';

                $badgeColor = '#059669';

            } elseif (str_contains($titleLower, 'gender') || str_contains($titleLower, 'diversity')) {

                $tag = 'gender';

                $badge = 'Gender & Inclusion';

                $badgeColor = '#e11d48';

            } elseif (str_contains($titleLower, 'innovation') || str_contains($titleLower, 'governance')) {

                $tag = 'governance';

                $badge = 'Social Innovation';

                $badgeColor = '#7c3aed';

            }



            $imgName = 'res-card-' . $sigIndex . '.png';

            $curatedItems->push([

                'id' => 'sig-' . $sig->id,

                'title' => $title,

                'category' => 'Special Interest Group',

                'badge' => $badge,

                'badge_color' => $badgeColor,

                'desc' => $desc,

                'image' => asset('images/resources/' . $imgName),

                'filter_tags' => array_values(array_unique(['all', 'sigs', $tag])),

                'url' => !empty($d['slug']) ? url('/sigs/' . $d['slug']) : url('/sigs#directory'),

                'action_label' => 'Explore SIG Portal →',

            ]);

            $sigIndex++;

        }



        // B. Curated Strategic Documents & Joint Webinars (matching Figma / screenshot)

        $curatedItems->push([

            'id' => 'curated-standards',

            'title' => 'Global Standards for Social Work Education and Training',

            'category' => 'Global Standards',

            'badge' => 'PDF Document',

            'badge_color' => '#0c4c81',

            'desc' => 'Defines international benchmarks for curriculum design, faculty excellence, and field practicum quality.',

            'image' => asset('images/resource-curated-1.png'),

            'filter_tags' => ['all', 'standards'],

            'url' => route('resources.category', 'global-documents'),

            'action_label' => 'Read More →',

        ]);



        $curatedItems->push([

            'id' => 'curated-ethics',

            'title' => 'Global Social Work Statement of Ethical Principles',

            'category' => 'Ethical Framework',

            'badge' => 'Ethics Statement',

            'badge_color' => '#7c3aed',

            'desc' => 'Outlines core ethical commitments to human rights, social justice, and professional integrity across global contexts.',

            'image' => asset('images/resource-curated-2.png'),

            'filter_tags' => ['all', 'standards', 'ethics'],

            'url' => url('/resources?q=Ethics#all-resources'),

            'action_label' => 'View Resource →',

        ]);



        $curatedItems->push([

            'id' => 'curated-webinars',

            'title' => 'IASSW & Power Us Joint Webinars 2023',

            'category' => 'Collaborative Webinars',

            'badge' => 'Video Series',

            'badge_color' => '#059669',

            'desc' => 'Recorded sessions exploring user involvement, experiential knowledge, and inclusion in social work education.',

            'image' => asset('images/resource-curated-3.png'),

            'filter_tags' => ['all', 'webinars'],

            'url' => route('resources.category', 'joint-webinars'),

            'action_label' => 'Watch Webinar →',

        ]);



        // C. Thematic Research Publications

        $thematicRes = Content::where('type', 'resource')->where('published', true)->get();

        foreach ($thematicRes as $tr) {

            $rd = is_array($tr->data) ? $tr->data : json_decode($tr->data, true);

            $rTitle = $rd['title'] ?? '';

            $rTitleLower = strtolower($rTitle);



            if (str_contains($rTitleLower, 'climate')) {

                $curatedItems->push([

                    'id' => 'res-' . $tr->id,

                    'title' => $rTitle,

                    'category' => 'Research Publication',

                    'badge' => $rd['type'] ?? 'Journal Article',

                    'badge_color' => '#059669',

                    'desc' => $rd['text'] ?? '',

                    'image' => asset('images/resource-curated-1.png'),

                    'filter_tags' => ['all', 'climate', 'research'],

                    'url' => route('resources.show', $tr->id),

                    'action_label' => 'Read Article →',

                ]);

            } elseif (str_contains($rTitleLower, 'indigenous')) {

                $curatedItems->push([

                    'id' => 'res-' . $tr->id,

                    'title' => $rTitle,

                    'category' => 'Research Publication',

                    'badge' => $rd['type'] ?? 'Working Paper',

                    'badge_color' => '#d97706',

                    'desc' => $rd['text'] ?? '',

                    'image' => asset('images/resource-curated-2.png'),

                    'filter_tags' => ['all', 'indigenous', 'research'],

                    'url' => route('resources.show', $tr->id),

                    'action_label' => 'Read Paper →',

                ]);

            } elseif (str_contains($rTitleLower, 'ai and') || str_contains($rTitleLower, 'digital')) {

                $curatedItems->push([

                    'id' => 'res-' . $tr->id,

                    'title' => $rTitle,

                    'category' => 'Research Publication',

                    'badge' => $rd['type'] ?? 'Conference Paper',

                    'badge_color' => '#0284c7',

                    'desc' => $rd['text'] ?? '',

                    'image' => asset('images/resource-curated-3.png'),

                    'filter_tags' => ['all', 'digital', 'research'],

                    'url' => route('resources.show', $tr->id),

                    'action_label' => 'Read Paper →',

                ]);

            }

        }



        // Section Filters Definition

        $curatedFilters = [

            'all' => ['label' => 'All Resources & SIGs', 'count' => $curatedItems->count()],

            'sigs' => ['label' => 'Special Interest Groups', 'count' => $curatedItems->filter(fn($c) => in_array('sigs', $c['filter_tags']))->count()],

            'standards' => ['label' => 'Standards & Ethics', 'count' => $curatedItems->filter(fn($c) => in_array('standards', $c['filter_tags']))->count()],

            'webinars' => ['label' => 'Joint Webinars', 'count' => $curatedItems->filter(fn($c) => in_array('webinars', $c['filter_tags']))->count()],

            'indigenous' => ['label' => 'Indigenous Knowledge', 'count' => $curatedItems->filter(fn($c) => in_array('indigenous', $c['filter_tags']))->count()],

            'climate' => ['label' => 'Climate Justice', 'count' => $curatedItems->filter(fn($c) => in_array('climate', $c['filter_tags']))->count()],

            'digital' => ['label' => 'Digital & AI', 'count' => $curatedItems->filter(fn($c) => in_array('digital', $c['filter_tags']))->count()],

        ];



        return compact('items', 'pagedItems', 'searchQuery', 'selectedCategory', 'categoryCounts', 'totalFiltered', 'curatedItems', 'curatedFilters');

    }



    /**
     * Fetch active news categories from the database with live published post counts.
     */
    private function getActiveNewsCategories(): \Illuminate\Support\Collection
    {
        return Cache::remember('iassw_news_active_categories_v1', 1800, function () {
            $excludedSlugs = ['uncategorized', 'sin-categorizar', 'non-classifiee', 'post-format'];

            return DB::table('iassw_terms as t')
                ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
                ->join('iassw_term_relationships as tr', 'tt.term_taxonomy_id', '=', 'tr.term_taxonomy_id')
                ->join('iassw_posts as p', function ($join) {
                    $join->on('tr.object_id', '=', 'p.ID')
                        ->where('p.post_type', '=', 'post')
                        ->where('p.post_status', '=', 'publish');
                })
                ->where('tt.taxonomy', 'category')
                ->whereNotIn('t.slug', $excludedSlugs)
                ->where('t.slug', 'NOT LIKE', '%\\%%')
                ->groupBy('t.term_id', 't.name', 't.slug', 'tt.parent', 'tt.description')
                ->select(
                    't.term_id',
                    't.name',
                    't.slug',
                    'tt.parent',
                    'tt.description',
                    DB::raw('COUNT(DISTINCT p.ID) as live_posts')
                )
                ->havingRaw('COUNT(DISTINCT p.ID) > 0')
                ->orderByDesc('live_posts')
                ->orderBy('t.name')
                ->get()
                ->map(function ($cat) {
                    $cat->name = trim(html_entity_decode((string) $cat->name, ENT_QUOTES, 'UTF-8'));
                    $cat->live_posts = (int) $cat->live_posts;
                    return $cat;
                })
                ->values();
        });
    }

    /**

     * Get category-wise posts and dynamic content for news-events and its subpages.

     */

    private function getNewsEventsData(string $selectedCategory, Request $request, ?int $customPerPage = null, bool $useDbCategoryFilter = false): array
    {
        $activeCategories = $this->getActiveNewsCategories();
        $selectedSlug = strtolower(trim((string) $selectedCategory));
        $matchedDbCategory = $activeCategories->first(fn($c) => strtolower((string) $c->slug) === $selectedSlug);

        $newsQuery = WpPost::published()

            ->posts()

            ->with('meta')

            ->orderByDesc('post_date');



        if ($selectedSlug !== '' && $selectedSlug !== 'all') {
            if ($useDbCategoryFilter && $matchedDbCategory) {
                $newsQuery->filterCategory($matchedDbCategory->slug);
            } else {
                $newsQuery->filterTopic($selectedCategory);
            }
        }



        $isViewAll = $request->boolean('view_all') || $request->has('page');

        $perPage = $customPerPage ?: ($isViewAll ? 9 : 3);

        $newsPosts = $newsQuery->paginate($perPage)->withQueryString();



        // Dynamic counts for all main categories (cached for high performance)
        $categoryCounts = Cache::remember('iassw_news_category_counts', 1800, function () {
            return [
                'all' => WpPost::published()->posts()->count(),
                'announcements' => WpPost::published()->posts()->filterTopic('announcements')->count(),
                'education' => WpPost::published()->posts()->filterTopic('education')->count(),
                'research' => WpPost::published()->posts()->filterTopic('research')->count(),
                'global-advocacy' => WpPost::published()->posts()->filterTopic('global-advocacy')->count(),
                'presidents-update' => WpPost::published()->posts()->filterTopic('presidents-update')->count(),
                'in-the-news' => WpPost::published()->posts()->filterTopic('in-the-news')->count(),
                'events-calendar' => WpPost::published()->posts()->filterTopic('events-calendar')->count(),
                'conferences' => WpPost::published()->posts()->filterTopic('conferences')->count(),
                'world-social-work-day' => WpPost::published()->posts()->filterTopic('world-social-work-day')->count(),
                'featured' => WpPost::published()->posts()->filterTopic('featured')->count(),
                'members-zone' => WpPost::published()->posts()->filterTopic('members-zone')->count(),
            ];
        });



        // Dynamic categories from imported database
        $dbCategories = Cache::remember('iassw_news_db_categories', 1800, function () {
            return DB::table('iassw_terms as t')
                ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
                ->where('tt.taxonomy', 'category')
                ->whereIn('t.slug', ['news', 'announcements', 'featured', 'covid-19', 'members-zone'])
                ->select('t.name', 't.slug', 'tt.count')
                ->orderByDesc('tt.count')
                ->get();
        });



        // Metadata based on selected category

        $metaMap = [

            'presidents-update' => [

                'badge' => "From the President",

                'title' => "President's Update",

                'desc' => "Official quarterly addresses, strategic letters, and executive communiqués from IASSW President Prof. Antoinette Lombard.",

                'hero_img' => 'iassw-news-events-presidents-update.svg',

            ],

            'in-the-news' => [

                'badge' => "Global Press & Citations",

                'title' => "IASSW in the News",

                'desc' => "Independent media coverage, scholarly features, and international reporting highlighting IASSW policy advocacy.",

                'hero_img' => 'iassw-in-the-news.svg',

            ],

            'events-calendar' => [

                'badge' => "Academic Calendars",

                'title' => "Events Calendar & Webinars",

                'desc' => "Participate in international colloquia, accredited professional workshops, and policy webinars.",

                'hero_img' => 'iassw-events-calendar.svg',

            ],

            'conferences' => [

                'badge' => "Global Gatherings",

                'title' => "World Conferences (SWESD)",

                'desc' => "Major international congresses co-organized by IASSW bringing together deans, professors, researchers, and global agencies.",

                'hero_img' => 'iassw-word-conferences.svg',

            ],

            'world-social-work-day' => [

                'badge' => "Global Joint Observance",

                'title' => "World Social Work Day (WSWD)",

                'desc' => "Annual celebration commemorating the contributions of the social work profession to societal resilience and systemic wellbeing.",

                'hero_img' => 'iassw-world-social-work-day.svg',

            ],

            'announcements' => [

                'badge' => "Global Intelligence",

                'title' => "IASSW News & Announcements",

                'desc' => "Stay informed about the latest developments, initiatives, scholarly consensus, and announcements from IASSW.",

                'hero_img' => 'iassw-news-events-announcements.svg',

            ],

        ];



        if ($matchedDbCategory && $useDbCategoryFilter) {
            $catDesc = trim(strip_tags((string) ($matchedDbCategory->description ?? '')));
            $currentMeta = [
                'badge' => $matchedDbCategory->name,
                'title' => $matchedDbCategory->name,
                'desc' => $catDesc !== ''
                    ? $catDesc
                    : "Showing {$matchedDbCategory->live_posts} published articles and updates in {$matchedDbCategory->name}.",
                'hero_img' => $metaMap[$selectedSlug]['hero_img'] ?? 'iassw-news-events-main.svg',
            ];
        } else {
            $currentMeta = $metaMap[$selectedCategory] ?? [

                'badge' => 'Global Intelligence',

                'title' => 'Advancing Social Work Education Worldwide',

                'desc' => 'Discover the latest updates, initiatives and global accreditation frameworks from the international social work education community.',

                'hero_img' => 'iassw-news-events-main.svg',

            ];
        }



        // Dynamic press list from database (with fallback), cached for fast response
        $pressList = Cache::remember('iassw_news_press_list', 1800, function () {
            $dbPressList = WpPost::published()->posts()
                ->filterTopic('in-the-news')
                ->orderByDesc('post_date')
                ->take(6)
                ->get();

            return $dbPressList->isNotEmpty()
                ? $dbPressList
                : Content::where('type', 'press')->where('published', true)->orderBy('sort')->orderByDesc('published_at')->get();
        });

        // Dynamic events list from database (with fallback), cached for fast response
        $eventsList = Cache::remember('iassw_news_events_list', 1800, function () {
            $dbEventsList = WpPost::published()->posts()
                ->filterTopic('events-calendar')
                ->orderByDesc('post_date')
                ->take(6)
                ->get();

            return $dbEventsList->isNotEmpty()
                ? $dbEventsList
                : Content::where('type', 'event')->where('published', true)->orderBy('sort')->orderByDesc('published_at')->get();
        });



        return [

            'newsPosts' => $newsPosts,

            'selectedCategory' => $selectedCategory,

            'isViewAll' => $isViewAll,

            'categoryCounts' => $categoryCounts,

            'activeCategories' => $activeCategories,

            'currentMeta' => $currentMeta,

            'dbCategories' => $dbCategories,

            'eventsList' => $eventsList,

            'pressList' => $pressList,

            'presidentUpdates' => Content::where('type', 'president_update')->where('published', true)->orderBy('sort')->get(),

            'conferences' => Content::where('type', 'conference')->where('published', true)->orderBy('sort')->get(),

            'wswd' => Content::where('type', 'wswd')->where('published', true)->first(),

        ];

    }



    /**

     * Display a single news/post article from imported original WordPress database.

     */

    public function showNews(string $slug)
    {

        $post = WpPost::published()->posts()
            ->where(function ($q) use ($slug) {
                $q->where('post_name', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('ID', (int) $slug);
                }
            })
            ->first();

        if (!$post) {
            $post = WpPost::whereIn('post_type', ['post', 'resource', 'resources', 'articles', 'announcements'])
                ->where('post_status', 'publish')
                ->where(function ($q) use ($slug) {
                    $q->where('post_name', $slug);
                    if (is_numeric($slug)) {
                        $q->orWhere('ID', (int) $slug);
                    }
                })
                ->first();
        }

        if (!$post) {
            abort(404, 'Article not found');
        }

        // Canonical redirect: If requested by numeric ID and has clean post_name slug, 301 redirect to slug URL
        if (is_numeric($slug) && !empty($post->post_name) && (string) $slug !== (string) $post->post_name) {
            return redirect()->route('news.show', $post->post_name, 301);
        }

        $id = $post->ID;

        $post->load(['comments']);

        $recentPosts = WpPost::published()->posts()->where('ID', '!=', $id)->orderByDesc('post_date')->take(5)->get();



        // 1. News & Events Core Section Categories with live counts & direct URLs

        $sectionCategories = [

            [

                'name' => 'News & Announcements',

                'slug' => 'announcements',

                'url' => url('/news-events/announcements'),

                'icon' => '📢',

                'count' => WpPost::published()->posts()->filterTopic('announcements')->count(),

            ],

            [

                'name' => "President's Update",

                'slug' => 'presidents-update',

                'url' => url('/news-events/presidents-update'),

                'icon' => '✍️',

                'count' => WpPost::published()->posts()->filterTopic('presidents-update')->count(),

            ],

            [

                'name' => 'IASSW in the News',

                'slug' => 'in-the-news',

                'url' => url('/news-events/in-the-news'),

                'icon' => '📰',

                'count' => WpPost::published()->posts()->filterTopic('in-the-news')->count(),

            ],

            [

                'name' => 'Events Calendar',

                'slug' => 'events-calendar',

                'url' => url('/news-events/events-calendar'),

                'icon' => '🗓️',

                'count' => WpPost::published()->posts()->filterTopic('events-calendar')->count(),

            ],

            [

                'name' => 'World Conferences (SWESD)',

                'slug' => 'conferences',

                'url' => url('/news-events/conferences'),

                'icon' => '🌐',

                'count' => WpPost::published()->posts()->filterTopic('conferences')->count(),

            ],

            [

                'name' => 'World Social Work Day',

                'slug' => 'world-social-work-day',

                'url' => url('/news-events/world-social-work-day'),

                'icon' => '🌍',

                'count' => WpPost::published()->posts()->filterTopic('world-social-work-day')->count(),

            ],

        ];



        // 2. All Database Post Categories with positive counts (no take limit)

        $categories = DB::table('iassw_terms as t')

            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')

            ->where('tt.taxonomy', 'category')

            ->where('tt.count', '>', 0)

            ->whereNotIn('t.slug', [

                'uncategorized',

                'sin-categorizar',

                'post-format',

                '%e6%9c%aa%e5%88%86%e7%b1%bb',

                '%e3%82%ab%e3%83%86%e3%82%b4%e3%83%aa%e3%83%bc%e3%81%aa%e3%81%97',

                '%d0%b1%d0%b5%d0%b7-%d0%ba%d0%b0%d1%82%d0%b5%d0%b3%d0%be%d1%80%d0%b8%d0%b8',

                '%d8%ba%d9%8a%d8%b1-%d9%85%d8%b5%d9%86%d9%81'

            ])

            ->select('t.term_id', 't.name', 't.slug', 'tt.count')

            ->orderByDesc('tt.count')

            ->get();



        // Current post category slugs for visual highlighting in sidebar

        $currentPostCategorySlugs = DB::table('iassw_term_relationships as tr')

            ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')

            ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')

            ->where('tr.object_id', $id)

            ->where('tt.taxonomy', 'category')

            ->pluck('t.slug')

            ->toArray();



        // 1. Topic keyword match (President, Conference, WSWD, Events)

        $titleLower = strtolower($post->post_title);

        $topic = null;

        if (str_contains($titleLower, 'president')) {

            $topic = 'presidents-update';

        } elseif (str_contains($titleLower, 'conference') || str_contains($titleLower, 'swsd') || str_contains($titleLower, 'swesd')) {

            $topic = 'conferences';

        } elseif (str_contains($titleLower, 'world social work day') || str_contains($titleLower, 'wswd')) {

            $topic = 'world-social-work-day';

        } elseif (str_contains($titleLower, 'webinar') || str_contains($titleLower, 'workshop')) {

            $topic = 'events-calendar';

        }



        $relatedPosts = collect();

        if ($topic) {

            $relatedPosts = WpPost::published()->posts()

                ->where('ID', '!=', $id)

                ->filterTopic($topic)

                ->with('meta')

                ->orderByDesc('post_date')

                ->take(3)

                ->get();

        }



        // 2. Category taxonomy match

        if ($relatedPosts->count() < 3) {

            $categoryTermTaxonomyIds = DB::table('iassw_term_relationships as tr')

                ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')

                ->where('tr.object_id', $id)

                ->where('tt.taxonomy', 'category')

                ->whereNotIn('tt.term_id', [1, 58])

                ->pluck('tt.term_taxonomy_id');



            if ($categoryTermTaxonomyIds->isNotEmpty()) {

                $excluded = array_merge([$id], $relatedPosts->pluck('ID')->toArray());

                $catPostIds = DB::table('iassw_term_relationships')

                    ->whereIn('term_taxonomy_id', $categoryTermTaxonomyIds)

                    ->whereNotIn('object_id', $excluded)

                    ->distinct()

                    ->pluck('object_id')

                    ->toArray();



                if (!empty($catPostIds)) {

                    $catPosts = WpPost::published()->posts()

                        ->whereIn('ID', $catPostIds)

                        ->with('meta')

                        ->orderByDesc('post_date')

                        ->take(3 - $relatedPosts->count())

                        ->get();

                    $relatedPosts = $relatedPosts->concat($catPosts);

                }

            }

        }



        // 3. Fallback to latest posts

        if ($relatedPosts->count() < 3) {

            $excluded = array_merge([$id], $relatedPosts->pluck('ID')->toArray());

            $fallback = WpPost::published()->posts()

                ->whereNotIn('ID', $excluded)

                ->with('meta')

                ->orderByDesc('post_date')

                ->take(3 - $relatedPosts->count())

                ->get();

            $relatedPosts = $relatedPosts->concat($fallback);

        }



        // Previous and Next posts for article pagination navigation

        $prevPost = WpPost::published()->posts()->where('post_date', '<', $post->post_date)->orderByDesc('post_date')->first();

        $nextPost = WpPost::published()->posts()->where('post_date', '>', $post->post_date)->orderBy('post_date')->first();



        return view('frontend.news-single', compact(

            'post',

            'recentPosts',

            'categories',

            'sectionCategories',

            'currentPostCategorySlugs',

            'relatedPosts',

            'prevPost',

            'nextPost'

        ));

    }



    /**

     * Extract real documents and translation editions belonging to a resource.

     */

    private function extractResourceDocuments(int $id, $wp = null): array
    {

        if (!$wp) {

            $wp = DB::table('iassw_posts')->where('ID', $id)->first();

        }

        if (!$wp) {

            return [];

        }



        $docs = [];



        // 1. GoodLayers page builder

        $meta = DB::table('iassw_postmeta')

            ->where('post_id', $id)

            ->where('meta_key', 'gdlr-core-page-builder')

            ->first();



        if ($meta && !empty($meta->meta_value)) {

            $builder = @unserialize($meta->meta_value);

            if (is_array($builder)) {

                $walker = function ($arr) use (&$walker, &$docs, $id) {

                    foreach ($arr as $v) {

                        if (!is_array($v))

                            continue;



                        if (isset($v['type']) && $v['type'] === 'icon-list' && !empty($v['value']['tabs'])) {

                            foreach ($v['value']['tabs'] as $t) {

                                $tUrl = $t['link-url'] ?? ($t['url'] ?? ($t['link'] ?? ''));

                                if (!empty($tUrl) && $tUrl !== '#' && preg_match('/\.(pdf|docx?|pptx?|xlsx?)/i', $tUrl, $extM)) {

                                    $tTitle = trim($t['title'] ?? basename($tUrl));

                                    [$flag, $cleanName, $nativeName] = $this->getFlagAndCleanName($tTitle, $tUrl);

                                    $ext = strtolower($extM[1]);

                                    $docs[] = [

                                        'title' => $cleanName,

                                        'native' => $nativeName,

                                        'original' => $tTitle,

                                        'url' => $tUrl,

                                        'flag' => $flag,

                                        'ext' => $ext,

                                    ];

                                }

                            }

                        }



                        if (isset($v['type']) && $v['type'] === 'button') {

                            $bUrl = $v['value']['button-link'] ?? ($v['value']['link'] ?? '');

                            if (!empty($bUrl) && preg_match('/\.(pdf|docx?|pptx?|xlsx?)/i', $bUrl, $extM)) {

                                $bTitle = trim($v['value']['button-text'] ?? basename($bUrl));

                                [$flag, $cleanName, $nativeName] = $this->getFlagAndCleanName($bTitle, $bUrl);

                                $ext = strtolower($extM[1]);

                                $docs[] = [

                                    'title' => $cleanName,

                                    'original' => $bTitle,

                                    'url' => $bUrl,

                                    'flag' => $flag,

                                    'ext' => $ext,

                                ];

                            }

                        }



                        $walker($v);

                    }

                };

                $walker($builder);

            }

        }



        // 2. Links in post_content

        if (!empty($wp->post_content)) {

            if (preg_match_all('/<a\s+[^>]*href=["\']([^"\']+\.(pdf|docx?|pptx?|xlsx?))["\'][^>]*>(.*?)<\/a>/is', $wp->post_content, $matches, PREG_SET_ORDER)) {

                foreach ($matches as $m) {

                    $url = $m[1];

                    $ext = strtolower($m[2]);

                    $title = trim(strip_tags($m[3]));

                    if (empty($title) || str_contains(strtolower($title), 'download') || str_contains(strtolower($title), 'here')) {

                        $title = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_FILENAME);

                    }

                    [$flag, $cleanName, $nativeName] = $this->getFlagAndCleanName($title, $url);

                    $docs[] = [

                        'title' => $cleanName,

                        'original' => $title,

                        'url' => $url,

                        'flag' => $flag,

                        'ext' => $ext,

                    ];

                }

            }

        }



        // 3. Attachments where post_parent = $id

        $attachments = DB::table('iassw_posts')

            ->where('post_parent', $id)

            ->where('post_type', 'attachment')

            ->where(function ($q) {

                $q->where('guid', 'like', '%.pdf')

                    ->orWhere('guid', 'like', '%.doc%');

            })

            ->get(['post_title', 'guid']);



        foreach ($attachments as $att) {

            if (preg_match('/\.(pdf|docx?|pptx?|xlsx?)/i', $att->guid, $extM)) {

                $ext = strtolower($extM[1]);

                $title = trim($att->post_title ?: basename($att->guid));

                [$flag, $cleanName, $nativeName] = $this->getFlagAndCleanName($title, $att->guid);

                $docs[] = [

                    'title' => $cleanName,

                    'original' => $title,

                    'url' => $att->guid,

                    'flag' => $flag,

                    'ext' => $ext,

                ];

            }

        }



        // De-duplicate by URL

        $unique = [];

        foreach ($docs as $d) {

            $unique[$d['url']] = $d;

        }



        $result = array_values($unique);

        foreach ($result as $idx => &$item) {

            $item['index'] = $idx;

            $item['download_url'] = route('resources.download', ['id' => $id, 'doc' => $idx]);

        }



        return $result;

    }



    /**

     * Map document title or filename to flag and clean language name.

     */

    private function getFlagAndCleanName(string $title, string $url): array
    {

        $haystack = strtolower($title . ' ' . basename($url));

        $map = [

            'hindi' => ['🇮🇳', 'Hindi', 'हिन्दी'],

            'portugues' => ['🇵🇹', 'Portuguese', 'Português'],

            'spanish' => ['🇪🇸', 'Spanish', 'Español'],

            'french' => ['🇫🇷', 'French', 'Français'],

            'danish' => ['🇩🇰', 'Danish', 'Dansk'],

            'dutch' => ['🇳🇱', 'Dutch', 'Nederlands'],

            'croatian' => ['🇭🇷', 'Croatian', 'Hrvatski'],

            'bosnian' => ['🇧🇦', 'Bosnian', 'Bosanski'],

            'italian' => ['🇮🇹', 'Italian', 'Italiano'],

            'indonesian' => ['🇮🇩', 'Indonesian', 'Bahasa Indonesia'],

            'zulu' => ['🇿🇦', 'isiZulu', 'isiZulu'],

            'japan' => ['🇯🇵', 'Japanese', '日本語'],

            'arabic' => ['🇸🇦', 'Arabic', 'العربية'],

            'chinese' => ['🇨🇳', 'Chinese', '中文'],

            'kiswahili' => ['🇰🇪', 'Kiswahili', 'Kiswahili'],

            'swahili' => ['🇰🇪', 'Kiswahili', 'Kiswahili'],

            'afrikaans' => ['🇿🇦', 'Afrikaans', 'Afrikaans'],

            'ukrainian' => ['🇺🇦', 'Ukrainian', 'Українська'],

            'albanian' => ['🇦🇱', 'Albanian', 'Shqip'],

            'serbian' => ['🇷🇸', 'Serbian', 'Srpski'],

            'slovene' => ['🇸🇮', 'Slovene', 'Slovenščina'],

            'english' => ['🇬🇧', 'English', 'English'],

            'german' => ['🇩🇪', 'German', 'Deutsch'],

            'russian' => ['🇷🇺', 'Russian', 'Русский'],

        ];



        foreach ($map as $key => [$flag, $cleanName, $nativeName]) {

            if (str_contains($haystack, $key)) {

                return [$flag, $cleanName, $nativeName];

            }

        }



        $cleaned = trim(preg_replace('/Version|Translation/i', '', $title));

        return ['📄', $cleaned ?: $title, $cleaned ?: $title];

    }





    /**

     * Display all news/announcements for a specific category/topic with pagination.

     */

    public function showAllNews(Request $request)
    {

        $selectedCategory = $request->query('category', 'all');
        $selectedSlug = strtolower(trim((string) $selectedCategory));
        $activeCategories = $this->getActiveNewsCategories();
        $matchedDbCategory = $activeCategories->first(fn($c) => strtolower((string) $c->slug) === $selectedSlug);



        $newsQuery = WpPost::published()

            ->posts()

            ->with('meta')

            ->orderByDesc('post_date');



        if ($selectedSlug !== '' && $selectedSlug !== 'all') {
            if ($matchedDbCategory) {
                $newsQuery->filterCategory($matchedDbCategory->slug);
            } else {
                $newsQuery->filterTopic($selectedCategory);
            }
        }



        // 12 records per page with full pagination enabled

        $newsPosts = $newsQuery->paginate(12)->withQueryString();



        $categoryCounts = Cache::remember('iassw_news_all_counts', 1800, function () {
            return [
                'all' => WpPost::published()->posts()->count(),
                'announcements' => WpPost::published()->posts()->filterTopic('announcements')->count(),
                'education' => WpPost::published()->posts()->filterTopic('education')->count(),
                'research' => WpPost::published()->posts()->filterTopic('research')->count(),
                'global-advocacy' => WpPost::published()->posts()->filterTopic('global-advocacy')->count(),
            ];
        });



        $categoryTitles = [

            'all' => 'All News & Announcements',

            'announcements' => 'News & Announcements',

            'news' => 'News & Updates',

            'education' => 'Social Work Education & Training',

            'research' => 'Research & Scholarship',

            'global-advocacy' => 'Global Advocacy & UN Reports',

        ];



        $categoryBadges = [

            'all' => 'Global Intelligence',

            'announcements' => 'Official Announcements',

            'education' => 'Academic Excellence',

            'research' => 'Scholarly Insights',

            'global-advocacy' => 'Global Advocacy',

        ];



        $categoryDescriptions = [

            'all' => 'Browse the complete archive of news, scholarly consensus, announcements, and global updates from IASSW.',

            'announcements' => 'Official announcements, calls for proposals, elections, and organizational communications from IASSW.',

            'education' => 'Curriculum frameworks, educational standards, and innovative teaching pedagogies from around the globe.',

            'research' => 'Scholarly papers, international research grants, collaborative projects, and academic publications.',

            'global-advocacy' => 'Joint statements at the United Nations, human rights declarations, and international policy initiatives.',

        ];



        $pageTitle = $matchedDbCategory
            ? $matchedDbCategory->name
            : ($categoryTitles[$selectedCategory] ?? 'News & Announcements');

        $pageBadge = $matchedDbCategory
            ? $matchedDbCategory->name
            : ($categoryBadges[$selectedCategory] ?? 'Global Intelligence');

        $pageDesc = $matchedDbCategory
            ? (trim(strip_tags((string) ($matchedDbCategory->description ?? ''))) ?: "Browse all {$matchedDbCategory->live_posts} published articles and updates in {$matchedDbCategory->name}.")
            : ($categoryDescriptions[$selectedCategory] ?? 'Browse all published records and updates for this section.');



        return view('frontend.news-all', compact('newsPosts', 'selectedCategory', 'categoryCounts', 'activeCategories', 'pageTitle', 'pageBadge', 'pageDesc'));

    }



    /**

     * Store a new comment for a news post.

     */

    public function storeComment(Request $request, string $slug)
    {

        $post = WpPost::whereIn('post_type', ['post', 'resource', 'resources', 'articles', 'announcements'])
            ->where('post_status', 'publish')
            ->where(function ($q) use ($slug) {
                $q->where('post_name', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('ID', (int) $slug);
                }
            })
            ->firstOrFail();

        $id = $post->ID;



        $author = $request->input('name') ?? $request->input('comment_author');

        $email = $request->input('email') ?? $request->input('comment_author_email');

        $body = $request->input('comment') ?? $request->input('comment_content');



        $request->merge([

            'name' => $author,

            'email' => $email,

            'comment' => $body,

        ]);



        $validated = $request->validate([

            'name' => 'required|string|max:100',

            'email' => 'required|email|max:100',

            'comment' => 'required|string|min:3|max:2500',

        ]);



        WpComment::create([

            'comment_post_ID' => $post->ID,

            'comment_author' => strip_tags(trim($validated['name'])),

            'comment_author_email' => trim($validated['email']),

            'comment_author_url' => '',

            'comment_author_IP' => $request->ip() ?? '',

            'comment_date' => now(),

            'comment_date_gmt' => now(),

            'comment_content' => strip_tags(trim($validated['comment'])),

            'comment_karma' => 0,

            'comment_approved' => '1',

            'comment_agent' => substr($request->userAgent() ?? '', 0, 255),

            'comment_type' => 'comment',

            'comment_parent' => 0,

            'user_id' => Auth::id() ?? 0,

        ]);



        return redirect()

            ->to(route('news.show', $post->post_name ?: $post->ID) . '#comments')

            ->with('comment_success', 'Thank you! Your comment has been posted successfully.');

    }





    /**

     * Display the main About Us hub page.

     */

    public function showAbout(?Request $request = null)
    {

        $navItem = NavigationItem::where('url', '/about')

            ->orWhere('slug', 'about')

            ->first();



        $siblings = $navItem ? $navItem->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.about', compact('navItem', 'siblings'));

    }



    /**

     * Display the dedicated Who We Are page.

     */

    public function showWhoWeAre(?Request $request = null)
    {

        $navItem = NavigationItem::where('url', '/about/who-we-are')

            ->orWhere('slug', 'about/who-we-are')

            ->first();



        $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'about')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.who-we-are', compact('navItem', 'parent', 'siblings'));

    }



    /**

     * Display the dedicated Our History page.

     */

    public function showHistory(?Request $request = null)
    {

        $navItem = NavigationItem::where('url', '/about/history')

            ->orWhere('slug', 'about/history')

            ->orWhere('slug', 'about/our-history')

            ->first();



        $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'about')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        $allPresidents = Content::where('type', 'president')

            ->where('published', true)

            ->orderBy('sort')

            ->orderBy('id')

            ->get();



        $currentPresident = $allPresidents->first(fn($p) => !empty($p->data['is_current']));

        $nonCurrent = $allPresidents->filter(fn($p) => !$currentPresident || $p->id !== $currentPresident->id)->values();



        $isHonorary = fn($p) => stripos((string) ($p->data['term'] ?? ''), 'Honorary') !== false

            || stripos((string) ($p->data['tag'] ?? ''), 'Honorary') !== false;



        $taggedHistorical = $nonCurrent

            ->filter(fn($p) => trim((string) ($p->data['tag'] ?? '')) !== '' && !$isHonorary($p))

            ->values();



        $otherTagged = $nonCurrent

            ->filter(fn($p) => trim((string) ($p->data['tag'] ?? '')) !== '' && $isHonorary($p))

            ->values();



        $untagged = $nonCurrent

            ->filter(fn($p) => trim((string) ($p->data['tag'] ?? '')) === '')

            ->values();



        $historicalNeed = $currentPresident ? 3 : 4;

        $featuredHistorical = $taggedHistorical

            ->merge($otherTagged)

            ->merge($untagged)

            ->unique('id')

            ->take($historicalNeed)

            ->sortBy([['sort', 'asc'], ['id', 'asc']])

            ->values();



        $featuredPresidents = $currentPresident

            ? $featuredHistorical->push($currentPresident)->values()

            : $featuredHistorical;



        return view('frontend.history', compact('navItem', 'parent', 'siblings', 'featuredPresidents'));

    }



    /**

     * Display the dedicated IASSW Presidents page.

     */

    public function showPresidents(?Request $request = null)
    {

        $navItem = NavigationItem::where('url', '/about/presidents')

            ->orWhere('slug', 'about/presidents')

            ->first();



        $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'about')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.presidents', compact('navItem', 'parent', 'siblings'));

    }



    /**

     * Display the dedicated Governance & Leadership page.

     */

    public function showGovernance(?Request $request = null)
    {

        $navItem = NavigationItem::where('url', '/about/governance')

            ->orWhere('slug', 'about/governance')

            ->first();



        $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'about')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.governance', compact('navItem', 'parent', 'siblings'));

    }



    /**

     * Display the dedicated IASSW Secretariat & Operations page.

     */

    public function showSecretariat(?Request $request = null)
    {

        $navItem = NavigationItem::where('url', '/about/secretariat')

            ->orWhere('slug', 'about/secretariat')

            ->first();



        $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'about')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.secretariat', compact('navItem', 'parent', 'siblings'));

    }



    /**

     * Display the dedicated Committees & SIGs page.

     */

    public function showCommittees(?Request $request = null)
    {
        $navItem = NavigationItem::where('url', '/about/committees')
            ->orWhere('slug', 'about/committees')
            ->first();

        $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'about')->first();
        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();

        $committees = Content::where('type', 'committee')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $taskforces = Content::where('type', 'taskforce')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $taskforceIntro = \App\Models\Setting::get('about_taskforces_intro')
            ?: 'Two joint taskforces, comprising representatives of IASSW and IFSW, are working collaboratively on two major initiatives: developing AI-related standards linked to the Global Standards for Social Work Education and Training (2020) and reviewing the Global Social Work Statement of Ethical Principles (2018). Their work began in December 2026 and will involve extensive consultation with IASSW and IFSW members globally, as well as with other relevant stakeholders. Each taskforce will submit its proposed substantive output, together with an accompanying report documenting the process, consultations and recommendations. The outputs will be presented to the IASSW and IFSW Boards in Paris in June 2028 for consideration and finalisation.';

        $establishedSigs = Content::where('type', 'sig')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->filter(fn($s) => strtolower((string) ($s->data['status'] ?? 'Active')) === 'active')
            ->values();

        return view('frontend.committees', compact('navItem', 'parent', 'siblings', 'committees', 'taskforces', 'taskforceIntro', 'establishedSigs'));
    }

    /**
     * Display a dedicated detail page for a Standing Committee or Joint IASSW–IFSW Taskforce.
     */
    public function showCommitteeSingle(string $slug)
    {
        $committees = Content::where('type', 'committee')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $taskforces = Content::where('type', 'taskforce')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $all = $committees->concat($taskforces);
        $needle = strtolower(trim($slug));

        $item = $all->first(function ($c) use ($needle) {
            $d = $c->data ?? [];
            $storedSlug = strtolower(trim((string) ($d['slug'] ?? '')));
            $titleSlug = strtolower(\Illuminate\Support\Str::slug((string) ($d['title'] ?? ($d['name'] ?? ''))));
            return ($storedSlug !== '' && $storedSlug === $needle)
                || ($titleSlug !== '' && $titleSlug === $needle)
                || ((string) $c->id === $needle);
        });

        if (!$item) {
            abort(404);
        }

        $isTaskforce = $item->type === 'taskforce';
        $committeeIndex = null;
        if (!$isTaskforce) {
            foreach ($committees as $idx => $cm) {
                if ((int) $cm->id === (int) $item->id) {
                    $committeeIndex = $idx + 1;
                    break;
                }
            }
        }

        $taskforceIntro = \App\Models\Setting::get('about_taskforces_intro')
            ?: 'Two joint taskforces, comprising representatives of IASSW and IFSW, are working collaboratively on two major initiatives: developing AI-related standards linked to the Global Standards for Social Work Education and Training (2020) and reviewing the Global Social Work Statement of Ethical Principles (2018). Their work began in December 2026 and will involve extensive consultation with IASSW and IFSW members globally, as well as with other relevant stakeholders. Each taskforce will submit its proposed substantive output, together with an accompanying report documenting the process, consultations and recommendations. The outputs will be presented to the IASSW and IFSW Boards in Paris in June 2028 for consideration and finalisation.';

        return view('frontend.committee-detail', compact(
            'item',
            'isTaskforce',
            'committeeIndex',
            'taskforceIntro',
            'committees',
            'taskforces'
        ));
    }

    /**
     * Display the official IASSW Statement on Social Work Research (Panama, 4 April 2024).
     */
    public function showResearchStatement()
    {
        return view('frontend.research-statement');
    }



    /**

     * Display the dedicated Global Representation & Regions page.

     */

    public function showRepresentation(?Request $request = null)
    {

        $navItem = NavigationItem::where('url', '/about/representation')

            ->orWhere('slug', 'about/representation')

            ->first();



        $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'about')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.representation', compact('navItem', 'parent', 'siblings'));

    }



    /**

     * Display the dedicated Statements & Policy Positions page.

     */

    public function showStatements(?Request $request = null)
    {

        $navItem = NavigationItem::where('url', '/about/statements')

            ->orWhere('slug', 'about/statements')

            ->first();



        $parent = $navItem && $navItem->parent_id ? $navItem->parent : NavigationItem::where('slug', 'about')->first();

        $siblings = $parent ? $parent->children()->where('is_active', true)->orderBy('sort_order')->get() : collect();



        return view('frontend.statements', compact('navItem', 'parent', 'siblings'));

    }




    /**
     * Display the dedicated Member Portal Login page.
     */
    public function showMemberLogin(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (in_array($user->role, ['superadmin', 'admin', 'editor'])) {
                return redirect('/admin')->with('info', 'You are currently logged in as Administrator (' . $user->name . '). Member Login is strictly for public members.');
            }
            if ($user->isMember()) {
                return redirect()->route('members.portal')->with('info', 'You are already logged in as ' . $user->name . '.');
            }
        }

        return view('frontend.member-login');
    }

    /**
     * Handle authentication attempt for Member Portal.
     * Strictly restricted to public members - admins must login at /admin/login.
     */
    public function handleMemberLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember', true);

        // Pre-check: If this email belongs to an administrative account, reject immediately
        $adminAccount = \App\Models\User::where('email', $credentials['email'])
            ->orWhere('email', str_ends_with($credentials['email'], '@iassw-aiets.org')
                ? str_replace('@iassw-aiets.org', '@iassw.org', $credentials['email'])
                : (str_ends_with($credentials['email'], '@iassw.org')
                    ? str_replace('@iassw.org', '@iassw-aiets.org', $credentials['email'])
                    : $credentials['email']))
            ->first();

        if ($adminAccount && in_array($adminAccount->role, ['superadmin', 'admin', 'editor'])) {
            return back()->withInput($request->only('email', 'remember'))
                ->with('error', '⛔ Access Denied: Administrator accounts cannot log in through the Member Login. Please use the Admin Login at ' . url('/admin/login') . '.');
        }

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Strict role guard: only members / public users can log in via member login
            if (in_array($user->role, ['superadmin', 'admin', 'editor']) || !$user->isMember()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withInput($request->only('email', 'remember'))
                    ->with('error', '⛔ Access Denied: Administrator accounts cannot log in through the Member Login. Please use the Admin Login at ' . url('/admin/login') . '.');
            }

            $request->session()->regenerate();
            $request->session()->forget('url.intended');

            $redirectTo = trim((string) $request->input('redirect', ''));
            if (
                $redirectTo !== ''
                && str_starts_with($redirectTo, '/')
                && !str_starts_with($redirectTo, '//')
                && !str_starts_with($redirectTo, '/admin')
                && !str_contains($redirectTo, "\r")
                && !str_contains($redirectTo, "\n")
            ) {
                return redirect()->to($redirectTo)->with('success', 'Welcome back, ' . $user->name . '!');
            }

            return redirect()->route('members.portal')->with('success', 'Welcome back to the IASSW Member Portal, ' . $user->name . '!');
        }

        return back()->withInput($request->only('email', 'remember'))
            ->with('error', 'Invalid email or password. Please verify your credentials or contact secretary25@iassw-aiets.org.');
    }

    /**
     * Display the comprehensive main Membership page.
     */
    public function showMembership(Request $request)
    {
        return view('frontend.members');
    }

    /**
     * Display the detailed Membership Categories breakdown (100% dynamic from DB).
     */
    public function showMembershipCategories(Request $request)
    {
        $plans = \App\Models\MembershipPlan::where('is_active', true)
            ->with(['categoryPrices.economicCategory'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $economicCategories = \App\Models\EconomicCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->keyBy('code');

        $activePublicOffers = \Illuminate\Support\Facades\Schema::hasTable('membership_discounts')
            ? \App\Models\MembershipDiscount::with('plan')
                ->where('is_active', true)
                ->where('show_on_frontend', true)
                ->orderByDesc('discount_value')
                ->get()
                ->filter(fn($d) => $d->is_currently_valid)
                ->values()
            : collect();

        $planDiscounts = $activePublicOffers
            ->filter(fn($d) => !empty($d->membership_plan_id))
            ->groupBy('membership_plan_id');

        $secretaryName = (string) \App\Models\Setting::get('membership_secretary_name', 'Dr. Janestic Mwende-Twikirize');
        $secretaryRole = (string) \App\Models\Setting::get('membership_secretary_role', 'IASSW Secretary');
        $secretaryEmail = (string) \App\Models\Setting::get('membership_secretary_email', 'secretary25@iassw-aiets.org');

        return view('frontend.membership-categories', compact(
            'plans',
            'economicCategories',
            'activePublicOffers',
            'planDiscounts',
            'secretaryName',
            'secretaryRole',
            'secretaryEmail'
        ));
    }

    /**
     * Display the dedicated Why Join Us page (Figma matched).
     */
    public function showWhyJoin(Request $request)
    {
        $benefits = Content::where('type', 'benefit')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $whyJoinSettings = \App\Http\Controllers\Admin\ContentController::getWhyJoinSettings();

        return view('frontend.membership-why-join', compact('benefits', 'whyJoinSettings'));
    }

    /**
     * Display the Member Recognition, Awards & Grants page (Figma Node 1505:4361 matched).
     */
    public function showMembershipRecognition(Request $request)
    {
        $cmsAwards = \App\Models\Content::rows('member_award');
        $cmsProjects = \App\Models\Content::rows('project');
        $cmsFaqs = \App\Models\Content::rows('faq');

        return view('frontend.membership-recognition', compact('cmsAwards', 'cmsProjects', 'cmsFaqs'));
    }

    /**
     * Display the dedicated Membership FAQs page.
     */
    public function showMembershipFaq(Request $request)
    {
        $cmsFaqs = \App\Models\Content::rows('faq');

        return view('frontend.membership-faq', compact('cmsFaqs'));
    }

    /**
     * Display the dedicated Regions Overview page (/regions/overview).
     */
    public function showRegionsOverview()
    {
        $regions = Content::where('type', 'region')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        return view('frontend.regions-overview', compact('regions'));
    }

    private function showRegion(string $slug, ?NavigationItem $navItem = null, $siblings = null)
    {
        $defaults = config('regions.'.$slug);
        abort_unless($defaults, 404);
        $allCmsRegions = Content::where('type', 'region')->where('published', true)->orderBy('sort')->orderBy('id')->get();
        $record = $allCmsRegions->first(fn ($row) => strtoupper(trim($row->data['abbr'] ?? '')) === $defaults['abbr']
                || trim($row->data['page_url'] ?? '', '/') === 'regions/'.$slug);
        $region = array_replace($defaults, $record?->data ?? []);
        $region['title'] = $region['title'] ?: ($navItem?->page_title ?: $defaults['title']);
        if (!$record) {
            $region['president_photo'] = 'images/regions-profiles/'.strtolower($defaults['abbr']).'-president.jpg';
        }

        $otherRegions = $allCmsRegions
            ->filter(fn ($row) => strtoupper(trim($row->data['abbr'] ?? '')) !== $defaults['abbr'])
            ->values();

        if ($otherRegions->isEmpty()) {
            $otherRegions = collect(config('regions'))
                ->except($slug)
                ->map(fn ($r) => (object) ['data' => $r])
                ->values();
        }

        $regionalNews = Content::where('type', 'regional_news')
            ->where('published', true)
            ->orderBy('sort')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view()->first(['frontend.region-'.$slug, 'frontend.region-detail'], compact('region', 'slug', 'navItem', 'siblings', 'otherRegions', 'regionalNews'));
    }

    /**
     * Show the online Membership Application and Registration form.
     */
    public function showMembershipJoin(Request $request)
    {
        return view('frontend.membership-join');
    }

    /**
     * Process online Membership Application submission.
     */
    public function handleMembershipJoin(Request $request)
    {
        if ($request->input('submission_type') === 'bulk') {
            $validated = $request->validate([
                'payment_type' => 'required|string|max:50',
                'invoice_number' => 'required|string|max:50',
                'org_billing' => 'required|string|max:255',
                'country' => 'required|string|max:10',
                'contact_email' => 'required|email|max:150',
                'spreadsheet' => 'nullable|file|max:20480',
            ]);

            return back()->with('success', 'Your bulk membership submission has been received successfully! Our secretariat will review the organization list and issue the consolidated payment receipt.');
        }

        $validated = $request->validate([
            'category' => 'required|in:school,individual,life,affiliate,student',
            'country' => 'required|string|size:2',
            'first_name' => 'required|string|max:120',
            'last_name' => 'nullable|string|max:120',
            'user_email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:40',
            'institution_name' => 'nullable|string|max:250',
            'department' => 'nullable|string|max:250',
            'institution_url' => 'nullable|url|max:250',
            'payment_method' => 'required|in:bank_wire,invoice,card',
            'student_id' => 'nullable|string|max:100',
            'password' => 'nullable|string|min:6',
        ]);

        try {
            $result = \App\Services\MembershipService::registerApplication($validated);
            session()->put('membership_application', $result);

            return redirect()->route('members.join.confirmation')
                ->with('success', 'Your membership application has been submitted successfully! Application reference: ' . $result['application_ref']);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Unable to complete application: ' . $e->getMessage());
        }
    }

    /**
     * Show Membership Application confirmation and invoice voucher.
     */
    public function showMembershipConfirmation(Request $request)
    {
        return view('frontend.membership-confirmation');
    }

    /**
     * Show Member-Only Exclusive Portal.
     */
    public function showMemberPortal(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('member.login', ['redirect' => '/members/portal'])
                ->with('error', '🔒 Member Login Required: Please log in with an active IASSW Member account to access the Member Portal.');
        }

        $user = Auth::user();
        if (!$user->isMember() && !in_array($user->role, ['superadmin', 'admin', 'editor'])) {
            return redirect()->route('member.login')
                ->with('error', '⛔ Access Denied: Your account does not have an active Member subscription.');
        }

        return view('frontend.member-portal');
    }

    /**
     * Display the IASSW Media Gallery (Images & Videos + Official YouTube Channel Feed).
     */
    public function gallery(Request $request)
    {
        $categories = \App\Http\Controllers\Admin\GalleryController::activeCategoryNames();
        $selectedCategory = $request->query('category', 'all');
        $selectedType = $request->query('type', 'all');
        if (!in_array($selectedType, ['all', 'image', 'video'], true)) {
            $selectedType = 'all';
        }

        $baseQuery = \App\Models\GalleryItem::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('event_date')
            ->orderByDesc('id');

        if ($selectedCategory !== 'all' && in_array($selectedCategory, $categories, true)) {
            $baseQuery->where('category', $selectedCategory);
        }

        $imagesCount = (clone $baseQuery)->where('media_type', 'image')->count();
        $adminVideosCount = (clone $baseQuery)->where('media_type', 'video')->count();

        $query = clone $baseQuery;
        if ($selectedType !== 'all') {
            $query->where('media_type', $selectedType);
        }

        $items = $query->paginate(18)->withQueryString();

        $yt = app(\App\Services\YouTubeService::class);
        $youtubeChannelId = $yt->getChannelId();
        $youtubeChannelUrl = $yt->getChannelUrl();
        $youtubeVideos = $yt->getLatestVideos(9);
        $videosCount = $adminVideosCount + count($youtubeVideos);

        return view('frontend.gallery', compact(
            'items',
            'categories',
            'selectedCategory',
            'selectedType',
            'imagesCount',
            'videosCount',
            'youtubeChannelId',
            'youtubeChannelUrl',
            'youtubeVideos'
        ));
    }

    /**
     * Serve dynamic RSS 2.0 XML feed for latest published IASSW news & announcements.
     */
    public function rssFeed()
    {
        $siteTitle = \App\Models\Setting::get('company_name', 'IASSW - International Association of Schools of Social Work');
        $siteDesc = \App\Models\Setting::get('meta_description', 'Latest news, events, and announcements from IASSW.');
        $siteUrl = url('/');
        $feedUrl = url('/rss');

        $posts = WpPost::published()
            ->posts()
            ->orderByDesc('post_date')
            ->limit(25)
            ->get();

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<rss version=\"2.0\" xmlns:atom=\"http://www.w3.org/2005/Atom\">\n";
        $xml .= "  <channel>\n";
        $xml .= "    <title>" . htmlspecialchars((string) $siteTitle, ENT_XML1, 'UTF-8') . "</title>\n";
        $xml .= "    <link>" . htmlspecialchars($siteUrl, ENT_XML1, 'UTF-8') . "</link>\n";
        $xml .= "    <description>" . htmlspecialchars((string) $siteDesc, ENT_XML1, 'UTF-8') . "</description>\n";
        $xml .= "    <language>en</language>\n";
        $xml .= "    <atom:link href=\"" . htmlspecialchars($feedUrl, ENT_XML1, 'UTF-8') . "\" rel=\"self\" type=\"application/rss+xml\" />\n";

        foreach ($posts as $post) {
            $slug = $post->post_name ?: $post->ID;
            $link = url('/news/' . $slug);
            $title = trim(strip_tags((string) $post->post_title));
            $excerpt = trim(strip_tags((string) ($post->post_excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $post->post_content), 260))));
            $pubDate = $post->post_date ? \Carbon\Carbon::parse($post->post_date)->toRfc2822String() : now()->toRfc2822String();

            $xml .= "    <item>\n";
            $xml .= "      <title>" . htmlspecialchars($title, ENT_XML1, 'UTF-8') . "</title>\n";
            $xml .= "      <link>" . htmlspecialchars($link, ENT_XML1, 'UTF-8') . "</link>\n";
            $xml .= "      <guid isPermaLink=\"true\">" . htmlspecialchars($link, ENT_XML1, 'UTF-8') . "</guid>\n";
            $xml .= "      <pubDate>" . $pubDate . "</pubDate>\n";
            $xml .= "      <description>" . htmlspecialchars($excerpt, ENT_XML1, 'UTF-8') . "</description>\n";
            $xml .= "    </item>\n";
        }

        $xml .= "  </channel>\n";
        $xml .= "</rss>\n";

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    /**
     * Load all published Special Interest Groups (SIGs) from the CMS contents table.
     */
    private function loadSigRecords(): \Illuminate\Support\Collection
    {
        return Content::where('type', 'sig')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->map(function ($row) {
                $d = is_array($row->data) ? $row->data : (json_decode((string) $row->data, true) ?: []);
                $title = trim((string) ($d['title'] ?? 'Special Interest Group'));
                $slug = trim((string) ($d['slug'] ?? ''));
                if ($slug === '') {
                    $slug = \Illuminate\Support\Str::slug($title);
                }
                $statusRaw = strtolower(trim((string) ($d['status'] ?? '')));
                $hasDetails = trim(strip_tags((string) ($d['purpose'] ?? ''))) !== '';
                $isActive = $statusRaw !== ''
                    ? str_contains($statusRaw, 'active') || str_contains($statusRaw, 'final')
                    : $hasDetails;

                $imgRaw = trim((string) ($d['image'] ?? ''));
                $imageUrl = null;
                if ($imgRaw !== '') {
                    if (\Illuminate\Support\Str::startsWith($imgRaw, ['http://', 'https://', '/'])) {
                        $imageUrl = $imgRaw;
                    } elseif (file_exists(public_path('storage/' . $imgRaw))) {
                        $imageUrl = asset('storage/' . $imgRaw);
                    } elseif (file_exists(public_path('images/' . $imgRaw))) {
                        $imageUrl = asset('images/' . $imgRaw);
                    }
                }

                return [
                    'id' => $row->id,
                    'title' => $title,
                    'full_title' => trim((string) ($d['full_title'] ?? ('IASSW Special Interest Group on ' . $title))),
                    'slug' => $slug,
                    'status' => $isActive ? 'Active' : 'In Development',
                    'is_active' => $isActive,
                    'summary' => trim(strip_tags((string) ($d['text'] ?? ''))),
                    'purpose' => (string) ($d['purpose'] ?? ''),
                    'activities' => (string) ($d['activities'] ?? ''),
                    'membership' => (string) ($d['membership'] ?? ''),
                    'leadership' => (string) ($d['leadership'] ?? ''),
                    'contact' => (string) ($d['contact'] ?? ''),
                    'pending_note' => trim((string) ($d['pending_note'] ?? '')),
                    'image_url' => $imageUrl,
                    'url' => route('sigs.show', $slug),
                ];
            })
            ->values();
    }

    /**
     * Special Interest Groups Hub (/sigs and /sigs/overview).
     */
    public function showSigs()
    {
        $sigSettings = \App\Http\Controllers\Admin\ContentController::getSigSettings();
        $showDeveloping = ($sigSettings['sig_show_developing'] ?? '1') === '1';

        $allSigs = $this->loadSigRecords();
        $activeSigs = $allSigs->where('is_active', true)->values();
        $developingSigs = $showDeveloping ? $allSigs->where('is_active', false)->values() : collect();

        return view('frontend.sigs', compact('allSigs', 'activeSigs', 'developingSigs', 'sigSettings'));
    }

    /**
     * Dedicated Individual Special Interest Group Page (/sigs/{slug}).
     */
    public function showSigSingle(string $slug)
    {
        $sigSettings = \App\Http\Controllers\Admin\ContentController::getSigSettings();
        $showDeveloping = ($sigSettings['sig_show_developing'] ?? '1') === '1';

        $allSigs = $this->loadSigRecords();
        $slugClean = strtolower(trim($slug));

        $sig = $allSigs->first(fn($s) => strtolower($s['slug']) === $slugClean)
            ?: $allSigs->first(fn($s) => \Illuminate\Support\Str::slug($s['title']) === $slugClean);

        if (!$sig || (!$sig['is_active'] && !$showDeveloping)) {
            return redirect()->route('sigs');
        }

        $activeSigs = $allSigs->where('is_active', true)->values();
        $developingSigs = $showDeveloping ? $allSigs->where('is_active', false)->values() : collect();

        return view('frontend.sig-single', compact('sig', 'allSigs', 'activeSigs', 'developingSigs', 'sigSettings'));
    }

    /**
     * About Us -> Special Interest Groups Overview (/about/special-interest-groups).
     */
    public function showAboutSigs()
    {
        $sigSettings = \App\Http\Controllers\Admin\ContentController::getSigSettings();
        $allSigs = $this->loadSigRecords();
        $activeSigs = $allSigs->where('is_active', true)->values();
        $developingSigs = $allSigs->where('is_active', false)->values();

        return view('frontend.about-sigs', compact('allSigs', 'activeSigs', 'developingSigs', 'sigSettings'));
    }

    /**
     * Contribute a Resource Page (/resources/contribute).
     */
    public function showContributeResource()
    {
        $countries = \App\Models\Country::orderBy('name', 'asc')->get(['id', 'name', 'iso2']);
        $user = auth()->user();

        return view('frontend.resources-contribute', compact('countries', 'user'));
    }

    /**
     * Handle Resource Contribution Submission (saved as pending review in CMS Resources).
     */
    public function submitContributeResource(Request $request)
    {
        $validated = $request->validate([
            'contributor_name' => 'required|string|max:150',
            'contributor_email' => 'required|email|max:150',
            'organization' => 'nullable|string|max:200',
            'country' => 'required|string|max:120',
            'resource_title' => 'required|string|max:250',
            'resource_type' => 'required|string|max:120',
            'description' => 'required|string|max:5000',
            'external_url' => 'nullable|url|max:500',
            'resource_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
            'rights_confirmed' => 'accepted',
        ], [
            'rights_confirmed.accepted' => 'Please confirm that you have permission to share this resource with IASSW.',
        ]);

        $fileUrl = trim((string) ($validated['external_url'] ?? ''));
        $fileTag = $fileUrl !== '' ? 'Link' : 'Submission';

        if ($request->hasFile('resource_file')) {
            $uploaded = $request->file('resource_file');
            $ext = strtolower($uploaded->getClientOriginalExtension());
            $path = $uploaded->store('resource_contributions', 'public');
            $fileUrl = asset('storage/' . $path);
            $fileTag = strtoupper($ext);
        }

        $metaParts = [
            date('Y'),
            $validated['country'],
            $fileTag,
            'Submitted by ' . $validated['contributor_name'],
        ];

        $orgLine = !empty($validated['organization']) ? " ({$validated['organization']})" : '';
        $bodyHtml = '<p>' . nl2br(e($validated['description'])) . '</p>'
            . '<p><small><strong>Submitted by:</strong> ' . e($validated['contributor_name']) . e($orgLine)
            . ' &bull; ' . e($validated['contributor_email']) . '</small></p>';

        Content::create([
            'type' => 'resource',
            'data' => [
                'type' => $validated['resource_type'],
                'title' => $validated['resource_title'],
                'text' => $bodyHtml,
                'meta' => implode(' • ', $metaParts),
                'url' => $fileUrl,
            ],
            'sort' => 0,
            'published' => false, // Pending Secretariat review before publishing
            'published_at' => now(),
        ]);

        return redirect()->route('resources.contribute')
            ->with('success', 'Thank you for your contribution! Your resource has been submitted to the IASSW Secretariat for review and publication.');
    }
}
