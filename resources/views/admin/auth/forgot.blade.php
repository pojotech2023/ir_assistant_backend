<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - Admin</title>
    @vite(['resources/css/ir-assist.css'])
</head>
<body class="ira-shell flex min-h-screen items-center justify-center antialiased">

    <div class="ira-card w-full max-w-md p-8">
        <h1 class="text-xl font-bold text-ira-ink">Forgot Password</h1>
        <p class="ira-panel-subtitle mb-6">We'll email you a reset link</p>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.forgot.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="ira-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="ira-input" required autofocus>
                @error('email') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="ira-btn-primary w-full">Send Reset Link</button>
        </form>

        <p class="mt-6 text-center text-sm text-ira-muted">
            <a href="{{ route('admin.login') }}" class="font-semibold text-ira-blue">Back to log in</a>
        </p>
    </div>

</body>
</html>
