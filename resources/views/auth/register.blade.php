@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="auth-page">
    <div class="auth-card">

        {{-- Brand --}}
        <div class="auth-brand">
            <span class="brand-w">W</span><span class="brand-rest">ERTA</span>
        </div>

        <h1 class="auth-title">{{ __('auth.register_title') }}</h1>
        <p class="auth-sub">{{ __('auth.register_sub') }}</p>

        {{-- Alerts --}}
        @if(session('error'))
            <div class="auth-alert auth-alert--error">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Google --}}
        <a href="{{ route('auth.google') }}" class="btn-google">
            <svg class="google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            {{ __('auth.continue_google') }}
        </a>

        <div class="auth-divider"><span>{{ __('auth.or_register_email') }}</span></div>

        {{-- Register form --}}
        <form action="{{ route('register.post') }}" method="POST" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="name">{{ __('auth.full_name') }}</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="{{ __('auth.full_name_placeholder') }}"
                    required
                    autocomplete="name"
                    class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                >
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">{{ __('auth.email') }}</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    required
                    autocomplete="email"
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                >
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">{{ __('auth.password') }}</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="{{ __('auth.password_min') }}"
                        required
                        autocomplete="new-password"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">{{ __('auth.confirm_password') }}</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="{{ __('auth.confirm_password_placeholder') }}"
                        required
                        autocomplete="new-password"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePassword('password_confirmation', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            @include('partials.role-select')

            @include('partials.pdpa-consent')

            <button type="submit" class="btn-submit">{{ __('auth.create_account') }}</button>
        </form>

        <p class="auth-footer-text">
            {{ __('auth.has_account') }}
            <a href="{{ route('login') }}">{{ __('auth.sign_in_link') }}</a>
        </p>
    </div>
</div>

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
@endsection
