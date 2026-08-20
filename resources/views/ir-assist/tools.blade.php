@extends('layouts.ir-assist')

@php($active = 'tools')
@section('title', 'Tools & Resources - IR Assist')
@section('page-title', 'Tools & Resources')
@section('page-subtitle', 'Practical tools to support your IR work')

@section('content')

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_280px]">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ([
                ['label' => 'Checklist Library', 'sub' => 'Step-by-step guides for HR processes', 'icon' => 'list'],
                ['label' => 'Penalty Guidelines', 'sub' => 'Guidelines for appropriate penalties', 'icon' => 'scale'],
                ['label' => 'Leave Calculator', 'sub' => 'Calculate leave entitlements and balances', 'icon' => 'calc'],
                ['label' => 'Notice Period Calculator', 'sub' => 'Calculate notice period requirements', 'icon' => 'clock'],
                ['label' => 'Document Generator', 'sub' => 'Generate quality HR documents', 'icon' => 'file'],
                ['label' => 'Case Comparator', 'sub' => 'Compare and contrast similar cases', 'icon' => 'compare'],
            ] as $tool)
                <div class="ira-card p-4">
                    <div class="ira-quick-tile-icon mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><circle cx="12" cy="12" r="9"/></svg>
                    </div>
                    <p class="ira-panel-title">{{ $tool['label'] }}</p>
                    <p class="ira-panel-subtitle mt-1">{{ $tool['sub'] }}</p>
                </div>
            @endforeach
        </div>

        @include('ir-assist.partials.advice-card')
    </div>

@endsection
