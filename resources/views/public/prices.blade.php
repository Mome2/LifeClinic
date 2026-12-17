@extends('public.layout')

@section('title', __('public.nav.prices') . ' — ' . __('public.brand.name'))

@section('content')
    @php
        $currencyDisplay = app()->isLocale('ar')
            ? config('localization.currency.symbol', 'ج.م')
            : config('localization.currency.code', 'EGP');
        $plans = [
            ['key' => 'assessment', 'price' => 350, 'featured' => false],
            ['key' => 'single', 'price' => 300, 'featured' => false],
            ['key' => 'sports', 'price' => 400, 'featured' => false],
            ['key' => 'pkg6', 'price' => 1600, 'featured' => true],
            ['key' => 'pkg12', 'price' => 3000, 'featured' => false],
        ];
    @endphp

    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">{{ __('public.prices.eyebrow') }}</span>
            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ __('public.prices.title') }}</h1>
            <p class="mt-3 max-w-2xl text-slate-300">{{ __('public.prices.subtitle') }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($plans as $plan)
                <div
                    class="{{ $plan['featured'] ? 'border-teal-600 ring-2 ring-teal-600/20' : 'border-slate-200' }} shadow-xs flex flex-col justify-between rounded-2xl border bg-white p-7">
                    <div>
                        <h2 class="text-lg font-bold text-[#102741]">{{ __("public.prices.items.{$plan['key']}.title") }}
                        </h2>
                        <div class="mt-4 flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-[#102741]">{{ $plan['price'] }}</span>
                            <span class="text-sm font-semibold text-slate-500">{{ $currencyDisplay }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">{{ __("public.prices.items.{$plan['key']}.desc") }}</p>
                    </div>

                    <a href="{{ route('localized.pages.contact', ['locale' => app()->getLocale()]) }}#booking-section"
                        class="{{ $plan['featured'] ? 'bg-teal-600 text-white hover:bg-teal-700' : 'bg-slate-100 text-[#102741] hover:bg-slate-200' }} mt-6 block rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition">
                        {{ __('public.prices.book_plan') }}
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endsection
