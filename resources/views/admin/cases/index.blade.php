@extends('layouts.ir-assist-admin')

@section('title', 'Case Management - Admin')
@section('page-title', 'Case Management')

@section('content')

    <div class="mb-4 flex items-center justify-between gap-3">
        <form action="{{ route('admin.cases') }}" method="GET" class="max-w-sm flex-1">
            <input type="text" name="q" value="{{ request('q') }}" class="ira-input" placeholder="Search cases...">
        </form>
        <a href="{{ route('admin.cases.create') }}" class="ira-btn-primary">Add Case</a>
    </div>

    <div class="ira-card overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ira-border bg-gray-50 text-xs uppercase text-ira-muted">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Court</th>
                    <th class="px-4 py-3">Award Date</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ira-border">
                @forelse ($cases as $case)
                    <tr>
                        <td class="px-4 py-3 font-medium text-ira-ink">{{ $case->title }}</td>
                        <td class="px-4 py-3 text-ira-muted">{{ $case->court }}</td>
                        <td class="px-4 py-3 text-ira-muted">{{ optional($case->award_date)->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.cases.edit', $case) }}" class="text-ira-blue font-semibold">Edit</a>
                            <form action="{{ route('admin.cases.destroy', $case) }}" method="POST" class="inline" onsubmit="return confirm('Delete this case?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-3 font-semibold text-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-ira-muted">No cases yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $cases->links() }}</div>

@endsection
