@extends('layouts.ir-assist')

@section('title', 'Browse Topics - IR Assist')
@section('page-title', 'Employment Law Topics')
@section('page-subtitle', 'Browse and filter cases by topics')

@section('content')
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($topics as $topic)
            <div class="ira-card overflow-hidden flex flex-col group transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                {{-- Card Image / Header --}}
                <div class="relative h-48 w-full bg-ira-navy overflow-hidden">
                    @if ($topic->image_path)
                        <img src="{{ asset('storage/' . $topic->image_path) }}" alt="{{ $topic->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @else
                        <div class="h-full w-full flex flex-col items-center justify-center bg-gradient-to-br from-ira-navy to-ira-blue p-6 text-center text-white">
                            <span class="ira-avatar bg-white/20 text-white mb-2 text-2xl">⚖️</span>
                            <span class="text-xs font-semibold tracking-wide uppercase text-white/60">Legal Topic</span>
                        </div>
                    @endif

                    {{-- Favourite Toggle Button --}}
                    <div class="absolute top-3 right-3 z-10">
                        <form method="POST" action="{{ route('ir-assist.topics.favourite', $topic) }}">
                            @csrf
                            @php($isTopicFavourited = in_array($topic->id, $favouritedTopicIds))
                            <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-white text-ira-muted hover:text-ira-blue shadow hover:scale-110 transition-transform {{ $isTopicFavourited ? 'text-ira-blue' : '' }}" title="Favourite Topic">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $isTopicFavourited ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.9Z" stroke-linejoin="round"/></svg>
                            </button>
                        </form>
                    </div>

                    <div class="absolute bottom-3 left-3">
                        <span class="ira-badge bg-white/95 text-ira-navy-dark shadow-sm backdrop-blur">
                            {{ $topic->cases_count }} {{ Str::plural('case', $topic->cases_count) }}
                        </span>
                    </div>
                </div>

                {{-- Card Content --}}
                <div class="flex flex-1 flex-col p-5">
                    <h3 class="text-base font-bold text-ira-navy group-hover:text-ira-blue transition-colors mb-2">
                        {{ $topic->title }}
                    </h3>
                    <p class="text-sm text-ira-muted line-clamp-3 mb-4 flex-1">
                        {{ $topic->description ?: 'No description available for this topic. Browse case templates, legal awards, and principles related to this category.' }}
                    </p>
                    <div class="pt-4 border-t border-ira-border flex justify-between items-center">
                        <span class="text-xs text-ira-muted">Click to view awards</span>
                        <a href="{{ route('ir-assist.topics.show', $topic) }}" class="ira-btn-primary py-1.5 px-4 text-xs font-semibold rounded-lg">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="ira-card p-12 text-center col-span-full">
                <p class="text-ira-muted mb-4">No topics have been added yet.</p>
            </div>
        @endforelse
    </div>
@endsection
