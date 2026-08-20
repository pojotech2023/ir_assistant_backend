@extends('layouts.ir-assist-admin')

@section('title', 'Pricing Management - Admin')
@section('page-title', 'Pricing Management')

@section('content')

    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.pricing-plans.create') }}" class="ira-btn-primary">Add Plan</a>
    </div>

    <div class="ira-card overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ira-border bg-gray-50 text-xs uppercase text-ira-muted">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Price</th>
                    <th class="px-4 py-3">Billing</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ira-border">
                @forelse ($plans as $plan)
                    <tr>
                        <td class="px-4 py-3 font-medium text-ira-ink">{{ $plan->name }}</td>
                        <td class="px-4 py-3 text-ira-muted">RM{{ number_format($plan->price, 2) }}</td>
                        <td class="px-4 py-3 text-ira-muted">{{ $plan->billing_period }}</td>
                        <td class="px-4 py-3">
                            <span class="{{ $plan->is_active ? 'ira-badge-blue' : 'ira-badge-slate' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.pricing-plans.edit', $plan) }}" class="font-semibold text-ira-blue">Edit</a>
                            <form action="{{ route('admin.pricing-plans.destroy', $plan) }}" method="POST" class="inline" onsubmit="return confirm('Delete this plan?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-3 font-semibold text-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-ira-muted">No pricing plans yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
