@extends('layouts.ir-assist-admin')

@section('title', 'Add Case - Admin')
@section('page-title', 'Add Case')

@section('content')
    <form method="POST" action="{{ route('admin.cases.store') }}" class="ira-card p-6">
        @csrf
        @include('admin.cases._form')
        <div class="mt-6 flex gap-3">
            <button type="submit" class="ira-btn-primary">Create Case</button>
            <a href="{{ route('admin.cases') }}" class="ira-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
