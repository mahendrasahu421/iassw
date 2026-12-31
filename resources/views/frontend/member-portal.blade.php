@extends('layouts.master')
@section('title', 'IASSW Member Portal & Exclusive Directory')

@section('content')
@php
    $user = auth()->user();
@endphp

@include('partials.hero', [
    'img' => 'hero-members.svg',
    'h1b' => 'Member Portal',
    'p' => 'Exclusive member resources, international networking directory, election voting ballots, and research grants documentation for verified IASSW members.',
    'btns' => [['Browse Member Directory', '#directory'], ['Exclusive Resources', '#resources']],
])

@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Members', 'url' => url('/members')],
        ['label' => 'Member Portal'],
    ],
    'badge' => 'Member Portal',
    'badgeIcon' => '👤',
])

<div class="wrap" style="margin-top: 30px; margin-bottom: 60px;">
  <!-- Welcome Bar -->
  <div class="card p-4 border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-3">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3" style="width: 58px; height: 58px;">
          {{ strtoupper(substr($user->name ?? 'M', 0, 1)) }}
        </div>
        <div>
          <div class="d-flex align-items-center gap-2">
            <h4 class="fw-bold mb-0 text-dark">{{ $user->name ?? 'Member' }}</h4>
            <span class="badge bg-success-subtle text-success border border-success px-2 py-1 small">ACTIVE IASSW MEMBER</span>
          </div>
          <div class="small text-muted mt-1">
            <span><i class="fa fa-envelope me-1"></i>{{ $user->email ?? '' }}</span> •
            <span><i class="fa fa-shield-halved me-1 text-primary"></i>Role: {{ ucfirst($user->role ?? 'Member') }}</span>
          </div>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/resources?access=members') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold shadow-sm">
          <i class="fa fa-lock-open me-1"></i>Access Member Documents
        </a>
      </div>
    </div>
  </div>

  <div class="row g-4" id="resources">
    <!-- Exclusive Member Benefits Grid -->
    <div class="col-md-4">
      <div class="card h-100 p-4 border shadow-sm rounded-4 bg-white">
        <div class="text-primary fs-2 mb-2"><i class="fa fa-book-bookmark"></i></div>
        <h5 class="fw-bold text-dark">International Social Work Journal</h5>
        <p class="small text-muted mb-3">Full electronic access to accredited journal archives, regional bulletins, and curriculum benchmark standards.</p>
        <a href="{{ url('/resources?category=academic') }}" class="btn btn-outline-primary btn-sm mt-auto">Browse Journals →</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 p-4 border shadow-sm rounded-4 bg-white">
        <div class="text-success fs-2 mb-2"><i class="fa fa-hand-holding-dollar"></i></div>
        <h5 class="fw-bold text-dark">Grants &amp; Project Funding</h5>
        <p class="small text-muted mb-3">Submit proposals for IASSW Small Project Grants (up to $10,000 USD) and Katherine Kendall Award nominations.</p>
        <a href="{{ url('/research-projects') }}" class="btn btn-outline-success btn-sm mt-auto">Explore Grants →</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 p-4 border shadow-sm rounded-4 bg-white">
        <div class="text-warning fs-2 mb-2"><i class="fa fa-check-to-slot"></i></div>
        <h5 class="fw-bold text-dark">Governance &amp; Voting Ballots</h5>
        <p class="small text-muted mb-3">Review general assembly minutes, proposed constitutional amendments, and international board election candidates.</p>
        <a href="{{ url('/about/governance') }}" class="btn btn-outline-warning btn-sm text-dark mt-auto">Governance Portal →</a>
      </div>
    </div>
  </div>
</div>
@endsection
