@extends('layouts.ir-assist-guest-v2')

@section('title', 'Contact Us - IR Assist')

@section('content')
    <section class="bg-ira-blue px-6 py-16 text-center text-white">
        <h1 class="text-3xl font-bold md:text-4xl">Contact Us</h1>
        <p class="mx-auto mt-3 max-w-2xl text-white/70">We'll get back to you as soon as possible.</p>
    </section>

    {{-- Contact info + quote --}}
    <section class="irx-contact-hero">
        <div class="mx-auto max-w-6xl px-6">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
                <div>
                    <div class="irx-contact-eyebrow">Let's Connect</div>
                    <h2 class="irx-contact-maintitle">Stay In Touch With Us</h2>
                    <p class="irx-contact-desc">Need help with a case, have a question about a plan, or want a demo? Reach out — our team is here to help.</p>

                    <div class="irx-ci-block">
                        <div class="irx-ci-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div>
                            <h4>Email Us</h4>
                            <p>{{ config('mail.from.address') ?: 'support@irassist.app' }}</p>
                        </div>
                    </div>

                    <div class="irx-ci-block">
                        <div class="irx-ci-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                        </div>
                        <div>
                            <h4>Response Time</h4>
                            <p>We typically reply within 1 business day</p>
                        </div>
                    </div>

                    <div class="irx-ci-block" style="margin-bottom:0;">
                        <div class="irx-ci-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <div>
                            <h4>Support Scope</h4>
                            <p>HR queries, case research, and platform help</p>
                        </div>
                    </div>
                </div>

                <div class="irx-quote-wrap">
                    <div class="irx-quote-box">
                        <div class="irx-quote-icon">&ldquo;</div>
                        <div class="irx-quote-text">Industrial relations decisions shouldn't feel like guesswork. Our goal is to put the right precedent in front of you in minutes, so you can act with confidence instead of second-guessing.</div>
                        <div class="irx-quote-author">IR Assist Team</div>
                        <div class="irx-quote-role">Industrial Relations Specialists</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Overlapping form card --}}
    <section class="irx-contact-bottom">
        <div class="mx-auto max-w-6xl px-6">
            <div class="irx-contact-overlap-wrap">
                <div class="irx-contact-visual-side">
                    <div class="irx-contact-visual-content">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3v18M5 8l-3 5a4 4 0 0 0 8 0l-3-5M19 8l-3 5a4 4 0 0 0 8 0l-3-5M5 8h4M15 8h4M9 3h6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <p>We're here to help HR teams and business leaders navigate industrial relations with confidence.</p>
                    </div>
                </div>

                <div class="irx-contact-form-card">
                    <h3>Send Us A Message</h3>

                    @if (session('status'))
                        <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('ir-assist.v2.contact.submit') }}">
                        @csrf
                        <div class="irx-round-input-group">
                            <label for="v2ContactName">Name</label>
                            <input type="text" name="name" id="v2ContactName" value="{{ old('name') }}" class="irx-round-input" required>
                            @error('name') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="irx-round-input-group">
                            <label for="v2ContactEmail">Email</label>
                            <input type="email" name="email" id="v2ContactEmail" value="{{ old('email') }}" class="irx-round-input" required>
                            @error('email') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="irx-round-input-group">
                            <label for="v2ContactMessage">Message</label>
                            <textarea name="message" id="v2ContactMessage" class="irx-round-input" required>{{ old('message') }}</textarea>
                            @error('message') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="irx-btn-submit-round">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <style>
        .irx-contact-hero { padding: 80px 0 40px; background: #ffffff; }
        .irx-contact-eyebrow {
            font-size: 0.75rem; font-weight: 700; color: #2f5fe0;
            text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 10px;
        }
        .irx-contact-maintitle {
            font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 800; color: #0b2a5c; margin-bottom: 15px;
        }
        .irx-contact-desc { font-size: 0.95rem; color: #64748b; line-height: 1.7; margin-bottom: 40px; max-width: 90%; }
        .irx-ci-block { display: flex; align-items: flex-start; gap: 20px; margin-bottom: 30px; }
        .irx-ci-icon {
            width: 40px; height: 40px; border-radius: 50%; background: #eaf1fe;
            display: flex; align-items: center; justify-content: center; color: #2f5fe0; flex-shrink: 0;
        }
        .irx-ci-block h4 { font-size: 1.05rem; font-weight: 800; color: #0b2a5c; margin: 0 0 5px; }
        .irx-ci-block p { font-size: 0.9rem; color: #64748b; margin: 0; }

        .irx-quote-wrap { position: relative; padding: 40px; }
        .irx-quote-box {
            background: #0b2a5c; border-radius: 16px; padding: 40px; position: relative; z-index: 2;
            box-shadow: -15px 15px 0px 0px rgba(47, 95, 224, 0.12);
        }
        .irx-quote-icon { font-size: 3rem; color: rgba(255,255,255,0.2); line-height: 1; margin-bottom: 15px; }
        .irx-quote-text { font-size: 1.05rem; color: #fff; line-height: 1.7; font-style: italic; margin-bottom: 30px; }
        .irx-quote-author { font-size: 1.1rem; font-weight: 800; color: #fff; margin-bottom: 3px; }
        .irx-quote-role { font-size: 0.75rem; font-weight: 700; color: #9dc0ff; text-transform: uppercase; letter-spacing: 0.1em; }

        .irx-contact-bottom { padding: 40px 0 100px; background: #ffffff; }
        .irx-contact-overlap-wrap { display: flex; align-items: center; position: relative; }
        .irx-contact-visual-side {
            width: 55%; height: 480px; border-radius: 24px 0 0 24px; overflow: hidden; position: relative;
            z-index: 2; background: linear-gradient(135deg, #0b2a5c, #2f5fe0);
            display: flex; align-items: center; justify-content: center; padding: 40px;
        }
        .irx-contact-visual-content { color: #fff; text-align: center; max-width: 320px; }
        .irx-contact-visual-content svg { margin: 0 auto 20px; opacity: 0.9; }
        .irx-contact-visual-content p { font-size: 1rem; line-height: 1.7; color: rgba(255,255,255,0.85); }
        .irx-contact-form-card {
            width: 50%; background: #ffffff; border-radius: 24px; padding: 30px 40px;
            box-shadow: 0 20px 60px rgba(11, 42, 92, 0.1); margin-left: -5%; position: relative; z-index: 2;
        }
        .irx-contact-form-card h3 { font-size: 1.5rem; font-weight: 800; color: #0b2a5c; margin-bottom: 15px; }
        .irx-round-input-group { margin-bottom: 15px; }
        .irx-round-input-group label { display: block; font-size: 0.85rem; font-weight: 700; color: #333; margin-bottom: 8px; }
        .irx-round-input {
            width: 100%; background: #f5f7fb; border: none; border-radius: 50px; padding: 14px 20px;
            font-size: 0.95rem; color: #333; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02); outline: none;
            transition: all 0.3s ease;
        }
        .irx-round-input:focus { background: #ffffff; box-shadow: 0 4px 15px rgba(47, 95, 224, 0.15); }
        textarea.irx-round-input { border-radius: 20px; resize: none; height: 90px; }
        .irx-btn-submit-round {
            width: 100%; background: #2f5fe0; color: #fff; border: none; border-radius: 50px;
            padding: 16px 20px; font-size: 1rem; font-weight: 700; cursor: pointer; transition: all 0.3s ease; margin-top: 15px;
        }
        .irx-btn-submit-round:hover { background: #0b2a5c; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(11, 42, 92, 0.2); }

        @media (max-width: 992px) {
            .irx-contact-overlap-wrap { flex-direction: column; }
            .irx-contact-visual-side { width: 100%; height: 280px; border-radius: 24px 24px 0 0; }
            .irx-contact-form-card { width: 90%; margin-left: 0; margin-top: -30px; padding: 30px; }
        }
    </style>
@endsection
