<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'IR Assist')</title>
    @vite(['resources/css/ir-assist.css'])
</head>
<body class="ira-shell antialiased">

    <header class="ira-topbar border-ira-blue-dark bg-ira-blue">
        <a href="{{ route('ir-assist.landing') }}" class="ira-logo text-white">
            <span class="ira-logo-mark bg-white/15">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M12 3v18M5 8l-3 5a4 4 0 0 0 8 0l-3-5M19 8l-3 5a4 4 0 0 0 8 0l-3-5M5 8h4M15 8h4M9 3h6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span>
                IR Assist
                <span class="block text-[10px] font-normal text-white/70">Industrial Relations Assistant</span>
            </span>
        </a>

        <nav class="hidden items-center gap-6 text-sm font-medium text-white/90 md:flex">
            <a href="{{ route('ir-assist.v2.how-we-help') }}" class="hover:text-white {{ request()->routeIs('ir-assist.v2.how-we-help') ? 'text-white font-semibold' : '' }}">How We Help</a>
            <a href="{{ route('ir-assist.v2.who-we-serve') }}" class="hover:text-white {{ request()->routeIs('ir-assist.v2.who-we-serve') ? 'text-white font-semibold' : '' }}">Who We Serve</a>
            <a href="{{ route('ir-assist.v2.about') }}" class="hover:text-white {{ request()->routeIs('ir-assist.v2.about') ? 'text-white font-semibold' : '' }}">About Us</a>
            <a href="{{ route('ir-assist.v2.ir-support') }}" class="hover:text-white {{ request()->routeIs('ir-assist.v2.ir-support') ? 'text-white font-semibold' : '' }}">IR Support</a>
            <a href="{{ route('ir-assist.v2.pricing') }}" class="hover:text-white {{ request()->routeIs('ir-assist.v2.pricing') ? 'text-white font-semibold' : '' }}">Pricing</a>
            <a href="{{ route('ir-assist.v2.contact') }}" class="hover:text-white {{ request()->routeIs('ir-assist.v2.contact') ? 'text-white font-semibold' : '' }}">Contact Us</a>
        </nav>

        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('ir-assist.dashboard') }}" class="ira-btn-primary bg-white text-ira-blue hover:bg-white/90">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="ira-btn-primary bg-white text-ira-blue hover:bg-white/90">Log In</a>
            @endauth
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-ira-navy-dark px-6 py-6 text-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 md:flex-row">
            <div class="ira-logo text-white">
                <span class="ira-logo-mark bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M12 3v18M5 8l-3 5a4 4 0 0 0 8 0l-3-5M19 8l-3 5a4 4 0 0 0 8 0l-3-5M5 8h4M15 8h4M9 3h6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span>
                    IR Assist
                    <span class="block text-[10px] font-normal text-white/60">Industrial Relations Assistant</span>
                </span>
            </div>
            <p class="text-xs text-white/50">&copy; {{ date('Y') }} IR Assist. All rights reserved.</p>
            <div class="flex gap-4 text-xs text-white/60">
                <a href="#" class="hover:text-white">Terms of Use</a>
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Disclaimer</a>
                <a href="{{ route('ir-assist.v2.contact') }}" class="hover:text-white">Contact Us</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
