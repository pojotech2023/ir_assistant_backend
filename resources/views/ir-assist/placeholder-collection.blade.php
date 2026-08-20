@extends('layouts.ir-assist')

@section('title', $title . ' - IR Assist')
@section('page-title', $title)

@section('content')

    <div class="ira-card p-4">
        @if ($items->isEmpty())
            <p class="ira-panel-subtitle p-4 text-center">Nothing here yet.</p>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    <a href="{{ route($itemRouteName, $itemRouteParam($item)) }}" class="rounded-lg border border-ira-border p-4 hover:shadow-md">
                        <p class="ira-panel-title">{{ $itemLabel($item) }}</p>
                        <p class="ira-panel-subtitle mt-1">{{ $itemSub($item) }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

@endsection
