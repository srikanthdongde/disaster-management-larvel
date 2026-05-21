<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Disaster Management Portal') | SIH1462</title>
    <meta name="description" content="@yield('meta_description', 'Awareness and Preparedness Towards Disaster Management – Ministry of Home Affairs')">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- App Styles (public/css/app.css) --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body class="{{ Route::currentRouteName() === 'home' ? 'page-home' : '' }}">

    {{-- ─── Navigation ──────────────────────────────────────── --}}
    <nav class="navbar" id="mainNav">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="nav-brand">
                <span class="brand-icon">🛡</span>
                <span class="brand-text">DisasterReady<span class="brand-accent">.in</span></span>
            </a>

            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ Route::is('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('disasters.index') }}" class="{{ Route::is('disasters.*') ? 'active' : '' }}">Disasters</a></li>
                <li><a href="{{ route('preparedness.index') }}" class="{{ Route::is('preparedness.*') ? 'active' : '' }}">Preparedness</a></li>
                <li><a href="{{ route('alerts.index') }}" class="{{ Route::is('alerts.*') ? 'active' : '' }}">
                    Alerts
                    @php $activeAlerts = \App\Models\Alert::where('is_active', true)->count(); @endphp
                    @if($activeAlerts > 0)
                        <span class="badge-alert">{{ $activeAlerts }}</span>
                    @endif
                </a></li>
                <li><a href="{{ route('contact.index') }}" class="{{ Route::is('contact.*') ? 'active' : '' }}">Contact</a></li>
            </ul>

            <div class="nav-actions">
                {{-- Language Switcher (Unit IV – Localization) --}}
                <div class="lang-switch">
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                    <span>/</span>
                    <a href="{{ route('lang.switch', 'hi') }}" class="{{ app()->getLocale() === 'hi' ? 'active' : '' }}">HI</a>
                </div>

                @auth
                    <div class="nav-user">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline">Admin</a>
                        @endif
                        <form action="{{ route('auth.logout') }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-ghost">Logout</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('auth.login') }}" class="btn btn-sm btn-outline">Login</a>
                    <a href="{{ route('auth.register') }}" class="btn btn-sm btn-primary">Register</a>
                @endauth
            </div>

            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    {{-- ─── Flash Messages (Unit II – Responses & Redirections) ─ --}}
    @if(session('success'))
        <div class="flash flash-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
            <button class="flash-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif
    @if(session('error'))
        <div class="flash flash-error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            {{ session('error') }}
            <button class="flash-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- ─── Active Alert Banner ────────────────────────────────── --}}
    @php $latestAlert = \App\Models\Alert::where('is_active', true)->latest()->first(); @endphp
    @if($latestAlert && !Route::is('alerts.*'))
        <div class="alert-ticker">
            <span class="ticker-label">⚠ ACTIVE ALERT</span>
            <span class="ticker-text">{{ $latestAlert->title }} — {{ $latestAlert->region }} |
                <a href="{{ route('alerts.index') }}">View all alerts →</a>
            </span>
        </div>
    @endif

    {{-- ─── Main Content ────────────────────────────────────────── --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- ─── Footer ──────────────────────────────────────────────── --}}
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-brand">
                <span class="brand-icon">🛡</span>
                <h3>DisasterReady.in</h3>
                <p>A Ministry of Home Affairs initiative for community disaster preparedness and awareness.</p>
                <p class="sih-badge">SIH1462 | Smart India Hackathon 2023</p>
            </div>

            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('disasters.index') }}">Disaster Types</a></li>
                    <li><a href="{{ route('preparedness.index') }}">Preparedness Guide</a></li>
                    <li><a href="{{ route('preparedness.checklist') }}">Emergency Checklist</a></li>
                    <li><a href="{{ route('alerts.index') }}">Live Alerts</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Emergency Numbers</h4>
                <ul>
                    <li><strong>Police:</strong> 100</li>
                    <li><strong>Ambulance:</strong> 102</li>
                    <li><strong>Fire:</strong> 101</li>
                    <li><strong>NDRF:</strong> 011-24363260</li>
                    <li><strong>Disaster Helpline:</strong> 1078</li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Resources</h4>
                <ul>
                    <li><a href="https://ndma.gov.in" target="_blank">NDMA</a></li>
                    <li><a href="https://ndrf.gov.in" target="_blank">NDRF</a></li>
                    <li><a href="{{ route('contact.index') }}">Contact Us</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} Ministry of Home Affairs, Government of India. Built with Laravel 10 MVC Framework.</p>
        </div>
    </footer>

    {{-- App JS --}}
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
