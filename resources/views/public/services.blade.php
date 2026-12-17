@extends('public.layout')

@section('title', __('public.nav.services') . ' — ' . __('public.brand.name'))

@section('content')
    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">{{ __('public.services.eyebrow') }}</span>
            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ __('public.services.title') }}</h1>
            <p class="mt-3 max-w-2xl text-slate-300">{{ __('public.services.subtitle') }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach (['spine', 'neck-back', 'joints', 'sports', 'postop', 'stroke', 'nerves', 'shoulder-knee', 'heel', 'balance', 'mobility', 'manual'] as $key)
                <article class="shadow-xs flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    {{-- الصورة (640×400): public/images/public/service-{key}.jpg --}}
                    @if (file_exists(public_path("images/public/service-{$key}.jpg")))
                        <img src="{{ asset("images/public/service-{$key}.jpg") }}"
                            alt="{{ __("services_list.{$key}.title") }}" width="640" height="400" loading="lazy"
                            class="aspect-[16/10] w-full object-cover">
                    @else
                        <div
                            class="flex aspect-[16/10] items-center justify-center border-b border-dashed border-slate-300 bg-slate-100 p-4">
                            <code
                                class="rounded bg-slate-200 px-2 py-0.5 text-[11px] text-slate-500">service-{{ $key }}.jpg</code>
                        </div>
                    @endif

                    <div class="flex flex-1 flex-col p-6">
                        <h2 class="text-xl font-bold text-[#102741]">{{ __("services_list.{$key}.title") }}</h2>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">{{ __("services_list.{$key}.desc") }}
                        </p>
                        <a href="{{ route('localized.pages.contact', ['locale' => app()->getLocale()]) }}#booking-section"
                            class="mt-5 self-start text-sm font-semibold text-teal-600 hover:text-teal-700">
                            {{ __('public.nav.book_now') }} {!! app()->getLocale() === 'ar' ? '&larr;' : '&rarr;' !!}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
