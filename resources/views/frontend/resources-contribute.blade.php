@extends('layouts.master')
@section('title', 'Contribute a Resource – IASSW AIETS')
@section('meta_description', 'Submit publications, global standards, curriculum materials, research reports, or webinars to the IASSW Resource Hub.')

@section('content')
<style>
  .rc-page, .rc-page * { box-sizing: border-box; }
  .rc-page {
    background: #f4f7fb;
    color: #0f172a;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    padding-bottom: 64px;
  }
  .rc-hero {
    background: linear-gradient(125deg, #071b3b 0%, #0d366b 55%, #0c588d 100%);
    color: #ffffff;
    padding: 56px 0 48px;
    position: relative;
  }
  .rc-hero::after {
    content: "";
    position: absolute;
    inset: auto 0 0 0;
    height: 4px;
    background: linear-gradient(90deg, #0284c7, #f59e0b, #0284c7);
  }
  .rc-wrap {
    max-width: 1180px;
    margin: 0 auto;
    padding: 0 20px;
  }
  .rc-crumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #bae6fd;
    margin-bottom: 14px;
  }
  .rc-crumb a { color: #e0f2fe; text-decoration: none; }
  .rc-crumb a:hover { text-decoration: underline; }
  .rc-pill {
    display: inline-block;
    padding: 5px 13px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.13);
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #e0f2fe;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 12px;
  }
  .rc-hero h1 {
    margin: 0 0 12px;
    font-size: clamp(26px, 3.6vw, 38px);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.18;
  }
  .rc-hero p {
    margin: 0;
    font-size: 15.5px;
    line-height: 1.65;
    color: rgba(241, 245, 249, 0.92);
    max-width: 780px;
  }

  .rc-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.75fr) minmax(280px, 0.95fr);
    gap: 28px;
    align-items: start;
    padding-top: 34px;
  }
  .rc-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 28px 30px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.045);
  }
  .rc-card h2 {
    margin: 0 0 6px;
    font-size: 21px;
    font-weight: 800;
    color: #0b2247;
  }
  .rc-card-sub {
    margin: 0 0 22px;
    font-size: 14px;
    color: #64748b;
    line-height: 1.5;
  }

  .rc-alert {
    padding: 14px 18px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 22px;
    line-height: 1.5;
  }
  .rc-alert--ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
  .rc-alert--err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
  .rc-alert ul {
    list-style: disc outside !important;
    margin: 6px 0 0 20px !important;
    padding: 0 !important;
    font-weight: 500;
  }
  .rc-alert li { list-style-type: disc !important; }

  .rc-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
  }
  .rc-full { grid-column: 1 / -1; }
  .rc-lbl {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 6px;
  }
  .rc-req { color: #dc2626; }
  .rc-inp, .rc-sel, .rc-txt {
    width: 100%;
    padding: 10px 13px;
    font-size: 14px;
    font-family: inherit;
    color: #0f172a;
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    transition: border-color 0.16s ease, box-shadow 0.16s ease;
  }
  .rc-inp:focus, .rc-sel:focus, .rc-txt:focus {
    outline: none;
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
  }
  .rc-help {
    font-size: 12px;
    color: #64748b;
    margin-top: 5px;
  }
  .rc-check-box {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 13.5px;
    color: #334155;
    line-height: 1.5;
    cursor: pointer;
  }
  .rc-check-box input {
    margin-top: 3px;
    width: 16px;
    height: 16px;
    accent-color: #0369a1;
    flex-shrink: 0;
  }
  .rc-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 10px;
    background: #0369a1;
    color: #ffffff;
    font-size: 14.5px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    font-family: inherit;
    transition: background 0.16s ease;
  }
  .rc-submit:hover { background: #075985; }

  .rc-side {
    display: flex;
    flex-direction: column;
    gap: 20px;
    position: sticky;
    top: 24px;
  }
  .rc-side-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
  }
  .rc-side-card h3 {
    margin: 0 0 12px;
    font-size: 16px;
    font-weight: 800;
    color: #0b2247;
    padding-bottom: 10px;
    border-bottom: 1px solid #eef2f6;
  }
  .rc-guide-list {
    list-style: disc outside !important;
    margin: 0 0 0 18px !important;
    padding: 0 !important;
  }
  .rc-guide-list li {
    list-style-type: disc !important;
    font-size: 13.5px;
    color: #475569;
    line-height: 1.55;
    margin-bottom: 9px;
  }
  .rc-guide-list li:last-child { margin-bottom: 0; }

  .rc-link-stack {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .rc-side-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 13px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #0f172a;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .rc-side-link:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #0369a1;
  }

  @media (max-width: 960px) {
    .rc-layout { grid-template-columns: 1fr; }
    .rc-side { position: static; }
  }
  @media (max-width: 640px) {
    .rc-grid { grid-template-columns: 1fr; }
    .rc-card { padding: 20px 18px; }
  }
