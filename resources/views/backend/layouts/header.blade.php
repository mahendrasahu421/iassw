<!-- Navbar (AdminLTE 3.2 Standard Topbar) -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav align-items-center">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button" title="Toggle Sidebar Menu">
        <i class="fas fa-bars"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="{{ url('/admin') }}" class="nav-link {{ Request::is('admin') ? 'fw-bold text-primary' : '' }}">
        <i class="fas fa-tachometer-alt text-primary"></i>
        <span>Dashboard</span>
      </a>
    </li>
    <li class="nav-item d-none d-md-inline-block">
      <a href="{{ route('admin.news.create') }}" class="nav-link">
        <i class="fas fa-thumbtack text-info"></i>
        <span>Add Post</span>
      </a>
    </li>
    <li class="nav-item d-none d-lg-inline-block">
      <a href="{{ route('admin.members.create') }}" class="nav-link">
        <i class="fas fa-user-plus text-success"></i>
        <span>Add Member</span>
      </a>
    </li>
    <li class="nav-item d-none d-lg-inline-block">
      <a href="{{ route('admin.menus.index') }}" class="nav-link">
        <i class="fas fa-sitemap text-purple"></i>
        <span>Menus</span>
      </a>
    </li>
    <li class="nav-item d-none d-xl-inline-block">
      <a href="{{ route('admin.settings.index', ['tab' => 'backup']) }}" class="nav-link">
        <i class="fas fa-database text-warning"></i>
        <span>Backup DB</span>
      </a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ms-auto align-items-center">
    {{-- Global All-Country Language Switcher (paused — uncomment to re-enable)
    <li class="nav-item me-2">
      @include('partials.language-switcher', ['variant' => 'admin'])
    </li>
    --}}

    <!-- View Live Website Button -->
    <li class="nav-item me-1">
      <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 py-1 px-2">
        <i class="fas fa-external-link-alt"></i>
        <span class="d-none d-sm-inline">Live Website</span>
      </a>
    </li>

    <!-- Notifications / System Quick Overview Dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link position-relative" data-bs-toggle="dropdown" href="#" aria-expanded="false" title="System Status & Quick Links">
        <i class="far fa-bell"></i>
        <span class="badge bg-warning text-dark navbar-badge">4</span>
      </a>
      <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width: 280px; font-size: 0.875rem;">
        <span class="dropdown-item dropdown-header bg-light text-center fw-bold py-2 border-bottom">
          IASSW System Center
        </span>
        <a href="{{ route('admin.news.index') }}" class="dropdown-item py-2 border-bottom d-flex justify-content-between align-items-center">
          <span><i class="fas fa-thumbtack me-2 text-info"></i> All Posts</span>
          <span class="text-muted small">700+ posts</span>
        </a>
        <a href="{{ route('admin.members.index') }}" class="dropdown-item py-2 border-bottom d-flex justify-content-between align-items-center">
          <span><i class="fas fa-users me-2 text-success"></i> Member Directory</span>
          <span class="text-muted small">1,900 active</span>
        </a>
        <a href="{{ route('admin.settings.index', ['tab' => 'backup']) }}" class="dropdown-item py-2 border-bottom d-flex justify-content-between align-items-center">
          <span><i class="fas fa-database me-2 text-warning"></i> MySQL Database</span>
          <span class="text-success small fw-bold">Online</span>
        </a>
        <a href="{{ route('admin.deploy.runner') }}" class="dropdown-item py-2 border-bottom d-flex justify-content-between align-items-center">
          <span><i class="fas fa-terminal me-2 text-primary"></i> Artisan Runner</span>
          <span class="text-muted small">Ready</span>
        </a>
        <a href="{{ route('admin.settings.index') }}" class="dropdown-item dropdown-footer text-center py-2 bg-light fw-semibold text-primary">
          Open Setting Master <i class="fas fa-arrow-circle-right ms-1"></i>
        </a>
      </div>
    </li>

    <!-- Fullscreen Toggle -->
    <li class="nav-item d-none d-sm-inline-block">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Toggle Fullscreen">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>

    <!-- AdminLTE User Account Dropdown Menu -->
    <li class="nav-item dropdown user-menu">
      <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="user-image img-circle elevation-1">
          {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </span>
        <span class="d-none d-md-inline fw-semibold text-dark">{{ auth()->user()->name ?? 'Administrator' }}</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow">
        <!-- User image header -->
        <li class="user-header bg-primary">
          <div class="user-avatar-lg elevation-2">
            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
          </div>
          <p>
            {{ auth()->user()->name ?? 'Administrator' }} - {{ auth()->user()->role_label ?? 'Super Admin' }}
            <small>{{ auth()->user()->email ?? 'admin@iassw.org' }}</small>
          </p>
        </li>
        <!-- Menu Body -->
        <li class="user-body">
          <div class="row text-center small">
            <div class="col-4 border-end">
              <a href="{{ route('admin.news.index') }}" class="text-decoration-none text-dark fw-semibold">Articles</a>
            </div>
            <div class="col-4 border-end">
              <a href="{{ route('admin.members.index') }}" class="text-decoration-none text-dark fw-semibold">Members</a>
            </div>
            <div class="col-4">
              <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-dark fw-semibold">Roles</a>
            </div>
          </div>
        </li>
        <!-- Menu Footer-->
        <li class="user-footer">
          <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-cogs me-1"></i>Settings
          </a>
          <form method="POST" action="{{ route('admin.logout') }}" class="m-0 d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-danger">
              <i class="fas fa-sign-out-alt me-1"></i>Sign out
            </button>
          </form>
        </li>
      </ul>
    </li>
  </ul>
</nav>
