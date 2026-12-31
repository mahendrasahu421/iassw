@extends('layouts.master')
@section('title', 'Member Portal Login – IASSW AIETS')
@section('meta_description', 'Sign in to the IASSW Member Portal to access accredited curricula, global directories, voting ballots, and member-exclusive publications.')

@push('styles')
<style>
  .member-login-page {
    background: linear-gradient(180deg, #f8fafc 0%, #edf2f7 100%);
    min-height: calc(100vh - 350px);
    padding: 48px 0 80px;
  }
  .member-login-container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 0 20px;
  }
  .member-login-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748b;
    margin-bottom: 24px;
  }
  .member-login-breadcrumb a {
    color: #0284c7;
    text-decoration: none;
  }
  .member-login-breadcrumb a:hover {
    text-decoration: underline;
  }
  .member-login-grid {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    gap: 40px;
    align-items: stretch;
  }
  @media (max-width: 991px) {
    .member-login-grid {
      grid-template-columns: 1fr;
      gap: 32px;
    }
  }

  /* Left Panel: Information & Benefits */
  .member-benefits-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 36px 32px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .member-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(2, 132, 199, 0.1);
    color: #0284c7;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 16px;
    width: fit-content;
  }
  .member-benefits-title {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.3;
    margin: 0 0 12px 0;
  }
  .member-benefits-desc {
    font-size: 15px;
    color: #475569;
    line-height: 1.6;
    margin-bottom: 28px;
  }
  .member-perks-list {
    display: grid;
    gap: 16px;
    margin-bottom: 32px;
  }
  .member-perk-item {
    display: flex;
    gap: 14px;
    align-items: flex-start;
  }
  .member-perk-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 15px;
  }
  .member-perk-text h4 {
    margin: 0 0 2px 0;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
  }
  .member-perk-text p {
    margin: 0;
    font-size: 13px;
    color: #64748b;
    line-height: 1.4;
  }
  .member-help-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
    font-size: 13px;
    color: #475569;
    line-height: 1.5;
  }
  .member-help-box a {
    color: #0284c7;
    font-weight: 600;
    text-decoration: none;
  }
  .member-help-box a:hover {
    text-decoration: underline;
  }

  /* Right Panel: Login Form */
  .member-form-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #cbd5e1;
    padding: 36px 32px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    position: relative;
    overflow: hidden;
  }
  .member-form-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #d97706 0%, #f59e0b 50%, #0284c7 100%);
  }
  .member-form-head {
    margin-bottom: 24px;
  }
  .member-form-title {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 6px 0;
  }
  .member-form-subtitle {
    font-size: 14px;
    color: #64748b;
    margin: 0;
  }
  .member-form-group {
    margin-bottom: 18px;
  }
  .member-form-label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 6px;
  }
  .member-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
  }
  .member-input-icon {
    position: absolute;
    left: 14px;
    color: #94a3b8;
    pointer-events: none;
    display: flex;
    align-items: center;
  }
  .member-input-field {
    width: 100%;
    padding: 12px 14px 12px 42px;
    font-size: 14px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    background: #ffffff;
    color: #0f172a;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
    box-sizing: border-box;
  }
  .member-input-field:focus {
    outline: none;
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
  }
  .member-form-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    font-size: 13px;
  }
  .member-checkbox-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #475569;
    cursor: pointer;
    user-select: none;
  }
  .member-forgot-link {
    color: #0284c7;
    text-decoration: none;
    font-weight: 600;
  }
  .member-forgot-link:hover {
    text-decoration: underline;
  }
  .btn-member-submit {
    width: 100%;
    padding: 14px 20px;
    background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    box-shadow: 0 4px 14px rgba(217, 119, 6, 0.35);
  }
  .btn-member-submit:hover {
    background: linear-gradient(135deg, #b45309 0%, #92400e 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(217, 119, 6, 0.45);
  }
  .btn-member-submit:active {
    transform: translateY(0);
  }
  .member-join-prompt {
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
    text-align: center;
    font-size: 13.5px;
    color: #64748b;
  }
  .member-join-prompt a {
    color: #0284c7;
    font-weight: 700;
    text-decoration: none;
    margin-left: 4px;
  }
  .member-join-prompt a:hover {
    text-decoration: underline;
  }
  .member-portal-alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13.5px;
    line-height: 1.5;
  }
  .member-portal-alert--info {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #1e40af;
  }
  .member-portal-alert--success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
  }
  .member-portal-alert--error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
  }
</style>
@endpush

