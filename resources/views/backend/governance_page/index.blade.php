@extends('backend.layouts.master')
@section('title', 'Governance Page Manager')

@section('content')
@php
  $activeTab = request('tab', 'tab-officers');
  $activeStructures = collect($structures)->where('is_active', true)->count();
  $activeOfficers   = collect($officers)->where('is_active', true)->count();
  $activeRoles      = collect($roles)->where('is_active', true)->count();
  $activeDocs       = collect($documents)->where('is_active', true)->count();
@endphp

<style>
  .gp-kpi {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    height: 100%;
  }
  .gp-kpi-ico {
    width: 44px;
    height: 44px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .gp-kpi-val { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.1; }
  .gp-kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 2px; }
  .gp-tabs {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 6px;
    background: #eef2f7;
    padding: 5px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
  }
  .gp-tab-btn {
    border: 0;
    background: transparent;
    color: #475569;
    font-size: 13.5px;
    font-weight: 700;
    padding: 9px 16px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all 0.16s ease;
    cursor: pointer;
  }
  .gp-tab-btn:hover { color: #0c4c81; }
  .gp-tab-btn.active {
    background: #ffffff;
    color: #0c4c81;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
  }
  .gp-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .gp-card:hover {
    border-color: #93c5fd;
    box-shadow: 0 8px 20px rgba(12, 76, 129, 0.08);
  }
  .gp-card.is-hidden { opacity: 0.68; background: #f8fafc; }
  .gp-officer-top {
    position: relative;
    width: 100%;
    aspect-ratio: 6 / 5;
    background: #eef4fa;
    overflow: hidden;
    border-bottom: 1px solid #e2e8f0;
  }
  .gp-officer-top img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
  }
  .gp-section-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
  }
</style>

<!-- Header Bar -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">Governance Page Manager</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
      <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width:38px;height:38px;font-size:17px;">
        <i class="fa fa-balance-scale"></i>
      </span>
      <span>Dynamic Governance Page Manager</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Manage Governance Hero, Structure Diagram, Board of Directors &amp; Officers, Roles &amp; Responsibilities, and Statutory Documents.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ url('/about/governance') }}" target="_blank" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;">
      <i class="fa fa-arrow-up-right-from-square me-1"></i> View Live Governance Page
    </a>
  </div>
</div>

