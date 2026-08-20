@extends('layouts.ir-assist-guest-v2')

@section('title', 'How We Help - IR Assist')

@section('content')
    <section class="bg-ira-navy px-6 py-16 text-center text-white">
        <h1 class="text-3xl font-bold md:text-4xl">Why Choose IR Assist</h1>
        <p class="mx-auto mt-3 max-w-2xl text-white/70">Everything you need to navigate industrial relations with confidence.</p>
    </section>

    <section class="bg-ira-bg px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['title' => 'AI-Powered Search', 'desc' => 'Ask a question in plain language and get grounded answers from real Industrial Court awards.'],
                    ['title' => 'Curated Case Library', 'desc' => 'Browse a growing library of summarized cases, organized by topic and outcome.'],
                    ['title' => 'Ready-to-Use Templates', 'desc' => 'Draft letters, notices, and reports faster with templates built for IR practice.'],
                    ['title' => 'Always Up to Date', 'desc' => 'New rulings and legal principles are added continuously, so you stay current.'],
                    ['title' => 'Built for Teams', 'desc' => 'Share favourites and findings across your HR and legal teams.'],
                    ['title' => 'Bank-Grade Security', 'desc' => 'Your data and searches stay private and confidential, always.'],
                ] as $feature)
                    <div class="ira-card p-6">
                        <div class="ira-quick-tile-icon mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <p class="ira-panel-title">{{ $feature['title'] }}</p>
                        <p class="ira-panel-subtitle mt-1">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
