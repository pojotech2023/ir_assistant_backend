@extends('layouts.ir-assist-guest')

@section('title', 'IR Assist - Your Industrial Relations Assistant')

@section('content')

    {{-- Hero --}}
    <section class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-6 py-16 md:grid-cols-2">
        <div>
            <h1 class="text-4xl font-bold leading-tight text-ira-navy md:text-5xl">
                Your Industrial Relations Assistant
            </h1>
            <p class="mt-4 max-w-md text-ira-muted">
                Concise summaries of Industrial Court awards and key legal principles to help HR professionals and business leaders make confident and legally sound decisions.
            </p>
            <div class="mt-8 flex gap-4">
                <a href="{{ route('register') }}" class="ira-btn-primary px-8 py-3">Get Started</a>
                <a href="#contact" class="ira-btn-secondary px-8 py-3">Request Demo</a>
            </div>
        </div>
        <div class="ira-card flex items-center justify-center p-10">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-32 w-32 text-ira-navy/60">
                <path d="M12 3v18M5 8l-3 5a4 4 0 0 0 8 0l-3-5M19 8l-3 5a4 4 0 0 0 8 0l-3-5M5 8h4M15 8h4M9 3h6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>

    {{-- Key benefits --}}
    <section class="mx-auto max-w-7xl px-6 pb-16">
        <h2 class="mb-6 text-center text-lg font-semibold text-ira-ink">Key Benefits</h2>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-6">
            @foreach (range(1, 6) as $i)
                <div class="ira-quick-tile items-center text-center">
                    <span class="ira-quick-tile-icon mx-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><circle cx="12" cy="12" r="9"/></svg>
                    </span>
                    <p class="ira-panel-title mx-auto">Benefit Title</p>
                    <p class="ira-panel-subtitle mx-auto">Short supporting copy</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- How We Help --}}
    <section id="how-we-help" class="scroll-mt-20 border-t border-ira-border bg-white px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <h2 class="text-3xl font-bold text-ira-navy">How We Help</h2>
            <p class="ira-panel-subtitle mt-2 max-w-2xl">How IR Assist supports your industrial relations decisions.</p>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (range(1, 6) as $i)
                    <div class="ira-card p-5">
                        <div class="ira-quick-tile-icon mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><circle cx="12" cy="12" r="9"/></svg>
                        </div>
                        <p class="ira-panel-title">Capability {{ $i }}</p>
                        <p class="ira-panel-subtitle mt-1">Short supporting description.</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Who We Serve --}}
    <section id="who-we-serve" class="scroll-mt-20 border-t border-ira-border bg-ira-bg px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <h2 class="text-3xl font-bold text-ira-navy">Who We Serve</h2>
            <p class="ira-panel-subtitle mt-2 max-w-2xl">Built for the people who make employment decisions.</p>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['HR Professionals', 'Managers', 'Business Leaders', 'In-House Counsel'] as $role)
                    <div class="ira-card p-5 text-center">
                        <span class="ira-quick-tile-icon mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg>
                        </span>
                        <p class="ira-panel-title mt-3">{{ $role }}</p>
                        <p class="ira-panel-subtitle mt-1">How IR Assist supports this role.</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Who we help banner --}}
    <section class="bg-ira-navy px-6 py-10 text-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 md:grid-cols-2">
            <div class="grid grid-cols-4 gap-4 text-center">
                @foreach (['HR Professionals', 'Managers', 'Business Leaders', 'In-House Counsel'] as $role)
                    <div>
                        <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-white/10">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg>
                        </span>
                        <p class="mt-2 text-xs font-medium text-white/80">{{ $role }}</p>
                    </div>
                @endforeach
            </div>
            <p class="text-sm text-white/70">
                Trusted by organizations to navigate workplace challenges with confidence.
            </p>
        </div>
    </section>

    {{-- About Us --}}
    <section id="about" class="scroll-mt-20 border-t border-ira-border bg-white px-6 py-16">
        <div class="mx-auto max-w-4xl">
            <h2 class="text-3xl font-bold text-ira-navy">About Us</h2>
            <p class="ira-panel-subtitle mt-2">Our mission, story, and the team behind IR Assist.</p>

            <div class="ira-card mt-8 p-6">
                <p class="text-sm leading-relaxed text-ira-ink">
                    Placeholder company description for design purposes only.
                </p>
            </div>
        </div>
    </section>

    {{-- IR Support --}}
    <section id="ir-support" class="scroll-mt-20 border-t border-ira-border bg-ira-bg px-6 py-16">
        <div class="mx-auto max-w-4xl">
            <h2 class="text-3xl font-bold text-ira-navy">IR Support</h2>
            <p class="ira-panel-subtitle mt-2">Need hands-on support with an industrial relations matter? Talk to our consultants.</p>

            <div class="ira-card mt-8 p-6">
                <p class="ira-panel-title">Need tailored advice?</p>
                <p class="ira-panel-subtitle mb-4">Talk to our consultants for personalised guidance.</p>
                <a href="#contact" class="ira-btn-primary">Contact Us</a>
            </div>
        </div>
    </section>

    {{-- Pricing --}}
    <section id="pricing" class="scroll-mt-20 border-t border-ira-border bg-white px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-ira-navy">Simple, transparent pricing</h2>
                <p class="ira-panel-subtitle mt-2">Choose the plan that fits your organization</p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($plans as $plan)
                    <div class="ira-card flex flex-col p-6">
                        <p class="text-sm font-semibold text-ira-blue">{{ $plan->name }}</p>
                        <p class="mt-2 text-3xl font-bold text-ira-navy">
                            RM{{ number_format($plan->price, 0) }}
                            <span class="text-sm font-normal text-ira-muted">/ {{ $plan->billing_period }}</span>
                        </p>
                        <ul class="mt-4 flex-1 space-y-2 text-sm text-ira-ink">
                            @foreach ($plan->features ?? [] as $feature)
                                <li class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 h-4 w-4 shrink-0 text-ira-blue"><path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('pricing.checkout', $plan) }}" class="ira-btn-primary mt-6 w-full">Choose {{ $plan->name }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contact Us --}}
    <section id="contact" class="scroll-mt-20 border-t border-ira-border bg-white px-6 py-16">
        <div class="mx-auto max-w-xl">
            <h2 class="text-3xl font-bold text-ira-navy">Contact Us</h2>
            <p class="ira-panel-subtitle mt-2">We'll get back to you as soon as possible.</p>

            @if (session('status'))
                <div class="mt-6 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('pages.contact.submit') }}#contact" class="ira-card mt-6 space-y-4 p-6">
                @csrf
                <div>
                    <label class="ira-label">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="ira-input" required>
                    @error('name') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="ira-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="ira-input" required>
                    @error('email') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="ira-label">Message</label>
                    <textarea name="message" rows="5" class="ira-input">{{ old('message') }}</textarea>
                    @error('message') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="ira-btn-primary w-full">Send Message</button>
            </form>
        </div>
    </section>

@endsection
