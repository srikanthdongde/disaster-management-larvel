@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>Welcome, {{ $user->name }}</h1>
        <p>Your personal disaster preparedness dashboard.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="admin-stats">
            <div class="admin-stat">
                <i class="bi bi-bell-fill"></i>
                <span class="stat-val">{{ $activeAlerts->count() }}</span>
                <span class="stat-lbl">Active Alerts</span>
            </div>
            <div class="admin-stat">
                <i class="bi bi-tsunami"></i>
                <span class="stat-val">{{ $disasters->count() }}</span>
                <span class="stat-lbl">Featured Disasters</span>
            </div>
        </div>

        @if($activeAlerts->count())
        <h2 class="section-title-sm">Active Alerts in Your Region</h2>
        <div class="alerts-list">
            @foreach($activeAlerts->take(5) as $alert)
            <div class="alert-item severity-{{ strtolower($alert->severity) }}">
                <div class="alert-content">
                    <h3><a href="{{ route('alerts.show', $alert) }}">{{ $alert->title }}</a></h3>
                    <p>{{ Str::limit($alert->description, 120) }}</p>
                    <span class="alert-meta-row"><i class="bi bi-geo-alt"></i> {{ $alert->region }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <h2 class="section-title-sm" style="margin-top: 2rem;">Quick Links</h2>
        <div class="quick-actions">
            <a href="{{ route('preparedness.checklist') }}" class="quick-action-btn">
                <i class="bi bi-clipboard-check-fill"></i><span>Checklist</span>
            </a>
            <a href="{{ route('disasters.index') }}" class="quick-action-btn">
                <i class="bi bi-book-fill"></i><span>Disasters</span>
            </a>
            <a href="{{ route('alerts.index') }}" class="quick-action-btn">
                <i class="bi bi-bell-fill"></i><span>Alerts</span>
            </a>
        </div>
    </div>
</section>
@endsection
