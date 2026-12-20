@extends('public.layout')

@section('title', __('public.nav.gallery') . ' — ' . __('public.brand.name'))

@section('content')

    {{-- Page Header --}}
    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">
                {{ __('public.gallery.eyebrow') }}
            </span>

            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">
                {{ __('public.gallery.title') }}
            </h1>

            <p class="mt-3 max-w-2xl text-slate-300">
                {{ __('public.gallery.subtitle') }}
            </p>
        </div>
    </section>

    {{-- Photos --}}
    @if ($galleryItems->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleryItems as $item)
                    <figure class="overflow-hidden rounded-2xl bg-slate-100">
                        <img src="{{ $item->image_url }}" alt="{{ $item->localized_alt }}" loading="lazy" decoding="async"
                            class="aspect-[4/3] w-full object-cover transition-transform duration-500 hover:scale-105">
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Videos --}}
    @if ($videos->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
            <h2 class="mb-6 text-2xl font-extrabold text-[#102741]">
                {{ __('public.gallery.videos_title') }}
            </h2>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($videos as $video)
                    <video controls playsinline preload="metadata"
                        class="aspect-video w-full rounded-2xl bg-black object-contain">
                        <source src="{{ $video }}#t=0.1" type="video/mp4">
                    </video>
                @endforeach
            </div>
        </section>
    @endif

@endsection
