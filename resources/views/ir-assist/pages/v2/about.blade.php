@extends('layouts.ir-assist-guest-v2')

@section('title', 'About Us - IR Assist')

@section('content')
    <section class="bg-ira-navy px-6 py-16 text-center text-white">
        <h1 class="text-3xl font-bold md:text-4xl">About Us</h1>
        <p class="mx-auto mt-3 max-w-2xl text-white/70">Our mission, story, and the team behind IR Assist.</p>
    </section>

    {{-- Our History --}}
    <section class="irx-history-section">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mx-auto mb-16 max-w-3xl text-center">
                <h2 class="irx-history-title">We've got your industrial relations future in mind</h2>
                <p class="irx-history-sub mt-4">
                    We provide a single, AI-powered service giving HR teams fast access to summarized Industrial Court awards and the legal principles behind them.
                </p>
            </div>

            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <h3 class="irx-history-side-title mb-4">Our History</h3>
                    <p class="irx-history-text">
                        IR Assist was founded to close the gap between complex Industrial Court rulings and the day-to-day decisions HR teams have to make. What started as an internal research tool for a small group of consultants has grown into a full AI-powered assistant, trusted by HR professionals, managers, and in-house counsel to make confident, legally sound calls.
                    </p>
                </div>
                <div class="lg:col-span-5 lg:col-start-8">
                    <div class="irx-history-img-wrap">
                        <div class="irx-history-shape irx-shape-a"></div>
                        <div class="irx-history-shape irx-shape-b"></div>
                        <img src="{{ asset('img/slider/back2.jfif') }}" alt="Our History" class="irx-history-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white px-6 py-16">
        <div class="mx-auto max-w-4xl">
            <div class="ira-card p-6">
                <p class="text-sm leading-relaxed text-ira-ink">
                    Placeholder company description for design purposes only.
                </p>
            </div>
        </div>
    </section>

    <style>
        .irx-history-section {
            background: #ffffff;
            padding: 100px 0;
            overflow: hidden;
        }
        .irx-history-title {
            font-size: clamp(2rem, 4vw, 2.75rem);
            font-weight: 800;
            color: #0b2a5c;
            line-height: 1.2;
        }
        .irx-history-sub {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #64748b;
        }
        .irx-history-side-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0b2a5c;
        }
        .irx-history-text {
            font-size: 1rem;
            line-height: 1.8;
            color: #475569;
        }
        @keyframes irxBlobMorph {
            0%, 100% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; transform: translate(0, 0) scale(1); }
            33% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; transform: translate(8px, -12px) scale(1.02); }
            66% { border-radius: 50% 60% 40% 70% / 50% 60% 30% 60%; transform: translate(-8px, 8px) scale(0.98); }
        }
        .irx-history-img-wrap {
            position: relative;
            z-index: 2;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(11, 42, 92, 0.15);
            aspect-ratio: 1 / 1;
            animation: irxBlobMorph 8s ease-in-out infinite;
        }
        .irx-history-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .irx-history-shape {
            position: absolute;
            border-radius: 50%;
            z-index: 1;
        }
        .irx-shape-a {
            width: 90px;
            height: 90px;
            background: #2f5fe0;
            opacity: 0.15;
            top: -20px;
            right: 10%;
        }
        .irx-shape-b {
            width: 60px;
            height: 60px;
            background: #0b2a5c;
            opacity: 0.12;
            bottom: -10px;
            left: 5%;
        }
    </style>
@endsection
