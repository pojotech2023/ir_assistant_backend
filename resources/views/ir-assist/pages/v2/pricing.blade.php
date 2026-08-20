@extends('layouts.ir-assist-guest-v2')

@section('title', 'Pricing - IR Assist')

@section('content')
    <section class="bg-ira-navy px-6 py-16 text-center text-white">
        <h1 class="text-3xl font-bold md:text-4xl">Simple, transparent pricing</h1>
        <p class="mx-auto mt-3 max-w-2xl text-white/70">Choose the plan that fits your organization.</p>
    </section>

    <section class="bg-white px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($plans as $plan)
                    <div class="ira-card flex flex-col p-6">
                        <p class="text-sm font-semibold text-ira-blue">{{ $plan->name }}</p>
                        <p class="mt-2 text-3xl font-bold text-ira-navy">
                            RM{{ number_format($plan->price, 0) }}
                            <span class="text-sm font-normal text-ira-muted">/ {{ $plan->billing_period }}</span>
                        </p>
                        <ul class="mt-4 flex-1 space-y-2 text-sm text-ira-ink">
                            @foreach ($plan->features ?? [] as $feature)
                                <li class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 h-4 w-4 shrink-0 text-ira-blue"><path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('pricing.checkout', $plan) }}" class="ira-btn-primary mt-6 w-full">Choose {{ $plan->name }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
