{{--
    NooriSoft — Homepage
    Single-file Blade view following the design brief.
    Stack: Laravel Blade + TailwindCSS + Alpine.js
    Features: dark/light, RTL, multilingual (fa/ps/en), accessible, SEO-ready.
--}}
@php
    /** @var string $locale */
    $locale     = app()->getLocale();
    $rtl        = in_array($locale, config('app.rtl_locales', ['fa', 'ps']), true);
    $dir        = $rtl ? 'rtl' : 'ltr';

    $supported  = [
        'en' => __('lang.en'),
        'fa' => __('lang.fa'),
        'ps' => __('lang.ps'),
    ];

    /* -----------------------------------------------------------------
     | Services
     * ----------------------------------------------------------------- */
    $services = [
        ['key' => 'web',        'icon' => 'globe'],
        ['key' => 'mobile',     'icon' => 'device'],
        ['key' => 'db',         'icon' => 'database'],
        ['key' => 'accounting', 'icon' => 'ledger'],
        ['key' => 'custom',     'icon' => 'wand'],
        ['key' => 'api',        'icon' => 'plug'],
    ];

    /* -----------------------------------------------------------------
     | Why choose us
     * ----------------------------------------------------------------- */
    $why = [1, 2, 3, 4, 5];

    /* -----------------------------------------------------------------
     | Portfolio projects
     * ----------------------------------------------------------------- */
    $projects = [
        [
            'n' => 1,
            'slug'   => 'hawala-hub',
            'tone'   => 'brand',
            'stack'  => 'Laravel · Tailwind',
            'state'  => 'live',          // clickable, real detail page
            'kind'   => 'product',
        ],
        [
            'n' => 2,
            'slug'   => 'business-website',
            'tone'   => 'ink',
            'stack'  => 'Laravel',
            'state'  => 'soon',          // marked as Coming Soon
            'kind'   => 'web',
        ],
        [
            'n' => 3,
            'slug'   => 'mobile-service-app',
            'tone'   => 'accent',
            'stack'  => 'Kotlin',
            'state'  => 'live',
            'kind'   => 'mobile',         // Android-only mobile app
        ],
    ];