<!-- Alerts -->
@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i><strong>{{ session('ok') }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if($errors->any())
  <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-left: 4px solid #ef4444 !important; border-radius: 10px;">
    <div class="fw-bold mb-1"><i class="fa fa-triangle-exclamation me-1"></i>Please fix the following errors:</div>
    <ul class="mb-0 small">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<!-- Summary KPI Strip -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="gp-kpi">
      <div class="gp-kpi-ico bg-primary-subtle text-primary"><i class="fa fa-users-gear"></i></div>
      <div>
        <div class="gp-kpi-val">{{ $activeOfficers }} / {{ count($officers) }}</div>
        <div class="gp-kpi-lbl">Active Board Officers</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="gp-kpi">
      <div class="gp-kpi-ico bg-info-subtle text-info"><i class="fa fa-sitemap"></i></div>
      <div>
        <div class="gp-kpi-val">{{ $activeStructures }} / {{ count($structures) }}</div>
        <div class="gp-kpi-lbl">Structure Bodies</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="gp-kpi">
      <div class="gp-kpi-ico bg-success-subtle text-success"><i class="fa fa-list-check"></i></div>
      <div>
        <div class="gp-kpi-val">{{ $activeRoles }} / {{ count($roles) }}</div>
        <div class="gp-kpi-lbl">Duty Categories</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="gp-kpi">
      <div class="gp-kpi-ico bg-warning-subtle text-warning"><i class="fa fa-file-pdf"></i></div>
      <div>
        <div class="gp-kpi-val">{{ $activeDocs }} / {{ count($documents) }}</div>
        <div class="gp-kpi-lbl">Statutory Documents</div>
      </div>
    </div>
  </div>
</div>

<!-- Segmented Tabs -->
<div class="mb-4">
  <div class="gp-tabs" role="tablist">
    <button type="button" class="gp-tab-btn {{ $activeTab === 'tab-officers' ? 'active' : '' }}" data-gp-tab="tab-officers">
      <i class="fa fa-user-tie"></i><span>Board of Directors</span>
      <span class="badge bg-primary-subtle text-primary rounded-pill">{{ count($officers) }}</span>
    </button>
    <button type="button" class="gp-tab-btn {{ $activeTab === 'tab-structure' ? 'active' : '' }}" data-gp-tab="tab-structure">
      <i class="fa fa-sitemap"></i><span>Structure Diagram</span>
      <span class="badge bg-info-subtle text-info rounded-pill">{{ count($structures) }}</span>
    </button>
    <button type="button" class="gp-tab-btn {{ $activeTab === 'tab-roles' ? 'active' : '' }}" data-gp-tab="tab-roles">
      <i class="fa fa-list-check"></i><span>Roles &amp; Duties</span>
      <span class="badge bg-success-subtle text-success rounded-pill">{{ count($roles) }}</span>
    </button>
    <button type="button" class="gp-tab-btn {{ $activeTab === 'tab-documents' ? 'active' : '' }}" data-gp-tab="tab-documents">
      <i class="fa fa-file-lines"></i><span>Statutory Documents</span>
      <span class="badge bg-warning-subtle text-warning rounded-pill">{{ count($documents) }}</span>
    </button>
    <button type="button" class="gp-tab-btn {{ $activeTab === 'tab-settings' ? 'active' : '' }}" data-gp-tab="tab-settings">
      <i class="fa fa-sliders"></i><span>Hero &amp; Section Headings</span>
    </button>
  </div>
</div>

{{-- ================================================================
     TAB 1: BOARD OF DIRECTORS & EXECUTIVE OFFICERS
     ================================================================ --}}
<div id="tab-officers" class="gp-tab-pane {{ $activeTab === 'tab-officers' ? '' : 'd-none' }}">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-0 text-dark">Board of Directors &amp; Executive Officers</h5>
      <div class="small text-muted">Add, edit, reorder, or upload portraits for elected officers.</div>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;" data-bs-toggle="modal" data-bs-target="#addOfficerModal">
      <i class="fa fa-plus-circle me-1"></i> Add Board Officer
    </button>
  </div>

  <div class="row g-4">
    @foreach($officers as $off)
      @php
        $offId = $off['id'];
        $offActive = (bool) ($off['is_active'] ?? true);
        $offImgUrl = !empty($off['image']) ? \App\Http\Controllers\Admin\GovernancePageController::resolveAssetUrl($off['image']) : null;
      @endphp
      <div class="col-md-6 col-lg-4">
        <div class="gp-card {{ $offActive ? '' : 'is-hidden' }}">
          <div class="gp-officer-top">
            @if($offImgUrl)
              <img src="{{ $offImgUrl }}" alt="{{ $off['name'] }}">
            @endif
            <div class="position-absolute top-0 start-0 end-0 p-2 d-flex justify-content-between align-items-start">
              <span class="badge text-white px-2 py-1 shadow-sm" style="background: {{ $off['tag_color'] ?? '#0c4c81' }}; font-size: 11px;">
                #{{ $off['sort_order'] ?? 0 }} &bull; {{ $off['role'] }}
              </span>
              <form method="POST" action="{{ route('admin.governance-page.items.toggle', ['officers', $offId]) }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm {{ $offActive ? 'btn-success' : 'btn-secondary' }} rounded-pill px-2 py-0" style="font-size: 11px;">
                  {{ $offActive ? 'Active' : 'Hidden' }}
                </button>
              </form>
            </div>
          </div>
          <div class="p-3 d-flex flex-column flex-grow-1">
            <h6 class="fw-bold text-dark mb-1">{{ $off['name'] }}</h6>
            @if(!empty($off['institution']))
              <div class="small fw-semibold text-primary mb-2"><i class="fa fa-location-dot me-1"></i>{{ $off['institution'] }}</div>
            @endif
            <p class="small text-muted mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($off['bio'] ?? '', 140) }}</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <code class="small text-muted">{{ $off['contact_url'] ?? '/about/secretariat' }}</code>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#editOfficer_{{ $offId }}">
                  <i class="fa fa-pen-to-square me-1"></i> Edit
                </button>
                <form method="POST" action="{{ route('admin.governance-page.items.destroy', ['officers', $offId]) }}" class="m-0" data-confirm="Delete {{ $off['name'] }}?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash-can"></i></button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Officer Modal -->
      <div class="modal fade" id="editOfficer_{{ $offId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <form method="POST" action="{{ route('admin.governance-page.items.save', 'officers') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            @csrf
            <input type="hidden" name="item_id" value="{{ $offId }}">
            <div class="modal-header bg-light border-bottom flex-shrink-0">
              <h5 class="modal-title fw-bold"><i class="fa fa-pen-to-square text-primary me-2"></i>Edit Officer — {{ $off['name'] }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" value="{{ $off['name'] }}" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Role / Designation <span class="text-danger">*</span></label>
                  <input type="text" name="role" class="form-control" value="{{ $off['role'] }}" required>
                </div>
                <div class="col-md-5">
                  <label class="form-label fw-semibold small">Institution &amp; Country</label>
                  <input type="text" name="institution" class="form-control" value="{{ $off['institution'] ?? '' }}">
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Board Section</label>
                  @php $offSec = $off['section'] ?? 'Executive Officers'; @endphp
                  <select name="section" class="form-select">
                    <option value="Executive Officers" @selected($offSec === 'Executive Officers')>Executive Officers</option>
                    <option value="Regional Presidents" @selected($offSec === 'Regional Presidents')>Regional Presidents</option>
                    <option value="Members-at-Large" @selected($offSec === 'Members-at-Large')>Members-at-Large</option>
                    <option value="Immediate Past President" @selected($offSec === 'Immediate Past President')>Immediate Past President</option>
                    <option value="Staff" @selected($offSec === 'Staff')>Staff</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold small">Badge Color</label>
                  <input type="color" name="tag_color" class="form-control form-control-color w-100" value="{{ preg_match('/^#[0-9a-f]{6}$/i', $off['tag_color'] ?? '') ? $off['tag_color'] : '#0c4c81' }}">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Short Bio / Responsibilities</label>
                  <textarea name="bio" class="form-control" rows="3">{{ $off['bio'] ?? '' }}</textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Replace Portrait Photo (JPG/PNG/WEBP/SVG)</label>
                  <input type="file" name="photo_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold small">Contact Link</label>
                  <input type="text" name="contact_url" class="form-control" value="{{ $off['contact_url'] ?? '/about/secretariat' }}">
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold small">Sort Order</label>
                  <input type="number" name="sort_order" class="form-control" value="{{ $off['sort_order'] ?? 1 }}">
                </div>
                <div class="col-12">
                  <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="offAct_{{ $offId }}" @checked($offActive)>
                    <label class="form-check-label fw-semibold" for="offAct_{{ $offId }}">Visible on Governance Page</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer bg-light border-top flex-shrink-0">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-floppy-disk me-1"></i> Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- ================================================================
     TAB 2: GOVERNANCE STRUCTURE DIAGRAM
     ================================================================ --}}
<div id="tab-structure" class="gp-tab-pane {{ $activeTab === 'tab-structure' ? '' : 'd-none' }}">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-0 text-dark">Governance Structure Diagram Cards</h5>
      <div class="small text-muted">Hierarchical flow cards displayed in Section 1 (General Assembly, Board, Executive Committee).</div>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;" data-bs-toggle="modal" data-bs-target="#addStructureModal">
      <i class="fa fa-plus-circle me-1"></i> Add Structure Card
    </button>
  </div>

  <div class="row g-4">
    @foreach($structures as $str)
      @php
        $sId = $str['id'];
        $sActive = (bool) ($str['is_active'] ?? true);
      @endphp
      <div class="col-md-4">
        <div class="gp-card p-4 {{ $sActive ? '' : 'is-hidden' }}">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge {{ ($str['icon_style'] ?? 'blue') === 'mint' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }}">
              Order #{{ $str['sort_order'] ?? 0 }} &bull; {{ ucfirst($str['icon_type'] ?? 'assembly') }}
            </span>
            <form method="POST" action="{{ route('admin.governance-page.items.toggle', ['structures', $sId]) }}" class="m-0">
              @csrf
              <button type="submit" class="btn btn-sm {{ $sActive ? 'btn-success' : 'btn-secondary' }} rounded-pill px-2 py-0" style="font-size: 11px;">
                {{ $sActive ? 'Active' : 'Hidden' }}
              </button>
            </form>
          </div>
          <h5 class="fw-bold text-dark mb-1">{{ $str['title'] }}</h5>
          <div class="small fw-semibold text-primary mb-2">{{ $str['meta'] ?? '' }}</div>
          <p class="small text-muted flex-grow-1 mb-3">{{ $str['description'] }}</p>
          <div class="d-flex justify-content-end gap-2 pt-2 border-top">
            <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#editStructure_{{ $sId }}">
              <i class="fa fa-pen-to-square me-1"></i> Edit
            </button>
            <form method="POST" action="{{ route('admin.governance-page.items.destroy', ['structures', $sId]) }}" class="m-0" data-confirm="Delete this structure card?">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash-can"></i></button>
            </form>
          </div>
        </div>
      </div>

      <!-- Edit Structure Modal -->
      <div class="modal fade" id="editStructure_{{ $sId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
          <form method="POST" action="{{ route('admin.governance-page.items.save', 'structures') }}" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            @csrf
            <input type="hidden" name="item_id" value="{{ $sId }}">
            <div class="modal-header bg-light border-bottom flex-shrink-0">
              <h5 class="modal-title fw-bold">Edit Structure Card</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold small">Title <span class="text-danger">*</span></label>
                  <input type="text" name="title" class="form-control" value="{{ $str['title'] }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Frequency / Meta Subtitle</label>
                  <input type="text" name="meta" class="form-control" value="{{ $str['meta'] ?? '' }}" placeholder="e.g. Convened Biennially">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Description <span class="text-danger">*</span></label>
                  <textarea name="description" class="form-control" rows="4" required>{{ $str['description'] }}</textarea>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Icon Color</label>
                  <select name="icon_style" class="form-select">
                    <option value="blue" @selected(($str['icon_style'] ?? 'blue') === 'blue')>Blue</option>
                    <option value="mint" @selected(($str['icon_style'] ?? '') === 'mint')>Mint / Teal</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Icon Style</label>
                  <select name="icon_type" class="form-select">
                    <option value="assembly" @selected(($str['icon_type'] ?? 'assembly') === 'assembly')>Assembly</option>
                    <option value="board" @selected(($str['icon_type'] ?? '') === 'board')>Board Group</option>
                    <option value="executive" @selected(($str['icon_type'] ?? '') === 'executive')>Executive Crown</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Sort Order</label>
                  <input type="number" name="sort_order" class="form-control" value="{{ $str['sort_order'] ?? 1 }}">
                </div>
                <div class="col-12">
                  <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="strAct_{{ $sId }}" @checked($sActive)>
                    <label class="form-check-label fw-semibold" for="strAct_{{ $sId }}">Active</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer bg-light border-top flex-shrink-0">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-floppy-disk me-1"></i> Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- ================================================================
     TAB 3: ROLES AND RESPONSIBILITIES
     ================================================================ --}}
