@extends('layouts.ir-assist')

@section('title', 'Profile & Settings - IR Assist')
@section('page-title', 'Profile & Settings')

@section('content')

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('ir-assist.profile.update') }}" class="ira-card p-5">
            @csrf
            @method('PUT')
            <p class="ira-panel-title mb-4">Profile Information</p>
            <div class="mb-5 flex items-center gap-4">
                <span class="ira-avatar h-14 w-14 text-lg">{{ substr($user->name, 0, 1) }}</span>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="ira-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="ira-input" required>
                    @error('name') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="ira-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="ira-input" required>
                    @error('email') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="ira-btn-primary mt-6 w-full">Save Changes</button>
        </form>

        <div class="space-y-6">
            <form method="POST" action="{{ route('ir-assist.profile.password') }}" class="ira-card p-5">
                @csrf
                @method('PUT')
                <p class="ira-panel-title mb-4">Change Password</p>
                <div class="space-y-4">
                    <div>
                        <label class="ira-label">Current Password</label>
                        <input type="password" name="current_password" class="ira-input" required>
                        @error('current_password') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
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
                    <button type="submit" class="ira-btn-primary w-full">Update Password</button>
                </div>
            </form>
        </div>
    </div>

@endsection
