@extends('layouts.guest')

@section('title', 'Create Account | Student Academic Review System')

@section('content')
<div class="auth-card">

    {{-- Left: brand panel (same as the login page) --}}
    <section class="auth-brand">
        <svg class="auth-brand__icon" viewBox="0 0 64 64" fill="none" stroke="#fff" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
            <path d="M32 12 6 24l26 12 26-12-26-12Z"/>
            <path d="M16 30v12c0 4 7 8 16 8s16-4 16-8V30"/>
            <path d="M58 24v16"/>
        </svg>

        <h1 class="auth-brand__title">Student Academic<br>Review System</h1>
        <p class="auth-brand__tagline">Create a student account to submit and track your academic review requests.</p>
    </section>

    {{-- Right: registration form --}}
    <section class="auth-form-panel">
        <h2 class="auth-form-panel__title">Create Account</h2>
        <p class="auth-form-panel__subtitle">Student registration</p>

        <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf

            <div class="form-group">
                <div class="input-wrap @error('name') has-error @enderror">
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Full name" autocomplete="name" maxlength="255" required autofocus>
                </div>
                @error('name')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <div class="input-wrap @error('email') has-error @enderror">
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" autocomplete="email" maxlength="255" required>
                </div>
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <div class="input-wrap @error('password') has-error @enderror">
                    <input type="password" name="password" placeholder="Password (at least 8 characters)" autocomplete="new-password" required>
                </div>
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <div class="input-wrap">
                    <input type="password" name="password_confirmation" placeholder="Confirm password" autocomplete="new-password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Create account</button>

            <div class="divider">OR</div>

            <a href="{{ route('login') }}" class="btn btn-outline">Back to Login</a>
        </form>
    </section>

</div>
@endsection
