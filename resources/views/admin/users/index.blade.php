@extends('layouts.ir-assist-admin')

@section('title', 'Users Management - Admin')
@section('page-title', 'Users Management')

@section('content')

    <div class="ira-card overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ira-border bg-gray-50 text-xs uppercase text-ira-muted">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Organization</th>
                    <th class="px-4 py-3">Subscription</th>
                    <th class="px-4 py-3">Joined</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ira-border">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.users.show', $user) }}" class="font-medium text-ira-blue">{{ $user->name }}</a>
                        </td>
                        <td class="px-4 py-3 text-ira-ink">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-ira-muted">{{ $user->organization ?: '—' }}</td>
                        <td class="px-4 py-3">
                            @php($sub = $user->subscriptions->firstWhere('status', 'active'))
                            @if ($sub)
                                <span class="ira-badge-blue">{{ $sub->plan->name }}</span>
                            @else
                                <span class="ira-badge-slate">None</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-ira-muted">{{ $user->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-ira-muted">No users yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>

@endsection
