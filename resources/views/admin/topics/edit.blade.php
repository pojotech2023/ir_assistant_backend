@extends('layouts.ir-assist-admin')

@section('title', 'Edit Topic - Admin')
@section('page-title', 'Edit Topic')

@section('content')
    <form method="POST" action="{{ route('admin.topics.update', $topic) }}" enctype="multipart/form-data" class="ira-card max-w-xl p-6">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="ira-label">Title</label>
            <input type="text" name="title" value="{{ old('title', $topic->title) }}" class="ira-input" required>
            @error('title') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="ira-label">Description</label>
            <textarea name="description" rows="3" class="ira-input">{{ old('description', $topic->description) }}</textarea>
            @error('description') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        @if ($topic->image_path)
            <div class="mb-4">
                <label class="ira-label">Current Image</label>
                <img src="{{ asset('storage/' . $topic->image_path) }}" alt="" class="h-24 w-24 rounded-lg object-cover border border-ira-border mb-2">
            </div>
        @endif
        <div class="mb-4">
            <label class="ira-label">Topic Image</label>
            <input type="file" name="image" class="ira-input" accept="image/*">
            @error('image') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="ira-btn-primary">Save Changes</button>
            <a href="{{ route('admin.topics') }}" class="ira-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