</style>

<div class="rc-page">
  <section class="site-hero phero rc-hero" style="--img:url('{{ asset('images/iassw-resources/resources-contribute.svg') }}'); background: var(--img) center / cover no-repeat, #0c4c81;">
    <div class="rc-wrap site-hero__frame">
      <span class="rc-pill site-hero__badge">Knowledge Exchange</span>
      <h1>Contribute a Resource</h1>
      <p>
        Share research reports, curriculum guides, policy briefs, global standards, or educational materials with social work educators, researchers, and practitioners worldwide.
      </p>
    </div>
  </section>

  @include('partials.breadcrumb', [
      'items' => [
          ['label' => 'Resources', 'url' => route('resources')],
          ['label' => 'Contribute a Resource'],
      ],
      'badge' => 'Knowledge Exchange',
      'badgeIcon' => '📤',
  ])

  <div class="rc-wrap">
    <div class="rc-layout">
      <section class="rc-card" aria-label="Resource Contribution Form">
        <h2>Submit a Resource for Review</h2>
        <p class="rc-card-sub">All submissions are reviewed by the IASSW Secretariat prior to publication in the Resource Hub.</p>

        @if(session('success'))
          <div class="rc-alert rc-alert--ok">&#10003; {{ session('success') }}</div>
        @endif
        @if($errors->any())
          <div class="rc-alert rc-alert--err">
            <strong>Please review the highlighted fields:</strong>
            <ul>
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('resources.contribute.submit') }}" enctype="multipart/form-data">
          @csrf
          <div class="rc-grid">
            <div>
              <label class="rc-lbl" for="rcName">Your Full Name <span class="rc-req">*</span></label>
              <input type="text" id="rcName" name="contributor_name" class="rc-inp" required value="{{ old('contributor_name', $user->name ?? '') }}" placeholder="e.g. Dr. Jane Smith">
            </div>

            <div>
              <label class="rc-lbl" for="rcEmail">Email Address <span class="rc-req">*</span></label>
              <input type="email" id="rcEmail" name="contributor_email" class="rc-inp" required value="{{ old('contributor_email', $user->email ?? '') }}" placeholder="name@university.edu">
            </div>

            <div>
              <label class="rc-lbl" for="rcOrg">University / School / Organisation</label>
              <input type="text" id="rcOrg" name="organization" class="rc-inp" value="{{ old('organization') }}" placeholder="e.g. School of Social Work">
            </div>

            <div>
              <label class="rc-lbl" for="rcCountry">Country <span class="rc-req">*</span></label>
              <select id="rcCountry" name="country" class="rc-sel" required>
                <option value="">-- Select Country --</option>
                @foreach($countries as $c)
                  <option value="{{ $c->name }}" @selected(old('country') === $c->name)>{{ $c->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="rc-full">
              <label class="rc-lbl" for="rcTitle">Resource Title <span class="rc-req">*</span></label>
              <input type="text" id="rcTitle" name="resource_title" class="rc-inp" required value="{{ old('resource_title') }}" placeholder="Enter the full title of your publication, guide, or resource">
            </div>

            <div class="rc-full">
              <label class="rc-lbl" for="rcType">Resource Category / Type <span class="rc-req">*</span></label>
              <select id="rcType" name="resource_type" class="rc-sel" required>
                @php
                  $types = [
                    'Research Report',
                    'Global Standards & Ethics',
                    'Teaching & Curriculum Material',
                    'Policy Brief / Statement',
                    'Webinar / Video / Podcast',
                    'Regional Document',
                    'Other Resource',
                  ];
                @endphp
                @foreach($types as $t)
                  <option value="{{ $t }}" @selected(old('resource_type') === $t)>{{ $t }}</option>
                @endforeach
              </select>
            </div>

            <div class="rc-full">
              <label class="rc-lbl" for="rcDesc">Description / Abstract <span class="rc-req">*</span></label>
              <textarea id="rcDesc" name="description" rows="4" class="rc-txt" required placeholder="Provide a concise summary of the resource, its relevance to social work education or practice, and target audience...">{{ old('description') }}</textarea>
            </div>

            <div>
              <label class="rc-lbl" for="rcUrl">External URL / DOI Link (Optional)</label>
              <input type="url" id="rcUrl" name="external_url" class="rc-inp" value="{{ old('external_url') }}" placeholder="https://doi.org/...">
              <div class="rc-help">Link to an open-access repository, journal article, or video.</div>
            </div>

            <div>
              <label class="rc-lbl" for="rcFile">Upload Document (Optional)</label>
              <input type="file" id="rcFile" name="resource_file" class="rc-inp" accept=".pdf,.doc,.docx,.ppt,.pptx" style="padding:8px 10px;background:#f8fafc;">
              <div class="rc-help">Allowed: PDF, DOC, DOCX, PPT, PPTX &bull; Max 10 MB.</div>
            </div>

            <div class="rc-full">
              <label class="rc-check-box" for="rcRights">
                <input type="checkbox" id="rcRights" name="rights_confirmed" value="1" required @checked(old('rights_confirmed'))>
                <span>I confirm that I have the right or permission to share this resource and authorise IASSW to review and publish it in the IASSW Resource Hub with appropriate attribution. <span class="rc-req">*</span></span>
              </label>
            </div>

            <div class="rc-full" style="margin-top: 6px;">
              <button type="submit" class="rc-submit">
                <span>Submit Resource for Review</span>
                <span>&rarr;</span>
              </button>
            </div>
          </div>
        </form>
      </section>

      <aside class="rc-side">
        <div class="rc-side-card">
          <h3>Submission Guidelines</h3>
          <ul class="rc-guide-list">
            <li>Resources should be relevant to international social work education, research, policy, or practice.</li>
            <li>Submissions may be in English or other languages (please include an English title and brief summary).</li>
            <li>All uploaded files are reviewed by the IASSW Secretariat before appearing in the public or member Resource Hub.</li>
            <li>For large multimedia files or institutional collections, contact <a href="mailto:hello@iassw-aiets.org" style="color:#0369a1;font-weight:600;">hello@iassw-aiets.org</a>.</li>
          </ul>
        </div>

        <div class="rc-side-card">
          <h3>Explore Resources</h3>
          <div class="rc-link-stack">
            <a href="{{ route('resources.search') }}" class="rc-side-link">
              <span>Resource Hub Search</span>
              <span>&rarr;</span>
            </a>
            <a href="{{ route('resources.browse') }}" class="rc-side-link">
              <span>Curated Collections</span>
              <span>&rarr;</span>
            </a>
            <a href="{{ route('resources') }}" class="rc-side-link">
              <span>Resources Overview</span>
              <span>&rarr;</span>
            </a>
            <a href="{{ route('contact') }}" class="rc-side-link">
              <span>Contact Secretariat</span>
              <span>&rarr;</span>
            </a>
          </div>
        </div>
      </aside>
    </div>
  </div>
</div>
@endsection
