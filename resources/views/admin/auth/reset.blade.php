<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - Admin</title>
    @vite(['resources/css/ir-assist.css'])
</head>
<body class="ira-shell flex min-h-screen items-center justify-center antialiased">

    <div class="ira-card w-full max-w-md p-8">
        <h1 class="text-xl font-bold text-ira-ink">Reset Password</h1>
        <p class="ira-panel-subtitle mb-6">Choose a new password</p>

        <form method="POST" action="{{ route('admin.reset.submit') }}" class="space-y-4">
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

</body>
</html>
