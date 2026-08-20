@extends('layouts.ir-assist')

@section('title', 'AI Assistant - IR Assist')
@section('page-title', 'AI Assistant')
@section('page-subtitle', 'Your intelligent IR research companion')

@section('content')

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_260px]">
        <div class="ira-card flex h-[70vh] flex-col">
            <div class="flex-1 space-y-4 overflow-y-auto p-5">
                @if (! $conversation || $conversation->messages->isEmpty())
                    <div class="flex items-start gap-3">
                        <span class="ira-avatar bg-ira-navy">🤖</span>
                        <div class="max-w-lg rounded-xl rounded-tl-none bg-ira-blue-light p-4">
                            <p class="text-sm font-medium text-ira-ink">Hello, {{ auth()->user()->name }} 👋</p>
                            <p class="mt-1 text-sm text-ira-ink">How can I help you today?</p>
                            <p class="mt-2 text-xs text-ira-muted">Ask me anything about Industrial Cases, legal principles, or best practices.</p>
                        </div>
                    </div>
                @else
                    @foreach ($conversation->messages as $message)
                        @if ($message->role === 'user')
                            <div class="flex items-start justify-end gap-3">
                                <div class="max-w-lg rounded-xl rounded-tr-none bg-ira-blue p-4 text-white">
                                    <p class="whitespace-pre-line text-sm">{{ $message->content }}</p>
                                </div>
                            </div>
                        @else
                            <div class="flex items-start gap-3">
                                <span class="ira-avatar bg-ira-navy">🤖</span>
                                <div class="max-w-lg rounded-xl rounded-tl-none bg-ira-blue-light p-4">
                                    <p class="whitespace-pre-line text-sm text-ira-ink">{{ $message->content }}</p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <div class="ira-divider p-4">
                <form method="POST" action="{{ route('ir-assist.ai-assistant.store') }}" class="flex items-center gap-2 rounded-lg border border-ira-border bg-white px-3 py-2">
                    @csrf
                    <input type="hidden" name="conversation_id" value="{{ $conversation->id ?? '' }}">
                    <input type="text" name="message" required class="flex-1 border-0 text-sm text-ira-ink placeholder:text-ira-muted focus:outline-none focus:ring-0" placeholder="Ask a question...">
                    <button type="submit" class="ira-btn-icon border-0 bg-ira-blue text-white hover:bg-ira-blue-dark">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M22 2 11 13M22 2 15 22l-4-9-9-4Z" stroke-linejoin="round"/></svg>
                    </button>
                </form>
                <p class="mt-2 text-center text-[11px] text-ira-muted">AI responses are for general information only and not legal advice.</p>
            </div>
        </div>

        <div class="ira-card p-4">
            <div class="mb-3 flex items-center justify-between">
                <p class="ira-panel-title">History</p>
                <a href="{{ route('ir-assist.ai-assistant') }}" class="text-xs font-semibold text-ira-blue">New chat</a>
            </div>
            <div class="space-y-2">
                @forelse ($conversations as $item)
                    <a href="{{ route('ir-assist.ai-assistant', ['conversation' => $item->id]) }}"
                        class="block rounded-lg border p-2.5 text-sm hover:bg-gray-50 {{ $conversation && $conversation->id === $item->id ? 'border-ira-blue text-ira-blue' : 'border-ira-border text-ira-ink' }}">
                        {{ $item->title ?: 'Untitled conversation' }}
                    </a>
                @empty
                    <p class="ira-panel-subtitle">No conversations yet.</p>
                @endforelse
            </div>
        </div>
    </div>

@endsection
