@extends('layouts.ir-assist-admin')

@section('title', 'Edit Case - Admin')
@section('page-title', 'Edit Case')

@section('content')
    <form method="POST" action="{{ route('admin.cases.update', $case) }}" class="ira-card p-6">
        @csrf
        @method('PUT')
        @include('admin.cases._form')
        <div class="mt-6 flex gap-3">
            <button type="submit" class="ira-btn-primary">Save Changes</button>
            <a href="{{ route('admin.cases') }}" class="ira-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
