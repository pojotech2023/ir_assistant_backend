@extends('layouts.ir-assist-guest-v2')

@section('title', 'IR Assist - Your Industrial Relations Assistant')

@section('content')

    {{-- Hero with background image slider --}}
    <section class="relative isolate flex min-h-[560px] items-center overflow-hidden text-white">
        <div class="ira-hero-slide absolute inset-0 bg-cover bg-center opacity-100 transition-opacity duration-1000 ease-in-out" style="background-image: url('{{ asset('img/slider/back1.jpg') }}')"></div>
        <div class="ira-hero-slide absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000 ease-in-out" style="background-image: url('{{ asset('img/slider/back2.jfif') }}')"></div>
        <div class="ira-hero-slide absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000 ease-in-out" style="background-image: url('{{ asset('img/slider/back3.jfif') }}')"></div>
        <div class="absolute inset-0 bg-ira-navy-dark/60"></div>

        <div class="relative mx-auto max-w-4xl px-6 py-24 text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-wide text-white/80">
                Industrial Relations, Simplified by AI
            </span>
            <h1 class="mt-6 text-4xl font-bold leading-tight md:text-6xl">
                Confident, Legally Sound Decisions — Every Time
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-white/70">
                Concise summaries of Industrial Court awards and key legal principles, powered by AI, so HR professionals and business leaders never have to guess.
            </p>
            <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('login') }}" class="ira-btn-primary flex items-center gap-2 bg-white px-8 py-3 text-ira-navy hover:bg-white/90">
                    Get Started
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <a href="{{ route('ir-assist.v2.contact') }}" class="ira-btn-secondary border-white/30 bg-transparent px-8 py-3 text-white hover:bg-white/10">Request Demo</a>
            </div>

            <div class="mt-8 flex items-center justify-center gap-2">
                <button type="button" class="ira-hero-dot h-2 w-6 rounded-full bg-white transition-all" data-index="0" aria-label="Slide 1"></button>
                <button type="button" class="ira-hero-dot h-2 w-2 rounded-full bg-white/40 transition-all" data-index="1" aria-label="Slide 2"></button>
                <button type="button" class="ira-hero-dot h-2 w-2 rounded-full bg-white/40 transition-all" data-index="2" aria-label="Slide 3"></button>
            </div>
        </div>
    </section>

    {{-- Stats strip --}}
    <section class="border-b border-ira-blue-dark bg-ira-blue px-6 py-12">
        <div class="mx-auto grid max-w-6xl grid-cols-2 gap-6 text-center md:grid-cols-4">
            @foreach ([
                ['value' => '500+', 'label' => 'Cases Analyzed'],
                ['value' => '15+', 'label' => 'Practice Areas'],
                ['value' => '24/7', 'label' => 'AI Assistant'],
                ['value' => '100%', 'label' => 'Confidential'],
            ] as $stat)
                <div>
                    <p class="text-3xl font-bold text-white md:text-4xl">{{ $stat['value'] }}</p>
                    <p class="mt-1 text-sm text-white/70">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- About the founders / stats showcase --}}
    <section class="irx-about-section">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mb-16 grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <h2 class="irx-about-heading">About<br>IR Assist</h2>
                </div>
                <div class="lg:col-span-6 lg:col-start-7">
                    <p class="irx-about-desc">
                        Founded on the principle that every HR decision should be backed by real precedent, IR Assist was built to redefine how industrial relations guidance is delivered.
                    </p>
                    <p class="irx-about-desc mb-4">
                        By combining a curated library of Industrial Court awards with AI-powered search, we give HR teams a fast, reliable path from question to confident decision.
                    </p>
                    <a href="{{ route('ir-assist.v2.about') }}" class="irx-about-link">
                        <span class="irx-link-text">Discover Our Story</span>
                        <span class="irx-link-btn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="irx-stat-wrap irx-shape-1">
                    <div class="irx-stat-card">
                        <div class="irx-stat-bg" style="background-image: url('{{ asset('img/slider/back1.jpg') }}')"></div>
                        <div class="irx-stat-content irx-content-bottom">
                            <div class="irx-stat-num">10<span class="irx-stat-suffix">+</span></div>
                            <p class="irx-stat-text">Years of industrial<br>relations expertise.</p>
                        </div>
                    </div>
                </div>

                <div class="irx-stat-wrap irx-shape-2 lg:mt-16">
                    <div class="irx-stat-card">
                        <div class="irx-stat-bg" style="background-image: url('{{ asset('img/slider/back2.jfif') }}')"></div>
                        <div class="irx-stat-content irx-content-center">
                            <div class="irx-stat-num">500<span class="irx-stat-suffix">+</span></div>
                            <p class="irx-stat-text">Cases summarized and searchable.</p>
                        </div>
                    </div>
                </div>

                <div class="irx-stat-wrap irx-shape-3">
                    <div class="irx-stat-card">
                        <div class="irx-stat-bg" style="background-image: url('{{ asset('img/slider/back3.jfif') }}')"></div>
                        <div class="irx-stat-content irx-content-bottom">
                            <div class="irx-stat-num">50<span class="irx-stat-suffix">+</span></div>
                            <p class="irx-stat-text">HR teams trusting IR Assist.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sticky stacking service cards --}}
    <section class="irx-sticky-cards-section">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mx-auto mb-16 max-w-2xl text-center">
                <div class="irx-section-label">Our Services</div>
                <h2 class="irx-section-title">Comprehensive IR Solutions</h2>
            </div>

            <div class="irx-sticky-cards-wrapper">
                <div class="irx-sticky-card" style="top:100px;">
                    <div class="irx-card-inner-grid">
                        <div class="irx-card-col">
                            <div class="irx-card-tags">
                                <span class="irx-tag">AI</span>
                                <span class="irx-tag">SEARCH</span>
                            </div>
                            <div class="irx-card-img-wrap">
                                <img src="{{ asset('img/slider/back1.jpg') }}" alt="AI-Powered Case Search" loading="lazy">
                            </div>
                        </div>
                        <div class="irx-card-col">
                            <h3 class="irx-card-title">AI-Powered Case Search</h3>
                            <ul class="irx-card-list">
                                <li>Ask questions in plain language</li>
                                <li>Grounded answers from real Industrial Court awards</li>
                                <li>Filter results by topic, outcome, and date</li>
                                <li>Save searches to your favourites</li>
                                <li>Share results with your team</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="irx-sticky-card" style="top:100px;">
                    <div class="irx-card-inner-grid">
                        <div class="irx-card-col">
                            <div class="irx-card-tags">
                                <span class="irx-tag">LIBRARY</span>
                                <span class="irx-tag">CASES</span>
                            </div>
                            <div class="irx-card-img-wrap">
                                <img src="{{ asset('img/slider/back2.jfif') }}" alt="Curated Case Library" loading="lazy">
                            </div>
                        </div>
                        <div class="irx-card-col">
                            <h3 class="irx-card-title">Curated Case Library</h3>
                            <ul class="irx-card-list">
                                <li>Concise summaries of Industrial Court awards</li>
                                <li>Organized by topic and legal principle</li>
                                <li>Continuously updated with new rulings</li>
                                <li>Bookmark cases for quick recall</li>
                                <li>Cross-reference related judgments</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="irx-sticky-card" style="top:100px;">
                    <div class="irx-card-inner-grid">
                        <div class="irx-card-col">
                            <div class="irx-card-tags">
                                <span class="irx-tag">TEMPLATES</span>
                                <span class="irx-tag">DRAFTING</span>
                            </div>
                            <div class="irx-card-img-wrap">
                                <img src="{{ asset('img/slider/back3.jfif') }}" alt="Ready-to-Use Templates" loading="lazy">
                            </div>
                        </div>
                        <div class="irx-card-col">
                            <h3 class="irx-card-title">Ready-to-Use Templates</h3>
                            <ul class="irx-card-list">
                                <li>Draft letters and notices faster</li>
                                <li>Templates built for IR practice</li>
                                <li>Editable and exportable formats</li>
                                <li>Consistent, compliant language</li>
                                <li>Shared across your team</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Menu teaser cards, each linking to its own page --}}
    <section class="bg-ira-bg px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-ira-navy">Explore IR Assist</h2>
                <p class="ira-panel-subtitle mt-2">Each section now has its own dedicated page.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['title' => 'How We Help', 'desc' => 'See how IR Assist supports your industrial relations decisions.', 'route' => 'ir-assist.v2.how-we-help'],
                    ['title' => 'Who We Serve', 'desc' => 'Built for the people who make employment decisions.', 'route' => 'ir-assist.v2.who-we-serve'],
                    ['title' => 'About Us', 'desc' => 'Our mission, story, and the team behind IR Assist.', 'route' => 'ir-assist.v2.about'],
                    ['title' => 'IR Support', 'desc' => 'Talk to our consultants for hands-on IR support.', 'route' => 'ir-assist.v2.ir-support'],
                    ['title' => 'Pricing', 'desc' => 'Simple, transparent pricing for every team.', 'route' => 'ir-assist.v2.pricing'],
                    ['title' => 'Contact Us', 'desc' => "We'll get back to you as soon as possible.", 'route' => 'ir-assist.v2.contact'],
                ] as $item)
                    <a href="{{ route($item['route']) }}" class="ira-card block p-6 transition-shadow hover:shadow-md">
                        <p class="ira-panel-title text-base">{{ $item['title'] }}</p>
                        <p class="ira-panel-subtitle mt-1">{{ $item['desc'] }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-ira-blue">
                            Learn more
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="bg-ira-navy px-6 py-16 text-center text-white">
        <div class="mx-auto max-w-2xl">
            <h2 class="text-3xl font-bold">Ready to make confident decisions?</h2>
            <p class="mt-3 text-white/70">Join HR teams who trust IR Assist for fast, reliable industrial relations guidance.</p>
            <a href="{{ route('login') }}" class="ira-btn-primary mt-8 inline-block bg-white px-8 py-3 text-ira-navy hover:bg-white/90">Get Started</a>
        </div>
    </section>

@endsection

@push('scripts')
    <style>
        .irx-about-section {
            background: #eaf1fe;
            padding: 100px 0 80px;
            overflow: hidden;
        }
        .irx-about-heading {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            color: #0b2a5c;
            line-height: 1.1;
            letter-spacing: -0.03em;
        }
        .irx-about-desc {
            font-size: 1.05rem;
            color: #1e293b;
            line-height: 1.7;
        }
        .irx-about-link {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            text-decoration: none;
        }
        .irx-link-text {
            font-size: 0.9rem;
            font-weight: 700;
            color: #0b2a5c;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }
        .irx-link-btn {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid rgba(11, 42, 92, 0.25);
            border-radius: 6px;
            color: #0b2a5c;
            transition: all 0.3s ease;
        }
        .irx-about-link:hover .irx-link-text { color: #2f5fe0; }
        .irx-about-link:hover .irx-link-btn {
            background: #2f5fe0;
            color: #fff;
            border-color: #2f5fe0;
            transform: translateX(4px);
        }
        .irx-stat-wrap {
            width: 100%;
            height: 380px;
            background: rgba(255, 255, 255, 0.8);
            padding: 2px;
            box-shadow: 0 15px 35px rgba(11, 42, 92, 0.08);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .irx-stat-wrap:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(11, 42, 92, 0.15);
        }
        .irx-stat-card {
            position: relative;
            width: 100%;
            height: 100%;
            background: #eaf1fe;
            overflow: hidden;
        }
        .irx-shape-1, .irx-shape-1 .irx-stat-card {
            clip-path: polygon(15% 0, 100% 0, 100% 100%, 0 100%, 0 15%);
        }
        .irx-shape-2, .irx-shape-2 .irx-stat-card {
            clip-path: polygon(0 0, 85% 0, 100% 15%, 100% 100%, 0 100%);
        }
        .irx-shape-3, .irx-shape-3 .irx-stat-card {
            clip-path: polygon(0 0, 100% 0, 100% 85%, 85% 100%, 0 100%);
        }
        .irx-stat-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
        }
        .irx-stat-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(11, 42, 92, 0.55), rgba(11, 42, 92, 0.85));
        }
        .irx-stat-content {
            position: absolute;
            z-index: 2;
            padding: 2rem;
            width: 100%;
        }
        .irx-content-bottom { bottom: 0; left: 0; }
        .irx-content-center { top: 50%; left: 0; transform: translateY(-50%); }
        .irx-stat-num {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.5rem;
            color: #ffffff;
            letter-spacing: -0.03em;
        }
        .irx-stat-suffix { color: #9dc0ff; }
        .irx-stat-text {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.95rem;
        }

        /* Sticky stacking service cards */
        .irx-sticky-cards-section {
            background-color: #f5f7fb;
            padding: 100px 0;
            position: relative;
            z-index: 1;
        }
        .irx-section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #2f5fe0;
            margin-bottom: 1rem;
        }
        .irx-section-label::before {
            content: '';
            display: inline-block;
            width: 28px;
            height: 2px;
            background: #2f5fe0;
            border-radius: 2px;
        }
        .irx-section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.03em;
            color: #0b2a5c;
        }
        .irx-sticky-cards-wrapper {
            position: relative;
            padding-bottom: 5vh;
        }
        .irx-sticky-card {
            position: sticky;
            height: 420px;
            background-color: #ffffff;
            border-radius: 24px;
            box-shadow: 0 -10px 40px rgba(11, 42, 92, 0.06);
            margin-bottom: 15vh;
            padding: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            border: 1px solid rgba(11, 42, 92, 0.06);
        }
        .irx-sticky-card:last-child { margin-bottom: 0; }
        .irx-card-inner-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            height: 100%;
            align-items: stretch;
        }
        .irx-card-col {
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
            min-height: 0;
        }
        .irx-card-tags {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-shrink: 0;
        }
        .irx-tag {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            padding: 6px 14px;
            border: 1px solid #c7d4ef;
            border-radius: 50px;
            color: #2f5fe0;
        }
        .irx-card-img-wrap {
            width: 100%;
            flex: 1;
            min-height: 0;
            border-radius: 16px;
            overflow: hidden;
        }
        .irx-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .irx-sticky-card:hover .irx-card-img-wrap img { transform: scale(1.03); }
        .irx-card-title {
            font-size: 1.8rem;
            font-weight: 700;
            line-height: 1.2;
            color: #0b2a5c;
            margin-bottom: 1rem;
        }
        .irx-card-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            max-width: 95%;
        }
        .irx-card-list li {
            position: relative;
            padding-left: 1.5rem;
            font-size: 0.95rem;
            color: #475569;
        }
        .irx-card-list li::before {
            content: '\2713';
            position: absolute;
            left: 0;
            color: #2f5fe0;
            font-weight: bold;
        }
        @media (max-width: 992px) {
            .irx-card-inner-grid { grid-template-columns: 1fr; gap: 2rem; }
            .irx-card-title { font-size: 1.5rem; margin-bottom: 1rem; }
            .irx-sticky-card { padding: 1.5rem; height: auto; }
            .irx-card-img-wrap { min-height: 220px; }
        }
    </style>
    <script>
        (function () {
            const slides = document.querySelectorAll('.ira-hero-slide');
            const dots = document.querySelectorAll('.ira-hero-dot');
            let current = 0;

            function goTo(index) {
                slides[current].classList.remove('opacity-100');
                slides[current].classList.add('opacity-0');
                dots[current].classList.remove('w-6', 'bg-white');
                dots[current].classList.add('w-2', 'bg-white/40');

                current = index;

                slides[current].classList.remove('opacity-0');
                slides[current].classList.add('opacity-100');
                dots[current].classList.remove('w-2', 'bg-white/40');
                dots[current].classList.add('w-6', 'bg-white');
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => goTo(index));
            });

            if (slides.length > 1) {
                setInterval(() => goTo((current + 1) % slides.length), 4500);
            }
        })();
    </script>
@endpush
