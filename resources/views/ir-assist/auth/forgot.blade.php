@extends('layouts.ir-assist-guest')

@section('title', 'Forgot Password - IR Assist')

@section('content')
    <div class="mx-auto flex max-w-md flex-col justify-center px-6 py-16">
        <h1 class="text-2xl font-bold text-ira-navy">Forgot your password?</h1>
        <p class="ira-panel-subtitle mb-6">We'll email you a link to reset it</p>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label class="ira-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="ira-input" required autofocus>
                @error('email') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="ira-btn-primary w-full">Send Reset Link</button>
        </form>

        <p class="mt-6 text-center text-sm text-ira-muted">
            <a href="{{ route('login') }}" class="font-semibold text-ira-blue">Back to log in</a>
        </p>
    </div>
@endsection
