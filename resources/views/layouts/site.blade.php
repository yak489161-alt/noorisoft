{{--
    Shared site layout — used by sub-pages such as /portfolio/{slug}.
    The premium homepage at /home is intentionally a single-file Blade view
    per the original design brief and does not extend this layout.

    Yields:
      - title         (string)            — <title> override
      - description   (string)            — meta description override
      - content       (HTML)              — main content
--}}
@php
    /** @var string $locale */
    $locale = app()->getLocale();
    $rtl    = in_array($locale, config('app.rtl_locales', ['fa', 'ps']), true);
    $dir    = $rtl ? 'rtl' : 'ltr';

    $supported = [
        'en' => __('lang.en'),
        'fa' => __('lang.fa'),
        'ps' => __('lang.ps'),
    ];

    $homeUrl = url('/');
    $pageTitle       = $title       ?? __('meta.title');
    $pageDescription = $description ?? __('meta.description');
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

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">

    <meta property="og:title"       content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type"        content="website">
    <meta property="og:image"       content="{{ asset('images/noorisoft-logo.png') }}">
    <meta name="twitter:card"       content="summary_large_image">

    <link rel="icon" type="image/png" href="{{ asset('images/noorisoft-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/noorisoft-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Vazirmatn:wght@300;400;500;600;700;800;900&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Pre-paint theme to avoid FOUC --}}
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

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')

    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="min-h-screen antialiased selection:bg-brand-500/20">

    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-ink-900 focus:px-4 focus:py-2 focus:text-white">
        {{ __('nav.skip') }}
    </a>

    {{-- ===== HEADER ===== --}}
    <header
        class="sticky top-0 z-40 transition-all duration-300"
        :class="scrolled
            ? 'backdrop-blur-xl bg-white/80 dark:bg-ink-950/70 border-b border-ink-200/70 dark:border-white/10'
            : 'bg-transparent border-b border-transparent'"
    >
        <nav class="container flex h-16 items-center justify-between gap-4 lg:h-20" aria-label="Primary">
            <a href="{{ $homeUrl }}" class="group flex items-center gap-2.5 rounded-xl outline-none">
                <span class="relative grid h-9 w-9 place-items-center rounded-xl bg-ink-900 text-white shadow-soft dark:bg-white dark:text-ink-900" aria-hidden="true">
                    <svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 25 V7 L25 25 V7"/>
                        <circle cx="7" cy="7" r="1.4" fill="currentColor" stroke="none"/>
                    </svg>
                </span>
                <span class="brand-mark inline-flex items-baseline">
                    <span class="font-display text-[17px] font-bold tracking-tight text-ink-900 dark:text-white">Noori</span><span class="font-display text-[17px] font-bold tracking-tight text-brand-500">Soft</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 md:flex">
                <a href="{{ $homeUrl }}#services"  class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.services') }}</a>
                <a href="{{ $homeUrl }}#product"   class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.product') }}</a>
                <a href="{{ $homeUrl }}#portfolio" class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.portfolio') }}</a>
                <a href="{{ $homeUrl }}#why"       class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.why') }}</a>
                <a href="{{ $homeUrl }}#contact"   class="btn-ghost !py-2 !px-3 text-sm">{{ __('nav.contact') }}</a>
            </div>

            <div class="flex items-center gap-1.5">
                <div class="relative" x-data="{ open: false }" @keydown.escape.window="open=false" @click.outside="open=false">
                    <button type="button"
                            @click="open = !open"
                            class="btn-ghost !py-2 !px-3"
                            :aria-expanded="open.toString()"
                            aria-haspopup="menu"
                            aria-label="{{ __('lang.label') }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.7 3.3 2.7 14.7 0 18M12 3c-2.7 3.3-2.7 14.7 0 18"/></svg>
                        <span class="text-xs font-semibold uppercase tracking-wider">{{ $locale }}</span>
                        <svg class="h-3 w-3 opacity-60" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4.5 6 7.5 9 4.5"/></svg>
                    </button>
                    <div x-show="open" x-transition.origin.top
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

                <button type="button"
                        @click="toggleTheme()"
                        class="btn-ghost !py-2 !px-2.5"
                        :aria-label="dark ? @js(__('theme.light')) : @js(__('theme.dark'))"
                        :aria-pressed="dark.toString()"
                        title="{{ __('theme.toggle') }}">
                    <svg x-show="!dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg x-show="dark" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>

                <a href="{{ $homeUrl }}#contact" class="btn-primary hidden md:inline-flex">
                    {{ __('nav.cta') }}
                    <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>

                <button type="button"
                        class="btn-ghost !p-2 md:hidden"
                        @click="menuOpen = true"
                        :aria-expanded="menuOpen.toString()"
                        aria-label="{{ __('nav.menu') }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </nav>

        <div x-show="menuOpen" x-transition.opacity x-cloak
             class="fixed inset-0 z-50 bg-ink-950/50 backdrop-blur-sm md:hidden"
             @click="menuOpen = false" aria-hidden="true"></div>
        <aside x-show="menuOpen"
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
                <a href="{{ $homeUrl }}#services"  @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.services') }}</a>
                <a href="{{ $homeUrl }}#product"   @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.product') }}</a>
                <a href="{{ $homeUrl }}#portfolio" @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.portfolio') }}</a>
                <a href="{{ $homeUrl }}#why"       @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.why') }}</a>
                <a href="{{ $homeUrl }}#contact"   @click="menuOpen=false" class="rounded-xl px-3 py-3 hover:bg-ink-50 dark:hover:bg-white/5">{{ __('nav.contact') }}</a>
            </nav>
            <div class="mt-6 divider-soft"></div>
            <a href="{{ $homeUrl }}#contact" @click="menuOpen=false" class="btn-primary mt-6 w-full">{{ __('nav.cta') }}</a>
        </aside>
    </header>

    <main id="main">
        {!! $slot ?? '' !!}
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="border-t border-ink-200/70 bg-white py-14 dark:border-white/10 dark:bg-ink-950">
        <div class="container">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="{{ $homeUrl }}" class="flex items-center gap-2.5">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-ink-900 text-white dark:bg-white dark:text-ink-900" aria-hidden="true">
                            <svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 25 V7 L25 25 V7"/></svg>
                        </span>
                        <span class="brand-mark inline-flex items-baseline">
                            <span class="font-display text-[17px] font-bold tracking-tight text-ink-900 dark:text-white">Noori</span><span class="font-display text-[17px] font-bold tracking-tight text-brand-500">Soft</span>
                        </span>
                    </a>
                    <p class="mt-4 max-w-sm text-sm text-ink-600 dark:text-ink-300">{{ __('footer.tagline') }}</p>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.18em] text-ink-500 dark:text-ink-400">{{ __('footer.company') }}</h4>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="{{ $homeUrl }}#why"       class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.about') }}</a></li>
                        <li><a href="{{ $homeUrl }}#services"  class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.services') }}</a></li>
                        <li><a href="{{ $homeUrl }}#portfolio" class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.portfolio') }}</a></li>
                        <li><a href="{{ $homeUrl }}#contact"   class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.contact') }}</a></li>
                    </ul>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.18em] text-ink-500 dark:text-ink-400">{{ __('footer.products') }}</h4>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="{{ route('portfolio.show', 'hawala-hub') }}" class="text-ink-700 hover:text-brand-600 dark:text-ink-200 dark:hover:text-brand-300">{{ __('footer.hawala') }}</a></li>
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
    @stack('scripts')
</body>
</html>
