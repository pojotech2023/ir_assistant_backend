@extends('layouts.ir-assist')

@section('title', 'Template Library - IR Assist')
@section('page-title', 'Template Library')
@section('page-subtitle', 'Ready-to-use HR document templates')

@section('content')

    <form action="{{ route('ir-assist.templates') }}" method="GET" class="mb-4 relative">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ira-muted"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3" stroke-linecap="round"/></svg>
        <input type="text" name="q" value="{{ request('q') }}" class="ira-search-input" placeholder="Search templates...">
    </form>

    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('ir-assist.templates') }}" class="{{ ! request('category') ? 'ira-badge-blue' : 'ira-badge-slate' }} px-3 py-1.5">All</a>
        @foreach ($categories as $category)
            <a href="{{ route('ir-assist.templates', ['category' => $category]) }}" class="{{ request('category') === $category ? 'ira-badge-blue' : 'ira-badge-slate' }} px-3 py-1.5">{{ $category }}</a>
        @endforeach
    </div>

    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        @forelse ($templates as $template)
            <a href="{{ route('ir-assist.templates.download', $template) }}" class="ira-card p-4 hover:shadow-md">
                <div class="ira-quick-tile-icon mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M6 3h8l4 4v14H6z"/></svg>
                </div>
                <p class="ira-panel-title">{{ $template->title }}</p>
                <p class="ira-panel-subtitle mt-1">{{ $template->category }}</p>
            </a>
        @empty
            <div class="col-span-full ira-card p-8 text-center text-ira-muted">No templates found.</div>
        @endforelse
    </div>

@endsection
