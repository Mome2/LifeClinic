@extends('public.layout')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-[#102741] via-[#153456] to-[#0e4d5c] text-white">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div>
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-teal-400/30 bg-teal-500/10 px-3.5 py-1 text-xs font-semibold text-teal-300">
                    {{ __('public.hero.badge') }}
                </span>
                <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                    {{ __('public.hero.title') }}
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-300">
                    {{ __('public.hero.subtitle') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#booking-section"
                        class="rounded-xl bg-teal-500 px-6 py-3.5 text-sm font-bold text-[#102741] shadow-md transition hover:bg-teal-400">
                        {{ __('public.hero.cta_primary') }}
                    </a>
                    <a href="{{ route('localized.pages.services', ['locale' => app()->getLocale()]) }}"
                        class="rounded-xl border border-white/25 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10">
                        {{ __('public.hero.cta_secondary') }}
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-6 border-t border-white/10 pt-6">
                    <div>
                        <span class="block text-3xl font-extrabold text-teal-300">
                            2
                        </span>
                        <span class="mt-1 block text-xs font-medium text-slate-300">
                            {{ __('public.hero.stat_branches') }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-3xl font-extrabold text-teal-300">
                            {{ $Specializations > 10 ? '10+' : $Specializations }}
                        </span>
                        <span class="mt-1 block text-xs font-medium text-slate-300">
                            {{ __('public.hero.stat_programs') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Hero Image Placeholder --}}
            <div class="relative">
                <img src="{{ asset('images/public/hero-physiotherapy.jpg') }}"
                    alt="{{ __('public.placeholders.hero_image') }}"
                    class="aspect-[4/3] w-full rounded-3xl object-cover shadow-2xl" />
            </div>
        </div>
    </section>

    {{-- 2. Featured Services Preview --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span
                    class="text-xs font-bold uppercase tracking-wider text-teal-600">{{ __('public.services.eyebrow') }}</span>
                <h2 class="mt-1 text-3xl font-bold text-[#102741]">{{ __('public.services.title') }}</h2>
            </div>
            <a href="{{ route('localized.pages.services', ['locale' => app()->getLocale()]) }}"
                class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                {{ __('public.services.view_all') }} {{ app()->isLocale('ar') ? '←' : '→' }}
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (['ortho', 'sports', 'neuro', 'spine', 'postop', 'electro'] as $key)
                <div
                    class="shadow-xs rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-teal-500/50">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-[#102741]">{{ __("public.services.items.{$key}.title") }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ __("public.services.items.{$key}.desc") }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 3. About & Doctors Teaser --}}
    <section class="border-y border-slate-200 bg-white py-16">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <img src="{{ asset('images/public/about-clinic.jpg') }}" alt="{{ __('public.placeholders.about_image') }}"
                    class="aspect-[4/3] w-full rounded-3xl object-cover shadow-md">
            </div>

            <div>
                <span
                    class="text-xs font-bold uppercase tracking-wider text-teal-600">{{ __('public.about.eyebrow') }}</span>
                <h2 class="mt-1 text-3xl font-bold text-[#102741]">{{ __('public.about.title') }}</h2>
                <p class="mt-4 text-slate-600">{{ __('public.about.body') }}</p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('localized.pages.about', ['locale' => app()->getLocale()]) }}"
                        class="rounded-xl bg-[#102741] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#19385c]">
                        {{ __('public.about.learn_more') }}
                    </a>
                    {{-- <a href="{{ route('localized.pages.doctors', ['locale' => app()->getLocale()]) }}"
                        class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-[#102741] transition hover:bg-slate-100">
                        {{ __('public.about.meet_doctors') }}
                    </a> --}}
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Prices Snapshot
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span
                    class="text-xs font-bold uppercase tracking-wider text-teal-600">{{ __('public.prices.eyebrow') }}</span>
                <h2 class="mt-1 text-3xl font-bold text-[#102741]">{{ __('public.prices.title') }}</h2>
            </div>
            <a href="{{ route('localized.pages.prices', ['locale' => app()->getLocale()]) }}"
                class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                {{ __('public.prices.view_all') }} {{ app()->isLocale('ar') ? '←' : '→' }}
            </a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ([['key' => 'assessment', 'price' => 350, 'featured' => false], ['key' => 'pkg6', 'price' => 1600, 'featured' => true], ['key' => 'pkg12', 'price' => 3000, 'featured' => false]] as $plan)
                <div
                    class="{{ $plan['featured'] ? 'border-teal-600 ring-2 ring-teal-600/20' : 'border-slate-200' }} shadow-xs rounded-2xl border bg-white p-7">
                    <h3 class="text-lg font-bold text-[#102741]">{{ __("public.prices.items.{$plan['key']}.title") }}</h3>
                    <div class="mt-4 flex items-baseline gap-1.5">
                        <span class="text-3xl font-extrabold text-[#102741]">{{ $plan['price'] }}</span>
                        <span class="text-sm font-semibold text-slate-500">currencyDisplay</span>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">{{ __("public.prices.items.{$plan['key']}.desc") }}</p>
                    <a href="#booking-section"
                        class="{{ $plan['featured'] ? 'bg-teal-600 text-white hover:bg-teal-700' : 'bg-slate-100 text-[#102741] hover:bg-slate-200' }} mt-6 block rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition">
                        {{ __('public.prices.book_plan') }}
                    </a>
                </div>
            @endforeach
        </div>
    </section>
--}}
    {{-- 5. Gallery Preview (4 Placeholder Slots) --}}
    <section class="border-t border-slate-200 bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <span
                        class="text-xs font-bold uppercase tracking-wider text-teal-600">{{ __('public.gallery.eyebrow') }}</span>
                    <h2 class="mt-1 text-3xl font-bold text-[#102741]">{{ __('public.gallery.title') }}</h2>
                </div>
                <a href="{{ route('localized.pages.gallery', ['locale' => app()->getLocale()]) }}"
                    class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                    {{ __('public.gallery.view_all') }} {{ app()->isLocale('ar') ? '←' : '→' }}
                </a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @for ($i = 1; $i <= 4; $i++)
                    <!-- IMAGE PLACEHOLDER: Download clinic gallery photo #{{ $i }} (recommended 600x450px) and save to: public/images/public/gallery-{{ $i }}.jpg -->
                    <div
                        class="flex aspect-[4/3] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-4 text-center">
                        <span class="text-xs font-semibold text-slate-600">{{ __("public.gallery.photo_{$i}") }}</span>
                        <code
                            class="mt-1 rounded bg-slate-200 px-2 py-0.5 text-[11px] text-slate-500">public/images/public/gallery-{{ $i }}.jpg</code>
                    </div>
                @endfor
            </div>
        </div>
    </section>
@endsection
