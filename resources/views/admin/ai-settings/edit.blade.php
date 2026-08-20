@extends('layouts.ir-assist-admin')

@section('title', 'AI Assistant Management - Admin')
@section('page-title', 'AI Assistant Management')

@section('content')

    @unless ($configured)
        <div class="mb-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-700">
            No ANTHROPIC_API_KEY is set in .env yet — the AI Assistant will show a "not configured" message to users until one is added.
        </div>
    @endunless

    <form method="POST" action="{{ route('admin.ai-settings.update') }}" class="ira-card max-w-2xl p-6">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="ira-label">System Prompt</label>
            <textarea name="system_prompt" rows="5" class="ira-input">{{ old('system_prompt', $settings->system_prompt) }}</textarea>
        </div>
        <div class="mb-4 grid grid-cols-2 gap-4">
            <div>
                <label class="ira-label">Model</label>
                <input type="text" name="model" value="{{ old('model', $settings->model) }}" class="ira-input" required>
            </div>
            <div>
                <label class="ira-label">Temperature (0–1)</label>
                <input type="number" step="0.1" min="0" max="1" name="temperature" value="{{ old('temperature', $settings->temperature) }}" class="ira-input" required>
            </div>
        </div>
        <button type="submit" class="ira-btn-primary">Save Settings</button>
    </form>

@endsection
