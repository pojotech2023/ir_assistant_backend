@extends('layouts.ir-assist')

@section('title', 'Dashboard - IR Assist')

@section('content')

    <div class="ira-card mb-6 p-6">
        <h2 class="text-xl font-semibold text-ira-ink">Welcome back, {{ auth()->user()->name }}</h2>
        <p class="ira-panel-subtitle mb-4">How can we help you today?</p>
        <form action="{{ route('ir-assist.search') }}" method="GET" class="flex gap-2">
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ira-muted"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3" stroke-linecap="round"/></svg>
                <input type="text" name="q" class="ira-search-input" placeholder="Search Industrial Court awards, topics, or keywords...">
            </div>
            <button type="submit" class="ira-btn-primary px-6">Search</button>
        </form>
        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-ira-muted">
            <span>Popular topics:</span>
            @foreach ($topics as $topic)
                <a href="{{ route('ir-assist.search', ['topic' => $topic->id]) }}" class="ira-badge-slate">{{ $topic->title }}</a>
            @endforeach
        </div>
    </div>

    <div class="mb-6 grid grid-cols-2 gap-4 md:grid-cols-4">
        @foreach ([
            ['label' => 'Search Awards', 'sub' => 'Find relevant Industrial Court awards', 'route' => 'ir-assist.search'],
            ['label' => 'Key Principles', 'sub' => 'Explore important legal principles', 'route' => 'ir-assist.key-principles'],
            ['label' => 'Topics', 'sub' => 'Browse by employment law topics', 'route' => 'ir-assist.topics'],
            ['label' => 'Tools', 'sub' => 'Templates, checklists & more', 'route' => 'ir-assist.tools'],
        ] as $tile)
            <a href="{{ route($tile['route']) }}" class="ira-quick-tile">
                <span class="ira-quick-tile-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><circle cx="12" cy="12" r="9"/></svg>
                </span>
                <p class="ira-panel-title">{{ $tile['label'] }}</p>
                <p class="ira-panel-subtitle">{{ $tile['sub'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="ira-card p-5 lg:col-span-2 space-y-6">
            {{-- Recent Cases --}}
            <div>
                <div class="mb-3 flex items-center justify-between">
                    <p class="ira-panel-title">Recently Viewed Cases</p>
                    <a href="{{ route('ir-assist.recent') }}" class="text-xs font-semibold text-ira-blue">View all</a>
                </div>
                <div class="space-y-3">
                    @forelse ($recentCases as $view)
                        @php($case = $view->courtCase)
                        <a href="{{ route('ir-assist.case-detail', $case) }}" class="flex items-start justify-between rounded-lg border border-ira-border p-3 hover:shadow-sm">
                            <div>
                                <p class="text-sm font-medium text-ira-ink">{{ $case->title }}</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <span class="text-xs text-ira-muted">Award Date: {{ optional($case->award_date)->format('d M Y') }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <p class="ira-panel-subtitle">No cases viewed yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Recent Topics --}}
            <div>
                <div class="mb-3 flex items-center justify-between">
                    <p class="ira-panel-title">Recently Viewed Topics</p>
                    <a href="{{ route('ir-assist.recent') }}" class="text-xs font-semibold text-ira-blue">View all</a>
                </div>
                <div class="space-y-3">
                    @forelse ($recentTopics as $view)
                        @php($topic = $view->topic)
                        <a href="{{ route('ir-assist.topics.show', $topic) }}" class="flex items-start justify-between rounded-lg border border-ira-border p-3 hover:shadow-sm">
                            <div>
                                <p class="text-sm font-medium text-ira-ink">{{ $topic->title }}</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <span class="text-xs text-ira-muted">Cases: {{ $topic->cases()->count() }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <p class="ira-panel-subtitle">No topics viewed yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        @include('ir-assist.partials.advice-card')
    </div>

@endsection
