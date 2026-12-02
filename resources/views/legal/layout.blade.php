<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-page font-landing text-body antialiased">
    <header class="sticky top-0 z-50 border-b border-line bg-page/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-site items-center justify-between gap-6 px-4 sm:px-6">
            <a href="{{ url('/') }}" class="flex shrink-0 items-center">
                <x-brand-logo icon="brand" :stroke="2" tagline="Never Miss an Expiry Date Again." />
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex h-[42px] items-center rounded-[10px] bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-dark">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-ink hover:text-brand">Log in</a>
                    <a href="{{ route('register') }}" class="inline-flex h-[42px] items-center rounded-[10px] bg-brand px-4 text-sm font-semibold text-white hover:bg-brand-dark sm:px-5">Sign up free</a>
                @endauth
            </div>
        </div>
    </header>

    <section class="border-b border-line bg-brand-soft">
        <div class="mx-auto max-w-site px-4 py-6 sm:px-6">
            <h1 class="text-3xl font-bold text-ink">@yield('heading')</h1>
            <p class="mt-2 text-sm text-muted">Last updated: {{ config('legal.updated') }}</p>
        </div>
    </section>

    <main class="mx-auto grid max-w-site grid-cols-[9.5rem_minmax(0,1fr)] items-start gap-6 px-4 py-10 sm:grid-cols-[14rem_minmax(0,1fr)] sm:gap-12 sm:px-6">
        <aside class="sticky top-24">
            <p class="text-xs font-semibold uppercase tracking-widest text-muted">On this page</p>
            <nav class="mt-4 flex flex-col gap-1" aria-label="Table of contents">
                @yield('toc')
            </nav>
        </aside>
        <div class="flex min-w-0 flex-col gap-10">
            @yield('content')
        </div>
    </main>

    <footer class="bg-brand text-brand-lavender">
        <div class="mx-auto flex max-w-site flex-col gap-4 px-4 py-8 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="text-sm">© 2026 Doc2Due</p>
            <nav class="flex flex-wrap gap-x-6 gap-y-3 text-sm" aria-label="Legal">
                <a href="{{ route('terms') }}" class="hover:text-white">Terms &amp; Conditions</a>
                <a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a>
                <a href="{{ route('refund-policy') }}" class="hover:text-white">Refund &amp; Cancellation</a>
            </nav>
        </div>
    </footer>
</body>
</html>
