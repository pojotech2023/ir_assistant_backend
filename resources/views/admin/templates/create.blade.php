@extends('layouts.ir-assist-admin')

@section('title', 'Add Template - Admin')
@section('page-title', 'Add Template')

@section('content')
    <form method="POST" action="{{ route('admin.templates.store') }}" enctype="multipart/form-data" class="ira-card max-w-xl p-6">
        @csrf
        <div class="mb-4">
            <label class="ira-label">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="ira-input" required>
            @error('title') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="ira-label">Category</label>
            <input type="text" name="category" value="{{ old('category') }}" class="ira-input">
        </div>
        <div class="mb-4">
            <label class="ira-label">Description</label>
            <textarea name="description" rows="3" class="ira-input">{{ old('description') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="ira-label">File</label>
            <input type="file" name="file" class="ira-input">
            @error('file') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="ira-btn-primary">Create Template</button>
            <a href="{{ route('admin.templates') }}" class="ira-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
