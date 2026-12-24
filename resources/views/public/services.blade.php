@extends('public.layout')

@section('title', __('public.nav.services') . ' — ' . __('public.brand.name'))

@section('content')

    {{-- Page Header --}}
    <section class="relative overflow-hidden bg-[#102741] py-16 text-white sm:py-20">
        <div class="pointer-events-none absolute -end-24 -top-24 h-72 w-72 rounded-full bg-teal-500/10 blur-3xl">
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">
                {{ __('public.services.eyebrow') }}
            </span>

            <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                {{ __('public.services.title') }}
            </h1>

            <p class="mt-5 max-w-2xl leading-8 text-slate-300">
                {{ __('public.services.subtitle') }}
            </p>
        </div>
    </section>

    {{-- Services Section --}}
    @if ($services->isNotEmpty())
        <section id="services-list" class="bg-slate-50 py-16 sm:py-20" aria-labelledby="services-heading">

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <h2 id="services-heading" class="sr-only">
                    {{ __('public.services.title1') }}
                </h2>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                </div>

            </div>
        </section>
    @endif

    {{-- Packages Section --}}
    @if ($packages->isNotEmpty())
        <section id="packages-list" class="border-t border-slate-200 bg-white py-16 sm:py-20"
            aria-labelledby="packages-heading">

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="mb-10 max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-teal-600">
                        {{ __('public.packages.eyebrow') }}
                    </span>

                    <h2 id="packages-heading" class="mt-2 text-3xl font-bold tracking-tight text-[#102741]">
                        {{ __('public.packages.section_title') }}
                    </h2>

                    <p class="mt-4 leading-7 text-slate-600">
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

@endsection