<div id="tab-roles" class="gp-tab-pane {{ $activeTab === 'tab-roles' ? '' : 'd-none' }}">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-0 text-dark">Roles and Responsibilities</h5>
      <div class="small text-muted">Manage duty cards and bullet points for governance bodies.</div>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;" data-bs-toggle="modal" data-bs-target="#addRoleModal">
      <i class="fa fa-plus-circle me-1"></i> Add Duty Card
    </button>
  </div>

  <div class="row g-4">
    @foreach($roles as $rol)
      @php
        $rId = $rol['id'];
        $rActive = (bool) ($rol['is_active'] ?? true);
        $rItems = is_array($rol['items'] ?? null) ? $rol['items'] : [];
      @endphp
      <div class="col-md-4">
        <div class="gp-card p-4 {{ $rActive ? '' : 'is-hidden' }}">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge bg-primary-subtle text-primary">Order #{{ $rol['sort_order'] ?? 0 }}</span>
            <form method="POST" action="{{ route('admin.governance-page.items.toggle', ['roles', $rId]) }}" class="m-0">
              @csrf
              <button type="submit" class="btn btn-sm {{ $rActive ? 'btn-success' : 'btn-secondary' }} rounded-pill px-2 py-0" style="font-size: 11px;">
                {{ $rActive ? 'Active' : 'Hidden' }}
              </button>
            </form>
          </div>
          <h5 class="fw-bold text-dark mb-2">{{ $rol['title'] }}</h5>
          <ul class="small text-muted ps-3 flex-grow-1 mb-3">
            @foreach($rItems as $b)
              <li class="mb-1">{{ $b }}</li>
            @endforeach
          </ul>
          <div class="d-flex justify-content-end gap-2 pt-2 border-top">
            <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#editRole_{{ $rId }}">
              <i class="fa fa-pen-to-square me-1"></i> Edit
            </button>
            <form method="POST" action="{{ route('admin.governance-page.items.destroy', ['roles', $rId]) }}" class="m-0" data-confirm="Delete this duty card?">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash-can"></i></button>
            </form>
          </div>
        </div>
      </div>

      <!-- Edit Role Modal -->
      <div class="modal fade" id="editRole_{{ $rId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
          <form method="POST" action="{{ route('admin.governance-page.items.save', 'roles') }}" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            @csrf
            <input type="hidden" name="item_id" value="{{ $rId }}">
            <div class="modal-header bg-light border-bottom flex-shrink-0">
              <h5 class="modal-title fw-bold">Edit Roles &amp; Duties Card</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold small">Card Title <span class="text-danger">*</span></label>
                  <input type="text" name="title" class="form-control" value="{{ $rol['title'] }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Responsibilities (One bullet point per line) <span class="text-danger">*</span></label>
                  <textarea name="bullets" class="form-control" rows="6" required>{{ implode("\n", $rItems) }}</textarea>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Icon Color</label>
                  <select name="icon_style" class="form-select">
                    <option value="blue" @selected(($rol['icon_style'] ?? 'blue') === 'blue')>Blue</option>
                    <option value="mint" @selected(($rol['icon_style'] ?? '') === 'mint')>Mint / Teal</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Icon Style</label>
                  <select name="icon_type" class="form-select">
                    <option value="assembly" @selected(($rol['icon_type'] ?? 'assembly') === 'assembly')>Assembly</option>
                    <option value="board" @selected(($rol['icon_type'] ?? '') === 'board')>Board Group</option>
                    <option value="executive" @selected(($rol['icon_type'] ?? '') === 'executive')>Executive Crown</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Sort Order</label>
                  <input type="number" name="sort_order" class="form-control" value="{{ $rol['sort_order'] ?? 1 }}">
                </div>
                <div class="col-12">
                  <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="rolAct_{{ $rId }}" @checked($rActive)>
                    <label class="form-check-label fw-semibold" for="rolAct_{{ $rId }}">Active</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer bg-light border-top flex-shrink-0">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-floppy-disk me-1"></i> Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- ================================================================
     TAB 4: OFFICIAL GOVERNANCE DOCUMENTS & REPORTS
     ================================================================ --}}
