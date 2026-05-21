@extends('layouts.app')

@section('title', 'Register – Disaster Management Portal')

@section('content')
<section class="auth-section">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <span>🛡</span>
                <h2>DisasterReady.in</h2>
            </div>
            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">Register to receive personalised disaster alerts for your region.</p>

            <form action="{{ route('auth.register.post') }}" method="POST" class="auth-form">
                @csrf

                @if($errors->any())
                <div class="validation-errors">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Rahul Sharma" required>
                        @error('name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               value="{{ old('phone') }}"
                               class="form-control"
                               placeholder="+91 98765 43210">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="you@example.com" required>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="region">Your Region / District <span class="required">*</span></label>
                    <input type="text" id="region" name="region"
                           value="{{ old('region') }}"
                           class="form-control @error('region') is-invalid @enderror"
                           placeholder="e.g. Mumbai, Maharashtra" required>
                    @error('region')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password <span class="required">*</span></label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Min. 8 characters" required>
                        @error('password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password <span class="required">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" placeholder="Repeat password" required>
                    </div>
                </div>

                <div class="form-check-row">
                    <label class="check-label">
                        <input type="checkbox" name="alerts_email" value="1" checked>
                        Receive disaster alerts via email
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="bi bi-person-plus"></i> Create Account
                </button>
            </form>

            <p class="auth-switch">Already registered?
                <a href="{{ route('auth.login') }}">Sign in here</a>
            </p>
        </div>
    </div>
</section>
@endsection
