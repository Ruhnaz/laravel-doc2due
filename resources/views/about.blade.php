<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Doc2Due</title>
    <meta name="description" content="Doc2Due helps teams keep insurance, licences and contracts in one list and get reminded before they expire.">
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
                <a href="{{ url('/#features') }}" class="text-sm font-medium text-muted transition-colors hover:text-brand">Features</a>
                <a href="{{ url('/#pricing') }}" class="text-sm font-medium text-muted transition-colors hover:text-brand">Pricing</a>
                <a href="{{ route('about') }}" class="text-sm font-medium text-brand">About</a>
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
                    <a href="{{ url('/#problem') }}" class="block py-2 text-muted hover:text-brand">Why Doc2Due</a>
                    <a href="{{ url('/#features') }}" class="block py-2 text-muted hover:text-brand">Features</a>
                    <a href="{{ url('/#pricing') }}" class="block py-2 text-muted hover:text-brand">Pricing</a>
                    <a href="{{ route('about') }}" class="block py-2 text-brand">About</a>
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
        <section class="px-4 pb-6 pt-16 sm:px-6 sm:pt-20">
            <div class="mx-auto grid max-w-site items-end gap-8 lg:grid-cols-2 lg:gap-16">
                <h2 class="font-serif text-4xl font-semibold leading-tight text-ink md:text-5xl">About Doc2Due</h2>
                <div class="flex flex-col gap-4">
                    <p class="text-sm font-semibold uppercase tracking-widest text-brand">Never miss a critical expiration date again.</p>
                    <p class="text-lg leading-relaxed text-body">We help businesses and teams track essential documents, licences and certificates in one list, and get reminded before they lapse, so renewal is not a last-minute scramble.</p>
                </div>
            </div>
            <svg class="about-line mt-10" viewBox="0 0 1000 8" preserveAspectRatio="none" aria-hidden="true">
                <path class="about-draw" data-draw d="M0 4 H1000" pathLength="1" />
            </svg>
        </section>

        <section class="px-4 py-16 sm:px-6 sm:py-20">
            <div class="mx-auto flex max-w-site flex-col gap-8 lg:max-w-4xl">
                <h2 class="font-serif text-4xl font-semibold leading-tight text-ink md:text-5xl">Our story — why we built this</h2>
                <div class="flex flex-col gap-5 text-lg leading-relaxed text-body">
                    <p>Every growing organisation relies on time-sensitive documents: business licences, compliance certificates, vendor contracts, employee credentials, insurance policies and permits.</p>
                    <p>Most teams still track them across scattered spreadsheets, calendar reminders and overflowing inboxes. One overlooked date can mean a fine, a delay, or a cover that is no longer valid.</p>
                    <p>We built Doc2Due to replace that manual chasing with one company list. It keeps the file, the expiry date and the reminder together, and emails the company admin at 30, 15 and 7 days, then on the day the document expires.</p>
                </div>
            </div>
        </section>

        <section class="px-4 py-16 sm:px-6 sm:py-20">
            <div class="mx-auto flex max-w-site flex-col gap-10">
                <div class="flex flex-col gap-3">
                    <p class="text-xs font-semibold uppercase tracking-widest text-brand">What we do</p>
                    <h2 class="font-serif text-4xl font-semibold leading-tight text-ink md:text-5xl">One list. Clear deadlines.</h2>
                </div>
                <div class="about-line about-track" data-track>
                    <span class="about-track__fill"></span>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ([
                        ['01', 'Centralized document vault', 'Store certificates, contracts and compliance records for your company in one private workspace. Search and filter them instead of digging through folders.'],
                        ['02', 'Email and dashboard reminders', 'Admins are emailed 30, 15 and 7 days before a document expires, and on the day it expires. Sent reminders also appear on the dashboard.'],
                        ['03', 'Company workspaces', 'An admin invites employees into the same company account. They share one document list. Billing and reminder emails stay with the admin.'],
                        ['04', 'Status you can see', 'See what is expired, due within a week, due this month, or still valid, and open the file without leaving the list.'],
                    ] as [$num, $title, $copy])
                        <article class="flex flex-col gap-4 rounded-2xl border border-line bg-surface p-6">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">{{ $num }}</span>
                            <h3 class="text-xl font-semibold text-ink">{{ $title }}</h3>
                            <p class="leading-relaxed text-body">{{ $copy }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="px-4 py-16 sm:px-6 sm:py-24">
            <div class="mx-auto flex max-w-site flex-col gap-8">
                <h2 class="font-serif text-4xl font-semibold leading-tight text-ink md:text-5xl">Our mission</h2>
                <svg class="about-line" viewBox="0 0 1000 8" preserveAspectRatio="none" aria-hidden="true">
                    <path class="about-draw" data-draw d="M0 4 H1000" pathLength="1" />
                </svg>
                <p class="max-w-xl text-lg leading-relaxed text-body lg:ml-auto lg:text-right">To give businesses a calmer way to track expiry dates: one list, reminders before the date, and the file still there when someone needs it.</p>
            </div>
        </section>

        <section class="px-4 py-16 sm:px-6 sm:py-24">
            <div class="mx-auto flex max-w-site flex-col gap-12">
                <div class="grid items-end gap-8 lg:grid-cols-2">
                    <h2 class="font-serif text-4xl font-semibold leading-tight text-ink md:text-5xl">Why choose Doc2Due</h2>
                    <p class="text-lg leading-relaxed text-body">A straightforward list for companies that are tired of chasing dates in spreadsheets. The reminder days are fixed, so everyone knows when an email will go out.</p>
                </div>
                <div class="grid items-center gap-8 lg:grid-cols-[minmax(0,1fr)_16rem_minmax(0,1fr)]">
                    <article class="flex flex-col gap-3 rounded-2xl border border-line bg-surface p-6">
                        <h3 class="text-xl font-semibold text-ink">Built for clarity</h3>
                        <p class="leading-relaxed text-body">A clean list, plain labels and a short path from sign-up to the first document. Someone on the team can start tracking the same day.</p>
                    </article>
                    <div class="relative flex flex-col items-center gap-4">
                        <svg class="h-16 w-full" viewBox="0 0 200 60" aria-hidden="true">
                            <path class="about-draw" data-draw d="M8 48 Q100 0 192 48" pathLength="1" />
                        </svg>
                        <div class="flex w-full flex-col gap-2 rounded-2xl bg-brand px-5 py-6 text-center text-white">
                            <p class="font-serif text-3xl font-semibold">30 · 15 · 7</p>
                            <p class="text-sm text-brand-lavender">Days before expiry, then on the day itself.</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <article class="flex flex-col gap-3 rounded-2xl border border-line bg-surface p-6">
                            <h3 class="text-xl font-semibold text-ink">Ahead of the date</h3>
                            <p class="leading-relaxed text-body">Reminders are not a custom calendar you have to maintain. They go out on the same four days for every document, including the day it expires.</p>
                        </article>
                        <article class="flex flex-col gap-3 rounded-2xl border border-line bg-surface p-6">
                            <h3 class="text-xl font-semibold text-ink">Private to your company</h3>
                            <p class="leading-relaxed text-body">Files stay on private storage. Only signed-in people in your company can download them. Passwords are hashed, and card details stay with Razorpay.</p>
                        </article>
                    </div>
                </div>
                <svg class="about-line" viewBox="0 0 1000 8" preserveAspectRatio="none" aria-hidden="true">
                    <path class="about-draw" data-draw d="M0 4 H1000" pathLength="1" />
                </svg>
            </div>
        </section>
    </main>

    <x-footer />
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const mark = (el) => el.classList.add('is-in');
            document.querySelectorAll('[data-draw], [data-track]').forEach((el) => {
                if (reduce || !('IntersectionObserver' in window)) {
                    mark(el);
                    return;
                }
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            mark(entry.target);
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
