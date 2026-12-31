@extends('layouts.master')
@section('title', ($project['title'] ?? $section['name']) . ' – IASSW AIETS')
@section('meta_description', $project['summary'] ?? $section['intro'])

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/research-directory.css') }}">
@endpush

@section('content')
    <div class="research-directory">
        <section class="rd-hero" style="--rd-art: url('{{ asset('images/research-projects/'.$section['image']) }}')">
            <div class="rd-wrap">
                <h1>{{ $project['title'] ?? $section['name'] }}</h1>
                <p>{{ $project['scope'] ?? $section['intro'] }}</p>
            </div>
        </section>
        @php
            $crumbs = [
                ['label' => 'Research & Projects', 'url' => route('research-projects')],
                ['label' => $section['name'], 'url' => route('research-projects.directory', $directory)],
            ];
            if (isset($project)) {
                $crumbs[] = ['label' => 'Project details'];
            }
        @endphp
        @include('partials.breadcrumb', ['items' => $crumbs])
        @yield('project_content')
    </div>
@endsection
