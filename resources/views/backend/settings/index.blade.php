@extends('backend.layouts.master')
@section('title', 'Setting Master & Backup Control')

@section('content')
@php
  $currentTab = request('tab', 'company');
@endphp

<!-- Page Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Setting Master</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--blue mb-0" style="width: 38px; height: 38px; font-size: 16px;"><i class="fa fa-sliders"></i></span>
      <span>Setting Master &amp; Backup Control</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Manage global organization identity, secretariat contacts, SEO &amp; social profiles, and generate full database backups.</p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <form method="POST" action="{{ route('admin.settings.backup.create') }}" class="m-0">
      @csrf
      <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm px-3" data-confirm="Generate a complete database backup now?">
        <i class="fa fa-database"></i>
        <span>Create Database Backup</span>
      </button>
    </form>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-2 px-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important;">
    <i class="fa fa-circle-check text-success"></i>
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close ms-auto p-2" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2 px-3 mb-4 d-flex align-items-center gap-2" role="alert">
    <i class="fa fa-triangle-exclamation text-danger"></i>
    <span>{{ session('error') }}</span>
    <button type="button" class="btn-close ms-auto p-2" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Nav Tabs -->
<div class="card p-2 border-0 shadow-sm mb-4" style="border-radius: 12px;">
  <ul class="nav nav-pills flex-wrap gap-1" id="settingsTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link py-2 px-3 d-inline-flex align-items-center gap-2 {{ $currentTab === 'company' ? 'active' : '' }}" id="company-tab" data-bs-toggle="pill" data-bs-target="#tab-company" type="button" role="tab">
        <i class="fa fa-building"></i> Organization &amp; Brand
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link py-2 px-3 d-inline-flex align-items-center gap-2 {{ $currentTab === 'contact' ? 'active' : '' }}" id="contact-tab" data-bs-toggle="pill" data-bs-target="#tab-contact" type="button" role="tab">
        <i class="fa fa-phone-volume"></i> Secretariat &amp; Contacts
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link py-2 px-3 d-inline-flex align-items-center gap-2 {{ $currentTab === 'social' ? 'active' : '' }}" id="social-tab" data-bs-toggle="pill" data-bs-target="#tab-social" type="button" role="tab">
        <i class="fa fa-share-nodes"></i> Social &amp; Media Links
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link py-2 px-3 d-inline-flex align-items-center gap-2 {{ $currentTab === 'seo' ? 'active' : '' }}" id="seo-tab" data-bs-toggle="pill" data-bs-target="#tab-seo" type="button" role="tab">
        <i class="fa fa-magnifying-glass-chart"></i> SEO &amp; Analytics
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link py-2 px-3 d-inline-flex align-items-center gap-2 {{ $currentTab === 'backup' ? 'active fw-bold' : '' }}" id="backup-tab" data-bs-toggle="pill" data-bs-target="#tab-backup" type="button" role="tab" style="{{ $currentTab === 'backup' ? 'background: linear-gradient(135deg, #0c4c81, #058cd9);' : '' }}">
        <i class="fa fa-database"></i> Database Backup ({{ count($backups) }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link py-2 px-3 d-inline-flex align-items-center gap-2 {{ $currentTab === 'system' ? 'active' : '' }}" id="system-tab" data-bs-toggle="pill" data-bs-target="#tab-system" type="button" role="tab">
        <i class="fa fa-gears"></i> System &amp; Maintenance
      </button>
    </li>
  </ul>
</div>

<!-- Tab Contents -->
<div class="tab-content" id="settingsTabContent">

  <!-- ================= 1. COMPANY / ORGANIZATION TAB ================= -->
  <div class="tab-pane fade {{ $currentTab === 'company' ? 'show active' : '' }}" id="tab-company" role="tabpanel">
    <div class="card p-4 border-0 shadow-sm" style="border-radius: 12px;">
      <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
        <span>🏢</span>
        <span>Organization &amp; Institutional Profile</span>
      </h5>
      <p class="text-muted small mb-4">Official institutional identity, mission tagline, founding records, and UN status.</p>

      <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <input type="hidden" name="active_tab" value="company">

        <div class="row g-3">
          <div class="col-md-7">
            <label class="form-label fw-semibold text-dark">Full Organization / Company Name <span class="text-danger">*</span></label>
            <input type="text" name="company_name" value="{{ \App\Models\Setting::get('company_name') }}" class="form-control" required>
            <div class="form-text">Used across formal documentation, header badges, and legal footers.</div>
          </div>

          <div class="col-md-5">
            <label class="form-label fw-semibold text-dark">Short Name / Brand Acronym</label>
            <input type="text" name="company_short_name" value="{{ \App\Models\Setting::get('company_short_name') }}" class="form-control">
            <div class="form-text">Displayed in compact logos and browser titles.</div>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold text-dark">Mission Tagline</label>
            <input type="text" name="tagline" value="{{ \App\Models\Setting::get('tagline') }}" class="form-control">
            <div class="form-text">Prominent institutional motto displayed on banners.</div>
          </div>

          <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label fw-semibold text-dark mb-0">Institutional Summary / About Brief</label>
              <span class="badge bg-light text-primary border" style="font-size: 11px;">⚡ CK Editor</span>
            </div>
            <textarea name="about_brief" rows="4" class="form-control ckeditor" data-height="180">{{ \App\Models\Setting::get('about_brief') }}</textarea>
            <div class="form-text">Used for footers, press kits, and third-party listings.</div>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold text-dark">Year Established</label>
            <input type="text" name="founded_year" value="{{ \App\Models\Setting::get('founded_year') }}" class="form-control">
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold text-dark">Classification / Entity Type</label>
            <input type="text" name="org_type" value="{{ \App\Models\Setting::get('org_type') }}" class="form-control">
          </div>

          <div class="col-md-5">
            <label class="form-label fw-semibold text-dark">Official Working Languages</label>
            <input type="text" name="official_languages" value="{{ \App\Models\Setting::get('official_languages') }}" class="form-control">
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold text-dark">United Nations Consultative Credentials</label>
            <input type="text" name="un_status" value="{{ \App\Models\Setting::get('un_status') }}" class="form-control">
            <div class="form-text">e.g. Consultative status with UN ECOSOC, UNICEF, Geneva, Vienna, New York, Bangkok.</div>
          </div>
        </div>

        <hr class="my-4">
        <button type="submit" class="btn btn-primary px-4">💾 Save Organization Settings</button>
      </form>
    </div>
  </div>

  <!-- ================= 2. CONTACT & SECRETARIAT TAB ================= -->
  <div class="tab-pane fade {{ $currentTab === 'contact' ? 'show active' : '' }}" id="tab-contact" role="tabpanel">
    <div class="card p-4 border-0 shadow-sm" style="border-radius: 12px;">
      <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
        <span>📞</span>
        <span>Secretariat Headquarters &amp; Communications</span>
      </h5>
      <p class="text-muted small mb-4">Official physical headquarters address, direct telephone, and communication channels.</p>

      <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <input type="hidden" name="active_tab" value="contact">

        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold text-dark">Secretariat Physical Address <span class="text-danger">*</span></label>
            <input type="text" name="secretariat_address" value="{{ \App\Models\Setting::get('secretariat_address') }}" class="form-control" required>
            <div class="form-text">Displayed in website footer and contact page.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">General Inquiries Email <span class="text-danger">*</span></label>
            <input type="email" name="contact_email" value="{{ \App\Models\Setting::get('contact_email') }}" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">Presidential Office Email</label>
            <input type="email" name="president_email" value="{{ \App\Models\Setting::get('president_email') }}" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">Telephone / Hotline</label>
            <input type="text" name="support_phone" value="{{ \App\Models\Setting::get('support_phone') }}" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">Secretariat Working Hours</label>
            <input type="text" name="working_hours" value="{{ \App\Models\Setting::get('working_hours') }}" class="form-control">
          </div>
        </div>

        <hr class="my-4">
        <button type="submit" class="btn btn-primary px-4">💾 Save Contact Settings</button>
      </form>
    </div>
  </div>

  <!-- ================= 3. SOCIAL & MEDIA TAB ================= -->
  @php
    $fbHandle  = \App\Http\Controllers\Admin\SettingController::extractSocialHandle('social_facebook', \App\Models\Setting::get('social_facebook'));
    $liHandle  = \App\Http\Controllers\Admin\SettingController::extractSocialHandle('social_linkedin', \App\Models\Setting::get('social_linkedin'));
    $xHandle   = \App\Http\Controllers\Admin\SettingController::extractSocialHandle('social_x', \App\Models\Setting::get('social_x'));
    $ytHandle  = \App\Http\Controllers\Admin\SettingController::extractSocialHandle('social_youtube', \App\Models\Setting::get('social_youtube'));
    $rssPath   = \App\Http\Controllers\Admin\SettingController::extractSocialHandle('social_rss', \App\Models\Setting::get('social_rss', '/rss'));
  @endphp
  <div class="tab-pane fade {{ $currentTab === 'social' ? 'show active' : '' }}" id="tab-social" role="tabpanel">
    <div class="card p-4 border-0 shadow-sm" style="border-radius: 12px;">
      <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
        <span>🌐</span>
        <span>Social Media &amp; Syndication Links</span>
      </h5>
      <p class="text-muted small mb-4">Enter only the page handle / path (you can also paste a full URL — the domain prefix will auto-trim). Leave blank to hide an icon from the topbar.</p>

      <form method="POST" action="{{ route('admin.settings.update') }}" id="socialSettingsForm">
        @csrf
        <input type="hidden" name="active_tab" value="social">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">Facebook Page Handle</label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted small">https://www.facebook.com/</span>
              <input type="text" name="social_facebook_handle" value="{{ $fbHandle }}" class="form-control js-social-handle" data-platform="facebook" placeholder="IASSW.AIETS/">
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">LinkedIn Profile / Company Path</label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted small">https://www.linkedin.com/</span>
              <input type="text" name="social_linkedin_handle" value="{{ $liHandle }}" class="form-control js-social-handle" data-platform="linkedin" placeholder="company/iassw/">
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">X (Twitter) Handle</label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted small">https://x.com/</span>
              <input type="text" name="social_x_handle" value="{{ $xHandle }}" class="form-control js-social-handle" data-platform="x" placeholder="IASSW_AIETS">
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">YouTube Channel Handle</label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted small">https://www.youtube.com/</span>
              <input type="text" name="social_youtube_handle" value="{{ $ytHandle }}" class="form-control js-social-handle" data-platform="youtube" placeholder="@iassw-aiets2407">
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">RSS Feed Route</label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted small">/</span>
              <input type="text" name="social_rss_path" value="{{ $rssPath }}" class="form-control js-social-handle" data-platform="rss" placeholder="rss">
            </div>
          </div>
        </div>

        <hr class="my-4">
        <button type="submit" class="btn btn-primary px-4">💾 Save Social Links</button>
      </form>
    </div>
  </div>
  <script>
    (function () {
      var patterns = {
        facebook: /^https?:\/\/(?:www\.|m\.)?(?:facebook\.com|fb\.com)\/?/i,
        linkedin: /^https?:\/\/(?:[a-z]{2,3}\.)?(?:www\.)?linkedin\.com\/?/i,
        x: /^https?:\/\/(?:www\.)?(?:x\.com|twitter\.com)\/?/i,
        youtube: /^https?:\/\/(?:www\.|m\.)?(?:youtube\.com|youtu\.be)\/?/i,
        rss: /^https?:\/\/[^\/]+/i
      };
      function cleanHandle(el) {
        var p = patterns[el.dataset.platform];
        var v = (el.value || '').trim();
        if (p) v = v.replace(p, '');
        el.value = v.replace(/^\/+/, '');
      }
      var form = document.getElementById('socialSettingsForm');
      if (form) {
        form.querySelectorAll('.js-social-handle').forEach(function (input) {
          input.addEventListener('blur', function () { cleanHandle(input); });
          input.addEventListener('paste', function () { setTimeout(function () { cleanHandle(input); }, 10); });
        });
        form.addEventListener('submit', function () {
          form.querySelectorAll('.js-social-handle').forEach(cleanHandle);
        });
      }
    })();
  </script>

  <!-- ================= 4. SEO & ANALYTICS TAB ================= -->
  <div class="tab-pane fade {{ $currentTab === 'seo' ? 'show active' : '' }}" id="tab-seo" role="tabpanel">
    <div class="card p-4 border-0 shadow-sm" style="border-radius: 12px;">
      <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
        <span>🔍</span>
        <span>Search Engine Optimization (SEO) &amp; Analytics</span>
      </h5>
      <p class="text-muted small mb-4">Metadata tags for Google search engine rankings, OpenGraph sharing, and traffic tracking.</p>

      <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <input type="hidden" name="active_tab" value="seo">

        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold text-dark">Default Browser Tab &amp; Meta Title</label>
            <input type="text" name="meta_title" value="{{ \App\Models\Setting::get('meta_title') }}" class="form-control">
            <div class="form-text">Displayed on browser tabs and Google search snippet titles.</div>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold text-dark">Default Search Engine Meta Description</label>
            <textarea name="meta_description" rows="3" class="form-control">{{ \App\Models\Setting::get('meta_description') }}</textarea>
            <div class="form-text">Recommended 150-160 characters for optimal Google search snippets.</div>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold text-dark">Search Keywords</label>
            <input type="text" name="meta_keywords" value="{{ \App\Models\Setting::get('meta_keywords') }}" class="form-control">
            <div class="form-text">Comma-separated keywords (e.g. social work, education, global standards, human rights).</div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">Google Analytics Measurement ID</label>
            <input type="text" name="google_analytics_id" value="{{ \App\Models\Setting::get('google_analytics_id') }}" class="form-control" placeholder="G-XXXXXXXXXX">
            <div class="form-text">Google Analytics 4 property measurement tag.</div>
          </div>
        </div>

        <hr class="my-4">
        <button type="submit" class="btn btn-primary px-4">💾 Save SEO Settings</button>
      </form>
    </div>
  </div>

  <!-- ================= 5. DATABASE BACKUP TAB (MASTER FEATURE) ================= -->
  <div class="tab-pane fade {{ $currentTab === 'backup' ? 'show active' : '' }}" id="tab-backup" role="tabpanel">
    <!-- Database Health & Status Cards -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #0c4c81 !important;">
          <div class="text-muted small fw-semibold">Database Name</div>
          <div class="fs-5 fw-bold text-dark mt-1 font-monospace">{{ $dbStats['database_name'] }}</div>
          <div class="text-muted small mt-1">MySQL {{ Str::limit($dbStats['mysql_version'], 10) }}</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #058cd9 !important;">
          <div class="text-muted small fw-semibold">Database Tables</div>
          <div class="fs-4 fw-bold text-dark mt-1">{{ $dbStats['table_count'] }}</div>
          <div class="text-muted small mt-1">Total schema tables</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #10b981 !important;">
          <div class="text-muted small fw-semibold">Total Records</div>
          <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($dbStats['total_rows']) }}</div>
          <div class="text-muted small mt-1">Database rows stored</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #f59e0b !important;">
          <div class="text-muted small fw-semibold">Total Database Size</div>
          <div class="fs-4 fw-bold text-dark mt-1">{{ $dbStats['size_human'] }}</div>
          <div class="text-muted small mt-1">Data + Index space</div>
        </div>
      </div>
    </div>

    <!-- Backup Generator Action Box -->
    <div class="card p-4 border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #0c4c81 0%, #1e3a8a 100%); color: #fff;">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <span class="badge bg-warning text-dark fw-bold mb-2">SAFE &amp; ONE-CLICK EXPORT</span>
          <h4 class="fw-bold mb-1 text-white">Full SQL Database Backup</h4>
          <p class="small text-light opacity-90 mb-0" style="max-width: 650px;">
            Generates a complete, self-contained SQL dump of all {{ $dbStats['table_count'] }} tables including schema structures, constraints, indexes, and full row data.
          </p>
        </div>
        <form method="POST" action="{{ route('admin.settings.backup.create') }}" class="m-0">
          @csrf
          <button type="submit" class="btn btn-warning fw-bold px-4 py-2 shadow-sm d-inline-flex align-items-center gap-2" style="font-size: 14px;" data-confirm="Generate a complete database backup now?">
            <span>📥</span>
            <span>Generate Backup Now</span>
          </button>
        </form>
      </div>
    </div>

    <!-- Existing Backups List -->
    <div class="card overflow-hidden border-0 shadow-sm" style="border-radius: 12px;">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
          <span>📁</span>
          <span>Previous Backup Archives ({{ count($backups) }})</span>
        </h6>
        @if(\App\Models\Setting::get('backup_last_run'))
          <span class="text-muted small">Last created: <strong>{{ \App\Models\Setting::get('backup_last_run') }}</strong></span>
        @endif
      </div>

      <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
          <thead class="bg-light">
            <tr>
              <th>Backup File Name</th>
              <th>Format</th>
              <th>File Size</th>
              <th>Created Date</th>
              <th class="text-end" style="width: 220px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($backups as $b)
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <span style="font-size: 20px;">🗄️</span>
                    <div>
                      <div class="fw-bold text-dark font-monospace">{{ $b['filename'] }}</div>
                      <div class="text-muted small">SQL Dump Archive</div>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="badge bg-primary-subtle text-primary border px-2 py-1">.SQL</span>
                </td>
                <td class="fw-semibold text-dark">{{ $b['size_formatted'] }}</td>
                <td class="text-muted small">{{ $b['created_at'] }}</td>
                <td class="text-end">
                  <div class="d-inline-flex gap-2">
                    <a href="{{ route('admin.settings.backup.download', $b['filename']) }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                      <span>⬇️</span>
                      <span>Download</span>
                    </a>
                    <form method="POST" action="{{ route('admin.settings.backup.delete', $b['filename']) }}" class="d-inline" data-confirm="Delete this backup file ({{ $b['filename'] }})?">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Archive">
                        🗑️
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center py-5 text-muted">
                  <div class="fs-1 mb-2">🗄️</div>
                  <div class="fw-bold">No backups created yet.</div>
                  <p class="small text-muted">Click "Generate Backup Now" above to create your first full database backup archive.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ================= 6. SYSTEM & MAINTENANCE TAB ================= -->
  <div class="tab-pane fade {{ $currentTab === 'system' ? 'show active' : '' }}" id="tab-system" role="tabpanel">
    <div class="card p-4 border-0 shadow-sm" style="border-radius: 12px;">
      <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
        <span>⚙️</span>
        <span>System Operations &amp; Feature Flags</span>
      </h5>
      <p class="text-muted small mb-4">Toggle public features, online member registrations, and maintenance mode status.</p>

      <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <input type="hidden" name="active_tab" value="system">
        <input type="hidden" name="settings_maintenance_mode_present" value="1">
        <input type="hidden" name="settings_registration_enabled_present" value="1">
        <input type="hidden" name="settings_newsletter_enabled_present" value="1">
        <input type="hidden" name="settings_recaptcha_enabled_present" value="1">

        <div class="d-flex flex-column gap-4">
          <!-- Maintenance Mode -->
          <div class="p-3 bg-light rounded border">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintenance_mode" {{ \App\Models\Setting::get('maintenance_mode') ? 'checked' : '' }} style="width: 2.4em; height: 1.3em;">
              <label class="form-check-label fw-bold text-dark ms-2" for="maintenance_mode">
                Maintenance Mode Active
              </label>
            </div>
            <div class="text-muted small mb-3">When enabled, non-admin visitors will be shown the maintenance notice message.</div>

            <label class="form-label fw-semibold text-dark small">Maintenance Screen Message</label>
            <textarea name="maintenance_message" rows="2" class="form-control">{{ \App\Models\Setting::get('maintenance_message') }}</textarea>
          </div>

          <!-- Member Registration -->
          <div class="p-3 bg-light rounded border">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="registration_enabled" value="1" id="registration_enabled" {{ \App\Models\Setting::get('registration_enabled', true) ? 'checked' : '' }} style="width: 2.4em; height: 1.3em;">
              <label class="form-check-label fw-bold text-dark ms-2" for="registration_enabled">
                Public Member &amp; Educator Registration Open
              </label>
            </div>
            <div class="text-muted small">Allows universities and faculty members to register online for accredited accounts.</div>
          </div>

          <!-- Newsletter Bar -->
          <div class="p-3 bg-light rounded border">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="newsletter_enabled" value="1" id="newsletter_enabled" {{ \App\Models\Setting::get('newsletter_enabled', false) ? 'checked' : '' }} style="width: 2.4em; height: 1.3em;">
              <label class="form-check-label fw-bold text-dark ms-2" for="newsletter_enabled">
                Newsletter Subscription Banner Active
              </label>
            </div>
            <div class="text-muted small">When <strong>OFF (On Hold)</strong>, visitors see the notice <em>"At the moment Newsletter is on hold, in future IASSW will start sending again."</em> along with President's Updates. Turn <strong>ON</strong> anytime in the future to re-activate the newsletter signup bar.</div>
          </div>
          <!-- Google reCAPTCHA v3 & Enquiry Email -->
          <div class="p-3 bg-light rounded border">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="recaptcha_enabled" value="1" id="recaptcha_enabled" {{ \App\Models\Setting::get('recaptcha_enabled', false) ? 'checked' : '' }} style="width: 2.4em; height: 1.3em;">
              <label class="form-check-label fw-bold text-dark ms-2" for="recaptcha_enabled">
                Google reCAPTCHA v3 Protection (Contact &amp; Secretariat Forms)
              </label>
            </div>
            <div class="text-muted small mb-3">
              Choose <strong>Score based (v3)</strong> in the <a href="https://www.google.com/recaptcha/admin/create">Google reCAPTCHA Admin Console</a> and enter the site's v3 keys below. Both enquiry forms require a minimum score of 0.5 when protection is enabled.
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold text-dark small">reCAPTCHA Site Key</label>
                <input type="text" name="recaptcha_site_key" class="form-control" value="{{ \App\Models\Setting::get('recaptcha_site_key', '') }}" placeholder="6Lc...">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold text-dark small">reCAPTCHA Secret Key</label>
                <input type="text" name="recaptcha_secret_key" class="form-control" value="{{ \App\Models\Setting::get('recaptcha_secret_key', '') }}" placeholder="6Lc...">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold text-dark small">Enquiry Notification Email (Receives Contact &amp; Secretariat Enquiries)</label>
                <input type="email" name="contact_notification_email" class="form-control" value="{{ \App\Models\Setting::get('contact_notification_email', \App\Models\Setting::get('sec_notification_email', 'communication@iassw-aiets.org')) }}" placeholder="communication@iassw-aiets.org">
              </div>
            </div>
          </div>

          <!-- Email & Global BCC Configuration -->
          <div class="p-3 bg-light rounded border">
            <div class="fw-bold text-dark mb-1">Outgoing Email &amp; Global BCC Recipients</div>
            <div class="text-muted small mb-3">
              Active SMTP: <code>{{ config('mail.mailers.smtp.host') }}:{{ config('mail.mailers.smtp.port') }}</code>
              &middot; From: <code>{{ config('mail.from.name') }} &lt;{{ config('mail.from.address') }}&gt;</code>
              &middot; Mailer: <code>{{ strtoupper(config('mail.default')) }}</code>
            </div>
            <label class="form-label fw-semibold text-dark small" for="mail_bcc_emails">Global BCC Email Addresses (one per line or comma-separated)</label>
            <textarea id="mail_bcc_emails" name="mail_bcc_emails" rows="2" class="form-control" placeholder="mahendra.s@neuralinfo.org, treasurer@iassw-aiets.org">{{ old('mail_bcc_emails', \App\Models\Setting::get('mail_bcc_emails', implode(', ', config('mail.bcc', [])))) }}</textarea>
            <div class="text-muted small mt-1">
              Every outgoing email sent by the system will automatically be BCC'd to these addresses (duplicates already in To/Cc/Bcc are skipped). Leave blank to disable global BCC.
            </div>
          </div>
        </div>

        <hr class="my-4">
        <button type="submit" class="btn btn-primary px-4">💾 Save System Settings</button>
      </form>

      <!-- Live Server Deployment & Command Controls -->
      <div class="mt-5 pt-4 border-top">
        <div class="p-4 rounded-3 border bg-light">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
              <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                <span>🚀</span>
                <span>Live Deployment &amp; Artisan Command Runner</span>
              </h5>
              <p class="text-muted small mb-0">Run database migrations, seed navigation &amp; settings, fix storage symlinks, or clear application cache on servers without SSH/terminal access.</p>
            </div>
            <a href="{{ route('admin.deploy.runner') }}" class="btn btn-success d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold shadow-sm">
              <span>⚡</span>
              <span>Open Deploy Runner Console</span>
            </a>
          </div>

          <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
            <a href="{{ route('admin.deploy.runner') }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
              <span>🧹</span>
              <span>Purge All Caches (optimize:clear)</span>
            </a>
            <a href="{{ route('admin.deploy.runner') }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
              <span>🗄️</span>
              <span>Run Database Migrations (migrate --force)</span>
            </a>
            <a href="{{ route('admin.deploy.runner') }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
              <span>🔗</span>
              <span>Create Storage Symlink (storage:link)</span>
            </a>
            <a href="{{ route('admin.deploy.runner') }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
              <span>🌱</span>
              <span>Seed Navigation &amp; Content</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
