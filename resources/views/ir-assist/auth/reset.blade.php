@extends('layouts.ir-assist-guest')

@section('title', 'Reset Password - IR Assist')

@section('content')
    <div class="mx-auto flex max-w-md flex-col justify-center px-6 py-16">
        <h1 class="text-2xl font-bold text-ira-navy">Reset your password</h1>
        <p class="ira-panel-subtitle mb-6">Choose a new password for your account</p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="ira-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" class="ira-input" required autofocus>
                @error('email') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="ira-label">New Password</label>
                <input type="password" name="password" class="ira-input" required>
                @error('password') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="ira-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="ira-input" required>
            </div>
            <button type="submit" class="ira-btn-primary w-full">Reset Password</button>
        </form>
    </div>
@endsection
