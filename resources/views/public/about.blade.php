@extends('public.layout')

@section('title', __('public.nav.about') . ' — ' . __('public.brand.name'))

@section('content')
    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">{{ __('public.about.eyebrow') }}</span>
            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ __('public.about.title') }}</h1>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <img src="{{ asset('images/public/about-clinic.jpg') }}" alt="{{ __('public.placeholders.about_image') }}"
                    class="aspect-[4/3] w-full rounded-3xl object-cover shadow-md">
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-[#102741]">{{ __('public.about.mission_title') }}</h2>
                <p class="text-slate-600">{{ __('public.about.body') }}</p>
                <p class="text-slate-600">{{ __('public.about.mission_body') }}</p>

                <div class="grid gap-4 pt-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <h3 class="font-bold text-[#102741]">{{ __('public.about.pillar_1_title') }}</h3>
                        <p class="mt-1 text-xs text-slate-600">{{ __('public.about.pillar_1_desc') }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <h3 class="font-bold text-[#102741]">{{ __('public.about.pillar_2_title') }}</h3>
                        <p class="mt-1 text-xs text-slate-600">{{ __('public.about.pillar_2_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="bg-slate-50 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <h2 class="text-2xl font-bold text-[#102741] sm:text-3xl">{{ __('public.about.services_title') }}</h2>
                <p class="mt-3 leading-relaxed text-slate-600">{{ __('public.about.services_intro') }}</p>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                {{-- service number => how many items it has --}}
                @foreach ([1 => 5, 2 => 4, 3 => 4, 4 => 3, 5 => 5, 6 => 4] as $service => $count)
                    <article class="rounded-2xl border border-t-4 border-slate-200 border-t-teal-500 bg-white p-6">
                        <h3 class="text-lg font-bold text-[#102741]">{{ __("public.about.service_{$service}_title") }}</h3>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            @for ($i = 1; $i <= $count; $i++)
                                <li class="flex gap-3">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-teal-500"
                                        aria-hidden="true"></span>
                                    <span>{{ __("public.about.service_{$service}_item_{$i}") }}</span>
                                </li>
                            @endfor
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why choose us --}}
    <section class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-[#102741] sm:text-3xl">{{ __('public.about.why_title') }}</h2>
            <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @for ($i = 1; $i <= 5; $i++)
                    <li class="flex gap-3 rounded-2xl border border-slate-200 p-4">
                        <span class="font-bold text-teal-600" aria-hidden="true">✓</span>
                        <span class="text-slate-700">{{ __("public.about.why_{$i}") }}</span>
                    </li>
                @endfor
            </ul>
        </div>
    </section>
@endsection
