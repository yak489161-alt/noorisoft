@extends('layouts.site', [
    'title'       => __('hawala.meta_title'),
    'description' => __('hawala.meta_description'),
])

@php
    $modules = [
        ['key' => 'dashboard',   'icon' => 'M3 13l9-9 9 9M5 11v9h14v-9'],
        ['key' => 'customers',   'icon' => 'M16 11a4 4 0 1 0-8 0 4 4 0 0 0 8 0zM2 21a8 8 0 0 1 16 0M22 21a6 6 0 0 0-9-5.2'],
        ['key' => 'currencies',  'icon' => 'M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6'],
        ['key' => 'exchange',    'icon' => 'M3 7h13l-3-3M21 17H8l3 3'],
        ['key' => 'transfers',   'icon' => 'M5 12h14M13 6l6 6-6 6'],
        ['key' => 'expenses',    'icon' => 'M3 12h18M3 6h18M3 18h12'],
        ['key' => 'debtors',     'icon' => 'M9 12h6M12 9v6M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
        ['key' => 'accounts',    'icon' => 'M4 7h16v10H4zM4 11h16'],
        ['key' => 'reports',     'icon' => 'M4 19V5M9 19V9M14 19v-7M19 19V3'],
        ['key' => 'calculator',  'icon' => 'M5 3h14v18H5zM9 7h6M8 11h2M12 11h2M16 11h0M8 15h2M12 15h2M16 15h0M8 19h2M12 19h2M16 19h0'],
        ['key' => 'settings',    'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1A2 2 0 1 1 7 4.6l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z'],
    ];

    $stats = [
        ['key' => 'currencies',   'value' => '8+'],
        ['key' => 'transactions', 'value' => '∞'],
        ['key' => 'languages',    'value' => '3'],
        ['key' => 'platforms',    'value' => 'Web'],
    ];
@endphp

@section('content')

    {{-- =================== HERO =================== --}}
    <section class="relative overflow-hidden bg-hero">
        <div class="container relative pt-14 sm:pt-20 lg:pt-24 pb-10 lg:pb-14">

            <a href="{{ url('/') }}#portfolio" class="inline-flex items-center gap-1.5 text-sm text-ink-500 hover:text-ink-900 dark:text-ink-400 dark:hover:text-white">
                <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                {{ __('hawala.back') }}
            </a>

            <div class="mt-6 grid gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-6">
                    <span class="chip">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                        {{ __('hawala.eyebrow') }}
                    </span>
                    <h1 class="h-display mt-5 text-4xl sm:text-5xl lg:text-[56px] lg:leading-[1.05] text-balance">
                        {{ __('hawala.title') }}
                    </h1>
                    <p class="mt-5 max-w-xl text-lg text-ink-600 dark:text-ink-300 text-pretty">
                        {{ __('hawala.lede') }}
                    </p>

                    <dl class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach($stats as $s)
                            <div class="rounded-2xl border border-ink-200/70 bg-white p-4 dark:border-white/10 dark:bg-white/[0.03]">
                                <dt class="text-[11px] font-semibold uppercase tracking-wider text-ink-500 dark:text-ink-400">{{ __("hawala.stat.$s[key].label") }}</dt>
                                <dd class="mt-1 font-display text-2xl font-bold text-ink-900 dark:text-white">{{ $s['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ url('/') }}#contact" class="btn-primary">
                            {{ __('hawala.cta_demo') }}
                            <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="{{ url('/') }}#contact" class="btn-secondary">
                            {{ __('hawala.cta_buy') }}
                        </a>
                    </div>

                    <p class="mt-5 flex items-center gap-2 text-xs text-ink-500 dark:text-ink-400">
                        <svg class="h-4 w-4 text-brand-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                        {{ __('hawala.trust') }}
                    </p>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative">
                        <div class="absolute -inset-3 rounded-[2rem] bg-gradient-to-br from-brand-500/10 via-transparent to-accent-400/10 blur-2xl" aria-hidden="true"></div>
                        <div class="relative overflow-hidden rounded-2xl border border-ink-200/70 bg-ink-950 shadow-panel dark:border-white/10">
                            <div class="flex items-center gap-2 border-b border-white/10 px-4 py-2.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                                <span class="ms-3 truncate text-[11px] font-mono text-ink-400">app.hawala-hub.local / dashboard</span>
                            </div>
                            <img
                                src="{{ asset('images/portfolio/hawala-hub-dashboard.png') }}"
                                alt="{{ __('hawala.image_alt') }}"
                                class="block w-full"
                                loading="eager"
                                decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =================== KEY FEATURES =================== --}}
    <section class="section">
        <div class="container">
            <div class="max-w-2xl">
                <span class="eyebrow"><span class="inline-block h-px w-6 bg-brand-500"></span>{{ __('hawala.features_eyebrow') }}</span>
                <h2 class="h-display mt-4 text-3xl sm:text-4xl lg:text-[40px] lg:leading-[1.15] text-balance">
                    {{ __('hawala.features_title') }}
                </h2>
                <p class="mt-3 text-ink-600 dark:text-ink-300 text-pretty">{{ __('hawala.features_subtitle') }}</p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach(['multi_currency', 'real_time', 'audit', 'roles', 'reports', 'offline'] as $f)
                    <article class="card">
                        <div class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @switch($f)
                                    @case('multi_currency')
                                        <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                    @break
                                    @case('real_time')
                                        <path d="M3 12a9 9 0 1 1 9 9"/><path d="M3 12l3-3M3 12l3 3"/>
                                    @break
                                    @case('audit')
                                        <path d="M3 7l9-4 9 4-9 4-9-4zM3 12l9 4 9-4M3 17l9 4 9-4"/>
                                    @break
                                    @case('roles')
                                        <path d="M16 11a4 4 0 1 0-8 0 4 4 0 0 0 8 0zM2 21a8 8 0 0 1 16 0M22 21a6 6 0 0 0-9-5.2"/>
                                    @break
                                    @case('reports')
                                        <path d="M4 19V5M9 19V9M14 19v-7M19 19V3"/>
                                    @break
                                    @case('offline')
                                        <circle cx="12" cy="12" r="9"/><path d="M3 12h18"/>
                                    @break
                                @endswitch
                            </svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-ink-900 dark:text-white">{{ __("hawala.feature.$f.title") }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-600 dark:text-ink-300">{{ __("hawala.feature.$f.body") }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =================== MODULES =================== --}}
    <section class="section bg-ink-50/60 dark:bg-white/[0.015]">
        <div class="container">
            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <span class="eyebrow"><span class="inline-block h-px w-6 bg-brand-500"></span>{{ __('hawala.modules_eyebrow') }}</span>
                    <h2 class="h-display mt-4 text-3xl sm:text-4xl lg:text-[40px] lg:leading-[1.15] text-balance">
                        {{ __('hawala.modules_title') }}
                    </h2>
                    <p class="mt-3 text-ink-600 dark:text-ink-300 text-pretty">{{ __('hawala.modules_subtitle') }}</p>
                </div>
                <div class="lg:col-span-8">
                    <ul class="grid gap-px overflow-hidden rounded-3xl border border-ink-200/70 bg-ink-200/70 dark:border-white/10 dark:bg-white/10 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($modules as $m)
                            <li class="flex items-start gap-3 bg-white p-5 dark:bg-ink-950">
                                <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="{{ $m['icon'] }}"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-sm font-semibold text-ink-900 dark:text-white">{{ __("hawala.module.$m[key].title") }}</div>
                                    <div class="mt-0.5 text-xs text-ink-500 dark:text-ink-400">{{ __("hawala.module.$m[key].desc") }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- =================== SCREENSHOT GALLERY =================== --}}
    <section class="section">
        <div class="container">
            <div class="max-w-2xl">
                <span class="eyebrow"><span class="inline-block h-px w-6 bg-brand-500"></span>{{ __('hawala.gallery_eyebrow') }}</span>
                <h2 class="h-display mt-4 text-3xl sm:text-4xl lg:text-[40px] lg:leading-[1.15] text-balance">
                    {{ __('hawala.gallery_title') }}
                </h2>
                <p class="mt-3 text-ink-600 dark:text-ink-300 text-pretty">{{ __('hawala.gallery_subtitle') }}</p>
            </div>

            <figure class="mt-10 overflow-hidden rounded-3xl border border-ink-200/70 bg-ink-950 shadow-panel dark:border-white/10">
                <div class="flex items-center gap-2 border-b border-white/10 px-4 py-2.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                    <span class="ms-3 truncate text-[11px] font-mono text-ink-400">{{ __('hawala.gallery_caption_1') }}</span>
                </div>
                <img
                    src="{{ asset('images/portfolio/hawala-hub-dashboard.png') }}"
                    alt="{{ __('hawala.image_alt') }}"
                    class="block w-full"
                    loading="lazy"
                    decoding="async">
                <figcaption class="border-t border-white/10 px-4 py-3 text-center text-xs text-ink-400">{{ __('hawala.gallery_caption_1') }}</figcaption>
            </figure>
        </div>
    </section>

    {{-- =================== TECH + CTA =================== --}}
    <section class="section bg-ink-900 text-white dark:bg-ink-950">
        <div class="container">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="eyebrow !text-brand-300"><span class="inline-block h-px w-6 bg-brand-300"></span>{{ __('hawala.tech_eyebrow') }}</span>
                    <h2 class="h-display !text-white mt-4 text-3xl sm:text-4xl lg:text-[40px] lg:leading-[1.15] text-balance">
                        {{ __('hawala.tech_title') }}
                    </h2>
                    <p class="mt-4 max-w-xl text-ink-200 text-pretty">{{ __('hawala.tech_subtitle') }}</p>
                    <ul class="mt-6 flex flex-wrap gap-2">
                        @foreach(['Laravel', 'PHP 8', 'MySQL', 'TailwindCSS', 'Alpine.js', 'Livewire', 'REST API', 'Multi-tenant'] as $t)
                            <li class="rounded-full border border-white/15 bg-white/[0.04] px-3 py-1 text-xs font-mono uppercase tracking-wider text-ink-200">{{ $t }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="lg:col-span-5">
                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-7">
                        <h3 class="font-display text-xl font-semibold text-white">{{ __('hawala.cta_title') }}</h3>
                        <p class="mt-2 text-sm text-ink-200">{{ __('hawala.cta_body') }}</p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ url('/') }}#contact" class="btn-primary !bg-white !text-ink-900 hover:!bg-ink-100">
                                {{ __('hawala.cta_demo') }}
                                <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                            <a href="{{ url('/') }}#contact" class="btn-secondary !bg-white/[0.04] !border-white/15 !text-white hover:!bg-white/10">
                                {{ __('hawala.cta_buy') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
