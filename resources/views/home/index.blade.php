@extends('layouts.app')

@section('title', 'Home – Disaster Management Awareness Portal')
@section('meta_description', 'Know your risks. Build resilience. Stay prepared for any disaster.')

@section('content')

{{-- ─── HERO ──────────────────────────────────────────────────────────────── --}}
<section class="hero">
    <div class="hero-bg">
        <div class="hero-orb orb-1"></div>
        <div class="hero-orb orb-2"></div>
        <div class="hero-grid"></div>
    </div>
    <div class="hero-content">
        <div class="hero-badge">
            <span class="pulse-dot"></span>
            Ministry of Home Affairs | SIH1462
        </div>
        <h1 class="hero-title">
            Know Your Risk.<br>
            <span class="text-accent">Stay Prepared.</span><br>
            Save Lives.
        </h1>
        <p class="hero-subtitle">
            India's comprehensive disaster awareness and preparedness platform. Learn about natural and man-made disasters, build emergency kits, and protect your community.
        </p>
        <div class="hero-actions">
            <a href="{{ route('preparedness.index') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-shield-check"></i> Start Preparing
            </a>
            <a href="{{ route('disasters.index') }}" class="btn btn-outline btn-lg">
                <i class="bi bi-book"></i> Learn About Disasters
            </a>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <span class="stat-num">{{ $disasterCount }}</span>
                <span class="stat-label">Disaster Types</span>
            </div>
            <div class="stat">
                <span class="stat-num">{{ $resourceCount }}+</span>
                <span class="stat-label">Resources</span>
            </div>
            <div class="stat">
                <span class="stat-num">{{ $alertCount }}</span>
                <span class="stat-label">Active Alerts</span>
            </div>
        </div>
    </div>
    <div class="hero-image">
        <div class="hero-card-float card-1">
            <i class="bi bi-tsunami"></i>
            <span>Flood Warning</span>
        </div>
        <div class="hero-card-float card-2">
            <i class="bi bi-check-circle"></i>
            <span>Kit Ready ✓</span>
        </div>
        <div class="hero-icon-grid">
            <div class="icon-item"><i class="bi bi-tsunami" title="Flood"></i></div>
            <div class="icon-item"><i class="bi bi-activity" title="Earthquake"></i></div>
            <div class="icon-item"><i class="bi bi-wind" title="Cyclone"></i></div>
            <div class="icon-item"><i class="bi bi-thermometer-high" title="Heatwave"></i></div>
            <div class="icon-item"><i class="bi bi-cloud-lightning-rain" title="Lightning"></i></div>
            <div class="icon-item"><i class="bi bi-fire" title="Wildfire"></i></div>
        </div>
    </div>
</section>

{{-- ─── EMERGENCY ALERT STRIP ──────────────────────────────────────────────── --}}
@if($activeAlerts->count())
<section class="alerts-strip">
    <div class="container">
        <div class="strip-header">
            <span class="strip-badge"><i class="bi bi-exclamation-triangle-fill"></i> Active Alerts</span>
            <a href="{{ route('alerts.index') }}" class="strip-link">View All →</a>
        </div>
        <div class="strip-cards">
            @foreach($activeAlerts as $alert)
            <div class="strip-card severity-{{ strtolower($alert->severity) }}">
                <span class="severity-dot"></span>
                <div>
                    <strong>{{ $alert->title }}</strong>
                    <small>{{ $alert->region }}</small>
                </div>
                <span class="alert-time">{{ $alert->created_at->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ─── DISASTER CATEGORIES ─────────────────────────────────────────────────── --}}
<section class="section disaster-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Know Your Threats</span>
            <h2 class="section-title">Types of Disasters</h2>
            <p class="section-subtitle">Understanding each type of disaster helps you prepare the right response plan.</p>
        </div>
        <div class="disaster-grid">
            @foreach($disasters as $disaster)
            <a href="{{ route('disasters.show', $disaster) }}" class="disaster-card category-{{ strtolower($disaster->category) }}">
                <div class="card-icon">{{ $disaster->icon }}</div>
                <div class="card-body">
                    <h3>{{ $disaster->name }}</h3>
                    <p>{{ Str::limit($disaster->description, 90) }}</p>
                    <div class="card-meta">
                        <span class="severity-badge sev-{{ strtolower($disaster->severity) }}">{{ $disaster->severity }}</span>
                        <span class="card-link">Learn more →</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        <div class="section-action">
            <a href="{{ route('disasters.index') }}" class="btn btn-outline">View All Disaster Types</a>
        </div>
    </div>
