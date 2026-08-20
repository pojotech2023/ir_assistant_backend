@extends('layouts.ir-assist-admin')

@section('title', $user->name . ' - Admin')
@section('page-title', $user->name)

@section('content')

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="ira-card p-5">
            <p class="ira-panel-title mb-3">Profile</p>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-ira-muted">Email</dt><dd>{{ $user->email }}</dd></div>
                <div class="flex justify-between"><dt class="text-ira-muted">Job Title</dt><dd>{{ $user->job_title ?: '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-ira-muted">Organization</dt><dd>{{ $user->organization ?: '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-ira-muted">Industry</dt><dd>{{ $user->industry ?: '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-ira-muted">Company Size</dt><dd>{{ $user->company_size ?: '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-ira-muted">Joined</dt><dd>{{ $user->created_at->format('d M Y') }}</dd></div>
            </dl>
        </div>

        <div class="ira-card p-5">
            <p class="ira-panel-title mb-3">Subscriptions</p>
            @forelse ($user->subscriptions as $sub)
                <div class="mb-2 flex items-center justify-between rounded-lg border border-ira-border p-3 text-sm">
                    <span>{{ $sub->plan->name }}</span>
                    <span class="ira-badge-slate">{{ $sub->status }}</span>
                </div>
            @empty
                <p class="ira-panel-subtitle">No subscriptions yet.</p>
            @endforelse

            <p class="ira-panel-title mb-3 mt-6">Favourites</p>
            @forelse ($user->favourites as $fav)
                <p class="text-sm text-ira-ink">{{ $fav->courtCase->title }}</p>
            @empty
                <p class="ira-panel-subtitle">No favourites yet.</p>
            @endforelse
        </div>
    </div>

@endsection
