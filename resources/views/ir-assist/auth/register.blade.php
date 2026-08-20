@extends('layouts.ir-assist-guest')

@section('title', 'Sign Up - IR Assist')

@section('content')
    <div class="mx-auto flex max-w-md flex-col justify-center px-6 py-16">
        <h1 class="text-2xl font-bold text-ira-navy">Create your account</h1>
        <p class="ira-panel-subtitle mb-6">Start making confident, legally sound decisions</p>

        <div class="mb-6 grid grid-cols-2 gap-3">
            <a href="{{ route('auth.social.redirect', 'google') }}" class="ira-btn-secondary">Google</a>
            <a href="{{ route('auth.social.redirect', 'microsoft') }}" class="ira-btn-secondary">Microsoft</a>
        </div>
        <div class="mb-6 flex items-center gap-3 text-xs text-ira-muted">
            <span class="h-px flex-1 bg-ira-border"></span>
            or sign up with email
            <span class="h-px flex-1 bg-ira-border"></span>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="ira-label">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="ira-input" required autofocus>
                @error('name') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="ira-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="ira-input" required>
                @error('email') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="ira-label">Password</label>
                <input type="password" name="password" class="ira-input" required>
                @error('password') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="ira-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="ira-input" required>
            </div>
            <button type="submit" class="ira-btn-primary w-full">Sign Up</button>
        </form>

        <p class="mt-6 text-center text-sm text-ira-muted">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-ira-blue">Log in</a>
        </p>
    </div>
@endsection
