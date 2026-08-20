<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - IR Assist</title>
    @vite(['resources/css/ir-assist.css'])
</head>
<body class="ira-shell flex min-h-screen items-center justify-center antialiased">

    <div class="ira-card w-full max-w-md p-8">
        <div class="mb-6 flex items-center gap-2">
            <span class="ira-logo-mark bg-ira-navy">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M12 3v18M5 8l-3 5a4 4 0 0 0 8 0l-3-5M19 8l-3 5a4 4 0 0 0 8 0l-3-5M5 8h4M15 8h4M9 3h6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span class="font-bold text-ira-navy">
                IR Assist
                <span class="block text-[10px] font-normal text-ira-muted">Admin Panel</span>
            </span>
        </div>

        <h1 class="text-xl font-bold text-ira-ink">Admin Login</h1>
        <p class="ira-panel-subtitle mb-6">Sign in to manage IR Assist</p>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="ira-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="ira-input" required autofocus>
                @error('email') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="ira-label">Password</label>
                <input type="password" name="password" class="ira-input" required>
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-ira-ink">
                    <input type="checkbox" name="remember" class="rounded border-ira-border text-ira-blue focus:ring-ira-blue">
                    Remember me
                </label>
                <a href="{{ route('admin.forgot') }}" class="font-semibold text-ira-blue">Forgot password?</a>
            </div>
            <button type="submit" class="ira-btn-primary w-full">Log In</button>
        </form>
    </div>

</body>
</html>
