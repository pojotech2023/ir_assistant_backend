@extends('layouts.ir-assist-guest-v2')

@section('title', 'IR Support - IR Assist')

@section('content')
    <section class="bg-ira-navy px-6 py-16 text-center text-white">
        <h1 class="text-3xl font-bold md:text-4xl">IR Support</h1>
        <p class="mx-auto mt-3 max-w-2xl text-white/70">Need hands-on support with an industrial relations matter? Talk to our consultants.</p>
    </section>

    <section class="bg-ira-bg px-6 py-16">
        <div class="mx-auto max-w-4xl">
            <div class="ira-card flex flex-col items-center gap-4 p-8 text-center md:flex-row md:justify-between md:text-left">
                <div>
                    <p class="ira-panel-title text-lg">Need tailored advice?</p>
                    <p class="ira-panel-subtitle mt-1">Talk to our consultants for personalised guidance.</p>
                </div>
                <a href="{{ route('ir-assist.v2.contact') }}" class="ira-btn-primary shrink-0">Contact Us</a>
            </div>
        </div>
    </section>
@endsection
