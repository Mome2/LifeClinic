@extends('public.layout')

@section('title', __('public.nav.doctors') . ' — ' . __('public.brand.name'))

@section('content')
    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">{{ __('public.doctors.eyebrow') }}</span>
            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ __('public.doctors.title') }}</h1>
            <p class="mt-3 max-w-2xl text-slate-300">{{ __('public.doctors.subtitle') }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (['doc_1', 'doc_2', 'doc_3'] as $index => $doc)
                <div class="shadow-xs overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <!-- IMAGE PLACEHOLDER: Download doctor portrait #{{ $index + 1 }} (recommended 600x650px) and save to: public/images/public/doctor-{{ $index + 1 }}.jpg -->
                    <div
                        class="flex aspect-[4/4] flex-col items-center justify-center border-b border-dashed border-slate-300 bg-slate-100 p-6 text-center">
                        <svg class="h-14 w-14 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <code
                            class="mt-2 rounded bg-slate-200 px-2 py-0.5 text-xs text-slate-600">public/images/public/doctor-{{ $index + 1 }}.jpg</code>
                    </div>

                    <div class="p-6">
                        <span
                            class="text-xs font-semibold text-teal-600">{{ __("public.doctors.items.{$doc}.role") }}</span>
                        <h2 class="mt-1 text-xl font-bold text-[#102741]">{{ __("public.doctors.items.{$doc}.name") }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ __("public.doctors.items.{$doc}.bio") }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
