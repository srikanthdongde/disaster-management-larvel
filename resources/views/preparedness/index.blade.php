@extends('layouts.app')

@section('title', 'Preparedness Guides – Disaster Management Portal')

@section('content')
<div class="page-header">
    <div class="container">
        <span class="breadcrumb-link"><a href="{{ route('home') }}">Home</a> / Preparedness</span>
        <h1>Disaster Preparedness Guides</h1>
        <p>Comprehensive step-by-step guides to help you prepare for any emergency.</p>
    </div>
</div>

<section class="section">
    <div class="container">

        {{-- Quick Actions Bar --}}
        <div class="quick-actions">
            <a href="{{ route('preparedness.checklist') }}" class="quick-action-btn">
                <i class="bi bi-clipboard-check-fill"></i>
                <span>Emergency Checklist</span>
            </a>
            <a href="{{ route('preparedness.guide', 'family-plan') }}" class="quick-action-btn">
                <i class="bi bi-people-fill"></i>
                <span>Family Plan</span>
            </a>
            <a href="{{ route('preparedness.guide', 'emergency-kit') }}" class="quick-action-btn">
                <i class="bi bi-bag-fill"></i>
                <span>Emergency Kit</span>
            </a>
            <a href="{{ route('preparedness.guide', 'evacuation') }}" class="quick-action-btn">
                <i class="bi bi-signpost-fill"></i>
                <span>Evacuation Plan</span>
            </a>
        </div>

        {{-- Preparedness Levels --}}
        <div class="prep-levels">
            <div class="prep-level level-individual">
                <div class="level-header">
                    <span class="level-icon">👤</span>
                    <h2>Individual Preparedness</h2>
                </div>
                <ul class="guide-list">
                    <li><a href="{{ route('preparedness.guide', 'emergency-kit') }}"><i class="bi bi-bag-check"></i> Build Your Emergency Kit</a></li>
                    <li><a href="{{ route('preparedness.guide', 'first-aid') }}"><i class="bi bi-heart-pulse"></i> Basic First Aid Skills</a></li>
                    <li><a href="{{ route('preparedness.guide', 'mental-health') }}"><i class="bi bi-emoji-smile"></i> Disaster Mental Health</a></li>
                    <li><a href="{{ route('preparedness.guide', 'special-needs') }}"><i class="bi bi-person-wheelchair"></i> Special Needs Preparedness</a></li>
                </ul>
            </div>

            <div class="prep-level level-family">
                <div class="level-header">
                    <span class="level-icon">👨‍👩‍👧‍👦</span>
                    <h2>Family Preparedness</h2>
                </div>
                <ul class="guide-list">
                    <li><a href="{{ route('preparedness.guide', 'family-plan') }}"><i class="bi bi-map"></i> Create a Family Emergency Plan</a></li>
                    <li><a href="{{ route('preparedness.guide', 'evacuation') }}"><i class="bi bi-signpost-2"></i> Evacuation Routes & Plans</a></li>
                    <li><a href="{{ route('preparedness.guide', 'children') }}"><i class="bi bi-person-heart"></i> Preparing Children for Disasters</a></li>
                    <li><a href="{{ route('preparedness.guide', 'pets') }}"><i class="bi bi-piggy-bank"></i> Pet Emergency Plans</a></li>
                </ul>
            </div>

            <div class="prep-level level-community">
                <div class="level-header">
                    <span class="level-icon">🏘️</span>
                    <h2>Community Preparedness</h2>
                </div>
                <ul class="guide-list">
                    <li><a href="{{ route('preparedness.guide', 'community-plan') }}"><i class="bi bi-building"></i> Community Disaster Plan</a></li>
                    <li><a href="{{ route('preparedness.guide', 'volunteer') }}"><i class="bi bi-hand-thumbs-up"></i> Disaster Volunteering</a></li>
                    <li><a href="{{ route('preparedness.guide', 'businesses') }}"><i class="bi bi-briefcase"></i> Business Continuity Plan</a></li>
                    <li><a href="{{ route('preparedness.guide', 'schools') }}"><i class="bi bi-building-check"></i> School Safety Planning</a></li>
                </ul>
            </div>
        </div>

        {{-- Resources from DB --}}
        @if($resources->count())
        <div class="resources-list">
            <h2 class="section-title-sm">Downloadable Resources</h2>
            <div class="resource-items">
                @foreach($resources as $resource)
                <div class="resource-item">
                    <div class="resource-icon">
                        <i class="bi bi-file-earmark-{{ $resource->file_type === 'pdf' ? 'pdf' : 'text' }}-fill"></i>
                    </div>
                    <div class="resource-info">
                        <h4>{{ $resource->title }}</h4>
                        <p>{{ $resource->description }}</p>
                        <span class="resource-meta">{{ strtoupper($resource->file_type) }} • {{ $resource->language }}</span>
                    </div>
                    <a href="{{ $resource->file_url }}" class="btn btn-sm btn-outline" download>
                        <i class="bi bi-download"></i> Download
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>
@endsection
