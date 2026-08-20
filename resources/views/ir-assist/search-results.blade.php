@extends('layouts.ir-assist')

@section('title', 'Search Results - IR Assist')

@section('content')

    <form action="{{ route('ir-assist.search') }}" method="GET" class="mb-6 flex gap-2">
        <div class="relative flex-1">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ira-muted"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3" stroke-linecap="round"/></svg>
            <input type="text" name="q" value="{{ request('q') }}" class="ira-search-input" placeholder="Search keyword...">
        </div>
        <button type="submit" class="ira-btn-primary px-6">Search</button>
    </form>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[260px_1fr]">
        <aside class="ira-card h-fit p-4">
            <form action="{{ route('ir-assist.search') }}" method="GET">
                <input type="hidden" name="q" value="{{ request('q') }}">

                <div class="mb-3 flex items-center justify-between">
                    <p class="ira-panel-title">Filters</p>
                    <a href="{{ route('ir-assist.search') }}" class="text-xs font-semibold text-ira-blue">Clear all</a>
                </div>

                <div class="ira-divider mb-4 pb-4">
                    <p class="ira-label">Topics</p>
                    @foreach ($topics as $topic)
                        <label class="mb-2 flex items-center gap-2 text-sm text-ira-ink">
                            <input type="checkbox" name="topics[]" value="{{ $topic->id }}"
                                @checked(in_array($topic->id, (array) request('topics', [])))
                                class="rounded border-ira-border text-ira-blue focus:ring-ira-blue">
                            {{ $topic->title }}
                        </label>
                    @endforeach
                </div>

                <div class="ira-divider mb-4 pb-4">
                    <p class="ira-label">Award Date</p>
                    <div class="mb-2">
                        <label class="ira-label mb-1">From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="ira-input">
                    </div>
                    <div>
                        <label class="ira-label mb-1">To</label>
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

                <button type="submit" class="ira-btn-primary w-full">Apply Filters</button>
            </form>
        </aside>

        <div>
            <div class="mb-4 flex items-center justify-between">
                <p class="text-sm text-ira-muted">About {{ $cases->total() }} results found</p>
            </div>

            <div class="space-y-4">
                @forelse ($cases as $case)
                    <div class="ira-card p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="mb-2 flex flex-wrap items-center gap-2">
                                    @foreach ($case->topics as $topic)
                                        <span class="ira-badge-blue">{{ $topic->title }}</span>
                                    @endforeach
                                </div>
                                <a href="{{ route('ir-assist.case-detail', $case) }}" class="text-sm font-semibold text-ira-navy hover:text-ira-blue transition-colors">
                                    {{ $case->title }}
                                </a>
                                <p class="mt-2 text-sm text-ira-muted">{{ \Illuminate\Support\Str::limit($case->summary, 180) }}</p>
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
                    <div class="ira-card p-8 text-center text-ira-muted">No cases match your search.</div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $cases->onEachSide(1)->links() }}
            </div>
        </div>
    </div>

@endsection
