@extends('layouts.ir-assist')

@section('title', ($title ?? 'IR Assist') . ' - IR Assist')
@section('page-title', $title ?? '')

@section('content')

    <div class="ira-card p-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (range(1, 6) as $i)
                <div class="rounded-lg border border-ira-border p-4">
                    <div class="ira-quick-tile-icon mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><circle cx="12" cy="12" r="9"/></svg>
                    </div>
                    <p class="ira-panel-title">Item {{ $i }}</p>
                    <p class="ira-panel-subtitle mt-1">Placeholder description</p>
                </div>
            @endforeach
        </div>
    </div>

@endsection
