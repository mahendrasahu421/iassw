@extends('backend.layouts.master')
@section('title', 'Secretariat Page Manager')

@section('content')
@php
  $activeTab = request('tab', 'tab-staff');
  $activeStaff = collect($staff)->where('is_active', true)->count();
  $activeResp  = collect($responsibilities)->where('is_active', true)->count();
  $activeCnt   = collect($contacts)->where('is_active', true)->count();
  $enqTotal    = method_exists($enquiries, 'total') ? $enquiries->total() : count($enquiries);
@endphp

<style>
  .sp-kpi {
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
  .sp-kpi-ico {
    width: 44px;
    height: 44px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .sp-kpi-val { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.1; }
  .sp-kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 2px; }
  .sp-tabs {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 6px;
    background: #eef2f7;
    padding: 5px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
  }
  .sp-tab-btn {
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
  .sp-tab-btn:hover { color: #0c4c81; }
  .sp-tab-btn.active {
    background: #ffffff;
    color: #0c4c81;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
  }
  .sp-card {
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
  .sp-card:hover {
    border-color: #93c5fd;
    box-shadow: 0 8px 20px rgba(12, 76, 129, 0.08);
  }
  .sp-card.is-hidden { opacity: 0.68; background: #f8fafc; }
  .sp-staff-top {
    position: relative;
    width: 100%;
    aspect-ratio: 6 / 5;
    background: #eef4fa;
    overflow: hidden;
    border-bottom: 1px solid #e2e8f0;
  }
  .sp-staff-top img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
  }
  .sp-section-box {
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
        <li class="breadcrumb-item active text-primary fw-semibold">Secretariat Page Manager</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
      <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width:38px;height:38px;font-size:17px;">
        <i class="fa fa-building"></i>
      </span>
      <span>Dynamic Secretariat Page Manager</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Manage Secretariat Hero, Host Institution Details, Core Responsibilities, Leadership &amp; Staff, Contact Channels, and Enquiries.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ url('/about/secretariat') }}" target="_blank" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;">
      <i class="fa fa-arrow-up-right-from-square me-1"></i> View Live Secretariat Page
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
    <div class="sp-kpi">
      <div class="sp-kpi-ico bg-primary-subtle text-primary"><i class="fa fa-user-tie"></i></div>
      <div>
        <div class="sp-kpi-val">{{ $activeStaff }} / {{ count($staff) }}</div>
        <div class="sp-kpi-lbl">Leadership &amp; Staff</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="sp-kpi">
      <div class="sp-kpi-ico bg-info-subtle text-info"><i class="fa fa-list-check"></i></div>
      <div>
        <div class="sp-kpi-val">{{ $activeResp }} / {{ count($responsibilities) }}</div>
        <div class="sp-kpi-lbl">Core Responsibilities</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="sp-kpi">
      <div class="sp-kpi-ico bg-success-subtle text-success"><i class="fa fa-envelope"></i></div>
      <div>
        <div class="sp-kpi-val">{{ $activeCnt }} / {{ count($contacts) }}</div>
        <div class="sp-kpi-lbl">Contact Channels</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="sp-kpi">
      <div class="sp-kpi-ico bg-warning-subtle text-warning"><i class="fa fa-inbox"></i></div>
      <div>
        <div class="sp-kpi-val">{{ $newEnquiriesCount }} <span class="fs-6 fw-semibold text-muted">/ {{ $enqTotal }}</span></div>
        <div class="sp-kpi-lbl">New / Total Enquiries</div>
      </div>
    </div>
  </div>
</div>

<!-- Segmented Tabs -->
<div class="mb-4">
  <div class="sp-tabs" role="tablist">
    <button type="button" class="sp-tab-btn {{ $activeTab === 'tab-staff' ? 'active' : '' }}" data-sp-tab="tab-staff">
      <i class="fa fa-user-tie"></i><span>Leadership &amp; Staff</span>
      <span class="badge bg-primary-subtle text-primary rounded-pill">{{ count($staff) }}</span>
    </button>
    <button type="button" class="sp-tab-btn {{ $activeTab === 'tab-responsibilities' ? 'active' : '' }}" data-sp-tab="tab-responsibilities">
      <i class="fa fa-list-check"></i><span>Core Responsibilities</span>
      <span class="badge bg-info-subtle text-info rounded-pill">{{ count($responsibilities) }}</span>
    </button>
    <button type="button" class="sp-tab-btn {{ $activeTab === 'tab-contacts' ? 'active' : '' }}" data-sp-tab="tab-contacts">
      <i class="fa fa-envelope"></i><span>Contact Channels</span>
      <span class="badge bg-success-subtle text-success rounded-pill">{{ count($contacts) }}</span>
    </button>
    <button type="button" class="sp-tab-btn {{ $activeTab === 'tab-settings' ? 'active' : '' }}" data-sp-tab="tab-settings">
      <i class="fa fa-sliders"></i><span>Hero, HQ &amp; Headings</span>
    </button>
    <button type="button" class="sp-tab-btn {{ $activeTab === 'tab-enquiries' ? 'active' : '' }}" data-sp-tab="tab-enquiries">
      <i class="fa fa-inbox"></i><span>Enquiries Inbox</span>
      @if($newEnquiriesCount > 0)
        <span class="badge bg-danger text-white rounded-pill">{{ $newEnquiriesCount }}</span>
      @else
        <span class="badge bg-secondary-subtle text-secondary rounded-pill">{{ $enqTotal }}</span>
      @endif
    </button>
  </div>
</div>

{{-- ================================================================
     TAB 1: SECRETARIAT LEADERSHIP & STAFF
     ================================================================ --}}
<div id="tab-staff" class="sp-tab-pane {{ $activeTab === 'tab-staff' ? '' : 'd-none' }}">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-0 text-dark">Secretariat Leadership &amp; Staff</h5>
      <div class="small text-muted">Add, edit, reorder, or upload portraits for Secretariat office holders.</div>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;" data-bs-toggle="modal" data-bs-target="#addStaffModal">
      <i class="fa fa-plus-circle me-1"></i> Add Staff Member
    </button>
  </div>

  <div class="row g-4">
    @foreach($staff as $stf)
      @php
        $stfId = $stf['id'];
        $stfActive = (bool) ($stf['is_active'] ?? true);
        $stfImgUrl = \App\Http\Controllers\Admin\SecretariatPageController::resolveAssetUrl($stf['image'] ?? '', 'images/president-1.svg');
      @endphp
      <div class="col-md-6 col-lg-4">
        <div class="sp-card {{ $stfActive ? '' : 'is-hidden' }}">
          <div class="sp-staff-top">
            <img src="{{ $stfImgUrl }}" alt="{{ $stf['name'] }}">
            <div class="position-absolute top-0 start-0 end-0 p-2 d-flex justify-content-between align-items-start">
              <span class="badge bg-dark text-white px-2 py-1 shadow-sm" style="font-size: 11px;">#{{ $stf['sort_order'] ?? 0 }}</span>
              <form method="POST" action="{{ route('admin.secretariat-page.items.toggle', ['staff', $stfId]) }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm {{ $stfActive ? 'btn-success' : 'btn-secondary' }} rounded-pill px-2 py-0" style="font-size: 11px;">
                  {{ $stfActive ? 'Active' : 'Hidden' }}
                </button>
              </form>
            </div>
          </div>
          <div class="p-3 d-flex flex-column flex-grow-1">
            <h6 class="fw-bold text-dark mb-1">{{ $stf['name'] }}</h6>
            <div class="small fw-semibold text-primary mb-2">{{ $stf['role'] }}</div>
            <p class="small text-muted mb-2 flex-grow-1">{{ \Illuminate\Support\Str::limit($stf['description'] ?? '', 150) }}</p>
            @if(!empty($stf['footer_role']))
              <div class="small text-secondary mb-3"><strong>Role:</strong> {{ $stf['footer_role'] }}</div>
            @endif
            <div class="d-flex justify-content-end gap-2 pt-2 border-top">
              <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#editStaff_{{ $stfId }}">
                <i class="fa fa-pen-to-square me-1"></i> Edit
              </button>
              <form method="POST" action="{{ route('admin.secretariat-page.items.destroy', ['staff', $stfId]) }}" class="m-0" data-confirm="Delete {{ $stf['name'] }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash-can"></i></button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Staff Modal -->
      <div class="modal fade" id="editStaff_{{ $stfId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <form method="POST" action="{{ route('admin.secretariat-page.items.save', 'staff') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            @csrf
            <input type="hidden" name="item_id" value="{{ $stfId }}">
            <div class="modal-header bg-light border-bottom flex-shrink-0">
              <h5 class="modal-title fw-bold"><i class="fa fa-pen-to-square text-primary me-2"></i>Edit Staff — {{ $stf['name'] }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" value="{{ $stf['name'] }}" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Title / Designation <span class="text-danger">*</span></label>
                  <input type="text" name="role" class="form-control" value="{{ $stf['role'] }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Description / Bio</label>
                  <textarea name="description" class="form-control" rows="3">{{ $stf['description'] ?? '' }}</textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Footer Role Summary</label>
                  <input type="text" name="footer_role" class="form-control" value="{{ $stf['footer_role'] ?? '' }}">
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Replace Photo (JPG/PNG/WEBP/SVG)</label>
                  <input type="file" name="photo_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
                </div>
                <div class="col-md-2">
                  <label class="form-label fw-semibold small">Sort Order</label>
                  <input type="number" name="sort_order" class="form-control" value="{{ $stf['sort_order'] ?? 1 }}">
                </div>
                <div class="col-12">
                  <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="stfAct_{{ $stfId }}" @checked($stfActive)>
                    <label class="form-check-label fw-semibold" for="stfAct_{{ $stfId }}">Visible on Secretariat Page</label>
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
     TAB 2: CORE RESPONSIBILITIES
     ================================================================ --}}
<div id="tab-responsibilities" class="sp-tab-pane {{ $activeTab === 'tab-responsibilities' ? '' : 'd-none' }}">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-0 text-dark">Secretariat Core Responsibilities</h5>
      <div class="small text-muted">Cards displayed in the Core Responsibilities grid section.</div>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;" data-bs-toggle="modal" data-bs-target="#addRespModal">
      <i class="fa fa-plus-circle me-1"></i> Add Responsibility
    </button>
  </div>

  <div class="row g-4">
    @foreach($responsibilities as $resp)
      @php
        $rId = $resp['id'];
        $rActive = (bool) ($resp['is_active'] ?? true);
      @endphp
      <div class="col-md-6 col-lg-4">
        <div class="sp-card p-3 {{ $rActive ? '' : 'is-hidden' }}">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge bg-info-subtle text-info">#{{ $resp['sort_order'] ?? 0 }} &bull; {{ ucfirst($resp['icon_type'] ?? 'members') }} ({{ ucfirst($resp['icon_style'] ?? 'blue') }})</span>
            <form method="POST" action="{{ route('admin.secretariat-page.items.toggle', ['responsibilities', $rId]) }}" class="m-0">
              @csrf
              <button type="submit" class="btn btn-sm {{ $rActive ? 'btn-success' : 'btn-secondary' }} rounded-pill px-2 py-0" style="font-size: 11px;">
                {{ $rActive ? 'Active' : 'Hidden' }}
              </button>
            </form>
          </div>
          <h6 class="fw-bold text-dark mb-2">{{ $resp['title'] }}</h6>
          <p class="small text-muted mb-3 flex-grow-1">{{ $resp['description'] }}</p>
          <div class="d-flex justify-content-end gap-2 pt-2 border-top">
            <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#editResp_{{ $rId }}">
              <i class="fa fa-pen-to-square me-1"></i> Edit
            </button>
            <form method="POST" action="{{ route('admin.secretariat-page.items.destroy', ['responsibilities', $rId]) }}" class="m-0" data-confirm="Delete this responsibility card?">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash-can"></i></button>
            </form>
          </div>
        </div>
      </div>

      <!-- Edit Responsibility Modal -->
      <div class="modal fade" id="editResp_{{ $rId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
          <form method="POST" action="{{ route('admin.secretariat-page.items.save', 'responsibilities') }}" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            @csrf
            <input type="hidden" name="item_id" value="{{ $rId }}">
            <div class="modal-header bg-light border-bottom flex-shrink-0">
              <h5 class="modal-title fw-bold">Edit Responsibility</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold small">Title <span class="text-danger">*</span></label>
                  <input type="text" name="title" class="form-control" value="{{ $resp['title'] }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Description <span class="text-danger">*</span></label>
                  <textarea name="description" class="form-control" rows="4" required>{{ $resp['description'] }}</textarea>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Icon</label>
                  <select name="icon_type" class="form-select">
                    <option value="members" @selected(($resp['icon_type'] ?? '') === 'members')>Members</option>
                    <option value="governance" @selected(($resp['icon_type'] ?? '') === 'governance')>Document</option>
                    <option value="comms" @selected(($resp['icon_type'] ?? '') === 'comms')>Megaphone</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Icon Theme</label>
                  <select name="icon_style" class="form-select">
                    <option value="blue" @selected(($resp['icon_style'] ?? '') === 'blue')>Blue</option>
                    <option value="mint" @selected(($resp['icon_style'] ?? '') === 'mint')>Mint</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold small">Sort Order</label>
                  <input type="number" name="sort_order" class="form-control" value="{{ $resp['sort_order'] ?? 1 }}">
                </div>
                <div class="col-12">
                  <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="rAct_{{ $rId }}" @checked($rActive)>
                    <label class="form-check-label fw-semibold" for="rAct_{{ $rId }}">Visible on Secretariat Page</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer bg-light border-top flex-shrink-0">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary fw-semibold px-4">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- ================================================================
     TAB 3: CONTACT CHANNELS
     ================================================================ --}}
<div id="tab-contacts" class="sp-tab-pane {{ $activeTab === 'tab-contacts' ? '' : 'd-none' }}">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-0 text-dark">Official Contact Channels</h5>
      <div class="small text-muted">Email addresses, support desks, or phone/link items shown in the contact section.</div>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3 shadow-sm" style="border-radius: 9px;" data-bs-toggle="modal" data-bs-target="#addContactModal">
      <i class="fa fa-plus-circle me-1"></i> Add Contact Channel
    </button>
  </div>

  <div class="row g-4">
    @foreach($contacts as $cnt)
      @php
        $cId = $cnt['id'];
        $cActive = (bool) ($cnt['is_active'] ?? true);
      @endphp
      <div class="col-md-6">
        <div class="sp-card p-3 {{ $cActive ? '' : 'is-hidden' }}">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge bg-success-subtle text-success">#{{ $cnt['sort_order'] ?? 0 }} &bull; {{ ucfirst($cnt['icon_type'] ?? 'mail') }}</span>
            <form method="POST" action="{{ route('admin.secretariat-page.items.toggle', ['contacts', $cId]) }}" class="m-0">
              @csrf
              <button type="submit" class="btn btn-sm {{ $cActive ? 'btn-success' : 'btn-secondary' }} rounded-pill px-2 py-0" style="font-size: 11px;">
                {{ $cActive ? 'Active' : 'Hidden' }}
              </button>
            </form>
          </div>
          <h6 class="fw-bold text-dark mb-1">{{ $cnt['label'] }}</h6>
          <div class="text-primary fw-semibold mb-1">{{ $cnt['value'] }}</div>
          <code class="small text-muted mb-3">{{ $cnt['url'] ?? '' }}</code>
          <div class="d-flex justify-content-end gap-2 pt-2 border-top mt-auto">
            <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#editContact_{{ $cId }}">
              <i class="fa fa-pen-to-square me-1"></i> Edit
            </button>
            <form method="POST" action="{{ route('admin.secretariat-page.items.destroy', ['contacts', $cId]) }}" class="m-0" data-confirm="Delete this contact channel?">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash-can"></i></button>
            </form>
          </div>
        </div>
      </div>

      <!-- Edit Contact Modal -->
      <div class="modal fade" id="editContact_{{ $cId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
          <form method="POST" action="{{ route('admin.secretariat-page.items.save', 'contacts') }}" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            @csrf
            <input type="hidden" name="item_id" value="{{ $cId }}">
            <div class="modal-header bg-light border-bottom flex-shrink-0">
              <h5 class="modal-title fw-bold">Edit Contact Channel</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold small">Label <span class="text-danger">*</span></label>
                  <input type="text" name="label" class="form-control" value="{{ $cnt['label'] }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Display Value (Email / Text) <span class="text-danger">*</span></label>
                  <input type="text" name="value" class="form-control" value="{{ $cnt['value'] }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Link URL (leave blank to auto-mailto)</label>
                  <input type="text" name="url" class="form-control" value="{{ $cnt['url'] ?? '' }}">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Icon</label>
                  <select name="icon_type" class="form-select">
                    <option value="mail" @selected(($cnt['icon_type'] ?? '') === 'mail')>Envelope / Mail</option>
                    <option value="headset" @selected(($cnt['icon_type'] ?? '') === 'headset')>Support Headset</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Sort Order</label>
                  <input type="number" name="sort_order" class="form-control" value="{{ $cnt['sort_order'] ?? 1 }}">
                </div>
                <div class="col-12">
                  <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cAct_{{ $cId }}" @checked($cActive)>
                    <label class="form-check-label fw-semibold" for="cAct_{{ $cId }}">Visible on Secretariat Page</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer bg-light border-top flex-shrink-0">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary fw-semibold px-4">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- ================================================================
     TAB 4: HERO, HEADQUARTERS & SECTION HEADINGS
     ================================================================ --}}
