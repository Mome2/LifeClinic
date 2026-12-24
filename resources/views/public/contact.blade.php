@extends('public.layout')

@section('title', __('public.nav.contact') . ' — ' . __('public.brand.name'))

@section('content')

    {{-- Page Header --}}
    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">
                {{ __('public.contact.eyebrow') }}
            </span>

            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">
                {{ __('public.contact.title') }}
            </h1>

            <p class="mt-3 max-w-2xl text-slate-300">
                {{ __('public.contact.subtitle') }}
            </p>
        </div>
    </section>

    {{-- Contact Content --}}
    <section class="bg-slate-50 py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid items-start gap-8 lg:grid-cols-5">

                {{-- Clinic Information --}}
                <div class="space-y-6 lg:col-span-2">

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                        <h2 class="text-xl font-bold text-[#102741]">
                            {{ __('public.contact.information_title') }}
                        </h2>

                        {{-- Email --}}
                        @if ($clinic->email)
                            <div class="mt-7 flex items-start gap-4">
                                <div
                                    class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                                    <i class="fa-solid fa-envelope text-lg" aria-hidden="true"></i>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-sm font-semibold text-slate-500">
                                        {{ __('public.contact.email') }}
                                    </h3>

                                    <a href="mailto:{{ $clinic->email }}" dir="ltr"
                                        class="mt-1 inline-block break-all font-semibold text-[#102741] transition hover:text-teal-700">
                                        {{ $clinic->email }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        {{-- General Working Hours --}}
                        @if ($clinic->hours)
                            <div class="mt-7 flex items-start gap-4">
                                <div
                                    class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                                    <i class="fa-regular fa-clock text-lg" aria-hidden="true"></i>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-sm font-semibold text-slate-500">
                                        {{ __('public.footer.working_hours') }}
                                    </h3>

                                    <p class="mt-1 font-semibold leading-7 text-[#102741]">
                                        {{ $clinic->hours }}
                                    </p>
                                </div>
                            </div>
                        @endif

                    </div>

                    {{-- Branches --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                        <h2 class="text-xl font-bold text-[#102741]">
                            {{ __('public.contact.branches_title') }}
                        </h2>

                        <div class="mt-5 divide-y divide-slate-200">

                            @forelse ($branches as $branch)
                                <article class="py-5 first:pt-0 last:pb-0">

                                    <h3 class="text-lg font-bold text-[#102741]">
                                        {{ $branch->name }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-600">
                                        {{ $branch->address }}
                                    </p>

                                    {{-- Branch Phone Numbers --}}
                                    @if ($branch->phones)
                                        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2">
                                            @foreach ($branch->phones as $phone)
                                                <a href="tel:{{ $phone }}"
                                                    class="inline-flex items-center gap-2 text-sm font-semibold text-teal-700 transition hover:text-teal-900">
                                                    <i class="fa-solid fa-phone rtl:rotate-y-180 text-xs"
                                                        aria-hidden="true"></i>
                                                    <span dir="ltr">{{ $phone }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2">
                                        <a href="https://wa.me/{{ $branch->whatsapp }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-2 text-sm font-semibold text-teal-700 transition hover:text-teal-900">
                                            <i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i>
                                            <span dir="ltr" class="unicode-isolate">{{ $branch->whatsapp }}</span>
                                        </a>
                                    </div>

                                    {{-- Google Maps --}}
                                    @if ($branch->map_url)
                                        <a href="{{ $branch->map_url }}" target="_blank" rel="noopener noreferrer"
                                            class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-[#102741] transition hover:text-teal-700">
                                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                            {{ __('public.contact.directions') }}
                                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"
                                                aria-hidden="true"></i>
                                        </a>
                                    @endif

                                </article>
                            @empty
                                <p class="py-5 text-sm text-slate-500">
                                    {{ __('public.contact.no_branches') }}
                                </p>
                            @endforelse

                        </div>
                    </div>

                </div>

                {{-- Contact Form --}}
                <div class="lg:col-span-3">
                    <x-contact-message class="h-full" />
                </div>

            </div>
        </div>
    </section>

@endsection
