@extends('backend.layouts.master')
@section('title', $template->exists ? 'Edit Email Template' : 'Create New Email Template')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.email-templates.index') }}" class="text-decoration-none text-muted">Email Templates</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">{{ $template->exists ? 'Edit Template' : 'New Template' }}</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold">
      <i class="fas fa-envelope-open-text text-primary me-2"></i>
      {{ $template->exists ? 'Edit Email Template: ' . $template->name : 'Create New Dynamic Email Template' }}
    </h3>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    @if($template->exists)
      @if($template->isInvoiceLayout())
        <a href="{{ route('admin.email-templates.preview-pdf', $template->id) }}" target="_blank" class="btn btn-outline-danger fw-semibold">
          <i class="fas fa-file-pdf me-1"></i> Preview Attached Invoice PDF
        </a>
      @endif
      <a href="{{ route('admin.email-templates.preview', $template->id) }}" target="_blank" class="btn btn-outline-info">
        <i class="fas fa-eye me-1"></i> Live Preview
      </a>
    @endif
    <a href="{{ route('admin.email-templates.index') }}" class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left me-1"></i> Back to Templates
    </a>
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
    <i class="fas fa-check-circle me-2"></i>{{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
@if($errors->any())
  <div class="alert alert-danger border-0 shadow-sm">
    <ul class="mb-0 ps-3">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form method="POST" id="emailTemplateForm" action="{{ $template->exists ? route('admin.email-templates.update', $template->id) : route('admin.email-templates.store') }}">
          @csrf
          @if($template->exists)
            @method('PUT')
          @endif

          <div class="row g-3 mb-3">
            <div class="col-md-7">
              <label class="form-label fw-semibold">Template Name <span class="text-danger">*</span></label>
              <input type="text" name="name" id="tplName" class="form-control" required
                     value="{{ old('name', $template->name) }}"
                     placeholder="e.g. School Membership Welcome Letter">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">Trigger Slug <span class="text-muted small">(unique key)</span></label>
              <input type="text" name="slug" id="tplSlug" class="form-control font-monospace"
                     value="{{ old('slug', $template->slug) }}"
                     {{ $template->is_system ? 'readonly' : '' }}
                     placeholder="auto_generated_from_name">
              @if($template->is_system)
                <div class="form-text">System trigger key is locked so automated mailers stay linked.</div>
              @endif
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-5">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-semibold mb-0">Email Category <span class="text-danger">*</span></label>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" data-bs-toggle="modal" data-bs-target="#quickAddCategoryModal">
                  <i class="fas fa-plus-circle me-1"></i>Add Category
                </button>
              </div>
              <select name="email_category_id" id="tplCategory" class="form-select" required>
                <option value="">— Select Category —</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}"
                          data-slug="{{ $cat->slug }}"
                          {{ (string) old('email_category_id', $template->email_category_id) === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">Membership Plan <span class="text-muted small">(Optional Plan-Specific Override)</span></label>
              <select name="membership_plan_id" class="form-select">
                <option value="">— All Membership Plans (Global Default) —</option>
                @foreach($plans as $plan)
                  <option value="{{ $plan->id }}" {{ (string) old('membership_plan_id', $template->membership_plan_id) === (string) $plan->id ? 'selected' : '' }}>
                    {{ $plan->name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="tplActive"
                       {{ old('is_active', $template->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="tplActive">Active</label>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Short Internal Description</label>
            <input type="text" name="description" class="form-control"
                   value="{{ old('description', $template->description) }}"
                   placeholder="When is this email / letter triggered?">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Email Subject Line <span class="text-danger">*</span></label>
            <input type="text" name="subject" id="tplSubject" class="form-control" required
                   value="{{ old('subject', $template->subject) }}"
                   placeholder="e.g. Welcome to IASSW — @{{plan_name}} Confirmation (@{{membership_number}})">
          </div>

          <div class="mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-1 gap-2">
              <label class="form-label fw-semibold mb-0">Email / Confirmation Letter / Certificate Content <span class="text-danger">*</span></label>
              <span class="small text-muted"><i class="fas fa-magic text-primary me-1"></i>Visual editor — click any merge tag on the right to insert at cursor</span>
            </div>
            <textarea name="body_html" id="tplBodyHtml" rows="16" class="form-control" style="font-size:14px; line-height:1.6;">{{ old('body_html', $template->body_html) }}</textarea>
            <div id="tplBodyError" class="text-danger small mt-1 d-none">Please enter the email / letter content before saving.</div>
          </div>

          <div class="d-flex justify-content-between align-items-center pt-2">
            <button type="button" class="btn btn-outline-info" onclick="openInlinePreview()">
              <i class="fas fa-desktop me-1"></i> Instant Preview
            </button>
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
              <i class="fas fa-save me-1"></i> {{ $template->exists ? 'Save Changes' : 'Create Email Template' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Right Sidebar: Clickable Dynamic Merge Tags + Test Email --}}
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white fw-bold border-bottom">
        <i class="fas fa-tags text-primary me-1"></i> Dynamic Merge Tags (Shortcodes)
      </div>
      <div class="card-body p-3" style="max-height: 460px; overflow-y: auto;">
        <p class="small text-muted mb-2">Click any tag below to insert it into the Subject line or Visual Editor:</p>
        <div class="d-flex flex-column gap-2">
          @foreach($variables as $varKey => $varDesc)
            @php $tagToken = '{' . '{' . $varKey . '}' . '}'; @endphp
            <button type="button"
                    class="btn btn-light btn-sm text-start border d-flex flex-column align-items-start py-2 px-2"
                    onclick="insertMergeTag('{{ $tagToken }}')">
              <code class="text-primary fw-bold">{{ $tagToken }}</code>
              <span class="text-muted" style="font-size: 11.5px;">{{ $varDesc }}</span>
            </button>
          @endforeach
        </div>
      </div>
    </div>

    @if($template->exists)
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold border-bottom">
          <i class="fas fa-paper-plane text-success me-1"></i> Send Test Email
        </div>
        <div class="card-body p-3">
          @if($template->isInvoiceLayout())
            <div class="alert alert-success py-2 px-2 small mb-2 d-flex align-items-center gap-2">
              <i class="fas fa-paperclip"></i>
              <span><strong>Auto-Attachment Active:</strong> Official 2-page Invoice PDF is automatically attached when this email is sent.</span>
            </div>
          @endif
          <p class="small text-muted mb-2">Send a live sample email to verify inbox rendering{{ $template->isInvoiceLayout() ? ' & PDF attachment' : '' }}:</p>
          <form method="POST" action="{{ route('admin.email-templates.send-test', $template->id) }}">
            @csrf
            <div class="input-group input-group-sm">
              <input type="email" name="test_email" class="form-control" required
                     value="{{ auth()->user()->email ?? '' }}" placeholder="recipient@example.com">
              <button type="submit" class="btn btn-success fw-semibold">Send Test</button>
            </div>
          </form>
        </div>
      </div>
    @endif
  </div>
</div>

{{-- Quick Add Email Category Modal (saves via AJAX & binds by DB ID immediately) --}}
<div class="modal fade" id="quickAddCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="fas fa-folder-plus text-primary me-2"></i>Add New Email Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="quickCatErr" class="alert alert-danger py-2 small d-none"></div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
          <input type="text" id="quickCatName" class="form-control" placeholder="e.g. Conference Invitations">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Description <span class="text-muted small">(optional)</span></label>
          <input type="text" id="quickCatDesc" class="form-control" placeholder="Short description">
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Badge Colour</label>
          <input type="color" id="quickCatColor" value="#0c4c81" class="form-control form-control-color">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary fw-semibold" id="quickCatSaveBtn" onclick="saveQuickCategory()">Save &amp; Select</button>
      </div>
    </div>
  </div>
</div>

{{-- Instant Preview Modal --}}
<div class="modal fade" id="instantPreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="fas fa-eye text-info me-2"></i>Live Template Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="background:#e5e7eb; padding:24px;">
        <div class="mb-2 small text-muted"><strong>Subject:</strong> <span id="prevSubject" class="text-dark fw-semibold"></span></div>
        <div class="bg-white border shadow-sm mx-auto" id="prevCardWrap" style="max-width:760px; padding:36px 46px; font-family:Arial,Helvetica,sans-serif; color:#111827;">
          <div id="prevInvoiceHeader" style="display:none; text-align:center; margin-bottom:18px;">
            <img src="{{ asset('images/signatures/iassw-letterhead-logo.png') }}" alt="IASSW AIETS" style="width:170px; height:auto; display:block; margin:0 auto 16px auto;">
            <div style="background:#4bb7e5; padding:14px; text-align:center; color:#ffffff; font-weight:700; font-size:17px;">Invoice</div>
          </div>
          <div id="prevHeaderWrap" style="display:flex; align-items:center; padding-bottom:14px; border-bottom:1.5px solid #111827; margin-bottom:22px;">
            <div style="flex:0 0 185px; padding-right:20px; border-right:2px solid #111827; text-align:center;">
              <img src="{{ asset('images/signatures/iassw-letterhead-logo.png') }}" alt="IASSW AIETS" style="width:148px; height:auto; display:block; margin:0 auto;">
            </div>
            <div style="flex:1; padding-left:24px;">
              <div id="prevHeaderUrl" style="font-size:21px; font-weight:700; color:#000; margin-bottom:8px;">www.iassw-aiets.org</div>
              <div style="font-size:12.5px; line-height:1.42; color:#111827;">
                International Association of Schools of Social Work<br>
                Association Internationale des &Eacute;coles de Travail Social<br>
                Asociaci&oacute;n Internacional de Escuelas de Trabajo Social<br>
                &#22269;&#38469;&#31038;&#20250;&#24037;&#20316;&#25945;&#32946;&#32852;&#30431;<br>
                &#22269;&#38555;&#12477;&#12540;&#12471;&#12515;&#12523;&#12527;&#12540;&#12463;&#25945;&#32946;&#23398;&#26657;&#36899;&#30431;
              </div>
            </div>
          </div>
          <div id="prevBody" style="font-size:14.5px; line-height:1.68; color:#111827;"></div>
          <div id="prevCertFooter" style="display:none; margin-top:26px;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:30px; align-items:end; text-align:left;">
              <div>
                <div style="text-align:right; font-size:12.5px; font-weight:700;">IASSW membership</div>
                <img src="{{ asset('images/signatures/sig-president-lombard.png') }}" alt="Prof. Antoinette Lombard" style="height:56px; width:auto; display:block; margin:4px 0 4px 12px;">
                <div style="border-top:1px dashed #6b7280; padding-top:6px;">
                  <div style="font-size:12.5px; font-weight:700;">Prof. Antoinette Lombard</div>
                  <div style="font-size:12px; font-style:italic; margin-top:6px;">IASSW President</div>
                </div>
              </div>
              <div>
                <div style="text-align:right; font-size:12.5px; font-weight:700;">number: <span id="prevCertNumber">038-5-5-USA</span></div>
                <img src="{{ asset('images/signatures/sig-secretary-twikirize.png') }}" alt="Prof. Janestic Twikirize" style="height:40px; width:auto; display:block; margin:12px 0 4px 4px;">
                <div style="border-top:1px dashed #6b7280; padding-top:6px; padding-left:28px;">
                  <div style="font-size:12.5px; font-weight:700;">Prof. Janestic Twikirize</div>
                  <div style="font-size:12px; font-style:italic; margin-top:6px;">IASSW Secretary</div>
                </div>
              </div>
            </div>
            <div style="margin-top:36px; padding-top:10px; border-top:1.5px solid #111827; text-align:center; font-size:12px; line-height:1.5;">
              Founded in 1928, the <em>International Association of Schools of Social Work (IASSW)</em> is an international association of social work education institutions that promotes excellence in education, research, and scholarship, and strengthens international collaboration across regions.
              <div style="margin-top:8px; font-weight:700; font-size:13px;">www.iassw-aiets.org</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  let activeInsertTarget = 'body';
  let emailBodyEditor = null;

  document.addEventListener('DOMContentLoaded', function () {
    const subjEl = document.getElementById('tplSubject');
    const bodyEl = document.getElementById('tplBodyHtml');
    const formEl = document.getElementById('emailTemplateForm');

    if (subjEl) {
      subjEl.addEventListener('focus', () => { activeInsertTarget = 'subject'; });
    }
    if (bodyEl) {
      bodyEl.addEventListener('focus', () => { activeInsertTarget = 'body'; });
    }

    if (typeof CKEDITOR !== 'undefined' && bodyEl && !CKEDITOR.instances['tplBodyHtml']) {
      emailBodyEditor = CKEDITOR.replace('tplBodyHtml', {
        versionCheck: false,
        allowedContent: true,
        extraAllowedContent: '*(*);*{*}',
        height: 430,
        filebrowserUploadUrl: "{{ route('admin.news.editor-upload', ['_token' => csrf_token()]) }}",
        filebrowserImageUploadUrl: "{{ route('admin.news.editor-upload', ['_token' => csrf_token()]) }}",
        filebrowserUploadMethod: 'form',
        toolbarGroups: [
          { name: 'clipboard',   groups: [ 'clipboard', 'undo' ] },
          { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
          { name: 'paragraph',   groups: [ 'list', 'indent', 'align' ] },
          { name: 'styles' },
          { name: 'colors' },
          { name: 'links' },
          { name: 'insert' },
          { name: 'tools' },
          { name: 'document',    groups: [ 'mode' ] }
        ],
        removeButtons: 'Save,NewPage,ExportPdf,Preview,Print,Templates,Flash,Smiley,Iframe,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,CreateDiv,Language,BidiLtr,BidiRtl,PageBreak,About'
      });

      emailBodyEditor.on('focus', function () {
        activeInsertTarget = 'body';
        document.getElementById('tplBodyError')?.classList.add('d-none');
      });
    }

    if (formEl) {
      formEl.addEventListener('submit', function (e) {
        if (emailBodyEditor) {
          emailBodyEditor.updateElement();
        }
        const val = getBodyHtml().replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
        if (!val) {
          e.preventDefault();
          const err = document.getElementById('tplBodyError');
          if (err) err.classList.remove('d-none');
          if (emailBodyEditor) {
            emailBodyEditor.focus();
          } else if (bodyEl) {
            bodyEl.focus();
          }
        }
      });
    }
  });

  function getBodyHtml() {
    if (emailBodyEditor) {
      return emailBodyEditor.getData() || '';
    }
    const bodyEl = document.getElementById('tplBodyHtml');
    return bodyEl ? (bodyEl.value || '') : '';
  }

  function insertMergeTag(tag) {
    if (activeInsertTarget === 'subject') {
      const el = document.getElementById('tplSubject');
      if (!el) return;
      const start = el.selectionStart ?? el.value.length;
      const end = el.selectionEnd ?? el.value.length;
      el.value = el.value.substring(0, start) + tag + el.value.substring(end);
      el.focus();
      el.setSelectionRange(start + tag.length, start + tag.length);
      return;
    }

    if (emailBodyEditor) {
      emailBodyEditor.focus();
      emailBodyEditor.insertText(tag);
      return;
    }

    const bodyEl = document.getElementById('tplBodyHtml');
    if (!bodyEl) return;
    const start = bodyEl.selectionStart ?? bodyEl.value.length;
    const end = bodyEl.selectionEnd ?? bodyEl.value.length;
    bodyEl.value = bodyEl.value.substring(0, start) + tag + bodyEl.value.substring(end);
    bodyEl.focus();
    bodyEl.setSelectionRange(start + tag.length, start + tag.length);
  }

  const sampleVars = @json(\App\Models\EmailTemplate::sampleVariables());
  function openInlinePreview() {
    let subj = document.getElementById('tplSubject').value || '';
    let body = getBodyHtml();
    Object.keys(sampleVars).forEach(k => {
      const rx = new RegExp('\\{\\{\\s*' + k + '\\s*\\}\\}', 'g');
      subj = subj.replace(rx, sampleVars[k]);
      body = body.replace(rx, sampleVars[k]);
    });
    const catEl = document.getElementById('tplCategory');
    const selectedOpt = catEl && catEl.options[catEl.selectedIndex];
    const isCert = selectedOpt && selectedOpt.dataset.slug === 'certificate';
    const slugVal = (document.getElementById('tplSlug')?.value || '').toLowerCase();
    const isInvoice = slugVal.includes('invoice');
    document.getElementById('prevInvoiceHeader').style.display = isInvoice ? 'block' : 'none';
    document.getElementById('prevHeaderWrap').style.display = isInvoice ? 'none' : 'flex';
    document.getElementById('prevCardWrap').style.background = isInvoice ? '#fbfbfb' : '#ffffff';
    document.getElementById('prevHeaderUrl').style.display = isCert ? 'none' : 'block';
    document.getElementById('prevHeaderWrap').style.borderBottom = isCert ? 'none' : '1.5px solid #111827';
    document.getElementById('prevCertFooter').style.display = isCert ? 'block' : 'none';
    document.getElementById('prevCertNumber').textContent = sampleVars.membership_number || '038-5-5-USA';
    document.getElementById('prevSubject').textContent = subj;
    document.getElementById('prevBody').innerHTML = body;
    new bootstrap.Modal(document.getElementById('instantPreviewModal')).show();
  }

  async function saveQuickCategory() {
    const nameEl = document.getElementById('quickCatName');
    const descEl = document.getElementById('quickCatDesc');
    const colorEl = document.getElementById('quickCatColor');
    const errEl = document.getElementById('quickCatErr');
    const btn = document.getElementById('quickCatSaveBtn');

    errEl.classList.add('d-none');
    if (!nameEl.value.trim()) {
      errEl.textContent = 'Please enter a category name.';
      errEl.classList.remove('d-none');
      return;
    }

    btn.disabled = true;
    try {
      const res = await fetch('{{ route('admin.email-categories.store') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({
          name: nameEl.value.trim(),
          description: descEl.value.trim(),
          badge_color: colorEl.value || '#0c4c81',
          is_active: 1,
        }),
      });
      const json = await res.json();
      if (!res.ok || !json.ok) {
        errEl.textContent = (json.message || 'Could not create category.');
        errEl.classList.remove('d-none');
        return;
      }
      const sel = document.getElementById('tplCategory');
      const opt = document.createElement('option');
      opt.value = json.category.id;
      opt.dataset.slug = json.category.slug;
      opt.textContent = json.category.name;
      opt.selected = true;
      sel.appendChild(opt);

      nameEl.value = '';
      descEl.value = '';
      bootstrap.Modal.getInstance(document.getElementById('quickAddCategoryModal')).hide();
    } catch (e) {
      errEl.textContent = 'Network error while saving category.';
      errEl.classList.remove('d-none');
    } finally {
      btn.disabled = false;
    }
  }
</script>
@endpush
@endsection
