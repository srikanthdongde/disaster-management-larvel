@extends('layouts.app')

@section('title', 'Login – Disaster Management Portal')

@section('content')
<section class="auth-section">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <span>🛡</span>
                <h2>DisasterReady.in</h2>
            </div>
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Sign in to access alerts and your preparedness dashboard.</p>

            {{-- Unit V: CSRF field --}}
            <form action="{{ route('auth.login.post') }}" method="POST" class="auth-form">
                @csrf

                @if($errors->any())
                <div class="validation-errors">
                    @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <div class="form-group">
                    <label for="email">Email Address</label>
                    {{-- Unit V: Repopulating forms with old() --}}
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="you@example.com" required autofocus>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                    @error('password')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-check-row">
                    <label class="check-label">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="bi bi-box-arrow-in-right"></i> Sign In
                </button>
            </form>

            <p class="auth-switch">Don't have an account?
                <a href="{{ route('auth.register') }}">Register here</a>
            </p>
        </div>

        <div class="auth-info">
            <h3>Emergency Helplines</h3>
            <ul>
                <li>Disaster Helpline: <strong>1078</strong></li>
                <li>Police: <strong>100</strong></li>
                <li>Ambulance: <strong>102</strong></li>
                <li>Fire: <strong>101</strong></li>
            </ul>
        </div>
    </div>
</section>
@endsection
