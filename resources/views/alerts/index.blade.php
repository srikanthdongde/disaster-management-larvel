@extends('layouts.app')

@section('title', 'Active Disaster Alerts')

@section('content')
<div class="page-header page-header--alert">
    <div class="container">
        <span class="breadcrumb-link"><a href="{{ route('home') }}">Home</a> / Alerts</span>
        <h1><i class="bi bi-bell-fill"></i> Disaster Alerts</h1>
        <p>Real-time emergency alerts across India. Last updated: {{ now()->format('d M Y, H:i') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">

        <div class="alert-summary">
            <div class="summary-item sev-extreme">
                <span class="summary-count">{{ $counts['Extreme'] ?? 0 }}</span>
                <span>Extreme</span>
            </div>
            <div class="summary-item sev-high">
                <span class="summary-count">{{ $counts['High'] ?? 0 }}</span>
                <span>High</span>
            </div>
            <div class="summary-item sev-medium">
                <span class="summary-count">{{ $counts['Medium'] ?? 0 }}</span>
                <span>Medium</span>
            </div>
            <div class="summary-item sev-low">
                <span class="summary-count">{{ $counts['Low'] ?? 0 }}</span>
                <span>Low</span>
            </div>
        </div>

        @if($activeAlerts->count())
        <div class="alerts-section">
            <h2 class="alerts-section-title"><span class="pulse-dot"></span> Active Alerts</h2>
            <div class="alerts-list">
                @foreach($activeAlerts as $alert)
                <div class="alert-item severity-{{ strtolower($alert->severity) }}">
                    <div class="alert-severity-bar"></div>
                    <div class="alert-content">
                        <div class="alert-header-row">
                            <h3>{{ $alert->title }}</h3>
                            <div class="alert-badges">
                                <span class="severity-badge sev-{{ strtolower($alert->severity) }}">{{ $alert->severity }}</span>
                                <span class="alert-status active-badge">Active</span>
                            </div>
                        </div>
                        <p class="alert-description">{{ $alert->description }}</p>
                        <div class="alert-meta-row">
                            <span><i class="bi bi-geo-alt"></i> {{ $alert->region }}</span>
                            <span><i class="bi bi-clock"></i> {{ $alert->created_at->diffForHumans() }}</span>
                            <span><i class="bi bi-person-badge"></i> Issued by: {{ $alert->issued_by }}</span>
                        </div>
                        @if($alert->instructions)
                        <div class="alert-instructions">
                            <strong><i class="bi bi-info-circle"></i> Instructions:</strong>
                            {{ $alert->instructions }}
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="no-alerts">
            <i class="bi bi-shield-check"></i>
            <h3>No Active Alerts</h3>
            <p>There are currently no active disaster alerts. Stay prepared!</p>
        </div>
        @endif

        @if($pastAlerts->count())
        <div class="alerts-section">
            <h2 class="alerts-section-title text-muted">Past Alerts (Last 30 days)</h2>
            <div class="alerts-list past-alerts">
                @foreach($pastAlerts as $alert)
                <div class="alert-item alert-item--past">
                    <div class="alert-content">
                        <div class="alert-header-row">
                            <h3>{{ $alert->title }}</h3>
                            <span class="alert-status past-badge">Resolved</span>
                        </div>
                        <div class="alert-meta-row">
                            <span><i class="bi bi-geo-alt"></i> {{ $alert->region }}</span>
                            <span><i class="bi bi-calendar3"></i> {{ $alert->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @auth
            @if(auth()->user()->is_admin)
            <div class="admin-action-bar">
                <a href="{{ route('admin.alerts.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Issue New Alert
                </a>
            </div>
            @endif
        @endauth

    </div>
</section>
@endsection
