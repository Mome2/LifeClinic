
@extends('public.layout')

@section('title', __('public.nav.doctors') . ' — ' . __('public.brand.name'))

@section('content')

    {{-- Page Header --}}
    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">
                {{ __('public.doctors.eyebrow') }}
            </span>

            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">
                {{ __('public.doctors.title') }}
            </h1>

            <p class="mt-3 max-w-2xl text-slate-300">
                {{ __('public.doctors.subtitle') }}
            </p>
        </div>
    </section>

    {{-- Doctors --}}
    @if ($doctors->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">

                @foreach ($doctors as $doctor)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-shadow duration-300 hover:shadow-lg">

                        {{-- Doctor Image --}}
                        <div class="group relative aspect-[4/4] overflow-hidden bg-slate-100">

                            @if ($doctor->preferences?->profile_photo_url)
                                <img
                                    src="{{ $doctor->preferences->profile_photo_url }}"
                                    alt="{{ $doctor->localized_name }}"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    loading="lazy"
                                    decoding="async"
                                >
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <svg
                                        class="h-24 w-24 text-slate-300"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"
                                        />
                                    </svg>
                                </div>
                            @endif

                            {{-- WhatsApp --}}
                            @if ($doctor->preferences?->whatsapp_url)
                                <div class="pointer-events-none absolute inset-0 bg-[#102741]/50 opacity-100 transition-opacity duration-300 sm:opacity-0 sm:group-hover:opacity-100">
                                </div>

                                <a
                                    href="{{ $doctor->preferences->whatsapp_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="WhatsApp"
                                    class="absolute left-1/2 top-1/2 z-10 -translate-x-1/2 -translate-y-1/2 transition-all duration-300 sm:scale-75 sm:opacity-0 sm:group-hover:scale-100 sm:group-hover:opacity-100 sm:focus-visible:scale-100 sm:focus-visible:opacity-100"
                                >
                                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-green-500 text-white shadow-xl transition-colors duration-300 hover:bg-green-600">
                                        <svg
                                            class="h-9 w-9"
                                            fill="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path d="M20.52 3.48A11.9 11.9 0 0 0 12.04 0C5.45 0 .09 5.36.09 11.95c0 2.1.55 4.15 1.59 5.96L0 24l6.25-1.64a11.9 11.9 0 0 0 5.78 1.47h.01c6.59 0 11.95-5.36 11.95-11.95 0-3.19-1.24-6.19-3.47-8.4ZM12.04 21.8a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.71.97.99-3.62-.24-.37a9.86 9.86 0 0 1-1.52-5.24c0-5.46 4.45-9.91 9.91-9.91a9.84 9.84 0 0 1 7.01 2.91 9.84 9.84 0 0 1 2.9 7.01c0 5.46-4.45 9.84-9.94 9.84Z"/>
                                        </svg>
                                    </span>
                                </a>
                            @endif

                        </div>

                        {{-- Doctor Information --}}
                        <div class="p-6">

                            <span class="text-sm font-semibold text-teal-600">
                                {{ $doctor->localized_postion }}
                            </span>

                            <h2 class="mt-1 text-xl font-bold text-[#102741]">
                                {{ $doctor->localized_name }}
                            </h2>

                            {{-- Specializations --}}
                            @if ($doctor->specializations->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($doctor->specializations as $specialization)
                                        <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-medium text-teal-700">
                                            {{ $specialization->localized_name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Biography --}}
                            @if ($doctor->preferences?->localized_bio)
                                <p class="mt-4 text-sm leading-7 text-slate-600">
                                    {{ $doctor->preferences->localized_bio }}
                                </p>
                            @endif

                        </div>
                    </article>
                @endforeach

            </div>
        </section>
    @endif

@endsection