@section('content')
@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Members', 'url' => url('/members')],
        ['label' => 'Member Portal Login'],
    ],
    'badge' => 'Secure Member Access',
    'badgeIcon' => '🔐',
])
<div class="member-login-page">
  <div class="member-login-container">
    <div class="member-login-grid">
      
      <!-- Left: Member Information & Benefits -->
      <div class="member-benefits-card">
        <div>
          <div class="member-badge-pill">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
            IASSW Member Portal
          </div>
          
          <h1 class="member-benefits-title">Global Social Work Educators Network</h1>
          <p class="member-benefits-desc">
            Sign in to access members-only curricular frameworks, voting rights for executive elections, UN representation archives, and peer research collaboration.
          </p>

          <div class="member-perks-list">
            <div class="member-perk-item">
              <div class="member-perk-icon">🎓</div>
              <div class="member-perk-text">
                <h4>Vetted Curricular Standards & Competencies</h4>
                <p>Download benchmark curricula and accreditation guidelines used worldwide.</p>
              </div>
            </div>

            <div class="member-perk-item">
              <div class="member-perk-icon">🗳️</div>
              <div class="member-perk-text">
                <h4>General Assembly Voting & Board Elections</h4>
                <p>Participate in quadrennial leadership ballots and organisational resolutions.</p>
              </div>
            </div>

            <div class="member-perk-item">
              <div class="member-perk-icon">🏛️</div>
              <div class="member-perk-text">
                <h4>UN Consultative Reports & Briefings</h4>
                <p>Access exclusive ECOSOC New York and Geneva policy colloquia documents.</p>
              </div>
            </div>

            <div class="member-perk-item">
              <div class="member-perk-icon">📚</div>
              <div class="member-perk-text">
                <h4>International Social Work Journal & Grants</h4>
                <p>Apply for international small project grants and research scholarships.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="member-help-box">
          <strong>Need assistance with your membership?</strong><br>
          For membership certificate verification, dues renewal, or institutional enquiries, reach out to our Secretariat at 
          <a href="mailto:secretariat@iassw-aiets.org">secretariat@iassw-aiets.org</a>.
        </div>
      </div>

      <!-- Right: Member Login Card -->
      <div class="member-form-card">
        <div class="member-form-head">
          <h2 class="member-form-title">Member Sign In</h2>
          <p class="member-form-subtitle">Enter your registered email address to access your member portal.</p>
        </div>

        @if(session('info'))
          <div class="member-portal-alert member-portal-alert--info">
            <strong>Notice:</strong> {{ session('info') }}
          </div>
        @endif

        @if(session('success'))
          <div class="member-portal-alert member-portal-alert--success">
            {{ session('success') }}
          </div>
        @endif

        @if(session('error') || $errors->any())
          <div class="member-portal-alert member-portal-alert--error">
            {{ session('error') ?? $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('member.login.submit') }}">
          @csrf
          @if(request('redirect'))
            <input type="hidden" name="redirect" value="{{ request('redirect') }}">
          @endif

          <div class="member-form-group">
            <label class="member-form-label" for="memberEmail">Registered Member Email</label>
            <div class="member-input-wrap">
              <span class="member-input-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                  <polyline points="22,6 12,13 2,6"/>
                </svg>
              </span>
              <input type="email" 
                     id="memberEmail" 
                     name="email" 
                     value="{{ old('email') }}" 
                     class="member-input-field" 
                     placeholder="e.g. professor@university.edu" 
                     required 
                     autofocus>
            </div>
          </div>

          <div class="member-form-group">
            <label class="member-form-label" for="memberPassword">Password</label>
            <div class="member-input-wrap">
              <span class="member-input-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" radius="2"/>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
              </span>
              <input type="password" 
                     id="memberPassword" 
                     name="password" 
                     class="member-input-field" 
                     placeholder="Enter your password" 
                     required>
            </div>
          </div>

          <div class="member-form-row">
            <label class="member-checkbox-label">
              <input type="checkbox" name="remember" value="1" checked>
              <span>Keep me signed in</span>
            </label>
            <a href="mailto:secretariat@iassw-aiets.org?subject=IASSW%20Member%20Password%20Assistance" class="member-forgot-link">Forgot password?</a>
          </div>

          <button type="submit" class="btn-member-submit">
            Sign In to Member Portal &rarr;
          </button>
        </form>

        <div class="member-join-prompt">
          Don't have an active membership?
          <a href="{{ url('/members#join') }}">Join IASSW Today &rarr;</a>
        </div>

        <div class="member-admin-prompt" style="margin-top: 14px; text-align: center; font-size: 13px; color: #64748b;">
          Are you a website administrator?
          <a href="{{ route('admin.login') }}" style="color: #0284c7; font-weight: 600; text-decoration: none;">Go to Staff / Admin Login &rarr;</a>
        </div>

      </div>

    </div>
  </div>
</div>
@endsection
