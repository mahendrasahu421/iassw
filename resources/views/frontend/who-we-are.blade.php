@extends('layouts.master')
@section('title', 'Who We Are – IASSW AIETS')
@section('meta_description', 'Founded in 1928, the International Association of Schools of Social Work (IASSW) is a
    global organisation of schools of social work and educators.')

@section('content')
    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'img' => 'Who-We-Are.svg',
        'h1b' => 'Who We Are',
        'p' =>
            'Founded in 1928, the International Association of Schools of Social Work (IASSW) is a global organisation of schools of social work and educators that promotes excellence in social work education, research and scholarship, and fosters collaboration across regions.',
        'btns' => [['Discover Who We Are', '#who'], ['Read Our History', url('/about/history')]],
    ])

    @include('partials.breadcrumb', [
        'items' => [['label' => 'About Us', 'url' => url('/about')], ['label' => 'Who We Are']],
        'badge' => 'Public Profile',
        'badgeIcon' => '🌐',
    ])

    {{-- ================= 2. WHO WE ARE MAIN SECTION (FIGMA DESIGN) ================= --}}
    @include('partials.who-section')

    {{-- ================= 3. OUR FOUNDATION SECTION (VISION & MISSION - FIGMA DESIGN) ================= --}}
    @include('partials.foundation-section')

    {{-- ================= 4. OUR PURPOSE & INTERNATIONAL ROLE (FIGMA DESIGN) ================= --}}
    @include('partials.purpose-section')

    {{-- ================= 5. KEY AREAS OF WORK (WHAT WE DO - FIGMA DESIGN) ================= --}}
    @include('partials.key-areas-section')

    {{-- ================= 6. JOIN OUR GLOBAL NETWORK BANNER (FIGMA DESIGN) ================= --}}
    @include('partials.network-banner')

@endsection
