@extends('layouts.app')

@section('title', $guide['title'] . ' – Preparedness Guide')

@section('content')
<div class="page-header">
    <div class="container">
        <span class="breadcrumb-link">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('preparedness.index') }}">Preparedness</a> /
            {{ $guide['title'] }}
        </span>
        <h1><span class="level-icon">{{ $guide['icon'] }}</span> {{ $guide['title'] }}</h1>
    </div>
</div>

<section class="section">
    <div class="container content-main">
        <div class="content-card">
            <p>Follow these steps to strengthen your readiness for emergencies related to this topic.</p>
            <ul class="icon-list">
                <li><i class="bi bi-check-circle text-success"></i> Review official NDMA guidelines for your region.</li>
                <li><i class="bi bi-check-circle text-success"></i> Prepare an emergency kit with water, food, and first aid supplies.</li>
                <li><i class="bi bi-check-circle text-success"></i> Share your family emergency plan with all household members.</li>
                <li><i class="bi bi-check-circle text-success"></i> Identify safe meeting points and evacuation routes.</li>
                <li><i class="bi bi-check-circle text-success"></i> Monitor <a href="{{ route('alerts.index') }}">live disaster alerts</a> during high-risk seasons.</li>
            </ul>
        </div>
        <div class="hero-actions" style="margin-top: 2rem;">
            <a href="{{ route('preparedness.checklist') }}" class="btn btn-primary">
                <i class="bi bi-clipboard-check"></i> Emergency Checklist
            </a>
            <a href="{{ route('disasters.index') }}" class="btn btn-outline">
                <i class="bi bi-book"></i> Disaster Types
            </a>
        </div>
    </div>
</section>
@endsection
