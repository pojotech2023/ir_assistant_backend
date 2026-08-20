@extends('layouts.ir-assist-admin')

@section('title', 'Topics Management - Admin')
@section('page-title', 'Topics Management')

@section('content')

    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.topics.create') }}" class="ira-btn-primary">Add Topic</a>
    </div>

    <div class="ira-card overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ira-border bg-gray-50 text-xs uppercase text-ira-muted">
                <tr>
                    <th class="px-4 py-3 w-16">Image</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Cases</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ira-border">
                @forelse ($topics as $topic)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($topic->image_path)
                                <img src="{{ asset('storage/' . $topic->image_path) }}" alt="" class="h-10 w-10 rounded-lg object-cover border border-ira-border">
                            @else
                                <div class="h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center text-ira-muted border border-ira-border font-bold text-[10px]">
                                    NO IMG
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-ira-ink">{{ $topic->title }}</td>
                        <td class="px-4 py-3 text-ira-muted">{{ $topic->cases_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.topics.edit', $topic) }}" class="font-semibold text-ira-blue">Edit</a>
                            <form action="{{ route('admin.topics.destroy', $topic) }}" method="POST" class="inline" onsubmit="return confirm('Delete this topic?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-3 font-semibold text-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-ira-muted">No topics yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $topics->links() }}</div>

@endsection
