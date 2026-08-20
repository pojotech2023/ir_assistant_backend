@extends('layouts.ir-assist-guest')

@section('title', 'Verify Email - IR Assist')

@section('content')
    <div class="mx-auto flex max-w-md flex-col items-center justify-center px-6 py-16 text-center">
        <div class="ira-quick-tile-icon mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M4 4h16v16H4z"/><path d="m4 4 8 8 8-8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h1 class="text-2xl font-bold text-ira-navy">Verify your email</h1>
        <p class="ira-panel-subtitle mt-2">
            We've sent a verification link to your email address. Please click the link to activate your account.
        </p>

        @if (session('status') === 'verification-link-sent')
            <div class="mt-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
                A new verification link has been sent.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
            @csrf
            <button type="submit" class="ira-btn-primary">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="ira-btn-ghost">Log Out</button>
        </form>
    </div>
@endsection