<div id="tab-documents" class="gp-tab-pane {{ $activeTab === 'tab-documents' ? '' : 'd-none' }}">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-0 text-dark">Official Governance Documents &amp; Reports</h5>
      <div class="small text-muted">Upload PDF/DOCX files directly or link to internal resource routes.</div>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;" data-bs-toggle="modal" data-bs-target="#addDocModal">
      <i class="fa fa-plus-circle me-1"></i> Add Document
    </button>
  </div>

  <div class="row g-4">
    @foreach($documents as $doc)
      @php
        $dId = $doc['id'];
        $dActive = (bool) ($doc['is_active'] ?? true);
        $dLink = \App\Http\Controllers\Admin\GovernancePageController::resolveLinkUrl($doc['file_path'] ?? '', $doc['url'] ?? '');
      @endphp
      <div class="col-md-4">
        <div class="gp-card p-4 {{ $dActive ? '' : 'is-hidden' }}">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge {{ !empty($doc['file_path']) ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info' }}">
              #{{ $doc['sort_order'] ?? 0 }} &bull; {{ !empty($doc['file_path']) ? 'Uploaded File' : 'Page Link' }}
            </span>
            <form method="POST" action="{{ route('admin.governance-page.items.toggle', ['documents', $dId]) }}" class="m-0">
              @csrf
              <button type="submit" class="btn btn-sm {{ $dActive ? 'btn-success' : 'btn-secondary' }} rounded-pill px-2 py-0" style="font-size: 11px;">
                {{ $dActive ? 'Active' : 'Hidden' }}
              </button>
            </form>
          </div>
          <h6 class="fw-bold text-dark mb-1"><i class="fa fa-file-pdf text-primary me-1"></i>{{ $doc['title'] }}</h6>
          <div class="small text-muted mb-2">{{ $doc['meta'] ?? '' }}</div>
          <div class="small mb-3 flex-grow-1">
            <a href="{{ $dLink }}" target="_blank" class="text-decoration-none"><i class="fa fa-link me-1"></i>Open Target</a>
          </div>
          <div class="d-flex justify-content-end gap-2 pt-2 border-top">
            <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#editDoc_{{ $dId }}">
              <i class="fa fa-pen-to-square me-1"></i> Edit
            </button>
            <form method="POST" action="{{ route('admin.governance-page.items.destroy', ['documents', $dId]) }}" class="m-0" data-confirm="Delete this document card?">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash-can"></i></button>
            </form>
          </div>
        </div>
      </div>

      <!-- Edit Document Modal -->
      <div class="modal fade" id="editDoc_{{ $dId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
          <form method="POST" action="{{ route('admin.governance-page.items.save', 'documents') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            @csrf
            <input type="hidden" name="item_id" value="{{ $dId }}">
            <div class="modal-header bg-light border-bottom flex-shrink-0">
              <h5 class="modal-title fw-bold">Edit Governance Document</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold small">Document Title <span class="text-danger">*</span></label>
                  <input type="text" name="title" class="form-control" value="{{ $doc['title'] }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Subtitle / Meta Info</label>
                  <input type="text" name="meta" class="form-control" value="{{ $doc['meta'] ?? '' }}" placeholder="e.g. Approved 2016 (Seoul)">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Upload PDF / DOCX File (Optional, Max 20 MB)</label>
                  <input type="file" name="doc_file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                  @if(!empty($doc['file_path']))
                    <div class="form-check mt-2">
                      <input class="form-check-input" type="checkbox" name="remove_file" value="1" id="rmDoc_{{ $dId }}">
                      <label class="form-check-label small text-danger" for="rmDoc_{{ $dId }}">Remove currently uploaded file</label>
                    </div>
                  @endif
                </div>
                <div class="col-md-8">
                  <label class="form-label fw-semibold small">Or Fallback Route / Path</label>
                  <input type="text" name="url" class="form-control" value="{{ $doc['url'] ?? '/resources' }}" placeholder="/resources">
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Sort Order</label>
                  <input type="number" name="sort_order" class="form-control" value="{{ $doc['sort_order'] ?? 1 }}">
                </div>
                <div class="col-12">
                  <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="docAct_{{ $dId }}" @checked($dActive)>
                    <label class="form-check-label fw-semibold" for="docAct_{{ $dId }}">Active</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer bg-light border-top flex-shrink-0">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-floppy-disk me-1"></i> Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- ================================================================
     TAB 5: HERO BANNER & SECTION HEADINGS
     ================================================================ --}}
