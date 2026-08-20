@extends('layouts.ir-assist-guest')

@section('title', 'Payment - IR Assist')

@section('content')
    <div class="mx-auto flex max-w-md flex-col items-center px-6 py-20 text-center">
        @if ($success)
            <div class="ira-quick-tile-icon mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6"><path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-ira-navy">Payment successful</h1>
            <p class="ira-panel-subtitle mt-2">Order {{ $orderId }} has been confirmed. Your subscription is now active.</p>
            <a href="{{ route('ir-assist.dashboard') }}" class="ira-btn-primary mt-6">Go to Dashboard</a>
        @else
            <h1 class="text-2xl font-bold text-ira-navy">Payment not completed</h1>
            <p class="ira-panel-subtitle mt-2">Order {{ $orderId }} could not be confirmed. Please try again.</p>
            <a href="{{ route('pricing') }}" class="ira-btn-primary mt-6">Back to Pricing</a>
        @endif
    </div>
@endsection
