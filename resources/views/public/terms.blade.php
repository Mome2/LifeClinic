@extends('public.layout')

@section('title', __('public.footer.terms_of_use') . ' — ' . __('public.brand.name'))

@section('content')
    @php
        $currentLocale = app()->getLocale();
        $isRtl = $currentLocale === 'ar';
    @endphp

    <div dir="{{ $isRtl ? 'rtl' : 'ltr' }}" class="mx-auto max-w-4xl px-4 py-12 text-slate-800 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-[#102741]">
            {{ __('public.footer.terms_of_use') }}
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            {{ __('public.terms.last_updated') }}
        </p>

        <div class="mt-8 space-y-6 text-sm leading-relaxed text-slate-700">
            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.terms.acceptance_title') }}</h2>
                <p class="mt-2">{{ __('public.terms.acceptance_body') }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.terms.medical_disclaimer_title') }}</h2>
                <p class="mt-2">{{ __('public.terms.medical_disclaimer_body') }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.terms.appointments_title') }}</h2>
                <p class="mt-2">{{ __('public.terms.appointments_body') }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.terms.ip_title') }}</h2>
                <p class="mt-2">{{ __('public.terms.ip_body') }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.terms.changes_title') }}</h2>
                <p class="mt-2">{{ __('public.terms.changes_body') }}</p>
            </section>
        </div>
    </div>
@endsection
