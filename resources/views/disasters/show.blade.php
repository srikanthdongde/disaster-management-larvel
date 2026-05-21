@extends('layouts.app')

@section('title', $disaster->name . ' – Disaster Management Portal')

@section('content')

<div class="page-header page-header--disaster" style="--cat-color: var(--color-{{ strtolower($disaster->category) }})">
    <div class="container">
        <span class="breadcrumb-link">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('disasters.index') }}">Disasters</a> /
            {{ $disaster->name }}
        </span>
        <div class="disaster-header-row">
            <span class="disaster-icon-lg">{{ $disaster->icon }}</span>
            <div>
                <div class="header-badges">
                    <span class="category-tag">{{ $disaster->category }}</span>
                    <span class="severity-badge sev-{{ strtolower($disaster->severity) }}">{{ $disaster->severity }} Severity</span>
                </div>
                <h1>{{ $disaster->name }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container layout-two-col">

        {{-- Main Content --}}
        <div class="content-main">
            <div class="content-card">
                <h2><i class="bi bi-info-circle"></i> About This Disaster</h2>
                <p>{{ $disaster->description }}</p>
            </div>

            <div class="content-card">
                <h2><i class="bi bi-eye"></i> Warning Signs</h2>
                <ul class="icon-list">
                    @foreach($disaster->listField('warning_signs') as $sign)
                    <li><i class="bi bi-exclamation-diamond text-warning"></i> {{ $sign }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="content-card content-card--highlight">
                <h2><i class="bi bi-shield-check"></i> What To Do — Before, During & After</h2>
                <div class="phase-tabs">
                    <div class="phase-tab">
                        <h4><span class="phase-badge phase-before">Before</span></h4>
                        <ul class="icon-list">
                            @foreach($disaster->listField('before_tips') as $tip)
                            <li><i class="bi bi-check-circle text-success"></i> {{ $tip }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="phase-tab">
                        <h4><span class="phase-badge phase-during">During</span></h4>
                        <ul class="icon-list">
                            @foreach($disaster->listField('during_tips') as $tip)
                            <li><i class="bi bi-arrow-right-circle text-primary"></i> {{ $tip }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="phase-tab">
                        <h4><span class="phase-badge phase-after">After</span></h4>
                        <ul class="icon-list">
                            @foreach($disaster->listField('after_tips') as $tip)
                            <li><i class="bi bi-patch-check text-info"></i> {{ $tip }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <aside class="content-sidebar">
            <div class="sidebar-card">
                <h3>Quick Facts</h3>
                <dl class="facts-list">
                    <dt>Category</dt><dd>{{ $disaster->category }}</dd>
                    <dt>Severity</dt><dd><span class="severity-badge sev-{{ strtolower($disaster->severity) }}">{{ $disaster->severity }}</span></dd>
                    <dt>Common Regions</dt><dd>{{ $disaster->regions }}</dd>
                    <dt>Season / Period</dt><dd>{{ $disaster->season ?? 'Year-round' }}</dd>
                </dl>
            </div>

            <div class="sidebar-card sidebar-card--emergency">
                <h3><i class="bi bi-telephone-fill"></i> Emergency Numbers</h3>
                <ul class="emergency-list">
                    <li><strong>Disaster Helpline:</strong> <a href="tel:1078">1078</a></li>
                    <li><strong>NDRF:</strong> <a href="tel:01124363260">011-24363260</a></li>
                    <li><strong>Police:</strong> <a href="tel:100">100</a></li>
                    <li><strong>Ambulance:</strong> <a href="tel:102">102</a></li>
                </ul>
            </div>

            <div class="sidebar-card">
                <h3><i class="bi bi-bag-check"></i> Emergency Kit Items</h3>
                <ul class="checklist-mini">
                    @foreach($disaster->listField('kit_items') ?: ['Water (3L/person/day)','Non-perishable food','First aid kit','Torch & batteries','Important documents'] as $item)
                    <li><input type="checkbox"> {{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <a href="{{ route('preparedness.guide', strtolower(str_replace(' ', '-', $disaster->name))) }}"
               class="btn btn-primary btn-block">
                <i class="bi bi-file-earmark-text"></i> Full Preparedness Guide
            </a>
        </aside>
    </div>
</section>

{{-- Related Disasters --}}
@if($related->count())
<section class="section section--gray">
    <div class="container">
        <h2 class="section-title-sm">Related Disasters</h2>
        <div class="disaster-grid disaster-grid--sm">
            @foreach($related as $rel)
            <a href="{{ route('disasters.show', $rel) }}" class="disaster-card disaster-card--sm">
                <div class="card-icon">{{ $rel->icon }}</div>
                <div class="card-body">
                    <h3>{{ $rel->name }}</h3>
                    <span class="card-link">Learn more →</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