<div id="tab-settings" class="gp-tab-pane {{ $activeTab === 'tab-settings' ? '' : 'd-none' }}">
  <form method="POST" action="{{ route('admin.governance-page.settings.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="gp-section-box mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <div>
          <h5 class="fw-bold mb-0 text-dark"><i class="fa fa-image text-primary me-2"></i>Hero Banner &amp; Breadcrumb</h5>
          <div class="small text-muted">Top banner title, intro copy, background image, and anchor CTA buttons.</div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3"><i class="fa fa-floppy-disk me-1"></i> Save All Headings</button>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Hero Title <span class="text-danger">*</span></label>
          <input type="text" name="hero_title" class="form-control" value="{{ $settings['hero_title'] }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Breadcrumb Right Badge</label>
          <input type="text" name="breadcrumb_badge" class="form-control" value="{{ $settings['breadcrumb_badge'] }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Hero Subtitle <span class="text-danger">*</span></label>
          <textarea name="hero_subtitle" class="form-control" rows="2" required>{{ $settings['hero_subtitle'] }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Hero Background Image (JPG/PNG/WEBP/SVG)</label>
          <input type="file" name="hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
          <div class="small text-muted mt-1">Current: <code>{{ $settings['hero_image'] }}</code></div>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">SEO Meta Title</label>
          <input type="text" name="meta_title" class="form-control" value="{{ $settings['meta_title'] }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">SEO Meta Description</label>
          <input type="text" name="meta_description" class="form-control" value="{{ $settings['meta_description'] }}">
        </div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Btn 1 Label</label><input type="text" name="btn1_text" class="form-control form-control-sm" value="{{ $settings['btn1_text'] }}"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Btn 1 Link</label><input type="text" name="btn1_url" class="form-control form-control-sm" value="{{ $settings['btn1_url'] }}"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Btn 2 Label</label><input type="text" name="btn2_text" class="form-control form-control-sm" value="{{ $settings['btn2_text'] }}"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Btn 2 Link</label><input type="text" name="btn2_url" class="form-control form-control-sm" value="{{ $settings['btn2_url'] }}"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Btn 3 Label</label><input type="text" name="btn3_text" class="form-control form-control-sm" value="{{ $settings['btn3_text'] }}"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Btn 3 Link</label><input type="text" name="btn3_url" class="form-control form-control-sm" value="{{ $settings['btn3_url'] }}"></div>
      </div>
    </div>

    <div class="gp-section-box mb-4">
      <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom"><i class="fa fa-heading text-primary me-2"></i>Section Headings &amp; Subtitles</h5>
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label small fw-semibold">Structure Badge</label><input type="text" name="structure_badge" class="form-control" value="{{ $settings['structure_badge'] }}"></div>
        <div class="col-md-8"><label class="form-label small fw-semibold">Structure Heading</label><input type="text" name="structure_heading" class="form-control" value="{{ $settings['structure_heading'] }}"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Structure Subtitle</label><input type="text" name="structure_subtitle" class="form-control" value="{{ $settings['structure_subtitle'] }}"></div>

        <div class="col-12"><hr class="my-1"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Board Pill</label><input type="text" name="board_pill" class="form-control" value="{{ $settings['board_pill'] }}"></div>
        <div class="col-md-8"><label class="form-label small fw-semibold">Board Heading</label><input type="text" name="board_heading" class="form-control" value="{{ $settings['board_heading'] }}"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Board Subtitle</label><input type="text" name="board_subtitle" class="form-control" value="{{ $settings['board_subtitle'] }}"></div>

        <div class="col-12"><hr class="my-1"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Roles Badge</label><input type="text" name="roles_badge" class="form-control" value="{{ $settings['roles_badge'] }}"></div>
        <div class="col-md-8"><label class="form-label small fw-semibold">Roles Heading</label><input type="text" name="roles_heading" class="form-control" value="{{ $settings['roles_heading'] }}"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Roles Subtitle</label><input type="text" name="roles_subtitle" class="form-control" value="{{ $settings['roles_subtitle'] }}"></div>

        <div class="col-12"><hr class="my-1"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Documents Badge</label><input type="text" name="docs_badge" class="form-control" value="{{ $settings['docs_badge'] }}"></div>
        <div class="col-md-8"><label class="form-label small fw-semibold">Documents Heading</label><input type="text" name="docs_heading" class="form-control" value="{{ $settings['docs_heading'] }}"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Documents Subtitle</label><input type="text" name="docs_subtitle" class="form-control" value="{{ $settings['docs_subtitle'] }}"></div>
      </div>

      <div class="d-flex justify-content-end mt-4 pt-3 border-top">
        <button type="submit" class="btn btn-primary fw-semibold px-4 py-2 shadow-sm" style="border-radius: 9px;">
          <i class="fa fa-floppy-disk me-1"></i> Save Governance Settings
        </button>
      </div>
    </div>
  </form>
</div>

{{-- ==================== ADD MODALS ==================== --}}
<!-- Add Board Officer Modal -->
<div class="modal fade" id="addOfficerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <form method="POST" action="{{ route('admin.governance-page.items.save', 'officers') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      @csrf
      <div class="modal-header bg-light border-bottom flex-shrink-0">
        <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Add Board Officer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Prof. Jane Doe" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small">Role / Designation <span class="text-danger">*</span></label>
            <input type="text" name="role" class="form-control" placeholder="e.g. Member-at-Large" required>
          </div>
          <div class="col-md-5">
            <label class="form-label fw-semibold small">Institution &amp; Country</label>
            <input type="text" name="institution" class="form-control" placeholder="e.g. University Name, Country">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold small">Board Section</label>
            <select name="section" class="form-select">
              <option value="Executive Officers">Executive Officers</option>
              <option value="Regional Presidents">Regional Presidents</option>
              <option value="Members-at-Large">Members-at-Large</option>
              <option value="Immediate Past President">Immediate Past President</option>
              <option value="Staff">Staff</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Badge Color</label>
            <input type="color" name="tag_color" class="form-control form-control-color w-100" value="#0c4c81">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold small">Short Bio / Responsibilities</label>
            <textarea name="bio" class="form-control" rows="3"></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small">Portrait Photo (JPG/PNG/WEBP/SVG)</label>
            <input type="file" name="photo_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Contact Link</label>
            <input type="text" name="contact_url" class="form-control" value="/about/secretariat">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ count($officers) + 1 }}">
          </div>
          <div class="col-12">
            <div class="form-check form-switch">
              <input type="hidden" name="is_active" value="0">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newOffAct" checked>
              <label class="form-check-label fw-semibold" for="newOffAct">Active Live</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top flex-shrink-0">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-plus me-1"></i> Save Officer</button>
      </div>
    </form>
  </div>
</div>

<!-- Add Structure Card Modal -->
<div class="modal fade" id="addStructureModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form method="POST" action="{{ route('admin.governance-page.items.save', 'structures') }}" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      @csrf
      <div class="modal-header bg-light border-bottom flex-shrink-0">
        <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Add Structure Card</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-12"><label class="form-label fw-semibold small">Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" required></div>
          <div class="col-12"><label class="form-label fw-semibold small">Frequency / Meta</label><input type="text" name="meta" class="form-control" placeholder="e.g. Meets Quarterly"></div>
          <div class="col-12"><label class="form-label fw-semibold small">Description <span class="text-danger">*</span></label><textarea name="description" class="form-control" rows="4" required></textarea></div>
          <div class="col-md-4"><label class="form-label fw-semibold small">Icon Color</label><select name="icon_style" class="form-select"><option value="blue">Blue</option><option value="mint">Mint / Teal</option></select></div>
          <div class="col-md-4"><label class="form-label fw-semibold small">Icon Style</label><select name="icon_type" class="form-select"><option value="assembly">Assembly</option><option value="board">Board Group</option><option value="executive">Executive Crown</option></select></div>
          <div class="col-md-4"><label class="form-label fw-semibold small">Sort Order</label><input type="number" name="sort_order" class="form-control" value="{{ count($structures) + 1 }}"></div>
          <div class="col-12"><div class="form-check form-switch"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="newStrAct" checked><label class="form-check-label fw-semibold" for="newStrAct">Active Live</label></div></div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top flex-shrink-0">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-plus me-1"></i> Save Structure Card</button>
      </div>
    </form>
  </div>
</div>

<!-- Add Roles Card Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form method="POST" action="{{ route('admin.governance-page.items.save', 'roles') }}" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      @csrf
      <div class="modal-header bg-light border-bottom flex-shrink-0">
        <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Add Roles &amp; Duties Card</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-12"><label class="form-label fw-semibold small">Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" required></div>
          <div class="col-12"><label class="form-label fw-semibold small">Responsibilities (One bullet per line) <span class="text-danger">*</span></label><textarea name="bullets" class="form-control" rows="5" required></textarea></div>
          <div class="col-md-4"><label class="form-label fw-semibold small">Icon Color</label><select name="icon_style" class="form-select"><option value="blue">Blue</option><option value="mint">Mint / Teal</option></select></div>
          <div class="col-md-4"><label class="form-label fw-semibold small">Icon Style</label><select name="icon_type" class="form-select"><option value="assembly">Assembly</option><option value="board">Board Group</option><option value="executive">Executive Crown</option></select></div>
          <div class="col-md-4"><label class="form-label fw-semibold small">Sort Order</label><input type="number" name="sort_order" class="form-control" value="{{ count($roles) + 1 }}"></div>
          <div class="col-12"><div class="form-check form-switch"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="newRolAct" checked><label class="form-check-label fw-semibold" for="newRolAct">Active Live</label></div></div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top flex-shrink-0">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-plus me-1"></i> Save Duty Card</button>
      </div>
    </form>
  </div>
</div>

<!-- Add Document Modal -->
<div class="modal fade" id="addDocModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form method="POST" action="{{ route('admin.governance-page.items.save', 'documents') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      @csrf
      <div class="modal-header bg-light border-bottom flex-shrink-0">
        <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Add Statutory Document</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-12"><label class="form-label fw-semibold small">Document Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" required></div>
          <div class="col-12"><label class="form-label fw-semibold small">Subtitle / Meta</label><input type="text" name="meta" class="form-control" placeholder="e.g. PDF Report (2026)"></div>
          <div class="col-12"><label class="form-label fw-semibold small">Upload PDF / DOCX File (Optional, Max 20 MB)</label><input type="file" name="doc_file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"></div>
          <div class="col-md-8"><label class="form-label fw-semibold small">Or Fallback Route / Path</label><input type="text" name="url" class="form-control" value="/resources"></div>
          <div class="col-md-4"><label class="form-label fw-semibold small">Sort Order</label><input type="number" name="sort_order" class="form-control" value="{{ count($documents) + 1 }}"></div>
          <div class="col-12"><div class="form-check form-switch"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="newDocAct" checked><label class="form-check-label fw-semibold" for="newDocAct">Active Live</label></div></div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top flex-shrink-0">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-plus me-1"></i> Save Document</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const btns = document.querySelectorAll('.gp-tab-btn');
  const panes = document.querySelectorAll('.gp-tab-pane');
  function activate(id) {
    btns.forEach(b => b.classList.toggle('active', b.dataset.gpTab === id));
    panes.forEach(p => p.classList.toggle('d-none', p.id !== id));
    try { localStorage.setItem('iassw_gp_active_tab', id); } catch (e) {}
  }
  btns.forEach(b => b.addEventListener('click', () => activate(b.dataset.gpTab)));
  const urlTab = new URLSearchParams(window.location.search).get('tab');
  if (urlTab && document.getElementById(urlTab)) {
    activate(urlTab);
  }
});
</script>
@endpush
@endsection