<div id="tab-settings" class="sp-tab-pane {{ $activeTab === 'tab-settings' ? '' : 'd-none' }}">
  <form method="POST" action="{{ route('admin.secretariat-page.settings.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="sp-section-box mb-4">
      <div class="mb-3 pb-2 border-bottom">
        <h5 class="fw-bold mb-0"><i class="fa fa-image text-primary me-2"></i>Hero Banner &amp; SEO</h5>
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Meta Title</label>
          <input type="text" name="meta_title" class="form-control" value="{{ $settings['meta_title'] }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Breadcrumb Badge</label>
          <input type="text" name="breadcrumb_badge" class="form-control" value="{{ $settings['breadcrumb_badge'] }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Meta Description</label>
          <textarea name="meta_description" class="form-control" rows="2">{{ $settings['meta_description'] }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Hero Title <span class="text-danger">*</span></label>
          <input type="text" name="hero_title" class="form-control" value="{{ $settings['hero_title'] }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Replace Hero Banner Image (Optional)</label>
          <input type="file" name="hero_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
          <div class="form-text">Current: <code>{{ $settings['hero_image'] }}</code></div>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Hero Subtitle <span class="text-danger">*</span></label>
          <textarea name="hero_subtitle" class="form-control" rows="2" required>{{ $settings['hero_subtitle'] }}</textarea>
        </div>
        @foreach([1, 2, 3] as $n)
          <div class="col-md-2">
            <label class="form-label fw-semibold small">Button {{ $n }} Text</label>
            <input type="text" name="btn{{ $n }}_text" class="form-control" value="{{ $settings["btn{$n}_text"] }}">
          </div>
          <div class="col-md-2">
            <label class="form-label fw-semibold small">Button {{ $n }} URL</label>
            <input type="text" name="btn{{ $n }}_url" class="form-control" value="{{ $settings["btn{$n}_url"] }}">
          </div>
        @endforeach
      </div>
    </div>

    <div class="sp-section-box mb-4">
      <div class="mb-3 pb-2 border-bottom">
        <h5 class="fw-bold mb-0"><i class="fa fa-building text-primary me-2"></i>Headquarters &amp; Institutional Host</h5>
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label fw-semibold small">HQ Pill Badge</label>
          <input type="text" name="hq_pill" class="form-control" value="{{ $settings['hq_pill'] }}">
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold small">HQ Heading</label>
          <input type="text" name="hq_heading" class="form-control" value="{{ $settings['hq_heading'] }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Paragraph 1 (supports <code>&lt;strong&gt;</code> bold tags)</label>
          <textarea name="hq_para1" class="form-control" rows="3">{{ $settings['hq_para1'] }}</textarea>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Paragraph 2</label>
          <textarea name="hq_para2" class="form-control" rows="3">{{ $settings['hq_para2'] }}</textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">HQ Caption Title</label>
          <input type="text" name="hq_caption_title" class="form-control" value="{{ $settings['hq_caption_title'] }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">HQ Caption Subtitle</label>
          <input type="text" name="hq_caption_sub" class="form-control" value="{{ $settings['hq_caption_sub'] }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Replace HQ Photo (Optional)</label>
          <input type="file" name="hq_image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
          <div class="form-text">Current: <code>{{ $settings['hq_image'] }}</code></div>
        </div>
      </div>
    </div>

    <div class="sp-section-box mb-4">
      <div class="mb-3 pb-2 border-bottom">
        <h5 class="fw-bold mb-0"><i class="fa fa-heading text-primary me-2"></i>Section Headings &amp; Contact Form</h5>
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Responsibilities Heading</label>
          <input type="text" name="resp_heading" class="form-control" value="{{ $settings['resp_heading'] }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Responsibilities Subtitle</label>
          <input type="text" name="resp_subtitle" class="form-control" value="{{ $settings['resp_subtitle'] }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Staff Section Heading</label>
          <input type="text" name="staff_heading" class="form-control" value="{{ $settings['staff_heading'] }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Staff Section Subtitle</label>
          <input type="text" name="staff_subtitle" class="form-control" value="{{ $settings['staff_subtitle'] }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Contact Pill Badge</label>
          <input type="text" name="contact_pill" class="form-control" value="{{ $settings['contact_pill'] }}">
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold small">Contact Banner Heading</label>
          <input type="text" name="contact_heading" class="form-control" value="{{ $settings['contact_heading'] }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Contact Banner Description</label>
          <textarea name="contact_desc" class="form-control" rows="2">{{ $settings['contact_desc'] }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Contact Form Title</label>
          <input type="text" name="form_title" class="form-control" value="{{ $settings['form_title'] }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Submit Button Label</label>
          <input type="text" name="form_btn_text" class="form-control" value="{{ $settings['form_btn_text'] }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Contact Form Description</label>
          <textarea name="form_desc" class="form-control" rows="2">{{ $settings['form_desc'] }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Success Confirmation Message</label>
          <input type="text" name="form_success_msg" class="form-control" value="{{ $settings['form_success_msg'] }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Notification Recipient Email</label>
          <input type="email" name="notification_email" class="form-control" value="{{ $settings['notification_email'] }}" placeholder="communication@iassw-aiets.org">
        </div>
      </div>
      <div class="mt-4 text-end">
        <button type="submit" class="btn btn-primary fw-semibold px-4 shadow-sm" style="border-radius: 9px;">
          <i class="fa fa-floppy-disk me-1"></i> Save Secretariat Settings
        </button>
      </div>
    </div>
  </form>
</div>

{{-- ================================================================
     TAB 5: ENQUIRIES INBOX
     ================================================================ --}}
<div id="tab-enquiries" class="sp-tab-pane {{ $activeTab === 'tab-enquiries' ? '' : 'd-none' }}">
  <div class="sp-section-box">
    <div class="mb-3 pb-2 border-bottom">
      <h5 class="fw-bold mb-0"><i class="fa fa-inbox text-primary me-2"></i>Enquiries Inbox (Contact Us &amp; Secretariat)</h5>
      <div class="small text-muted">Messages submitted through <code>/contact</code> and <code>/about/secretariat</code> enquiry forms.</div>
    </div>

    @if(count($enquiries) > 0)
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Source</th>
              <th>Sender</th>
              <th>Message</th>
              <th>Status</th>
              <th>Received</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($enquiries as $enq)
              @php
                $badgeCls = match($enq->status) {
                    'new' => 'bg-danger',
                    'read' => 'bg-info text-dark',
                    'replied' => 'bg-success',
                    default => 'bg-secondary',
                };
              @endphp
              <tr>
                <td class="text-muted small">{{ $enq->id }}</td>
                <td>
                  @if(($enq->source ?? 'secretariat') === 'contact')
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Contact Us</span>
                  @else
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Secretariat</span>
                  @endif
                </td>
                <td>
                  <div class="fw-bold text-dark">{{ $enq->name }}</div>
                  <a href="mailto:{{ $enq->email }}" class="small text-primary d-block">{{ $enq->email }}</a>
                  @if(!empty($enq->institution))
                    <div class="small text-muted">{{ $enq->institution }}</div>
                  @endif
                  @if($enq->country)
                    <div class="small text-muted"><i class="fa fa-globe me-1"></i>{{ $enq->country->name }}</div>
                  @endif
                </td>
                <td class="small" style="max-width: 420px; white-space: pre-wrap;">{{ $enq->message }}</td>
                <td><span class="badge {{ $badgeCls }} text-uppercase">{{ $enq->status }}</span></td>
                <td class="small text-muted text-nowrap">{{ $enq->created_at?->format('d/m/y, H:i') }}</td>
                <td class="text-end text-nowrap">
                  <form method="POST" action="{{ route('admin.secretariat-page.enquiries.status', $enq->id) }}" class="d-inline-flex gap-1 align-items-center me-1">
                    @csrf
                    <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                      <option value="new" @selected($enq->status === 'new')>New</option>
                      <option value="read" @selected($enq->status === 'read')>Read</option>
                      <option value="replied" @selected($enq->status === 'replied')>Replied</option>
                    </select>
                  </form>
                  <form method="POST" action="{{ route('admin.secretariat-page.enquiries.destroy', $enq->id) }}" class="d-inline" data-confirm="Delete this enquiry?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash-can"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @if(method_exists($enquiries, 'hasPages') && $enquiries->hasPages())
        <div class="mt-3">{{ $enquiries->appends(['tab' => 'tab-enquiries'])->links() }}</div>
      @endif
    @else
      <div class="text-center py-5 text-muted">
        <i class="fa fa-inbox fa-2x mb-2 opacity-50"></i>
        <div>No Secretariat enquiries received yet.</div>
      </div>
    @endif
  </div>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <form method="POST" action="{{ route('admin.secretariat-page.items.save', 'staff') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      @csrf
      <div class="modal-header bg-light border-bottom flex-shrink-0">
        <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Add Secretariat Staff Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small">Title / Designation <span class="text-danger">*</span></label>
            <input type="text" name="role" class="form-control" required>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold small">Description / Bio</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small">Footer Role Summary</label>
            <input type="text" name="footer_role" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold small">Photo (JPG/PNG/WEBP/SVG)</label>
            <input type="file" name="photo_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
          </div>
          <div class="col-md-2">
            <label class="form-label fw-semibold small">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ count($staff) + 1 }}">
          </div>
          <div class="col-12">
            <div class="form-check form-switch">
              <input type="hidden" name="is_active" value="0">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newStfAct" checked>
              <label class="form-check-label fw-semibold" for="newStfAct">Active Live</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top flex-shrink-0">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-plus me-1"></i> Save Staff Member</button>
      </div>
    </form>
  </div>
</div>

<!-- Add Responsibility Modal -->
<div class="modal fade" id="addRespModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form method="POST" action="{{ route('admin.secretariat-page.items.save', 'responsibilities') }}" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      @csrf
      <div class="modal-header bg-light border-bottom flex-shrink-0">
        <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Add Core Responsibility</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold small">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold small">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold small">Icon</label>
            <select name="icon_type" class="form-select">
              <option value="members">Members</option>
              <option value="governance">Document</option>
              <option value="comms">Megaphone</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold small">Icon Theme</label>
            <select name="icon_style" class="form-select">
              <option value="blue">Blue</option>
              <option value="mint">Mint</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold small">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ count($responsibilities) + 1 }}">
          </div>
          <div class="col-12">
            <div class="form-check form-switch">
              <input type="hidden" name="is_active" value="0">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newRespAct" checked>
              <label class="form-check-label fw-semibold" for="newRespAct">Active Live</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top flex-shrink-0">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-plus me-1"></i> Save Responsibility</button>
      </div>
    </form>
  </div>
</div>

<!-- Add Contact Modal -->
<div class="modal fade" id="addContactModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form method="POST" action="{{ route('admin.secretariat-page.items.save', 'contacts') }}" class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      @csrf
      <div class="modal-header bg-light border-bottom flex-shrink-0">
        <h5 class="modal-title fw-bold"><i class="fa fa-plus-circle text-primary me-2"></i>Add Contact Channel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold small">Label <span class="text-danger">*</span></label>
            <input type="text" name="label" class="form-control" placeholder="e.g. Media Enquiries" required>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold small">Display Value (Email / Text) <span class="text-danger">*</span></label>
            <input type="text" name="value" class="form-control" placeholder="e.g. media@iassw-aiets.org" required>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold small">Link URL (leave blank to auto-mailto)</label>
            <input type="text" name="url" class="form-control" placeholder="mailto:media@iassw-aiets.org">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small">Icon</label>
            <select name="icon_type" class="form-select">
              <option value="mail">Envelope / Mail</option>
              <option value="headset">Support Headset</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ count($contacts) + 1 }}">
          </div>
          <div class="col-12">
            <div class="form-check form-switch">
              <input type="hidden" name="is_active" value="0">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newCntAct" checked>
              <label class="form-check-label fw-semibold" for="newCntAct">Active Live</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top flex-shrink-0">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="fa fa-plus me-1"></i> Save Contact Channel</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const btns = document.querySelectorAll('.sp-tab-btn');
  const panes = document.querySelectorAll('.sp-tab-pane');
  function activate(id) {
    btns.forEach(b => b.classList.toggle('active', b.dataset.spTab === id));
    panes.forEach(p => p.classList.toggle('d-none', p.id !== id));
    try { localStorage.setItem('iassw_sp_active_tab', id); } catch (e) {}
  }
  btns.forEach(b => b.addEventListener('click', () => activate(b.dataset.spTab)));
  const urlTab = new URLSearchParams(window.location.search).get('tab');
  if (urlTab && document.getElementById(urlTab)) {
    activate(urlTab);
  }
});
</script>
@endpush
@endsection
