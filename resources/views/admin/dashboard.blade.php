@extends('layouts.app')

@section('title', 'Admin Dashboard – Disaster Management Portal')

@section('content')
<div class="page-header page-header--admin">
    <div class="container">
        <h1><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
        <p>Manage disasters, alerts, and site content.</p>
    </div>
</div>

<section class="section">
    <div class="container">

        {{-- Stats Row --}}
        <div class="admin-stats">
            <div class="admin-stat">
                <i class="bi bi-tsunami"></i>
                <span class="stat-val">{{ $disasterCount }}</span>
                <span class="stat-lbl">Disaster Types</span>
                <a href="{{ route('disasters.index') }}" class="stat-link">Manage →</a>
            </div>
            <div class="admin-stat alert-stat">
                <i class="bi bi-bell-fill"></i>
                <span class="stat-val">{{ $activeAlerts }}</span>
                <span class="stat-lbl">Active Alerts</span>
                <a href="{{ route('alerts.index') }}" class="stat-link">View →</a>
            </div>
            <div class="admin-stat">
                <i class="bi bi-people-fill"></i>
                <span class="stat-val">{{ $userCount }}</span>
                <span class="stat-lbl">Registered Users</span>
            </div>
            <div class="admin-stat">
                <i class="bi bi-file-earmark-text"></i>
                <span class="stat-val">{{ $resourceCount }}</span>
                <span class="stat-lbl">Resources</span>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="admin-actions-grid">
            <a href="{{ route('disasters.create') }}" class="admin-action-card">
                <i class="bi bi-plus-circle-fill"></i>
                <h3>Add Disaster Type</h3>
                <p>Add a new disaster category with preparedness tips.</p>
            </a>
            <a href="{{ route('admin.alerts.create') }}" class="admin-action-card admin-action-card--alert">
                <i class="bi bi-bell-plus-fill"></i>
                <h3>Issue Alert</h3>
                <p>Broadcast a real-time emergency alert to users.</p>
            </a>
            <div class="admin-action-card">
                <i class="bi bi-database-fill"></i>
                <h3>Database</h3>
                <p>Access phpMyAdmin for direct database management.</p>
                <a href="http://localhost/phpmyadmin" target="_blank" class="btn btn-sm btn-outline" style="margin-top:1rem">
                    Open phpMyAdmin
                </a>
            </div>
            <div class="admin-action-card">
                <i class="bi bi-terminal-fill"></i>
                <h3>Artisan Commands</h3>
                <p>Common commands for managing the application.</p>
                <div class="artisan-cmds">
                    <code>php artisan migrate</code>
                    <code>php artisan db:seed</code>
                    <code>php artisan cache:clear</code>
                    <code>php artisan route:list</code>
                </div>
            </div>
        </div>

        {{-- Recent Alerts Table --}}
        <div class="admin-table-section">
            <div class="table-header-row">
                <h2>Recent Alerts</h2>
                <a href="{{ route('admin.alerts.create') }}" class="btn btn-sm btn-primary">+ New Alert</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Region</th>
                            <th>Severity</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAlerts as $alert)
                        <tr>
                            <td>{{ $alert->id }}</td>
                            <td><strong>{{ $alert->title }}</strong></td>
                            <td>{{ $alert->region }}</td>
                            <td><span class="severity-badge sev-{{ strtolower($alert->severity) }}">{{ $alert->severity }}</span></td>
                            <td>
                                @if($alert->is_active)
                                    <span class="status-badge status-active">Active</span>
                                @else
                                    <span class="status-badge status-inactive">Resolved</span>
                                @endif
                            </td>
                            <td>{{ $alert->created_at->format('d M Y') }}</td>
                            <td>
                                <form action="{{ route('admin.alerts.destroy', $alert) }}" method="POST" onsubmit="return confirm('Delete this alert?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center">No alerts yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection
