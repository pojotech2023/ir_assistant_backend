@extends('layouts.ir-assist-admin')

@section('title', 'Admin Dashboard - IR Assist')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview of IR Assist')

@section('content')

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="ira-card p-5">
            <p class="ira-panel-subtitle">Total Users</p>
            <p class="mt-1 text-2xl font-bold text-ira-navy">{{ $userCount }}</p>
        </div>
        <div class="ira-card p-5">
            <p class="ira-panel-subtitle">Total Cases</p>
            <p class="mt-1 text-2xl font-bold text-ira-navy">{{ $caseCount }}</p>
        </div>
        <div class="ira-card p-5">
            <p class="ira-panel-subtitle">Active Subscriptions</p>
            <p class="mt-1 text-2xl font-bold text-ira-navy">{{ $activeSubscriptionCount }}</p>
        </div>
    </div>

@endsection
