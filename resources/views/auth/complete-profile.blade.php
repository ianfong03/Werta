@extends('layouts.app')

@section('content')
@include('partials.navbar')

<div class="auth-page">
    <div class="auth-card">

        {{-- Brand --}}
        <div class="auth-brand">
            <span class="brand-w">W</span><span class="brand-rest">ERTA</span>
        </div>

        <h1 class="auth-title">{{ __('auth.complete_title') }}</h1>
        <p class="auth-sub">{{ __('auth.complete_sub') }}</p>

        <form action="{{ route('profile.complete.post') }}" method="POST" class="auth-form">
            @csrf

            @include('partials.role-select')

            @include('partials.pdpa-consent')

            <button type="submit" class="btn-submit">{{ __('auth.complete_registration') }}</button>
        </form>
    </div>
</div>
@endsection
