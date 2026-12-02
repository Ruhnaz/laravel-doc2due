<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Doc2Due</title>
    <meta name="description" content="Ask Doc2Due about plans, reminders, or a yearly Razorpay payment.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-page font-landing text-body antialiased">
    <header class="sticky top-0 z-50 border-b border-line bg-page/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-site items-center justify-between gap-6 px-4 sm:px-6">
            <a href="{{ url('/') }}" class="flex shrink-0 items-center">
                <x-brand-logo icon="brand" :stroke="2" tagline="Never Miss an Expiry Date Again." />
            </a>
            <nav class="hidden items-center gap-6 lg:flex">
                <a href="{{ url('/#problem') }}" class="text-sm font-medium text-muted transition-colors hover:text-brand">Why Doc2Due</a>
                <a href="{{ url('/#pricing') }}" class="text-sm font-medium text-muted transition-colors hover:text-brand">Pricing</a>
                <a href="{{ route('about') }}" class="text-sm font-medium text-muted transition-colors hover:text-brand">About</a>
                <a href="{{ route('contact') }}" class="text-sm font-medium text-brand">Contact</a>
            </nav>
            <div class="hidden items-center gap-3 lg:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex h-[42px] items-center rounded-[10px] bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-dark">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-ink hover:text-brand">Log in</a>
                    <a href="{{ route('register') }}" class="inline-flex h-[42px] items-center rounded-[10px] bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-dark">Sign up free</a>
                @endauth
            </div>
            <details class="relative lg:hidden" x-data="{ open: false }" @toggle="open = $el.open">
                <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-lg text-ink [&::-webkit-details-marker]:hidden" aria-label="Toggle menu">
                    <x-icon name="menu" :stroke="1.7" x-show="!open" />
                    <x-icon name="close" :stroke="1.7" x-show="open" />
                </summary>
                <div class="absolute right-0 top-full z-50 w-56 rounded-card border border-line bg-surface p-3 text-sm font-medium shadow-menu">
                    <a href="{{ url('/#pricing') }}" class="block py-2 text-muted hover:text-brand">Pricing</a>
                    <a href="{{ route('about') }}" class="block py-2 text-muted hover:text-brand">About</a>
                    <a href="{{ route('contact') }}" class="block py-2 text-brand">Contact</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="mt-2 inline-flex h-[42px] w-full items-center justify-center rounded-[10px] bg-brand px-5 text-sm font-semibold text-white">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block py-2 text-ink hover:text-brand">Log in</a>
                        <a href="{{ route('register') }}" class="mt-2 inline-flex h-[42px] w-full items-center justify-center rounded-[10px] bg-brand text-sm font-semibold text-white">Sign up free</a>
                    @endauth
                </div>
            </details>
        </div>
    </header>

    <main>
        <section class="px-4 py-14 sm:px-6 sm:py-20">
            <div class="mx-auto grid max-w-site items-start gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="flex flex-col gap-8">
                    <div class="flex flex-col gap-4">
                        <p class="inline-flex w-fit items-center rounded-full bg-brand-soft px-3 py-1 text-xs font-semibold uppercase tracking-widest text-brand">Contact us</p>
                        <h1 class="font-serif text-4xl font-semibold leading-tight text-ink sm:text-5xl">Let’s simplify expiry tracking.</h1>
                        <p class="text-lg leading-relaxed text-body">Questions about a plan, adding employees, or how reminders work? Write to us and we will help you get the first documents onto the list.</p>
                    </div>
                    <ul class="flex flex-col gap-3">
                        <li class="flex gap-3 leading-relaxed"><span class="text-brand" aria-hidden="true">✓</span><span>A walkthrough of the company account, employees, and reminder emails.</span></li>
                        <li class="flex gap-3 leading-relaxed"><span class="text-brand" aria-hidden="true">✓</span><span>Help moving expiry dates from a spreadsheet into Doc2Due.</span></li>
                        <li class="flex gap-3 leading-relaxed"><span class="text-brand" aria-hidden="true">✓</span><span>Help with a yearly Razorpay payment, a refund, or which plan fits your document limit.</span></li>
                    </ul>
                    <address class="flex flex-col gap-3 not-italic">
                        <h2 class="text-sm font-semibold uppercase tracking-widest text-muted">Reach us directly</h2>
                        <p class="leading-relaxed">Email <a class="font-medium text-brand" href="mailto:{{ config('legal.email') }}">{{ config('legal.email') }}</a></p>
                        <p class="leading-relaxed">{{ str_starts_with((string) config('legal.phone'), 'http') ? 'Website' : 'Phone' }} <a class="font-medium text-brand" href="{{ config('legal.phone') }}">{{ config('legal.phone') }}</a></p>
                        <p class="leading-relaxed">Hours {{ config('legal.hours') }}</p>
                        <p class="leading-relaxed">Office {{ config('legal.address') }}</p>
                    </address>
                </div>

                <form method="POST" action="{{ route('contact.store') }}" class="flex flex-col gap-4 rounded-2xl border border-line bg-surface p-6 shadow-card sm:p-8 lg:sticky lg:top-24" x-data="{ sending: false }" @submit="sending = true">
                    @csrf
                    @if (session('contact_sent'))
                        <p class="rounded-xl bg-brand-soft px-4 py-3 text-sm font-medium text-brand" role="status">Message sent. We reply within 24 business hours.</p>
                    @endif
                    @if (session('contact_error'))
                        <p class="rounded-xl bg-danger-soft px-4 py-3 text-sm text-danger" role="alert">{{ session('contact_error') }}</p>
                    @endif
                    <x-input name="name" label="Full name" type="text" required autocomplete="name" maxlength="120" />
                    <x-input name="email" label="Work email" type="email" required autocomplete="email" maxlength="255" />
                    <x-input name="company" label="Company" type="text" autocomplete="organization" maxlength="160" />
                    <div class="space-y-1.5">
                        <label for="inquiry" class="block text-sm font-medium text-ink">Inquiry type<span class="text-danger"> *</span></label>
                        <select id="inquiry" name="inquiry" required class="block w-full min-h-[44px] rounded-xl border-line text-sm text-ink shadow-sm focus:border-brand focus:ring-brand/20">
                            <option value="" @selected(old('inquiry') === null || old('inquiry') === '')>Choose one</option>
                            @foreach ($inquiries as $inquiry)
                                <option value="{{ $inquiry }}" @selected(old('inquiry') === $inquiry)>{{ $inquiry }}</option>
                            @endforeach
                        </select>
                        @error('inquiry')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="message" class="block text-sm font-medium text-ink">Message<span class="text-danger"> *</span></label>
                        <textarea id="message" name="message" rows="5" required maxlength="5000" class="block w-full rounded-xl border-line text-sm text-ink shadow-sm focus:border-brand focus:ring-brand/20">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="inline-flex h-[46px] items-center justify-center rounded-[10px] bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-dark disabled:opacity-60" :disabled="sending">
                        <span x-show="!sending">Send message</span>
                        <span x-show="sending" x-cloak>Sending…</span>
                    </button>
                </form>
            </div>
        </section>

        <section class="px-4 pb-20 sm:px-6">
            <div class="mx-auto flex max-w-site flex-col gap-10">
                <svg class="block h-3 w-full" viewBox="0 0 1000 8" preserveAspectRatio="none" aria-hidden="true">
                    <path class="about-draw" data-draw d="M0 4 H1000" pathLength="1" />
                </svg>
                <div class="grid gap-8 md:grid-cols-3">
                    <article class="flex flex-col gap-2">
                        <h2 class="text-lg font-semibold text-ink">Fast response</h2>
                        <p class="leading-relaxed text-body">We reply to inquiries within 24 business hours.</p>
                    </article>
                    <article class="flex flex-col gap-2">
                        <h2 class="text-lg font-semibold text-ink">Getting started</h2>
                        <p class="leading-relaxed text-body">Need help adding the first expiry dates? We will walk you through it.</p>
                    </article>
                    <article class="flex flex-col gap-2">
                        <h2 class="text-lg font-semibold text-ink">Billing</h2>
                        <p class="leading-relaxed text-body">Help with a yearly plan payment or a refund. Card details stay with Razorpay.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <x-footer />
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            document.querySelectorAll('[data-draw]').forEach((el) => {
                if (reduce || !('IntersectionObserver' in window)) {
                    el.classList.add('is-in');
                    return;
                }
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            observer.disconnect();
                        }
                    });
                }, { threshold: 0.4 });
                observer.observe(el);
            });
        });
    </script>
</body>
</html>
