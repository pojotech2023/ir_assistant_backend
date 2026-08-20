@extends('layouts.ir-assist')

@section('title', $topic->title . ' - IR Assist')

@section('content')

    {{-- Back to Topics Link --}}
    <a href="{{ route('ir-assist.topics') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-medium text-ira-blue">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Back to Topics
    </a>

    {{-- Topic Banner Card --}}
    <div class="ira-card overflow-hidden mb-6 flex flex-col md:flex-row h-auto md:h-56">
        @if ($topic->image_path)
            <div class="w-full md:w-80 shrink-0 h-48 md:h-full relative bg-ira-navy overflow-hidden">
                <img src="{{ asset('storage/' . $topic->image_path) }}" alt="{{ $topic->title }}" class="absolute inset-0 h-full w-full object-cover">
            </div>
        @else
            <div class="w-full md:w-80 shrink-0 h-48 md:h-full flex flex-col items-center justify-center bg-gradient-to-br from-ira-navy to-ira-blue p-6 text-center text-white">
                <span class="text-3xl mb-1">⚖️</span>
                <span class="text-[10px] font-bold tracking-wide uppercase text-white/50">Legal Topic</span>
            </div>
        @endif
        <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start">
                    <h1 class="text-xl font-bold text-ira-navy mb-2">{{ $topic->title }}</h1>
                    {{-- Toggle Favourite Topic --}}
                    <form method="POST" action="{{ route('ir-assist.topics.favourite', $topic) }}">
                        @csrf
                        <button type="submit" class="ira-btn-icon {{ $isTopicFavourited ? 'text-ira-blue' : '' }}" title="Favourite Topic">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $isTopicFavourited ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.9Z" stroke-linejoin="round"/></svg>
                        </button>
                    </form>
                </div>
                <p class="text-sm text-ira-ink leading-relaxed">{{ $topic->description ?: 'Browse cases, legal judgments, and advice associated with this topic.' }}</p>
            </div>
            <div class="mt-4 pt-4 border-t border-ira-border text-xs text-ira-muted flex gap-4">
                <span>Total cases: <strong>{{ $cases->total() }}</strong></span>
            </div>
        </div>
    </div>

    {{-- Filtered list grid --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[260px_1fr]">
        {{-- Scoped Filters --}}
        <aside class="ira-card h-fit p-4">
            <form action="{{ route('ir-assist.topics.show', $topic) }}" method="GET">
                <div class="mb-3 flex items-center justify-between">
                    <p class="ira-panel-title">Filters</p>
                    <a href="{{ route('ir-assist.topics.show', $topic) }}" class="text-xs font-semibold text-ira-blue">Clear all</a>
                </div>

                <div class="ira-divider mb-4 pb-4">
                    <p class="ira-label mt-3">Keyword</p>
                    <input type="text" name="q" value="{{ request('q') }}" class="ira-input" placeholder="Search within topic...">
                </div>

                <div class="ira-divider mb-4 pb-4">
                    <p class="ira-label">Award Date</p>
                    <div class="mb-2">
                        <label class="ira-label mb-1 text-[11px]">From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="ira-input">
                    </div>
                    <div>
                        <label class="ira-label mb-1 text-[11px]">To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="ira-input">
                    </div>
                </div>

                <div class="ira-divider mb-4 pb-4">
                    <p class="ira-label">Industry</p>
                    <select name="industry" class="ira-input">
                        <option value="">All industries</option>
                        @foreach ($industries as $industry)
                            <option value="{{ $industry }}" @selected(request('industry') === $industry)>{{ $industry }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <p class="ira-label">Court</p>
                    <select name="court" class="ira-input">
                        <option value="">All Courts</option>
                        @foreach ($courts as $court)
                            <option value="{{ $court }}" @selected(request('court') === $court)>{{ $court }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="ira-btn-primary w-full text-xs py-2">Apply Filters</button>
            </form>
        </aside>

        {{-- Case List --}}
        <div>
            <div class="space-y-4">
                @forelse ($cases as $case)
                    <div class="ira-card p-5 relative hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="mb-2 flex flex-wrap items-center gap-2">
                                    @foreach ($case->topics as $caseTopic)
                                        <span class="ira-badge-blue">{{ $caseTopic->title }}</span>
                                    @endforeach
                                </div>
                                <a href="{{ route('ir-assist.case-detail', $case) }}" class="text-sm font-semibold text-ira-navy hover:text-ira-blue transition-colors">
                                    {{ $case->title }}
                                </a>
                                <p class="mt-2 text-sm text-ira-muted line-clamp-2">{{ $case->summary }}</p>
                                <div class="mt-3 flex items-center gap-4 text-xs text-ira-muted">
                                    <span>Award Date: {{ optional($case->award_date)->format('d M Y') }}</span>
                                    <span>Court: {{ $case->court }}</span>
                                </div>
                            </div>

                            {{-- Bookmark Case --}}
                            <form method="POST" action="{{ route('ir-assist.favourites.toggle', $case) }}" class="shrink-0">
                                @csrf
                                @php($isCaseFavourited = in_array($case->id, $favouritedCaseIds))
                                <button type="submit" class="ira-btn-icon {{ $isCaseFavourited ? 'text-ira-blue border-ira-blue' : '' }}" title="Save Case">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $isCaseFavourited ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M6 3h12v18l-6-4-6 4Z" stroke-linejoin="round"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="ira-card p-8 text-center text-ira-muted">No cases found matching the criteria under this topic.</div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $cases->onEachSide(1)->links() }}
            </div>
        </div>
    </div>

@endsection
