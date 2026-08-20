@extends('layouts.ir-assist-guest-v2')

@section('title', 'Who We Serve - IR Assist')

@section('content')
    <section class="bg-ira-navy px-6 py-16 text-center text-white">
        <h1 class="text-3xl font-bold md:text-4xl">Who We Serve</h1>
        <p class="mx-auto mt-3 max-w-2xl text-white/70">Built for the people who make employment decisions.</p>
    </section>

    <section class="bg-white px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ([
                    ['role' => 'HR Professionals', 'desc' => 'Get fast, reliable answers for day-to-day employment decisions.'],
                    ['role' => 'Managers', 'desc' => 'Handle disciplinary and performance matters with confidence.'],
                    ['role' => 'Business Leaders', 'desc' => 'Understand the legal and business impact of key IR decisions.'],
                    ['role' => 'In-House Counsel', 'desc' => 'Cross-check case law quickly to support internal advice.'],
                ] as $item)
                    <div class="ira-card p-5 text-center">
                        <span class="ira-quick-tile-icon mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg>
                        </span>
                        <p class="ira-panel-title mt-3">{{ $item['role'] }}</p>
                        <p class="ira-panel-subtitle mt-1">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