</section>

{{-- ─── PREPAREDNESS STEPS ──────────────────────────────────────────────────── --}}
<section class="section steps-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Be Ready</span>
            <h2 class="section-title">5 Steps to Preparedness</h2>
        </div>
        <div class="steps-grid">
            @foreach([
                ['icon'=>'bi-info-circle','step'=>'01','title'=>'Know Your Risk','desc'=>'Identify which disasters are common in your region and understand the warning signs.'],
                ['icon'=>'bi-map','step'=>'02','title'=>'Make a Plan','desc'=>'Create a family emergency plan including evacuation routes, meeting points and contacts.'],
                ['icon'=>'bi-bag-check','step'=>'03','title'=>'Build a Kit','desc'=>'Assemble a 72-hour emergency kit with food, water, documents and first aid supplies.'],
                ['icon'=>'bi-people','step'=>'04','title'=>'Get Involved','desc'=>'Join community preparedness programs and neighborhood disaster response teams.'],
                ['icon'=>'bi-arrow-repeat','step'=>'05','title'=>'Practice & Review','desc'=>'Conduct regular drills and update your plan as your family situation changes.'],
            ] as $step)
            <div class="step-card">
                <div class="step-num">{{ $step['step'] }}</div>
                <div class="step-icon"><i class="bi {{ $step['icon'] }}"></i></div>
                <h3>{{ $step['title'] }}</h3>
                <p>{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
        <div class="section-action">
            <a href="{{ route('preparedness.checklist') }}" class="btn btn-primary">
                <i class="bi bi-clipboard-check"></i> Get Your Checklist
            </a>
        </div>
    </div>
</section>

{{-- ─── QUICK RESOURCES ──────────────────────────────────────────────────────── --}}
<section class="section resources-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Tools & Resources</span>
            <h2 class="section-title">Everything You Need</h2>
        </div>
        <div class="resources-grid">
            <div class="resource-card primary">
                <i class="bi bi-clipboard-check-fill"></i>
                <h3>Emergency Checklist</h3>
                <p>Interactive checklist to track your preparedness progress step by step.</p>
                <a href="{{ route('preparedness.checklist') }}" class="btn btn-white">Open Checklist</a>
            </div>
            <div class="resource-card">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                <h3>Preparedness Guides</h3>
                <p>Downloadable PDF guides for floods, earthquakes, cyclones and more.</p>
                <a href="{{ route('preparedness.index') }}" class="btn btn-outline">Browse Guides</a>
            </div>
            <div class="resource-card">
                <i class="bi bi-bell-fill"></i>
                <h3>Alert Subscriptions</h3>
                <p>Register to receive SMS and email alerts for disasters in your region.</p>
                <a href="{{ route('auth.register') }}" class="btn btn-outline">Subscribe</a>
            </div>
            <div class="resource-card">
                <i class="bi bi-telephone-fill"></i>
                <h3>Emergency Contacts</h3>
                <p>All India disaster helpline numbers compiled in one easy-reference list.</p>
                <a href="{{ route('contact.index') }}" class="btn btn-outline">View Contacts</a>
            </div>
        </div>
    </div>
</section>

{{-- ─── CTA ─────────────────────────────────────────────────────────────────── --}}
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Don't wait for a disaster to strike.</h2>
            <p>Register today to receive personalised alerts and preparedness tips for your area.</p>
            <div class="cta-actions">
                <a href="{{ route('auth.register') }}" class="btn btn-white btn-lg">Create Free Account</a>
                <a href="{{ route('disasters.json') }}" class="btn btn-ghost btn-lg" target="_blank">
                    <i class="bi bi-braces"></i> API / JSON Data
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
