@extends('public.layout')

@section('title', __('public.footer.privacy_policy') . ' — ' . __('public.brand.name'))

@section('content')
    @php
        $currentLocale = app()->getLocale();
        $isRtl = $currentLocale === 'ar';
    @endphp

    <div dir="{{ $isRtl ? 'rtl' : 'ltr' }}" class="mx-auto max-w-4xl px-4 py-12 text-slate-800 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-[#102741]">
            {{ __('public.footer.privacy_policy') }}
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            {{ __('public.privacy.last_updated') }}
        </p>

        <div class="mt-8 space-y-6 text-sm leading-relaxed text-slate-700">
            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.privacy.data_collected_title') }}</h2>
                <p class="mt-2">{{ __('public.privacy.data_collected_body') }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.privacy.how_used_title') }}</h2>
                <p class="mt-2">{{ __('public.privacy.how_used_body') }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.privacy.cookies_title') }}</h2>
                <p class="mt-2">{{ __('public.privacy.cookies_body') }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.privacy.security_title') }}</h2>
                <p class="mt-2">{{ __('public.privacy.security_body') }}</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-[#102741]">{{ __('public.privacy.rights_contact_title') }}</h2>
                <p class="mt-2">{{ __('public.privacy.rights_contact_body') }}</p>
            </section>
        </div>
    </div>
@endsection
