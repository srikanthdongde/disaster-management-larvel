<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin – @yield('title', 'Disaster Management Portal')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav class="admin-nav">
    <span style="font-weight:700;font-size:1.1rem;">🛡️ Admin Panel</span>
    <div style="display:flex;align-items:center;gap:1rem;">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('disasters.index') }}">Disasters</a>
        <a href="{{ route('alerts.index') }}">Alerts</a>
        <form action="{{ route('auth.logout') }}" method="POST" style="display:inline;margin:0;">
            @csrf
            <button type="submit" style="background:none;border:none;color:#fff;cursor:pointer;font-size:0.9rem;">Logout</button>
        </form>
    </div>
</nav>

<main class="admin-main">
    @if(session('success'))
        <div class="flash flash-success" style="position:static;transform:none;margin-bottom:1rem;">
            {{ session('success') }}
        </div>
    @endif
    @yield('content')
</main>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
