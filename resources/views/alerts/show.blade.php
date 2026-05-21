@extends('layouts.app')

@section('title', $alert->title . ' – Disaster Alert')

@section('content')
<div class="page-header page-header--alert">
    <div class="container">
        <span class="breadcrumb-link">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('alerts.index') }}">Alerts</a> /
            {{ $alert->title }}
        </span>
        <h1>{{ $alert->title }}</h1>
        <div class="header-badges">
            <span class="severity-badge sev-{{ strtolower($alert->severity) }}">{{ $alert->severity }}</span>
            <span class="alert-status {{ $alert->is_active ? 'active-badge' : 'past-badge' }}">
                {{ $alert->is_active ? 'Active' : 'Resolved' }}
            </span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container layout-two-col">
        <div class="content-main">
            <div class="content-card alert-item severity-{{ strtolower($alert->severity) }}">
                <p class="alert-description">{{ $alert->description }}</p>
                <div class="alert-meta-row">
                    <span><i class="bi bi-geo-alt"></i> {{ $alert->region }}</span>
                    <span><i class="bi bi-clock"></i> {{ $alert->created_at->format('d M Y, H:i') }}</span>
                    <span><i class="bi bi-person-badge"></i> {{ $alert->issued_by }}</span>
                </div>
                @if($alert->instructions)
                <div class="alert-instructions">
                    <strong><i class="bi bi-info-circle"></i> Instructions</strong>
                    <p>{{ $alert->instructions }}</p>
                </div>
                @endif
            </div>
        </div>
        <aside class="content-sidebar">
            <div class="sidebar-card">
                <h3>Stay Safe</h3>
                <ul class="emergency-list">
                    <li><strong>Disaster Helpline</strong><br><a href="tel:1078">1078</a></li>
                    <li><strong>NDRF</strong><br><a href="tel:01124363260">011-24363260</a></li>
                </ul>
            </div>
            <a href="{{ route('alerts.index') }}" class="btn btn-outline btn-block">← All Alerts</a>
        </aside>
    </div>
</section>
@endsection
