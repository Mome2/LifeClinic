@extends('public.layout')

@section('title', __('public.brand.name'))

@section('meta_description', __('public.brand.description'))

@section('content')

    {{-- 1. Hero --}}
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
                    @guest
                        <a href="#booking-section"
                            class="rounded-xl bg-teal-500 px-6 py-3.5 text-sm font-bold text-[#102741] shadow-md transition hover:bg-teal-400">
                            {{ __('public.hero.cta_primary') }}
                        </a>
                    @endguest

                    <a href="{{ route('public.services', ['locale' => app()->getLocale()]) }}"
                        class="rounded-xl border border-white/25 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10">
                        {{ __('public.hero.cta_secondary') }}
                    </a>
                </div>

                {{-- Statistics --}}
                <div class="mt-10 grid grid-cols-2 gap-6 border-t border-white/10 pt-6">
                    <a href="#branches">
                        <span class="block text-3xl font-extrabold text-teal-300">
                            {{ $branchCount }}
                        </span>

                        <span class="mt-1 block text-xs font-medium text-slate-300">
                            {{ __('public.hero.stat_branches') }}
                        </span>
                    </a>

                    <a href="#services">
                        <span class="block text-3xl font-extrabold text-teal-300">
                            {{ $specializationCount > 10 ? '10+' : $specializationCount }}
                        </span>

                        <span class="mt-1 block text-xs font-medium text-slate-300">
                            {{ __('public.hero.stat_programs') }}
                        </span>
                    </a>
                </div>
            </div>

            {{-- Hero Image --}}
            <div class="relative">
                <img src="{{ asset('images/public/hero-physiotherapy.jpg') }}"
                    alt="{{ __('public.placeholders.hero_image') }}"
                    class="aspect-[4/3] w-full rounded-3xl object-cover shadow-2xl">
            </div>

        </div>
    </section>

    {{-- 2. Featured Services --}}
    @if ($services->isNotEmpty())
        <section class="bg-slate-50 py-20" id="services">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div class="max-w-2xl">
                        <h2 class="text-3xl font-bold tracking-tight text-[#102741]">
                            {{ __('public.services.section_title') }}
                        </h2>

                        <p class="mt-3 text-slate-600">
                            {{ __('public.services.section_description') }}
                        </p>
                    </div>

                    <a href="{{ route('public.services', ['locale' => app()->getLocale()]) }}"
                        class="inline-flex items-center gap-2 font-semibold text-teal-700 underline-offset-4 transition hover:underline">
                        {{ __('public.services.view_all') }}

                        <span aria-hidden="true" class="rtl:rotate-180">→</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($services as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                </div>

            </div>
        </section>
    @endif

    {{-- 3. Service Packages --}}
    @if ($packages->isNotEmpty())
        <section class="border-t border-slate-200 bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="mb-10 max-w-2xl">
                    <h2 class="text-3xl font-bold tracking-tight text-[#102741]">
                        {{ __('public.packages.section_title') }}
                    </h2>

                    <p class="mt-3 text-slate-600">
                        {{ __('public.packages.section_description') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        <x-package-card :package="$package" />
                    @endforeach
                </div>

            </div>
        </section>
    @endif

    {{-- 4. About Life Clinic --}}
    <section class="border-y border-slate-200 bg-white py-16">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">

            <div>
                <img src="{{ asset('images/public/about-clinic.jpg') }}" alt="{{ __('public.placeholders.about_image') }}"
                    loading="lazy" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-md">
            </div>

            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-teal-600">
                    {{ __('public.about.eyebrow') }}
                </span>

                <h2 class="mt-1 text-3xl font-bold text-[#102741]">
                    {{ __('public.about.title') }}
                </h2>

                <p class="mt-4 text-slate-600">
                    {{ __('public.about.body') }}
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('public.about', ['locale' => app()->getLocale()]) }}"
                        class="rounded-xl bg-[#102741] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#19385c]">
                        {{ __('public.about.learn_more') }}
                    </a>

                    <a href="{{ route('public.doctors', ['locale' => app()->getLocale()]) }}"
                        class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-[#102741] transition hover:bg-slate-100">
                        {{ __('public.about.meet_doctors') }}
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- 5. Gallery Preview --}}
    @if ($galleryItems->isNotEmpty())
        <section class="border-t border-slate-200 bg-white py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-teal-600">
                            {{ __('public.gallery.eyebrow') }}
                        </span>

                        <h2 class="mt-1 text-3xl font-bold text-[#102741]">
                            {{ __('public.gallery.title') }}
                        </h2>
                    </div>

                    <a href="{{ route('public.gallery', ['locale' => app()->getLocale()]) }}"
                        class="text-sm font-semibold text-teal-600 transition hover:text-teal-700">
                        {{ __('public.gallery.view_all') }}

                        <i class="fa-solid fa-arrow-right rtl:rotate-180" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($galleryItems as $item)
                        <figure class="overflow-hidden rounded-2xl bg-slate-100">
                            <img src="{{ $item->image_url }}" alt="{{ $item->localized_alt }}" loading="lazy"
                                decoding="async"
                                class="aspect-[4/3] w-full object-cover transition-transform duration-500 hover:scale-105">
                        </figure>
                    @endforeach
                </div>

            </div>
        </section>
    @endif
    <x-appointment-request :action="route('appointment.store', ['locale' => app()->getLocale()])" />
@endsection
