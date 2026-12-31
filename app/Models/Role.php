<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public const ROLES = [
        'superadmin' => 'Super Administrator',
        'admin'      => 'Administrator',
        'editor'     => 'Editor',
        'client'     => 'Client (Preview / Read Only)',
        'member'     => 'Member',
        'user'       => 'Normal User',
        'public'     => 'Public (Anyone)',
    ];

    public const MENU_TREE = [
        'dashboard' => [
            'key'      => 'manage_dashboard',
            'label'    => 'Dashboard',
            'icon'     => 'fas fa-tachometer-alt',
            'submenus' => [
                'menu_dashboard' => [
                    'label' => 'Main Dashboard & KPI Statistics',
                    'route' => '/admin',
                    'desc'  => 'System overview metrics, recent news & members count',
                ],
            ],
        ],
        'posts' => [
            'key'      => 'manage_posts',
            'label'    => 'Posts (News, Resources & Events)',
            'icon'     => 'fas fa-thumbtack',
            'submenus' => [
                'menu_posts_all'        => ['label' => 'All Posts', 'route' => '/admin/news', 'desc' => 'View list of all News, Resources, Events & Updates'],
                'menu_posts_create'     => ['label' => 'Add Post (+)', 'route' => '/admin/news/create', 'desc' => 'Write and publish a new post / article'],
                'menu_posts_categories' => ['label' => 'Categories', 'route' => '/admin/news/categories', 'desc' => 'Organise posts into topics & categories'],
                'menu_posts_tags'       => ['label' => 'Tags', 'route' => '/admin/news/tags', 'desc' => 'Tag keywords for post search and filtering'],
            ],
        ],
        'members' => [
            'key'      => 'manage_members',
            'label'    => 'Membership System',
            'icon'     => 'fas fa-id-card',
            'submenus' => [
                'menu_applications'        => ['label' => 'Applications', 'route' => '/admin/applications', 'desc' => 'Review, approve, reject & record payments for membership applications'],
                'menu_members_all'         => ['label' => 'Members Directory', 'route' => '/admin/members', 'desc' => 'Search, filter, report & export all institutional & individual members'],
                'menu_members_create'      => ['label' => 'Add New Member (+)', 'route' => '/admin/members/create', 'desc' => 'Register a new member record directly into directory'],
                'menu_members_bulk_import' => ['label' => 'Bulk School Import', 'route' => '/admin/members/bulk-import', 'desc' => 'Upload CSV/Excel bulk school membership rosters'],
                'menu_wire_proofs'         => ['label' => 'Wire Transfer Proofs', 'route' => '/admin/wire-proofs', 'desc' => 'Verify bank/wire transfer receipts & trigger renewal reminders'],
            ],
        ],
        'emails' => [
            'key'      => 'manage_emails',
            'label'    => 'Email Management',
            'icon'     => 'fas fa-envelope-open-text',
            'submenus' => [
                'menu_email_templates'           => ['label' => 'All Email Templates', 'route' => '/admin/email-templates', 'desc' => 'Manage dynamic welcome letters, certificates & custom mailers'],
                'menu_email_templates_create'    => ['label' => 'Add New Template (+)', 'route' => '/admin/email-templates/create', 'desc' => 'Create a new dynamic email or certificate template'],
                'menu_email_categories'          => ['label' => 'Email Categories', 'route' => '/admin/email-categories', 'desc' => 'Create & manage dynamic email & certificate categories'],
                'menu_email_certificate_preview' => ['label' => 'Certificate & Letter Preview', 'route' => '/admin/email-templates/preview-certificate', 'desc' => 'Preview official Student/Member certificate & confirmation letter'],
            ],
        ],
        'gallery' => [
            'key'      => 'manage_gallery',
            'label'    => 'Media Gallery',
            'icon'     => 'fas fa-photo-video',
            'submenus' => [
                'menu_gallery_images' => ['label' => 'Images', 'route' => '/admin/gallery?type=image', 'desc' => 'Manage uploaded gallery photographs and image albums'],
                'menu_gallery_videos' => ['label' => 'Videos', 'route' => '/admin/gallery?type=video', 'desc' => 'Manage video gallery items & YouTube playlist embeds'],
                'menu_gallery_all'    => ['label' => 'All Media', 'route' => '/admin/gallery', 'desc' => 'Browse and manage all images and videos together'],
            ],
        ],
        'masters' => [
            'key'      => 'manage_masters',
            'label'    => 'Masters (Locations, Plans, Forms & Config)',
            'icon'     => 'fas fa-database',
            'submenus' => [
                'menu_master_countries'          => ['label' => 'Countries Master & GDP', 'route' => '/admin/countries', 'desc' => 'Manage countries list, ISO codes & GDP economic mapping'],
                'menu_master_states'             => ['label' => 'States Master', 'route' => '/admin/states', 'desc' => 'Manage states & provinces by country'],
                'menu_master_cities'             => ['label' => 'Cities Master', 'route' => '/admin/cities', 'desc' => 'Manage cities directory by state/country'],
                'menu_master_economic_tiers'     => ['label' => 'Economic Tiers', 'route' => '/admin/economic-categories', 'desc' => 'Configure GDP economic categories & pricing multipliers'],
                'menu_membership_plans'          => ['label' => 'Membership Plans', 'route' => '/admin/membership-plans', 'desc' => 'Manage membership plans, fee tiers & country overrides'],
                'menu_master_plan_categories'    => ['label' => 'Plan Categories', 'route' => '/admin/membership-categories', 'desc' => 'Manage membership plan category definitions'],
                'menu_master_pricing_matrix'     => ['label' => 'GDP Pricing Matrix', 'route' => '/admin/membership-plans/pricing-matrix', 'desc' => 'View and edit plan prices across economic tiers'],
                'menu_master_discounts'          => ['label' => 'Discounts & Offers', 'route' => '/admin/discounts', 'desc' => 'Manage promo codes, bulk school discounts & seasonal offers'],
                'menu_master_forms'              => ['label' => 'Form Builder', 'route' => '/admin/forms', 'desc' => 'Create & customise dynamic membership registration forms'],
                'menu_master_payment_gateways'   => ['label' => 'Payment Gateways', 'route' => '/admin/payment-gateways', 'desc' => 'Configure Stripe, PayPal & Bank/Wire payment gateways'],
                'menu_master_gallery_categories' => ['label' => 'Gallery Categories', 'route' => '/admin/gallery-categories', 'desc' => 'Manage photo & video gallery categories'],
                'menu_master_podcast_categories' => ['label' => 'Podcast Categories', 'route' => '/admin/podcast-categories', 'desc' => 'Manage social work podcast categories'],
            ],
        ],
        'presidents' => [
            'key'      => 'manage_presidents',
            'label'    => 'Presidents & Leaders',
            'icon'     => 'fas fa-user-tie',
            'submenus' => [
                'menu_presidents_all'    => ['label' => 'All Presidents List', 'route' => '/admin/content/president', 'desc' => 'View current, honorary & historical presidents profiles'],
                'menu_presidents_create' => ['label' => 'Add New President (+)', 'route' => '/admin/content/president/create', 'desc' => 'Add a new president or executive leader profile'],
            ],
        ],
        'menus' => [
            'key'      => 'manage_menus',
            'label'    => 'Pages & Navigation Menus',
            'icon'     => 'fas fa-sitemap',
            'submenus' => [
                'menu_menus_all'    => ['label' => 'All Menus & Dynamic Pages', 'route' => '/admin/menus', 'desc' => 'Manage header / footer navigation trees & custom pages'],
                'menu_menus_create' => ['label' => 'Add New Page (+)', 'route' => '/admin/menus/create', 'desc' => 'Create a brand new custom page route and layout'],
            ],
        ],
        'cms' => [
            'key'      => 'manage_cms',
            'label'    => 'Page Sections CMS',
            'icon'     => 'fas fa-layer-group',
            'submenus' => [
                'menu_cms_home_page'       => ['label' => 'Home Page Manager', 'route' => '/admin/home-page', 'desc' => 'Manage Home Page hero slides, videos & homepage sections'],
                'menu_cms_governance_page'  => ['label' => 'Governance Page Manager', 'route' => '/admin/governance-page', 'desc' => 'Manage Governance & Leadership page settings'],
                'menu_cms_secretariat_page' => ['label' => 'Secretariat Page Manager', 'route' => '/admin/secretariat-page', 'desc' => 'Manage Secretariat HQ, staff, responsibilities, contacts & enquiries'],
                'menu_cms_committee'       => ['label' => 'Standing Committees', 'route' => '/admin/content/committee', 'desc' => 'Manage IASSW Standing Committees, Chairs & Co-chairs'],
                'menu_cms_taskforce'       => ['label' => 'Joint Taskforces', 'route' => '/admin/content/taskforce', 'desc' => 'Manage Joint IASSW–IFSW Taskforces'],
                'menu_cms_history'         => ['label' => 'History Timeline', 'route' => '/admin/content/history', 'desc' => 'Milestones and chronological timeline'],
                'menu_cms_governance'      => ['label' => 'Governance Bodies', 'route' => '/admin/content/governance', 'desc' => 'Board, committees, and executive bodies'],
                'menu_cms_board_member'    => ['label' => 'Board Members', 'route' => '/admin/content/board_member', 'desc' => 'Board of Directors member profiles, photos & bios'],
                'menu_cms_benefit'         => ['label' => 'Benefits (Why Join IASSW)', 'route' => '/admin/content/benefit', 'desc' => 'Dynamic Why Join IASSW benefits & page settings'],
                'menu_cms_category'        => ['label' => 'Membership Categories Info', 'route' => '/admin/content/category', 'desc' => 'Membership category descriptions'],
                'menu_cms_member_award'    => ['label' => 'Member Awards', 'route' => '/admin/content/member_award', 'desc' => 'Honours, medals, and award winners'],
                'menu_cms_faq'             => ['label' => 'Membership FAQs', 'route' => '/admin/content/faq', 'desc' => 'Frequently asked questions on membership'],
                'menu_cms_region'          => ['label' => 'IASSW Regions', 'route' => '/admin/content/region', 'desc' => 'Five regional associations, logos & presidents'],
                'menu_cms_sig'             => ['label' => 'Special Interest Groups (SIGs)', 'route' => '/admin/content/sig', 'desc' => 'Thematic special interest groups & invitations'],
                'menu_cms_research_area'   => ['label' => 'Research Areas', 'route' => '/admin/content/research_area', 'desc' => 'Core research fields and priorities'],
                'menu_cms_project'         => ['label' => 'Funded Projects', 'route' => '/admin/content/project', 'desc' => 'International funded grants and initiatives'],
                'menu_cms_episode'         => ['label' => 'Podcast Episodes', 'route' => '/admin/content/episode', 'desc' => 'Social work podcast recordings and notes'],
            ],
        ],
        'access' => [
            'key'      => 'manage_access',
            'label'    => 'Access Control',
            'icon'     => 'fas fa-shield-alt',
            'submenus' => [
                'menu_roles' => ['label' => 'Roles & Permissions Master', 'route' => '/admin/roles-permissions', 'desc' => 'Grant and revoke menu & submenu permissions'],
                'menu_users' => ['label' => 'Users Accounts Management', 'route' => '/admin/users', 'desc' => 'Staff and user account records'],
            ],
        ],
        'system' => [
            'key'      => 'manage_system',
            'label'    => 'System & Tools',
            'icon'     => 'fas fa-cogs',
            'submenus' => [
                'menu_settings'      => ['label' => 'Setting Master & DB Backups', 'route' => '/admin/settings', 'desc' => 'Site branding, SEO, IP blocklist & database exports'],
                'menu_deploy_runner' => ['label' => 'Deploy & Artisan Runner', 'route' => '/admin/deploy-runner', 'desc' => 'Artisan maintenance commands & server sync'],
            ],
        ],
    ];

    public const ACTION_PERMISSIONS = [
        'can_view'   => 'View & Read Records',
        'can_create' => 'Create & Add New Records',
        'can_edit'   => 'Edit & Update Existing Records',
        'can_delete' => 'Delete & Trash Records',
        'can_export' => 'Export CSV & Data Reports',
    ];

    public const MENU_PERMISSIONS = [
        'manage_dashboard'  => 'Dashboard & KPI Stats',
        'manage_posts'      => 'Posts, News, Events & Resources',
        'manage_categories' => 'Categories & Tags',
        'manage_members'    => 'Membership System & Applications',
        'manage_emails'     => 'Email Management (Templates, Categories & Certificates)',
        'manage_gallery'    => 'Media Gallery (Images & Videos)',
        'manage_masters'    => 'Masters (Countries, Plans, Discounts, Forms, Gateways)',
        'manage_presidents' => 'Presidents & Leaders CMS',
        'manage_cms'        => 'Page Sections CMS',
        'manage_menus'      => 'Navigation Menus & Dynamic Pages',
        'manage_users'      => 'Users Accounts Management',
        'manage_roles'      => 'Roles & Permissions Master',
        'manage_settings'   => 'Setting Master & DB Backups',
        'deploy_runner'     => 'Deploy & Artisan Maintenance Runner',
    ];

    public const PERMISSIONS = [
        // Menu permissions
        'manage_dashboard'  => 'View Dashboard & Global KPI Stats',
        'manage_posts'      => 'Manage Posts, News, Resources & Events',
        'manage_categories' => 'Manage Categories & Tags',
        'manage_members'    => 'Manage Membership System & Applications',
        'manage_emails'     => 'Manage Email Templates, Categories & Certificates',
        'manage_gallery'    => 'Manage Media Gallery (Images & Videos)',
        'manage_masters'    => 'Manage All Master Data (Locations, Plans, Discounts, Forms, Gateways)',
        'manage_presidents' => 'Manage Presidents & Leaders CMS',
        'manage_cms'        => 'Manage Page Sections CMS',
        'manage_menus'      => 'Manage Navigation Menus & Dynamic Pages',
        'manage_users'      => 'Manage Users Accounts',
        'manage_roles'      => 'Manage Roles & Permissions Master',
        'manage_settings'   => 'Setting Master & Database Backups',
        'deploy_runner'     => 'Deploy & Artisan Maintenance Runner',

        // Action capabilities
        'can_view'          => 'View Records & Lists',
        'can_create'        => 'Create & Add New Records',
        'can_edit'          => 'Edit & Update Existing Records',
        'can_delete'        => 'Delete Records',
        'can_export'        => 'Export CSV & Data Reports',
    ];

    public const ROLE_PERMISSIONS = [
        'superadmin' => ['*'],
        'admin'      => [
            'manage_dashboard',
            'manage_posts',
            'manage_categories',
            'manage_members',
            'manage_emails',
            'manage_gallery',
            'manage_masters',
            'manage_presidents',
            'manage_cms',
            'manage_menus',
            'manage_users',
            'can_view',
            'can_create',
            'can_edit',
            'can_delete',
            'can_export',
        ],
        'editor'     => [
            'manage_dashboard',
            'manage_posts',
            'manage_categories',
            'manage_gallery',
            'manage_cms',
            'can_view',
            'can_create',
            'can_edit',
        ],
        'client'     => [
            'manage_dashboard',
            'manage_posts',
            'manage_cms',
            'can_view',
        ],
        'member'     => [],
        'user'       => [],
        'public'     => [],
    ];

    public static function allRoles(): array
    {
        return self::ROLES;
    }

    public static function getAllSubmenus(): array
    {
        $submenus = [];
        foreach (self::MENU_TREE as $groupKey => $group) {
            foreach ($group['submenus'] as $subKey => $subData) {
                $submenus[$subKey] = array_merge($subData, [
                    'group'       => $groupKey,
                    'group_label' => $group['label'],
                    'parent_key'  => $group['key'],
                ]);
            }
        }
        return $submenus;
    }

    public static function allPermissions(): array
    {
        $perms = self::ACTION_PERMISSIONS;
        foreach (self::MENU_PERMISSIONS as $k => $label) {
            $perms[$k] = $label;
        }
        foreach (self::getAllSubmenus() as $subKey => $sub) {
            $perms[$subKey] = $sub['group_label'] . ': ' . $sub['label'];
        }
        return $perms;
    }

    public static function getRolePermissions(string $role): array
    {
        if ($role === 'superadmin') {
            return ['*'];
        }

        if ($role === 'admin') {
            return array_merge(
                array_keys(self::getAllSubmenus()),
                array_keys(self::MENU_PERMISSIONS),
                array_keys(self::ACTION_PERMISSIONS)
            );
        }

        if ($role === 'editor') {
            return [
                'menu_dashboard', 'manage_dashboard',
                'menu_posts_all', 'menu_posts_create', 'menu_posts_categories', 'menu_posts_tags', 'manage_posts', 'manage_categories',
                'menu_gallery_images', 'menu_gallery_videos', 'menu_gallery_all', 'manage_gallery',
                'menu_cms_home_page', 'menu_cms_governance_page', 'menu_cms_committee', 'menu_cms_taskforce',
                'menu_cms_history', 'menu_cms_governance', 'menu_cms_board_member', 'menu_cms_benefit',
                'menu_cms_category', 'menu_cms_member_award', 'menu_cms_faq', 'menu_cms_region',
                'menu_cms_sig', 'menu_cms_research_area', 'menu_cms_project', 'menu_cms_episode', 'manage_cms',
                'can_view', 'can_create', 'can_edit',
            ];
        }

        if ($role === 'client') {
            return [
                'menu_dashboard', 'manage_dashboard',
                'menu_posts_all', 'manage_posts',
                'menu_cms_history', 'menu_cms_governance', 'manage_cms',
                'can_view',
            ];
        }

        return [];
    }

    /**
     * Expand an array of permissions so that submenu keys and their corresponding
     * route-middleware module permissions (manage_*) are both included automatically.
     */
    public static function expandPermissions(array $permissions): array
    {
        $expanded = $permissions;
        $map = [
            'menu_users'         => 'manage_users',
            'manage_users'       => 'menu_users',
            'menu_roles'         => 'manage_roles',
            'manage_roles'       => 'menu_roles',
            'menu_settings'      => 'manage_settings',
            'manage_settings'    => 'menu_settings',
            'menu_deploy_runner' => 'deploy_runner',
            'deploy_runner'      => 'menu_deploy_runner',
            'menu_dashboard'     => 'manage_dashboard',
            'manage_dashboard'   => 'menu_dashboard',
        ];

        foreach ($map as $src => $dest) {
            if (in_array($src, $permissions, true)) {
                $expanded[] = $dest;
            }
        }

        // Post group expansion
        if (array_intersect($permissions, ['menu_posts_all', 'menu_posts_create', 'menu_posts_categories', 'menu_posts_tags'])) {
            $expanded[] = 'manage_posts';
        }
        if (array_intersect($permissions, ['menu_posts_categories', 'menu_posts_tags'])) {
            $expanded[] = 'manage_categories';
        }

        // Gallery group expansion (routes sit under manage_posts)
        if (array_intersect($permissions, ['menu_gallery_images', 'menu_gallery_videos', 'menu_gallery_all'])) {
            $expanded[] = 'manage_gallery';
            $expanded[] = 'manage_posts';
        }

        // Members group expansion
        $memberKeys = [
            'menu_applications', 'menu_members_all', 'menu_members_create',
            'menu_members_bulk_import', 'menu_wire_proofs',
        ];
        if (array_intersect($permissions, $memberKeys)) {
            $expanded[] = 'manage_members';
        }

        // Emails group expansion
        $emailKeys = [
            'menu_email_templates', 'menu_email_templates_create',
            'menu_email_categories', 'menu_email_certificate_preview',
            'menu_master_email_categories',
        ];
        if (array_intersect($permissions, $emailKeys)) {
            $expanded[] = 'manage_emails';
        }

        // Masters group expansion (maps cleanly to underlying route middleware)
        $memberMasterKeys = [
            'menu_master_countries', 'menu_master_states', 'menu_master_cities',
            'menu_master_economic_tiers', 'menu_membership_plans', 'menu_master_plan_categories',
            'menu_master_pricing_matrix', 'menu_master_discounts', 'menu_master_forms',
            'menu_master_payment_gateways',
        ];
        if (array_intersect($permissions, $memberMasterKeys)) {
            $expanded[] = 'manage_masters';
            $expanded[] = 'manage_members';
        }
        if (in_array('menu_master_gallery_categories', $permissions, true)) {
            $expanded[] = 'manage_masters';
            $expanded[] = 'manage_posts';
        }
        if (in_array('menu_master_podcast_categories', $permissions, true)) {
            $expanded[] = 'manage_masters';
            $expanded[] = 'manage_cms';
        }

        // Presidents group expansion
        if (array_intersect($permissions, ['menu_presidents_all', 'menu_presidents_create'])) {
            $expanded[] = 'manage_presidents';
        }

        // Menus group expansion
        if (array_intersect($permissions, ['menu_menus_all', 'menu_menus_create'])) {
            $expanded[] = 'manage_menus';
        }

        // CMS group expansion (all 16 CMS submenus)
        $cmsKeys = array_keys(self::MENU_TREE['cms']['submenus']);
        if (array_intersect($permissions, $cmsKeys)) {
            $expanded[] = 'manage_cms';
        }

        return array_values(array_unique($expanded));
    }
}
