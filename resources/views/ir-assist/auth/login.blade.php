@extends('layouts.ir-assist-auth')

@section('title', 'Log In - IR Assist')

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-140px)] max-w-md flex-col justify-center px-6 py-16">
        <div class="irx-login-card">
            <h1 class="text-2xl font-bold text-white">Welcome back</h1>
            <p class="mb-6 text-sm text-white/70">Log in to your IR Assist account</p>

            @if (session('status'))
                <div class="mb-4 rounded-lg bg-white/10 px-4 py-3 text-sm text-white">{{ session('status') }}</div>
            @endif

            <div class="mb-6 grid grid-cols-2 gap-3">
                <a href="{{ route('auth.social.redirect', 'google') }}" class="irx-login-btn-secondary">
                    Google
                </a>
                <a href="{{ route('auth.social.redirect', 'microsoft') }}" class="irx-login-btn-secondary">
                    Microsoft
                </a>
            </div>
            <div class="mb-6 flex items-center gap-3 text-xs text-white/50">
                <span class="h-px flex-1 bg-white/20"></span>
                or continue with email
                <span class="h-px flex-1 bg-white/20"></span>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="irx-login-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="irx-login-input" required autofocus>
                    @error('email') <p class="mt-1 text-xs text-amber-200">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="irx-login-label">Password</label>
                    <input type="password" name="password" class="irx-login-input" required>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-white/80">
                        <input type="checkbox" name="remember" class="rounded border-white/30 bg-white/10 text-ira-blue focus:ring-white/40">
                        Remember me
                    </label>
                    <a href="{{ route('password.request') }}" class="font-semibold text-white hover:text-white/80">Forgot password?</a>
                </div>
                <button type="submit" class="irx-login-btn-primary w-full">Log In</button>
            </form>
        </div>
    </div>

    <style>
        .irx-login-card {
            background: linear-gradient(160deg, #0b2a5c, #2f5fe0);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px rgba(11, 42, 92, 0.25);
        }
        .irx-login-label {
            display: block;
            margin-bottom: 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
        }
        .irx-login-input {
            width: 100%;
            border-radius: 0.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            padding: 0.625rem 0.875rem;
            font-size: 0.875rem;
            color: #ffffff;
            outline: none;
            transition: all 0.2s ease;
        }
        .irx-login-input::placeholder { color: rgba(255, 255, 255, 0.5); }
        .irx-login-input:focus {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.5);
        }
        .irx-login-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            background: #ffffff;
            color: #0b2a5c;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.65rem 1.25rem;
            transition: background 0.2s ease;
        }
        .irx-login-btn-primary:hover { background: rgba(255, 255, 255, 0.9); }
        .irx-login-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 0.5rem;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.625rem 1.25rem;
            transition: background 0.2s ease;
        }
        .irx-login-btn-secondary:hover { background: rgba(255, 255, 255, 0.15); }
    </style>
@endsection
