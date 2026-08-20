@extends('layouts.ir-assist-admin')

@section('title', 'Template Management - Admin')
@section('page-title', 'Template Management')

@section('content')

    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.templates.create') }}" class="ira-btn-primary">Add Template</a>
    </div>

    <div class="ira-card overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ira-border bg-gray-50 text-xs uppercase text-ira-muted">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">File</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ira-border">
                @forelse ($templates as $template)
                    <tr>
                        <td class="px-4 py-3 font-medium text-ira-ink">{{ $template->title }}</td>
                        <td class="px-4 py-3 text-ira-muted">{{ $template->category }}</td>
                        <td class="px-4 py-3 text-ira-muted">{{ $template->file_path ? 'Uploaded' : '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.templates.edit', $template) }}" class="font-semibold text-ira-blue">Edit</a>
                            <form action="{{ route('admin.templates.destroy', $template) }}" method="POST" class="inline" onsubmit="return confirm('Delete this template?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-3 font-semibold text-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-ira-muted">No templates yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $templates->links() }}</div>

@endsection
