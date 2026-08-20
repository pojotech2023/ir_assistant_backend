@extends('layouts.ir-assist-admin')

@section('title', 'Edit Pricing Plan - Admin')
@section('page-title', 'Edit Pricing Plan')

@section('content')
    <form method="POST" action="{{ route('admin.pricing-plans.update', $plan) }}" class="ira-card max-w-xl p-6">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="ira-label">Name</label>
            <input type="text" name="name" value="{{ old('name', $plan->name) }}" class="ira-input" required>
            @error('name') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4 grid grid-cols-2 gap-4">
            <div>
                <label class="ira-label">Price (RM)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $plan->price) }}" class="ira-input" required>
                @error('price') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="ira-label">Billing Period</label>
                <select name="billing_period" class="ira-input">
                    <option value="monthly" @selected(old('billing_period', $plan->billing_period) === 'monthly')>Monthly</option>
                    <option value="yearly" @selected(old('billing_period', $plan->billing_period) === 'yearly')>Yearly</option>
                </select>
            </div>
        </div>
        <div class="mb-4">
            <label class="ira-label">Features (one per line)</label>
            <textarea name="features" rows="4" class="ira-input">{{ old('features', implode("\n", $plan->features ?? [])) }}</textarea>
        </div>
        <label class="mb-4 flex items-center gap-2 text-sm text-ira-ink">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $plan->is_active)) class="rounded border-ira-border text-ira-blue focus:ring-ira-blue">
            Active (visible on pricing page)
        </label>
        <div class="flex gap-3">
            <button type="submit" class="ira-btn-primary">Save Changes</button>
            <a href="{{ route('admin.pricing-plans') }}" class="ira-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
