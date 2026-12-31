<!-- Main Sidebar Container (AdminLTE Dark Primary Sidebar) -->
<aside class="main-sidebar sidebar-dark-primary elevation-4" id="adminSidebar">
  <!-- Brand Logo -->
  <a href="{{ url('/admin') }}" class="brand-link">
    <img src="{{ asset('images/logo.svg') }}" alt="IASSW Logo" class="brand-image img-circle elevation-3" onerror="this.style.display='none'">
    <span class="brand-text fw-light"><b>IASSW</b> Admin</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
      <div class="image">
        <div class="user-panel-avatar elevation-2">
          {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </div>
      </div>
      <div class="info">
        <a href="{{ route('admin.settings.index') }}" class="d-block">{{ auth()->user()->name ?? 'Administrator' }}</a>
        <span style="font-size: 11px; color: #c2c7d0;">
          <i class="fa fa-circle text-success me-1" style="font-size: 8px;"></i>Online &bull; {{ auth()->user()->role_label ?? 'Admin' }}
        </span>
      </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="sidebar-search-wrap">
      <div class="input-group">
        <input class="form-control form-control-sidebar" id="sidebarMenuFilter" type="search" placeholder="Search menu..." aria-label="Search" autocomplete="off">
        <button class="btn btn-sidebar" type="button" title="Search">
          <i class="fas fa-search fa-fw"></i>
        </button>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">

        @php
          $isDashboard = Request::is('admin') || Request::is('admin/dashboard') || !Request::is('admin/*');
        @endphp

        <!-- ================= 1. DASHBOARD ================= -->
        @if(auth()->user()->hasSubmenu('menu_dashboard'))
        <li class="nav-item sidebar-menu-section">
          <a href="{{ url('/admin') }}" class="nav-link {{ $isDashboard ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              <span>Dashboard</span>
            </p>
          </a>
        </li>
        @endif

        <!-- ================= 2. UNIFIED POSTS (WordPress Style: News, Resources, Newsletters, Events) ================= -->
        @if(auth()->user()->hasMenu('posts'))
        @php
          $isPostsActive = Request::is('admin/news*');
          $isAllPosts = Request::is('admin/news') || (Request::is('admin/news/*') && !Request::is('admin/news/create') && !Request::is('admin/news/categories*') && !Request::is('admin/news/tags*'));
          $isAddPost = Request::is('admin/news/create') && request('section') !== 'events-calendar';
          $isAddEvent = Request::is('admin/news/create') && request('section') === 'events-calendar';
          $isCategories = Request::is('admin/news/categories*');
          $isTags = Request::is('admin/news/tags*');
        @endphp
        <li class="nav-item has-treeview sidebar-menu-section wp-posts-menu {{ ($isPostsActive || $isDashboard) ? 'menu-open' : '' }}">
          <a href="{{ route('admin.news.index') }}" class="nav-link wp-posts-parent {{ $isPostsActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-thumbtack" style="transform: rotate(-35deg);"></i>
            <p>
              <span>Posts</span>
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview wp-posts-submenu">
            @if(auth()->user()->hasSubmenu('menu_posts_all'))
            <li class="nav-item">
              <a href="{{ route('admin.news.index') }}" class="nav-link {{ $isAllPosts ? 'active' : '' }}">
                <p>All Posts</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_posts_create') && auth()->user()->canCreate('posts'))
            <li class="nav-item">
              <a href="{{ route('admin.news.create') }}" class="nav-link {{ $isAddPost ? 'active' : '' }}">
                <p>Add Post</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.news.create', ['section' => 'events-calendar']) }}" class="nav-link {{ $isAddEvent ? 'active' : '' }}">
                <p>Add Event</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_posts_categories'))
            <li class="nav-item">
              <a href="{{ route('admin.news.categories') }}" class="nav-link {{ $isCategories ? 'active' : '' }}">
                <p>Categories</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_posts_tags'))
            <li class="nav-item">
              <a href="{{ route('admin.news.tags') }}" class="nav-link {{ $isTags ? 'active' : '' }}">
                <p>Tags</p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif

        <!-- ================= 3. DIRECTORY & LEADERSHIP ================= -->
        @php
          $showMembersMenu = auth()->user()->hasMenu('members');
          $showEmailsMenu = auth()->user()->hasMenu('emails');
          $showGalleryMenu = auth()->user()->hasMenu('gallery');
          $showMastersMenu = auth()->user()->hasMenu('masters') || auth()->user()->hasSubmenu('menu_roles') || auth()->user()->hasSubmenu('menu_settings');
          $showPresidentsMenu = auth()->user()->hasMenu('presidents');
          $showMenusMenu = auth()->user()->hasMenu('menus');
          $showCmsQuickLinks = auth()->user()->hasSubmenu('menu_cms_home_page')
              || auth()->user()->hasSubmenu('menu_cms_governance_page')
              || auth()->user()->hasSubmenu('menu_cms_secretariat_page')
              || auth()->user()->hasSubmenu('menu_cms_committee')
              || auth()->user()->hasSubmenu('menu_cms_taskforce');
        @endphp
        @if($showMembersMenu || $showEmailsMenu || $showGalleryMenu || $showMastersMenu || $showPresidentsMenu || $showMenusMenu || $showCmsQuickLinks)
        <li class="nav-header">DIRECTORY &amp; LEADERSHIP</li>

        <!-- Members & Applications (Operational Membership Directory) -->
        @if($showMembersMenu)
        @php
          $isMembersActive = Request::is('admin/members*') || Request::is('admin/applications*') || Request::is('admin/wire-proofs*');
          $dynMembersCount = \Illuminate\Support\Facades\Cache::remember('sidebar_dyn_members_count', 300, fn() => \App\Models\Membership::where('status', 'active')->count() ?: \App\Models\ArmMember::count());
          $pendingAppsCount = \App\Models\MembershipApplication::whereIn('status', ['under_review', 'pending_payment'])->count();
          $pendingWireProofsCount = \Illuminate\Support\Facades\Schema::hasTable('membership_wire_proofs')
              ? \App\Models\MembershipWireProof::where('status', 'pending')->count()
              : 0;
          $totalMemberPending = $pendingAppsCount + $pendingWireProofsCount;
        @endphp
        <li class="nav-item has-treeview sidebar-menu-section {{ $isMembersActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isMembersActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-id-card"></i>
            <p>
              <span>Membership System</span>
              @if($totalMemberPending > 0)
                <span class="badge bg-warning right" title="{{ $totalMemberPending }} pending reviews">{{ $totalMemberPending }}</span>
              @else
                <span class="badge bg-success right">{{ number_format($dynMembersCount) }}</span>
              @endif
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_applications'))
            <li class="nav-item">
              <a href="{{ route('admin.applications.index') }}" class="nav-link {{ Request::is('admin/applications*') ? 'active' : '' }}">
                <i class="fas fa-inbox nav-icon text-warning"></i>
                <p>
                  <span>Applications</span>
                  @if($pendingAppsCount > 0)
                    <span class="badge bg-warning right">{{ $pendingAppsCount }}</span>
                  @endif
                </p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_members_all'))
            <li class="nav-item">
              <a href="{{ route('admin.members.index') }}" class="nav-link {{ Request::is('admin/members') || (Request::is('admin/members/*') && !Request::is('admin/members/bulk-import*')) ? 'active' : '' }}">
                <i class="fas fa-users nav-icon text-info"></i>
                <p>Members Directory</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_members_bulk_import'))
            <li class="nav-item">
              <a href="{{ route('admin.members.bulk-import') }}" class="nav-link {{ Request::is('admin/members/bulk-import*') ? 'active' : '' }}">
                <i class="fas fa-file-excel nav-icon text-success"></i>
                <p>Bulk School Import</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_wire_proofs'))
            <li class="nav-item">
              <a href="{{ route('admin.wire-proofs.index') }}" class="nav-link {{ Request::is('admin/wire-proofs*') ? 'active' : '' }}">
                <i class="fas fa-university nav-icon text-primary"></i>
                <p>
                  <span>Wire Transfer Proofs</span>
                  @if($pendingWireProofsCount > 0)
                    <span class="badge bg-warning right">{{ $pendingWireProofsCount }}</span>
                  @endif
                </p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif

        <!-- Email Management (Dedicated Menu with Submenus) -->
        @if($showEmailsMenu)
        @php
          $isEmailsActive = Request::is('admin/email-templates*') || Request::is('admin/email-categories*');
          $isAllEmailTemplates = Request::is('admin/email-templates') || (Request::is('admin/email-templates/*') && !Request::is('admin/email-templates/create') && !Request::is('admin/email-templates/preview-certificate'));
          $emailTplCount = \Illuminate\Support\Facades\Cache::remember('sidebar_email_tpl_count', 300, fn() => \Illuminate\Support\Facades\Schema::hasTable('email_templates') ? \App\Models\EmailTemplate::count() : 0);
        @endphp
        <li class="nav-item has-treeview sidebar-menu-section {{ $isEmailsActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isEmailsActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-envelope-open-text text-info"></i>
            <p>
              <span>Email Management</span>
              @if($emailTplCount > 0)
                <span class="badge bg-info right">{{ $emailTplCount }}</span>
              @endif
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_email_templates'))
            <li class="nav-item">
              <a href="{{ route('admin.email-templates.index') }}" class="nav-link {{ $isAllEmailTemplates ? 'active' : '' }}">
                <i class="fas fa-mail-bulk nav-icon text-info"></i>
                <p>All Email Templates</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_email_templates_create'))
            <li class="nav-item">
              <a href="{{ route('admin.email-templates.create') }}" class="nav-link {{ Request::is('admin/email-templates/create') ? 'active' : '' }}">
                <i class="fas fa-plus-circle nav-icon text-success"></i>
                <p>Add New Template</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_email_categories'))
            <li class="nav-item">
              <a href="{{ route('admin.email-categories.index') }}" class="nav-link {{ Request::is('admin/email-categories*') ? 'active' : '' }}">
                <i class="fas fa-tags nav-icon text-warning"></i>
                <p>Email Categories</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_email_certificate_preview'))
            <li class="nav-item">
              <a href="{{ route('admin.email-templates.preview-certificate') }}" target="_blank" class="nav-link {{ Request::is('admin/email-templates/preview-certificate') ? 'active' : '' }}">
                <i class="fas fa-certificate nav-icon text-primary"></i>
                <p>Certificate &amp; Letter Preview</p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif

        <!-- Media Gallery (Images & Videos) -->
        @if($showGalleryMenu)
        @php
          $isGalleryMenuActive = Request::is('admin/gallery*');
          $gType = request()->query('type', 'all');
        @endphp
        <li class="nav-item has-treeview sidebar-menu-section {{ $isGalleryMenuActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isGalleryMenuActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-photo-video text-danger"></i>
            <p>
              <span>Media Gallery</span>
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_gallery_images'))
            <li class="nav-item">
              <a href="{{ route('admin.gallery.index', ['type' => 'image']) }}" class="nav-link {{ Request::is('admin/gallery') && $gType === 'image' ? 'active' : '' }}">
                <i class="fas fa-image nav-icon text-primary"></i>
                <p>Images</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_gallery_videos'))
            <li class="nav-item">
              <a href="{{ route('admin.gallery.index', ['type' => 'video']) }}" class="nav-link {{ Request::is('admin/gallery') && $gType === 'video' ? 'active' : '' }}">
                <i class="fas fa-video nav-icon text-danger"></i>
                <p>Videos</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_gallery_all'))
            <li class="nav-item">
              <a href="{{ route('admin.gallery.index') }}" class="nav-link {{ Request::is('admin/gallery') && $gType === 'all' ? 'active' : '' }}">
                <i class="fas fa-th-large nav-icon text-info"></i>
                <p>All Media</p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif

        <!-- ================= UNIFIED MASTERS MENU ================= -->
        @php
          $canRoleMaster = auth()->user()->hasSubmenu('menu_roles');
          $canSettingMaster = auth()->user()->hasSubmenu('menu_settings');
          $isMastersActive = Request::is('admin/countries*')
              || Request::is('admin/states*')
              || Request::is('admin/cities*')
              || Request::is('admin/economic-categories*')
              || Request::is('admin/membership-plans*')
              || Request::is('admin/membership-categories*')
              || Request::is('admin/forms*')
              || Request::is('admin/payment-gateways*')
              || Request::is('admin/discounts*')
              || Request::is('admin/gallery-categories*')
              || Request::is('admin/podcast-categories*')
              || Request::is('admin/roles*')
              || Request::is('admin/settings*');
        @endphp
        @if($showMastersMenu)
        <li class="nav-item has-treeview sidebar-menu-section {{ $isMastersActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isMastersActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-database text-warning"></i>
            <p>
              <span>Masters</span>
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_master_countries'))
            <li class="nav-item">
              <a href="{{ route('admin.countries.index') }}" class="nav-link {{ Request::is('admin/countries*') ? 'active' : '' }}">
                <i class="fas fa-globe-americas nav-icon text-teal" style="color: #20c997;"></i>
                <p>Countries Master &amp; GDP</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_states'))
            <li class="nav-item">
              <a href="{{ route('admin.states.index') }}" class="nav-link {{ Request::is('admin/states*') ? 'active' : '' }}">
                <i class="fas fa-map-marked-alt nav-icon text-info"></i>
                <p>States Master</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_cities'))
            <li class="nav-item">
              <a href="{{ route('admin.cities.index') }}" class="nav-link {{ Request::is('admin/cities*') ? 'active' : '' }}">
                <i class="fas fa-city nav-icon text-secondary"></i>
                <p>Cities Master</p>
              </a>
            </li>
            @endif

            @if(false && auth()->user()->hasSubmenu('menu_master_economic_tiers'))
            <li class="nav-item">
              <a href="{{ route('admin.economic-categories.index') }}" class="nav-link {{ Request::is('admin/economic-categories*') ? 'active' : '' }}">
                <i class="fas fa-chart-line nav-icon text-orange" style="color: #fd7e14;"></i>
                <p>Economic Tiers</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_membership_plans'))
            <li class="nav-item">
              <a href="{{ route('admin.membership-plans.index') }}" class="nav-link {{ Request::is('admin/membership-plans') || Request::is('admin/membership-plans/create') || Request::is('admin/membership-plans/*/edit') || Request::is('admin/membership-plans/*/country-overrides*') ? 'active' : '' }}">
                <i class="fas fa-layer-group nav-icon text-primary"></i>
                <p>Membership Plans</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_plan_categories'))
            <li class="nav-item">
              <a href="{{ route('admin.membership-categories.index') }}" class="nav-link {{ Request::is('admin/membership-categories*') ? 'active' : '' }}">
                <i class="fas fa-tags nav-icon text-info"></i>
                <p>Plan Categories</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_pricing_matrix'))
            <li class="nav-item">
              <a href="{{ route('admin.membership-plans.pricing-matrix') }}" class="nav-link {{ Request::is('admin/membership-plans/pricing-matrix*') ? 'active' : '' }}">
                <i class="fas fa-table nav-icon text-success"></i>
                <p>GDP Pricing Matrix</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_discounts'))
            <li class="nav-item">
              <a href="{{ route('admin.discounts.index') }}" class="nav-link {{ Request::is('admin/discounts*') ? 'active' : '' }}">
                <i class="fas fa-percent nav-icon text-warning"></i>
                <p>Discounts &amp; Offers</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_forms'))
            <li class="nav-item">
              <a href="{{ route('admin.forms.index') }}" class="nav-link {{ Request::is('admin/forms*') ? 'active' : '' }}">
                <i class="fas fa-magic nav-icon text-purple" style="color: #6f42c1;"></i>
                <p>Form Builder</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_payment_gateways'))
            <li class="nav-item">
              <a href="{{ route('admin.payment-gateways.index') }}" class="nav-link {{ Request::is('admin/payment-gateways*') ? 'active' : '' }}">
                <i class="fas fa-credit-card nav-icon text-secondary"></i>
                <p>Payment Gateways</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_gallery_categories'))
            <li class="nav-item">
              <a href="{{ route('admin.gallery-categories.index') }}" class="nav-link {{ Request::is('admin/gallery-categories*') ? 'active' : '' }}">
                <i class="fas fa-folder-open nav-icon text-danger"></i>
                <p>Gallery Categories</p>
              </a>
            </li>
            @endif

            @if(auth()->user()->hasSubmenu('menu_master_podcast_categories'))
            <li class="nav-item">
              <a href="{{ route('admin.podcast-categories.index') }}" class="nav-link {{ Request::is('admin/podcast-categories*') ? 'active' : '' }}">
                <i class="fas fa-microphone-alt nav-icon text-info"></i>
                <p>Podcast Categories</p>
              </a>
            </li>
            @endif

            @if($canRoleMaster)
            <li class="nav-item">
              <a href="{{ route('admin.roles.index') }}" class="nav-link {{ Request::is('admin/roles*') ? 'active' : '' }}">
                <i class="fas fa-user-shield nav-icon text-warning"></i>
                <p>Roles &amp; Permissions</p>
              </a>
            </li>
            @endif

            @if($canSettingMaster)
            <li class="nav-item">
              <a href="{{ route('admin.settings.index') }}" class="nav-link {{ Request::is('admin/settings*') ? 'active' : '' }}">
                <i class="fas fa-cogs nav-icon text-info"></i>
                <p>Setting Master</p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif

        <!-- Presidents & Leadership -->
        @if(auth()->user()->hasMenu('presidents'))
        @php
          $isPresidentsAdminActive = Request::is('admin/content/president') || Request::is('admin/content/president/*');
          $dynPresidentsCount = \Illuminate\Support\Facades\Cache::remember('sidebar_dyn_presidents_count', 300, fn() => \App\Models\Content::where('type', 'president')->count());
        @endphp
        <li class="nav-item has-treeview sidebar-menu-section {{ $isPresidentsAdminActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isPresidentsAdminActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-tie"></i>
            <p>
              <span>Presidents &amp; Leaders</span>
              <span class="badge bg-warning text-dark right">{{ $dynPresidentsCount }}</span>
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_presidents_all'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'president') }}" class="nav-link {{ Request::is('admin/content/president') ? 'active' : '' }}">
                <i class="fas fa-list-ul nav-icon"></i>
                <p>All Presidents ({{ $dynPresidentsCount }})</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_presidents_create') && auth()->user()->canCreate('cms'))
            <li class="nav-item">
              <a href="{{ route('admin.content.create', 'president') }}" class="nav-link {{ Request::is('admin/content/president/create') ? 'active' : '' }}">
                <i class="fas fa-user-plus nav-icon text-warning"></i>
                <p>Add New President</p>
              </a>
            </li>
            @endif
            <li class="nav-item">
              <a href="{{ url('/about/presidents') }}" target="_blank" class="nav-link">
                <i class="fas fa-external-link-alt nav-icon text-info"></i>
                <p>View Presidents Page</p>
              </a>
            </li>
          </ul>
        </li>
        @endif

        <!-- Dynamic Home Page / Governance / Committees / Taskforces -->
        @if(auth()->user()->hasSubmenu('menu_cms_home_page'))
        <li class="nav-item sidebar-menu-section">
          <a href="{{ route('admin.home-page.index') }}" class="nav-link {{ Request::is('admin/home-page*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-home text-warning"></i>
            <p>
              <span>Home Page Manager</span>
            </p>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasSubmenu('menu_cms_governance_page'))
        <li class="nav-item sidebar-menu-section">
          <a href="{{ route('admin.governance-page.index') }}" class="nav-link {{ Request::is('admin/governance-page*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-balance-scale text-info"></i>
            <p>
              <span>Governance Page</span>
            </p>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasSubmenu('menu_cms_secretariat_page'))
        @php
          $pendingEnqBadge = \Illuminate\Support\Facades\Schema::hasTable('secretariat_enquiries')
              ? \App\Models\SecretariatEnquiry::where('status', 'new')->count()
              : 0;
        @endphp
        <li class="nav-item sidebar-menu-section">
          <a href="{{ route('admin.secretariat-page.index') }}" class="nav-link {{ Request::is('admin/secretariat-page*') && request('tab') !== 'tab-enquiries' ? 'active' : '' }}">
            <i class="nav-icon fas fa-building text-success"></i>
            <p>
              <span>Secretariat Page</span>
            </p>
          </a>
        </li>
        <li class="nav-item sidebar-menu-section">
          <a href="{{ route('admin.secretariat-page.index', ['tab' => 'tab-enquiries']) }}" class="nav-link {{ Request::is('admin/secretariat-page*') && request('tab') === 'tab-enquiries' ? 'active' : '' }}">
            <i class="nav-icon fas fa-inbox text-warning"></i>
            <p>
              <span>Enquiries Inbox</span>
              @if($pendingEnqBadge > 0)
                <span class="right badge badge-danger rounded-pill" style="background:#ef4444;color:#fff;font-size:10.5px;">{{ $pendingEnqBadge }}</span>
              @endif
            </p>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasSubmenu('menu_cms_committee'))
        <li class="nav-item sidebar-menu-section">
          <a href="{{ route('admin.content.index', 'committee') }}" class="nav-link {{ Request::is('admin/content/committee*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-people-group text-primary"></i>
            <p>
              <span>Standing Committees</span>
            </p>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasSubmenu('menu_cms_taskforce'))
        <li class="nav-item sidebar-menu-section">
          <a href="{{ route('admin.content.index', 'taskforce') }}" class="nav-link {{ Request::is('admin/content/taskforce*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-handshake text-success"></i>
            <p>
              <span>Joint Taskforces</span>
            </p>
          </a>
        </li>
        @endif

        <!-- Navigation & Pages -->
        @if(auth()->user()->hasMenu('menus'))
        @php
          $isNavActive = Request::is('admin/menus*');
        @endphp
        <li class="nav-item has-treeview sidebar-menu-section {{ $isNavActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isNavActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-sitemap"></i>
            <p>
              <span>Pages &amp; Menus</span>
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_menus_all'))
            <li class="nav-item">
              <a href="{{ route('admin.menus.index') }}" class="nav-link {{ Request::is('admin/menus') ? 'active' : '' }}">
                <i class="fas fa-compass nav-icon"></i>
                <p>All Menus &amp; Pages</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_menus_create') && auth()->user()->canCreate('menus'))
            <li class="nav-item">
              <a href="{{ route('admin.menus.create') }}" class="nav-link {{ Request::is('admin/menus/create') ? 'active' : '' }}">
                <i class="fas fa-file-circle-plus nav-icon"></i>
                <p>Add New Page</p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif
        @endif

        <!-- ================= ACCESS CONTROL (Users) ================= -->
        @if(auth()->user()->hasSubmenu('menu_users'))
        <li class="nav-header">ACCESS CONTROL</li>

        <!-- Users Management -->
        <li class="nav-item sidebar-menu-section">
          <a href="{{ route('admin.users.index') }}" class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-users-cog text-info"></i>
            <p>
              <span>Users Management</span>
            </p>
          </a>
        </li>
        @endif

        <!-- ================= 4. PAGE SECTIONS CMS ================= -->
        @if(auth()->user()->hasMenu('cms'))
        <li class="nav-header">PAGE SECTIONS CMS</li>

        <!-- Group: About IASSW CMS -->
        @php
          $hasAbout = auth()->user()->hasSubmenu('menu_cms_history') || auth()->user()->hasSubmenu('menu_cms_governance') || auth()->user()->hasSubmenu('menu_cms_board_member');
          $isAboutActive = Request::is('admin/content/history*') || Request::is('admin/content/governance*') || Request::is('admin/content/board_member*');
        @endphp
        @if($hasAbout)
        <li class="nav-item has-treeview sidebar-menu-section {{ $isAboutActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isAboutActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-landmark"></i>
            <p>
              <span>About IASSW</span>
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_cms_history'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'history') }}" class="nav-link {{ Request::is('admin/content/history*') ? 'active' : '' }}">
                <i class="fas fa-clock-rotate-left nav-icon"></i>
                <p>History Timeline</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_governance'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'governance') }}" class="nav-link {{ Request::is('admin/content/governance*') ? 'active' : '' }}">
                <i class="fas fa-balance-scale nav-icon"></i>
                <p>Governance Bodies</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_board_member'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'board_member') }}" class="nav-link {{ Request::is('admin/content/board_member*') ? 'active' : '' }}">
                <i class="fas fa-id-badge nav-icon"></i>
                <p>Board Members</p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif

        <!-- Group: Membership CMS -->
        @php
          $hasMembership = auth()->user()->hasSubmenu('menu_cms_benefit') || auth()->user()->hasSubmenu('menu_cms_category') || auth()->user()->hasSubmenu('menu_cms_member_award') || auth()->user()->hasSubmenu('menu_cms_faq');
          $isMemberActive = Request::is('admin/content/benefit*') || Request::is('admin/content/category*') || Request::is('admin/content/member_award*') || Request::is('admin/content/faq*');
        @endphp
        @if($hasMembership)
        <li class="nav-item has-treeview sidebar-menu-section {{ $isMemberActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isMemberActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-graduation-cap"></i>
            <p>
              <span>Membership Info</span>
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_cms_benefit'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'benefit') }}" class="nav-link {{ Request::is('admin/content/benefit*') ? 'active' : '' }}">
                <i class="fas fa-star nav-icon"></i>
                <p>Benefits (Why Join)</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_category'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'category') }}" class="nav-link {{ Request::is('admin/content/category*') ? 'active' : '' }}">
                <i class="fas fa-tags nav-icon"></i>
                <p>Membership Categories</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_member_award'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'member_award') }}" class="nav-link {{ Request::is('admin/content/member_award*') ? 'active' : '' }}">
                <i class="fas fa-award nav-icon"></i>
                <p>Member Awards</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_faq'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'faq') }}" class="nav-link {{ Request::is('admin/content/faq*') ? 'active' : '' }}">
                <i class="fas fa-question-circle nav-icon"></i>
                <p>Membership FAQs</p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif

        <!-- Group: Regions & SIGs -->
        @php
          $hasRegions = auth()->user()->hasSubmenu('menu_cms_region') || auth()->user()->hasSubmenu('menu_cms_sig') || auth()->user()->hasSubmenu('menu_cms_research_area') || auth()->user()->hasSubmenu('menu_cms_project') || auth()->user()->hasSubmenu('menu_cms_episode');
          $isRegionActive = Request::is('admin/content/region*', 'admin/content/regional_news*', 'admin/content/sig*', 'admin/content/research_area*', 'admin/content/research_project*', 'admin/content/project*', 'admin/content/episode*');
        @endphp
        @if($hasRegions)
        <li class="nav-item has-treeview sidebar-menu-section {{ $isRegionActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isRegionActive ? 'active' : '' }}">
            <i class="nav-icon fas fa-globe-americas"></i>
            <p>
              <span>Regions, SIGs &amp; Research</span>
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(auth()->user()->hasSubmenu('menu_cms_region'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'region') }}" class="nav-link {{ Request::is('admin/content/region') || Request::is('admin/content/region/*') ? 'active' : '' }}">
                <i class="fas fa-map-location-dot nav-icon"></i>
                <p>IASSW Regions</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_sig'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'sig') }}" class="nav-link {{ Request::is('admin/content/sig*') ? 'active' : '' }}">
                <i class="fas fa-users-cog nav-icon"></i>
                <p>SIGs (Special Interest)</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_research_area'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'research_area') }}" class="nav-link {{ Request::is('admin/content/research_area*') ? 'active' : '' }}">
                <i class="fas fa-atom nav-icon"></i>
                <p>Research Areas</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_project'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'research_project') }}" class="nav-link {{ Request::is('admin/content/research_project*') ? 'active' : '' }}">
                <i class="fas fa-book-open nav-icon"></i>
                <p>Research Projects</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'project') }}" class="nav-link {{ Request::is('admin/content/project*') ? 'active' : '' }}">
                <i class="fas fa-flask nav-icon"></i>
                <p>Funded Projects</p>
              </a>
            </li>
            @endif
            @if(auth()->user()->hasSubmenu('menu_cms_episode'))
            <li class="nav-item">
              <a href="{{ route('admin.content.index', 'episode') }}" class="nav-link {{ Request::is('admin/content/episode*') ? 'active' : '' }}">
                <i class="fas fa-microphone-alt nav-icon"></i>
                <p>Podcast Episodes</p>
              </a>
            </li>
            @endif
          </ul>
        </li>
        @endif
        @endif

        <!-- ================= 5. SYSTEM & SHORTCUTS ================= -->
        @if(auth()->user()->hasSubmenu('menu_deploy_runner'))
        <li class="nav-header">SYSTEM &amp; TOOLS</li>

        <li class="nav-item sidebar-menu-section">
          <a href="{{ route('admin.deploy.runner') }}" class="nav-link {{ Request::is('admin/deploy-runner*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-terminal text-warning"></i>
            <p>Deploy &amp; Artisan Runner</p>
          </a>
        </li>
        @endif

        <li class="nav-item sidebar-menu-section">
          <a href="{{ url('/') }}" target="_blank" class="nav-link">
            <i class="nav-icon fas fa-external-link-alt text-success"></i>
            <p>View Public Website</p>
          </a>
        </li>

        <li class="nav-item sidebar-menu-section">
          <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start text-danger">
              <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
              <p>Sign Out</p>
            </button>
          </form>
        </li>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const filterInput = document.getElementById('sidebarMenuFilter');
    if (!filterInput) return;

    filterInput.addEventListener('input', function() {
      const q = this.value.toLowerCase().trim();
      const sections = document.querySelectorAll('.sidebar-menu-section');

      sections.forEach(sec => {
        if (!q) {
          sec.style.display = '';
          sec.querySelectorAll('.nav-item').forEach(li => li.style.display = '');
          return;
        }

        const text = sec.innerText.toLowerCase();
        if (text.includes(q)) {
          sec.style.display = '';
          if (sec.classList.contains('has-treeview')) {
            sec.classList.add('menu-open');
          }
          sec.querySelectorAll('.nav-treeview .nav-item').forEach(li => {
            li.style.display = li.innerText.toLowerCase().includes(q) ? '' : 'none';
          });
        } else {
          sec.style.display = 'none';
        }
      });
    });
  });
</script>