@endphp
<!doctype html>
<html lang="{{ $locale }}" dir="{{ $dir }}"
      x-data="noorisoftUI()"
      :class="{ 'dark': dark }"
      x-cloak>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#060a18" media="(prefers-color-scheme: dark)">

    <title>{{ __('meta.title') }}</title>
    <meta name="description" content="{{ __('meta.description') }}">

    {{-- Open Graph / Twitter --}}
    <meta property="og:title"       content="{{ __('meta.title') }}">
    <meta property="og:description" content="{{ __('meta.description') }}">
    <meta property="og:type"        content="website">
    <meta property="og:image"       content="{{ asset('images/noorisoft-logo.png') }}">
    <meta name="twitter:card"       content="summary_large_image">

    <link rel="icon" type="image/png" href="{{ asset('images/noorisoft-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/noorisoft-logo.png') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Vazirmatn:wght@300;400;500;600;700;800;900&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Set initial theme before paint to avoid FOUC --}}
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('nooris-theme');
                var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                var dark = stored ? stored === 'dark' : prefersDark;
                if (dark) document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>

    {{-- Vite assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Structured data --}}
    @php
        $jsonLd = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Organization',
            'name'        => 'NooriSoft',
            'url'         => url('/'),
            'logo'        => asset('images/noorisoft-logo.png'),
            'description' => __('meta.description'),
            'address'     => ['@type' => 'PostalAddress', 'addressCountry' => 'AF'],
            'sameAs'      => [],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="min-h-screen antialiased selection:bg-brand-500/20">

    {{-- Skip link for accessibility --}}
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-ink-900 focus:px-4 focus:py-2 focus:text-white">
        {{ __('nav.skip') }}
    </a>

    {{-- ===================== HEADER / NAV ===================== --}}
    <header
        class="sticky top-0 z-40 transition-all duration-300"
        :class="scrolled
            ? 'backdrop-blur-xl bg-white/80 dark:bg-ink-950/70 border-b border-ink-200/70 dark:border-white/10'
            : 'bg-transparent border-b border-transparent'"
    >
        <nav class="container flex h-16 items-center justify-between gap-4 lg:h-20" aria-label="Primary">
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="group flex items-center gap-2.5 rounded-xl outline-none">
                <span class="relative grid h-9 w-9 place-items-center rounded-xl bg-ink-900 text-white shadow-soft dark:bg-white dark:text-ink-900" aria-hidden="true">
                    {{-- Inline N mark --}}
                    <svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 25 V7 L25 25 V7"/>
                        <circle cx="7" cy="7" r="1.4" fill="currentColor" stroke="none"/>
                        <circle cx="4" cy="11" r="1" fill="currentColor" stroke="none" opacity=".6"/>
                        <circle cx="10" cy="4" r=".9" fill="currentColor" stroke="none" opacity=".7"/>
                    </svg>
                </span>
                <span class="brand-mark inline-flex items-baseline">
                    <span class="font-display text-[17px] font-bold tracking-tight text-ink-900 dark:text-white">Noori</span><span class="font-display text-[17px] font-bold tracking-tight text-brand-500">Soft</span>
                </span>
            </a>

            {{-- Center nav (desktop) --}}
            <div class="hidden items-center gap-1 md:flex">
                <a href="#services"  class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.services') }}</a>
                <a href="#product"   class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.product') }}</a>
                <a href="#portfolio" class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.portfolio') }}</a>
                <a href="#why"       class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.why') }}</a>
                <a href="#contact"   class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.contact') }}</a>
            </div>

            {{-- Right cluster --}}
            <div class="flex items-center gap-1.5">
                {{-- Language switcher --}}
                <div class="relative" x-data="{ open: false }" @keydown.escape.window="open=false" @click.outside="open=false">
                    <button
                        type="button"
                        @click="open = !open"
                        class="btn-ghost !py-2 !px-3"
                        :aria-expanded="open.toString()"
                        aria-haspopup="menu"
                        aria-label="{{ __('lang.label') }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.7 3.3 2.7 14.7 0 18M12 3c-2.7 3.3-2.7 14.7 0 18"/></svg>
                        <span class="text-xs font-semibold uppercase tracking-wider">{{ $locale }}</span>
                        <svg class="h-3 w-3 opacity-60" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4.5 6 7.5 9 4.5"/></svg>
                    </button>
                    <div
                        x-show="open"
                        x-transition.origin.top
                        class="absolute end-0 mt-2 w-44 rounded-2xl border border-ink-200 bg-white p-1.5 shadow-soft dark:border-white/10 dark:bg-ink-900"
                        role="menu">
                        @foreach($supported as $code => $label)
                            <a href="{{ route('locale.switch', $code) }}"
                               class="flex items-center justify-between rounded-xl px-3 py-2 text-sm hover:bg-ink-50 dark:hover:bg-white/5 {{ $locale === $code ? 'font-semibold text-brand-600 dark:text-brand-300' : 'text-ink-700 dark:text-ink-200' }}"
                               role="menuitem">
                                <span>{{ $label }}</span>
                                <span class="text-[10px] font-mono uppercase tracking-wider opacity-60">{{ $code }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Theme toggle --}}
                <button
                    type="button"
                    @click="toggleTheme()"
                    class="btn-ghost !py-2 !px-2.5"
                    :aria-label="dark ? @js(__('theme.light')) : @js(__('theme.dark'))"
                    :aria-pressed="dark.toString()"
                    title="{{ __('theme.toggle') }}">
                    <svg x-show="!dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg x-show="dark" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>

                {{-- Desktop CTA --}}
                <a href="#contact" class="btn-primary hidden md:inline-flex">
                    {{ __('nav.cta') }}
                    <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>

                {{-- Mobile menu toggle --}}
                <button
                    type="button"
                    class="btn-ghost !p-2 md:hidden"
                    @click="menuOpen = true"
                    :aria-expanded="menuOpen.toString()"
                    aria-label="{{ __('nav.menu') }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </nav>

        {{-- Mobile slide-over --}}
        <div
            x-show="menuOpen"
            x-transition.opacity
            x-cloak
            class="fixed inset-0 z-50 bg-ink-950/50 backdrop-blur-sm md:hidden"
            @click="menuOpen = false"
            aria-hidden="true"></div>
        <aside
            x-show="menuOpen"
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="translate-x-full rtl:-translate-x-full opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition duration-200 ease-in"
            x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="translate-x-full rtl:-translate-x-full opacity-0"
            x-cloak
            class="fixed inset-y-0 end-0 z-50 w-[85%] max-w-sm border-s border-ink-200 bg-white p-6 shadow-panel dark:border-white/10 dark:bg-ink-950 md:hidden"
            role="dialog" aria-modal="true">
            <div class="mb-6 flex items-center justify-between">
                <span class="brand-mark font-display text-lg font-bold">NooriSoft</span>
                <button type="button" class="btn-ghost !p-2" @click="menuOpen = false" aria-label="{{ __('nav.close') }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="flex flex-col gap-1 text-base" aria-label="Mobile">
                <a href="#services"  @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.services') }}</a>
                <a href="#product"   @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.product') }}</a>
                <a href="#portfolio" @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.portfolio') }}</a>
                <a href="#why"       @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.why') }}</a>
                <a href="#contact"   @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.contact') }}</a>
            </nav>
            <div class="mt-6 divider-soft"></div>
            <a href="#contact" @click="menuOpen=false" class="btn-primary mt-6 w-full">{{ __('nav.cta') }}</a>
        </aside>
    </header>

    <main id="main">

    {{-- ===================== HERO ===================== --}}
    <section class="bg-hero relative overflow-hidden">
        {{-- Ambient grid --}}
        <div class="pointer-events-none absolute inset-0 -z-10 bg-grid-light bg-[size:42px_42px] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)] dark:bg-grid-dark" aria-hidden="true"></div>

        <div class="container pt-16 pb-20 sm:pt-20 sm:pb-24 lg:pt-24 lg:pb-28">
            <div class="grid items-center gap-14 lg:grid-cols-12 lg:gap-16">
                {{-- Copy column --}}
                <div class="animate-fade-up lg:col-span-6">
                    <span class="chip">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-pulse-slow rounded-full bg-brand-500 opacity-70"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-500"></span>
                        </span>
                        {{ __('hero.badge') }}
                    </span>

                    <h1 class="h-display mt-6 text-4xl leading-[1.08] text-balance sm:text-5xl lg:text-[56px] lg:leading-[1.05]">
                        {{ __('hero.title_1') }}
                        <span class="grad-text">{{ __('hero.title_accent') }}</span>
                        {{ __('hero.title_2') }}
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-relaxed text-ink-600 text-pretty sm:text-lg dark:text-ink-300">
                        {{ __('hero.subtitle') }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="#contact" class="btn-primary">
                            {{ __('hero.cta_primary') }}
                            <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="#portfolio" class="btn-secondary">
                            {{ __('hero.cta_secondary') }}
                        </a>
                    </div>

                    <div class="mt-10 flex items-start gap-3 text-sm text-ink-500 dark:text-ink-400">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        <p class="max-w-md">{{ __('hero.trust') }}</p>
                    </div>
                </div>

                {{-- Visual column: dashboard-style product panel --}}
                <div class="relative lg:col-span-6">
                    <div class="relative animate-fade-up [animation-delay:120ms]">
                        {{-- glow --}}
                        <div class="absolute -inset-8 -z-10 rounded-[2.5rem] bg-gradient-to-tr from-brand-500/20 via-accent-400/10 to-transparent blur-2xl" aria-hidden="true"></div>

                        <div class="relative rounded-[2rem] border border-ink-200/70 bg-white/90 p-5 shadow-panel backdrop-blur dark:border-white/10 dark:bg-ink-900/70 sm:p-6">
                            {{-- Window chrome --}}
                            <div class="mb-5 flex items-center justify-between">
                                <div class="flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-full bg-ink-200 dark:bg-white/20"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-ink-200 dark:bg-white/20"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-ink-200 dark:bg-white/20"></span>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-ink-500 dark:text-ink-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Live</span>
                                </div>
                            </div>

                            {{-- Header row --}}
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-[11px] font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-300">Hawala Hub</div>
                                    <div class="mt-1 text-base font-semibold text-ink-900 dark:text-white">{{ __('hero.mock.title') }}</div>
                                    <div class="text-xs text-ink-500 dark:text-ink-400">{{ __('hero.mock.subtitle') }}</div>
                                </div>
                                <div class="hidden rounded-xl border border-ink-200 px-2.5 py-1.5 text-xs text-ink-600 dark:border-white/10 dark:text-ink-300 sm:block">
                                    USD · AFN · EUR
                                </div>
                            </div>

                            {{-- Stat cards --}}
                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="rounded-2xl border border-ink-200/70 bg-ink-50/60 p-4 dark:border-white/10 dark:bg-white/[0.03]">
                                    <div class="text-[11px] uppercase tracking-wider text-ink-500 dark:text-ink-400">{{ __('hero.mock.balance') }}</div>
                                    <div class="mt-1.5 font-display text-xl font-semibold text-ink-900 dark:text-white">$ 482,930</div>
                                    <div class="mt-2 flex items-center gap-1 text-[11px] text-emerald-600 dark:text-emerald-400">
                                        <svg class="h-3 w-3" viewBox="0 0 12 12" fill="currentColor"><path d="M6 2l4 5H2z"/></svg>
                                        2.4% today
                                    </div>
                                </div>
                                <div class="rounded-2xl border border-ink-200/70 bg-ink-50/60 p-4 dark:border-white/10 dark:bg-white/[0.03]">
                                    <div class="text-[11px] uppercase tracking-wider text-ink-500 dark:text-ink-400">{{ __('hero.mock.volume') }}</div>
                                    <div class="mt-1.5 font-display text-xl font-semibold text-ink-900 dark:text-white">126</div>
                                    {{-- Sparkline --}}
                                    <svg class="mt-2 h-6 w-full text-brand-500" viewBox="0 0 120 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M0 18 L12 15 L24 17 L36 10 L48 13 L60 7 L72 11 L84 5 L96 9 L108 4 L120 6"/>
                                    </svg>
                                </div>
                            </div>

                            {{-- Transfers list --}}
                            <div class="mt-5">
                                <div class="mb-2 flex items-center justify-between text-[11px] uppercase tracking-wider text-ink-500 dark:text-ink-400">
                                    <span>{{ __('hero.mock.transfers') }}</span>
                                    <span>#TX</span>
                                </div>
                                <ul class="divide-y divide-ink-200/70 dark:divide-white/10">
                                    @foreach([
                                        ['dir' => 'in',  'who' => 'Herat · Noori Exchange', 'amt' => '+ 12,400 USD', 'status' => 'ok'],
                                        ['dir' => 'out', 'who' => 'Mazar · Arman Sarafi',   'amt' => '− 3,200 EUR',  'status' => 'ok'],
                                        ['dir' => 'in',  'who' => 'Kandahar · Shams',       'amt' => '+ 8,750 AFN',  'status' => 'hold'],
                                    ] as $t)
                                        <li class="flex items-center justify-between py-2.5">
                                            <div class="flex items-center gap-3">
                                                <span class="grid h-8 w-8 place-items-center rounded-xl
                                                    {{ $t['dir'] === 'in' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-brand-500/10 text-brand-600 dark:text-brand-300' }}">
                                                    @if($t['dir'] === 'in')
                                                        <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                                    @else
                                                        <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                                                    @endif
                                                </span>
                                                <div>
                                                    <div class="text-sm font-medium text-ink-900 dark:text-white">{{ $t['who'] }}</div>
                                                    <div class="text-[11px] text-ink-500 dark:text-ink-400">{{ $t['dir'] === 'in' ? __('hero.mock.tx_in') : __('hero.mock.tx_out') }}</div>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3 tabular-nums">
                                                <span class="text-sm font-semibold {{ $t['dir'] === 'in' ? 'text-emerald-600 dark:text-emerald-400' : 'text-ink-700 dark:text-ink-200' }}">{{ $t['amt'] }}</span>
                                                <span class="hidden rounded-full px-2 py-0.5 text-[10px] font-medium sm:inline
                                                    {{ $t['status'] === 'ok' ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300' }}">
                                                    {{ $t['status'] === 'ok' ? __('hero.mock.status_ok') : __('hero.mock.status_hold') }}
                                                </span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- Floating small chip --}}
                        <div class="absolute -bottom-5 -start-4 hidden items-center gap-2 rounded-2xl border border-ink-200 bg-white px-3 py-2 shadow-soft dark:border-white/10 dark:bg-ink-900 sm:flex">
                            <span class="grid h-8 w-8 place-items-center rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-300">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 3 7v6c0 5 4 8 9 9 5-1 9-4 9-9V7z"/><path d="m9 12 2 2 4-4"/></svg>
                            </span>
                            <div class="leading-tight">
                                <div class="text-[11px] font-semibold text-ink-900 dark:text-white">Audit-ready</div>
                                <div class="text-[10px] text-ink-500 dark:text-ink-400">Every entry traced.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== TRUST BAR ===================== --}}
    <section aria-label="{{ __('trust.heading') }}" class="border-y border-ink-200/70 bg-ink-50/40 dark:border-white/10 dark:bg-white/[0.02]">
        <div class="container py-8 sm:py-10">
            <div class="grid grid-cols-2 gap-6 sm:grid-cols-4">
                @php
                    $trust = [
                        1 => ['icon' => 'sparkle'],
                        2 => ['icon' => 'bolt'],
                        3 => ['icon' => 'layout'],
                        4 => ['icon' => 'chart'],
                    ];
                @endphp
                @foreach($trust as $i => $t)
                    <div class="flex items-start gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-soft dark:bg-white/5 dark:text-brand-300">
                            @switch($t['icon'])
                                @case('sparkle')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M3 12h4M17 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8"/></svg>
                                    @break
                                @case('bolt')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg>
                                    @break
                                @case('layout')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18M9 21V9"/></svg>
                                    @break
                                @case('chart')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg>
                                    @break
                            @endswitch
                        </span>
                        <div>
                            <div class="text-sm font-semibold text-ink-900 dark:text-white">{{ __('trust.'.$i.'.title') }}</div>
                            <div class="text-xs text-ink-500 dark:text-ink-400">{{ __('trust.'.$i.'.desc') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== SERVICES ===================== --}}
    <section id="services" class="section">
        <div class="container">
            <div class="max-w-2xl">
                <span class="eyebrow"><span class="inline-block h-px w-6 bg-brand-500"></span>{{ __('services.eyebrow') }}</span>
                <h2 class="h-display mt-4 text-3xl sm:text-4xl lg:text-[40px] lg:leading-[1.15] text-balance">
                    {{ __('services.title') }}
                </h2>
                <p class="mt-4 text-ink-600 dark:text-ink-300 text-pretty">
                    {{ __('services.subtitle') }}
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-3">
                @foreach($services as $s)
                    <article class="card group">
                        <div class="flex items-start justify-between">
                            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-brand-500/10 to-accent-400/10 text-brand-600 ring-1 ring-brand-500/10 dark:text-brand-300">
                                @switch($s['icon'])
                                    @case('globe')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.8 3.4 2.8 14.6 0 18M12 3c-2.8 3.4-2.8 14.6 0 18"/></svg>
                                        @break
                                    @case('device')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
                                        @break
                                    @case('database')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></svg>
                                        @break
                                    @case('ledger')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h5"/></svg>
                                        @break
                                    @case('wand')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m4 20 9-9M15 5l2-2 2 2-2 2zM17 11l1.5-1.5M11 5l1.5-1.5M19 15l1.5-1.5"/></svg>
                                        @break
                                    @case('plug')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2v5M15 2v5M6 7h12v5a6 6 0 0 1-12 0zM12 18v4"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <span class="rounded-full border border-ink-200/70 px-2 py-0.5 text-[10px] font-medium uppercase tracking-wider text-ink-500 dark:border-white/10 dark:text-ink-400">0{{ $loop->iteration }}</span>
                        </div>

                        <h3 class="mt-5 text-lg font-semibold text-ink-900 dark:text-white">
                            {{ __('services.'.$s['key'].'.title') }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-600 dark:text-ink-300">
                            {{ __('services.'.$s['key'].'.desc') }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== FEATURED PRODUCT: HAWALA HUB ===================== --}}
    <section id="product" class="section bg-ink-50/60 dark:bg-white/[0.015]">
        <div class="container">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                {{-- Copy --}}
                <div class="lg:col-span-5">
                    <span class="eyebrow"><span class="inline-block h-px w-6 bg-brand-500"></span>{{ __('product.eyebrow') }}</span>
                    <h2 class="h-display mt-4 text-3xl sm:text-4xl lg:text-[40px] lg:leading-[1.15] text-balance">
                        {{ __('product.title') }}
                    </h2>
                    <p class="mt-4 max-w-lg text-ink-600 text-pretty dark:text-ink-300">
                        {{ __('product.subtitle') }}
                    </p>

                    <ul class="mt-7 grid gap-3">
                        @for($i = 1; $i <= 4; $i++)
                            <li class="flex items-start gap-3 text-sm">
                                <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-500/10 text-brand-600 dark:text-brand-300">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-11"/></svg>
                                </span>
                                <span class="text-ink-700 dark:text-ink-200">{{ __('product.feature.'.$i) }}</span>
                            </li>
                        @endfor
                    </ul>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="#contact" class="btn-primary">
                            {{ __('product.cta_demo') }}
                            <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="#contact" class="btn-secondary">{{ __('product.cta_buy') }}</a>
                    </div>
                </div>

                {{-- Polished product preview --}}
                <div class="relative lg:col-span-7">
                    <div class="absolute -inset-8 -z-10 rounded-[2.5rem] bg-gradient-to-br from-brand-500/10 via-transparent to-accent-400/10 blur-2xl" aria-hidden="true"></div>

                    <div class="relative rounded-[2rem] border border-ink-200/70 bg-white shadow-panel dark:border-white/10 dark:bg-ink-900/70 overflow-hidden">
                        {{-- Top bar --}}
                        <div class="flex items-center justify-between border-b border-ink-200/70 px-5 py-3 dark:border-white/10">
                            <div class="flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-ink-900 text-white text-[11px] font-bold dark:bg-white dark:text-ink-900">HH</span>
                                <div class="leading-tight">
                                    <div class="text-sm font-semibold text-ink-900 dark:text-white">Hawala Hub</div>
                                    <div class="text-[11px] text-ink-500 dark:text-ink-400">{{ __('product.panel.sub') }}</div>
                                </div>
                            </div>
                            <div class="hidden items-center gap-2 text-[11px] text-ink-500 dark:text-ink-400 sm:flex">
                                <span class="rounded-md bg-ink-100 px-2 py-0.5 dark:bg-white/5">Dashboard</span>
                                <span>Ledger</span>
                                <span>Reports</span>
                                <span>Settings</span>
                            </div>
                        </div>

                        {{-- Grid body --}}
                        <div class="grid gap-0 md:grid-cols-5">
                            {{-- Side rail --}}
                            <aside class="hidden flex-col gap-1 border-e border-ink-200/70 p-4 text-sm dark:border-white/10 md:flex">
                                @foreach(['Overview','Transfers','Accounts','Clients','Branches','Reports'] as $idx => $item)
                                    <div class="flex items-center justify-between rounded-lg px-2 py-1.5 {{ $idx === 1 ? 'bg-brand-500/10 text-brand-700 dark:text-brand-200 font-medium' : 'text-ink-600 dark:text-ink-300' }}">
                                        <span>{{ $item }}</span>
                                        @if($idx === 1)<span class="rounded-md bg-white px-1.5 text-[10px] font-mono dark:bg-white/10">12</span>@endif
                                    </div>
                                @endforeach
                            </aside>

                            {{-- Main panel --}}
                            <div class="p-5 md:col-span-4 md:p-6">
                                {{-- Three stats --}}
                                <div class="grid grid-cols-3 gap-3">
                                    @foreach([
                                        ['label' => __('product.panel.in'),  'val' => '+ 184,250', 'sub' => 'USD · AFN · EUR', 'tone' => 'emerald'],
                                        ['label' => __('product.panel.out'), 'val' => '− 97,820',  'sub' => 'USD · EUR',        'tone' => 'ink'],
                                        ['label' => __('product.panel.bal'), 'val' => '+ 86,430',  'sub' => 'Net',              'tone' => 'brand'],
                                    ] as $s)
                                        <div class="rounded-2xl border border-ink-200/70 bg-white p-3.5 dark:border-white/10 dark:bg-white/[0.02]">
                                            <div class="text-[11px] uppercase tracking-wider text-ink-500 dark:text-ink-400">{{ $s['label'] }}</div>
                                            <div class="mt-1.5 font-display text-lg font-semibold tabular-nums
                                                {{ $s['tone'] === 'emerald' ? 'text-emerald-600 dark:text-emerald-400' : '' }}
                                                {{ $s['tone'] === 'brand'   ? 'text-brand-600 dark:text-brand-300'   : '' }}
                                                {{ $s['tone'] === 'ink'     ? 'text-ink-900 dark:text-white'         : '' }}">
                                                {{ $s['val'] }}
                                            </div>
                                            <div class="mt-0.5 text-[10px] text-ink-500 dark:text-ink-400">{{ $s['sub'] }}</div>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Table --}}
                                <div class="mt-5 overflow-hidden rounded-2xl border border-ink-200/70 dark:border-white/10">
                                    <table class="w-full text-start text-sm">
                                        <thead class="bg-ink-50/80 text-[11px] uppercase tracking-wider text-ink-500 dark:bg-white/[0.03] dark:text-ink-400">
                                            <tr>
                                                <th class="px-4 py-2.5 text-start font-medium">#</th>
                                                <th class="px-4 py-2.5 text-start font-medium">{{ __('product.panel.currency') }}</th>
                                                <th class="px-4 py-2.5 text-start font-medium">{{ __('product.panel.amount') }}</th>
                                                <th class="px-4 py-2.5 text-start font-medium">{{ __('product.panel.status') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-ink-200/70 dark:divide-white/10">
                                            @foreach([
                                                ['id' => 'TX-20418', 'cur' => 'USD', 'amt' => '12,400', 'status' => 'ok'],
                                                ['id' => 'TX-20417', 'cur' => 'EUR', 'amt' => '3,200',  'status' => 'ok'],
                                                ['id' => 'TX-20416', 'cur' => 'AFN', 'amt' => '8,750',  'status' => 'hold'],
                                                ['id' => 'TX-20415', 'cur' => 'USD', 'amt' => '2,100',  'status' => 'ok'],
                                            ] as $r)
                                                <tr>
                                                    <td class="px-4 py-3 font-mono text-[12px] text-ink-500 dark:text-ink-400">{{ $r['id'] }}</td>
                                                    <td class="px-4 py-3 text-ink-700 dark:text-ink-200">{{ $r['cur'] }}</td>
                                                    <td class="px-4 py-3 font-medium text-ink-900 dark:text-white tabular-nums">{{ $r['amt'] }}</td>
                                                    <td class="px-4 py-3">
                                                        <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-medium
                                                            {{ $r['status'] === 'ok' ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300' }}">
                                                            <span class="h-1.5 w-1.5 rounded-full {{ $r['status'] === 'ok' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                                            {{ $r['status'] === 'ok' ? __('hero.mock.status_ok') : __('hero.mock.status_hold') }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== PORTFOLIO ===================== --}}
    <section id="portfolio" class="section">
        <div class="container">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <span class="eyebrow"><span class="inline-block h-px w-6 bg-brand-500"></span>{{ __('portfolio.eyebrow') }}</span>
                    <h2 class="h-display mt-4 text-3xl sm:text-4xl lg:text-[40px] lg:leading-[1.15] text-balance">
                        {{ __('portfolio.title') }}
                    </h2>
                    <p class="mt-3 text-ink-600 dark:text-ink-300 text-pretty">{{ __('portfolio.subtitle') }}</p>
                </div>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:mt-14 lg:grid-cols-3">
                @foreach($projects as $p)
                    @php
                        $n           = $p['n'];
                        $isSoon      = $p['state'] === 'soon';
                        $linkable    = ! $isSoon;
                        $detailUrl   = route('portfolio.show', $p['slug']);
                        $articleTag  = $linkable ? 'a' : 'div';
                        $articleAttr = $linkable
                            ? 'href="'.$detailUrl.'"'
                            : 'aria-disabled="true"';
                    @endphp
                    <{{ $articleTag }} {!! $articleAttr !!} class="group card flex flex-col overflow-hidden !p-0 {{ $linkable ? 'cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/60' : 'cursor-default' }}">
                        {{-- Visual --}}
                        <div class="relative h-48 overflow-hidden rounded-t-3xl border-b border-ink-200/70 dark:border-white/10
                            {{ $p['tone'] === 'brand'  ? 'bg-gradient-to-br from-brand-500/15 via-brand-500/5 to-transparent'  : '' }}
                            {{ $p['tone'] === 'ink'    ? 'bg-gradient-to-br from-ink-900/90 to-ink-800 dark:from-white/10 dark:to-white/[0.02]' : '' }}
                            {{ $p['tone'] === 'accent' ? 'bg-gradient-to-br from-accent-400/20 via-accent-400/5 to-transparent' : '' }}">

                            @if($n === 1)
                                {{-- Mini dashboard --}}
                                <div class="absolute inset-5 rounded-xl bg-white/95 p-3 shadow-soft dark:bg-ink-900/95">
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="h-2 w-12 rounded-full bg-brand-500/40"></span>
                                        <span class="h-2 w-6 rounded-full bg-ink-200 dark:bg-white/10"></span>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2">
                                        <div class="h-10 rounded-md bg-brand-500/10"></div>
                                        <div class="h-10 rounded-md bg-ink-100 dark:bg-white/5"></div>
                                        <div class="h-10 rounded-md bg-accent-400/20"></div>
                                    </div>
                                    <svg class="mt-3 h-10 w-full text-brand-500" viewBox="0 0 120 40" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M0 32 L15 24 L30 28 L45 16 L60 22 L75 10 L90 14 L105 6 L120 12" />
                                    </svg>
                                    <div class="mt-2 space-y-1">
                                        <div class="h-1.5 w-full rounded-full bg-ink-100 dark:bg-white/10"></div>
                                        <div class="h-1.5 w-4/5 rounded-full bg-ink-100 dark:bg-white/10"></div>
                                        <div class="h-1.5 w-2/3 rounded-full bg-ink-100 dark:bg-white/10"></div>
                                    </div>
                                </div>
                            @elseif($n === 2)
                                {{-- Browser mock --}}
                                <div class="absolute inset-5 rounded-xl bg-white/95 p-0 shadow-soft dark:bg-ink-900/95 overflow-hidden">
                                    <div class="flex items-center gap-1 border-b border-ink-200/70 px-3 py-2 dark:border-white/10">
                                        <span class="h-2 w-2 rounded-full bg-ink-200 dark:bg-white/20"></span>
                                        <span class="h-2 w-2 rounded-full bg-ink-200 dark:bg-white/20"></span>
                                        <span class="h-2 w-2 rounded-full bg-ink-200 dark:bg-white/20"></span>
                                        <span class="ms-3 h-2 w-24 rounded-full bg-ink-100 dark:bg-white/10"></span>
                                    </div>
                                    <div class="p-3">
                                        <div class="mb-2 h-3 w-2/3 rounded bg-ink-200 dark:bg-white/15"></div>
                                        <div class="mb-3 h-2 w-full rounded bg-ink-100 dark:bg-white/10"></div>
                                        <div class="grid grid-cols-3 gap-2">
                                            <div class="h-12 rounded-md bg-ink-100 dark:bg-white/5"></div>
                                            <div class="h-12 rounded-md bg-brand-500/20"></div>
                                            <div class="h-12 rounded-md bg-ink-100 dark:bg-white/5"></div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                {{-- Phone mock --}}
                                <div class="absolute inset-0 grid place-items-center">
                                    <div class="relative h-40 w-20 rounded-[1.4rem] border border-ink-200 bg-white p-1.5 shadow-panel dark:border-white/10 dark:bg-ink-900">
                                        <div class="h-full w-full rounded-[1rem] bg-gradient-to-br from-accent-400/20 to-brand-500/10 p-2">
                                            <div class="mb-1.5 h-1.5 w-10 rounded-full bg-ink-300 dark:bg-white/20 mx-auto"></div>
                                            <div class="space-y-1.5">
                                                <div class="h-2 w-full rounded bg-white/80 dark:bg-white/20"></div>
                                                <div class="h-2 w-4/5 rounded bg-white/60 dark:bg-white/10"></div>
                                                <div class="h-2 w-3/5 rounded bg-white/60 dark:bg-white/10"></div>
                                            </div>
                                            <div class="mt-3 h-12 rounded-md bg-white/90 shadow-sm dark:bg-white/20"></div>
                                            <div class="mt-2 flex justify-between">
                                                <div class="h-2 w-5 rounded bg-white/60 dark:bg-white/10"></div>
                                                <div class="h-2 w-5 rounded bg-white/60 dark:bg-white/10"></div>
                                                <div class="h-2 w-5 rounded bg-white/60 dark:bg-white/10"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Coming Soon overlay --}}
                            @if($isSoon)
                                <div class="absolute inset-0 grid place-items-center bg-ink-950/55 backdrop-blur-[2px]">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-ink-900 shadow-soft dark:bg-ink-900/95 dark:text-white">
                                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                                        {{ __('portfolio.coming_soon') }}
                                    </span>
                                </div>
                            @endif

                            {{-- Android-only ribbon --}}
                            @if($p['kind'] === 'mobile')
                                <span class="absolute end-3 top-3 inline-flex items-center gap-1 rounded-full bg-ink-950/80 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-white backdrop-blur-sm">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.7 6.6 5.5 4.9a.5.5 0 1 1 .9-.5l1.2 1.7a7.4 7.4 0 0 1 8.8 0L17.6 4.4a.5.5 0 1 1 .9.5l-1.2 1.7A6.5 6.5 0 0 1 20 12H4a6.5 6.5 0 0 1 2.7-5.4zM8 9.5A.75.75 0 1 0 8 8a.75.75 0 0 0 0 1.5zm8 0A.75.75 0 1 0 16 8a.75.75 0 0 0 0 1.5zM4 13h16v6.5a1.5 1.5 0 0 1-1.5 1.5h-1V22a1 1 0 1 1-2 0v-1H8.5V22a1 1 0 1 1-2 0v-1h-1A1.5 1.5 0 0 1 4 19.5z"/></svg>
                                    {{ __('portfolio.android_only') }}
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-300">{{ __("portfolio.$n.type") }}</span>
                                <span class="rounded-full border border-ink-200/70 px-2 py-0.5 text-[10px] font-mono uppercase tracking-wider text-ink-500 dark:border-white/10 dark:text-ink-400">{{ __("portfolio.$n.stack") }}</span>
                            </div>
                            <h3 class="mt-2 text-lg font-semibold text-ink-900 dark:text-white {{ $linkable ? 'group-hover:text-brand-600 dark:group-hover:text-brand-300 transition-colors' : '' }}">{{ __("portfolio.$n.title") }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-600 dark:text-ink-300">{{ __("portfolio.$n.summary") }}</p>

                            <div class="mt-5 flex items-center gap-1.5 text-sm font-semibold {{ $linkable ? 'text-ink-900 group-hover:text-brand-600 dark:text-white dark:group-hover:text-brand-300' : 'text-ink-400 dark:text-ink-500' }}">
                                @if($isSoon)
                                    {{ __('portfolio.coming_soon') }}
                                @else
                                    {{ __('portfolio.view_details') }}
                                    <svg class="h-4 w-4 rtl-flip transition-transform group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                @endif
                            </div>
                        </div>
                    </{{ $articleTag }}>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== WHY CHOOSE US ===================== --}}
    <section id="why" class="section bg-ink-50/60 dark:bg-white/[0.015]">
        <div class="container">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5">
                    <span class="eyebrow"><span class="inline-block h-px w-6 bg-brand-500"></span>{{ __('why.eyebrow') }}</span>
                    <h2 class="h-display mt-4 text-3xl sm:text-4xl lg:text-[40px] lg:leading-[1.15] text-balance">
                        {{ __('why.title') }}
                    </h2>
                    <p class="mt-4 max-w-md text-ink-600 text-pretty dark:text-ink-300">{{ __('why.subtitle') }}</p>

                    <div class="mt-8 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-ink-200/70 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                            <div class="font-display text-2xl font-semibold text-ink-900 dark:text-white">100%</div>
                            <div class="mt-0.5 text-xs text-ink-500 dark:text-ink-400">Custom engineered</div>
                        </div>
                        <div class="rounded-2xl border border-ink-200/70 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                            <div class="font-display text-2xl font-semibold text-ink-900 dark:text-white">&lt; 1d</div>
                            <div class="mt-0.5 text-xs text-ink-500 dark:text-ink-400">Response time</div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <ol class="relative divide-y divide-ink-200/70 rounded-3xl border border-ink-200/70 bg-white shadow-soft dark:divide-white/10 dark:border-white/10 dark:bg-white/[0.03]">
                        @foreach($why as $i)
                            <li class="grid grid-cols-[auto,1fr,auto] items-start gap-5 px-6 py-5 sm:px-7 sm:py-6">
                                <span class="font-mono text-xs font-semibold text-brand-600 dark:text-brand-300">0{{ $i }}</span>
                                <div>
                                    <h3 class="text-base font-semibold text-ink-900 dark:text-white">{{ __("why.$i.title") }}</h3>
                                    <p class="mt-1 text-sm text-ink-600 dark:text-ink-300">{{ __("why.$i.desc") }}</p>
                                </div>
                                <svg class="mt-1 h-4 w-4 text-ink-300 rtl-flip dark:text-white/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== CTA ===================== --}}
    <section id="contact" class="section-tight">
        <div class="container">
            <div class="relative overflow-hidden rounded-[2rem] border border-ink-900/10 bg-ink-900 px-8 py-14 text-white shadow-panel sm:px-12 sm:py-16 lg:px-16 dark:border-white/10">
                {{-- Decorative --}}
                <div class="pointer-events-none absolute -top-24 end-0 h-72 w-72 rounded-full bg-brand-500/25 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-20 -start-10 h-64 w-64 rounded-full bg-accent-400/20 blur-3xl" aria-hidden="true"></div>

                <div class="relative grid items-end gap-8 lg:grid-cols-2">
                    <div>
                        <span class="chip !bg-white/10 !border-white/10 !text-white/80">
                            <svg class="h-3 w-3 text-brand-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2 3 7v6c0 5 4 8 9 9 5-1 9-4 9-9V7z"/></svg>
                            NooriSoft · AF
                        </span>
                        <h2 class="h-display mt-5 text-3xl sm:text-4xl lg:text-[44px] lg:leading-[1.1] text-balance !text-white">
                            {{ __('cta.title') }}
                        </h2>
                        <p class="mt-4 max-w-xl text-white/70 text-pretty">{{ __('cta.subtitle') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 lg:justify-end">
                        <a href="mailto:hello@noorisoft.af" class="btn bg-white text-ink-900 hover:bg-ink-100 shadow-soft">
                            {{ __('cta.primary') }}
                            <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="mailto:hello@noorisoft.af" class="btn border border-white/15 text-white hover:bg-white/10">
                            {{ __('cta.secondary') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </main>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="border-t border-ink-200/70 bg-white dark:border-white/10 dark:bg-ink-950">
        <div class="container py-14">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-ink-900 text-white dark:bg-white dark:text-ink-900" aria-hidden="true">
                            <svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 25 V7 L25 25 V7"/></svg>
                        </span>
                        <span class="brand-mark inline-flex items-baseline">
                            <span class="font-display text-[17px] font-bold tracking-tight text-ink-900 dark:text-white">Noori</span><span class="font-display text-[17px] font-bold tracking-tight text-brand-500">Soft</span>
                        </span>
                    </a>
                    <p class="mt-4 max-w-sm text-sm text-ink-600 dark:text-ink-300">{{ __('footer.tagline') }}</p>

                    <div class="mt-5 flex items-center gap-2">
                        @foreach([
                            ['href' => '#', 'label' => 'X',        'path' => 'M4 4l16 16M20 4 4 20'],
                            ['href' => '#', 'label' => 'GitHub',   'path' => 'M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-2c-2.8.6-3.4-1.2-3.4-1.2-.5-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.6 1.1 1.6 1.1.9 1.6 2.4 1.1 3 .9.1-.7.4-1.1.6-1.4-2.2-.3-4.6-1.1-4.6-5a4 4 0 0 1 1-2.7c-.1-.3-.5-1.3.1-2.8 0 0 .9-.3 2.8 1a9.4 9.4 0 0 1 5 0c1.9-1.3 2.8-1 2.8-1 .6 1.5.2 2.5.1 2.8a4 4 0 0 1 1 2.7c0 3.9-2.3 4.7-4.6 5 .4.3.7.9.7 1.8v2.7c0 .3.2.6.7.5A10 10 0 0 0 12 2z'],
                            ['href' => '#', 'label' => 'LinkedIn', 'path' => 'M4 4h4v4H4zM4 10h4v10H4zM12 10h4v2h.1a4.4 4.4 0 0 1 3.9-2c4 0 5 2.5 5 5.8V20h-4v-4c0-1.5 0-3.2-2-3.2s-2.4 1.5-2.4 3v4.2h-4z'],
                        ] as $s)
                            <a href="{{ $s['href'] }}" aria-label="{{ $s['label'] }}" class="grid h-9 w-9 place-items-center rounded-xl border border-ink-200/70 text-ink-500 transition hover:border-brand-500/40 hover:text-brand-600 dark:border-white/10 dark:text-ink-400 dark:hover:text-brand-300">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $s['path'] }}"/></svg>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.18em] text-ink-500 dark:text-ink-400">{{ __('footer.company') }}</h4>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="#why"       class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.about') }}</a></li>
                        <li><a href="#services"  class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.services') }}</a></li>
                        <li><a href="#portfolio" class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.portfolio') }}</a></li>
                        <li><a href="#contact"   class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.contact') }}</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.18em] text-ink-500 dark:text-ink-400">{{ __('footer.products') }}</h4>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="#product" class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.hawala') }}</a></li>
                        <li class="text-ink-400 dark:text-ink-500">{{ __('footer.soon') }}</li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.18em] text-ink-500 dark:text-ink-400">{{ __('footer.connect') }}</h4>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="mailto:hello@noorisoft.af" class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">hello@noorisoft.af</a></li>
                        <li class="text-ink-500 dark:text-ink-400">Kabul · Afghanistan</li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-3 border-t border-ink-200/70 pt-6 text-xs text-ink-500 dark:border-white/10 dark:text-ink-400 sm:flex-row sm:items-center">
                <div>© {{ date('Y') }} NooriSoft. {{ __('footer.rights') }}</div>
                <div>{{ __('footer.built') }}</div>
            </div>
        </div>
    </footer>

    {{-- Alpine store: theme + menu + scrolled --}}
    <script>
        function noorisoftUI() {
            return {
                dark: document.documentElement.classList.contains('dark'),
                menuOpen: false,
                scrolled: false,
                init() {
                    this.scrolled = window.scrollY > 8;
                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 8;
                    }, { passive: true });
                },
                toggleTheme() {
                    this.dark = !this.dark;
                    if (this.dark) {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('nooris-theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('nooris-theme', 'light');
                    }
                },
            };
        }
    </script>
</body>
</html>
