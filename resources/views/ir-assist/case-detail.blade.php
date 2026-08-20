@extends('layouts.ir-assist')

@section('title', $case->title . ' - IR Assist')

@section('content')

    <a href="{{ route('ir-assist.search') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-medium text-ira-blue">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Back to results
    </a>

    <div class="ira-card mb-6 p-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="mb-2 flex items-center gap-2">
                    @foreach ($case->topics as $topic)
                        <span class="ira-badge-blue">{{ $topic->title }}</span>
                    @endforeach
                </div>
                <h1 class="text-lg font-semibold text-ira-navy">{{ $case->title }}</h1>
                <p class="ira-panel-subtitle mt-1">Award Date: {{ optional($case->award_date)->format('d M Y') }} &middot; Case No. {{ $case->case_no }}</p>
            </div>
            <form method="POST" action="{{ route('ir-assist.favourites.toggle', $case) }}">
                @csrf
                <button type="submit" class="ira-btn-icon {{ $isFavourited ? 'text-ira-blue' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $isFavourited ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M6 3h12v18l-6-4-6 4Z" stroke-linejoin="round"/></svg>
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_320px]">
        <div class="ira-card space-y-6 p-5">
            <div>
                <p class="ira-panel-title mb-2">Case Summary</p>
                <p class="text-sm leading-relaxed text-ira-ink">{{ $case->summary }}</p>
            </div>

            @if ($case->facts)
                <div>
                    <p class="ira-panel-title mb-2">Facts</p>
                    <p class="text-sm leading-relaxed text-ira-ink">{{ $case->facts }}</p>
                </div>
            @endif

            @if ($case->issues)
                <div>
                    <p class="ira-panel-title mb-2">Issues</p>
                    <p class="text-sm leading-relaxed text-ira-ink">{{ $case->issues }}</p>
                </div>
            @endif

            @if ($case->decision)
                <div>
                    <p class="ira-panel-title mb-2">Decision</p>
                    <p class="text-sm leading-relaxed text-ira-ink">{{ $case->decision }}</p>
                </div>
            @endif

            @if ($case->principles)
                <div>
                    <p class="ira-panel-title mb-2">Key Principles</p>
                    <p class="text-sm leading-relaxed text-ira-ink">{{ $case->principles }}</p>
                </div>
            @endif

            @if ($relatedCases->isNotEmpty())
                <div>
                    <p class="ira-panel-title mb-2">Related Cases</p>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        @foreach ($relatedCases as $related)
                            <a href="{{ route('ir-assist.case-detail', $related) }}" class="rounded-lg border border-ira-border p-3 hover:shadow-sm">
                                <p class="text-sm font-medium text-ira-ink">{{ $related->title }}</p>
                                <p class="mt-1 text-xs text-ira-muted">Award Date: {{ optional($related->award_date)->format('d M Y') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="ira-card p-4">
                <p class="ira-panel-title mb-3">Case Details</p>
                <dl class="space-y-2 text-sm">
                    @foreach ([
                        'Industry' => $case->industry,
                        'Employment Type' => $case->employment_type,
                        'Court' => $case->court,
                        'Outcome' => $case->outcome,
                    ] as $label => $value)
                        <div class="flex items-center justify-between">
                            <dt class="text-ira-muted">{{ $label }}</dt>
                            <dd class="font-medium text-ira-ink">{{ $value ?: '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            @include('ir-assist.partials.advice-card')
        </div>
    </div>

@endsection
