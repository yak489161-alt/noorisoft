@extends('layouts.site', [
    'title'       => __("portfolio.$slug.title") . ' — ' . __('coming_soon.title'),
    'description' => __('coming_soon.description'),
])

@section('content')
    <section class="section">
        <div class="container">
            <a href="{{ url('/') }}#portfolio" class="inline-flex items-center gap-1.5 text-sm text-ink-500 hover:text-ink-900 dark:text-ink-400 dark:hover:text-white">
                <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                {{ __('hawala.back') }}
            </a>

            <div class="mx-auto mt-10 max-w-2xl text-center">
                <span class="chip">
                    @if($slug === 'mobile-service-app')
                        <span class="h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                        {{ __('coming_soon.android_only') }}
                    @else
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                        {{ __('coming_soon.eyebrow') }}
                    @endif
                </span>
                <h1 class="h-display mt-5 text-4xl sm:text-5xl text-balance">
                    {{ __("portfolio.$slug.title") }}
                </h1>
                <p class="mt-4 text-ink-600 dark:text-ink-300 text-pretty">
                    @if($slug === 'mobile-service-app')
                        {{ __('coming_soon.android_body') }}
                    @else
                        {{ __('coming_soon.body') }}
                    @endif
                </p>

                <div class="mt-8 flex justify-center gap-3">
                    <a href="{{ url('/') }}#contact" class="btn-primary">
                        {{ __('coming_soon.cta') }}
                        <svg class="h-4 w-4 rtl-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
