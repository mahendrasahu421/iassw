@php
  $docMode = $certData['default_mode'] ?? 'both';
  $pageDocTitle = $docMode === 'cert'
      ? 'IASSW Certificate of Membership'
      : ($docMode === 'letter' ? 'IASSW Membership Joining Letter' : 'IASSW Certificate of Membership & Confirmation Letter');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $pageDocTitle }} — {{ $certData['membership_number'] }}</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 24px 16px 48px;
      background: #e5e7eb;
      font-family: Arial, Helvetica, sans-serif;
      color: #111827;
    }
    .toolbar {
      max-width: 800px;
      margin: 0 auto 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .toolbar-group { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 15px;
      border-radius: 7px;
      text-decoration: none;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      border: 1px solid #cbd5e1;
      background: #fff;
      color: #0f172a;
    }
    .btn.active { background: #e0f2fe; border-color: #0284c7; color: #0c4c81; }
    .btn-primary { background: #0c4c81; color: #fff; border-color: #0c4c81; }

    .sheet {
      max-width: 800px;
      min-height: 1060px;
      margin: 0 auto 28px;
      background: #ffffff;
      padding: 46px 56px 42px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .sheet-hidden { display: none !important; }

    /* ================= HEADER (EXACT MATCH TO RASHMI'S 2 SAMPLES) ================= */
    .iassw-doc-header {
      display: flex;
      align-items: center;
      padding-bottom: 16px;
    }
    .iassw-doc-header--letter {
      border-bottom: 1.5px solid #111827;
      margin-bottom: 24px;
    }
    .iassw-logo-box {
      flex: 0 0 210px;
      padding-right: 26px;
      border-right: 2px solid #111827;
      text-align: center;
    }
    .iassw-logo-box img {
      width: 162px;
      max-width: 100%;
      height: auto;
      display: block;
      margin: 0 auto;
    }
    .iassw-multilang {
      flex: 1;
      padding-left: 34px;
      font-size: 13.5px;
      line-height: 1.48;
      color: #111827;
    }
    .iassw-multilang .site-url-top {
      font-size: 24px;
      font-weight: 700;
      color: #000000;
      margin: 0 0 12px;
      line-height: 1.2;
    }

    /* ================= CERTIFICATE BODY (EXACT MATCH TO SAMPLE 1) ================= */
    .cert-main {
      text-align: center;
      padding: 26px 8px 10px;
    }
    .cert-heading {
      font-size: 28px;
      font-weight: 700;
      letter-spacing: 0.4px;
      color: #000000;
      margin: 14px 0 46px;
    }
    .cert-label {
      font-size: 15.5px;
      color: #111827;
      margin: 0 0 26px;
    }
    .cert-member-name {
      font-size: 21px;
      font-weight: 700;
      color: #000000;
      margin: 0 0 12px;
    }
    .cert-inst {
      font-size: 15px;
      color: #334155;
      margin: -4px 0 12px;
    }
    .cert-is-an {
      font-size: 15.5px;
      color: #111827;
      margin: 0 0 18px;
    }
    .cert-category {
      font-size: 22px;
      font-weight: 700;
      letter-spacing: 0.3px;
      color: #000000;
      margin: 0 0 22px;
      text-transform: uppercase;
    }
    .cert-period-line {
      font-size: 16.5px;
      line-height: 1.85;
      color: #111827;
      margin: 0 auto 44px;
      max-width: 620px;
    }

    /* Signature & Membership Number Zone — exact match to Rashmi's Certificate PDF */
    .cert-sig-zone {
      position: relative;
      margin-top: 8px;
      text-align: left;
    }
    .cert-sig-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 36px;
      align-items: end;
    }
    .sig-col {
      display: flex;
      flex-direction: column;
    }
    .sig-meta-line {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      font-weight: 700;
      color: #000000;
      margin-bottom: 4px;
    }
    .sig-img-wrap {
      min-height: 68px;
      display: flex;
      align-items: flex-end;
      padding-bottom: 4px;
    }
    .sig-img-president {
      height: 64px;
      width: auto;
      display: block;
      margin-left: 14px;
    }
    .sig-img-secretary {
      height: 44px;
      width: auto;
      display: block;
      margin-left: 4px;
    }
    .sig-dash-line {
      border-top: 1px dashed #6b7280;
      padding-top: 8px;
    }
    .sig-name {
      font-size: 13px;
      font-weight: 700;
      color: #000000;
    }
    .sig-name--sec {
      padding-left: 44px;
    }
    .sig-role {
      font-size: 13px;
      font-style: italic;
      color: #111827;
      margin-top: 10px;
    }
    .sig-role--sec {
      padding-left: 24px;
    }

    .cert-footer {
      margin-top: 56px;
      padding-top: 12px;
      border-top: 1.5px solid #111827;
      text-align: center;
      font-size: 12.5px;
      line-height: 1.55;
      color: #111827;
    }
    .cert-footer-url {
      margin-top: 12px;
      font-weight: 700;
      font-size: 13.5px;
      color: #000000;
    }

    /* ================= LETTER BODY (EXACT MATCH TO SAMPLE 2) ================= */
    .letter-body {
      font-size: 14.5px;
      line-height: 1.66;
      color: #111827;
      flex: 1;
    }
    .letter-body p { margin: 0 0 14px; }
    .letter-body ul {
      margin: 6px 0 16px;
      padding-left: 28px;
      list-style-type: square;
    }
    .letter-body li { margin-bottom: 6px; line-height: 1.55; }
    .letter-body a { color: #0563c1; text-decoration: underline; }

    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none !important; }
      .sheet {
        box-shadow: none;
        margin: 0;
        max-width: none;
        min-height: 0;
        padding: 28px 40px;
        page-break-after: always;
      }
      .sheet:last-of-type { page-break-after: auto; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <div class="toolbar-group">
      <a href="{{ url()->previous() ?: route('members.portal') }}" class="btn">&larr; Back</a>
      <button type="button" class="btn {{ $docMode === 'both' ? 'active' : '' }}" id="btnBoth" onclick="setDocMode('both')">Certificate + Letter</button>
      <button type="button" class="btn {{ $docMode === 'cert' ? 'active' : '' }}" id="btnCert" onclick="setDocMode('cert')">Certificate Only</button>
      <button type="button" class="btn {{ $docMode === 'letter' ? 'active' : '' }}" id="btnLetter" onclick="setDocMode('letter')">Joining Letter Only</button>
    </div>
    <button type="button" class="btn btn-primary" onclick="window.print()">Print / Save as PDF</button>
  </div>

  {{-- ================= PAGE 1: OFFICIAL CERTIFICATE OF MEMBERSHIP ================= --}}
  <div class="sheet {{ $docMode === 'letter' ? 'sheet-hidden' : '' }}" id="certificateSheet">
    <div>
      <div class="iassw-doc-header">
        <div class="iassw-logo-box">
          <img src="{{ asset('images/signatures/iassw-letterhead-logo.png') }}" alt="IASSW AIETS">
        </div>
        <div class="iassw-multilang">
          <div>International Association of Schools of Social Work</div>
          <div>Association Internationale des &Eacute;coles de Travail Social</div>
          <div>Asociaci&oacute;n Internacional de Escuelas de Trabajo Social</div>
          <div>&#22269;&#38469;&#31038;&#20250;&#24037;&#20316;&#25945;&#32946;&#32852;&#30431;</div>
          <div>&#22269;&#38555;&#12477;&#12540;&#12471;&#12515;&#12523;&#12527;&#12540;&#12463;&#25945;&#32946;&#23398;&#26657;&#36899;&#30431;</div>
        </div>
      </div>

      @php
        $catHeading = $certData['category_heading'] ?? \App\Services\MembershipNumberService::certificateCategoryHeading($certData['plan_name'] ?? '');
        $article = preg_match('/^[AEIOU]/i', $catHeading) ? 'is an' : 'is a';
        $periodDisplay = $certData['period_label']
            ?? (!empty($certData['is_lifetime'])
                ? 'Lifetime (Permanent Standing)'
                : (($certData['starts_at'] ?? '') . ' to ' . ($certData['expires_at'] ?? '')));
      @endphp

      <div class="cert-main">
        @if(!empty($certData['cert_body_html']))
          {!! $certData['cert_body_html'] !!}
        @else
          <h1 class="cert-heading">CERTIFICATE OF MEMBERSHIP</h1>

          <p class="cert-label">This certificate attests that</p>

          <div class="cert-member-name">{{ $certData['member_name'] }}</div>
          @if(!empty($certData['institution_name']) && strcasecmp(trim((string) $certData['institution_name']), trim((string) $certData['member_name'])) !== 0)
            <div class="cert-inst">{{ $certData['institution_name'] }}</div>
          @endif

          <div class="cert-is-an">{{ $article }}</div>
          <div class="cert-category">{{ $catHeading }}</div>

          <div class="cert-period-line">
            of the IASSW for the period<br>
            {{ $periodDisplay }}<br>
            and is entitled to all rights and benefits of the Association for that period.
          </div>
        @endif

        <div class="cert-sig-zone">
          <div class="cert-sig-grid">
            {{-- Left Column: Prof. Antoinette Lombard --}}
            <div class="sig-col">
              <div class="sig-meta-line">
                <span>&nbsp;</span>
                <span>IASSW membership</span>
              </div>
              <div class="sig-img-wrap">
                <img src="{{ asset('images/signatures/sig-president-lombard.png') }}"
                     alt="Prof. Antoinette Lombard Signature"
                     class="sig-img-president">
              </div>
              <div class="sig-dash-line">
                <div class="sig-name">Prof. Antoinette Lombard</div>
                <div class="sig-role">IASSW President</div>
              </div>
            </div>

            {{-- Right Column: Membership Number + Prof. Janestic Twikirize --}}
            <div class="sig-col">
              <div class="sig-meta-line">
                <span>&nbsp;</span>
                <span>number: {{ $certData['membership_number'] }}</span>
              </div>
              <div class="sig-img-wrap">
                <img src="{{ asset('images/signatures/sig-secretary-twikirize.png') }}"
                     alt="Prof. Janestic Twikirize Signature"
                     class="sig-img-secretary">
              </div>
              <div class="sig-dash-line">
                <div class="sig-name sig-name--sec">Prof. Janestic Twikirize</div>
                <div class="sig-role sig-role--sec">IASSW Secretary</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="cert-footer">
      Founded in 1928, the <em>International Association of Schools of Social Work (IASSW)</em> is an international association
      of social work education institutions that promotes excellence in education, research, and scholarship, and
      strengthens international collaboration across regions.
      <div class="cert-footer-url">www.iassw-aiets.org</div>
    </div>
  </div>

  {{-- ================= PAGE 2: OFFICIAL WELCOME & CONFIRMATION LETTER ================= --}}
  <div class="sheet {{ $docMode === 'cert' ? 'sheet-hidden' : '' }}" id="letterSheet">
    <div>
      <div class="iassw-doc-header iassw-doc-header--letter">
        <div class="iassw-logo-box">
          <img src="{{ asset('images/signatures/iassw-letterhead-logo.png') }}" alt="IASSW AIETS">
        </div>
        <div class="iassw-multilang">
          <div class="site-url-top">www.iassw-aiets.org</div>
          <div>International Association of Schools of Social Work</div>
          <div>Association Internationale des &Eacute;coles de Travail Social</div>
          <div>Asociaci&oacute;n Internacional de Escuelas de Trabajo Social</div>
          <div>&#22269;&#38469;&#31038;&#20250;&#24037;&#20316;&#25945;&#32946;&#32852;&#30431;</div>
          <div>&#22269;&#38555;&#12477;&#12540;&#12471;&#12515;&#12523;&#12527;&#12540;&#12463;&#25945;&#32946;&#23398;&#26657;&#36899;&#30431;</div>
        </div>
      </div>

      <div class="letter-body">
        @if(!empty($certData['letter_html']))
          {!! $certData['letter_html'] !!}
        @else
          <p>{{ $certData['issued_on'] }}</p>
          <p><strong>Membership No: {{ $certData['membership_number'] }}</strong></p>
          <p>To,<br>{{ $certData['member_name'] }}</p>
          <p>Dear {{ $certData['member_name'] }},</p>
          <p>Welcome. Thank you for your membership in the International Association of Schools of Social Work. We sincerely hope you will enjoy your association with IASSW.</p>
          <p><strong>This letter confirms your {{ $certData['plan_name'] }} for the period {{ $periodDisplay }}.</strong></p>
          <p style="margin-top:24px;">Yours sincerely,</p>
          <img src="{{ asset('images/signatures/sig-secretary-twikirize.png') }}" alt="Prof Janestic Twikirize" style="height:44px;width:auto;display:block;margin:6px 0 8px;">
          <p style="margin-top:0;"><strong>Prof Janestic Twikirize</strong><br>Secretary &amp; Membership Chair: International Association of Schools of Social Work (IASSW)</p>
        @endif
      </div>
    </div>
  </div>

  <script>
    function setDocMode(mode) {
      const cert = document.getElementById('certificateSheet');
      const letter = document.getElementById('letterSheet');
      document.getElementById('btnBoth').classList.toggle('active', mode === 'both');
      document.getElementById('btnCert').classList.toggle('active', mode === 'cert');
      document.getElementById('btnLetter').classList.toggle('active', mode === 'letter');
      cert.classList.toggle('sheet-hidden', mode === 'letter');
      letter.classList.toggle('sheet-hidden', mode === 'cert');
    }
    @if(($certData['default_mode'] ?? 'both') !== 'both')
      document.addEventListener('DOMContentLoaded', function() {
        setDocMode(@json($certData['default_mode']));
      });
    @endif
  </script>
</body>
</html>
