@extends('layouts.ir-assist')

@section('title', 'Recent History - IR Assist')
@section('page-title', 'Recent Viewed')
@section('page-subtitle', 'Your recently viewed cases and topics')

@section('content')

    <div class="mb-6 flex border-b border-ira-border">
        <button id="tab-cases" onclick="switchTab('cases')" class="px-6 py-3 text-sm font-semibold border-b-2 border-ira-blue text-ira-blue focus:outline-none transition-colors">
            Recently Viewed Cases ({{ $recentCases->count() }})
        </button>
        <button id="tab-topics" onclick="switchTab('topics')" class="px-6 py-3 text-sm font-semibold border-b-2 border-transparent text-ira-muted hover:text-ira-ink focus:outline-none transition-colors">
            Recently Viewed Topics ({{ $recentTopics->count() }})
        </button>
    </div>

    {{-- Recently Viewed Cases Tab Content --}}
    <div id="content-cases" class="space-y-4 tab-content">
        @forelse ($recentCases as $view)
            @php($case = $view->courtCase)
            <a href="{{ route('ir-assist.case-detail', $case) }}" class="ira-card block p-4 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start gap-4">
                    <div class="flex-1">
                        <div class="mb-2 flex flex-wrap items-center gap-2">
                            @foreach ($case->topics as $topic)
                                <span class="ira-badge-blue">{{ $topic->title }}</span>
                            @endforeach
                        </div>
                        <p class="text-sm font-semibold text-ira-navy hover:text-ira-blue transition-colors">
                            {{ $case->title }}
                        </p>
                        <p class="mt-2 text-sm text-ira-muted line-clamp-2">{{ $case->summary }}</p>
                        <div class="mt-3 flex items-center justify-between text-xs text-ira-muted">
                            <div class="flex items-center gap-4">
                                <span>Award Date: {{ optional($case->award_date)->format('d M Y') }}</span>
                                <span>Court: {{ $case->court }}</span>
                            </div>
                            <span>Viewed: {{ $view->viewed_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="ira-card p-12 text-center">
                <p class="text-ira-muted">You haven't viewed any cases yet.</p>
                <a href="{{ route('ir-assist.search') }}" class="ira-btn-primary mt-4">Browse Cases</a>
            </div>
        @endforelse
    </div>

    {{-- Recently Viewed Topics Tab Content --}}
    <div id="content-topics" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 tab-content hidden">
        @forelse ($recentTopics as $view)
            @php($topic = $view->topic)
            <div class="ira-card overflow-hidden flex flex-col group transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                {{-- Card Image / Header --}}
                <div class="relative h-48 w-full bg-ira-navy overflow-hidden">
                    @if ($topic->image_path)
                        <img src="{{ asset('storage/' . $topic->image_path) }}" alt="{{ $topic->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @else
                        <div class="h-full w-full flex flex-col items-center justify-center bg-gradient-to-br from-ira-navy to-ira-blue p-6 text-center text-white">
                            <span class="text-3xl mb-1">⚖️</span>
                            <span class="text-[10px] font-bold tracking-wide uppercase text-white/50">Legal Topic</span>
                        </div>
                    @endif
                </div>

                {{-- Card Content --}}
                <div class="flex flex-1 flex-col p-5">
                    <h3 class="text-base font-bold text-ira-navy group-hover:text-ira-blue transition-colors mb-2">
                        {{ $topic->title }}
                    </h3>
                    <p class="text-sm text-ira-muted line-clamp-3 mb-4 flex-1">
                        {{ $topic->description }}
                    </p>
                    <div class="pt-4 border-t border-ira-border flex justify-between items-center text-xs text-ira-muted">
                        <span>Viewed: {{ $view->viewed_at->diffForHumans() }}</span>
                        <a href="{{ route('ir-assist.topics.show', $topic) }}" class="ira-btn-primary py-1.5 px-4 text-xs font-semibold rounded-lg">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="ira-card p-12 text-center col-span-full">
                <p class="text-ira-muted">You haven't viewed any topics yet.</p>
                <a href="{{ route('ir-assist.topics') }}" class="ira-btn-primary mt-4">Browse Topics</a>
            </div>
        @endforelse
    </div>

    <script>
        function switchTab(tab) {
            const tabs = ['cases', 'topics'];
            
            tabs.forEach(t => {
                const btn = document.getElementById('tab-' + t);
                const content = document.getElementById('content-' + t);
                
                if (t === tab) {
                    btn.classList.add('border-ira-blue', 'text-ira-blue');
                    btn.classList.remove('border-transparent', 'text-ira-muted');
                    content.classList.remove('hidden');
                    if (t === 'topics') {
                        content.classList.add('grid');
                    }
                } else {
                    btn.classList.remove('border-ira-blue', 'text-ira-blue');
                    btn.classList.add('border-transparent', 'text-ira-muted');
                    content.classList.add('hidden');
                    if (t === 'topics') {
                        content.classList.remove('grid');
                    }
                }
            });
        }
    </script>
@endsection
